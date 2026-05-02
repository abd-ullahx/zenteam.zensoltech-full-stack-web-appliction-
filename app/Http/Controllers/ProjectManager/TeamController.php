<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        // Get employees assigned to projects managed by this manager
        // For now, getting all employees as a placeholder
        $teamMembers = User::where('role', 'employee')->with('employeeProfile')->get();
        return view('Project_Manager.Team', compact('teamMembers'));
    }

    public function show($id)
    {
        $member = User::with(['employeeProfile', 'tasks', 'projects'])->findOrFail($id);
        return view('Project_Manager.Team_show', compact('member'));
    }
}
