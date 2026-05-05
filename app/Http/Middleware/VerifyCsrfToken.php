<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        '/register',
        '/login',
        '/otp/send',
        '/otp/verify',
        '/login/complete',
        '/employee/notifications/mark-all-as-read',
        '/hr/notifications/mark-all-as-read',
        '/api/public/*',
    ];
}
