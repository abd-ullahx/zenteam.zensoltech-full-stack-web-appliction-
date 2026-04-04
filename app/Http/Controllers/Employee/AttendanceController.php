<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceCorrection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function history()
    {
        $user = Auth::user();
        
        $attendances = Attendance::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(30);

        return view('employee.attendance.history', compact('attendances'));
    }

    public function calendar()
    {
        $user = Auth::user();
        
        $attendances = Attendance::where('user_id', $user->id)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->get();

        return view('employee.attendance.calendar', compact('attendances'));
    }

    public function show($date)
    {
        $user = Auth::user();
        
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', $date)
            ->first();

        if (!$attendance) {
            return back()->with('error', 'No attendance record found for this date.');
        }

        return view('employee.attendance.show', compact('attendance'));
    }

    public function correctionRequest()
    {
        $user = Auth::user();
        
        // Get recent attendance for the last 30 days
        $recentAttendances = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', '>=', now()->subDays(30))
            ->orderBy('created_at', 'desc')
            ->get();

        return view('employee.attendance.correction', compact('recentAttendances'));
    }

    public function submitCorrection(Request $request)
    {
        $request->validate([
            'attendance_date' => 'required|date|before_or_equal:today',
            'requested_check_in' => 'required|date_format:H:i',
            'requested_check_out' => 'required|date_format:H:i|after:requested_check_in',
            'reason' => 'required|string|max:500',
        ]);

        $user = Auth::user();
        
        // Check if attendance record exists for the date
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', $request->attendance_date)
            ->first();

        if (!$attendance) {
            return back()->with('error', 'No attendance record found for the selected date.');
        }

        // Check if correction request already exists and is pending
        $existingRequest = AttendanceCorrection::where('attendance_id', $attendance->id)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return back()->with('error', 'A correction request for this date is already pending.');
        }

        // Create correction request
        AttendanceCorrection::create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'requested_check_in' => $request->attendance_date . ' ' . $request->requested_check_in,
            'requested_check_out' => $request->attendance_date . ' ' . $request->requested_check_out,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return redirect()->route('employee.attendance.correction')
            ->with('success', 'Correction request submitted successfully. HR will review it shortly.');
    }

    public function correctionHistory()
    {
        $user = Auth::user();
        
        $corrections = AttendanceCorrection::where('user_id', $user->id)
            ->with('attendance')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('employee.attendance.correction_history', compact('corrections'));
    }

    public function monthlySummary(Request $request)
    {
        $user = Auth::user();
        
        $month = $request->month ?? now()->month;
        $year = $request->year ?? now()->year;

        $attendances = Attendance::where('user_id', $user->id)
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->get();

        // Calculate statistics
        $stats = [
            'total_days' => $attendances->count(),
            'present_days' => $attendances->whereNotNull('check_in_time')->count(),
            'absent_days' => $attendances->whereNull('check_in_time')->count(),
            'late_arrivals' => $attendances->filter(function($attendance) {
                return $attendance->check_in_time && 
                       $attendance->check_in_time->format('H:i') > '09:15';
            })->count(),
            'total_hours' => $attendances->sum(function($attendance) {
                if ($attendance->check_in_time && $attendance->check_out_time) {
                    return $attendance->check_in_time->diffInHours($attendance->check_out_time);
                }
                return 0;
            }),
            'avg_hours_per_day' => $attendances->whereNotNull('check_out_time')
                ->avg(function($attendance) {
                    return $attendance->check_in_time->diffInHours($attendance->check_out_time);
                }) ?? 0,
        ];

        $stats['attendance_rate'] = $stats['total_days'] > 0 ? 
            round(($stats['present_days'] / $stats['total_days']) * 100, 2) : 0;

        return view('employee.attendance.monthly_summary', compact('attendances', 'stats', 'month', 'year'));
    }

    public function markAttendance(Request $request)
    {
        $user = Auth::user();
        
        // Check if user is eligible for remote work
        $isRemoteEligible = $user->employeeProfile->remote_eligible ?? false;
        
        $request->validate([
            'attendance_type' => 'required|in:on_site,remote',
            'latitude' => 'required_if:attendance_type,on_site|numeric|between:-90,90',
            'longitude' => 'required_if:attendance_type,on_site|numeric|between:-180,180',
        ]);

        // Check if attendance already marked for today
        $existingAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->first();

        if ($existingAttendance) {
            return back()->with('error', 'Attendance already marked for today.');
        }

        // For on-site attendance, validate geo-fence
        if ($request->attendance_type === 'on_site') {
            // This would use the GeoFenceService to validate location
            // For now, we'll just proceed
        }

        Attendance::create([
            'user_id' => $user->id,
            'check_in_time' => now(),
            'attendance_type' => $request->attendance_type,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return back()->with('success', 'Attendance marked successfully.');
    }

    public function checkOut()
    {
        $user = Auth::user();
        
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->whereNull('check_out_time')
            ->first();

        if (!$attendance) {
            return back()->with('error', 'No active attendance found for today.');
        }

        $attendance->update([
            'check_out_time' => now(),
        ]);

        return back()->with('success', 'Checked out successfully.');
    }

    /**
     * Show attendance summary page with monthly filter
     */
    public function attendanceSummary(Request $request)
    {
        $user = Auth::user();
        
        // Get month filter (default to current month)
        $month = $request->input('month', now()->format('Y-m'));
        $monthDate = \Carbon\Carbon::parse($month);
        
        // Fetch attendance records for the selected month
        $attendances = Attendance::where('user_id', $user->id)
            ->whereMonth('created_at', $monthDate->month)
            ->whereYear('created_at', $monthDate->year)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Process attendance records with calculated fields
        $processedAttendances = $attendances->map(function($attendance) {
            $date = $attendance->created_at;
            $dayName = $date->format('l');
            $isWeekend = in_array($dayName, ['Saturday', 'Sunday']);
            
            if ($attendance->check_in_time && $attendance->check_out_time) {
                $hours = $attendance->check_in_time->diffInHours($attendance->check_out_time);
                $payrollHours = min($hours, 8);
                $status = 'present';
            } else {
                $hours = 0;
                $payrollHours = 0;
                $status = $isWeekend ? 'weekend' : 'absent';
            }
            
            return [
                'id' => $attendance->id,
                'date' => $date,
                'day_name' => $dayName,
                'check_in' => $attendance->check_in_time?->format('h:i A'),
                'check_out' => $attendance->check_out_time?->format('h:i A'),
                'break_duration' => $attendance->break_duration ?? '-',
                'hours' => $hours,
                'payroll_hours' => $payrollHours,
                'status' => $status,
                'is_weekend' => $isWeekend,
            ];
        });
        
        // Calculate summary statistics from processed data
        $totalWorkedHours = $processedAttendances->sum('hours');
        $totalPayrollHours = $processedAttendances->sum('payroll_hours');
        $presentDays = $processedAttendances->where('status', 'present')->count();
        $absentDays = $processedAttendances->where('status', 'absent')->count();
        
        // Get last 7 days of attendance for display
        $recentAttendances = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', '>=', now()->subDays(7))
            ->orderBy('created_at', 'desc')
            ->get()
            ->keyBy(function($item) {
                return $item->created_at->format('Y-m-d');
            });
        
        return view('employee.attendance-summary', compact(
            'processedAttendances',
            'recentAttendances',
            'totalWorkedHours',
            'totalPayrollHours',
            'presentDays',
            'absentDays',
            'month'
        ));
    }

    /**
     * Show manual attendance request form
     */
    public function manualAttendance()
    {
        return view('employee.manual-attendance');
    }

    /**
     * Show apply for manual attendance form
     */
    public function applyManualAttendance()
    {
        return view('employee.apply-manual-attendance');
    }
}
