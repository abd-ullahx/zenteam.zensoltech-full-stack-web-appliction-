<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use App\Models\EmployeeProfile;
use App\Models\Interview;
use App\Models\JobApplication;
use App\Models\JobPosition;
use App\Models\User;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JobApplicationController extends Controller
{
    /**
     * Show public job application form (for Zensol integration)
     */
    public function showForm($jobId)
    {
        $user = Auth::user();
        
        // Check if user is authenticated
        if (!$user) {
            return redirect()->route('login')
                ->with('info', 'Please login or register to apply for this job');
        }
        
        // Check if profile is complete
        if (!$this->isProfileComplete($user)) {
            return redirect()->route('employee.view-details')
                ->with('info', 'Please complete your profile before applying for this job');
        }
        
        $job = JobPosition::findOrFail($jobId);
        
        // Verify job is open
        if ($job->status !== 'open') {
            return redirect()->route('employee.available-jobs')
                ->with('error', 'This job is no longer available.');
        }
        
        // Check if already applied
        $existingApplication = JobApplication::where('candidate_id', $user->id)
            ->where('job_position_id', $jobId)
            ->first();
        
        if ($existingApplication) {
            return redirect()->route('employee.view-tracking')
                ->with('info', 'You have already applied for this job.');
        }
        
        return view('employee.apply-jobs', compact('job'));
    }
    
    /**
     * Check if candidate profile is complete
     */
    private function isProfileComplete($user)
    {
        $profile = CandidateProfile::where('user_id', $user->id)->first();
        
        if (!$profile) {
            return false;
        }
        
        // Required fields that must be filled
        $requiredFields = [
            'cnic',
            'date_of_birth',
            'gender',
            'nationality',
            'permanent_address',
        ];
        
        foreach ($requiredFields as $field) {
            if (empty($profile->$field)) {
                return false;
            }
        }
        
        return true;
    }

    /**
     * Show available jobs page with profile completion check
     */
    public function availableJobs()
    {
        $user = Auth::user();
        
        // Check if profile is complete
        if (!$this->isProfileComplete($user)) {
            return redirect()->route('employee.view-details')
                ->with('warning', 'Please complete your profile details before applying for jobs. All required fields must be filled.');
        }
        
        // Get HR user IDs
        $hrUserIds = User::where('role', 'hr')->pluck('id')->toArray();
        
        // Get open job postings posted by HR only
        $jobs = JobPosition::where('status', 'open')
            ->whereIn('posted_by', $hrUserIds)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Get user's applied jobs
        $appliedJobs = JobApplication::where('candidate_id', $user->id)
            ->pluck('job_position_id')
            ->toArray();
        
        // Check if no jobs available
        if ($jobs->isEmpty()) {
            return view('employee.available-jobs', compact('jobs', 'appliedJobs'))
                ->with('info', 'No vacancy available at the moment. Please check back later.');
        }
        
        return view('employee.available-jobs', compact('jobs', 'appliedJobs'));
    }

    /**
     * Show job application form with profile completion check
     */
    public function showApplyForm($jobId)
    {
        $user = Auth::user();
        
        // Check if profile is complete
        if (!$this->isProfileComplete($user)) {
            return redirect()->route('employee.view-details')
                ->with('warning', 'Please complete your profile details before applying for jobs. All required fields must be filled.');
        }
        
        $job = JobPosition::findOrFail($jobId);
        
        // Verify job was posted by HR
        $jobPoster = User::find($job->posted_by);
        if (!$jobPoster || $jobPoster->role !== 'hr') {
            return redirect()->route('employee.available-jobs')
                ->with('error', 'This job posting is not available.');
        }
        
        return view('employee.apply-jobs', compact('job'));
    }

    /**
     * Submit job application
     */
    public function submitApplication(Request $request, $jobId)
    {
        $user = Auth::user();
        
        // Check if profile is complete
        if (!$this->isProfileComplete($user)) {
            return redirect()->route('employee.view-details')
                ->with('warning', 'Please complete your profile details before applying for jobs. All required fields must be filled.');
        }
        
        $job = JobPosition::findOrFail($jobId);
        
        // Check if already applied
        $existingApplication = JobApplication::where('candidate_id', $user->id)
            ->where('job_position_id', $jobId)
            ->first();
        
        if ($existingApplication) {
            // If rejected, cannot apply again for this job
            if ($existingApplication->status === 'rejected') {
                return redirect()->route('employee.available-jobs')
                    ->with('error', 'You cannot apply for this position again as your previous application was rejected. You may apply for other available jobs.');
            }
            
            return redirect()->route('employee.available-jobs')
                ->with('info', 'You have already applied for this position.');
        }
        
        // Validate application
        $validated = $request->validate([
            'cover_letter' => 'nullable|string|max:2000',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'additional_documents' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ], [
            'cover_letter.max' => 'Cover letter cannot exceed 2000 characters.',
            'resume.mimes' => 'Resume must be in PDF, DOC, or DOCX format.',
            'resume.max' => 'Resume file size cannot exceed 5MB.',
            'additional_documents.mimes' => 'Additional documents must be in PDF, DOC, DOCX, JPG, JPEG, or PNG format.',
            'additional_documents.max' => 'Additional documents file size cannot exceed 10MB.',
        ]);
        
        try {
            // Handle file uploads
            $resumePath = null;
            $additionalDocsPath = null;
            
            if ($request->hasFile('resume')) {
                $resumePath = $request->file('resume')->store('applications/resumes', 'public');
            }
            
            if ($request->hasFile('additional_documents')) {
                $additionalDocsPath = $request->file('additional_documents')->store('applications/additional', 'public');
            }
            
            // Create job application
            $application = JobApplication::create([
                'candidate_id' => $user->id,
                'job_position_id' => $jobId,
                'cover_letter' => $validated['cover_letter'] ?? null,
                'resume_path' => $resumePath,
                'additional_documents_path' => $additionalDocsPath,
                'status' => 'submitted',
                'applied_at' => now(),
            ]);

            // Notify HR about new job application
            $hrUsers = User::where('role', 'hr')->get();
            foreach ($hrUsers as $hr) {
                \App\Models\Notification::notifyNewJobApplication($hr->id, $application, $user);
            }

            return redirect()->route('employee.available-jobs')
                ->with('success', 'Your job application has been submitted successfully! You can track the status in View Tracking.');
                
        } catch (\Exception $e) {
            \Log::error('Job application submission failed: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            return redirect()->back()
                ->with('error', 'Error: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * View application tracking with step-by-step status
     */
    public function viewTracking()
    {
        $user = Auth::user();
        
        // Get user's latest application with related data
        $application = JobApplication::where('candidate_id', $user->id)
            ->with(['jobPosition', 'interviews'])
            ->orderBy('applied_at', 'desc')
            ->first();
        
        // Always build tracking steps - if no application, all steps are pending
        $trackingSteps = $this->buildTrackingSteps($application);
        return view('employee.view-tracking', compact('trackingSteps', 'application'));
    }

    /**
     * Build tracking steps based on application status
     */
    private function buildTrackingSteps($application)
    {
        // If no application, show all 4 steps as pending
        if (!$application) {
            return [
                [
                    'id' => 1,
                    'title' => 'Application Submission',
                    'description' => 'Submit your application to begin the process',
                    'date' => null,
                    'status' => 'pending',
                    'icon' => 'fa-check'
                ],
                [
                    'id' => 2,
                    'title' => 'Review by Hiring Team',
                    'description' => 'Application pending review by HR team',
                    'date' => null,
                    'status' => 'pending',
                    'icon' => 'fa-user-check'
                ],
                [
                    'id' => 3,
                    'title' => 'Interview & Shortlisting',
                    'description' => 'Waiting for interview invitation',
                    'date' => null,
                    'status' => 'pending',
                    'icon' => 'fa-users'
                ],
                [
                    'id' => 4,
                    'title' => 'Offer Issuance',
                    'description' => 'Offer will be issued upon successful completion',
                    'date' => null,
                    'status' => 'pending',
                    'icon' => 'fa-file-signature'
                ],
            ];
        }

        $status = $application->status;
        $interview = $application->latestInterview;
        
        // Step 1: Application Submission
        $steps = [
            [
                'id' => 1,
                'title' => 'Application Submission',
                'description' => 'Application successfully submitted',
                'date' => $application->applied_at?->format('M d, Y'),
                'status' => 'completed',
                'icon' => 'fa-check'
            ]
        ];

        // Step 2: Review by Hiring Team
        $steps[] = [
            'id' => 2,
            'title' => 'Review by Hiring Team',
            'description' => $this->getReviewDescription($status),
            'date' => $this->getReviewDate($application),
            'status' => $this->isReviewed($status) ? 'completed' : 'pending',
            'icon' => 'fa-user-check'
        ];

        // Step 3: Interview & Shortlisting
        $interviewStatus = 'pending';
        $interviewDesc = 'Waiting for interview invitation';
        $interviewDate = null;
        
        if ($status === 'shortlisted') {
            $interviewStatus = 'in_progress';
            $interviewDesc = 'Shortlisted - Waiting for interview schedule';
            $interviewDate = $application->updated_at?->format('M d, Y');
        } elseif ($status === 'interview_scheduled' || ($interview && $interview->status === 'scheduled')) {
            $interviewStatus = 'in_progress';
            $interviewDesc = 'Interview scheduled for ' . ($interview ? $interview->scheduled_at?->format('M d, Y \a\t h:i A') : 'TBD');
            $interviewDate = $interview?->scheduled_at?->format('M d, Y');
        } elseif ($interview && $interview->status === 'completed') {
            if ($interview->outcome === 'pass') {
                $interviewStatus = 'pass';
                $interviewDesc = 'Congratulations! You have passed the interview.';
                $interviewDate = $interview->updated_at?->format('M d, Y');
            } elseif ($interview->outcome === 'fail') {
                $interviewStatus = 'fail';
                $interviewDesc = 'Unfortunately, you did not pass the interview.';
                $interviewDate = $interview->updated_at?->format('M d, Y');
            } else {
                $interviewStatus = 'completed';
                $interviewDesc = 'Interview completed - Pending outcome review';
                $interviewDate = $interview->updated_at?->format('M d, Y');
            }
        } elseif ($status === 'rejected') {
            $interviewStatus = 'fail';
            $interviewDesc = 'Application rejected by hiring team.';
            $interviewDate = $application->updated_at?->format('M d, Y');
        } elseif (in_array($status, ['selected', 'interview_completed', 'offer_sent', 'offer_accepted', 'hired'])) {
            // Check if latest completed interview exists
            if ($interview && $interview->outcome === 'pass') {
                $interviewStatus = 'pass';
                $interviewDesc = 'Congratulations! You have passed the interview.';
            } else {
                $interviewStatus = 'completed';
                $interviewDesc = 'Interview completed successfully.';
            }
            $interviewDate = $interview?->updated_at?->format('M d, Y') ?? $application->updated_at?->format('M d, Y');
        }

        $steps[] = [
            'id' => 3,
            'title' => 'Interview & Shortlisting',
            'description' => $interviewDesc,
            'date' => $interviewDate,
            'status' => $interviewStatus,
            'icon' => 'fa-users'
        ];

        // Step 4: Offer Issuance (ONLY show if NOT failed/rejected)
        if ($interviewStatus !== 'fail' && $status !== 'rejected') {
            $steps[] = [
                'id' => 4,
                'title' => 'Offer Issuance',
                'description' => $this->getOfferDescription($status),
                'date' => in_array($status, ['selected', 'offer_sent', 'offer_accepted', 'hired']) ? $application->updated_at?->format('M d, Y') : null,
                'status' => $this->getOfferStatus($status),
                'icon' => 'fa-file-signature'
            ];
        }

        return $steps;
    }

    private function isReviewed($status)
    {
        return in_array($status, ['under_review', 'reviewed', 'shortlisted', 'interview_scheduled', 'interview_completed', 'interview_passed', 'interview_failed', 'offer_sent', 'offer_accepted', 'hired', 'rejected']);
    }

    private function getReviewDescription($status)
    {
        return match($status) {
            'pending' => 'Application pending review',
            'under_review', 'reviewed', 'shortlisted', 'interview_scheduled', 'interview_completed', 'interview_passed', 'interview_failed', 'offer_sent', 'offer_accepted', 'hired' => 'Application reviewed by HR',
            'rejected' => 'Application rejected by HR',
            default => 'Application pending review'
        };
    }

    private function getReviewDate($application)
    {
        return $application->updated_at?->format('M d, Y');
    }

    private function getInterviewDescription($status, $interview)
    {
        if ($status === 'shortlisted') {
            return 'Shortlisted - Waiting for interview schedule';
        }
        if ($status === 'interview_scheduled' && $interview) {
            return 'Interview scheduled for ' . $interview->scheduled_at?->format('M d, Y');
        }
        if (in_array($status, ['selected', 'interview_completed', 'interview_passed', 'offer_sent', 'offer_accepted', 'hired'])) {
            return 'Interview completed - Candidate selected';
        }
        if ($status === 'interview_failed') {
            return 'Interview completed - Candidate not selected';
        }
        return 'Waiting for interview invitation';
    }

    private function getInterviewStatus($status, $interview)
    {
        if (in_array($status, ['selected', 'interview_completed', 'interview_passed', 'interview_failed', 'offer_sent', 'offer_accepted', 'hired'])) {
            return 'completed';
        }
        if ($status === 'shortlisted') {
            return 'in_progress';
        }
        if ($status === 'interview_scheduled' || ($interview && $interview->status === 'scheduled')) {
            return 'in_progress';
        }
        return 'pending';
    }

    private function getOfferDescription($status)
    {
        return match($status) {
            'offer_sent' => 'Offer letter sent - Pending candidate response',
            'offer_accepted' => 'Offer accepted by candidate',
            'hired' => 'Candidate hired successfully',
            'selected', 'interview_completed', 'interview_passed' => 'Interview passed - Offer pending',
            'interview_failed' => 'Not selected for offer',
            'rejected' => 'Application rejected',
            default => 'Pending interview completion'
        };
    }

    private function getOfferStatus($status)
    {
        return match($status) {
            'offer_sent', 'offer_accepted', 'hired' => 'completed',
            'selected', 'interview_completed', 'interview_passed' => 'in_progress',
            'interview_failed', 'rejected' => 'rejected',
            default => 'pending'
        };
    }

    /**
     * Accept offer letter - triggers role conversion from candidate to employee
     */
    public function acceptOffer($applicationId)
    {
        $user = Auth::user();
        
        // Find the offer through job application
        $application = JobApplication::where('id', $applicationId)
            ->where('candidate_id', $user->id)
            ->where('status', 'offer_sent')
            ->with('jobPosition')
            ->first();
        
        if (!$application) {
            return redirect()->route('employee.view-tracking')
                ->with('error', 'Offer not found or already processed.');
        }

        // Get the offer
        $offer = \App\Models\Offer::where('job_application_id', $application->id)
            ->where('status', 'sent')
            ->first();
        
        if (!$offer) {
            return redirect()->route('employee.view-tracking')
                ->with('error', 'Offer not found or already processed.');
        }

        // Check if offer has expired
        if ($offer->is_expired) {
            $offer->update(['status' => 'expired']);
            $application->update(['status' => 'rejected']);
            
            \App\Models\Notification::createNotification(
                $user->id,
                'Offer Expired',
                'Your job offer has expired. Your application has been rejected.',
                'offer',
                ['job_application_id' => $application->id]
            );
            
            return redirect()->route('employee.view-tracking')
                ->with('error', 'This offer has expired. Your application has been rejected.');
        }
        
        try {
            DB::beginTransaction();
            
            // 1. Update offer status
            $offer->update([
                'status' => 'accepted',
                'accepted_at' => now()
            ]);
            
            // 2. Update application status
            $application->update(['status' => 'offer_accepted']);
            
            // 3. Update user role from candidate to employee
            $user->update(['role' => 'employee']);
            
            // 4. Create employee profile from candidate profile
            $candidateProfile = CandidateProfile::where('user_id', $user->id)->first();
            
            if ($candidateProfile) {
                EmployeeProfile::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'gender' => $candidateProfile->gender,
                        'department' => $application->jobPosition->department ?? 'General',
                        'position' => $application->jobPosition->title,
                        'hire_date' => now(),
                        'address' => $candidateProfile->permanent_address ?? $candidateProfile->current_address,
                        'emergency_contact_name' => $candidateProfile->emergency_contact_name,
                        'emergency_contact_phone' => $candidateProfile->emergency_contact_phone,
                        'date_of_birth' => $candidateProfile->date_of_birth,
                        'cnic' => $candidateProfile->cnic,
                        'nationality' => $candidateProfile->nationality,
                    ]
                );
            }
            
            DB::commit();
            
            // 5. Notify HR about offer acceptance
            $hrUsers = User::where('role', 'hr')->get();
            foreach ($hrUsers as $hr) {
                \App\Models\Notification::createNotification(
                    $hr->id,
                    'Offer Accepted',
                    "{$user->name} has accepted the offer for {$application->jobPosition->title}. The candidate has been converted to an employee.",
                    'offer',
                    [
                        'job_application_id' => $application->id,
                        'offer_id' => $offer->id,
                        'candidate_id' => $user->id,
                        'candidate_name' => $user->name,
                        'position' => $application->jobPosition->title,
                        'action' => 'accepted'
                    ]
                );
            }
            
            // Store flag in session to trigger PDF download on next page
            session(['download_offer_letter' => true]);
            
            return redirect()->route('employee.dashboard')
                ->with('success', 'Offer accepted successfully! You are now an employee. Your offer letter is being downloaded.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Offer acceptance failed: ' . $e->getMessage());
            
            return redirect()->route('employee.view-tracking')
                ->with('error', 'Failed to accept offer: ' . $e->getMessage());
        }
    }

    /**
     * Reject offer letter - candidate remains candidate
     */
    public function rejectOffer(Request $request, $applicationId)
    {
        $user = Auth::user();
        
        // Find the application
        $application = JobApplication::where('id', $applicationId)
            ->where('candidate_id', $user->id)
            ->where('status', 'offer_sent')
            ->with('jobPosition')
            ->first();
        
        if (!$application) {
            return redirect()->route('employee.view-tracking')
                ->with('error', 'Offer not found or already processed.');
        }

        // Get the offer
        $offer = \App\Models\Offer::where('job_application_id', $application->id)
            ->where('status', 'sent')
            ->first();
        
        if (!$offer) {
            return redirect()->route('employee.view-tracking')
                ->with('error', 'Offer not found or already processed.');
        }

        // Check if offer has expired
        if ($offer->is_expired) {
            $offer->update(['status' => 'expired']);
            $application->update(['status' => 'rejected']);
            
            \App\Models\Notification::createNotification(
                $user->id,
                'Offer Expired',
                'Your job offer has expired. Your application has been rejected.',
                'offer',
                ['job_application_id' => $application->id]
            );
            
            return redirect()->route('employee.view-tracking')
                ->with('error', 'This offer has expired. Your application has been rejected.');
        }
        
        $validated = $request->validate([
            'rejection_reason' => 'nullable|string|max:1000',
        ]);
        
        try {
            DB::beginTransaction();
            
            // Update offer status with rejection reason
            $offer->update([
                'status' => 'rejected',
                'rejected_at' => now(),
                'rejection_reason' => $validated['rejection_reason'] ?? null,
            ]);
            
            // Update application status
            $application->update(['status' => 'rejected']);
            
            DB::commit();
            
            // Notify HR about offer rejection
            $hrUsers = User::where('role', 'hr')->get();
            foreach ($hrUsers as $hr) {
                $reasonText = !empty($validated['rejection_reason']) 
                    ? " Reason: {$validated['rejection_reason']}" 
                    : '';
                    
                \App\Models\Notification::createNotification(
                    $hr->id,
                    'Offer Rejected',
                    "{$user->name} has declined the offer for {$application->jobPosition->title}.{$reasonText}",
                    'offer',
                    [
                        'job_application_id' => $application->id,
                        'offer_id' => $offer->id,
                        'candidate_id' => $user->id,
                        'candidate_name' => $user->name,
                        'position' => $application->jobPosition->title,
                        'action' => 'rejected',
                        'reason' => $validated['rejection_reason'] ?? null
                    ]
                );
            }
            
            return redirect()->route('employee.view-tracking')
                ->with('info', 'You have declined the job offer. You remain a candidate and can apply for other positions.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Offer rejection failed: ' . $e->getMessage());
            
            return redirect()->route('employee.view-tracking')
                ->with('error', 'Failed to process offer rejection. Please try again.');
        }
    }

    /**
     * Show offer letter page
     */
    public function offerLetter()
    {
        $user = Auth::user();

        // Check if user has an offer sent by HR
        $application = JobApplication::where('candidate_id', $user->id)
            ->whereIn('status', ['offer_sent', 'offer_accepted', 'hired'])
            ->with(['jobPosition', 'offer'])
            ->orderBy('applied_at', 'desc')
            ->first();

        // Check if user has a scheduled interview
        $interview = null;
        if (!$application) {
            $interview = Interview::whereHas('application', function($q) use ($user) {
                    $q->where('candidate_id', $user->id);
                })
                ->where('status', 'scheduled')
                ->with(['application.jobPosition'])
                ->orderBy('scheduled_at', 'desc')
                ->first();
                
            if ($interview) {
                $application = $interview->application;
            }
        }

        if (!$application && !$interview) {
            return redirect()->route('employee.view-tracking')
                ->with('info', 'No offer letter or scheduled interview available at the moment.');
        }

        // Check if offer has expired (5 days validity)
        if ($application && $application->status === 'offer_sent' && $application->offer_sent_at) {
            $expiryDate = $application->offer_sent_at->copy()->addDays(5);
            if (now()->greaterThan($expiryDate)) {
                // Auto-reject the application
                $application->update(['status' => 'rejected']);
                
                // Send notification
                \App\Models\Notification::createNotification(
                    $user->id,
                    'Offer Expired',
                    'Your job offer has expired as you did not respond within 5 days. Your application has been rejected.',
                    'offer',
                    ['job_application_id' => $application->id]
                );
                
                return redirect()->route('employee.view-tracking')
                    ->with('error', 'Your offer has expired. You had 5 days to respond. Your application has been rejected.');
            }
        }

        return view('employee.offer-letter', compact('application', 'interview'));
    }

    /**
     * Download offer letter as PDF
     */
    public function downloadOfferLetter()
    {
        $user = Auth::user();

        // Check if user has an offer sent by HR
        $application = JobApplication::where('candidate_id', $user->id)
            ->whereIn('status', ['offer_sent', 'offer_accepted', 'hired'])
            ->with(['jobPosition', 'offer'])
            ->orderBy('applied_at', 'desc')
            ->first();

        if (!$application) {
            return response()->json(['error' => 'No offer letter available'], 404);
        }

        // Configure dompdf
        $options = new Options();
        $options->set('defaultFont', 'Helvetica');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);

        // Generate HTML content
        $html = view('employee.offer-letter-pdf', compact('application', 'user'))->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Get PDF content
        $pdfContent = $dompdf->output();

        // Generate filename
        $filename = 'Offer_Letter_' . str_replace(' ', '_', $user->name) . '_' . date('Y-m-d') . '.pdf';

        return response($pdfContent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Length', strlen($pdfContent));
    }
}
