<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\Api\DealController;
use App\Http\Controllers\Api\ActivityController;


Route::get('/test', function () {
    return response()->json([
        'status' => 'API WORKING',
        'time' => now()
    ]);
});
// Public routes (no authentication required)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    
    // ==================== AUTHENTICATION ROUTES ====================
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    
    // ==================== LEAD ROUTES ====================
    // Basic CRUD operations
    Route::get('/leads', [LeadController::class, 'index']);           // Get all leads
    Route::post('/leads', [LeadController::class, 'store']);          // Create new lead
    Route::get('/leads/{lead}', [LeadController::class, 'show']);     // Get specific lead
    Route::put('/leads/{lead}', [LeadController::class, 'update']);   // Update lead
    Route::delete('/leads/{lead}', [LeadController::class, 'destroy']); // Delete lead
    
    // Additional lead operations
    Route::post('/leads/{id}/convert-to-deal', [LeadController::class, 'convertToDeal']); // Convert lead to deal
    
    // ==================== DEAL ROUTES ====================
    // Basic CRUD operations
    Route::get('/deals', [DealController::class, 'index']);           // Get all deals
    Route::post('/deals', [DealController::class, 'store']);          // Create new deal
    Route::get('/deals/{deal}', [DealController::class, 'show']);     // Get specific deal
    Route::put('/deals/{deal}', [DealController::class, 'update']);   // Update deal
    Route::delete('/deals/{deal}', [DealController::class, 'destroy']); // Delete deal
    
    // Additional deal operations
    Route::post('/deals/{id}/update-stage', [DealController::class, 'updateStage']); // Update deal stage
    
    // ==================== ACTIVITY ROUTES ====================
    // Basic CRUD operations
    Route::get('/activities', [ActivityController::class, 'index']);        // Get all activities
    Route::post('/activities', [ActivityController::class, 'store']);       // Create new activity
    Route::get('/activities/{activity}', [ActivityController::class, 'show']); // Get specific activity
    Route::put('/activities/{activity}', [ActivityController::class, 'update']); // Update activity
    Route::delete('/activities/{activity}', [ActivityController::class, 'destroy']); // Delete activity
    
    // Additional activity operations
    Route::post('/activities/{id}/complete', [ActivityController::class, 'complete']); // Mark activity as complete
});