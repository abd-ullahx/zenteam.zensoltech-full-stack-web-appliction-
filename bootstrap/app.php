<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Auth\AuthenticationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

use Illuminate\Console\Scheduling\Schedule;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withSchedule(function (Schedule $schedule) {
        $schedule->command('projects:check-overdue')->daily();
    })
    ->withBroadcasting(
        __DIR__.'/../routes/channels.php',
        ['middleware' => ['web', 'auth']]
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'admin.security' => \App\Http\Middleware\AdminSecurityMiddleware::class,
            'profile.complete' => \App\Http\Middleware\EnsureProfileIsComplete::class,
        ]);
        
        // Global middleware for all requests
        $middleware->prepend([
            \App\Http\Middleware\SecurityHeadersMiddleware::class,
            \App\Http\Middleware\InputSanitizationMiddleware::class,
        ]);
        
        $middleware->validateCsrfTokens(except: [
            '/register',
            '/login',
            '/otp/send',
            '/otp/verify',
            '/login/complete',
            'api/*', // Ensure all API routes are exempt
        ]);

        $middleware->statefulApi(); // Enable Sanctum for mobile
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Handle authentication exceptions - redirect to login
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated. Please log in to continue.'
                ], 401);
            }
            
            return redirect()->route('login');
        });
        
        // Handle 404 errors
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'The requested resource was not found.'
                ], 404);
            }
            
            return response()->view('errors.404', [], 404);
        });
        
        // Handle 403 errors
        $exceptions->render(function (AccessDeniedHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to access this resource.'
                ], 403);
            }
            
            return response()->view('errors.403', [], 403);
        });
        
        // Handle rate limit exceeded (429)
        $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
            $retryAfter = $e->getHeaders()['Retry-After'] ?? 60;
            
            // Custom message for login attempts
            if ($request->is('*/login') || $request->url() === route('login.submit')) {
                $message = 'Too many login attempts. Please try again in ' . $retryAfter . ' seconds.';
            } else {
                $message = 'Too many requests. Please try again in ' . $retryAfter . ' seconds.';
            }
            
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'retry_after' => $retryAfter
                ], 429);
            }
            
            return response()->view('errors.429', [
                'retryAfter' => $retryAfter,
                'message' => $message
            ], 429);
        });
        
         // Handle all other exceptions
         /*

        $exceptions->render(function (\Throwable $e, Request $request) {
            // Do not override Laravel's built-in Validation and HTTP exceptions
            if ($e instanceof \Illuminate\Validation\ValidationException ||
                $e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface ||
                $e instanceof \Illuminate\Http\Exceptions\HttpResponseException ||
                $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException ||
                $e instanceof \Illuminate\Session\TokenMismatchException) {
                return null; // Fall back to Laravel's default handler
            }

            Log::error('Unhandled exception', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'url' => $request->url(),
                'user_id' => auth()->id()
            ]);
            
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'An unexpected error occurred. Please try again later.'
                ], 500);
            }
            
            return response()->view('errors.500', [], 500);
        });*/
    })->create();
