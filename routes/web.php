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
use App\Http\Middleware\IsAdmin;
use App\Models\ChatUsage;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth - Guest only
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);
});

// Auth - Logged in only
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
});

Route::middleware('auth')->group(function () {
    Route::get('/assistant', [AssistantController::class, 'index'])->name('assistant');
});

// User - butuh login
Route::middleware('auth')->group(function () {
    Route::get('/assistant', [AssistantController::class, 'index'])->name('assistant');
});

// Admin - butuh login + role admin
Route::middleware(['auth', IsAdmin::class])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/assistant', function () {
        $usageCount = ChatUsage::where('user_id', auth()->id())
            ->where('usage_date', today())
            ->value('count') ?? 0;
        return view('assistant', compact('usageCount'));
    })->name('assistant');
});

Route::middleware('auth')->group(function () {
    Route::post('/chat', [ChatController::class, 'send'])->name('chat.send');
});

Route::middleware('auth')->group(function () {

    Route::post('/tts', [TtsController::class, 'synthesize'])
        ->name('tts');

});