<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectUpdate;
use App\Events\ProjectUpdated;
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
                    'user_id' => $update->user_id,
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
        try {
            $user = Auth::user();
            
            // Check if user is part of this project
            $project = Project::whereHas('teamMembers', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->findOrFail($projectId);

            $validated = $request->validate([
                'message' => 'required|string|max:1000'
            ]);

            $update = ProjectUpdate::create([
                'project_id' => $projectId,
                'user_id' => $user->id,
                'message' => $request->message
            ]);

            // Prepare message data for broadcast
            $messageData = [
                'id' => $update->id,
                'user_id' => $user->id,
                'message' => $update->message,
                'user_name' => $user->name,
                'user_initials' => $this->getInitials($user->name),
                'user_color' => $this->getUserColor($user->id),
                'time' => $update->created_at->format('M j, Y \a\t g:i A'),
            ];
            
            // Broadcast the event to all connected clients with message data
            broadcast(new ProjectUpdated($project, $user, $messageData))->toOthers();

            // Load team members and create notifications
            $project->load('teamMembers');
            $project->teamMembers->where('id', '!=', $user->id)->each(function($member) use ($project, $user, $request) {
                \App\Models\Notification::notifyProjectMessage($member->id, $project, $user, $request->message);
            });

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
        } catch (\Exception $e) {
            \Log::error('storeUpdate failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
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
