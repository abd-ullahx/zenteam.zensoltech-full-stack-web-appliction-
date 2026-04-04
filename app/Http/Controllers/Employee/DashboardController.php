<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\CandidateProfile;
use App\Models\EmployeeProfile;
use App\Models\JobApplication;
use App\Models\Project;
use App\Models\Task;
use App\Models\LeaveRequest;
use App\Services\LeaveBalanceService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    protected $leaveBalanceService;

    public function __construct(LeaveBalanceService $leaveBalanceService)
    {
        $this->leaveBalanceService = $leaveBalanceService;
    }

    public function index()
    {
        $user = Auth::user();
        $userId = $user->id;
        
        // Get today's attendance - single query with index
        $todayAttendance = Attendance::where('user_id', $userId)
            ->whereDate('created_at', today())
            ->first();

        // Get assigned tasks with eager loaded relationships
        $assignedTasks = Task::whereHas('assignments', function($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->with(['project', 'assignments'])
            ->orderBy('deadline', 'asc')
            ->take(5)
            ->get();

        // Calculate task stats in single query
        $taskStats = $this->getTaskStatsOptimized($userId);

        // Get leave balance with caching
        $leaveBalances = Cache::remember('leave_balances_' . $userId, 600, function() use ($userId) {
            return $this->leaveBalanceService->getAllLeaveBalances($userId);
        });

        // Get recent leave requests
        $recentLeaveRequests = LeaveRequest::where('user_id', $userId)
            ->with('leaveType')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        // Get recent attendance (last 7 days)
        $recentAttendance = Attendance::where('user_id', $userId)
            ->whereDate('created_at', '>=', now()->subDays(7))
            ->orderBy('created_at', 'desc')
            ->get();

        // Get upcoming deadlines
        $upcomingDeadlines = Task::whereHas('assignments', function($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->where('status', '!=', 'completed')
            ->whereBetween('deadline', [today(), now()->addDays(7)])
            ->orderBy('deadline', 'asc')
            ->take(5)
            ->get();

        // Get chart data from backend
        $chartData = $this->getChartData($userId);

        // Get dashboard stats
        $dashboardStats = $this->getDashboardStats($userId);

        // Get visible quick actions based on user role
        $quickActions = $this->getQuickActions($user->role);

        return view('employee.dashboard', compact(
            'todayAttendance',
            'assignedTasks',
            'taskStats',
            'leaveBalances',
            'recentLeaveRequests',
            'recentAttendance',
            'upcomingDeadlines',
            'chartData',
            'dashboardStats',
            'quickActions'
        ));
    }

    /**
     * Get quick actions visible to user based on role
     */
    private function getQuickActions($role)
    {
        $actions = [];

        if ($role !== 'employee') {
            $actions[] = [
                'route' => 'employee.available-jobs',
                'icon' => 'fa-briefcase',
                'title' => 'Available Jobs',
                'description' => 'Browse and apply for open positions'
            ];
        }

        if ($role === 'employee') {
            $actions[] = [
                'route' => 'employee.apply-leave',
                'icon' => 'fa-calendar-alt',
                'title' => 'Apply Leave',
                'description' => 'Request time off'
            ];
        }

        if ($role !== 'employee') {
            $actions[] = [
                'route' => 'employee.view-tracking',
                'icon' => 'fa-route',
                'title' => 'View Tracking',
                'description' => 'Track application status'
            ];
        }

        if ($role === 'employee') {
            $actions[] = [
                'route' => 'employee.attendance-summary',
                'icon' => 'fa-user-check',
                'title' => 'Attendance Summary',
                'description' => 'View attendance records'
            ];
        }

        $actions[] = [
            'route' => 'employee.progress-report',
            'icon' => 'fa-chart-bar',
            'title' => 'Monthly Report',
            'description' => 'View monthly work report'
        ];

        $actions[] = [
            'route' => 'employee.daily-updates',
            'icon' => 'fa-clipboard-check',
            'title' => 'Daily Tasks',
            'description' => "Manage today's tasks"
        ];

        return $actions;
    }

    /**
     * Optimized task stats calculation
     */
    private function getTaskStatsOptimized($userId)
    {
        return Cache::remember('task_stats_' . $userId, 300, function() use ($userId) {
            $baseQuery = Task::whereHas('assignments', function($query) use ($userId) {
                $query->where('user_id', $userId);
            });

            return [
                'total_assigned' => (clone $baseQuery)->count(),
                'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
                'in_progress' => (clone $baseQuery)->where('status', 'in_progress')->count(),
                'overdue' => (clone $baseQuery)
                    ->where('deadline', '<', today())
                    ->where('status', '!=', 'completed')
                    ->count(),
            ];
        });
    }

    /**
     * Get all chart data for dashboard
     */
    private function getChartData($userId)
    {
        return Cache::remember('chart_data_' . $userId, 300, function() use ($userId) {
            // Monthly attendance data (last 6 months)
            $attendanceLabels = [];
            $presentDays = [];
            $absentDays = [];
            
            for ($i = 5; $i >= 0; $i--) {
                $month = now()->subMonths($i);
                $attendanceLabels[] = $month->format('M');
                
                $monthAttendance = Attendance::where('user_id', $userId)
                    ->whereMonth('created_at', $month->month)
                    ->whereYear('created_at', $month->year)
                    ->get();
                
                $present = $monthAttendance->whereNotNull('check_out_time')->count();
                $absent = $monthAttendance->whereNull('check_out_time')->count();
                
                $presentDays[] = $present;
                $absentDays[] = $absent;
            }
            
            // Task distribution data
            $taskBaseQuery = Task::whereHas('assignments', function($query) use ($userId) {
                $query->where('user_id', $userId);
            });
            
            $taskDistribution = [
                'completed' => (clone $taskBaseQuery)->where('status', 'completed')->count(),
                'in_progress' => (clone $taskBaseQuery)->where('status', 'in_progress')->count(),
                'pending' => (clone $taskBaseQuery)->where('status', 'pending')->count(),
            ];
            
            // Leave balance data
            $leaveBalances = $this->leaveBalanceService->getAllLeaveBalances($userId);
            $leaveData = [
                'labels' => [],
                'available' => [],
                'used' => [],
            ];
            
            foreach ($leaveBalances as $balance) {
                $leaveData['labels'][] = $balance->leave_type_name;
                $leaveData['available'][] = $balance->remaining_days ?? 0;
                $leaveData['used'][] = $balance->used_days ?? 0;
            }
            
            // Weekly hours data (Mon-Fri for current week)
            $weekStart = now()->startOfWeek();
            $weeklyHours = [];
            $weekLabels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'];
            
            for ($i = 0; $i < 5; $i++) {
                $day = $weekStart->copy()->addDays($i);
                $dayAttendance = Attendance::where('user_id', $userId)
                    ->whereDate('created_at', $day)
                    ->first();
                
                if ($dayAttendance && $dayAttendance->check_in_time && $dayAttendance->check_out_time) {
                    $hours = $dayAttendance->check_in_time->diffInHours($dayAttendance->check_out_time);
                    $weeklyHours[] = min($hours, 10); // Cap at 10 hours
                } else {
                    $weeklyHours[] = 0;
                }
            }
            
            return [
                'attendance' => [
                    'labels' => $attendanceLabels,
                    'present' => $presentDays,
                    'absent' => $absentDays,
                ],
                'tasks' => $taskDistribution,
                'leave' => $leaveData,
                'weeklyHours' => [
                    'labels' => $weekLabels,
                    'data' => $weeklyHours,
                ],
            ];
        });
    }

    /**
     * Get dashboard stats for employee
     */
    private function getDashboardStats($userId)
    {
        return Cache::remember('dashboard_stats_' . $userId, 300, function() use ($userId) {
            try {
                // Project stats - projects assigned to user via teamMembers
                $projectBaseQuery = Project::whereHas('teamMembers', function($query) use ($userId) {
                    $query->where('user_id', $userId);
                });

                $totalProjects = $projectBaseQuery->count();
                $activeProjects = (clone $projectBaseQuery)
                    ->where(function($q) {
                        $q->where('status', 'active')
                          ->orWhere('status', 'in_progress');
                    })
                    ->count();

                // Task stats - tasks assigned to user
                $taskBaseQuery = Task::whereHas('assignments', function($query) use ($userId) {
                    $query->where('user_id', $userId);
                });

                $totalTasks = $taskBaseQuery->count();
                $activeTasks = (clone $taskBaseQuery)
                    ->where(function($q) {
                        $q->where('status', 'pending')
                          ->orWhere('status', 'in_progress');
                    })
                    ->count();

                // Leave stats
                $approvedLeaves = LeaveRequest::where('user_id', $userId)
                    ->where('status', 'approved')
                    ->count();
                $pendingLeaves = LeaveRequest::where('user_id', $userId)
                    ->where('status', 'pending')
                    ->count();

                return [
                    'total_projects' => $totalProjects,
                    'active_projects' => $activeProjects,
                    'total_tasks' => $totalTasks,
                    'active_tasks' => $activeTasks,
                    'approved_leaves' => $approvedLeaves,
                    'pending_leaves' => $pendingLeaves,
                ];
            } catch (\Exception $e) {
                // Return default values if database query fails
                return [
                    'total_projects' => 0,
                    'active_projects' => 0,
                    'total_tasks' => 0,
                    'active_tasks' => 0,
                    'approved_leaves' => 0,
                    'pending_leaves' => 0,
                ];
            }
        });
    }

    public function availableJobs()
    {
        return view('employee.available-jobs');
    }

    public function applyJobs()
    {
        return view('employee.apply-jobs');
    }

    public function viewDetails()
    {
        $user = Auth::user();
        $profile = CandidateProfile::firstOrCreate(
            ['user_id' => $user->id],
            ['application_status' => 'pending']
        );
        
        return view('employee.view-details', compact('user', 'profile'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $profile = CandidateProfile::where('user_id', $user->id)->first();

        // Validate input
        $validated = $request->validate([
            'phone' => 'required|string|max:20',
            'cnic' => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'nationality' => 'required|string|max:50',
            'current_address' => 'nullable|string',
            'permanent_address' => 'required|string',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:20',
        ]);

        // Update user phone (editable from registration)
        $user->update([
            'phone' => $validated['phone'],
        ]);

        // Update candidate profile
        $profile->update([
            'cnic' => $validated['cnic'],
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'nationality' => $validated['nationality'],
            'current_address' => $validated['current_address'] ?? null,
            'permanent_address' => $validated['permanent_address'],
            'emergency_contact_name' => $validated['emergency_contact_name'] ?? null,
            'emergency_contact_phone' => $validated['emergency_contact_phone'] ?? null,
        ]);

        return redirect()->route('employee.view-details')
            ->with('success', 'Profile updated successfully!');
    }

    public function viewTracking()
    {
        return view('employee.view-tracking');
    }

    public function offerLetter()
    {
        $user = Auth::user();
        
        // Check if user has an offer sent by HR
        $application = JobApplication::where('candidate_id', $user->id)
            ->whereIn('status', ['offer_sent', 'offer_accepted', 'hired'])
            ->with(['jobPosition'])
            ->orderBy('applied_at', 'desc')
            ->first();
        
        if (!$application) {
            return redirect()->route('employee.view-tracking')
                ->with('info', 'No offer letter available at the moment. Please wait for HR to send an offer.');
        }
        
        return view('employee.offer-letter', compact('application'));
    }

    /**
     * Download offer letter as PDF
     */
    public function downloadOfferLetter()
    {
        $user = Auth::user();
        
        // Check if user has an offer sent by HR
        $application = JobApplication::where('candidate_id', $user->id)
            ->whereIn('status', ['offer_sent', 'offer_accepted', 'hired'])
            ->with(['jobPosition'])
            ->orderBy('applied_at', 'desc')
            ->first();
        
        if (!$application) {
            return response()->json(['error' => 'No offer letter available'], 404);
        }
        
        // Configure dompdf
        $options = new Options();
        $options->set('defaultFont', 'Helvetica');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        
        // Generate HTML content
        $html = view('employee.offer-letter-pdf', compact('application', 'user'))->render();
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        // Get PDF content
        $pdfContent = $dompdf->output();
        
        // Generate filename
        $filename = 'Offer_Letter_' . str_replace(' ', '_', $user->name) . '_' . date('Y-m-d') . '.pdf';
        
        return response($pdfContent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Length', strlen($pdfContent));
    }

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
        
        // Process attendance records with calculated fields (moved from view)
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

    public function myLeaves()
    {
        return view('employee.my-leaves');
    }

    public function applyLeave()
    {
        return view('employee.apply-leave');
    }

    public function projects()
    {
        $user = Auth::user();
        $userId = $user->id;
        
        try {
            // Get project stats from database using correct teamMembers relationship
            $baseQuery = \App\Models\Project::whereHas('teamMembers', function($query) use ($userId) {
                $query->where('user_id', $userId);
            });
            
            $total = (clone $baseQuery)->count();
            $active = (clone $baseQuery)->where(function($q) {
                $q->where('status', 'active')->orWhere('status', 'in_progress');
            })->count();
            $completed = (clone $baseQuery)->where('status', 'completed')->count();
            $avgProgress = $total > 0 ? round((clone $baseQuery)->avg('progress') ?? 0) : 0;
            
            $projectStats = [
                'total' => $total,
                'active' => $active,
                'completed' => $completed,
                'avg_progress' => $avgProgress,
            ];
            
            // Get user's assigned projects with relationships
            $projects = \App\Models\Project::whereHas('teamMembers', function($query) use ($userId) {
                    $query->where('user_id', $userId);
                })
                ->with(['teamMembers', 'createdBy'])
                ->orderBy('created_at', 'desc')
                ->get();
        } catch (\Exception $e) {
            // If query fails, use static data
            $projectStats = [
                'total' => 0,
                'active' => 0,
                'completed' => 0,
                'avg_progress' => 0,
            ];
            $projects = collect([]);
        }
        
        return view('employee.projects', compact('projectStats', 'projects'));
    }

    public function myTasks()
    {
        $user = Auth::user();
        $userId = $user->id;
        
        // Get task stats from database
        $taskStats = $this->getTaskStats($userId);
        
        // Get user's assigned tasks
        $tasks = Task::whereHas('assignments', function($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->with(['project', 'assignments'])
            ->orderBy('deadline', 'asc')
            ->get();
        
        return view('employee.my-tasks', compact('taskStats', 'tasks'));
    }
    
    /**
     * Get task statistics for user
     */
    private function getTaskStats($userId)
    {
        return Cache::remember('my_task_stats_' . $userId, 300, function() use ($userId) {
            $baseQuery = Task::whereHas('assignments', function($query) use ($userId) {
                $query->where('user_id', $userId);
            });
            
            $total = (clone $baseQuery)->count();
            $pending = (clone $baseQuery)->where('status', 'pending')->count();
            $inProgress = (clone $baseQuery)->where('status', 'in_progress')->count();
            $completed = (clone $baseQuery)->where('status', 'completed')->count();
            
            return [
                'total' => $total,
                'pending' => $pending,
                'in_progress' => $inProgress,
                'completed' => $completed,
            ];
        });
    }

    public function dailyUpdates()
    {
        $user = Auth::user();
        $userId = $user->id;
        
        // Get daily update stats from database
        $dailyUpdateStats = $this->getDailyUpdateStats($userId);
        
        // Get user's daily updates
        $dailyUpdates = \App\Models\DailyUpdate::where('user_id', $userId)
            ->orderBy('date', 'desc')
            ->take(10)
            ->get();
        
        return view('employee.daily-updates', compact('dailyUpdateStats', 'dailyUpdates'));
    }
    
    /**
     * Get daily update statistics for user
     */
    private function getDailyUpdateStats($userId)
    {
        return Cache::remember('daily_update_stats_' . $userId, 300, function() use ($userId) {
            $last30Days = \App\Models\DailyUpdate::where('user_id', $userId)
                ->where('date', '>=', now()->subDays(30))
                ->get();
            
            $totalUpdates = $last30Days->count();
            $totalHours = $last30Days->sum('hours_worked');
            $avgHoursPerDay = $totalUpdates > 0 ? round($totalHours / $totalUpdates, 1) : 0;
            
            return [
                'total_updates' => $totalUpdates,
                'total_hours' => $totalHours,
                'avg_hours_per_day' => $avgHoursPerDay,
            ];
        });
    }

    public function manualAttendance()
    {
        return view('employee.manual-attendance');
    }

    public function applyManualAttendance()
    {
        return view('employee.apply-manual-attendance');
    }

    public function progressReport()
    {
        return view('employee.progress-report');
    }
}
