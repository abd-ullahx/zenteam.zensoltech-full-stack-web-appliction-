<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureProfileIsComplete
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Skip for admins or if already on the profile page or logging out
            $allowedRoutes = [
                'logout',
                'hr.profile',
                'hr.profile.update',
                'hr.view-details',
                'manager.profile',
                'manager.profile.update',
                'employee.profile.show',
                'employee.profile.edit',
                'employee.profile.update',
                'employee.profile.upload-photo',
                'employee.profile.password.update',
                'employee.profile.change-password',
            ];

            $currentRouteName = $request->route()->getName();

            if ($user->role !== 'admin' && !$user->isProfileComplete()) {
                // If not on an allowed route and not explicitly visiting a profile-related URL
                if (!in_array($currentRouteName, $allowedRoutes) && !str_contains($currentRouteName, 'profile')) {
                    $targetRoute = match($user->role) {
                        'hr' => 'hr.profile',
                        'manager' => 'manager.profile',
                        'employee', 'candidate' => 'employee.profile.show',
                        default => 'login'
                    };
                    return redirect()->route($targetRoute)
                        ->with('warning', 'Please complete your mandatory profile information to access all system features.');
                }
            }
        }

        return $next($request);
    }
}
