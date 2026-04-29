<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceCorrection;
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
            ->orderBy('created_at', 'desc')
            ->paginate(30);

        return response()->json($attendances);
    }

    // ✅ Calendar
    public function calendar()
    {
        $user = Auth::user();

        $attendances = Attendance::where('user_id', $user->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->get();

        return response()->json($attendances);
    }

    // ✅ Show by Date
    public function show($date)
    {
        $user = Auth::user();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', $date)
            ->first();

        if (!$attendance) {
            return response()->json(['error' => 'No record found'], 404);
        }

        return response()->json($attendance);
    }

    // ✅ Correction Request Page Data
    public function correctionRequest()
    {
        $user = Auth::user();

        $recentAttendances = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', '>=', now()->subDays(30))
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($recentAttendances);
    }

    // ✅ Submit Correction
    public function submitCorrection(Request $request)
    {
        $request->validate([
            'attendance_date' => 'required|date|before_or_equal:today',
            'requested_check_in' => 'required|date_format:H:i',
            'requested_check_out' => 'required|date_format:H:i|after:requested_check_in',
            'reason' => 'required|string|max:500',
        ]);

        $user = Auth::user();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', $request->attendance_date)
            ->first();

        if (!$attendance) {
            return response()->json(['error' => 'No attendance record'], 404);
        }

        $existingRequest = AttendanceCorrection::where('attendance_id', $attendance->id)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return response()->json(['error' => 'Request already pending'], 400);
        }

        $correction = AttendanceCorrection::create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'requested_check_in' => $request->attendance_date . ' ' . $request->requested_check_in,
            'requested_check_out' => $request->attendance_date . ' ' . $request->requested_check_out,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        $this->auditService->logAttendanceCorrection($attendance, $correction);

        $admins = \App\Models\User::whereIn('role', ['admin', 'hr'])->get();
        foreach ($admins as $admin) {
            Notification::notifyNewAttendanceCorrection($admin->id, $correction, $user);
        }

        return response()->json([
            'message' => 'Correction request submitted',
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

        return response()->json($corrections);
    }

    // ✅ Monthly Summary
    public function monthlySummary(Request $request)
    {
        $user = Auth::user();

        $month = $request->month ?? now()->month;
        $year = $request->year ?? now()->year;

        $attendances = Attendance::where('user_id', $user->id)
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->get();

        $stats = [
            'total_days' => $attendances->count(),
            'present_days' => $attendances->whereNotNull('check_in_time')->count(),
            'absent_days' => $attendances->whereNull('check_in_time')->count(),
            'late_arrivals' => $attendances->filter(fn($a) =>
                $a->check_in_time && $a->check_in_time->format('H:i') > '09:15'
            )->count(),
            'total_hours' => $attendances->sum(fn($a) =>
                $a->check_in_time && $a->check_out_time
                    ? $a->check_in_time->diffInHours($a->check_out_time)
                    : 0
            ),
            'avg_hours_per_day' => $attendances->whereNotNull('check_out_time')
                ->avg(fn($a) => $a->check_in_time->diffInHours($a->check_out_time)) ?? 0,
        ];

        $stats['attendance_rate'] = $stats['total_days'] > 0
            ? round(($stats['present_days'] / $stats['total_days']) * 100, 2)
            : 0;

        return response()->json([
            'attendances' => $attendances,
            'stats' => $stats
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
                ->whereDate('created_at', today())
                ->first();

            if ($existing) {
                return response()->json(['error' => 'Already marked'], 400);
            }

            $attendance = Attendance::create([
                'user_id' => $user->id,
                'check_in_time' => now(),
                'attendance_type' => $request->attendance_type,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);

            return response()->json([
                'message' => 'Check-in successful',
                'data' => $attendance
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed'], 500);
        }
    }

    // ✅ Check-out
    public function checkOut()
    {
        try {
            $user = Auth::user();

            $attendance = Attendance::where('user_id', $user->id)
                ->whereDate('created_at', today())
                ->whereNull('check_out_time')
                ->first();

            if (!$attendance) {
                return response()->json(['error' => 'No active record'], 404);
            }

            $attendance->update([
                'check_out_time' => now(),
            ]);

            $hours = $attendance->check_in_time->diffInHours(now());

            return response()->json([
                'message' => 'Checked out',
                'hours_worked' => $hours
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed'], 500);
        }
    }

    // ✅ Manual Attendance List
    public function manualAttendance(Request $request)
    {
        $user = Auth::user();

        $month = $request->month ?? now()->format('Y-m');

        $query = AttendanceCorrection::where('user_id', $user->id)
            ->orderBy('created_at', 'desc');

        if ($month) {
            $monthDate = Carbon::parse($month);
            $query->whereYear('request_date', $monthDate->year)
                  ->whereMonth('request_date', $monthDate->month);
        }

        return response()->json($query->get());
    }

    // ✅ Store Manual Attendance
    public function storeApplyManualAttendance(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'date' => 'required|date',
            'attendance_type' => 'required',
            'check_in_time' => 'required',
            'check_out_time' => 'required|after:check_in_time',
            'reason' => 'required'
        ]);

        $attendance = Attendance::firstOrCreate(
            ['user_id' => $user->id, 'date' => $request->date]
        );

        $correction = AttendanceCorrection::create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'request_date' => $request->date,
            'attendance_type' => $request->attendance_type,
            'requested_check_in' => $request->date . ' ' . $request->check_in_time,
            'requested_check_out' => $request->date . ' ' . $request->check_out_time,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Manual request submitted',
            'data' => $correction
        ]);
    }

    // ✅ Delete Manual Attendance
    public function destroyManualAttendance(AttendanceCorrection $attendanceCorrection)
    {
        if ($attendanceCorrection->status !== 'pending') {
            return response()->json(['error' => 'Cannot delete'], 400);
        }

        $attendanceCorrection->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}