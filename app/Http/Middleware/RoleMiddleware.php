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

        // If user's role is not in the allowed roles for this route group
        if (!in_array($user->role, $roles)) {
            // Force redirect to their own dashboard
            return match($user->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'hr' => redirect()->route('hr.dashboard'),
                'manager' => redirect()->route('manager.dashboard'),
                'employee', 'candidate' => redirect()->route('employee.dashboard'),
                default => redirect()->route('login')
            };
        }

        return $next($request);
    }
}
