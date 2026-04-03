<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'employee' => \App\Http\Middleware\CheckRole::class.':employee',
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
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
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
        
        // Handle all other exceptions
        $exceptions->render(function (Exception $e, Request $request) {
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
        });
    })->create();
