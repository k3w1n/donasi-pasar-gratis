<?php

use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TestFirebaseController;

// Test routes (keep for debugging)
Route::prefix('test')->group(function () {
    Route::get('/firebase', [TestFirebaseController::class, 'testConnection']);
    Route::get('/firebase-auth', [TestFirebaseController::class, 'testAuth']);
    Route::get('/fcm', [TestFirebaseController::class, 'testFCM']);
    Route::get('/storage', [TestFirebaseController::class, 'testStorage']);
    Route::get('/all', [TestFirebaseController::class, 'testAll']);
    Route::get('/write-donation', [TestFirebaseController::class, 'testWriteDonation']);
    Route::get('/debug-url', [TestFirebaseController::class, 'debugDatabaseUrl']);
});

// Auth routes (public)
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::put('/profile', [AuthController::class, 'updateProfile']);
    });
});
