<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $query = Complaint::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('complainant_role')) {
            $query->where('complainant_role', $request->complainant_role);
        }

        $complaints = $query->orderBy('priority', 'desc')
                            ->orderBy('created_at', 'asc')
                            ->paginate(15);

        return view('hr.complaints.index', compact('complaints'));
    }

    public function show($id)
    {
        $complaint = Complaint::findOrFail($id);
        $staff = User::where('role', 'hr')->get();
        return view('hr.complaints.show', compact('complaint', 'staff'));
    }

    public function assign(Request $request, $id)
    {
        $request->validate(['hr_assigned_to' => 'required|exists:users,id']);

        $complaint = Complaint::findOrFail($id);
        $complaint->update([
            'hr_assigned_to' => $request->hr_assigned_to,
            'status' => 'under_review',
        ]);

        $assignedHR = User::find($request->hr_assigned_to);
        \App\Models\Notification::createNotification(
            $assignedHR->id,
            'Complaint Assigned',
            'A complaint has been assigned to you.',
            'complaint',
            ['complaint_id' => $complaint->id]
        );

        return back()->with('success', 'Complaint assigned successfully.');
    }

    public function respond(Request $request, $id)
    {
        $request->validate([
            'hr_response' => 'required|string|min:20|max:2000',
            'status' => 'required|in:resolved,closed,rejected',
        ]);

        $complaint = Complaint::findOrFail($id);
        $complaint->update([
            'hr_response' => $request->hr_response,
            'status' => $request->status,
            'resolved_at' => now(),
        ]);

        \App\Models\Notification::createNotification(
            $complaint->complainant_id,
            'Complaint Response',
            'Your complaint has been reviewed: ' . ucfirst($request->status),
            'complaint',
            ['complaint_id' => $complaint->id]
        );

        return back()->with('success', 'Response sent to complainant.');
    }

    public function downloadEvidence($id)
    {
        $complaint = Complaint::findOrFail($id);

        if (!$complaint->evidence) {
            return redirect()->back()->with('error', 'Evidence file not found.');
        }

        $path = storage_path('app/public/' . $complaint->evidence);

        if (!file_exists($path)) {
            return redirect()->back()->with('error', 'Evidence file not found.');
        }

        $mimeType = mime_content_type($path) ?: 'application/octet-stream';

        return response()->file($path, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"',
        ]);
    }
}
