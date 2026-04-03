<?php

use App\Http\Controllers\Api\MobileApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Rate Limiting for Testers
|--------------------------------------------------------------------------
| Login: 5 attempts per minute
| General API: 60 requests per minute per user
*/

// Public routes with strict rate limiting
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/login', [MobileApiController::class, 'login']);
});

// Protected routes with standard rate limiting
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    
    // Attendance routes
    Route::post('/attendance/check-in', [MobileApiController::class, 'checkIn']);
    Route::post('/attendance/check-out', [MobileApiController::class, 'checkOut']);
    Route::get('/attendance/today', [MobileApiController::class, 'todayAttendance']);
    
    // Leave routes
    Route::post('/leaves/apply', [MobileApiController::class, 'applyLeave']);
    
    // Manual attendance routes
    Route::post('/manual-attendance/apply', [MobileApiController::class, 'applyManualAttendance']);
    
    // Get authenticated user info
    Route::get('/user', function (Request $request) {
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $request->user()->id,
                'name' => $request->user()->name,
                'email' => $request->user()->email,
                'role' => $request->user()->role,
            ]
        ]);
    });
});

// Health check endpoint (for smoke testing)
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toDateTimeString(),
        'version' => '1.0.0'
    ]);
});
