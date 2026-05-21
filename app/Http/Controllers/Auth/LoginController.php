<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    protected $auditService;
    
    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
    }
    
    public function showLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'hr':
                    return redirect()->route('hr.dashboard');
                case 'manager':
                    return redirect()->route('manager.dashboard');
                case 'employee':
                case 'candidate':
                default:
                    return redirect()->route('employee.dashboard');
            }
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();
                
                $user = Auth::user();
                
                // Check if user account is active
                if ($user->status === 'inactive') {
                    Auth::logout();
                    return back()->withErrors([
                        'email' => 'Your account is inactive. Please contact administration.',
                    ])->withInput();
                }
                
                // Check if user has a valid role assigned
                if (empty($user->role)) {
                    Auth::logout();
                    return back()->withErrors([
                        'email' => 'Account not configured. Please contact administrator to assign a role.',
                    ])->withInput();
                }
                
                // Log user login (wrapped in try-catch to prevent failures)
                try {
                    $this->auditService->logUserLogin($user);
                } catch (\Exception $e) {
                    \Log::warning('Audit log failed: ' . $e->getMessage());
                }
                
                // Check if candidate has completed profile
                if ($user->role === 'candidate') {
                    $profile = CandidateProfile::where('user_id', $user->id)->first();
                    
                    // If no profile or profile incomplete, redirect to view-details
                    if (!$profile || !$this->isProfileComplete($profile)) {
                        return redirect()->route('employee.view-details')
                            ->with('info', 'Please complete your profile to continue.');
                    }
                }
                
                // Check if user came from ZENSOL apply flow
                $redirectJob = session()->get('zensol_redirect_job');
                
                if ($redirectJob) {
                    // User came from job application, redirect to job apply page
                    return redirect()->route('jobs.apply', $redirectJob)
                        ->with('success', 'Welcome back! Please complete your job application.');
                }
                
                switch ($user->role) {
                    case 'admin':
                        return redirect()->route('admin.dashboard');
                    case 'hr':
                        return redirect()->route('hr.dashboard');
                    case 'manager':
                        return redirect()->route('manager.dashboard');
                    case 'employee':
                    case 'candidate':
                    default:
                        return redirect()->route('employee.dashboard');
                }
            }

            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->withInput();
        } catch (\Exception $e) {
            \Log::error('Login error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withErrors([
                'email' => 'System error occurred. Please try again.',
            ])->withInput();
        }
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        
        // Log user logout before actually logging out
        if ($user) {
            try {
                $this->auditService->logUserLogout($user);
            } catch (\Exception $e) {
                \Log::warning('Audit log failed: ' . $e->getMessage());
            }
        }
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Redirect with cache-control headers to prevent back button access
        return redirect()->route('login')
            ->withHeaders([
                'Cache-Control' => 'no-cache, no-store, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
                'Expires' => 'Sat, 01 Jan 2000 00:00:00 GMT',
            ]);
    }

    /**
     * Check if candidate profile is complete
     */
    private function isProfileComplete($profile): bool
    {
        $requiredFields = ['cnic', 'date_of_birth', 'gender', 'nationality', 'permanent_address'];
        
        foreach ($requiredFields as $field) {
            if (empty($profile->$field)) {
                return false;
            }
        }
        
        return true;
    }
}
