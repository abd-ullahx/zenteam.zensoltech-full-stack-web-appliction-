<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ApiLoginRequest;
use App\Http\Requests\Api\CheckInRequest;
use App\Http\Requests\Api\ApplyLeaveRequest;
use App\Http\Requests\Api\ManualAttendanceRequest;
use App\Models\User;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\AttendanceCorrection;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Exception;

class MobileApiController extends Controller
{
    use ApiResponseTrait;

    /**
     * Mobile App Login
     * POST /api/login
     */
    public function login(ApiLoginRequest $request)
    {
        try {
            $user = User::where('email', $request->email)->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                Log::warning('API Login failed', ['email' => $request->email, 'ip' => $request->ip()]);
                return $this->unauthorizedResponse('Invalid email or password. Please try again.');
            }

            // Check if user is employee
            if ($user->role !== 'employee') {
                return $this->forbiddenResponse('Only employees can access the mobile app.');
            }

            // Create Sanctum token
            $deviceName = $request->device_name ?? 'Mobile App';
            $token = $user->createToken($deviceName)->plainTextToken;

            Log::info('API Login successful', ['user_id' => $user->id, 'email' => $user->email]);

            return $this->successResponse('Login successful', [
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ]
            ]);
        } catch (Exception $e) {
            Log::error('API Login error', ['error' => $e->getMessage()]);
            return $this->serverErrorResponse();
        }
    }

    /**
     * Check In
     * POST /api/attendance/check-in
     */
    public function checkIn(CheckInRequest $request)
    {
        try {
            return DB::transaction(function () use ($request) {
                $user = Auth::user();
                $today = now()->toDateString();

                // Use database lock to prevent race conditions during testing
                $existingAttendance = Attendance::where('user_id', $user->id)
                    ->where('date', $today)
                    ->lockForUpdate()
                    ->first();

                if ($existingAttendance) {
                    Log::info('Check-in attempted but already checked in', ['user_id' => $user->id]);
                    return $this->errorResponse(
                        'Already checked in today',
                        [
                            'check_in_time' => $existingAttendance->check_in->format('Y-m-d H:i:s'),
                            'attendance_id' => $existingAttendance->id
                        ],
                        400
                    );
                }

                // Create attendance record
                $attendance = Attendance::create([
                    'user_id' => $user->id,
                    'date' => $today,
                    'month' => now()->format('F Y'),
                    'check_in' => now(),
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'attendance_type' => $request->attendance_type ?? 'on_site',
                ]);

                Log::info('Check-in successful', ['user_id' => $user->id, 'attendance_id' => $attendance->id]);

                return $this->successResponse('Check-in successful', [
                    'attendance_id' => $attendance->id,
                    'check_in_time' => $attendance->check_in->format('Y-m-d H:i:s'),
                    'date' => $attendance->date,
                ]);
            });
        } catch (Exception $e) {
            Log::error('Check-in error', ['user_id' => Auth::id(), 'error' => $e->getMessage()]);
            return $this->serverErrorResponse('An error occurred during check-in');
        }
    }

    /**
     * Check Out
     * POST /api/attendance/check-out
     */
    public function checkOut(Request $request)
    {
        try {
            return DB::transaction(function () {
                $user = Auth::user();
                $today = now()->toDateString();

                // Find today's attendance record with lock
                $attendance = Attendance::where('user_id', $user->id)
                    ->where('date', $today)
                    ->lockForUpdate()
                    ->first();

                if (!$attendance) {
                    return $this->errorResponse(
                        'No check-in record found for today. Please check in first.',
                        null,
                        400
                    );
                }

                if ($attendance->check_out) {
                    return $this->errorResponse(
                        'Already checked out today',
                        [
                            'check_out_time' => $attendance->check_out->format('Y-m-d H:i:s'),
                            'total_hours' => $attendance->total_hours
                        ],
                        400
                    );
                }

                // Calculate total hours
                $checkIn = Carbon::parse($attendance->check_in);
                $checkOut = now();
                $totalMinutes = $checkIn->diffInMinutes($checkOut);
                $totalHours = round($totalMinutes / 60, 2);

                // Update attendance record
                $attendance->update([
                    'check_out' => $checkOut,
                    'total_hours' => $totalHours,
                ]);

                Log::info('Check-out successful', ['user_id' => $user->id, 'attendance_id' => $attendance->id, 'hours' => $totalHours]);

                return $this->successResponse('Check-out successful', [
                    'attendance_id' => $attendance->id,
                    'check_in_time' => $attendance->check_in->format('Y-m-d H:i:s'),
                    'check_out_time' => $attendance->check_out->format('Y-m-d H:i:s'),
                    'total_hours' => $totalHours,
                    'total_minutes' => $totalMinutes,
                ]);
            });
        } catch (Exception $e) {
            Log::error('Check-out error', ['user_id' => Auth::id(), 'error' => $e->getMessage()]);
            return $this->serverErrorResponse('An error occurred during check-out');
        }
    }

    /**
     * Get Today's Attendance Status
     * GET /api/attendance/today
     */
    public function todayAttendance(Request $request)
    {
        try {
            $user = Auth::user();
            $today = now()->toDateString();

            $attendance = Attendance::where('user_id', $user->id)
                ->where('date', $today)
                ->first();

            if (!$attendance) {
                return $this->successResponse('No attendance record found', [
                    'status' => 'not_checked_in',
                    'message' => 'Not checked in today'
                ]);
            }

            $status = 'checked_in';
            if ($attendance->check_out) {
                $status = 'checked_out';
            }

            return $this->successResponse('Attendance record retrieved', [
                'status' => $status,
                'attendance_id' => $attendance->id,
                'check_in_time' => $attendance->check_in->format('Y-m-d H:i:s'),
                'check_out_time' => $attendance->check_out ? $attendance->check_out->format('Y-m-d H:i:s') : null,
                'total_hours' => $attendance->total_hours,
                'attendance_type' => $attendance->attendance_type,
                'location' => $attendance->latitude && $attendance->longitude ? [
                    'latitude' => $attendance->latitude,
                    'longitude' => $attendance->longitude,
                ] : null,
            ]);
        } catch (Exception $e) {
            Log::error('Today attendance error', ['user_id' => Auth::id(), 'error' => $e->getMessage()]);
            return $this->serverErrorResponse();
        }
    }

    /**
     * Apply for Leave
     * POST /api/leaves/apply
     */
    public function applyLeave(ApplyLeaveRequest $request)
    {
        try {
            return DB::transaction(function () use ($request) {
                $user = Auth::user();

                // Calculate days requested
                $startDate = Carbon::parse($request->start_date);
                $endDate = Carbon::parse($request->end_date);
                $daysRequested = $startDate->diffInDays($endDate) + 1;

                $leaveRequest = LeaveRequest::create([
                    'user_id' => $user->id,
                    'leave_type_id' => $request->leave_type_id,
                    'start_date' => $request->start_date,
                    'end_date' => $request->end_date,
                    'days_requested' => $daysRequested,
                    'reason' => $request->reason,
                    'status' => 'pending',
                ]);

                Log::info('Leave application submitted', [
                    'user_id' => $user->id,
                    'leave_request_id' => $leaveRequest->id,
                    'days' => $daysRequested
                ]);

                return $this->successResponse('Leave application submitted successfully', [
                    'leave_request_id' => $leaveRequest->id,
                    'days_requested' => $daysRequested,
                    'status' => 'pending',
                    'submitted_at' => $leaveRequest->created_at->format('Y-m-d H:i:s'),
                ]);
            });
        } catch (Exception $e) {
            Log::error('Leave application error', ['user_id' => Auth::id(), 'error' => $e->getMessage()]);
            return $this->serverErrorResponse('An error occurred while submitting leave application');
        }
    }

    /**
     * Apply for Manual Attendance
     * POST /api/manual-attendance/apply
     */
    public function applyManualAttendance(ManualAttendanceRequest $request)
    {
        try {
            return DB::transaction(function () use ($request) {
                $user = Auth::user();

                // Check if there's already a pending request for this date
                $existingRequest = AttendanceCorrection::where('user_id', $user->id)
                    ->where('request_date', $request->request_date)
                    ->where('status', 'pending')
                    ->first();

                if ($existingRequest) {
                    return $this->errorResponse(
                        'A manual attendance request for this date is already pending approval',
                        ['existing_request_id' => $existingRequest->id],
                        400
                    );
                }

                $correction = AttendanceCorrection::create([
                    'user_id' => $user->id,
                    'request_date' => $request->request_date,
                    'requested_check_in' => $request->request_date . ' ' . $request->requested_check_in . ':00',
                    'requested_check_out' => $request->request_date . ' ' . $request->requested_check_out . ':00',
                    'reason' => $request->reason,
                    'status' => 'pending',
                ]);

                Log::info('Manual attendance request submitted', [
                    'user_id' => $user->id,
                    'correction_id' => $correction->id,
                    'request_date' => $request->request_date
                ]);

                return $this->successResponse('Manual attendance request submitted for approval', [
                    'correction_id' => $correction->id,
                    'request_date' => $correction->request_date,
                    'status' => 'pending',
                    'submitted_at' => $correction->created_at->format('Y-m-d H:i:s'),
                ]);
            });
        } catch (Exception $e) {
            Log::error('Manual attendance error', ['user_id' => Auth::id(), 'error' => $e->getMessage()]);
            return $this->serverErrorResponse('An error occurred while submitting manual attendance request');
        }
    }
}
