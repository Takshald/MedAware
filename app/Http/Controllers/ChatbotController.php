<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\HealthLog;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    private $apiUrl;

    public function __construct()
    {
        $this->apiUrl = env('AI_API_URL', 'http://127.0.0.1:8000/analyze');
    }

    public function index()
    {
        $user = Auth::user();
        
        $recentChats = Chat::where('user_id', $user->id)
            ->where('message_type', 'bot')
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        $sessionId = 'session_' . Str::uuid()->toString();

        return view('chat', compact('recentChats', 'sessionId'));
    }

    public function analyze(Request $request)
    {
        Log::info('Chat analyze started', ['request' => $request->all()]);
        
        try {
            $validated = $request->validate([
                'message' => 'required|string|min:1|max:1000',
                'session_id' => 'nullable|string'
            ]);
        } catch (\Exception $e) {
            Log::error('Validation failed: ' . $e->getMessage());
            return response()->json([
                'error' => 'Validation failed: ' . $e->getMessage()
            ], 422);
        }

        $user = Auth::user();
        if (!$user) {
            Log::error('User not authenticated');
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $message = $request->message;
        $sessionId = $request->session_id ?? 'session_' . Str::uuid()->toString();

        Log::info('Chat analyze', [
            'user_id' => $user->id,
            'message' => $message,
            'session_id' => $sessionId
        ]);

        // ============================================================
        // STEP 1: Check for HIGH RISK ONLY emergency keywords
        // ============================================================
        $highRiskKeywords = [
            'chest pain', 'heart attack', 'stroke', 'severe bleeding',
            'difficulty breathing', 'shortness of breath', 'unconscious',
            'can\'t breathe', 'not breathing', 'severe pain',
            'call ambulance', 'immediate medical',
            'crushing chest', 'pressure in chest', 'heavy bleeding',
            'seizure', 'choking', 'anaphylaxis', 'suicide', 'kill myself',
            'cardiac arrest', 'respiratory arrest', 'massive bleeding'
        ];
        
        $lowerMessage = strtolower($message);
        $isHighRisk = false;
        $highRiskKeyword = null;
        
        foreach ($highRiskKeywords as $keyword) {
            if (strpos($lowerMessage, $keyword) !== false) {
                $isHighRisk = true;
                $highRiskKeyword = $keyword;
                Log::info('HIGH RISK detected via keyword: ' . $keyword);
                break;
            }
        }

        // Save user message
        try {
            $userMessage = Chat::create([
                'user_id' => $user->id,
                'session_id' => $sessionId,
                'message' => $message,
                'response' => '',
                'message_type' => 'user',
                'disease' => null,
                'risk_level' => null,
                'confidence' => null,
                'emergency' => 0,
                'metadata' => json_encode(['source' => 'web']),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to save user message: ' . $e->getMessage());
        }

        // ============================================================
        // STEP 2: Call Python API
        // ============================================================
        try {
            Log::info('Calling Python API: ' . $this->apiUrl);
            
            $response = Http::timeout(30)->post($this->apiUrl, [
                'message' => $message,
                'session_id' => $sessionId,
                'user_id' => (string) $user->id,
            ]);

            Log::info('Python API status: ' . $response->status());

            if (!$response->successful()) {
                Log::error('Python API error: ' . $response->body());
                $errorMessage = $this->getErrorMessage($response);
                return $this->sendErrorResponse($sessionId, $errorMessage);
            }

            $data = $response->json();
            Log::info('Python API response received');

            // ============================================================
            // STEP 3: Extract data
            // ============================================================
            $reply = $data['reply'] ?? $data['response'] ?? 'I understand your concern. Please consult a healthcare professional.';
            $disease = $data['disease'] ?? null;
            $confidence = $data['confidence'] ?? null;
            $recommendations = $data['recommendations'] ?? $data['advice'] ?? [];
            $symptoms = $data['matched_symptoms'] ?? $data['symptoms'] ?? [];
            
            // Extract risk level
            $riskLevel = $this->extractRiskLevel($data);
            
            // Check emergency from API - ONLY if risk is High or Critical
            $apiEmergency = $data['emergency'] ?? false;
            
            // Determine if this is truly an emergency (ONLY High or Critical)
            $riskLower = strtolower((string) $riskLevel);
            $isHighRiskFromApi = in_array($riskLower, ['critical', 'high', 'emergency', 'severe', 'danger']);
            
            // OVERRIDE: Emergency only if High Risk or Critical
            $isEmergency = false;
            
            // Check if API says emergency AND risk is high
            if ($apiEmergency === true || $apiEmergency === 'true' || $apiEmergency === 1) {
                if ($isHighRiskFromApi || $riskLower === 'critical' || $riskLower === 'high') {
                    $isEmergency = true;
                    $riskLevel = 'Critical';
                    Log::info('EMERGENCY: API emergency + high risk');
                } else {
                    Log::info('API emergency but risk is not high, treating as non-emergency');
                    $apiEmergency = false;
                }
            }
            
            // Check if high risk keyword found
            if ($isHighRisk) {
                $isEmergency = true;
                $riskLevel = 'Critical';
                Log::info('EMERGENCY: High risk keyword detected');
            }
            
            // If risk is Critical from API, treat as emergency
            if ($riskLower === 'critical') {
                $isEmergency = true;
                Log::info('EMERGENCY: Critical risk level from API');
            }

            // ============================================================
            // STEP 4: Map risk level
            // ============================================================
            $riskLevel = $this->mapRiskLevel($riskLevel);

            // ============================================================
            // STEP 5: Build response based on risk level
            // ============================================================
            $finalReply = $this->buildFinalReply($reply, $isEmergency, $riskLevel, $disease);

            // ============================================================
            // STEP 6: Save bot response
            // ============================================================
            $botMessage = $this->saveBotResponse($user->id, $sessionId, $finalReply, $riskLevel, $isEmergency, $disease, [
                'disease' => $disease,
                'risk' => $riskLevel,
                'confidence' => $confidence,
                'emergency' => $isEmergency,
                'recommendations' => $recommendations,
                'symptoms' => $symptoms,
            ]);

            // ============================================================
            // STEP 7: Create health log (only if risk is Medium or above)
            // ============================================================
            if ($disease && $riskLevel && in_array($riskLevel, ['Medium', 'High', 'Critical'])) {
                $this->createHealthLog(
                    $user->id,
                    $botMessage ? $botMessage->id : null,
                    $disease,
                    $symptoms,
                    $riskLevel,
                    $confidence,
                    $recommendations,
                    $isEmergency
                );
            }

            // ============================================================
            // STEP 8: Send emergency alert (ONLY if emergency is true)
            // ============================================================
            if ($isEmergency) {
                $this->sendEmergencyAlert($user, $disease, $symptoms, $riskLevel, $finalReply);
            }

            // ============================================================
            // STEP 9: Return response
            // ============================================================
            return response()->json([
                'success' => true,
                'session_id' => $sessionId,
                'reply' => $finalReply,
                'disease' => $disease,
                'risk' => $riskLevel,
                'confidence' => $confidence,
                'emergency' => $isEmergency,
                'recommendations' => $recommendations,
                'matched_symptoms' => $symptoms,
            ]);

        } catch (\Exception $e) {
            Log::error('Chat analyze error: ' . $e->getMessage());
            Log::error('Error trace: ' . $e->getTraceAsString());
            
            $errorMessage = $this->getConnectionErrorMessage($e);
            return $this->sendErrorResponse($sessionId, $errorMessage);
        }
    }

    private function getErrorMessage($response)
    {
        if (strpos($response->body(), 'Connection refused') !== false) {
            return '⚠️ Cannot connect to AI server. Make sure Python API is running on port 8000.';
        }
        return '⚠️ The AI service is temporarily unavailable. Please try again later.';
    }

    private function getConnectionErrorMessage($e)
    {
        if (strpos($e->getMessage(), 'Connection refused') !== false) {
            return '⚠️ Cannot connect to AI server. Make sure Python API is running on port 8000.';
        }
        return '⚠️ Unable to connect to the AI server. Please check your connection and try again.';
    }

    private function extractRiskLevel($data)
    {
        if (isset($data['risk'])) {
            if (is_array($data['risk'])) {
                return $data['risk']['risk'] ?? $data['risk']['level'] ?? 'Low';
            }
            return $data['risk'];
        }
        return $data['risk_level'] ?? 'Low';
    }

    private function buildFinalReply($reply, $isEmergency, $riskLevel, $disease)
    {
        // ONLY show emergency message for HIGH RISK or CRITICAL
        if ($isEmergency || $riskLevel === 'Critical') {
            return "🚨 **IMMEDIATE MEDICAL EMERGENCY DETECTED**\n\n" . $reply . "\n\n⚠️ Please call emergency services immediately: **108** or **112**.";
        }
        
        if ($riskLevel === 'High') {
            return "⚠️ **HIGH RISK DETECTED**\n\n" . $reply . "\n\n📋 Please consult a healthcare professional immediately.";
        }
        
        return $reply;
    }

    private function sendErrorResponse($sessionId, $errorMessage)
    {
        return response()->json([
            'success' => false,
            'session_id' => $sessionId,
            'reply' => $errorMessage,
            'risk' => 'Low',
            'emergency' => false,
            'disease' => null,
            'recommendations' => ['Make sure Python API is running on port 8000', 'Try again later'],
            'matched_symptoms' => [],
        ]);
    }

    private function saveBotResponse($userId, $sessionId, $message, $riskLevel, $emergency, $disease, $responseData)
    {
        try {
            return Chat::create([
                'user_id' => $userId,
                'session_id' => $sessionId,
                'message' => $message,
                'response' => json_encode($responseData),
                'message_type' => 'bot',
                'disease' => $disease,
                'risk_level' => $riskLevel,
                'confidence' => $responseData['confidence'] ?? null,
                'emergency' => $emergency ? 1 : 0,
                'metadata' => json_encode($responseData),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to save bot response: ' . $e->getMessage());
            return null;
        }
    }

    private function mapRiskLevel($risk)
    {
        if (empty($risk)) return 'Low';
        
        if (is_array($risk)) {
            $risk = $risk['risk'] ?? $risk['level'] ?? $risk['status'] ?? 'Low';
        }
        
        $riskLower = strtolower((string) $risk);
        
        $riskMap = [
            'critical' => 'Critical',
            'emergency' => 'Critical',
            'severe' => 'Critical',
            'danger' => 'Critical',
            'high' => 'High',
            'medium' => 'Medium',
            'moderate' => 'Medium',
            'low' => 'Low',
            'none' => 'Low',
        ];
        
        return $riskMap[$riskLower] ?? 'Low';
    }

    private function createHealthLog($userId, $chatId, $disease, $symptoms, $riskLevel, $confidence, $recommendations, $emergency)
    {
        try {
            $recommendationText = is_array($recommendations) ? implode('. ', $recommendations) : (string) $recommendations;
            $symptomsText = is_array($symptoms) ? implode(', ', $symptoms) : (string) $symptoms;

            return HealthLog::create([
                'user_id' => $userId,
                'chat_id' => $chatId,
                'disease' => $disease,
                'symptoms' => $symptomsText,
                'risk_level' => $riskLevel,
                'risk_score' => $confidence ?? 0,
                'recommendation' => $recommendationText,
                'emergency' => $emergency ? 1 : 0,
                'status' => $emergency ? 'pending' : 'reviewed',
                'metadata' => json_encode([
                    'confidence' => $confidence,
                    'recommendations' => $recommendations,
                    'symptoms' => $symptoms,
                ]),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create health log: ' . $e->getMessage());
            return null;
        }
    }

    private function sendEmergencyAlert($user, $disease, $symptoms, $riskLevel, $message)
    {
        try {
            $symptomsText = is_array($symptoms) ? implode(', ', $symptoms) : (string) $symptoms;
            
            Alert::create([
                'user_id' => $user->id,
                'severity' => 'Critical',
                'message' => "🚨 CRITICAL ALERT: Possible {$disease} detected.\nRisk Level: {$riskLevel}\nSymptoms: {$symptomsText}\n\n{$message}",
                'status' => 'active',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send emergency alert: ' . $e->getMessage());
        }
    }

    public function getHistory(Request $request)
    {
        $request->validate([
            'session_id' => 'required|string',
            'limit' => 'nullable|integer|min:1|max:100',
        ]);

        $user = Auth::user();
        $limit = $request->limit ?? 50;

        $chats = Chat::where('user_id', $user->id)
            ->where('session_id', $request->session_id)
            ->orderBy('created_at', 'asc')
            ->limit($limit)
            ->get();

        return response()->json([
            'session_id' => $request->session_id,
            'messages' => $chats->map(function ($chat) {
                return [
                    'id' => $chat->id,
                    'type' => $chat->message_type,
                    'message' => $chat->message,
                    'response' => $chat->response,
                    'disease' => $chat->disease,
                    'risk_level' => $chat->risk_level,
                    'emergency' => (bool) $chat->emergency,
                    'created_at' => $chat->created_at->format('Y-m-d H:i:s'),
                    'created_at_human' => $chat->created_at->diffForHumans(),
                ];
            }),
        ]);
    }

    public function clearHistory(Request $request)
    {
        $request->validate([
            'session_id' => 'required|string',
        ]);

        $user = Auth::user();

        $deleted = Chat::where('user_id', $user->id)
            ->where('session_id', $request->session_id)
            ->delete();

        return response()->json([
            'message' => 'Chat history cleared successfully',
            'session_id' => $request->session_id,
            'deleted_count' => $deleted,
        ]);
    }

    public function getHealthLogs(Request $request)
    {
        $user = Auth::user();
        $limit = $request->limit ?? 20;

        $logs = HealthLog::where('user_id', $user->id)
            ->with('chat')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();

        return response()->json([
            'health_logs' => $logs->map(function ($log) {
                return [
                    'id' => $log->id,
                    'disease' => $log->disease,
                    'symptoms' => $log->symptoms,
                    'risk_level' => $log->risk_level,
                    'risk_score' => $log->risk_score,
                    'recommendation' => $log->recommendation,
                    'emergency' => (bool) $log->emergency,
                    'status' => $log->status,
                    'created_at' => $log->created_at->format('Y-m-d H:i:s'),
                    'created_at_human' => $log->created_at->diffForHumans(),
                    'chat_message' => $log->chat->message ?? null,
                ];
            }),
            'statistics' => [
                'total' => HealthLog::where('user_id', $user->id)->count(),
                'critical' => HealthLog::where('user_id', $user->id)->where('risk_level', 'Critical')->count(),
                'high' => HealthLog::where('user_id', $user->id)->where('risk_level', 'High')->count(),
                'medium' => HealthLog::where('user_id', $user->id)->where('risk_level', 'Medium')->count(),
                'low' => HealthLog::where('user_id', $user->id)->where('risk_level', 'Low')->count(),
            ],
        ]);
    }

    public function switchSession(Request $request)
    {
        return response()->json(['status' => 'switched']);
    }

    public function newSession(Request $request)
    {
        $sessionId = 'session_' . Str::uuid()->toString();
        return response()->json([
            'status' => 'created',
            'session_id' => $sessionId
        ]);
    }

    public function getHealthLog($id)
    {
        $user = Auth::user();
        $log = HealthLog::where('user_id', $user->id)->where('id', $id)->first();
        
        if (!$log) {
            return response()->json(['error' => 'Health log not found'], 404);
        }
        
        return response()->json($log);
    }
}