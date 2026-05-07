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
use Laravel\Sanctum\PersonalAccessToken;

class PublicJobController extends Controller
{
    /**
     * Get all open jobs with apply information.
     * Supports filtering via '?filter=' query parameter.
     * Valid filters: 'All Roles', 'Software Dev', 'AI / ML', 'Marketing', 'HR'.
     */
    public function index(Request $request)
    {
        $query = JobPosition::where('status', 'open')
            ->orderBy('created_at', 'desc');

        // Optional server-side filtering based on Zensol frontend tabs
        if ($request->has('filter') && $request->filter !== 'All Roles') {
            $filterMapping = [
                'Software Dev' => 'Software Development',
                'AI / ML' => 'Artificial Intelligence',
                'Marketing' => 'Marketing',
                'HR' => 'HR'
            ];
            
            if (isset($filterMapping[$request->filter])) {
                $query->where('department', $filterMapping[$request->filter]);
            }
        }

        $jobs = $query->get();
        
        // Check user authentication status (supports both web session and API token)
        $user = Auth::user();
        
        // If no web session, try to manually validate API token
        if (!$user) {
            $token = request()->bearerToken();
            if ($token) {
                $accessToken = PersonalAccessToken::findToken($token);
                if ($accessToken) {
                    $user = $accessToken->tokenable;
                }
            }
        }
        
        $isAuthenticated = $user !== null;
        $isProfileComplete = $isAuthenticated ? $this->isProfileComplete($user) : false;
        
        $formattedJobs = $jobs->map(function ($job) {
            // Map backend department names to Zensol frontend tab names
            $departmentMapping = [
                'Software Development' => 'Software Dev',
                'Artificial Intelligence' => 'AI / ML',
                'Marketing' => 'Marketing',
                'HR' => 'HR'
            ];

            return [
                'id' => $job->id, // Job ID for apply tracking
                'job_type' => $departmentMapping[$job->department] ?? $job->department, // Software Dev, AI / ML, etc.
                'title' => $job->title, // Senior Full Stack Developer, etc.
                'employment_type' => $job->employment_type, // full_time, part_time, internship
                'posted_date' => $job->created_at->format('M j, Y'),
                'apply_action' => [
                    'endpoint' => "/api/public/jobs/{$job->id}/apply-click",
                    'button_text' => 'Apply Now'
                ]
            ];
        });
        
        return response()->json([
            'success' => true,
            'data' => $formattedJobs
        ]);
    }
    
        
    /**
     * Track apply click and return appropriate redirect
     */
    public function trackApplyClick($id)
    {
        $job = JobPosition::findOrFail($id);
        
        // Check user authentication status (supports both web session and API token)
        $user = Auth::user();
        
        // If no web session, try to manually validate API token
        if (!$user) {
            $token = request()->bearerToken();
            if ($token) {
                $accessToken = PersonalAccessToken::findToken($token);
                if ($accessToken) {
                    $user = $accessToken->tokenable;
                }
            }
        }
        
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
        
        // Debug: Log session storage
        \Log::info('Apply Click Session Stored:', [
            'tracking_id' => $trackingId,
            'session_key' => 'apply_click_' . $trackingId,
            'stored_data' => Session::get('apply_click_' . $trackingId),
            'all_session_keys_after' => array_keys(Session::all())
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
        // Verify tracking ID from database instead of session
        $clickData = ApplyClick::where('tracking_id', $trackingId)
            ->where('job_id', $id)
            ->first();
        
        if (!$clickData) {
            \Log::warning('Tracking ID validation failed:', [
                'tracking_id' => $trackingId,
                'job_id' => $id,
                'click_data' => $clickData
            ]);
            return redirect()->route('login')->with('error', 'Invalid application link');
        }
        
        // Clean session
        Session::forget('apply_click_' . $trackingId);
        
        // Store job ID for authentication flow
        Session::put('zensol_redirect_job', $id);
        
        // Check current user status (supports both web session and API token auth)
        // Try web session auth first, then API token auth
        $user = Auth::user();
        $tokenDebug = ['has_web_auth' => !empty($user)];
        
        // If no web session, try to manually validate API token
        if (!$user) {
            $token = request()->bearerToken();
            $tokenDebug['has_bearer_token'] = !empty($token);
            $tokenDebug['token_preview'] = $token ? substr($token, 0, 20) . '...' : null;
            
            if ($token) {
                try {
                    $accessToken = PersonalAccessToken::findToken($token);
                    $tokenDebug['token_found'] = !empty($accessToken);
                    
                    if ($accessToken) {
                        $tokenDebug['token_id'] = $accessToken->id ?? null;
                        $tokenDebug['tokenable_type'] = $accessToken->tokenable_type ?? null;
                        $tokenDebug['tokenable_id'] = $accessToken->tokenable_id ?? null;
                        
                        // Load tokenable with explicit relation
                        $tokenable = $accessToken->tokenable;
                        $tokenDebug['tokenable_loaded'] = !empty($tokenable);
                        
                        if ($tokenable instanceof \App\Models\User) {
                            $user = $tokenable;
                            $tokenDebug['user_found'] = true;
                        } else {
                            $tokenDebug['user_found'] = false;
                            $tokenDebug['tokenable_class'] = get_class($tokenable) ?? 'null';
                        }
                    }
                } catch (\Exception $e) {
                    $tokenDebug['token_error'] = $e->getMessage();
                    $tokenDebug['token_trace'] = $e->getTraceAsString();
                }
            }
        }
        
        $isAuthenticated = $user !== null;
        $isProfileComplete = $isAuthenticated ? $this->isProfileComplete($user) : false;
        
        \Log::info('Apply Redirect Auth Check:', [
            'tracking_id' => $trackingId,
            'is_authenticated' => $isAuthenticated,
            'user_id' => $user?->id,
            'debug' => $tokenDebug
        ]);
        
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
    
    /**
     * Format employment type for display
     */
    private function formatEmploymentType($type)
    {
        $types = [
            'full_time' => 'Full Time',
            'part_time' => 'Part Time',
            'contract' => 'Contract',
            'internship' => 'Internship'
        ];
        
        return $types[$type] ?? ucfirst($type);
    }
    
    /**
     * Format salary for display
     */
    private function formatSalary($salary)
    {
        if (empty($salary)) {
            return null;
        }
        
        return 'PKR ' . number_format($salary, 0);
    }
}
