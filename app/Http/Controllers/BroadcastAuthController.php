<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BroadcastAuthController extends Controller
{
    /**
     * Authenticate the request for channel access.
     */
    public function authenticate(Request $request)
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $channelName = $request->input('channel_name');
        $socketId = $request->input('socket_id');


        // For project channels, check if user is a member
        if (str_starts_with($channelName, 'project.')) {
            $projectId = str_replace('project.', '', $channelName);
            
            // Check if user is project manager
            $project = \App\Models\Project::find($projectId);
            if ($project && $project->created_by == $user->id) {
                return response()->json([
                    'auth' => $socketId,
                    'channel_data' => [
                        'user_id' => $user->id,
                        'user_name' => $user->name,
                        'project_id' => $projectId
                    ]
                ]);
            }
            
            // Check if user is team member
            $teamMember = \App\Models\ProjectTeamMember::where('project_id', $projectId)
                ->where('user_id', $user->id)
                ->first();
                
            if ($teamMember) {
                return response()->json([
                    'auth' => $socketId,
                    'channel_data' => [
                        'user_id' => $user->id,
                        'user_name' => $user->name,
                        'project_id' => $projectId
                    ]
                ]);
            }
        }


        // For Reverb, we need to return the socket_id and channel_data
        if (str_starts_with($channelName, 'project.')) {
            $projectId = str_replace('project.', '', $channelName);
            
            // Check if user is project manager
            $project = \App\Models\Project::find($projectId);
            if ($project && $project->created_by == $user->id) {
                return response()->json([
                    'auth' => $socketId,
                    'channel_data' => [
                        'user_id' => $user->id,
                        'user_name' => $user->name,
                        'project_id' => $projectId
                    ]
                ]);
            }
            
            // Check if user is team member
            $teamMember = \App\Models\ProjectTeamMember::where('project_id', $projectId)
                ->where('user_id', $user->id)
                ->first();
                
            if ($teamMember) {
                return response()->json([
                    'auth' => $socketId,
                    'channel_data' => [
                        'user_id' => $user->id,
                        'user_name' => $user->name,
                        'project_id' => $projectId
                    ]
                ]);
            }
        }

        // Default response for non-project channels
        return response()->json(['error' => 'Unauthorized'], 403);
    }
}
