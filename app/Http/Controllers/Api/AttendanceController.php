<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceCorrection;
use App\Models\GeoFence;
use App\Models\Notification;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    protected $auditService;

    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
    }

    // ✅ Attendance History
    public function history()
    {
        $user = Auth::user();

        $attendances = Attendance::where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->paginate(30);

        $attendances->getCollection()->transform(function($attendance) {
            $data = $attendance->toArray();
            $data['check_in'] = $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->timezone('Asia/Karachi')->format('g:i A') : null;
            $data['check_out'] = $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->timezone('Asia/Karachi')->format('g:i A') : null;
            return $data;
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Attendance history retrieved.',
            'data' => $attendances
        ]);
    }

    // ✅ Calendar
    public function calendar()
    {
        $user = Auth::user();

        $attendances = Attendance::where('user_id', $user->id)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->get()
            ->map(function($attendance) {
                $data = $attendance->toArray();
                $data['check_in'] = $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->timezone('Asia/Karachi')->format('g:i A') : null;
                $data['check_out'] = $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->timezone('Asia/Karachi')->format('g:i A') : null;
                return $data;
            });

        return response()->json([
            'status' => 'success',
            'message' => 'Calendar data retrieved.',
            'data' => $attendances
        ]);
    }

    // ✅ Show by Date
    public function show($date)
    {
        $user = Auth::user();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $date)
            ->first();

        if (!$attendance) {
            return response()->json(['error' => 'No record found'], 404);
        }

        $data = $attendance->toArray();
        $data['check_in'] = $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->timezone('Asia/Karachi')->format('g:i A') : null;
        $data['check_out'] = $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->timezone('Asia/Karachi')->format('g:i A') : null;

        return response()->json([
            'status' => 'success',
            'message' => 'Attendance record found.',
            'data' => $data
        ]);
    }



    // ✅ Submit Correction / Manual Attendance
    public function submitCorrection(Request $request)
    {
        $request->validate([
            'date' => 'required|date|before_or_equal:today',
            'check_in_time' => 'required|date_format:H:i',
            'check_out_time' => 'required|date_format:H:i|after:check_in_time',
            'attendance_type' => 'nullable|string',
            'reason' => 'required|string|max:500',
        ]);

        $user = Auth::user();

        // Find existing or create a new empty attendance record for this date
        $attendance = Attendance::firstOrCreate(
            ['user_id' => $user->id, 'date' => $request->date],
            ['month' => \Carbon\Carbon::parse($request->date)->format('F'), 'attendance_type' => $request->attendance_type ?? 'on_site']
        );

        $existingRequest = AttendanceCorrection::where('attendance_id', $attendance->id)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return response()->json([
                'status' => 'error',
                'message' => 'A request for this date is already pending.'
            ], 400);
        }

        // Determine correction type based on existing record
        $correctionType = 'missed_both';
        if ($attendance->check_in && !$attendance->check_out) {
            $correctionType = 'missed_check_out';
        } elseif (!$attendance->check_in && $attendance->check_out) {
            $correctionType = 'missed_check_in';
        }

        $correction = AttendanceCorrection::create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'request_date' => $request->date,
            'attendance_type' => $correctionType,
            'original_check_in' => $attendance->check_in,
            'original_check_out' => $attendance->check_out,
            'requested_check_in' => $request->date . ' ' . $request->check_in_time,
            'requested_check_out' => $request->date . ' ' . $request->check_out_time,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        $this->auditService->logAttendanceCorrection($attendance, $correction);

        $admins = \App\Models\User::whereIn('role', ['admin', 'hr'])->get();
        foreach ($admins as $admin) {
            Notification::notifyNewAttendanceCorrection($admin->id, $correction, $user);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Attendance request submitted successfully.',
            'data' => $correction
        ]);
    }

    // ✅ Correction History
    public function correctionHistory()
    {
        $user = Auth::user();

        $corrections = AttendanceCorrection::where('user_id', $user->id)
            ->with('attendance')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json([
            'status' => 'success',
            'message' => 'Correction history retrieved.',
            'data' => $corrections
        ]);
    }

    // ✅ Monthly Summary
    public function monthlySummary(Request $request)
    {
        $user = Auth::user();

        $month = $request->month ?? now()->month;
        $year = $request->year ?? now()->year;

        $attendances = Attendance::where('user_id', $user->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();

        $stats = [
            'total_days' => $attendances->count(),
            'present_days' => $attendances->whereNotNull('check_in')->count(),
            'absent_days' => $attendances->whereNull('check_in')->count(),
            'late_arrivals' => $attendances->filter(function($a) {
                return $a->check_in && \Carbon\Carbon::parse($a->check_in)->format('H:i') > '09:15';
            })->count(),
            'total_hours' => $attendances->sum(function($a) {
                return $a->check_in && $a->check_out
                    ? \Carbon\Carbon::parse($a->check_in)->diffInHours(\Carbon\Carbon::parse($a->check_out))
                    : 0;
            }),
            'avg_hours_per_day' => $attendances->whereNotNull('check_out')
                ->avg(function($a) {
                    return \Carbon\Carbon::parse($a->check_in)->diffInHours(\Carbon\Carbon::parse($a->check_out));
                }) ?? 0,
        ];

        $stats['attendance_rate'] = $stats['total_days'] > 0
            ? round(($stats['present_days'] / $stats['total_days']) * 100, 2)
            : 0;

        return response()->json([
            'status' => 'success',
            'message' => 'Monthly summary calculated.',
            'data' => [
                'attendances' => $attendances,
                'stats' => $stats
            ]
        ]);
    }

    // ✅ Check-in
    public function markAttendance(Request $request)
    {
        try {
            $user = Auth::user();

            $request->validate([
                'attendance_type' => 'required|in:on_site,remote',
                'latitude' => 'required_if:attendance_type,on_site|numeric',
                'longitude' => 'required_if:attendance_type,on_site|numeric',
            ]);

            $existing = Attendance::where('user_id', $user->id)
                ->whereDate('date', today())
                ->first();

            if ($existing) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You have already marked your attendance for today.'
                ], 400);
            }

            // 📍 Geo-fencing Validation
            if ($request->attendance_type === 'on_site') {
                $locationData = GeoFence::validateLocation($request->latitude, $request->longitude);
                if (!$locationData['valid']) {
                    return response()->json([
                        'error' => 'Geofence check failed',
                        'message' => 'You are outside the allowed office area (' . $locationData['distance'] . 'm away).',
                        'distance' => $locationData['distance']
                    ], 403);
                }
            }

            $attendance = Attendance::create([
                'user_id' => $user->id,
                'date' => today(),
                'month' => now()->format('F'),
                'check_in' => now(),
                'attendance_type' => $request->attendance_type,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);

            $responseData = $attendance->toArray();
            $checkInParsed = \Carbon\Carbon::parse($attendance->check_in)->timezone('Asia/Karachi');
            $responseData['check_in_time_formatted'] = $checkInParsed->format('g:i A');
            $responseData['check_in'] = $checkInParsed->format('g:i A'); // Override for app display

            return response()->json([
                'status' => 'success',
                'message' => 'Attendance marked successfully. Have a productive day!',
                'data' => $responseData
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'We encountered an issue while marking your attendance.',
                'debug' => $e->getMessage()
            ], 500);
        }
    }

    // ✅ Check-out
    public function checkOut()
    {
        try {
            $user = Auth::user();

            $attendance = Attendance::where('user_id', $user->id)
                ->whereDate('date', today())
                ->first();

            if (!$attendance) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No active record found for today.'
                ], 200);
            }
            
            if ($attendance->check_out_count >= 4) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Checkout limit reached for today'
                ], 200);
            }

            $checkOutTime = now();
            
            // Safe parse in case check_in is returned as a string
            $checkInTime = \Carbon\Carbon::parse($attendance->check_in);
            $hours = round($checkInTime->floatDiffInHours($checkOutTime), 2);
            
            $newCount = ($attendance->check_out_count ?? 0) + 1;

            $attendance->update([
                'check_out' => $checkOutTime,
                'total_hours' => $hours,
                'check_out_count' => $newCount
            ]);
            
            $remaining = 4 - $newCount;

            return response()->json([
                'status' => 'success',
                'message' => "Check-out successful. You have $remaining checkouts remaining for today.",
                'remaining_checkouts' => $remaining,
                'data' => [
                    'hours_worked' => $hours,
                    'check_out_time' => $checkOutTime->timezone('Asia/Karachi')->format('g:i A'),
                    'remaining_checkouts' => $remaining
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to process check-out.',
                'debug' => $e->getMessage()
            ], 500);
        }
    }

    // ✅ Delete Correction / Manual Request
    public function destroyCorrection(AttendanceCorrection $attendanceCorrection)
    {
        if ($attendanceCorrection->status !== 'pending') {
            return response()->json([
                'status' => 'error',
                'message' => 'Cannot delete this request as it is no longer pending'
            ], 400);
        }

        $attendanceCorrection->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Deleted successfully'
        ]);
    }
}