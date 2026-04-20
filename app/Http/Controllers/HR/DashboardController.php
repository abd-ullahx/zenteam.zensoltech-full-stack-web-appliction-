<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Models\Attendance;
use App\Models\AttendanceCorrection;
use App\Models\LeaveRequest;
use App\Models\JobPosition;
use App\Models\JobApplication;
use App\Models\Interview;
use App\Models\Notification;
use App\Models\LeaveType;
use Illuminate\Http\Request;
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
        
        // Get leave distribution for current month
        $leaveDistribution = $this->getLeaveDistribution();
        
        // Get pending approvals
        $pendingApprovals = $this->getPendingApprovals();

        return view('hr.dashboard', compact(
            'stats',
            'recentActivities',
            'chartData',
            'leaveDistribution',
            'pendingApprovals'
        ));
    }

    /**
     * Get dashboard stats for HR
     */
    private function getDashboardStats()
    {
        return Cache::remember('hr_dashboard_stats', 300, function() {
            $totalEmployees = User::where('role', 'employee')->count();
            $activeEmployees = User::where('role', 'employee')->where('status', 'active')->count();
            $pendingLeaves = LeaveRequest::where('status', 'pending')->count();
            $todayAttendance = Attendance::whereDate('date', today())->whereNotNull('check_in')->count();
            $openPositions = JobPosition::where('status', 'open')->count();
            $pendingApplications = JobApplication::whereIn('status', ['submitted', 'under_review'])->count();
            $totalApplicants = JobApplication::count();
            $interviewsToday = Interview::whereDate('scheduled_at', today())->where('status', 'scheduled')->count();
            
            // Past scheduled interviews that need outcome marking
            $pendingInterviews = Interview::where('status', 'scheduled')
                ->where('scheduled_at', '<', now()->startOfDay())
                ->count();
            
            // Calculate actions needed (sum of pending items that require attention)
            $actionsNeeded = $pendingLeaves + $pendingApplications + $interviewsToday + $pendingInterviews;
            
            // Calculate month-over-month changes
            $lastMonthEmployees = User::where('role', 'employee')->whereMonth('created_at', now()->subMonth()->month)->count();
            $employeesThisMonth = User::where('role', 'employee')->whereMonth('created_at', now()->month)->count();
            $newHiresThisMonth = $employeesThisMonth;
            
            return [
                'total_employees' => $totalEmployees,
                'active_employees' => $activeEmployees,
                'pending_leaves' => $pendingLeaves,
                'today_attendance' => $todayAttendance,
                'open_positions' => $openPositions,
                'pending_applications' => $pendingApplications,
                'total_applicants' => $totalApplicants,
                'interviews_today' => $interviewsToday,
                'pending_interviews' => $pendingInterviews,
                'actions_needed' => $actionsNeeded,
                'new_hires_this_month' => $newHiresThisMonth,
            ];
        });
    }

    /**
     * Get chart data for HR dashboard
     */
    private function getChartData()
    {
        return Cache::remember('hr_chart_data', 300, function() {
            // Weekly attendance trend (Mon-Fri)
            $weekDays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'];
            $weeklyPresent = [];
            $weeklyAbsent = [];
            
            $startOfWeek = now()->startOfWeek();
            for ($i = 0; $i < 5; $i++) {
                $date = $startOfWeek->copy()->addDays($i);
                $totalEmployees = User::where('role', 'employee')->where('status', 'active')->count();
                
                $presentCount = Attendance::whereDate('date', $date)
                    ->whereNotNull('check_in')
                    ->count();
                
                $absentCount = max(0, $totalEmployees - $presentCount);
                
                $weeklyPresent[] = $presentCount;
                $weeklyAbsent[] = $absentCount;
            }
            
            // Recruitment Pipeline data
            $recruitmentPipeline = [
                'Applied' => JobApplication::where('status', 'submitted')->count(),
                'Screened' => JobApplication::whereIn('status', ['under_review', 'shortlisted'])->count(),
                'Interview' => JobApplication::where('status', 'interview_scheduled')->count(),
                'Offer' => JobApplication::where('status', 'selected')->count(),
                'Hired' => User::where('role', 'employee')->whereMonth('created_at', now()->month)->count(),
            ];
            
            return [
                'weekly_attendance' => [
                    'labels' => $weekDays,
                    'present' => $weeklyPresent,
                    'absent' => $weeklyAbsent,
                ],
                'recruitment_pipeline' => $recruitmentPipeline,
            ];
        });
    }
    
    /**
     * Get leave distribution by type for current month
     */
    private function getLeaveDistribution()
    {
        return Cache::remember('hr_leave_distribution', 300, function() {
            $leaveTypes = LeaveType::where('is_active', true)->get();
            $distribution = [];
            
            foreach ($leaveTypes as $type) {
                $count = LeaveRequest::where('leave_type_id', $type->id)
                    ->whereMonth('start_date', now()->month)
                    ->whereYear('start_date', now()->year)
                    ->where('status', 'approved')
                    ->count();
                
                $distribution[] = [
                    'name' => $type->name,
                    'count' => $count,
                    'color' => $this->getLeaveTypeColor($type->name),
                ];
            }
            
            return $distribution;
        });
    }
    
    /**
     * Get color for leave type
     */
    private function getLeaveTypeColor($name)
    {
        return match(strtolower($name)) {
            'casual leave' => '#6366f1',
            'sick leave' => '#ef4444',
            'annual leave' => '#10b981',
            'other' => '#f59e0b',
            default => '#6b7280',
        };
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
            ->take(6)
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
        
        return $activities;
    }
    
    /**
     * Get pending approvals for HR dashboard
     */
    private function getPendingApprovals()
    {
        $approvals = [];
        
        // Pending leave requests
        $pendingLeaves = LeaveRequest::with(['user', 'leaveType'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        foreach ($pendingLeaves as $leave) {
            $approvals[] = [
                'id' => $leave->id,
                'type' => 'leave',
                'user_name' => $leave->user->name,
                'user_initials' => $this->getInitials($leave->user->name),
                'title' => $leave->leaveType->name,
                'details' => 'Leave Request • ' . $leave->days_requested . ' days',
                'request_date' => $leave->created_at,
                'approve_route' => route('hr.leaves.approve', $leave->id),
                'reject_route' => route('hr.leaves.reject', $leave->id),
            ];
        }
        
        // Sort by request date (newest first) and take top 5
        usort($approvals, function($a, $b) {
            return $b['request_date']->timestamp - $a['request_date']->timestamp;
        });
        
        return array_slice($approvals, 0, 5);
    }
    
    /**
     * Get initials from name
     */
    private function getInitials($name)
    {
        $words = explode(' ', $name);
        $initials = '';
        foreach ($words as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
        return substr($initials, 0, 2);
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

    public function approveLeave(LeaveRequest $leaveRequest)
    {
        $leaveRequest->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);
        
        // Log the approval
        AuditLog::logLeaveApproval($leaveRequest, Auth::id());
        
        // Notify employee
        Notification::notifyLeaveApproved($leaveRequest->user_id, $leaveRequest);
        
        return redirect()->back()->with('success', 'Leave request approved successfully.');
    }

    public function rejectLeave(Request $request, LeaveRequest $leaveRequest)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);
        
        $leaveRequest->update([
            'status' => 'rejected',
            'rejected_by' => Auth::id(),
            'rejected_at' => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);
        
        // Log the rejection
        AuditLog::logLeaveRejection($leaveRequest, Auth::id());
        
        // Notify employee
        Notification::notifyLeaveRejected($leaveRequest->user_id, $leaveRequest);
        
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
     * Applications (Candidate Management)
     */
    public function applications()
    {
        return view('hr.applications');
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

    /**
     * View HR Profile Details (similar to employee view-details)
     */
    public function viewDetails()
    {
        $user = Auth::user();
        $profile = $user->employeeProfile ?? $user->candidateProfile ?? null;
        
        return view('hr.view-details', compact('user', 'profile'));
    }

    /**
     * Update HR Profile
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $profile = $user->employeeProfile ?? $user->candidateProfile;
        
        // Validation
        $validated = $request->validate([
            'phone' => 'required|string|min:11|max:13|regex:/^[0-9+]+$/',
            'cnic' => 'required|string|min:13|max:15',
            'date_of_birth' => 'required|date|before:-18 years|after:-100 years',
            'gender' => 'required|in:male,female,other',
            'nationality' => 'required|string|min:2|max:50|regex:/^[a-zA-Z\s]+$/',
            'current_address' => 'required|string|min:10|max:200',
            'permanent_address' => 'required|string|min:10|max:200',
            'emergency_contact_name' => 'required|string|min:2|max:50|regex:/^[a-zA-Z\s]+$/',
            'emergency_contact_phone' => 'required|string|min:11|max:13|regex:/^[0-9+]+$/',
        ], [
            'phone.required' => 'Contact number is required',
            'phone.min' => 'Phone number must be at least 11 digits',
            'phone.regex' => 'Phone number should only contain numbers',
            'cnic.required' => 'CNIC is required',
            'date_of_birth.before' => 'You must be at least 18 years old',
            'date_of_birth.after' => 'Age cannot exceed 100 years',
            'nationality.regex' => 'Nationality should only contain letters',
            'emergency_contact_name.regex' => 'Name should only contain letters and spaces',
        ]);
        
        try {
            // Update user phone
            $user->phone = $validated['phone'];
            $user->save();
            
            // Update or create profile
            if ($profile) {
                $profile->update([
                    'cnic' => str_replace('-', '', $validated['cnic']),
                    'date_of_birth' => $validated['date_of_birth'],
                    'gender' => $validated['gender'],
                    'nationality' => $validated['nationality'],
                    'current_address' => $validated['current_address'],
                    'permanent_address' => $validated['permanent_address'],
                    'emergency_contact_name' => $validated['emergency_contact_name'],
                    'emergency_contact_phone' => $validated['emergency_contact_phone'],
                ]);
            } else {
                // Create new employee profile if doesn't exist
                \App\Models\EmployeeProfile::create([
                    'user_id' => $user->id,
                    'cnic' => str_replace('-', '', $validated['cnic']),
                    'date_of_birth' => $validated['date_of_birth'],
                    'gender' => $validated['gender'],
                    'nationality' => $validated['nationality'],
                    'current_address' => $validated['current_address'],
                    'permanent_address' => $validated['permanent_address'],
                    'emergency_contact_name' => $validated['emergency_contact_name'],
                    'emergency_contact_phone' => $validated['emergency_contact_phone'],
                    'hire_date' => now(),
                ]);
            }
            
            // Log the profile update
            AuditLog::logProfileUpdate($user, [], $validated);
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Profile updated successfully!'
                ]);
            }
            
            return redirect()->back()->with('success', 'Profile updated successfully!');
            
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update profile: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Failed to update profile. Please try again.');
        }
    }
}
