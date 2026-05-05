<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Project;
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

        // Get projects managed by this user (created by or team member with manager role)
        $managedProjectIds = Project::where('created_by', $userId)
            ->orWhereHas('teamMembers', function($q) use ($userId) {
                $q->where('project_team_members.user_id', $userId)->where('project_team_members.role', 'manager');
            })
            ->pluck('id');

        $stats = [
            'active_projects' => Project::whereIn('id', $managedProjectIds)
                ->where('status', 'active')
                ->count(),
            'total_projects' => $managedProjectIds->count(),
        ];

        // Project Progress Data
        $projects = Project::whereIn('id', $managedProjectIds)
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        // Recent team activities
        $recentActivities = $this->getTeamActivities();

        return view('Project_Manager.dashboard', compact(
            'stats',
            'projects',
            'recentActivities'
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
