<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\DocumentVerification;
use App\Models\JobApplication;
use App\Models\Notification;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    /**
     * Display document verification page
     */
    public function index()
    {
        // Get all applications that need document verification
        $applications = JobApplication::with(['candidate', 'jobPosition', 'documentVerifications'])
            ->whereHas('candidate', function($q) {
                $q->where('role', 'candidate');
            })
            ->whereNotIn('status', ['rejected', 'withdrawn'])
            ->orderBy('applied_at', 'desc')
            ->get();

        // Get stats
        $stats = [
            'total' => $applications->count(),
            'in_progress' => $applications->where('documentVerifications.status', 'pending')->count(),
            'completed' => DocumentVerification::where('status', 'verified')->count(),
        ];

        // Group verifications by candidate
        $verifications = [];
        foreach ($applications as $application) {
            $candidateId = $application->candidate_id;
            
            if (!isset($verifications[$candidateId])) {
                $verifications[$candidateId] = [
                    'candidate' => $application->candidate,
                    'application' => $application,
                    'documents' => $application->documentVerifications,
                    'overall_status' => $this->getOverallStatus($application->documentVerifications),
                ];
            }
        }

        return view('hr.verification', compact('verifications', 'stats'));
    }

    /**
     * Verify a document
     */
    public function verify(Request $request, $id)
    {
        $verification = DocumentVerification::findOrFail($id);
        
        $verification->update([
            'status' => 'verified',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'remarks' => $request->remarks,
        ]);

        return redirect()->back()->with('success', 'Document verified successfully!');
    }

    /**
     * Reject a document
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'remarks' => 'required|string|max:500',
        ]);

        $verification = DocumentVerification::findOrFail($id);
        
        $verification->update([
            'status' => 'rejected',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'remarks' => $request->remarks,
        ]);

        return redirect()->back()->with('error', 'Document has been rejected.');
    }

    /**
     * Request document re-upload
     */
    public function requestReupload(Request $request, $id)
    {
        $request->validate([
            'remarks' => 'required|string|max:500',
        ]);

        $verification = DocumentVerification::findOrFail($id);

        $verification->update([
            'status' => 'pending',
            'remarks' => $request->remarks,
        ]);

        // Notify candidate about document re-upload request
        try {
            $application = JobApplication::find($verification->job_application_id);
            if ($application && $application->candidate) {
                Notification::createNotification(
                    $application->candidate->id,
                    'Document Re-upload Required',
                    "HR has requested a re-upload for your {$this->getDocumentName($verification->document_type)}. Reason: {$request->remarks}. Please submit the corrected document.",
                    'application',
                    [
                        'job_application_id' => $application->id,
                        'document_verification_id' => $verification->id,
                        'document_type' => $verification->document_type,
                        'remarks' => $request->remarks,
                    ]
                );
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send document re-upload notification: ' . $e->getMessage());
        }

        return redirect()->back()->with('info', 'Re-upload requested from candidate.');
    }

    /**
     * Download document
     */
    public function download($id)
    {
        $verification = DocumentVerification::findOrFail($id);
        
        if (!$verification->document_path) {
            return redirect()->back()->with('error', 'Document not found.');
        }

        $path = storage_path('app/public/' . $verification->document_path);
        
        if (!file_exists($path)) {
            return redirect()->back()->with('error', 'Document file not found.');
        }

        return response()->download($path, $verification->document_name);
    }

    /**
     * Get overall verification status for a candidate
     */
    private function getOverallStatus($documents)
    {
        if ($documents->isEmpty()) {
            return 'pending';
        }

        $total = $documents->count();
        $verified = $documents->where('status', 'verified')->count();
        $rejected = $documents->where('status', 'rejected')->count();

        if ($rejected > 0) {
            return 'in-progress';
        }

        if ($verified === $total) {
            return 'completed';
        }

        return 'in-progress';
    }

    /**
     * Get document icon based on type
     */
    public function getDocumentIcon($type)
    {
        return match($type) {
            'degree_certificate' => 'fa-file-alt',
            'id_proof' => 'fa-id-card',
            'previous_employment' => 'fa-briefcase',
            'background_check' => 'fa-shield-alt',
            default => 'fa-file',
        };
    }

    /**
     * Get document display name
     */
    public function getDocumentName($type)
    {
        return match($type) {
            'degree_certificate' => 'Degree Certificate',
            'id_proof' => 'ID Proof',
            'previous_employment' => 'Previous Employment',
            'background_check' => 'Background Check',
            default => 'Document',
        };
    }
}
