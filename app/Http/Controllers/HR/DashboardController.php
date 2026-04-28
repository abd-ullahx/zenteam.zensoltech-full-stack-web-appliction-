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
            
            // Recruitment Pipeline data - count candidates at each stage
            $recruitmentPipeline = [
                'Applied' => JobApplication::where('status', 'submitted')->count(),
                'Screened' => JobApplication::whereIn('status', ['under_review', 'shortlisted'])->count(),
                'Interview' => JobApplication::whereIn('status', ['interview_scheduled', 'interview_completed'])->count(),
                'Offer' => JobApplication::whereIn('status', ['selected', 'offer_sent'])->count(),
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
                'user_initials' => $this->getInitials($leave->user->name),
                'title' => $leave->leaveType->name,
                'details' => 'Leave Request • ' . $leave->days_requested . ' days',
                'request_date' => $leave->created_at,
                'approve_route' => route('hr.leaves.approve', $leave->id),
                'reject_route' => route('hr.leaves.reject', $leave->id),
            ];
        }
        
        // Pending manual attendance requests
        $pendingAttendance = AttendanceCorrection::with(['user'])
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
    public function leaves()
    {
        // Get leave statistics
        $stats = [
            'total' => LeaveRequest::count(),
            'pending' => LeaveRequest::where('status', 'pending')->count(),
            'approved' => LeaveRequest::where('status', 'approved')->count(),
            'rejected' => LeaveRequest::where('status', 'rejected')->count(),
        ];
        
        // Get all leave requests with employee and leave type info
        $leaveRequests = LeaveRequest::with(['user', 'leaveType'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($leave) {
                // Calculate duration in days
                $startDate = \Carbon\Carbon::parse($leave->start_date);
                $endDate = \Carbon\Carbon::parse($leave->end_date);
                $duration = $startDate->diffInDays($endDate) + 1;
                
                return [
                    'id' => $leave->id,
                    'name' => $leave->user->name,
                    'initials' => $this->getInitials($leave->user->name),
                    'color' => $this->getAvatarColor($leave->user->name),
                    'empId' => $leave->user->employeeProfile->employee_id ?? 'N/A',
                    'department' => $leave->user->employeeProfile->department ?? 'Unassigned',
                    'leaveType' => $leave->leaveType->name ?? 'N/A',
                    'from' => $leave->start_date->format('Y-m-d'),
                    'to' => $leave->end_date->format('Y-m-d'),
                    'duration' => $duration . ' day' . ($duration > 1 ? 's' : ''),
                    'reason' => $leave->reason ?? 'No reason provided',
                    'appliedOn' => $leave->created_at->format('Y-m-d'),
                    'status' => $leave->status,
                ];
            });
        
        return view('hr.leaves', compact('stats', 'leaveRequests'));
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
        
        // Notify employee
        try {
            $dateStr = $attendanceCorrection->request_date ? $attendanceCorrection->request_date->format('M d, Y') : 'the requested date';
            Notification::createNotification(
                $attendanceCorrection->user_id,
                'Attendance Correction Approved',
                'Your attendance correction request for ' . $dateStr . ' has been approved.',
                'attendance',
                ['attendance_correction_id' => $attendanceCorrection->id]
            );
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
        
        // Notify employee
        try {
            $dateStr = $attendanceCorrection->request_date ? $attendanceCorrection->request_date->format('M d, Y') : 'the requested date';
            Notification::createNotification(
                $attendanceCorrection->user_id,
                'Attendance Correction Rejected',
                'Your attendance correction request for ' . $dateStr . ' has been rejected.',
                'attendance',
                ['attendance_correction_id' => $attendanceCorrection->id]
            );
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
    public function manualRequests()
    {
        // Get attendance correction statistics
        $stats = [
            'total' => AttendanceCorrection::count(),
            'pending' => AttendanceCorrection::where('status', 'pending')->count(),
            'approved' => AttendanceCorrection::where('status', 'approved')->count(),
            'rejected' => AttendanceCorrection::where('status', 'rejected')->count(),
        ];
        
        // Get all attendance correction requests with employee info
        $manualRequests = AttendanceCorrection::with(['user'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($correction) {
                return [
                    'id' => $correction->id,
                    'name' => $correction->user->name,
                    'initials' => $this->getInitials($correction->user->name),
                    'color' => $this->getAvatarColor($correction->user->name),
                    'empId' => $correction->user->employeeProfile->employee_id ?? 'N/A',
                    'requestType' => 'Manual Attendance Request',
                    'date' => $correction->request_date ? $correction->request_date->format('Y-m-d') : 'N/A',
                    'checkIn' => $correction->requested_check_in ? \Carbon\Carbon::parse($correction->requested_check_in)->format('h:i A') : 'N/A',
                    'checkOut' => $correction->requested_check_out ? \Carbon\Carbon::parse($correction->requested_check_out)->format('h:i A') : 'N/A',
                    'reason' => $correction->reason ?? 'No reason provided',
                    'attachment' => $correction->attachment ?? null,
                    'submittedOn' => $correction->created_at->format('Y-m-d'),
                    'status' => $correction->status,
                ];
            });
        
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
    public function auditLogs()
    {
        return view('hr.audit-logs');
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

    /**
     * Show attendance summary page for HR with monthly filter
     */
    public function attendanceSummary(Request $request)
    {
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
        
        // Fetch all attendance records for the selected month (all employees)
        $attendances = Attendance::with('user')
            ->whereDate('created_at', '>=', $startOfMonth)
            ->whereDate('created_at', '<=', $endOfMonth)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Process attendance records with calculated fields
        $processedAttendances = $attendances->groupBy(function($attendance) {
            return $attendance->created_at->format('Y-m-d') . '_' . $attendance->user_id;
        })->map(function($dayAttendances) {
            // Take the most recent attendance record for each day/employee
            $attendance = $dayAttendances->sortByDesc('created_at')->first();
            $date = $attendance->created_at;
            $dayName = $date->format('l');
            $isWeekend = in_array($dayName, ['Saturday', 'Sunday']);
            
            // Calculate hours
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
                'employee_name' => $attendance->user->name ?? 'Unknown',
                'employee_initials' => $this->getInitials($attendance->user->name ?? 'U'),
                'employee_color' => $this->getAvatarColor($attendance->user->name ?? 'Unknown'),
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
        
        return view('hr.attendance-summary', compact(
            'processedAttendances',
            'totalWorkedHours',
            'totalPayrollHours',
            'presentDays',
            'absentDays',
            'month'
        ));
    }
}
