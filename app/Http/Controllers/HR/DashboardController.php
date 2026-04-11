<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\JobPosition;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get dashboard stats
        $stats = $this->getDashboardStats();
        
        // Get recent activities
        $recentActivities = $this->getRecentActivities();
        
        // Get chart data
        $chartData = $this->getChartData();

        return view('hr.dashboard', compact(
            'stats',
            'recentActivities',
            'chartData'
        ));
    }

    /**
     * Get dashboard stats for HR
     */
    private function getDashboardStats()
    {
        return Cache::remember('hr_dashboard_stats', 300, function() {
            return [
                'total_employees' => User::where('role', 'employee')->count(),
                'active_employees' => User::where('role', 'employee')->where('status', 'active')->count(),
                'pending_leaves' => LeaveRequest::where('status', 'pending')->count(),
                'today_attendance' => Attendance::whereDate('date', today())->whereNotNull('check_in')->count(),
                'open_positions' => JobPosition::where('status', 'open')->count(),
                'pending_applications' => JobApplication::whereIn('status', ['submitted', 'under_review'])->count(),
            ];
        });
    }

    /**
     * Get chart data for HR dashboard
     */
    private function getChartData()
    {
        return Cache::remember('hr_chart_data', 300, function() {
            // Monthly attendance data (last 6 months)
            $attendanceLabels = [];
            $presentDays = [];
            $absentDays = [];
            
            for ($i = 5; $i >= 0; $i--) {
                $month = now()->subMonths($i);
                $attendanceLabels[] = $month->format('M');
                
                $totalEmployees = User::where('role', 'employee')->count();
                $workingDays = 22; // Approximate working days per month
                
                $presentCount = Attendance::whereMonth('date', $month->month)
                    ->whereYear('date', $month->year)
                    ->whereNotNull('check_out')
                    ->count();
                
                $expectedAttendance = $totalEmployees * $workingDays;
                $absentCount = max(0, $expectedAttendance - $presentCount);
                
                $presentDays[] = $presentCount;
                $absentDays[] = $absentCount;
            }
            
            // Leave statistics
            $leaveStats = [
                'approved' => LeaveRequest::where('status', 'approved')->count(),
                'pending' => LeaveRequest::where('status', 'pending')->count(),
                'rejected' => LeaveRequest::where('status', 'rejected')->count(),
            ];
            
            return [
                'attendance' => [
                    'labels' => $attendanceLabels,
                    'present' => $presentDays,
                    'absent' => $absentDays,
                ],
                'leave' => $leaveStats,
            ];
        });
    }

    /**
     * Get recent activities for HR dashboard
     */
    private function getRecentActivities()
    {
        $activities = [];
        
        // Recent leave requests
        $recentLeaves = LeaveRequest::with(['user', 'leaveType'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        foreach ($recentLeaves as $leave) {
            $activities[] = [
                'type' => 'leave',
                'title' => 'New Leave Request',
                'description' => $leave->user->name . ' requested ' . $leave->leaveType->name,
                'time' => $leave->created_at,
                'status' => $leave->status,
            ];
        }
        
        // Sort by time (newest first) and take top 6
        usort($activities, function($a, $b) {
            return $b['time']->timestamp - $a['time']->timestamp;
        });
        
        return array_slice($activities, 0, 6);
    }

    /**
     * Employee Management
     */
    public function employees()
    {
        return view('hr.employees');
    }

    public function createEmployee()
    {
        return view('hr.employees-create');
    }

    public function editEmployee($employee)
    {
        return view('hr.employees-edit', compact('employee'));
    }

    /**
     * Attendance Management
     */
    public function attendance()
    {
        return view('hr.attendance');
    }

    public function attendanceReport()
    {
        return view('hr.attendance-report');
    }

    /**
     * Leave Management
     */
    public function leaves()
    {
        return view('hr.leaves');
    }

    public function leaveRequests()
    {
        return view('hr.leaves-requests');
    }

    public function approveLeave($leaveRequest)
    {
        // TODO: Implement leave approval
        return redirect()->back()->with('success', 'Leave request approved.');
    }

    public function rejectLeave($leaveRequest)
    {
        // TODO: Implement leave rejection
        return redirect()->back()->with('success', 'Leave request rejected.');
    }

    /**
     * Recruitment
     */
    public function recruitment()
    {
        return view('hr.recruitment');
    }

    public function jobPostings()
    {
        return view('hr.job-postings');
    }

    public function applications()
    {
        return view('hr.applications');
    }

    /**
     * Documents
     */
    public function documents()
    {
        return view('hr.documents');
    }

    /**
     * Reports
     */
    public function reports()
    {
        return view('hr.reports');
    }

    /**
     * Candidates
     */
    public function candidates()
    {
        return view('hr.candidates');
    }

    /**
     * Interviews
     */
    public function interviews()
    {
        return view('hr.interviews');
    }

    /**
     * Offers
     */
    public function offers()
    {
        return view('hr.offers');
    }

    /**
     * Verification
     */
    public function verification()
    {
        return view('hr.verification');
    }

    /**
     * Manual Requests
     */
    public function manualRequests()
    {
        return view('hr.manual-requests');
    }

    /**
     * Notifications
     */
    public function notifications()
    {
        return view('hr.notifications');
    }

    /**
     * Audit Logs
     */
    public function auditLogs()
    {
        return view('hr.audit-logs');
    }

    /**
     * Profile & Settings
     */
    public function profile()
    {
        return view('hr.profile');
    }

    public function settings()
    {
        return view('hr.settings');
    }
}
