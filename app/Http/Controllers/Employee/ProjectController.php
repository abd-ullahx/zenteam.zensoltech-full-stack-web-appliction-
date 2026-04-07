<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectUpdate;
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

    /**
     * Get project updates/messages
     */
    public function getUpdates($projectId)
    {
        $user = Auth::user();
        
        // Check if user is part of this project
        $project = Project::whereHas('teamMembers', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->findOrFail($projectId);

        $updates = ProjectUpdate::where('project_id', $projectId)
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function($update) {
                return [
                    'id' => $update->id,
                    'message' => $update->message,
                    'user_name' => $update->user->name,
                    'user_initials' => $this->getInitials($update->user->name),
                    'user_color' => $this->getUserColor($update->user->id),
                    'time' => $update->created_at->format('M d, Y \a\t g:i A'),
                    'is_me' => $update->user_id === Auth::id()
                ];
            });

        return response()->json($updates);
    }

    /**
     * Store new project update/message
     */
    public function storeUpdate(Request $request, $projectId)
    {
        $user = Auth::user();
        
        // Check if user is part of this project
        $project = Project::whereHas('teamMembers', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })->findOrFail($projectId);

        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $update = ProjectUpdate::create([
            'project_id' => $projectId,
            'user_id' => $user->id,
            'message' => $request->message
        ]);

        return response()->json([
            'success' => true,
            'update' => [
                'id' => $update->id,
                'message' => $update->message,
                'user_name' => $user->name,
                'user_initials' => $this->getInitials($user->name),
                'user_color' => $this->getUserColor($user->id),
                'time' => $update->created_at->format('M d, Y \a\t g:i A'),
                'is_me' => true
            ]
        ]);
    }

    /**
     * Get user initials from name
     */
    private function getInitials($name)
    {
        $words = explode(' ', $name);
        $initials = '';
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper(substr($word, 0, 1));
            }
        }
        return substr($initials, 0, 2);
    }

    /**
     * Get consistent color for user
     */
    private function getUserColor($userId)
    {
        $colors = ['#1E40AF', '#9333EA', '#059669', '#DC2626', '#D97706', '#2563EB'];
        return $colors[$userId % count($colors)];
    }
}
