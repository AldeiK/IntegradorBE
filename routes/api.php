<?php

use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\LevelController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/verify-reset-code', [AuthController::class, 'verifyResetCode']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);

    Route::middleware('auth.token')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::middleware('auth.token')->group(function () {
    Route::get('/levels', [LevelController::class, 'index']);

    Route::post('/activity/start', [ActivityController::class, 'start']);
    Route::post('/activity/complete', [ActivityController::class, 'complete']);

    Route::prefix('chat')->group(function () {
        Route::get('/', [ChatController::class, 'index']);
        Route::post('/send', [ChatController::class, 'send']);
    });

    Route::prefix('admin')->middleware('role:admin')->group(function () {
        Route::get('/backups', [AdminController::class, 'backups']);
        Route::post('/backup/total', [AdminController::class, 'backupTotal']);
        Route::post('/backup/partial', [AdminController::class, 'backupPartial']);
    });
});