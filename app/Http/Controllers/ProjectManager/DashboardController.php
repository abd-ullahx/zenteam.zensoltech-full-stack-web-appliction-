<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Project;
use App\Models\LeaveRequest;
use App\Models\AttendanceCorrection;
use App\Models\User;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userId = $user->id;
        $today = today();

        // Managed projects
        $managedProjectIds = Project::where('created_by', $userId)
            ->orWhereHas('teamMembers', function($q) use ($userId) {
                $q->where('project_team_members.user_id', $userId)->where('project_team_members.role', 'manager');
            })
            ->pluck('id');

        // Unique team members managed by this manager
        $totalTeamMembers = User::whereHas('projects', function($q) use ($managedProjectIds) {
                $q->whereIn('projects.id', $managedProjectIds);
            })->count();

        // Personal Attendance stats for today
        $attendanceToday = Attendance::where('user_id', $userId)->whereDate('date', $today)->first();
        
        $personalPendingLeaves = LeaveRequest::where('user_id', $userId)->where('status', 'pending')->count();
        $personalPendingCorrections = AttendanceCorrection::where('user_id', $userId)->where('status', 'pending')->count();

        $stats = [
            'active_projects' => Project::whereIn('id', $managedProjectIds)->where('status', 'active')->count(),
            'total_projects' => $managedProjectIds->count(),
            'attendance_status' => $attendanceToday ? ($attendanceToday->is_late ? 'Late' : 'Present') : 'Absent',
            'pending_requests' => $personalPendingLeaves + $personalPendingCorrections,
            'team_members_count' => $totalTeamMembers,
        ];

        // Personal Attendance Trend (Last 7 Days)
        $attendanceTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $record = Attendance::where('user_id', $userId)->whereDate('date', $date)->first();
            $attendanceTrend[] = [
                'day' => $date->format('D'),
                'count' => $record && $record->check_in ? 1 : 0
            ];
        }

        // Personal Leave Status Distribution
        $leaveStatusStats = LeaveRequest::where('user_id', $userId)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Task-related stats (Check if table exists to prevent crash)
        $hasTasksTable = \Illuminate\Support\Facades\Schema::hasTable('tasks');
        $overdueTasksCount = 0;
        $avgProgress = 0;

        if ($hasTasksTable) {
            $projects = Project::whereIn('id', $managedProjectIds)
                ->withCount(['tasks', 'tasks as completed_tasks_count' => function($query) {
                    $query->where('status', 'completed');
                }])
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();

            $overdueTasksCount = Task::whereIn('project_id', $managedProjectIds)
                ->where('status', '!=', 'completed')
                ->where('deadline', '<', $today)
                ->count();

            $totalManagedTasks = $projects->sum('tasks_count');
            $totalCompletedTasks = $projects->sum('completed_tasks_count');
            $avgProgress = $totalManagedTasks > 0 ? round(($totalCompletedTasks / $totalManagedTasks) * 100) : 0;
        } else {
            // Fallback if no tasks table
            $projects = Project::whereIn('id', $managedProjectIds)
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();
            
            // Add mock counts to prevent blade errors
            foreach($projects as $project) {
                $project->tasks_count = 0;
                $project->completed_tasks_count = 0;
            }
        }

        $stats['overdue_tasks'] = $overdueTasksCount;
        $stats['avg_progress'] = $avgProgress;

        $recentActivities = $this->getTeamActivities();

        return view('Project_Manager.dashboard', compact(
            'stats',
            'projects',
            'recentActivities',
            'attendanceTrend',
            'leaveStatusStats'
        ));
    }

    private function getTeamActivities()
    {
        $activities = [];

        // Recent leave requests
        $leaves = LeaveRequest::with(['user', 'leaveType'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        foreach ($leaves as $leave) {
            $activities[] = [
                'type' => 'leave',
                'title' => 'Leave Request: ' . $leave->user->name,
                'description' => $leave->leaveType->name . ' for ' . $leave->days_requested . ' days',
                'time' => $leave->created_at,
                'icon' => 'fa-calendar-alt',
                'status' => $leave->status
            ];
        }

        // Recent attendance corrections
        $corrections = AttendanceCorrection::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        foreach ($corrections as $correction) {
            $activities[] = [
                'type' => 'attendance',
                'title' => 'Attendance Correction: ' . $correction->user->name,
                'description' => 'Request for ' . $correction->request_date->format('M d, Y'),
                'time' => $correction->created_at,
                'icon' => 'fa-fingerprint',
                'status' => $correction->status
            ];
        }

        usort($activities, function($a, $b) {
            return $b['time']->timestamp - $a['time']->timestamp;
        });

        return array_slice($activities, 0, 10);
    }
}
