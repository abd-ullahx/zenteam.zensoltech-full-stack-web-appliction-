<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (!in_array($user->role, $roles)) {
            // Redirect to appropriate dashboard based on user role
            return match($user->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'hr' => redirect()->route('hr.dashboard'),
                'manager' => redirect()->route('manager.dashboard'),
                'employee' => redirect()->route('employee.dashboard'),
                'candidate' => redirect()->route('candidate.dashboard'),
                default => redirect()->route('login')
            };
        }

        return $next($request);
    }
}
