<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\HospitalController;
use App\Http\Controllers\Admin\DiseaseController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\ChatController;
use App\Http\Controllers\Admin\MedicalUploadController;
use App\Http\Controllers\Admin\HealthLogController;

// Auth
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [LoginController::class, 'login'])->name('login.submit');
    });

    Route::post('logout', [LoginController::class, 'logout'])
        ->middleware('auth:admin')
        ->name('logout');
});

// Protected
Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', UserController::class);
    Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

    Route::resource('hospitals', HospitalController::class);
    Route::resource('diseases', DiseaseController::class);
    Route::resource('appointments', AppointmentController::class)->only(['index', 'show', 'update', 'destroy']);

    Route::get('chats', [ChatController::class, 'index'])->name('chats.index');
    Route::get('chats/{chat}', [ChatController::class, 'show'])->name('chats.show');

    Route::get('medical-uploads', [MedicalUploadController::class, 'index'])->name('medical-uploads.index');
    Route::get('medical-uploads/{upload}', [MedicalUploadController::class, 'show'])->name('medical-uploads.show');

    Route::get('health-logs', [HealthLogController::class, 'index'])->name('health-logs.index');
    Route::get('health-logs/{log}', [HealthLogController::class, 'show'])->name('health-logs.show');
});