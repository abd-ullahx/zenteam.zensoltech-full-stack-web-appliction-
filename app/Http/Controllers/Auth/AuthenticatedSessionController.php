<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // ✅ Get logged-in user role
        $user = Auth::user();
        $role = $user->role;
        
        // ✅ Check if user has a valid role assigned
        if (empty($role)) {
            Auth::logout();
            $request->session()->invalidate();
            return back()->withErrors([
                'email' => 'Account not configured. Please contact administrator to assign a role.',
            ])->withInput();
        }

        // ✅ Redirect based on role
        return match($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'hr' => redirect()->route('hr.dashboard'),
            'manager' => redirect()->route('manager.dashboard'),
            'employee', 'candidate' => redirect()->route('employee.dashboard'),
            default => redirect()->route('employee.dashboard'),
        };
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}