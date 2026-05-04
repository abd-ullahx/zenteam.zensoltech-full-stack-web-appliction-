<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApplyClick;
use App\Models\JobPosition;
use App\Models\User;
use App\Models\CandidateProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class PublicJobController extends Controller
{
    /**
     * Get all open jobs with apply information
     */
    public function index()
    {
        $jobs = JobPosition::where('status', 'open')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Check user authentication status
        $user = Auth::user();
        $isAuthenticated = $user !== null;
        $isProfileComplete = $isAuthenticated ? $this->isProfileComplete($user) : false;
        
        $formattedJobs = $jobs->map(function ($job) {
            return [
                'id' => $job->id,
                'title' => $job->title,
                'department' => $job->department,
                'location' => $job->location,
                'employment_type' => $job->employment_type,
                'salary' => $job->salary,
                'description' => $job->description,
                'requirements' => $job->requirements,
                'posted_date' => $job->created_at->format('Y-m-d'),
                'status' => $job->status,
                'apply_action' => [
                    'type' => 'conditional_redirect',
                    'method' => 'POST',
                    'endpoint' => "/api/public/jobs/{$job->id}/apply-click",
                    'button_text' => 'Apply Now'
                ],
                'company_info' => [
                    'name' => 'ZenTeams',
                    'logo' => asset('images/zenteams.png'),
                    'website' => config('app.url')
                ]
            ];
        });
        
        return response()->json([
            'success' => true,
            'user_status' => [
                'authenticated' => $isAuthenticated,
                'profile_complete' => $isProfileComplete,
                'user_id' => $user?->id
            ],
            'data' => $formattedJobs
        ]);
    }
    
    /**
     * Get single job details
     */
    public function show($id)
    {
        $job = JobPosition::findOrFail($id);
        
        // Check user authentication status
        $user = Auth::user();
        $isAuthenticated = $user !== null;
        $isProfileComplete = $isAuthenticated ? $this->isProfileComplete($user) : false;
        
        return response()->json([
            'success' => true,
            'user_status' => [
                'authenticated' => $isAuthenticated,
                'profile_complete' => $isProfileComplete,
                'user_id' => $user?->id
            ],
            'data' => [
                'id' => $job->id,
                'title' => $job->title,
                'department' => $job->department,
                'location' => $job->location,
                'employment_type' => $job->employment_type,
                'salary' => $job->salary,
                'description' => $job->description,
                'requirements' => $job->requirements,
                'posted_date' => $job->created_at->format('Y-m-d'),
                'status' => $job->status,
                'apply_action' => [
                    'type' => 'conditional_redirect',
                    'method' => 'POST',
                    'endpoint' => "/api/public/jobs/{$job->id}/apply-click",
                    'button_text' => 'Apply Now'
                ],
                'company_info' => [
                    'name' => 'ZenTeams',
                    'logo' => asset('images/zenteams.png'),
                    'website' => config('app.url')
                ]
            ]
        ]);
    }
    
    /**
     * Track apply click and return appropriate redirect
     */
    public function trackApplyClick($id)
    {
        $job = JobPosition::findOrFail($id);
        
        // Check user authentication status
        $user = Auth::user();
        $isAuthenticated = $user !== null;
        $isProfileComplete = $isAuthenticated ? $this->isProfileComplete($user) : false;
        
        // Determine redirect type
        $redirectType = 'login';
        if ($isAuthenticated) {
            $redirectType = $isProfileComplete ? 'apply' : 'profile';
        }
        
        // Generate tracking ID
        $trackingId = 'zensol_' . $id . '_' . time();
        
        // Log the click
        ApplyClick::create([
            'job_id' => $id,
            'user_id' => $user?->id,
            'source' => 'zensol',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'is_authenticated' => $isAuthenticated,
            'is_profile_complete' => $isProfileComplete,
            'tracking_id' => $trackingId,
            'redirect_type' => $redirectType,
            'clicked_at' => now()
        ]);
        
        
        // Store click data in session for redirect validation
        Session::put('apply_click_' . $trackingId, [
            'job_id' => $id,
            'source' => 'zensol',
            'user_id' => $user?->id,
            'is_authenticated' => $isAuthenticated,
            'is_profile_complete' => $isProfileComplete,
            'timestamp' => now()
        ]);
        
        // Store job ID for authentication flow
        Session::put('zensol_redirect_job', $id);
        
        // Get redirect URL
        $redirectUrl = $this->getRedirectUrl($id, $isAuthenticated, $isProfileComplete);
        
        return response()->json([
            'success' => true,
            'user_status' => [
                'authenticated' => $isAuthenticated,
                'profile_complete' => $isProfileComplete,
                'user_id' => $user?->id
            ],
            'redirect_url' => $redirectUrl,
            'message' => $this->getRedirectMessage($isAuthenticated, $isProfileComplete),
            'tracking_id' => $trackingId,
            'redirect_type' => $redirectType
        ]);
    }
    
    /**
     * Handle apply redirect with tracking validation
     */
    public function handleApplyRedirect($id, $trackingId)
    {
        // Verify tracking ID from session
        $clickData = Session::get('apply_click_' . $trackingId);
        
        if (!$clickData || $clickData['job_id'] != $id) {
            return redirect()->route('login')->with('error', 'Invalid application link');
        }
        
        // Clean session
        Session::forget('apply_click_' . $trackingId);
        
        // Store job ID for authentication flow
        Session::put('zensol_redirect_job', $id);
        
        // Check current user status (might have changed since click)
        $user = Auth::user();
        $isAuthenticated = $user !== null;
        $isProfileComplete = $isAuthenticated ? $this->isProfileComplete($user) : false;
        
        // Determine final redirect
        if (!$isAuthenticated) {
            return redirect()->route('login')
                ->with('info', 'Please login or register to apply for this job');
        }
        
        if (!$isProfileComplete) {
            return redirect()->route('employee.view-details')
                ->with('info', 'Please complete your profile before applying for this job');
        }
        
        // User is authenticated and profile is complete
        return redirect()->route('jobs.apply', $id);
    }
    
    /**
     * Check if user profile is complete
     */
    private function isProfileComplete($user)
    {
        $profile = CandidateProfile::where('user_id', $user->id)->first();
        
        if (!$profile) {
            return false;
        }
        
        $requiredFields = ['cnic', 'date_of_birth', 'gender', 'nationality', 'permanent_address'];
        
        foreach ($requiredFields as $field) {
            if (empty($profile->$field)) {
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Get redirect URL based on user status
     */
    private function getRedirectUrl($jobId, $isAuthenticated, $isProfileComplete)
    {
        if (!$isAuthenticated) {
            return route('login') . '?redirect=' . urlencode(route('jobs.apply', $jobId));
        }
        
        if (!$isProfileComplete) {
            return route('employee.view-details') . '?zensol_job=' . $jobId;
        }
        
        return route('jobs.apply', $jobId);
    }
    
    /**
     * Get redirect message based on user status
     */
    private function getRedirectMessage($isAuthenticated, $isProfileComplete)
    {
        if (!$isAuthenticated) {
            return 'Please login or register to continue with your application';
        }
        
        if (!$isProfileComplete) {
            return 'Please complete your profile before applying for this job';
        }
        
        return 'Redirecting to application form...';
    }
}
