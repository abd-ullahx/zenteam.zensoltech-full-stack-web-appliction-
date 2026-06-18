<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $manager = Auth::user();
        $query = Complaint::where('complainant_role', 'manager')->where('complainant_id', $manager->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $complaints = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('project_manager.complaints.index', compact('complaints'));
    }

    public function create()
    {
        $employees = User::where('role', 'employee')->get();
        $other_managers = User::where('role', 'manager')->where('id', '!=', Auth::id())->get();
        return view('project_manager.complaints.create', compact('employees', 'other_managers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'complaint_type' => 'required|in:salary,attendance,behavior,harassment,workload,other',
            'respondent_id' => 'nullable|exists:users,id',
            'description' => 'required|string|min:20|max:2000',
            'priority' => 'required|in:1,2,3',
            'evidence' => 'nullable|file|max:5120',
        ]);

        $evidencePath = null;
        if ($request->hasFile('evidence')) {
            $evidencePath = $request->file('evidence')->store('complaints', 'public');
        }

        $complaint = Complaint::create([
            'complainant_id' => Auth::id(),
            'complainant_role' => 'manager',
            'respondent_id' => $request->respondent_id,
            'complaint_type' => $request->complaint_type,
            'description' => $request->description,
            'evidence' => $evidencePath,
            'priority' => $request->priority,
            'status' => 'pending',
        ]);

        $hrUsers = User::where('role', 'hr')->get();
        foreach ($hrUsers as $hrUser) {
            \App\Models\Notification::createNotification(
                $hrUser->id,
                'New Manager Complaint',
                Auth::user()->name . ' filed a complaint.',
                'complaint',
                ['complaint_id' => $complaint->id]
            );
        }

        return redirect()->route('manager.complaints.index')->with('success', 'Complaint filed successfully!');
    }

    public function show($id)
    {
        $complaint = Complaint::findOrFail($id);
        if ($complaint->complainant_id !== Auth::id()) {
            abort(403);
        }
        return view('project_manager.complaints.show', compact('complaint'));
    }
}
