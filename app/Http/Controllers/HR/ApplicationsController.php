<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\Interview;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationsController extends Controller
{
    /**
     * Display candidate management page with real applications
     */
    public function index(Request $request)
    {
        $query = JobApplication::with(['candidate.candidateProfile', 'jobPosition'])
            ->whereHas('candidate', function($q) {
                $q->where('role', 'candidate');
            });

        // Search by candidate name or position
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->whereHas('candidate', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('jobPosition', function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && !empty($request->status) && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $applications = $query->orderBy('applied_at', 'desc')->get();

        // Get stats
        $stats = [
            'total' => JobApplication::count(),
            'shortlisted' => JobApplication::where('status', 'shortlisted')->count(),
            'interview' => JobApplication::where('status', 'interview_scheduled')->count(),
            'under_review' => JobApplication::whereIn('status', ['submitted', 'under_review'])->count(),
        ];

        return view('hr.applications', compact('applications', 'stats'));
    }

    /**
     * Get single application details for modal
     */
    public function show($id)
    {
        $application = JobApplication::with(['candidate.candidateProfile', 'jobPosition'])->findOrFail($id);
        
        return view('hr.application-detail', compact('application'));
    }

    /**
     * Shortlist a candidate
     */
    public function shortlist($id)
    {
        $application = JobApplication::findOrFail($id);
        $application->update(['status' => 'shortlisted']);

        return redirect()->back()->with('success', 'Candidate has been shortlisted successfully!');
    }

    /**
     * Reject a candidate
     */
    public function reject($id)
    {
        $application = JobApplication::findOrFail($id);
        $application->update(['status' => 'rejected']);

        return redirect()->back()->with('success', 'Candidate has been rejected.');
    }

    /**
     * Schedule interview
     */
    public function scheduleInterview(Request $request, $id)
    {
        $request->validate([
            'interview_date' => 'required|date|after:today',
            'interview_time' => 'required|date_format:H:i',
            'interview_type' => 'required|in:phone,video,onsite',
            'interviewer_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'duration' => 'nullable|integer|min:15|max:240',
            'notes' => 'nullable|string|max:1000',
        ]);

        $application = JobApplication::findOrFail($id);
        $application->update(['status' => 'interview_scheduled']);

        // Create interview record
        Interview::create([
            'job_application_id' => $application->id,
            'scheduled_at' => $request->interview_date . ' ' . $request->interview_time,
            'duration' => $request->duration ?? 60,
            'location' => $request->location,
            'interviewer_name' => $request->interviewer_name,
            'outcome' => 'pending',
            'feedback' => $request->notes,
        ]);

        return redirect()->back()->with('success', 'Interview scheduled successfully!');
    }

    /**
     * Update application status
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:submitted,under_review,shortlisted,interview_scheduled,selected,rejected',
        ]);

        $application = JobApplication::findOrFail($id);
        $application->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status updated successfully!');
    }

    /**
     * Download resume
     */
    public function downloadResume($id)
    {
        $application = JobApplication::findOrFail($id);
        
        if (!$application->resume_path) {
            return redirect()->back()->with('error', 'Resume not found.');
        }

        $path = storage_path('app/public/' . $application->resume_path);
        
        if (!file_exists($path)) {
            return redirect()->back()->with('error', 'Resume file not found.');
        }

        return response()->download($path);
    }

    /**
     * Download additional documents
     */
    public function downloadDocuments($id)
    {
        $application = JobApplication::findOrFail($id);
        
        if (!$application->additional_documents_path) {
            return redirect()->back()->with('error', 'Documents not found.');
        }

        $path = storage_path('app/public/' . $application->additional_documents_path);
        
        if (!file_exists($path)) {
            return redirect()->back()->with('error', 'Documents file not found.');
        }

        return response()->download($path);
    }

    /**
     * View resume in browser (inline display)
     */
    public function viewResume($id)
    {
        $application = JobApplication::findOrFail($id);
        
        if (!$application->resume_path) {
            return redirect()->back()->with('error', 'Resume not found.');
        }

        $path = storage_path('app/public/' . $application->resume_path);
        
        if (!file_exists($path)) {
            return redirect()->back()->with('error', 'Resume file not found.');
        }

        $mimeType = mime_content_type($path);
        
        return response()->file($path, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"',
        ]);
    }

    /**
     * View additional documents in browser (inline display)
     */
    public function viewDocuments($id)
    {
        $application = JobApplication::findOrFail($id);
        
        if (!$application->additional_documents_path) {
            return redirect()->back()->with('error', 'Documents not found.');
        }

        $path = storage_path('app/public/' . $application->additional_documents_path);
        
        if (!file_exists($path)) {
            return redirect()->back()->with('error', 'Documents file not found.');
        }

        $mimeType = mime_content_type($path);
        
        return response()->file($path, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"',
        ]);
    }

    /**
     * Get initials from name
     */
    private function getInitials($name)
    {
        $words = explode(' ', $name);
        $initials = '';
        foreach ($words as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
        return substr($initials, 0, 2);
    }

    /**
     * Get avatar color based on ID
     */
    private function getAvatarColor($id)
    {
        $colors = ['#8b5cf6', '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#6366f1'];
        return $colors[$id % count($colors)];
    }

    /**
     * Calculate rating based on application quality
     */
    private function calculateRating($application)
    {
        $score = 4.0;
        
        if ($application->cover_letter) {
            $score += 0.3;
        }
        if ($application->resume_path) {
            $score += 0.3;
        }
        if ($application->additional_documents_path) {
            $score += 0.2;
        }
        
        return min($score, 5.0);
    }
}
