<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Show user's assigned projects with stats
     */
    public function index()
    {
        $user = Auth::user();
        $userId = $user->id;
        
        try {
            // Get user's assigned projects through the relationship
            $projects = $user->projects()
                ->with(['createdBy'])
                ->orderBy('projects.created_at', 'desc')
                ->get();
            
            // Get project stats
            $total = $projects->count();
            $active = $projects->where('status', 'active')->count() + $projects->where('status', 'in_progress')->count();
            $completed = $projects->where('status', 'completed')->count();
            
            // Calculate average progress based on tasks
            $avgProgress = 0;
            if ($projects->count() > 0) {
                $totalProgress = 0;
                foreach ($projects as $project) {
                    $totalTasks = $project->tasks()->count();
                    if ($totalTasks > 0) {
                        $completedTasks = $project->tasks()->where('status', 'completed')->count();
                        $totalProgress += ($completedTasks / $totalTasks) * 100;
                    }
                }
                $avgProgress = round($totalProgress / $projects->count());
            }
            
            $projectStats = [
                'total' => $total,
                'active' => $active,
                'completed' => $completed,
                'avg_progress' => $avgProgress,
            ];
        } catch (\Exception $e) {
            // If query fails, use static data and log the error
            \Log::error('Project query failed: ' . $e->getMessage());
            $projectStats = [
                'total' => 0,
                'active' => 0,
                'completed' => 0,
                'avg_progress' => 0,
            ];
            $projects = collect([]);
        }
        
        return view('employee.projects', compact('projectStats', 'projects'));
    }
}
