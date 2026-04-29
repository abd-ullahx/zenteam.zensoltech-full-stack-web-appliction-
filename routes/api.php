<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\Auth\LoginController;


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


// 🔐 Protected Routes (Require Login via Sanctum)
Route::middleware('auth:sanctum')->group(function () {

    // ===============================
    // 📌 Attendance Routes
    // ===============================

    // ✅ Attendance History
    Route::get('/attendance/history', [AttendanceController::class, 'history']);

    // ✅ Calendar (Current Month)
    Route::get('/attendance/calendar', [AttendanceController::class, 'calendar']);

    // ✅ Get Attendance by Date
    Route::get('/attendance/{date}', [AttendanceController::class, 'show']);

    // ===============================
    // 📌 Check-in / Check-out
    // ===============================

    // ✅ Check-in
    Route::post('/attendance/check-in', [AttendanceController::class, 'markAttendance']);

    // ✅ Check-out
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut']);


    // ===============================
    // 📌 Attendance Correction
    // ===============================

    // ✅ Get recent attendance (for correction page)
    Route::get('/attendance/correction', [AttendanceController::class, 'correctionRequest']);

    // ✅ Submit correction request
    Route::post('/attendance/correction', [AttendanceController::class, 'submitCorrection']);

    // ✅ Correction history
    Route::get('/attendance/correction-history', [AttendanceController::class, 'correctionHistory']);


    // ===============================
    // 📌 Reports / Summary
    // ===============================

    // ✅ Monthly summary
    Route::get('/attendance/monthly-summary', [AttendanceController::class, 'monthlySummary']);


    // ===============================
    // 📌 Manual Attendance
    // ===============================

    // ✅ Get manual attendance list
    Route::get('/attendance/manual', [AttendanceController::class, 'manualAttendance']);

    // ✅ Apply manual attendance
    Route::post('/attendance/manual', [AttendanceController::class, 'storeApplyManualAttendance']);

    // ✅ Delete manual attendance request
    Route::delete('/attendance/manual/{attendanceCorrection}', [AttendanceController::class, 'destroyManualAttendance']);

});