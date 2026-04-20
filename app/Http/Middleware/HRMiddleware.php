<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HRMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Only allow HR and admin roles
        $role = Auth::user()->role;
        if (!in_array($role, ['admin', 'hr'])) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}
