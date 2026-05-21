<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\LeaveController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\PublicJobController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ChatApiController;


Route::post('/login', [LoginController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [LoginController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| All API routes are prefixed with /api automatically
| Example: http://127.0.0.1:8000/api/attendance/history
|--------------------------------------------------------------------------
*/

// 🔓 Public Test Route (optional)
Route::get('/test', function () {
    return response()->json([
        'message' => 'API is working'
    ]);
});

// ===============================
// 📌 Public Job API Routes (No Auth Required)
// ===============================

// Rate limited public job routes (API-only, no web middleware)
Route::middleware('throttle:100,60')->prefix('public')->group(function () {
    // ✅ Get all open jobs
    Route::get('/jobs', [PublicJobController::class, 'index']);
    
    // ✅ Track apply click
    Route::post('/jobs/{id}/apply-click', [PublicJobController::class, 'trackApplyClick']);
    
    // ✅ Handle apply redirect with tracking (supports both web and API auth)
    Route::get('/jobs/{id}/apply-redirect/{tracking_id}', [PublicJobController::class, 'handleApplyRedirect']);
});


// 🔐 Protected Routes (Require Login via Sanctum)
Route::middleware('auth:sanctum')->group(function () {

    // ===============================
    // 📌 User Profile Route
    // ===============================
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto']);

    // ===============================
    // 📌 Attendance Routes
    // ===============================

    // ✅ Attendance History
    Route::get('/attendance/history', [AttendanceController::class, 'history']);

    // ✅ Calendar (Current Month)
    Route::get('/attendance/calendar', [AttendanceController::class, 'calendar']);


    // ===============================
    // 📌 Check-in / Check-out
    // ===============================

    // ✅ Check-in
    Route::post('/attendance/check-in', [AttendanceController::class, 'markAttendance']);

    // ✅ Check-out
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut']);


    // ===============================
    // 📌 Attendance Correction / Manual Attendance
    // ===============================

    // ✅ Get Correction / Manual history
    Route::get('/attendance/correction', [AttendanceController::class, 'correctionHistory']);

    // ✅ Submit manual attendance or correction request
    Route::post('/attendance/correction', [AttendanceController::class, 'submitCorrection']);

    // ✅ Delete pending correction / manual request
    Route::delete('/attendance/correction/{attendanceCorrection}', [AttendanceController::class, 'destroyCorrection']);

    // ===============================
    // 📌 Reports / Summary
    // ===============================

    // ✅ Monthly summary
    Route::get('/attendance/monthly-summary', [AttendanceController::class, 'monthlySummary']);

    // ✅ Get Attendance by Date (Wildcard - Keep at bottom)
    Route::get('/attendance/{date}', [AttendanceController::class, 'show']);


    // ===============================
    // 📌 Leave Routes
    // ===============================

    // ✅ Leave History
    Route::get('/leaves', [LeaveController::class, 'index']);

    // ✅ Get Leave Types
    Route::get('/leave-types', [LeaveController::class, 'leaveTypes']);

    // ✅ Apply for Leave
    Route::post('/leaves', [LeaveController::class, 'store']);

    // ✅ Leave Details
    Route::get('/leaves/{id}', [LeaveController::class, 'show']);

    // ✅ Cancel Leave
    Route::post('/leaves/{id}/cancel', [LeaveController::class, 'cancel']);

    // ===============================
    // 📌 Chat Routes (Projects)
    // ===============================
    Route::get('/chat/projects', [ChatApiController::class, 'getProjects']);
    Route::get('/chat/projects/{projectId}/messages', [ChatApiController::class, 'getMessages']);
    Route::post('/chat/projects/{projectId}/messages', [ChatApiController::class, 'sendMessage']);
    Route::post('/chat/projects/{projectId}/attachments', [ChatApiController::class, 'uploadAttachment']);

});