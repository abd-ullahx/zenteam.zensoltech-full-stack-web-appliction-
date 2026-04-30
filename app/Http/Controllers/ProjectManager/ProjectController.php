<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\User;

use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    // 🔹 Show all projects
public function index()
{
    $projects = Project::all();

    // IMPORTANT: send employees
    $employees = User::where('role', 'employee')->get();

    return view('Project_Manager.project', compact('projects', 'employees'));
}


    // 🔹 Show create form
    public function create()
    {
        return view('project_manager.projects.create');
    }

    // 🔹 Store new project
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'team_size' => 'nullable|integer',
            'status' => 'required'
        ]);

        Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'team_size' => $request->team_size,
            'status' => $request->status,
            'created_by' => Auth::id()
        ]);

        return redirect()->route('project_manager.project')->with('success', 'Project created successfully');
    }

    // 🔹 Show single project
    public function show($id)
    {
        $project = Project::findOrFail($id);
        return view('project_manager.projects.show', compact('project'));
    }

    // 🔹 Show edit form
    public function edit($id)
    {
        $project = Project::findOrFail($id);
        return view('project_manager.projects.edit', compact('project'));
    }

    // 🔹 Update project
    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'team_size' => 'nullable|integer',
            'status' => 'required'
        ]);

        $project->update($request->all());

        return redirect()->route('project_manager.project')->with('success', 'Project updated successfully');
    }

    // 🔹 Delete project
    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route('project_manager.project')->with('success', 'Project deleted successfully');
    }
}