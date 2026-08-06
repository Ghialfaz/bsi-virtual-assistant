<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\TtsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\QueueController;
use App\Http\Middleware\IsAdmin;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth - Guest only
// Auth - Guest / Open routes (guest checks handled in controllers)
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);

// Auth - Logged in only
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
    
    // Assistant
    Route::get('/assistant', [AssistantController::class, 'index'])->name('assistant');
    Route::post('/chat', [ChatController::class, 'send'])->middleware('active.session')->name('chat.send');
    Route::post('/tts', [TtsController::class, 'synthesize'])->middleware('active.session')->name('tts');

    // Queue system endpoints
    Route::post('/assistant/heartbeat', [QueueController::class, 'heartbeat'])->name('assistant.heartbeat');
    Route::post('/assistant/leave', [QueueController::class, 'leave'])->name('assistant.leave');
    Route::get('/queue/status', [QueueController::class, 'status'])->name('queue.status');
});

// Admin - butuh login + role admin
Route::middleware(['auth', IsAdmin::class])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
});