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
            $totalEmployees = User::where('role', 'employee')->where('status', 'active')->count();
            
            for ($i = 0; $i < 5; $i++) {
                $date = $startOfWeek->copy()->addDays($i);
                
                $presentCount = Attendance::whereDate('date', $date)
                    ->whereNotNull('check_in')
                    ->count();
                
                $absentCount = max(0, $totalEmployees - $presentCount);
                
                $weeklyPresent[] = $presentCount;
                $weeklyAbsent[] = $absentCount;
            }
            
            // Recruitment Pipeline data - count candidates at each stage
            $recruitmentPipeline = [
                'Applied' => JobApplication::count(),
                'Interviewed' => Interview::where('status', 'completed')->count(),
                'Offer Sent' => \App\Models\Offer::whereIn('status', ['sent', 'accepted', 'rejected', 'expired'])->count(),
                'Hired' => JobApplication::whereIn('status', ['offer_accepted', 'hired'])->count(),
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
        switch (strtolower($name)) {
            case 'casual leave':
                return '#6366f1';
            case 'sick leave':
                return '#ef4444';
            case 'annual leave':
                return '#10b981';
            case 'other':
                return '#f59e0b';
            default:
                return '#6b7280';
        }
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
            ->take(3)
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
        
        // Recent job applications
        $recentApplications = JobApplication::with(['candidate', 'jobPosition'])
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();
            
        foreach ($recentApplications as $app) {
            $activities[] = [
                'type' => 'application',
                'title' => 'New Application',
                'description' => $app->candidate->name . ' applied for ' . $app->jobPosition->title,
                'time' => $app->created_at,
                'status' => $app->status,
            ];
        }
        
        // Recent offer responses
        $recentOffers = \App\Models\Offer::with(['candidate'])
            ->whereIn('status', ['accepted', 'rejected'])
            ->orderBy('updated_at', 'desc')
            ->take(3)
            ->get();
            
        foreach ($recentOffers as $offer) {
            $activities[] = [
                'type' => 'offer',
                'title' => 'Offer ' . ucfirst($offer->status),
                'description' => $offer->candidate->name . ' ' . $offer->status . ' the offer for ' . $offer->position,
                'time' => $offer->updated_at,
                'status' => $offer->status,
            ];
        }
        
        // Sort all activities by time (newest first) and take top 6
        usort($activities, function($a, $b) {
            return $b['time']->timestamp - $a['time']->timestamp;
        });
        
        return array_slice($activities, 0, 6);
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
            ->take(3)
            ->get();
            
        foreach ($pendingLeaves as $leave) {
            $approvals[] = [
                'id' => $leave->id,
                'type' => 'leave',
                'user_name' => $leave->user->name,
                'employee_id' => $leave->user->employeeProfile->employee_id ?? 'N/A',
                'user_initials' => $this->getInitials($leave->user->name),
                'title' => $leave->leaveType->name,
                'details' => 'Leave Request • ' . $leave->days_requested . ' days',
                'request_date' => $leave->created_at,
                'approve_route' => route('hr.leaves.approve', $leave->id),
                'reject_route' => route('hr.leaves.reject', $leave->id),
            ];
        }
        
        // Pending manual attendance requests
        $pendingAttendance = AttendanceCorrection::with(['user.employeeProfile'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();
            
        foreach ($pendingAttendance as $attendance) {
            $dateStr = $attendance->request_date ? $attendance->request_date->format('M d, Y') : 'Unknown Date';
            $approvals[] = [
                'id' => $attendance->id,
                'type' => 'manual_attendance',
                'user_name' => $attendance->user->name,
                'employee_id' => $attendance->user->employeeProfile->employee_id ?? 'N/A',
                'user_initials' => $this->getInitials($attendance->user->name),
                'title' => 'Manual Attendance',
                'details' => 'Correction for ' . $dateStr,
                'request_date' => $attendance->created_at,
                'approve_route' => route('hr.attendance-corrections.approve', $attendance->id),
                'reject_route' => route('hr.attendance-corrections.reject', $attendance->id),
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
     * Leave Management
     */
    public function leaves(Request $request)
    {
        $query = LeaveRequest::with(['user.employeeProfile', 'leaveType']);

        // Search by employee name or ID
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('employeeProfile', function($sq) use ($search) {
                      $sq->where('employee_id', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by leave type
        if ($request->filled('leave_type') && $request->leave_type !== 'all') {
            $query->where('leave_type_id', $request->leave_type);
        }

        $stats = [
            'total' => LeaveRequest::count(),
            'pending' => LeaveRequest::where('status', 'pending')->count(),
            'approved' => LeaveRequest::where('status', 'approved')->count(),
            'rejected' => LeaveRequest::where('status', 'rejected')->count(),
        ];

        $leaveRequests = $query->orderBy('created_at', 'desc')->paginate(5)->withQueryString();
        $leaveTypes = LeaveType::where('is_active', true)->get();

        return view('hr.leaves', compact('stats', 'leaveRequests', 'leaveTypes'));
    }
    
    /**
     * Get avatar color based on name
     */
    private function getAvatarColor($name)
    {
        $colors = ['#8b5cf6', '#6366f1', '#ec4899', '#f59e0b', '#10b981', '#3b82f6', '#ef4444', '#14b8a6'];
        $index = array_sum(array_map('ord', str_split($name))) % count($colors);
        return $colors[$index];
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
        try {
            AuditLog::logLeaveApproval($leaveRequest, Auth::id());
        } catch (\Exception $e) {
            \Log::error('Failed to log leave approval: ' . $e->getMessage());
        }
        
        // Notify employee
        try {
            Notification::notifyLeaveApproved($leaveRequest->user_id, $leaveRequest);
        } catch (\Exception $e) {
            \Log::error('Failed to send notification: ' . $e->getMessage());
        }
        
        return redirect()->back()->with('success', 'Leave request approved successfully.');
    }

    public function rejectLeave(Request $request, LeaveRequest $leaveRequest)
    {
        $leaveRequest->update([
            'status' => 'rejected',
            'rejected_by' => Auth::id(),
            'rejected_at' => now(),
        ]);
        
        // Log the rejection
        try {
            AuditLog::logLeaveRejection($leaveRequest, Auth::id());
        } catch (\Exception $e) {
            \Log::error('Failed to log leave rejection: ' . $e->getMessage());
        }
        
        // Notify employee
        try {
            Notification::notifyLeaveRejected($leaveRequest->user_id, $leaveRequest);
        } catch (\Exception $e) {
            \Log::error('Failed to send notification: ' . $e->getMessage());
        }
        
        return redirect()->back()->with('success', 'Leave request rejected.');
    }

    /**
     * Approve attendance correction request
     */
    public function approveAttendanceCorrection(AttendanceCorrection $attendanceCorrection)
    {
        $attendanceCorrection->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);
        
        // Update the actual attendance record
        $attendance = Attendance::where('user_id', $attendanceCorrection->user_id)
            ->whereDate('date', $attendanceCorrection->request_date)
            ->first();
            
        if ($attendance) {
            $attendance->update([
                'check_in' => $attendanceCorrection->requested_check_in,
                'check_out' => $attendanceCorrection->requested_check_out,
                'status' => 'present',
                'notes' => 'Corrected via manual request',
            ]);
        } else {
            Attendance::create([
                'user_id' => $attendanceCorrection->user_id,
                'date' => $attendanceCorrection->request_date,
                'check_in' => $attendanceCorrection->requested_check_in,
                'check_out' => $attendanceCorrection->requested_check_out,
                'status' => 'present',
                'notes' => 'Manual attendance entry',
            ]);
        }
        
        // Notify employee/manager
        try {
            Notification::notifyAttendanceCorrection($attendanceCorrection->user_id, $attendanceCorrection);
        } catch (\Exception $e) {
            \Log::error('Failed to send notification: ' . $e->getMessage());
        }
        
        return redirect()->back()->with('success', 'Attendance correction approved successfully.');
    }

    /**
     * Reject attendance correction request
     */
    public function rejectAttendanceCorrection(Request $request, AttendanceCorrection $attendanceCorrection)
    {
        $attendanceCorrection->update([
            'status' => 'rejected',
            'rejected_by' => Auth::id(),
            'rejected_at' => now(),
        ]);
        
        // Notify employee/manager
        try {
            Notification::notifyAttendanceCorrection($attendanceCorrection->user_id, $attendanceCorrection);
        } catch (\Exception $e) {
            \Log::error('Failed to send notification: ' . $e->getMessage());
        }
        
        return redirect()->back()->with('success', 'Attendance correction rejected.');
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
    public function manualRequests(Request $request)
    {
        $query = AttendanceCorrection::with(['user.employeeProfile']);

        // Search by employee name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('employeeProfile', function($sq) use ($search) {
                      $sq->where('employee_id', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $stats = [
            'total' => AttendanceCorrection::count(),
            'pending' => AttendanceCorrection::where('status', 'pending')->count(),
            'approved' => AttendanceCorrection::where('status', 'approved')->count(),
            'rejected' => AttendanceCorrection::where('status', 'rejected')->count(),
        ];

        $manualRequests = $query->orderBy('created_at', 'desc')->paginate(5)->withQueryString();
        
        return view('hr.manual-requests', compact('stats', 'manualRequests'));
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
    public function auditLogs(Request $request)
    {
        $query = AuditLog::with('user');

        // Search by user name or action
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($sq) use ($search) {
                    $sq->where('name', 'like', "%{$search}%");
                })->orWhere('action', 'like', "%{$search}%")
                  ->orWhere('details', 'like', "%{$search}%");
            });
        }

        // Filter by date range
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $auditLogs = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('hr.audit-logs', compact('auditLogs'));
    }

    /**
     * Profile & Settings
     */
    public function profile()
    {
        $user = Auth::user();
        $profile = $user->employeeProfile ?? $user->candidateProfile ?? null;
        
        return view('hr.view-details', compact('user', 'profile'));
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
                $profileData = [
                    'cnic' => str_replace('-', '', $validated['cnic']),
                    'date_of_birth' => $validated['date_of_birth'],
                    'gender' => $validated['gender'],
                    'nationality' => $validated['nationality'],
                    'permanent_address' => $validated['permanent_address'],
                    'emergency_contact_name' => $validated['emergency_contact_name'],
                    'emergency_contact_phone' => $validated['emergency_contact_phone'],
                ];

                // Handle different address column names in different profile models
                if ($profile instanceof \App\Models\EmployeeProfile) {
                    $profileData['address'] = $validated['current_address'];
                } else {
                    $profileData['current_address'] = $validated['current_address'];
                }

                $profile->update($profileData);
            } else {
                // Create new employee profile if doesn't exist
                \App\Models\EmployeeProfile::create([
                    'user_id' => $user->id,
                    'cnic' => str_replace('-', '', $validated['cnic']),
                    'date_of_birth' => $validated['date_of_birth'],
                    'gender' => $validated['gender'],
                    'nationality' => $validated['nationality'],
                    'address' => $validated['current_address'],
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
    /**
     * Show attendance summary page for HR with monthly filter
     */
    /**
     * Show attendance summary page for HR with monthly filter
     */
    public function attendanceSummary(Request $request)
    {
        // Get filters
        $month = $request->input('month', now()->format('Y-m'));
        $search = $request->input('search');
        $dateFilter = $request->input('date_filter');
        $statusFilter = $request->input('status', 'all');
        $activeTab = $request->input('active_tab', 'employees');
        
        $now = now();
        if ($dateFilter === 'today') {
            $startOfMonth = $now->copy()->startOfDay();
            $endOfMonth = $now->copy()->endOfDay();
            $endOfPeriod = $endOfMonth;
            $month = $now->format('Y-m'); // Fallback for UI if needed
        } elseif ($dateFilter === 'week') {
            $startOfMonth = $now->copy()->startOfWeek();
            $endOfMonth = $now->copy()->endOfWeek();
            $endOfPeriod = $endOfMonth->isFuture() ? $now->copy()->endOfDay() : $endOfMonth;
            $month = $now->format('Y-m');
        } else {
            // Default to month behavior
            $month = $request->input('month', $now->format('Y-m'));
            try {
                $monthDate = \Carbon\Carbon::createFromFormat('Y-m', $month);
            } catch (\Exception $e) {
                $monthDate = $now;
                $month = $monthDate->format('Y-m');
            }
            
            $startOfMonth = $monthDate->copy()->startOfMonth();
            $endOfMonth = $monthDate->copy()->endOfMonth();
            $endOfPeriod = $now->format('Y-m') === $monthDate->format('Y-m') 
                ? $now->copy() 
                : $endOfMonth;
        }
            
        // Get all active employees (role employee, manager, hr)
        $users = User::whereIn('role', ['employee', 'manager', 'hr'])
            ->where('status', 'active')
            ->get();
            
        // Fetch all attendance records for this month
        $attendances = Attendance::whereDate('date', '>=', $startOfMonth)
            ->whereDate('date', '<=', $endOfMonth)
            ->get()
            ->groupBy(function($a) {
                return $a->user_id . '_' . $a->date->format('Y-m-d');
            });
            
        // Fetch all approved leave requests for this month
        $leaves = LeaveRequest::where('status', 'approved')
            ->where(function($q) use ($startOfMonth, $endOfMonth) {
                $q->whereBetween('start_date', [$startOfMonth, $endOfMonth])
                  ->orWhereBetween('end_date', [$startOfMonth, $endOfMonth])
                  ->orWhere(function($sq) use ($startOfMonth, $endOfMonth) {
                      $sq->where('start_date', '<=', $startOfMonth)
                         ->where('end_date', '>=', $endOfMonth);
                  });
            })
            ->get();
            
        $departments = \App\Models\Department::pluck('department_name')->toArray();

        // Pre-load all company holidays that overlap the selected period
        $companyHolidays = \App\Models\Holiday::where('start_date', '<=', $endOfPeriod)
            ->where('end_date', '>=', $startOfMonth)
            ->get();
        
        // Generate daily records for each user
        $allRecords = collect();
        
        // Loop through each day of the month from endOfPeriod down to startOfMonth (newest first)
        for ($date = $endOfPeriod->copy(); $date->gte($startOfMonth); $date->subDay()) {
            $dateStr = $date->format('Y-m-d');
            $dayName = $date->format('l');

            // Only Sunday is the weekly off day
            $isWeekend = ($dayName === 'Sunday');

            // Check if this date is a company holiday posted by HR
            $isHoliday = $companyHolidays->first(function ($holiday) use ($date) {
                return $holiday->start_date->startOfDay() <= $date->copy()->startOfDay()
                    && $holiday->end_date->startOfDay() >= $date->copy()->startOfDay();
            }) !== null;

            foreach ($users as $user) {
                $key = $user->id . '_' . $dateStr;
                $dayAttendances = $attendances->get($key);
                $attendance = $dayAttendances ? $dayAttendances->sortByDesc('created_at')->first() : null;

                // Skip Sunday or company holiday if no check-in — employee is not marked absent
                if (($isWeekend || $isHoliday) && (!$attendance || !$attendance->check_in)) {
                    continue;
                }
                
                // Check if on leave
                $onLeave = $leaves->first(function($leave) use ($user, $date) {
                    return $leave->user_id === $user->id && 
                           $leave->start_date->startOfDay() <= $date->startOfDay() && 
                           $leave->end_date->startOfDay() >= $date->startOfDay();
                });
                
                $status = 'absent';
                $checkIn = null;
                $checkOut = null;
                $hours = 0;
                $payrollHours = 0;
                
                if ($onLeave) {
                    $status = 'leave';
                } elseif ($attendance) {
                    $checkIn = $attendance->check_in ? $attendance->check_in->timezone('Asia/Karachi')->format('g:i A') : null;
                    $checkOut = $attendance->check_out ? $attendance->check_out->timezone('Asia/Karachi')->format('g:i A') : null;
                    $hours = $attendance->total_hours ?? 0;
                    $payrollHours = min($hours, 8); // Cap payroll hours at 8
                    
                    if ($attendance->check_in) {
                        $isLate = $attendance->check_in->timezone('Asia/Karachi')->format('H:i') > '09:15';
                        $status = $isLate ? 'late' : 'present';
                    } else {
                        $status = $isWeekend ? 'weekend' : 'absent';
                    }
                } else {
                    $status = $isWeekend ? 'weekend' : 'absent';
                }
                
                $name = $user->name ?? 'Unknown';
                $initials = collect(explode(' ', $name))->map(function($n) { return $n[0] ?? ''; })->take(2)->join('');
                $colors = ['#4f46e5', '#0891b2', '#059669', '#d97706', '#dc2626', '#7c3aed', '#db2777'];
                $colorIndex = crc32($name) % count($colors);
                $employeeColor = $colors[abs($colorIndex)];
                
                $allRecords->push([
                    'date' => $date->copy(),
                    'day_name' => $dayName,
                    'employee_name' => $name,
                    'employee_id' => $user->employeeProfile->employee_id ?? 'N/A',
                    'employee_initials' => strtoupper($initials),
                    'employee_color' => $employeeColor,
                    'check_in' => $checkIn,
                    'check_out' => $checkOut,
                    'hours' => $hours,
                    'payroll_hours' => $payrollHours,
                    'status' => $status,
                    'department' => $user->employeeProfile->department ?? 'General',
                ]);
            }
        }
        
        // Apply Filters on the collection
        // 1. Search Filter
        if (!empty($search)) {
            $allRecords = $allRecords->filter(function($record) use ($search) {
                return str_contains(strtolower($record['employee_name']), strtolower($search)) ||
                       str_contains(strtolower($record['employee_id']), strtolower($search));
            });
        }
        
        // Department Filter removed as per request
        
        // 3. Status Filter
        if (!empty($statusFilter) && $statusFilter !== 'all') {
            $allRecords = $allRecords->filter(function($record) use ($statusFilter) {
                return $record['status'] === $statusFilter;
            });
        }
        
        // Calculate Stats based on the filtered set
        $totalWorkedHours = $allRecords->sum('hours');
        $totalPayrollHours = $allRecords->sum('payroll_hours');
        $presentDays = $allRecords->whereIn('status', ['present', 'late'])->count();
        $lateDays = $allRecords->where('status', 'late')->count();
        
        // Paginate manual collection
        $currentPage = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10;
        $currentItems = $allRecords->slice(($currentPage - 1) * $perPage, $perPage)->values();
        
        $processedAttendances = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $allRecords->count(),
            $perPage,
            $currentPage,
            ['path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath()]
        );
        $processedAttendances->withQueryString();
        
        // Compatibility
        $attendances = $processedAttendances;
        
        // 📍 HR User's own attendance summary
        $hrUser = Auth::user();
        
        $myAttendances = Attendance::where('user_id', $hrUser->id)
            ->whereDate('date', '>=', $startOfMonth)
            ->whereDate('date', '<=', $endOfMonth)
            ->orderBy('date', 'desc')
            ->get();
            
        $myProcessedAttendances = collect();
        for ($date = $endOfPeriod->copy(); $date->gte($startOfMonth); $date->subDay()) {
            $dateStr = $date->format('Y-m-d');
            $dayName = $date->format('l');

            // Only Sunday is the weekly off day
            $isWeekend = ($dayName === 'Sunday');

            // Check if this date is a company holiday posted by HR
            $isHoliday = $companyHolidays->first(function ($holiday) use ($date) {
                return $holiday->start_date->startOfDay() <= $date->copy()->startOfDay()
                    && $holiday->end_date->startOfDay() >= $date->copy()->startOfDay();
            }) !== null;

            // Check if there is an attendance record
            $attendance = $myAttendances->first(function($a) use ($dateStr) {
                return $a->date->format('Y-m-d') === $dateStr;
            });

            // Skip Sunday or company holiday if no check-in — not marked absent
            if (($isWeekend || $isHoliday) && (!$attendance || !$attendance->check_in)) {
                continue;
            }
            
            // Check if on leave
            $onLeave = \App\Models\LeaveRequest::where('user_id', $hrUser->id)
                ->where('status', 'approved')
                ->whereDate('start_date', '<=', $date)
                ->whereDate('end_date', '>=', $date)
                ->exists();
                
            $status = 'absent';
            $checkIn = null;
            $checkOut = null;
            $hours = 0;
            $payrollHours = 0;
            
            if ($onLeave) {
                $status = 'leave';
            } elseif ($attendance) {
                $checkIn = $attendance->check_in ? $attendance->check_in->timezone('Asia/Karachi')->format('g:i A') : null;
                $checkOut = $attendance->check_out ? $attendance->check_out->timezone('Asia/Karachi')->format('g:i A') : null;
                $hours = $attendance->total_hours ?? 0;
                $payrollHours = min($hours, 8); // Cap payroll hours at 8
                
                if ($attendance->check_in) {
                    $isLate = $attendance->check_in->timezone('Asia/Karachi')->format('H:i') > '09:15';
                    $status = $isLate ? 'late' : 'present';
                } else {
                    $status = $isWeekend ? 'weekend' : 'absent';
                }
            } else {
                $status = $isWeekend ? 'weekend' : 'absent';
            }
            
            $myProcessedAttendances->push([
                'id' => $attendance->id ?? null,
                'date' => $date->copy(),
                'day_name' => $dayName,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'break_duration' => $attendance->break_duration ?? '-',
                'hours' => $hours,
                'payroll_hours' => $payrollHours,
                'status' => $status,
                'is_weekend' => $isWeekend,
            ]);
        }
        
        $myTotalWorkedHours = $myProcessedAttendances->sum('hours');
        $myTotalPayrollHours = $myProcessedAttendances->sum('payroll_hours');
        $myPresentDays = $myProcessedAttendances->whereIn('status', ['present', 'late'])->count();
        $myAbsentDays = $myProcessedAttendances->where('status', 'absent')->count();
        
        $myCurrentPage = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage('my_page');
        $myPerPage = 10;
        $myCurrentItems = $myProcessedAttendances->slice(($myCurrentPage - 1) * $myPerPage, $myPerPage)->values();
        
        $myPaginatedAttendances = new \Illuminate\Pagination\LengthAwarePaginator(
            $myCurrentItems,
            $myProcessedAttendances->count(),
            $myPerPage,
            $myCurrentPage,
            ['path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath(), 'pageName' => 'my_page']
        );
        $myPaginatedAttendances->withQueryString();
        $myProcessedAttendances = $myPaginatedAttendances;
        
        return view('hr.attendance-summary', compact(
            'attendances',
            'processedAttendances',
            'month',
            'totalWorkedHours',
            'totalPayrollHours',
            'presentDays',
            'lateDays',
            'departments',
            
            // HR's own summary
            'myProcessedAttendances',
            'myTotalWorkedHours',
            'myTotalPayrollHours',
            'myPresentDays',
            'myAbsentDays'
        ));
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = Auth::user();
        
        if ($request->hasFile('profile_photo')) {
            $photo = $request->file('profile_photo');
            $photoName = time() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('uploads/profile_photos'), $photoName);
            
            if ($user->profile_photo) {
                $oldPhotoPath = public_path('uploads/profile_photos/' . $user->profile_photo);
                if (file_exists($oldPhotoPath)) {
                    unlink($oldPhotoPath);
                }
            }
            
            $user->update(['profile_photo' => $photoName]);
        }

        \App\Models\Notification::createNotification(
            $user->id,
            'Profile Photo Updated',
            'Your profile photo has been updated successfully.',
            'info',
            ['action' => 'photo_updated']
        );

        return back()->with('success', 'Profile photo updated successfully.');
    }
}
