<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\TaskUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $tasks = Task::whereHas('assignments', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->with('project', 'assignments')
            ->when(request('status'), function($query, $status) {
                return $query->where('status', $status);
            })
            ->when(request('priority'), function($query, $priority) {
                return $query->where('priority', $priority);
            })
            ->orderBy('deadline', 'asc')
            ->paginate(15);

        return view('employee.tasks.index', compact('tasks'));
    }

    public function show(Task $task)
    {
        // Verify task is assigned to current user
        $isAssigned = TaskAssignment::where('task_id', $task->id)
            ->where('user_id', auth()->id())
            ->exists();

        if (!$isAssigned) {
            abort(403);
        }

        $task->load([
            'project.createdBy',
            'assignments.user.employeeProfile',
            'comments.user.employeeProfile'
        ]);

        return view('employee.tasks.show', compact('task'));
    }

    public function updateStatus(Request $request, Task $task)
    {
        // Verify task is assigned to current user
        $isAssigned = TaskAssignment::where('task_id', $task->id)
            ->where('user_id', auth()->id())
            ->exists();

        if (!$isAssigned) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
            'progress_notes' => 'nullable|string|max:1000',
            'actual_hours' => 'nullable|integer|min:1',
        ]);

        $task->update([
            'status' => $request->status,
            'progress_notes' => $request->progress_notes,
            'actual_hours' => $request->actual_hours,
        ]);

        // If task is completed, set completion time
        if ($request->status === 'completed') {
            $task->update([
                'completed_at' => now(),
                'completed_by' => auth()->id(),
            ]);
        }

        return back()->with('success', 'Task status updated successfully.');
    }

    public function addComment(Request $request, Task $task)
    {
        // Verify task is assigned to current user
        $isAssigned = TaskAssignment::where('task_id', $task->id)
            ->where('user_id', auth()->id())
            ->exists();

        if (!$isAssigned) {
            abort(403);
        }

        $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $comment = $task->comments()->create([
            'user_id' => auth()->id(),
            'comment' => $request->comment,
        ]);

        // Notify other task assignees about the new comment
        $assignees = TaskAssignment::where('task_id', $task->id)
            ->where('user_id', '!=', auth()->id())
            ->pluck('user_id');
        
        foreach ($assignees as $userId) {
            Notification::notifyTaskCommentAdded($userId, $task, auth()->user(), $request->comment);
        }

        return back()->with('success', 'Comment added successfully.');
    }

    public function myTasks()
    {
        $user = Auth::user();
        
        $tasks = Task::whereHas('assignments', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->with(['project', 'assignments'])
            ->orderBy('deadline', 'asc')
            ->paginate(15);

        // Get task statistics
        $taskStats = [
            'total' => $tasks->total(),
            'pending' => Task::whereHas('assignments', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->where('status', 'pending')->count(),
            'in_progress' => Task::whereHas('assignments', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->where('status', 'in_progress')->count(),
            'completed' => Task::whereHas('assignments', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->where('status', 'completed')->count(),
        ];

        return view('employee.my-tasks', compact('tasks', 'taskStats'));
    }

    public function calendar()
    {
        $user = Auth::user();
        
        $tasks = Task::whereHas('assignments', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('status', '!=', 'completed')
            ->with('project')
            ->get();

        return view('employee.tasks.calendar', compact('tasks'));
    }

    public function performance()
    {
        $user = Auth::user();
        
        // Get task performance data for the last 6 months
        $months = collect();
        for ($i = 5; $i >= 0; $i--) {
            $months->push([
                'month' => now()->subMonths($i)->format('F Y'),
                'start_date' => now()->subMonths($i)->startOfMonth(),
                'end_date' => now()->subMonths($i)->endOfMonth(),
            ]);
        }

        $performanceData = $months->map(function($month) use ($user) {
            $tasks = Task::whereHas('assignments', function($query) use ($user, $month) {
                $query->where('user_id', $user->id);
            })->whereBetween('created_at', [$month['start_date'], $month['end_date']])
            ->get();

            return [
                'month' => $month['month'],
                'total_tasks' => $tasks->count(),
                'completed_tasks' => $tasks->where('status', 'completed')->count(),
                'completion_rate' => $tasks->count() > 0 ? 
                    round(($tasks->where('status', 'completed')->count() / $tasks->count()) * 100, 2) : 0,
                'avg_completion_time' => $tasks->where('status', 'completed')
                    ->avg(function($task) {
                        return $task->created_at->diffInDays($task->completed_at ?? $task->updated_at);
                    }) ?? 0,
            ];
        });

        return view('employee.tasks.performance', compact('performanceData'));
    }

    public function exportTasks(Request $request)
    {
        $user = Auth::user();
        
        $startDate = $request->start_date ?? now()->startOfMonth();
        $endDate = $request->end_date ?? today();

        $tasks = Task::whereHas('assignments', function($query) use ($user, $startDate, $endDate) {
                $query->where('user_id', $user->id);
            })
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('project')
            ->orderBy('created_at')
            ->get();

        $csvData = [];
        $csvData[] = ['Task Title', 'Project', 'Status', 'Priority', 'Deadline', 'Created Date', 'Completed Date', 'Estimated Hours', 'Actual Hours'];

        foreach ($tasks as $task) {
            $csvData[] = [
                $task->title,
                $task->project->name,
                $task->status,
                $task->priority,
                $task->deadline->format('Y-m-d'),
                $task->created_at->format('Y-m-d'),
                $task->completed_at ? $task->completed_at->format('Y-m-d') : 'N/A',
                $task->estimated_hours ?? 'N/A',
                $task->actual_hours ?? 'N/A',
            ];
        }

        $filename = 'my_tasks_' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function updateProgress(Request $request, Task $task)
    {
        // Verify task is assigned to current user
        $isAssigned = TaskAssignment::where('task_id', $task->id)
            ->where('user_id', auth()->id())
            ->exists();

        if (!$isAssigned) {
            return redirect()->back()->with('error', 'You are not assigned to this task.');
        }

        $request->validate([
            'progress' => 'required|integer|min:0|max:100',
            'status' => 'required|in:pending,in_progress,completed',
            'notes' => 'nullable|string|max:1000',
        ]);

        $oldProgress = $task->progress ?? 0;
        $oldStatus = $task->status;

        // Update task
        $task->update([
            'progress' => $request->progress,
            'status' => $request->status,
        ]);

        // If task is completed, set completion time
        if ($request->status === 'completed' && $oldStatus !== 'completed') {
            $task->update([
                'completed_at' => now(),
                'completed_by' => auth()->id(),
            ]);
        }

        // Create update history record
        TaskUpdate::create([
            'task_id' => $task->id,
            'user_id' => auth()->id(),
            'progress_before' => $oldProgress,
            'progress_after' => $request->progress,
            'status_before' => $oldStatus,
            'status_after' => $request->status,
            'notes' => $request->notes,
        ]);

        // Notify task assignees about status change
        if ($oldStatus !== $request->status) {
            $assignees = TaskAssignment::where('task_id', $task->id)
                ->where('user_id', '!=', auth()->id())
                ->pluck('user_id');
            
            foreach ($assignees as $userId) {
                Notification::notifyTaskStatusUpdated($userId, $task, $oldStatus, $request->status, auth()->user());
            }
        }

        return redirect()->back()->with('success', 'Task updated successfully!');
    }

    /**
     * Get recent task activities for dashboard
     */
    public static function getRecentActivities($userId, $limit = 5)
    {
        $activities = [];
        
        $recentTasks = Task::whereHas('assignments', function($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->with('project')
            ->orderBy('created_at', 'desc')
            ->take($limit)
            ->get();

        foreach ($recentTasks as $task) {
            $activities[] = [
                'type' => 'task',
                'title' => 'New Task Assigned',
                'description' => $task->title . ($task->project ? ' (' . $task->project->title . ')' : ''),
                'time' => $task->created_at,
                'icon' => 'fa-clipboard-list',
                'badge_class' => 'badge-soft-primary'
            ];
        }
        
        return $activities;
    }
}
