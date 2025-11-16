<?php

use App\Presentation\Controllers\Api\AccountController;
use Illuminate\Support\Facades\Route;

// Account Management Routes
Route::prefix('accounts')->group(function () {
    // Get all users (list)
    Route::get('/', [AccountController::class, 'index']);
    
    // User registration
    Route::post('/register', [AccountController::class, 'register']);
    
    // Get user by ID
    Route::get('/{id}', [AccountController::class, 'show']);
    
    // Update user
    Route::put('/{id}', [AccountController::class, 'update']);
    
    // Delete user
    Route::delete('/{id}', [AccountController::class, 'destroy']);
});

// Password change route
Route::post('/accounts/password/change', [AccountController::class, 'changePassword']);

