<?php

namespace App\Http\Controllers;

use App\Models\HealthLog;
use App\Models\MedicalUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class HealthLogController extends Controller
{
    /**
     * Display a listing of health logs with filters and uploads.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Build query with filters
        $query = HealthLog::where('user_id', $user->id);
        
        // Apply filters
        if ($request->filled('risk')) {
            $query->where('risk_level', $request->risk);
        }
        
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        
        if ($request->filled('search')) {
            $query->where('disease', 'LIKE', '%' . $request->search . '%');
        }
        
        // Get paginated logs with relationships
        $logs = $query->with('chat')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        // Calculate statistics
        $stats = $this->calculateStats($user->id);
        
        // Get user's medical uploads
        $uploads = MedicalUpload::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('health-logs', compact('logs', 'stats', 'uploads'));
    }

    /**
     * Display the specified health log.
     */
    public function show($id)
    {
        $log = HealthLog::where('user_id', Auth::id())
            ->with('chat')
            ->findOrFail($id);
        
        return view('health-logs-show', compact('log'));
    }

    /**
     * Update the status of a health log.
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,reviewed,resolved',
        ]);
        
        $log = HealthLog::where('user_id', Auth::id())->findOrFail($id);
        $log->status = $validated['status'];
        $log->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Health log status updated successfully',
            'status' => $log->status,
        ]);
    }

    /**
     * Export health logs to CSV.
     */
    public function export()
    {
        $logs = HealthLog::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        
        $filename = 'health_logs_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($logs) {
            $file = fopen('php://output', 'w');
            
            // Add headers
            fputcsv($file, [
                'Date', 'Disease', 'Symptoms', 'Risk Level', 
                'Risk Score', 'Recommendation', 'Emergency', 'Status'
            ]);
            
            // Add data rows
            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->created_at->format('Y-m-d H:i:s'),
                    $log->disease,
                    $log->symptoms,
                    $log->risk_level,
                    $log->risk_score,
                    $log->recommendation,
                    $log->emergency ? 'Yes' : 'No',
                    $log->status,
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    // ============================================================
    // MEDICAL UPLOAD FUNCTIONS
    // ============================================================

    /**
     * Upload a medical document.
     */
    public function upload(Request $request)
    {
        try {
            // Log the request for debugging
            \Log::info('Upload request received', [
                'has_file' => $request->hasFile('document'),
                'all_inputs' => $request->all()
            ]);

            // Validate request
            $validator = Validator::make($request->all(), [
                'document' => 'required|file|max:10240|mimes:pdf,doc,docx,jpg,jpeg,png,txt',
                'description' => 'nullable|string|max:500',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Check authentication
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            // Get the file
            $file = $request->file('document');
            
            // Validate file
            if (!$file->isValid()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid file upload'
                ], 400);
            }

            // Log file details
            \Log::info('File details', [
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'extension' => $file->getClientOriginalExtension()
            ]);

            // Generate unique filename
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $fileName = Str::uuid() . '.' . $extension;

            // Store file in public storage
            $filePath = $file->storeAs('medical_documents', $fileName, 'public');
            
            if (!$filePath) {
                throw new \Exception('Failed to store file in storage');
            }

            // Verify file was stored
            if (!Storage::disk('public')->exists($filePath)) {
                throw new \Exception('File was not stored properly');
            }

            // Get the file size and mime type
            $fileSize = $file->getSize();
            $mimeType = $file->getMimeType();

            // Create database record
            $upload = MedicalUpload::create([
                'user_id' => $user->id,
                'file_name' => $fileName,
                'original_name' => $originalName,
                'file_path' => $filePath,
                'file_type' => $extension,
                'mime_type' => $mimeType,
                'file_size' => $fileSize,
                'description' => $request->input('description'),
            ]);

            // Log success
            \Log::info('Medical upload created successfully', [
                'upload_id' => $upload->id,
                'user_id' => $user->id,
                'file_name' => $originalName,
                'file_size' => $fileSize
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document uploaded successfully!',
                'upload' => [
                    'id' => $upload->id,
                    'original_name' => $upload->original_name,
                    'file_path' => $upload->file_path,
                    'file_size' => $upload->file_size,
                    'mime_type' => $upload->mime_type,
                    'created_at' => $upload->created_at->toDateTimeString()
                ],
                'url' => Storage::disk('public')->url($filePath),
            ]);

        } catch (ValidationException $e) {
            \Log::error('Validation error', ['errors' => $e->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Upload error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all uploads for the current user.
     */
    public function getUploads()
    {
        $uploads = MedicalUpload::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $uploads,
        ]);
    }

    /**
     * Download a medical file.
     */
    public function download($id)
    {
        try {
            $upload = MedicalUpload::where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            if (!Storage::disk('public')->exists($upload->file_path)) {
                return redirect()->back()->with('error', 'File not found in storage.');
            }

            return Storage::disk('public')->download(
                $upload->file_path,
                $upload->original_name
            );

        } catch (\Exception $e) {
            \Log::error('Download error', [
                'upload_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()->with('error', 'Unable to download file.');
        }
    }

    /**
     * Delete a medical file.
     */
    public function deleteUpload($id)
    {
        try {
            $upload = MedicalUpload::where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            // Delete from storage
            if (Storage::disk('public')->exists($upload->file_path)) {
                Storage::disk('public')->delete($upload->file_path);
            }

            // Delete from database
            $upload->delete();

            \Log::info('Medical upload deleted', [
                'upload_id' => $id,
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document deleted successfully!'
            ]);

        } catch (\Exception $e) {
            \Log::error('Delete error', [
                'upload_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Delete failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get upload statistics.
     */
    public function getUploadStats()
    {
        $uploads = MedicalUpload::where('user_id', Auth::id());
        
        return response()->json([
            'success' => true,
            'total' => $uploads->count(),
            'total_size' => $uploads->sum('file_size'),
            'total_size_formatted' => $this->formatSize($uploads->sum('file_size')),
        ]);
    }

    // ============================================================
    // PRIVATE HELPER METHODS
    // ============================================================

    /**
     * Calculate health log statistics for a user.
     */
    private function calculateStats($userId)
    {
        return [
            'total' => HealthLog::where('user_id', $userId)->count(),
            'critical' => HealthLog::where('user_id', $userId)->where('risk_level', 'Critical')->count(),
            'high' => HealthLog::where('user_id', $userId)->where('risk_level', 'High')->count(),
            'medium' => HealthLog::where('user_id', $userId)->where('risk_level', 'Medium')->count(),
            'low' => HealthLog::where('user_id', $userId)->where('risk_level', 'Low')->count(),
            'emergency' => HealthLog::where('user_id', $userId)->where('emergency', true)->count(),
        ];
    }

    /**
     * Format file size for display.
     */
    private function formatSize($bytes)
    {
        if ($bytes === 0) return '0 B';
        
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = floor(log($bytes, 1024));
        $value = round($bytes / pow(1024, $i), 2);
        
        return $value . ' ' . $units[$i];
    }

    /**
     * Return a standardized error response.
     */
    private function errorResponse($message, $errors = null, $statusCode = 400)
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }
}