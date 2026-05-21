<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Mail\ApplicationStatusMail;
use App\Models\JobApplication;
use App\Models\Interview;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ApplicationsController extends Controller
{
    /**
     * Display candidate management page with real applications
     */
    public function index(Request $request)
    {
        $query = JobApplication::with(['candidate.candidateProfile', 'jobPosition'])
            ->whereHas('candidate');

        // Search by candidate name, email, or position
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('candidate', function($sq) use ($search) {
                    $sq->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('jobPosition', function($sq) use ($search) {
                    $sq->where('title', 'like', "%{$search}%");
                });
            });
        }

        // Filter by status
        if ($request->filled('status') && $request->status !== 'all') {
            $statusMapping = [
                'new' => ['submitted', 'under_review'],
                'shortlisted' => ['shortlisted'],
                'interview' => ['interview_scheduled', 'interview_completed'],
                'accepted' => ['selected', 'offer_accepted'],
                'rejected' => ['rejected'],
            ];

            if (isset($statusMapping[$request->status])) {
                $query->whereIn('status', $statusMapping[$request->status]);
            } else {
                $query->where('status', $request->status);
            }
        }

        // Filter by date range
        if ($request->filled('date_filter')) {
            switch ($request->date_filter) {
                case 'today':
                    $query->whereDate('applied_at', today());
                    break;
                case 'week':
                    $query->whereBetween('applied_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereMonth('applied_at', now()->month)
                          ->whereYear('applied_at', now()->year);
                    break;
            }
        }

        $applications = $query->orderBy('applied_at', 'desc')->paginate(5)->withQueryString();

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
        $application = JobApplication::with(['candidate', 'jobPosition'])->findOrFail($id);
        $application->update(['status' => 'shortlisted']);

        // Notify candidate about shortlisting
        if ($application->candidate) {
            Notification::createNotification(
                $application->candidate->id,
                'Congratulations! You have been shortlisted',
                "You have been shortlisted for the position: " . $application->jobPosition->title . ". Our team will contact you soon for the next steps.",
                'success',
                ['application_id' => $application->id, 'job_position_id' => $application->job_position_id]
            );
        }

        return redirect()->back()->with('success', 'Candidate has been shortlisted successfully!');
    }

    /**
     * Reject a candidate
     */
    public function reject(Request $request, $id)
    {
        $application = JobApplication::with(['candidate', 'jobPosition', 'interviews'])->findOrFail($id);
        
        // Get optional rejection reason
        $rejectionReason = $request->input('rejection_reason');
        
        $application->update(['status' => 'rejected']);

        // Update interview outcome to fail if interview exists
        $interview = $application->interviews()->latest()->first();
        if ($interview) {
            $interview->update(['outcome' => 'fail']);
        }

        // Notify candidate about rejection
        if ($application->candidate) {
            // Build notification message with optional reason
            $notificationMessage = "Thank you for your interest in " . $application->jobPosition->title . ". After careful review, we have decided not to move forward with your application at this time.";
            if (!empty($rejectionReason)) {
                $notificationMessage .= " Reason: " . $rejectionReason;
            }
            
            Notification::createNotification(
                $application->candidate->id,
                'Application Status Update',
                $notificationMessage,
                'warning',
                ['application_id' => $application->id, 'job_position_id' => $application->job_position_id]
            );

            // Send email notification (FR-090)
            try {
                $message = "Thank you for your interest in the position of " . $application->jobPosition->title . ". After careful consideration of your application and qualifications, we have decided not to move forward with your candidacy at this time.";
                
                if (!empty($rejectionReason)) {
                    $message .= "\n\nReason: " . $rejectionReason;
                }
                
                $message .= "\n\nWe encourage you to apply for future openings that match your skills and experience.";
                
                Mail::to($application->candidate->email)
                    ->send(new ApplicationStatusMail($application, 'rejected', $message));
            } catch (\Exception $e) {
                \Log::warning('Rejection email failed: ' . $e->getMessage());
            }
        }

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
            'status' => 'required|in:submitted,under_review,shortlisted,interview_scheduled,interview_completed,selected,rejected',
        ]);

        $application = JobApplication::with(['candidate', 'jobPosition', 'interviews'])->findOrFail($id);
        $oldStatus = $application->status;
        $application->update(['status' => $request->status]);

        // Update interview outcome based on status
        $interview = $application->interviews()->latest()->first();
        if ($interview) {
            if ($request->status === 'selected') {
                $interview->update(['outcome' => 'pass']);
            } elseif ($request->status === 'rejected') {
                $interview->update(['outcome' => 'fail']);
            }
        }

        // Send notifications based on status change
        if ($application->candidate) {
            switch ($request->status) {
                case 'under_review':
                    if ($oldStatus !== 'under_review') {
                        Notification::createNotification(
                            $application->candidate->id,
                            'Application Under Review',
                            "Your application for " . $application->jobPosition->title . " is now under review by our hiring team.",
                            'info',
                            ['application_id' => $application->id, 'job_position_id' => $application->job_position_id]
                        );
                    }
                    break;

                case 'selected':
                    if ($oldStatus !== 'selected') {
                        Notification::createNotification(
                            $application->candidate->id,
                            'Congratulations! You have been selected',
                            "Great news! You have been selected for the position: " . $application->jobPosition->title . ". HR will contact you with the offer letter shortly.",
                            'success',
                            ['application_id' => $application->id, 'job_position_id' => $application->job_position_id]
                        );

                        // Send email notification (FR-090)
                        try {
                            $message = "We are pleased to inform you that you have been selected for the position of " . $application->jobPosition->title . ". Congratulations on your achievement! Our HR team will contact you shortly with the offer letter and next steps.";
                            Mail::to($application->candidate->email)
                                ->send(new ApplicationStatusMail($application, 'selected', $message));
                        } catch (\Exception $e) {
                            \Log::warning('Selected status email failed: ' . $e->getMessage());
                        }
                    }
                    break;
            }
        }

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
