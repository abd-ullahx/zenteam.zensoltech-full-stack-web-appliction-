<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DailyTask;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class DailyTaskController extends Controller
{
    public function index(Request $request)
    {
        $manager = Auth::user();

        // Get employees under this manager's projects
        $employeeIds = \App\Models\ProjectTeamMember::whereIn('project_id', function ($query) use ($manager) {
            $query->select('id')
                  ->from('projects')
                  ->where('created_by', $manager->id);
        })->pluck('user_id')->unique();

        $employees = User::whereIn('id', $employeeIds)->get();

        // Build query
        $query = DailyTask::where('manager_id', $manager->id)->with('user');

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
        
        // Ensure the manager owns this task
        if ($task->manager_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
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
}
