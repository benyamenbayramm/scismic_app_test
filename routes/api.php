<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostingController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/quick-login', [AuthController::class, 'quickLogin']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('posting', PostingController::class);
    Route::post('/logout', [AuthController::class, 'logout']);
});
