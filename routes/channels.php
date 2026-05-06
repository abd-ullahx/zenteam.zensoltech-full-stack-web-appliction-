<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

// Public channel for projects - anyone can listen
Broadcast::channel('projects', function () {
    return true;
});

// Private channel for project chat - only project members can listen
Broadcast::channel('project.{projectId}', function ($user, $projectId) {
    // Ensure user is authenticated
    if (!$user) {
        return false;
    }
    
    // Check if user is a project manager (created the project)
    $project = \App\Models\Project::find($projectId);
    if ($project && $project->created_by == $user->id) {
        return true;
    }
    
    // Check if user is a team member of the project
    $teamMember = \App\Models\ProjectTeamMember::where('project_id', $projectId)
        ->where('user_id', $user->id)
        ->first();
    
    return $teamMember !== null;
});

// Private channel example for user-specific updates
Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
