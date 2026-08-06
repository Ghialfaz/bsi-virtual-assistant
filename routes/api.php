<?php

use Illuminate\Http\Request;
use App\Http\Controllers\TtsController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum', 'active.session'])->group(function () {
    Route::post('/chat', [ChatController::class, 'send']);
    Route::post('/tts', [TtsController::class, 'synthesize']);
});