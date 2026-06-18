<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DailyTask;
use Illuminate\Support\Facades\Auth;

class DailyTaskController extends Controller
{
    public function create(Request $request)
    {
        $user = Auth::user();
        $query = DailyTask::where('user_id', $user->id);

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        if ($request->filled('month')) {
            $query->whereMonth('date', $request->month)
                  ->whereYear('date', now()->year);
        }

        $tasks = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('employee.tasks.create', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:50',
            'description' => 'required|string|max:255',
            'challenges' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $today = now()->toDateString();

        // Check if a task already exists for today
        $existingTask = DailyTask::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if ($existingTask) {
            return redirect()->back()->with('error', 'You have already submitted a daily task for today.');
        }

        // Find manager based on the employee's project membership
        $manager_id = null;
        $project = $user->projects()->wherePivot('role', 'team_member')->first();
        if (!$project) {
            $project = $user->projects()->first();
        }

        if ($project) {
            $projectManager = $project->teamMembers()->wherePivot('role', 'manager')->first();
            $manager_id = $projectManager ? $projectManager->id : $project->created_by;
        }

        $task = DailyTask::create([
            'user_id' => $user->id,
            'manager_id' => $manager_id,
            'title' => $request->title,
            'description' => $request->description,
            'challenges' => $request->challenges,
            'status' => 'pending',
            'date' => $today,
        ]);

        if ($manager_id) {
            \App\Models\Notification::createNotification(
                $manager_id,
                'New Daily Task Submitted',
                $user->name . ' has submitted a daily task: "' . $task->title . '"',
                'task',
                ['task_id' => $task->id, 'type' => 'task_submission']
            );
        }

        return redirect()->back()->with('success', 'Your daily task has been submitted successfully.');
    }
}
