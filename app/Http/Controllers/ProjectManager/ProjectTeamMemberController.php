<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use App\Models\ProjectTeamMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProjectTeamMemberController extends Controller
{
    /**
     * Get team members for a project
     */
    public function index($projectId)
    {
        $teamMembers = ProjectTeamMember::where('project_id', $projectId)
            ->with('user:id,name')
            ->get();
            
        return response()->json([
            'success' => true,
            'team_members' => $teamMembers
        ]);
    }
    
    /**
     * Store new team member
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'user_id' => 'required|exists:users,id',
            'role' => 'required|string|max:255'
        ]);
        
        $teamMember = ProjectTeamMember::create($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Team member added successfully',
            'team_member' => $teamMember->load('user:id,name')
        ]);
    }
    
    /**
     * Update team member
     */
    public function update(Request $request, $id)
    {
        $teamMember = ProjectTeamMember::findOrFail($id);
        
        $validated = $request->validate([
            'role' => 'required|string|max:255'
        ]);
        
        $teamMember->update($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Team member updated successfully',
            'team_member' => $teamMember->load('user:id,name')
        ]);
    }
    
    /**
     * Delete team member
     */
    public function destroy($id)
    {
        $teamMember = ProjectTeamMember::findOrFail($id);
        $teamMember->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Team member removed successfully'
        ]);
    }
    
    /**
     * Get available employees for team member selection
     */
    public function getEmployees()
    {
        $employees = User::where('role', 'employee')
            ->select('id', 'name')
            ->get();
            
        return response()->json([
            'success' => true,
            'employees' => $employees
        ]);
    }
}
