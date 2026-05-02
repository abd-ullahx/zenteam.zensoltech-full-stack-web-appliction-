<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $projects = Project::withCount('tasks')->get();
        return view('Project_Manager.report', compact('projects'));
    }
}
