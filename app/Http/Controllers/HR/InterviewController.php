<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Mail\InterviewCancelledMail;
use App\Mail\InterviewRescheduledMail;
use App\Mail\InterviewScheduledMail;
use App\Models\Interview;
use App\Models\JobApplication;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class InterviewController extends Controller
{
    /**
     * Display interview management page
     */
    public function index(Request $request)
    {
        // Get shortlisted candidates for dropdown
        $shortlistedCandidates = JobApplication::with(['candidate', 'jobPosition'])
            ->where('status', 'shortlisted')
            ->get();

        // Base query for interviews
        $query = Interview::with(['application.candidate', 'application.jobPosition', 'application.candidate.candidateProfile']);

        // Search by candidate name, email, or position
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('application.candidate', function($sq) use ($search) {
                    $sq->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('application.jobPosition', function($sq) use ($search) {
                    $sq->where('title', 'like', "%{$search}%");
                });
            });
        }

        // Filter by status (upcoming, past_pending, completed)
        $filterStatus = $request->get('status', 'all');
        if ($filterStatus === 'upcoming') {
            $query->where('status', 'scheduled')->where('scheduled_at', '>=', now()->startOfDay());
        } elseif ($filterStatus === 'past_pending') {
            $query->where('status', 'scheduled')->where('scheduled_at', '<', now()->startOfDay());
        } elseif ($filterStatus === 'completed') {
            $query->where('status', 'completed');
        }

        // Sort
        $query->orderBy('scheduled_at', $filterStatus === 'completed' ? 'desc' : 'asc');

        // Paginate
        $interviews = $query->paginate(5)->withQueryString();

        // Get stats for the view
        $stats = [
            'total' => Interview::count(),
            'upcoming' => Interview::where('status', 'scheduled')->where('scheduled_at', '>=', now()->startOfDay())->count(),
            'today' => Interview::where('status', 'scheduled')->whereDate('scheduled_at', today())->count(),
            'completed' => Interview::where('status', 'completed')->count(),
            'pending_action' => Interview::where('status', 'scheduled')->where('scheduled_at', '<', now()->startOfDay())->count(),
        ];

        return view('hr.interviews', compact(
            'shortlistedCandidates',
            'interviews',
            'stats'
        ));
    }

    /**
     * Schedule new interview
     */
    public function schedule(Request $request)
    {
        $request->validate([
            'job_application_id' => 'required|exists:job_applications,id',
            'scheduled_at' => 'required|date|after_or_equal:today',
            'interview_time' => 'required|date_format:H:i',
            'duration' => 'required|integer|min:15|max:240',
            'interview_type' => 'required|in:phone,video,onsite',
            'location' => 'required|string|max:255',
            'interviewer_name' => 'required|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Combine date and time
        $scheduledDateTime = $request->scheduled_at . ' ' . $request->interview_time;

        // Create interview record
        $interview = Interview::create([
            'job_application_id' => $request->job_application_id,
            'scheduled_at' => $scheduledDateTime,
            'duration' => $request->duration,
            'interview_type' => $request->interview_type,
            'location' => $request->location,
            'interviewer_name' => $request->interviewer_name,
            'status' => 'scheduled',
            'outcome' => 'pending',
            'feedback' => $request->notes,
        ]);

        // Update application status
        $application = JobApplication::with(['candidate', 'jobPosition'])->find($request->job_application_id);
        $application->update(['status' => 'interview_scheduled']);

        // Notify candidate about interview
        if ($application->candidate) {
            Notification::createNotification(
                $application->candidate->id,
                'Interview Scheduled: ' . $application->jobPosition->title,
                "Your interview has been scheduled for " . $interview->scheduled_at->format('M j, Y') . " at " . $interview->scheduled_at->format('g:i A') . ". Type: " . ucfirst($request->interview_type) . " | Interviewer: " . $request->interviewer_name,
                'interview',
                ['interview_id' => $interview->id, 'job_application_id' => $application->id]
            );

            // Send email notification (FR-078)
            try {
                Mail::to($application->candidate->email)
                    ->send(new InterviewScheduledMail($interview, $application));
            } catch (\Exception $e) {
                \Log::warning('Interview scheduled email failed: ' . $e->getMessage());
            }
        }

        return redirect()->route('hr.interviews')->with('success', 'Interview scheduled successfully!');
    }

    /**
     * Complete interview with outcome
     */
    public function complete(Request $request, $id)
    {
        $interview = Interview::with(['application.candidate', 'application.jobPosition'])->findOrFail($id);

        // Time check removed for testing - allow marking interviews complete
        // TODO: Re-enable time check after testing

        $request->validate([
            'feedback' => 'nullable|string|max:1000',
            'outcome' => 'required|in:pass,fail',
        ]);

        $interview->update([
            'status' => 'completed',
            'outcome' => $request->outcome,
            'feedback' => $request->feedback,
        ]);

        // Update application status to interview_completed
        $application = $interview->application;
        if ($application) {
            $application->update(['status' => 'interview_completed']);
        }

        // Notify candidate about interview completion
        if ($application && $application->candidate) {
            if ($request->outcome === 'pass') {
                $resultText = 'Congratulations! You have passed the interview for ' . $application->jobPosition->title . '. Our team will contact you soon with the next steps.';
                $type = 'success';
            } else {
                $resultText = 'Thank you for taking the time to interview with us for the position of ' . $application->jobPosition->title . '. Unfortunately, we have decided not to move forward with your application at this time.';
                $type = 'warning';
            }
            
            Notification::createNotification(
                $application->candidate->id,
                'Interview Result Update: ' . $application->jobPosition->title,
                $resultText . ($request->feedback ? " Feedback: " . $request->feedback : ""),
                $type,
                ['interview_id' => $interview->id, 'outcome' => $request->outcome]
            );
        }

        return redirect()->route('hr.interviews')->with('success', 'Interview marked as completed!');
    }

    /**
     * Reschedule interview
     */
    public function reschedule(Request $request, $id)
    {
        $request->validate([
            'scheduled_at' => 'required|date|after_or_equal:today',
            'interview_time' => 'required|date_format:H:i',
        ]);

        $interview = Interview::with(['application.candidate', 'application.jobPosition'])->findOrFail($id);
        
        // Combine date and time
        $scheduledDateTime = $request->scheduled_at . ' ' . $request->interview_time;

        // Update existing interview with new date/time
        $interview->update([
            'scheduled_at' => $scheduledDateTime,
        ]);

        // Notify candidate about reschedule
        $application = $interview->application;
        if ($application && $application->candidate) {
            Notification::createNotification(
                $application->candidate->id,
                'Interview Rescheduled: ' . $application->jobPosition->title,
                "Your interview has been rescheduled to " . $interview->scheduled_at->format('M j, Y') . " at " . $interview->scheduled_at->format('g:i A') . ".",
                'warning',
                ['interview_id' => $interview->id]
            );

            // Send email notification for reschedule
            try {
                Mail::to($application->candidate->email)
                    ->send(new InterviewRescheduledMail($interview, $application));
            } catch (\Exception $e) {
                \Log::warning('Interview reschedule email failed: ' . $e->getMessage());
            }
        }

        return redirect()->route('hr.interviews')->with('success', 'Interview rescheduled successfully!');
    }

    /**
     * Cancel interview
     */
    public function cancel($id)
    {
        $interview = Interview::with(['application.candidate', 'application.jobPosition'])->findOrFail($id);
        
        // Get application and candidate before updating
        $application = $interview->application;
        
        $interview->update(['status' => 'cancelled']);

        // Revert application status back to shortlisted
        $application->update(['status' => 'shortlisted']);

        // Notify candidate about cancellation
        if ($application && $application->candidate) {
            Notification::createNotification(
                $application->candidate->id,
                'Interview Cancelled: ' . $application->jobPosition->title,
                "Your interview scheduled for " . $interview->scheduled_at->format('M j, Y') . " has been cancelled. You have been moved back to shortlisted candidates.",
                'error',
                ['interview_id' => $interview->id]
            );

            // Send email notification for cancellation
            try {
                Mail::to($application->candidate->email)
                    ->send(new InterviewCancelledMail($interview, $application));
            } catch (\Exception $e) {
                \Log::warning('Interview cancellation email failed: ' . $e->getMessage());
            }
        }

        return redirect()->back()->with('info', 'Interview cancelled.');
    }
}
