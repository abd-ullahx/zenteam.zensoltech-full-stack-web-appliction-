<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Project;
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
            // Get project stats from database using correct teamMembers relationship
            $baseQuery = Project::whereHas('teamMembers', function($query) use ($userId) {
                $query->where('user_id', $userId);
            });
            
            $total = (clone $baseQuery)->count();
            $active = (clone $baseQuery)->where(function($q) {
                $q->where('status', 'active')->orWhere('status', 'in_progress');
            })->count();
            $completed = (clone $baseQuery)->where('status', 'completed')->count();
            $avgProgress = $total > 0 ? round((clone $baseQuery)->avg('progress') ?? 0) : 0;
            
            $projectStats = [
                'total' => $total,
                'active' => $active,
                'completed' => $completed,
                'avg_progress' => $avgProgress,
            ];
            
            // Get user's assigned projects with relationships
            $projects = Project::whereHas('teamMembers', function($query) use ($userId) {
                    $query->where('user_id', $userId);
                })
                ->with(['teamMembers', 'createdBy'])
                ->orderBy('created_at', 'desc')
                ->get();
        } catch (\Exception $e) {
            // If query fails, use static data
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
