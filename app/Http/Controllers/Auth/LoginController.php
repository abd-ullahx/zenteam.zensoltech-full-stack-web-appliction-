<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Check if candidate has completed profile
            if ($user->role === 'candidate') {
                $profile = CandidateProfile::where('user_id', $user->id)->first();
                
                // If no profile or profile incomplete, redirect to view-details
                if (!$profile || !$this->isProfileComplete($profile)) {
                    return redirect()->route('employee.view-details')
                        ->with('info', 'Please complete your profile to continue.');
                }
            }
            
            return match($user->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'hr' => redirect()->route('hr.dashboard'),
                'manager' => redirect()->route('manager.dashboard'),
                'employee', 'candidate' => redirect()->route('employee.dashboard'),
                default => redirect()->route('employee.dashboard'),
            };
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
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
