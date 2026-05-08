<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\ProjectTeamMember;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    // 🔹 Show all projects
    public function index()
    {
        $managerId = Auth::id();
        
        $query = Project::whereHas('teamMembers', function($query) use ($managerId) {
            $query->where('project_team_members.user_id', $managerId)
                  ->where('project_team_members.role', 'manager');
        })
        ->orWhere('created_by', $managerId);

        // Get total counts for statistics before pagination
        $totalProjectsCount = (clone $query)->count();
        $activeProjectsCount = (clone $query)->where('status', 'active')->count();
        $completedProjectsCount = (clone $query)->where('status', 'completed')->count();

        // Fetch paginated projects
        $projects = $query->withCount('teamMembers')
            ->with(['teamMembers' => function($q) {
                $q->withPivot('role');
            }])
            ->latest()
            ->paginate(10);
        
        $hasTasksTable = \Illuminate\Support\Facades\Schema::hasTable('tasks');
        $totalProgress = 0;
        $countForProgress = 0;

        // Load legacy team_members property for backward compatibility in view if needed
        foreach ($projects as $project) {
            $project->team_members = $project->teamMembers->map(function ($user) {
                $user->role = $user->pivot->role;
                return $user;
            });

            // Safe progress calculation
            if ($hasTasksTable) {
                $totalTasks = \Illuminate\Support\Facades\DB::table('tasks')->where('project_id', $project->id)->count();
                if ($totalTasks > 0) {
                    $completedTasks = \Illuminate\Support\Facades\DB::table('tasks')
                        ->where('project_id', $project->id)
                        ->where('status', 'completed')
                        ->count();
                    $project->progress = round(($completedTasks / $totalTasks) * 100);
                } else {
                    $project->progress = 0;
                }
            } else {
                $project->progress = 0;
            }

            if ($project->status !== 'completed' || $project->progress > 0) {
                $totalProgress += $project->progress;
                $countForProgress++;
            }
        }

        $statistics = [
            'total' => $totalProjectsCount,
            'active' => $activeProjectsCount,
            'completed' => $completedProjectsCount,
            'avg_progress' => $countForProgress > 0 ? round($totalProgress / $countForProgress) : 0
        ];

        // IMPORTANT: send employees
        $employees = User::where('role', 'employee')->get();

        return view('Project_Manager.project', compact('projects', 'employees', 'statistics'));
    }


    // 🔹 Show create form
    public function create()
    {
        return view('project_manager.projects.create');
    }

    // 🔹 Store new project
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'team_size' => 'nullable|integer',
            'status' => 'required',
            'team_members' => 'nullable|array',
            'team_members.*' => 'exists:users,id'
        ]);

        // Create project
        $project = Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'team_size' => 1 + count($request->team_members ?? []), // 1 for manager + selected team members
            'status' => $request->status,
            'created_by' => Auth::id()
        ]);

        // Attach team members if provided
        if ($request->has('team_members') && is_array($request->team_members)) {
            // Add manager as team member first so they receive chat notifications
            \App\Models\ProjectTeamMember::create([
                'project_id' => $project->id,
                'user_id' => Auth::id(),
                'role' => 'manager',
                'joined_at' => now(),
                'added_by' => Auth::id()
            ]);
            
            // Create project team member relationships for employees
            foreach ($request->team_members as $employeeId) {
                \App\Models\ProjectTeamMember::create([
                    'project_id' => $project->id,
                    'user_id' => $employeeId,
                    'role' => 'team_member',
                    'joined_at' => now(),
                    'added_by' => Auth::id()
                ]);

                // Send notification to team member (not manager)
                \App\Models\Notification::notifyProjectAssigned($employeeId, $project);
            }
        }

        return redirect()->route('manager.project')->with('success', 'Project created successfully');
    }



    // 🔹 Show edit form
    public function edit($id)
    {
        $project = Project::findOrFail($id);
        $employees = User::where('role', 'employee')->get();
        
        // Load current team members
        $project->teamMembers = \App\Models\ProjectTeamMember::where('project_id', $project->id)
            ->with('user:id,name,role')
            ->get();
        
        return view('Project_Manager.edit', compact('project', 'employees'));
    }

    // 🔹 Update project
    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'team_size' => 'nullable|integer',
            'status' => 'required',
            'team_members' => 'nullable|array',
            'team_members.*' => 'exists:users,id'
        ]);

        // Update project
        $project->update([
            'name' => $request->name,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'team_size' => 1 + count($request->team_members ?? []), // 1 for manager + selected team members
            'status' => $request->status
        ]);

        // Get existing team members before deleting
        $existingMemberIds = \App\Models\ProjectTeamMember::where('project_id', $project->id)
            ->pluck('user_id')
            ->toArray();

        // Update team members - remove all existing and add new ones
        \App\Models\ProjectTeamMember::where('project_id', $project->id)->delete();

        // Add manager as team member first so they receive chat notifications and retain access
        \App\Models\ProjectTeamMember::create([
            'project_id' => $project->id,
            'user_id' => Auth::id(),
            'role' => 'manager',
            'joined_at' => now(),
            'added_by' => Auth::id()
        ]);

        $newMemberIds = [];
        if ($request->has('team_members') && is_array($request->team_members)) {
            foreach ($request->team_members as $employeeId) {
                // Skip if it's the manager (already added above)
                if ($employeeId == Auth::id()) continue;

                \App\Models\ProjectTeamMember::create([
                    'project_id' => $project->id,
                    'user_id' => $employeeId,
                    'role' => 'team_member',
                    'joined_at' => now(),
                    'added_by' => Auth::id()
                ]);

                // Track new members (not in existing members list)
                if (!in_array($employeeId, $existingMemberIds)) {
                    $newMemberIds[] = $employeeId;
                }
            }
        }

        // Send notifications to NEW team members (assigned)
        foreach ($newMemberIds as $newMemberId) {
            \App\Models\Notification::notifyProjectAssigned($newMemberId, $project);
        }

        // Send notification to ALL current team members about project update
        $currentUser = Auth::user();
        if ($request->has('team_members') && is_array($request->team_members)) {
            foreach ($request->team_members as $employeeId) {
                // Don't notify the manager who made the update
                if ($employeeId != $currentUser->id) {
                    \App\Models\Notification::notifyProjectUpdated($employeeId, $project, $currentUser);
                }
            }
        }

        // Check if request is AJAX
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Project updated successfully'
            ]);
        }

        return redirect()->route('manager.project')->with('success', 'Project updated successfully');
    }

    // 🔹 Show project details
    public function show($id)
    {
        $project = Project::with(['teamMembers' => function($q) {
            $q->withPivot('role', 'joined_at');
        }])->findOrFail($id);

        // Check if user has permission (is manager or creator)
        $managerId = Auth::id();
        $isCreator = $project->created_by == $managerId;
        $isManager = $project->teamMembers()->where('user_id', $managerId)->where('role', 'manager')->exists();

        if (!$isCreator && !$isManager) {
            return redirect()->route('manager.project')->with('error', 'You do not have permission to view this project.');
        }

        return view('Project_Manager.project_show', compact('project'));
    }

    // 🔹 Delete project
    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route('manager.project')->with('success', 'Project deleted successfully');
    }
}