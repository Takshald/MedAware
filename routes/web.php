<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\HealthLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\DiseaseController; // ADD THIS IMPORT
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('home');
});

// =============================================
// DISEASE ROUTES - Moved to top (public routes)
// =============================================
Route::get('/diseases', [DiseaseController::class, 'index'])->name('diseases.index');
Route::get('/diseases/{id}', [DiseaseController::class, 'show'])->name('diseases.show');
Route::get('/diseases/categories', [DiseaseController::class, 'getCategories'])->name('diseases.categories');
Route::get('/diseases/seasons', [DiseaseController::class, 'getSeasons'])->name('diseases.seasons');
Route::get('/diseases/current-season', [DiseaseController::class, 'getCurrentSeason'])->name('diseases.current-season');
Route::get('/diseases/seasonal', [DiseaseController::class, 'getSeasonalDiseases'])->name('diseases.seasonal');

// =============================================
// TEST ROUTES FOR DEBUGGING
// =============================================

// Test 1: Check if storage is working
Route::get('/test-storage', function() {
    try {
        $testContent = 'This is a test file created at ' . now();
        $testPath = 'test/test-file.txt';
        
        $stored = Storage::disk('public')->put($testPath, $testContent);
        
        if ($stored) {
            $exists = Storage::disk('public')->exists($testPath);
            $url = Storage::disk('public')->url($testPath);
            
            return response()->json([
                'success' => true,
                'message' => 'Storage is working!',
                'file_written' => $testPath,
                'file_exists' => $exists,
                'url' => $url,
                'content' => $testContent
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to write file to storage'
            ]);
        }
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
});

// Test 2: Simple upload test
Route::post('/test-upload-simple', function(Request $request) {
    try {
        \Log::info('Simple upload test started');
        
        $file = $request->file('document');
        if (!$file) {
            return response()->json(['error' => 'No file uploaded']);
        }
        
        \Log::info('File received:', [
            'name' => $file->getClientOriginalName(),
            'size' => $file->getSize(),
            'mime' => $file->getMimeType()
        ]);
        
        $path = $file->store('test', 'public');
        
        if (!$path) {
            throw new \Exception('Failed to store file');
        }
        
        return response()->json([
            'success' => true,
            'path' => $path,
            'name' => $file->getClientOriginalName(),
            'size' => $file->getSize(),
            'mime' => $file->getMimeType(),
            'url' => Storage::disk('public')->url($path)
        ]);
    } catch (\Exception $e) {
        \Log::error('Simple upload error:', ['error' => $e->getMessage()]);
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
});

// Test 3: Test database insertion directly
Route::get('/test-db-insert', function() {
    try {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Please login first']);
        }
        
        $upload = App\Models\MedicalUpload::create([
            'user_id' => $user->id,
            'file_name' => 'test-' . Str::uuid() . '.txt',
            'original_name' => 'test.txt',
            'file_path' => 'test/test.txt',
            'file_type' => 'txt',
            'mime_type' => 'text/plain',
            'file_size' => 100,
            'description' => 'Test upload from debug route'
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Test record created successfully',
            'data' => $upload
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
});

// =============================================
// TEST ROUTE - Place this OUTSIDE auth middleware
// =============================================
Route::get('/test-python', function () {
    try {
        $response = Http::timeout(10)->post('http://127.0.0.1:8000/analyze', [
            'message' => 'I have chest pain'
        ]);
        return response()->json([
            'status' => 'connected',
            'response' => $response->json()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
});

// Test chat endpoint without CSRF (for debugging)
Route::post('/test-chat-analyze', function (Illuminate\Http\Request $request) {
    try {
        $response = Http::timeout(10)->post('http://127.0.0.1:8000/analyze', [
            'message' => $request->message ?? 'I have chest pain',
            'session_id' => 'test_session'
        ]);
        return response()->json([
            'status' => 'success',
            'response' => $response->json()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
});

// Test upload pages
Route::get('/test-upload-page', function () {
    return view('test-upload');
});
Route::get('/test-main-upload', function () {
    return view('test-main-upload');
});

/*
|--------------------------------------------------------------------------
| Authenticated & Verified User Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // =============================================
    // CHATBOT ROUTES
    // =============================================
    Route::get('/chat', [ChatbotController::class, 'index'])->name('chat');
    
    Route::post('/chat/analyze', [ChatbotController::class, 'analyze'])
        ->name('chat.analyze')
        ->middleware(['web']);
    
    Route::get('/chat/history', [ChatbotController::class, 'getHistory'])->name('chat.history');
    Route::delete('/chat/clear', [ChatbotController::class, 'clearHistory'])->name('chat.clear');

    // =============================================
    // CHAT SESSION ROUTES
    // =============================================
    Route::post('/chat/session/switch', [ChatbotController::class, 'switchSession'])
        ->name('chat.session.switch');
    Route::post('/chat/session/new', [ChatbotController::class, 'newSession'])
        ->name('chat.session.new');

    // =============================================
    // HOSPITAL ROUTES
    // =============================================
    Route::get('/hospitals', [HospitalController::class, 'index'])
        ->name('hospitals');

    // =============================================
    // DOCTOR ROUTES
    // =============================================
    Route::get('/doctors/{hospital}', [AppointmentController::class, 'getDoctorsByHospital'])
        ->name('doctors.byHospital');

    Route::get('/doctors/hospital/{hospitalId}', [AppointmentController::class, 'getDoctors'])
        ->name('doctors.byHospital.ajax');

    Route::get('/doctors/disease/{diseaseId}', [AppointmentController::class, 'getDoctorsByDisease'])
        ->name('doctors.byDisease');

    // =============================================
    // APPOINTMENT ROUTES
    // =============================================
    Route::get('/appointments', [AppointmentController::class, 'index'])
        ->name('appointments');

    Route::post('/appointments/store', [AppointmentController::class, 'store'])
        ->name('appointments.store');

    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])
        ->name('appointments.destroy');

    // =============================================
    // ALERT ROUTES
    // =============================================
    Route::get('/alerts', [AlertController::class, 'index'])
        ->name('alerts');

    // =============================================
    // HEALTH LOG ROUTES
    // =============================================
    Route::get('/health/logs', [HealthLogController::class, 'index'])->name('health.logs');
    Route::get('/health/logs/{id}', [HealthLogController::class, 'show'])->name('health.logs.show');
    Route::put('/health/logs/{id}/status', [HealthLogController::class, 'updateStatus'])->name('health.logs.status');
    Route::get('/health/logs/export', [HealthLogController::class, 'export'])->name('health.logs.export');
    
    // Medical Uploads
    Route::post('/health/upload', [HealthLogController::class, 'upload'])->name('health.upload.store');
    Route::get('/health/upload/{id}/download', [HealthLogController::class, 'download'])->name('health.upload.download');
    Route::delete('/health/upload/{id}', [HealthLogController::class, 'deleteUpload'])->name('health.upload.delete');
    Route::get('/health/uploads', [HealthLogController::class, 'getUploads'])->name('health.uploads.list');
    Route::get('/health/uploads/stats', [HealthLogController::class, 'getUploadStats'])->name('health.uploads.stats');
    

     Route::get('/alerts', [AlertController::class, 'index'])->name('alerts');
    Route::get('/alerts/mark-read/{id}', [AlertController::class, 'markAsRead'])->name('alerts.markRead');
    Route::get('/alerts/mark-all-read', [AlertController::class, 'markAllAsRead'])->name('alerts.markAllRead');
    // =============================================
    // PROFILE ROUTES (Laravel Breeze)
    // =============================================
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/alerts/mark-read/{id}', [AlertController::class, 'markAsRead'])->name('alerts.markRead');
    Route::get('/alerts/mark-all-read', [AlertController::class, 'markAllAsRead'])->name('alerts.markAllRead');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';