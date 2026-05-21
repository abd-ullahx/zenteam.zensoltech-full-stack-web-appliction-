<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Mail\OfferLetterMail;
use App\Models\JobApplication;
use App\Models\Offer;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class OfferController extends Controller
{
    /**
     * Display offers page with all offers
     */
    public function index(Request $request)
    {
        // Update expired offers globally before querying
        Offer::where('status', 'sent')
             ->whereDate('valid_until', '<', now()->startOfDay())
             ->update(['status' => 'expired']);

        $query = Offer::with(['candidate', 'jobApplication.jobPosition']);

        // Search by candidate name, email, or position
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('candidate', function($sq) use ($search) {
                    $sq->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('jobApplication.jobPosition', function($sq) use ($search) {
                    $sq->where('title', 'like', "%{$search}%");
                });
            });
        }

        // Filter by status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Paginate
        $offers = $query->orderBy('created_at', 'desc')->paginate(5)->withQueryString();

        // Get stats
        $stats = [
            'total' => Offer::count(),
            'sent' => Offer::where('status', 'sent')->count(),
            'accepted' => Offer::where('status', 'accepted')->count(),
            'drafts' => Offer::where('status', 'draft')->count(),
        ];

        // Get selected candidates for dropdown (only after Mark as Selected)
        $candidates = JobApplication::where('status', 'selected')
            ->with(['candidate', 'jobPosition'])
            ->get()
            ->map(function($app) {
                return [
                    'id' => $app->id,
                    'candidate_id' => $app->candidate_id,
                    'name' => $app->candidate->name,
                    'email' => $app->candidate->email,
                    'position' => $app->jobPosition->title,
                    'department' => $app->jobPosition->department ?? 'General',
                ];
            });

        return view('hr.offers', compact('offers', 'stats', 'candidates'));
    }

    /**
     * Store a new offer
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'job_application_id' => 'required|exists:job_applications,id',
                'position' => 'required|string|max:255',
                'department' => 'required|string|max:255',
                'salary' => 'required|numeric|min:0',
                'join_date' => 'required|date|after:today',
                'valid_until' => 'required|date|after:today|before_or_equal:join_date',
                'offer_letter' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                'additional_notes' => 'nullable|string',
            ]);

            $application = JobApplication::with(['candidate', 'jobPosition'])->findOrFail($request->job_application_id);

            // Handle file upload
            $offerLetterPath = null;
            if ($request->hasFile('offer_letter')) {
                // Ensure directory exists
                if (!Storage::disk('public')->exists('offer_letters')) {
                    Storage::disk('public')->makeDirectory('offer_letters');
                }

                $file = $request->file('offer_letter');
                $filename = 'offer_letter_' . time() . '_' . $application->candidate_id . '.' . $file->getClientOriginalExtension();
                $offerLetterPath = $file->storeAs('offer_letters', $filename, 'public');
            }

            // Create offer
            $offer = Offer::create([
                'job_application_id' => $request->job_application_id,
                'candidate_id' => $application->candidate_id,
                'created_by' => Auth::id(),
                'position' => $request->position,
                'department' => $request->department,
                'salary' => $request->salary,
                'join_date' => $request->join_date,
                'valid_until' => $request->valid_until,
                'status' => 'draft',
                'offer_letter_path' => $offerLetterPath,
                'additional_notes' => $request->additional_notes,
            ]);

            return redirect()->route('hr.offers')->with('success', 'Offer letter created successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Offer creation failed: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'CRITICAL ERROR: ' . $e->getMessage());
        }
    }

    /**
     * Send offer to candidate
     */
    public function send($id)
    {
        try {
            $offer = Offer::with(['candidate', 'jobApplication.jobPosition'])->findOrFail($id);

            if ($offer->status !== 'draft') {
                return redirect()->back()->with('error', 'Offer can only be sent from draft status.');
            }

            // Update status
            $offer->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);

            // Update job application with offer sent timestamp
            $application = $offer->jobApplication;
            if ($application) {
                $application->update([
                    'status' => 'offer_sent',
                    'offer_sent_at' => now(),
                ]);
            }

            // Send email notification
            try {
                Mail::to($offer->candidate->email)
                    ->send(new OfferLetterMail($offer));
            } catch (\Exception $e) {
                \Log::warning('Offer letter email failed: ' . $e->getMessage());
                // We continue because the status is already updated, but we notify the user
                session()->flash('warning', 'Offer status updated, but email failed to send: ' . $e->getMessage());
            }

            // Create notification for candidate
            Notification::createNotification(
                $offer->candidate_id,
                'Offer Letter Received',
                "You have received an offer letter for the position of {$offer->position}. Salary: {$offer->formatted_salary}. Valid until: " . ($offer->valid_until ? $offer->valid_until->format('M j, Y') : 'N/A') . ". Please review and respond.",
                'offer',
                ['offer_id' => $offer->id, 'job_application_id' => $offer->job_application_id]
            );

            return redirect()->back()->with('success', 'Offer letter sent successfully!');
        } catch (\Exception $e) {
            \Log::error('Offer sending failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to send offer letter: ' . $e->getMessage());
        }
    }

    /**
     * View offer details
     */
    public function show($id)
    {
        $offer = Offer::with(['candidate', 'jobApplication.jobPosition', 'creator'])->findOrFail($id);
        return response()->json($offer);
    }

    /**
     * Download offer letter
     */
    public function download($id)
    {
        $offer = Offer::findOrFail($id);

        if (!$offer->offer_letter_path || !Storage::disk('public')->exists($offer->offer_letter_path)) {
            return redirect()->back()->with('error', 'Offer letter file not found.');
        }

        return Storage::disk('public')->download($offer->offer_letter_path, 'Offer_Letter_' . $offer->candidate->name . '.pdf');
    }

    /**
     * Delete offer
     */
    public function destroy($id)
    {
        $offer = Offer::findOrFail($id);

        // Delete file if exists
        if ($offer->offer_letter_path && Storage::disk('public')->exists($offer->offer_letter_path)) {
            Storage::disk('public')->delete($offer->offer_letter_path);
        }

        $offer->delete();

        return redirect()->back()->with('success', 'Offer deleted successfully!');
    }

    /**
     * Get filtered offers (for AJAX)
     */
    public function filter($status)
    {
        $query = Offer::with(['candidate', 'jobApplication.jobPosition']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $offers = $query->orderBy('created_at', 'desc')->get();

        return response()->json($offers);
    }
}
