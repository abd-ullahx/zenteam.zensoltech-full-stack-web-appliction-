<?php

namespace App\Http\Controllers\Employee;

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
        $correction = AttendanceCorrection::create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'requested_check_in' => $request->attendance_date . ' ' . $request->requested_check_in,
            'requested_check_out' => $request->attendance_date . ' ' . $request->requested_check_out,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        // Log the correction request
        $this->auditService->logAttendanceCorrection($attendance, $correction);

        // Notify HR/Admins about new attendance correction request
        $admins = \App\Models\User::whereIn('role', ['admin', 'hr'])->get();
        foreach ($admins as $admin) {
            Notification::notifyNewAttendanceCorrection($admin->id, $correction, $user);
        }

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
        try {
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

            $attendance = Attendance::create([
                'user_id' => $user->id,
                'check_in_time' => now(),
                'attendance_type' => $request->attendance_type,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);

            // Note: User already sees flash message, no self-notification needed

            return back()->with('success', 'Check-in marked successfully at ' . now()->format('h:i A'));
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to mark attendance. Please try again.');
        }
    }

    public function checkOut()
    {
        try {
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

            // Calculate hours worked
            $hoursWorked = $attendance->check_in_time->diffInHours(now());

            // Note: User already sees flash message, no self-notification needed

            return back()->with('success', 'Checked out successfully. Hours worked: ' . $hoursWorked);
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to check out. Please try again.');
        }
    }

    /**
     * Show attendance summary page with monthly filter
     */
    public function attendanceSummary(Request $request)
    {
        $user = Auth::user();
        
        // Get month filter (default to current month)
        $month = $request->input('month', now()->format('Y-m'));
        
        // Validate month format
        try {
            $monthDate = \Carbon\Carbon::createFromFormat('Y-m', $month);
            if (!$monthDate) {
                throw new \Exception('Invalid month format');
            }
        } catch (\Exception $e) {
            $monthDate = now();
            $month = $monthDate->format('Y-m');
        }
        
        // Set date range for the selected month
        $startOfMonth = $monthDate->copy()->startOfMonth();
        $endOfMonth = $monthDate->copy()->endOfMonth();
        
        // Fetch attendance records for the selected month (using date range for better performance)
        $attendances = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', '>=', $startOfMonth)
            ->whereDate('created_at', '<=', $endOfMonth)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Process attendance records with calculated fields
        // Group by date and take the most recent record for each day to prevent duplicates
        $processedAttendances = $attendances->groupBy(function($attendance) {
            return $attendance->created_at->format('Y-m-d');
        })->map(function($dayAttendances) {
            // Take the most recent attendance record for each day
            $attendance = $dayAttendances->sortByDesc('created_at')->first();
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
        })->values(); // Reset array keys after grouping
        
        // Calculate summary statistics from processed data
        $totalWorkedHours = $processedAttendances->sum('hours');
        $totalPayrollHours = $processedAttendances->sum('payroll_hours');
        $presentDays = $processedAttendances->where('status', 'present')->count();
        $absentDays = $processedAttendances->where('status', 'absent')->count();
        
        // Add flash message if no records found
        if ($processedAttendances->isEmpty()) {
            session()->flash('info', 'No attendance records found for ' . $monthDate->format('F Y') . '.');
        }
        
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
     * Show manual attendance request form with user's requests
     */
    public function manualAttendance(Request $request)
    {
        $user = Auth::user();
        
        // Get month filter (default to current month)
        $month = $request->input('month', now()->format('Y-m'));
        
        // Validate month format
        if (!empty($month)) {
            try {
                $monthDate = \Carbon\Carbon::createFromFormat('Y-m', $month);
                if (!$monthDate) {
                    throw new \Exception('Invalid month format');
                }
            } catch (\Exception $e) {
                // Invalid month format, reset to current month
                $month = now()->format('Y-m');
                session()->flash('warning', 'Invalid month format. Showing current month.');
            }
        } else {
            // If empty, default to current month
            $month = now()->format('Y-m');
        }
        
        // Get user's manual attendance requests
        $query = AttendanceCorrection::where('user_id', $user->id)
            ->orderBy('created_at', 'desc');
        
        // Filter by selected month (default is current month)
        if (!empty($month)) {
            $monthDate = \Carbon\Carbon::parse($month);
            $query->whereYear('request_date', $monthDate->year)
                  ->whereMonth('request_date', $monthDate->month);
        }
        
        $manualAttendanceRequests = $query->get();
        
        // Flash message if no requests found for filtered month
        if ($manualAttendanceRequests->isEmpty()) {
            $monthLabel = \Carbon\Carbon::parse($month)->format('F Y');
            session()->flash('info', 'No manual attendance requests found for ' . $monthLabel . '.');
        }
        
        return view('employee.manual-attendance', compact('manualAttendanceRequests', 'month'));
    }

    /**
     * Show apply for manual attendance form
     */
    public function applyManualAttendance()
    {
        return view('employee.apply-manual-attendance');
    }

    /**
     * Store manual attendance application
     */
    public function storeApplyManualAttendance(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'date' => 'required|date|before_or_equal:today',
            'attendance_type' => 'required|in:missed_check_in,missed_check_out,missed_both',
            'check_in_time' => 'required|date_format:H:i',
            'check_out_time' => 'required|date_format:H:i|after:check_in_time',
            'reason' => 'required|string|max:1000',
        ]);

        // Check if attendance already exists for this date
        $existingAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', $request->date)
            ->first();

        // Check if a correction request already exists for this date
        if ($existingAttendance) {
            $existingCorrection = AttendanceCorrection::where('attendance_id', $existingAttendance->id)
                ->where('user_id', $user->id)
                ->where('status', 'pending')
                ->first();

            if ($existingCorrection) {
                return back()->with('error', 'A correction request is already pending for this date.');
            }
        }

        // If no attendance exists, create a placeholder attendance record
        if (!$existingAttendance) {
            $existingAttendance = Attendance::create([
                'user_id' => $user->id,
                'date' => $request->date,
                'month' => \Carbon\Carbon::parse($request->date)->format('F Y'),
                'check_in' => null,
                'check_out' => null,
                'attendance_type' => 'on_site',
            ]);
        }

        // Create correction request
        $correction = AttendanceCorrection::create([
            'attendance_id' => $existingAttendance->id,
            'user_id' => $user->id,
            'request_date' => $request->date,
            'attendance_type' => $request->attendance_type,
            'requested_check_in' => $request->date . ' ' . $request->check_in_time,
            'requested_check_out' => $request->date . ' ' . $request->check_out_time,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        // Notify HR/Admins about new manual attendance request
        $admins = \App\Models\User::whereIn('role', ['admin', 'hr'])->get();
        foreach ($admins as $admin) {
            Notification::notifyNewAttendanceCorrection($admin->id, $correction, $user);
        }

        return redirect()->route('employee.manual-attendance')
            ->with('success', 'Manual attendance request submitted successfully. HR will review it shortly.');
    }

    /**
     * Delete manual attendance request
     */
    public function destroyManualAttendance(AttendanceCorrection $attendanceCorrection)
    {
        $user = Auth::user();
        
        // Ensure user can only delete their own requests
        if ($attendanceCorrection->user_id !== $user->id) {
            return back()->with('error', 'Unauthorized action.');
        }
        
        // Only allow deletion of pending requests
        if ($attendanceCorrection->status !== 'pending') {
            return back()->with('error', 'Only pending requests can be deleted.');
        }
        
        $attendanceCorrection->delete();
        
        return redirect()->route('employee.manual-attendance')
            ->with('success', 'Manual attendance request deleted successfully.');
    }

    /**
     * Get recent manual attendance activities for dashboard
     */
    public static function getRecentActivities($userId, $limit = 3)
    {
        $activities = [];
        
        $manualAttendance = AttendanceCorrection::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->take($limit)
            ->get();

        foreach ($manualAttendance as $request) {
            $activities[] = [
                'type' => 'manual_attendance',
                'title' => 'Manual Attendance ' . ucfirst($request->status),
                'description' => 'Request for ' . $request->request_date->format('M d, Y'),
                'time' => $request->created_at,
                'icon' => 'fa-fingerprint',
                'badge_class' => 'badge-soft-warning'
            ];
        }
        
        return $activities;
    }
}
