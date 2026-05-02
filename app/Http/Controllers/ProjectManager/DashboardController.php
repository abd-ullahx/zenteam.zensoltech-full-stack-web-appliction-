<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Project;
use App\Models\Task;
use App\Models\LeaveRequest;
use App\Models\AttendanceCorrection;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userId = $user->id;

        // Stats for the manager
        $stats = [
            'total_team_members' => User::where('role', 'employee')->count(), // Simplified for now, should be filtered by team
            'active_projects' => Project::where('status', 'active')->count(),
            'pending_leaves' => LeaveRequest::where('status', 'pending')->count(),
            'attendance_today' => Attendance::whereDate('created_at', today())->count(),
        ];

        // Recent team activities
        $recentActivities = $this->getTeamActivities();

        // Project progress
        $projects = Project::withCount(['tasks', 'tasks as completed_tasks_count' => function($query) {
            $query->where('status', 'completed');
        }])->take(5)->get();

        return view('Project_Manager.dashboard', compact('stats', 'recentActivities', 'projects'));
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
