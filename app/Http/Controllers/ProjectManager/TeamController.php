<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Project;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TeamController extends Controller
{
    /**
     * Display the team management page with statistics and team members
     */
    public function index()
    {
        $user = Auth::user();
        $userId = $user->id;

        // Get projects managed by this manager
        $managedProjectIds = $this->getManagedProjectIds($userId);

        // Get unique team members from managed projects
        $teamMembers = $this->getTeamMembers($managedProjectIds);

        // Get team statistics
        $statistics = $this->getTeamStatistics($teamMembers, $managedProjectIds);

        // Get attendance overview for today
        $attendanceOverview = $this->getAttendanceOverview($teamMembers);

        // Get projects for filter dropdown
        $projects = Project::whereIn('id', $managedProjectIds)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        // Get departments for filter dropdown
        $departments = \App\Models\Department::pluck('department_name');

        return view('Project_Manager.Team', compact(
            'teamMembers',
            'statistics',
            'attendanceOverview',
            'projects',
            'departments'
        ));
    }

    /**
     * Get team members data via API (for AJAX requests)
     */
    public function getTeamMembersData(Request $request)
    {
        $user = Auth::user();
        $managedProjectIds = $this->getManagedProjectIds($user->id);

        $query = User::where('role', 'employee')
            ->whereHas('projects', function ($q) use ($managedProjectIds) {
                $q->whereIn('project_id', $managedProjectIds);
            })
            ->with(['employeeProfile', 'projects']);

        // Apply filters
        if ($request->filled('project_id')) {
            $query->whereHas('projects', function ($q) use ($request) {
                $q->where('project_id', $request->project_id);
            });
        }

        if ($request->filled('department')) {
            $query->whereHas('employeeProfile', function ($q) use ($request) {
                $q->where('department', $request->department);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('employeeProfile', function ($q) use ($search) {
                        $q->where('position', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');

        if ($sortBy === 'name' || $sortBy === 'status') {
            $query->orderBy($sortBy, $sortOrder);
        }

        $members = $query->get();

        // Transform data with calculated fields
        $teamData = $members->map(function ($member) use ($managedProjectIds) {
            return $this->transformTeamMemberData($member, $managedProjectIds);
        });

        return response()->json([
            'success' => true,
            'data' => $teamData->values(),
            'total' => $teamData->count()
        ]);
    }

    /**
     * Get detailed information about a specific team member
     */
    public function show($id)
    {
        $user = Auth::user();
        $managedProjectIds = $this->getManagedProjectIds($user->id);

        $member = User::with([
            'employeeProfile',
            'projects' => function ($q) use ($managedProjectIds) {
                $q->whereIn('projects.id', $managedProjectIds);
            }
        ])->findOrFail($id);

        // Verify this member is in manager's team
        $isInTeam = $member->projects->whereIn('id', $managedProjectIds)->isNotEmpty();
        if (!$isInTeam) {
            abort(403, 'Unauthorized access to this team member.');
        }

        // Calculate detailed statistics
        $stats = $this->getMemberDetailedStats($member, $managedProjectIds);

        // Get recent attendance
        $recentAttendance = Attendance::where('user_id', $id)
            ->whereDate('date', '>=', now()->subDays(30))
            ->orderBy('date', 'desc')
            ->get();

        // Get current leave status
        $currentLeave = LeaveRequest::where('user_id', $id)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->first();

        return view('Project_Manager.Team_show', compact(
            'member',
            'stats',
            'recentAttendance',
            'currentLeave'
        ));
    }

    /**
     * Get team member details via API
     */
    public function getMemberDetails($id)
    {
        $user = Auth::user();
        $managedProjectIds = $this->getManagedProjectIds($user->id);

        $member = User::with(['employeeProfile'])->findOrFail($id);

        // Verify membership
        $isInTeam = $member->projects()->whereIn('project_id', $managedProjectIds)->exists();
        if (!$isInTeam) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        $memberData = $this->transformTeamMemberData($member, $managedProjectIds);
        $memberData['detailed_stats'] = $this->getMemberDetailedStats($member, $managedProjectIds);

        return response()->json([
            'success' => true,
            'data' => $memberData
        ]);
    }

    /**
     * Get team statistics for dashboard
     */
    public function getTeamStatisticsData()
    {
        $user = Auth::user();
        $managedProjectIds = $this->getManagedProjectIds($user->id);
        $teamMembers = $this->getTeamMembersRaw($managedProjectIds);

        $statistics = $this->getTeamStatistics($teamMembers, $managedProjectIds);
        $attendanceOverview = $this->getAttendanceOverview($teamMembers);

        return response()->json([
            'success' => true,
            'statistics' => $statistics,
            'attendance_overview' => $attendanceOverview
        ]);
    }

    /**
     * Update team member status or role
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'nullable|in:active,inactive,suspended',
            'notes' => 'nullable|string|max:500'
        ]);

        $member = User::findOrFail($id);

        // Verify the manager has access to this member
        $user = Auth::user();
        $managedProjectIds = $this->getManagedProjectIds($user->id);
        $isInTeam = $member->projects()->whereIn('project_id', $managedProjectIds)->exists();

        if (!$isInTeam) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if (isset($validated['status'])) {
            $member->update(['status' => $validated['status']]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Team member updated successfully',
            'member' => $member->fresh(['employeeProfile'])
        ]);
    }

    /**
     * Get managed project IDs for the current user
     */
    private function getManagedProjectIds($userId)
    {
        return Project::where('created_by', $userId)
            ->orWhereHas('teamMembers', function ($q) use ($userId) {
                $q->where('project_team_members.user_id', $userId)
                    ->where('project_team_members.role', 'manager');
            })
            ->pluck('id');
    }

    /**
     * Get team members from managed projects
     */
    private function getTeamMembers($managedProjectIds)
    {
        $query = User::where('role', 'employee')
            ->whereHas('projects', function ($q) use ($managedProjectIds) {
                $q->whereIn('project_id', $managedProjectIds);
            })
            ->with(['employeeProfile', 'projects' => function ($q) use ($managedProjectIds) {
                $q->whereIn('project_id', $managedProjectIds);
            }])
            ->orderBy('name');

        $paginator = $query->paginate(20);

        $paginator->getCollection()->transform(function ($member) use ($managedProjectIds) {
            return $this->transformTeamMemberData($member, $managedProjectIds);
        });

        return $paginator;
    }

    /**
     * Get raw team members collection
     */
    private function getTeamMembersRaw($managedProjectIds)
    {
        return User::where('role', 'employee')
            ->whereHas('projects', function ($q) use ($managedProjectIds) {
                $q->whereIn('project_id', $managedProjectIds);
            })
            ->get();
    }

    /**
     * Transform member data with calculated fields
     */
    private function transformTeamMemberData($member, $managedProjectIds)
    {
        // Get member's projects within managed scope
        $memberProjectIds = $member->projects()
            ->whereIn('project_id', $managedProjectIds)
            ->pluck('project_id');

        // Count active projects
        $activeProjects = Project::whereIn('id', $memberProjectIds)
            ->where('status', 'active')
            ->count();

        // Get today's attendance
        $todayAttendance = Attendance::where('user_id', $member->id)
            ->whereDate('date', today())
            ->first();

        // Get current leave status
        $onLeave = LeaveRequest::where('user_id', $member->id)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->exists();

        return [
            'id' => $member->id,
            'name' => $member->name,
            'email' => $member->email,
            'avatar' => $member->profile_photo_url ?? null,
            'status' => $member->status,
            'position' => $member->employeeProfile?->position ?? 'N/A',
            'department' => $member->employeeProfile?->department ?? 'N/A',
            'employee_id' => $member->employeeProfile?->employee_id ?? 'N/A',
            'active_projects' => $activeProjects,
            'attendance_today' => $todayAttendance ? [
                'check_in' => $todayAttendance->check_in?->timezone('Asia/Karachi')->format('H:i'),
                'check_out' => $todayAttendance->check_out?->timezone('Asia/Karachi')->format('H:i'),
                'status' => $this->getAttendanceStatus($todayAttendance)
            ] : null,
            'on_leave' => $onLeave,
            'join_date' => $member->employeeProfile?->hire_date?->format('M d, Y'),
            'phone' => $member->phone ?? 'N/A'
        ];
    }

    /**
     * Get attendance status text
     */
    private function getAttendanceStatus($attendance)
    {
        if (!$attendance->check_in) {
            return 'absent';
        }

        $checkInTime = $attendance->check_in->timezone('Asia/Karachi')->format('H:i');
        if ($checkInTime > '09:15') {
            return 'late';
        }

        return 'present';
    }

    /**
     * Get team-wide statistics
     */
    private function getTeamStatistics($teamMembers, $managedProjectIds)
    {
        $totalMembers = $teamMembers->count();

        if ($totalMembers === 0) {
            return [
                'total_members' => 0,
                'active_members' => 0,
                'avg_workload' => 0
            ];
        }

        $activeMembers = $teamMembers->where('status', 'active')->count();
        $totalWorkload = $teamMembers->sum('active_projects');
        $avgWorkload = $totalMembers > 0 ? round($totalWorkload / $totalMembers, 1) : 0;

        return [
            'total_members' => $totalMembers,
            'active_members' => $activeMembers,
            'avg_workload' => $avgWorkload
        ];
    }

    /**
     * Get attendance overview for the team
     */
    private function getAttendanceOverview($teamMembers)
    {
        $totalMembers = $teamMembers->count();
        $memberIds = $teamMembers->pluck('id');

        if ($totalMembers === 0) {
            return [
                'present_today' => 0,
                'total_team' => 0,
                'average_hours' => '0.0',
                'on_leave' => 0,
                'late_arrivals' => 0,
                'absent' => 0
            ];
        }

        $todayAttendance = Attendance::whereIn('user_id', $memberIds)
            ->whereDate('date', today())
            ->get();

        $presentToday = $todayAttendance->whereNotNull('check_in')->count();
        $lateArrivals = $todayAttendance->filter(function ($a) {
            return $a->check_in && $a->check_in->format('H:i') > '09:15';
        })->count();

        // Calculate average hours
        $totalHours = $todayAttendance->sum(function ($a) {
            if ($a->check_in && $a->check_out) {
                return $a->check_in->diffInHours($a->check_out);
            }
            return 0;
        });
        $avgHours = $presentToday > 0 ? round($totalHours / $presentToday, 1) : 0;

        // On leave count
        $onLeave = LeaveRequest::whereIn('user_id', $memberIds)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->count();

        return [
            'present_today' => $presentToday,
            'total_team' => $totalMembers,
            'average_hours' => number_format($avgHours, 1),
            'on_leave' => $onLeave,
            'late_arrivals' => $lateArrivals,
            'absent' => $totalMembers - $presentToday - $onLeave
        ];
    }

    /**
     * Get detailed statistics for a specific member
     */
    private function getMemberDetailedStats($member, $managedProjectIds)
    {
        // Attendance statistics (last 30 days)
        $attendanceStats = Attendance::where('user_id', $member->id)
            ->whereDate('date', '>=', now()->subDays(30))
            ->selectRaw('
                COUNT(*) as total_days,
                SUM(CASE WHEN check_in IS NOT NULL THEN 1 ELSE 0 END) as present_days,
                SUM(CASE WHEN check_in IS NOT NULL AND TIME(check_in) > "09:15:00" THEN 1 ELSE 0 END) as late_days
            ')
            ->first();

        return [
            'attendance_30_days' => [
                'total_days' => $attendanceStats->total_days ?? 0,
                'present_days' => $attendanceStats->present_days ?? 0,
                'late_days' => $attendanceStats->late_days ?? 0,
                'attendance_rate' => $attendanceStats->total_days > 0
                    ? round(($attendanceStats->present_days / $attendanceStats->total_days) * 100)
                    : 0
            ]
        ];
    }
}