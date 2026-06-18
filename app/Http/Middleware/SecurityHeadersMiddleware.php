<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Security Headers Middleware
 * Adds security headers to all responses for tester security requirements
 */
class SecurityHeadersMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Prevent clickjacking
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        
        // Prevent MIME type sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        
        // XSS Protection
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        
        // Referrer Policy
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        
        // Content Security Policy - added cdn.tailwindcss.com, js.pusher.com, unpkg.com for Laravel Reverb/WebSockets
        $host = $request->getHost();
        $dynamicConnectSrc = "ws://{$host} wss://{$host} ws://{$host}:* wss://{$host}:* http://{$host}:* https://{$host}:*";
        
        $csp = "default-src 'self'; " .
               "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://js.pusher.com https://unpkg.com https://cdn.tailwindcss.com; " .
               "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com; " .
               "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; " .
               "img-src 'self' data: https:; " .
               "connect-src 'self' https://cdn.jsdelivr.net https://js.pusher.com https://cdn.tailwindcss.com {$dynamicConnectSrc} ws://127.0.0.1:8000 wss://127.0.0.1:8000 http://127.0.0.1:8000 ws://192.168.1.6:8000 wss://192.168.1.6:8000 http://192.168.1.6:8000 ws://192.168.1.8:8000 wss://192.168.1.8:8000 http://192.168.1.8:8000 ws://192.168.1.11:8000 wss://192.168.1.11:8000 http://192.168.1.11:8000 ws://192.168.18.57:8000 wss://192.168.18.57:8000 http://192.168.18.57:8000;";

        $response->headers->set('Content-Security-Policy', $csp);
        
        // HSTS (HTTPS Strict Transport Security)
        if (config('app.env') === 'production') {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // Prevent browser caching for authenticated pages
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        return $response;
    }
}
