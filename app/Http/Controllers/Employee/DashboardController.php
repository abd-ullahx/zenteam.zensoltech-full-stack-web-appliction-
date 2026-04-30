<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Project;
use App\Models\Task;
use App\Models\LeaveRequest;
use App\Models\AttendanceCorrection;
use App\Models\DailyUpdate;
use App\Models\JobApplication;
use App\Models\Interview;
use App\Models\Notification;
use App\Models\User;
use App\Services\LeaveBalanceService;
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
        
        // If user is candidate, show candidate dashboard
        if ($user->role === 'candidate') {
            return $this->getCandidateDashboard($user);
        }
        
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
        try {
            $leaveBalances = Cache::remember('leave_balances_' . $userId, 600, function() use ($userId) {
                return $this->leaveBalanceService->getAllLeaveBalances($userId);
            });
        } catch (\Exception $e) {
            \Log::warning('Leave balance fetch failed: ' . $e->getMessage());
            $leaveBalances = collect();
        }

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
        try {
            $chartData = $this->getChartData($userId);
        } catch (\Exception $e) {
            \Log::warning('Chart data fetch failed: ' . $e->getMessage());
            $chartData = [];
        }

        // Get dashboard stats
        try {
            $dashboardStats = $this->getDashboardStats($userId);
        } catch (\Exception $e) {
            \Log::warning('Dashboard stats fetch failed: ' . $e->getMessage());
            $dashboardStats = [];
        }

        // Get visible quick actions based on user role
        $quickActions = $this->getQuickActions($user->role);

        // Get recent activities for the dashboard
        $recentActivities = $this->getRecentActivities($userId);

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
            'quickActions',
            'recentActivities'
        ));
    }
    
    /**
     * Get candidate-specific dashboard data
     */
    private function getCandidateDashboard($user)
    {
        $userId = $user->id;
        
        // Get candidate's job applications
        $applications = JobApplication::where('candidate_id', $userId)
            ->with(['jobPosition', 'interviews'])
            ->orderBy('applied_at', 'desc')
            ->get();
        
        // Candidate dashboard stats
        $dashboardStats = [
            'total_applications' => $applications->count(),
            'interviews_scheduled' => Interview::whereHas('application', function($q) use ($userId) {
                $q->where('candidate_id', $userId);
            })->count(),
            'under_review' => $applications->where('status', 'under_review')->count(),
            'shortlisted' => $applications->where('status', 'shortlisted')->count(),
            'selected' => $applications->where('status', 'selected')->count(),
            'rejected' => $applications->where('status', 'rejected')->count(),
        ];
        
        // Get application timeline for most recent application
        $latestApplication = $applications->first();
        $applicationTimeline = [];
        
        if ($latestApplication) {
            $steps = [
                ['key' => 'submitted', 'label' => 'Application Submitted', 'icon' => 'fa-file-alt'],
                ['key' => 'under_review', 'label' => 'Under Review', 'icon' => 'fa-search'],
                ['key' => 'shortlisted', 'label' => 'Shortlisted', 'icon' => 'fa-check-circle'],
                ['key' => 'interview_scheduled', 'label' => 'Interview Scheduled', 'icon' => 'fa-calendar-check'],
                ['key' => 'selected', 'label' => 'Selected', 'icon' => 'fa-trophy'],
            ];
            
            $statusOrder = ['submitted' => 1, 'under_review' => 2, 'shortlisted' => 3, 'interview_scheduled' => 4, 'selected' => 5, 'rejected' => 5];
            $currentStatusOrder = $statusOrder[$latestApplication->status] ?? 0;
            
            foreach ($steps as $step) {
                $stepOrder = $statusOrder[$step['key']] ?? 0;
                $isCompleted = $currentStatusOrder > $stepOrder || ($currentStatusOrder == $stepOrder && $latestApplication->status !== 'rejected');
                $isCurrent = $latestApplication->status === $step['key'];
                $isPending = $currentStatusOrder < $stepOrder;
                
                $applicationTimeline[] = [
                    'label' => $step['label'],
                    'icon' => $step['icon'],
                    'status' => $isCompleted ? 'completed' : ($isCurrent ? 'current' : 'pending'),
                    'date' => $isCompleted || $isCurrent ? $latestApplication->applied_at->format('M d, Y') : null,
                ];
            }
        }
        
        // Get recent candidate notifications
        $recentNotifications = Notification::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->map(function($notification) {
                return [
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'type' => $notification->type,
                    'time' => $notification->created_at,
                    'is_read' => $notification->is_read,
                ];
            });
        
        // Get recent application activities
        $recentActivities = $applications->take(5)->map(function($app) {
            return [
                'title' => 'Applied for ' . ($app->jobPosition->title ?? 'Unknown Position'),
                'description' => 'Status: ' . ucwords(str_replace('_', ' ', $app->status)),
                'time' => $app->applied_at,
                'icon' => 'fa-briefcase',
                'badge_class' => 'bg-primary bg-opacity-10 text-primary',
            ];
        })->toArray();
        
        // Quick actions for candidate
        $quickActions = $this->getQuickActions('candidate');
        
        // Current application status for welcome message
        $currentStatus = $latestApplication ? ucwords(str_replace('_', ' ', $latestApplication->status)) : 'No Active Application';
        
        return view('employee.dashboard', compact(
            'dashboardStats',
            'applications',
            'latestApplication',
            'applicationTimeline',
            'recentNotifications',
            'recentActivities',
            'quickActions',
            'currentStatus'
        ));
    }

    /**
     * Get quick actions visible to user based on role
     */
    private function getQuickActions($role)
    {
        $actions = [];

        // Candidate: Available Jobs, View Tracking only
        if ($role === 'candidate') {
            $actions[] = [
                'route' => 'employee.available-jobs',
                'icon' => 'fa-briefcase',
                'title' => 'Available Jobs',
                'description' => 'Browse and apply for open positions'
            ];
            $actions[] = [
                'route' => 'employee.view-tracking',
                'icon' => 'fa-route',
                'title' => 'View Tracking',
                'description' => 'Track application status'
            ];

            return $actions;
        }

        // Employee, Manager, HR: Apply Leave, Attendance Summary, Daily Tasks
        $actions[] = [
            'route' => 'employee.apply-leave',
            'icon' => 'fa-calendar-alt',
            'title' => 'Apply Leave',
            'description' => 'Request time off'
        ];
        $actions[] = [
            'route' => 'employee.attendance-summary',
            'icon' => 'fa-user-check',
            'title' => 'Attendance Summary',
            'description' => 'View attendance records'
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
            // Get user join date (from employee profile or user created_at)
            $user = User::with('employeeProfile')->find($userId);
            $joinDate = $user->employeeProfile?->hire_date ?? $user->created_at;
            
            // Monthly attendance data (last 6 months since joining, or fewer if new joiner)
            $attendanceLabels = [];
            $presentDays = [];
            $absentDays = [];
            
            // Calculate how many months to show (max 6, min 1)
            $monthsSinceJoining = max(1, min(6, $joinDate->diffInMonths(now()) + 1));
            
            for ($i = $monthsSinceJoining - 1; $i >= 0; $i--) {
                $month = now()->subMonths($i);
                $attendanceLabels[] = $month->format('M Y');
                
                // Only query data if month is after joining
                if ($month->greaterThanOrEqualTo($joinDate->startOfMonth())) {
                    $monthAttendance = Attendance::where('user_id', $userId)
                        ->whereMonth('created_at', $month->month)
                        ->whereYear('created_at', $month->year)
                        ->get();
                    
                    $present = $monthAttendance->whereNotNull('check_out_time')->count();
                    $absent = $monthAttendance->whereNull('check_out_time')->count();
                } else {
                    $present = 0;
                    $absent = 0;
                }
                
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

    /**
     * Get recent activities for the dashboard
     */
    private function getRecentActivities($userId)
    {
        $activities = [];

        // 1. Recent leave requests (last 5) - from LeaveController
        $leaveActivities = LeaveController::getRecentActivities($userId, 5);
        $activities = array_merge($activities, $leaveActivities);

        // 2. Recent task assignments (last 5) - from TaskController
        $taskActivities = TaskController::getRecentActivities($userId, 5);
        $activities = array_merge($activities, $taskActivities);

        // 3. Recent daily updates (last 3) - from DailyUpdateController
        $dailyUpdateActivities = DailyUpdateController::getRecentActivities($userId, 3);
        $activities = array_merge($activities, $dailyUpdateActivities);

        // 4. Recent manual attendance requests (last 3) - from AttendanceController
        $attendanceActivities = AttendanceController::getRecentActivities($userId, 3);
        $activities = array_merge($activities, $attendanceActivities);

        // Sort all activities by time (newest first) and take top 6
        usort($activities, function($a, $b) {
            return $b['time']->timestamp - $a['time']->timestamp;
        });

        return array_slice($activities, 0, 6);
    }

    public function progressReport()
    {
        return view('employee.progress-report');
    }

    /**
     * Show all recent activities page
     */
    public function recentActivities()
    {
        $userId = Auth::id();
        
        $activities = [];

        // Get all activities with higher limits (20 each)
        $leaveActivities = LeaveController::getRecentActivities($userId, 20);
        $activities = array_merge($activities, $leaveActivities);

        $taskActivities = TaskController::getRecentActivities($userId, 20);
        $activities = array_merge($activities, $taskActivities);

        $dailyUpdateActivities = DailyUpdateController::getRecentActivities($userId, 20);
        $activities = array_merge($activities, $dailyUpdateActivities);

        $attendanceActivities = AttendanceController::getRecentActivities($userId, 20);
        $activities = array_merge($activities, $attendanceActivities);

        // Sort by time (newest first)
        usort($activities, function($a, $b) {
            return $b['time']->timestamp - $a['time']->timestamp;
        });

        // Group by date
        $groupedActivities = [];
        foreach ($activities as $activity) {
            $date = $activity['time']->format('Y-m-d');
            $groupedActivities[$date][] = $activity;
        }

        return view('employee.recent-activities', compact('groupedActivities'));
    }
}
