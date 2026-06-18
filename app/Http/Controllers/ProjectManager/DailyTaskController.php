<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DailyTask;
use App\Models\Project;
use App\Models\ProjectTeamMember;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class DailyTaskController extends Controller
{
    public function index(Request $request)
    {
        $manager = Auth::user();

        // Get projects managed by this manager, either by created_by or by project membership role
        $projectIds = Project::where('created_by', $manager->id)
            ->orWhereHas('teamMembers', function ($query) use ($manager) {
                $query->where('project_team_members.user_id', $manager->id)
                      ->where('project_team_members.role', 'manager');
            })
            ->pluck('id');

        // Get employees assigned to those projects
        $employeeIds = ProjectTeamMember::whereIn('project_id', $projectIds)
            ->where('role', 'team_member')
            ->pluck('user_id')
            ->unique();

        $employees = User::whereIn('id', $employeeIds)->get();

        // Build query by employees under this manager's projects
        $query = DailyTask::whereIn('user_id', $employeeIds)->with('user');

        // Filters
        if ($request->filled('employee_search')) {
            $search = $request->employee_search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date')) {
            $query->where('date', $request->date);
        } else {
            // Default to today if no date filter applied
            $query->where('date', now()->toDateString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tasks = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('Project_Manager.tasks.index', compact('tasks', 'employees'));
    }

    public function approve($id)
    {
        $task = DailyTask::findOrFail($id);
        
        // Ensure this manager can manage the task
        if ($task->manager_id !== Auth::id() && !$this->isManagerOfTask($task)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        if ($task->manager_id !== Auth::id()) {
            $task->manager_id = Auth::id();
        }

        if ($task->status === 'approved') {
            return response()->json(['success' => false, 'message' => 'Task is already approved.']);
        }

        $task->status = 'approved';
        $task->save();

        // Send notification to the employee
        if ($task->user) {
            \App\Models\Notification::createNotification(
                $task->user_id,
                'Task Approved',
                'Your daily task "' . $task->title . '" has been approved by your manager.',
                'task',
                ['task_id' => $task->id, 'type' => 'task_approval']
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Task approved successfully.'
        ]);
    }

    public function like($id)
    {
        $task = DailyTask::findOrFail($id);

        if ($task->manager_id !== Auth::id() && !$this->isManagerOfTask($task)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        if ($task->manager_id !== Auth::id()) {
            $task->manager_id = Auth::id();
        }

        $task->status = 'approved';
        $task->is_liked = true;
        $task->manager_comment = 'Noted and Acknowledged.';
        $task->save();

        if ($task->user) {
            \App\Models\Notification::createNotification(
                $task->user_id,
                'Task Acknowledged',
                'Your daily task "' . $task->title . '" has been liked/acknowledged by your manager.',
                'task',
                ['task_id' => $task->id, 'type' => 'task_approval']
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Task acknowledged successfully.',
            'comment' => $task->manager_comment
        ]);
    }

    public function comment(Request $request, $id)
    {
        $request->validate([
            'comment' => 'required|string|max:1000'
        ]);

        $task = DailyTask::findOrFail($id);

        if ($task->manager_id !== Auth::id() && !$this->isManagerOfTask($task)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        if ($task->manager_id !== Auth::id()) {
            $task->manager_id = Auth::id();
        }

        $task->status = 'approved';
        $task->manager_comment = $request->comment;
        $task->save();

        if ($task->user) {
            \App\Models\Notification::createNotification(
                $task->user_id,
                'Comment on Task',
                'Your manager commented on your daily task "' . $task->title . '": "' . substr($request->comment, 0, 30) . '..."',
                'task',
                ['task_id' => $task->id, 'type' => 'task_approval']
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Comment added and task approved.',
            'comment' => $task->manager_comment
        ]);
    }

    private function isManagerOfTask(DailyTask $task)
    {
        $manager = Auth::user();

        $projectIds = Project::where('created_by', $manager->id)
            ->orWhereHas('teamMembers', function ($query) use ($manager) {
                $query->where('project_team_members.user_id', $manager->id)
                      ->where('project_team_members.role', 'manager');
            })
            ->pluck('id');

        return ProjectTeamMember::whereIn('project_id', $projectIds)
            ->where('user_id', $task->user_id)
            ->exists();
    }
}
