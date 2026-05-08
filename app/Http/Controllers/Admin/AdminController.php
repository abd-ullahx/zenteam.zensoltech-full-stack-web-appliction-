<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\AttendanceCorrection;
use App\Models\AuditLog;
use App\Models\User;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_projects' => \App\Models\Project::count(),
            'pending_approvals' => LeaveRequest::where('status', 'pending')->count() + AttendanceCorrection::where('status', 'pending')->count(),
            'active_employees' => User::where('role', 'employee')->where('status', 'active')->count(),
            'total_candidates' => JobApplication::count(),
            'new_leaves' => LeaveRequest::where('status', 'pending')->count(),
        ];
        
        // Recent Activities (Audit Logs)
        $recentActivities = AuditLog::with('user')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();
            
        // Recent User Registrations
        $recentUsers = User::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Attendance Trends (Last 5 days)
        $attendanceTrends = [];
        for ($i = 4; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dayName = $date->format('D');
            
            $presentCount = Attendance::whereDate('date', $date)->count();
            $totalCount = User::where('role', 'employee')->where('status', 'active')->count();
            $absentCount = max(0, $totalCount - $presentCount);
            
            $attendanceTrends[] = [
                'day' => $dayName,
                'present' => $presentCount,
                'absent' => $absentCount,
                'present_percent' => $totalCount > 0 ? ($presentCount / $totalCount) * 100 : 0,
                'absent_percent' => $totalCount > 0 ? ($absentCount / $totalCount) * 100 : 0,
            ];
        }

        return view('Admin.dashboard', compact('stats', 'recentActivities', 'recentUsers', 'attendanceTrends'));
    }

    public function candidates()
    {
        $applications = JobApplication::with(['candidate', 'jobPosition'])->latest()->paginate(20);
        return view('Admin.condidates', compact('applications'));
    }

    public function approval()
    {
        $leaveRequests = LeaveRequest::with(['user', 'leaveType'])->where('status', 'pending')->get();
        $attendanceCorrections = AttendanceCorrection::with('user')->where('status', 'pending')->get();
        
        return view('Admin.approval', compact('leaveRequests', 'attendanceCorrections'));
    }

    public function attendance()
    {
        $attendances = Attendance::with('user')->latest()->paginate(20);
        return view('Admin.attendance', compact('attendances'));
    }

    public function auditLogs()
    {
        $logs = AuditLog::with('user')->latest()->paginate(50);
        return view('Admin.auditlog', compact('logs'));
    }

    public function auditlog()
    {
        $logs = AuditLog::with('user')->latest()->paginate(50);
        return view('Admin.auditlog', compact('logs'));
    }

    public function leavea()
    {
        $leaves = LeaveRequest::with(['user', 'leaveType'])->latest()->paginate(20);
        return view('Admin.leavea', compact('leaves'));
    }

    public function reports()
    {
        return view('Admin.reports');
    }

    public function setting()
    {
        return view('Admin.setting');
    }

    public function settings()
    {
        return view('Admin.setting');
    }

    public function workflow()
    {
        return view('Admin.workflow');
    }
}
