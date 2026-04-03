<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Quick role check - allow all valid roles
        $role = Auth::user()->role;
        if (!in_array($role, ['admin', 'hr', 'manager', 'employee', 'candidate'])) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}
