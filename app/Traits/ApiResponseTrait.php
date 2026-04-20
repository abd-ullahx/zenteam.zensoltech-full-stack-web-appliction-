<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

/**
 * API Response Trait
 * Standardized response format for tester clarity
 */
trait ApiResponseTrait
{
    /**
     * Success Response
     */
    protected function successResponse(string $message, $data = null, int $code = 200): JsonResponse
    {
        $response = [
            'success' => true,
            'message' => $message,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, $code);
    }

    /**
     * Error Response
     */
    protected function errorResponse(string $message, $errors = null, int $code = 400): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        // Log error for debugging
        Log::error('API Error', [
            'message' => $message,
            'errors' => $errors,
            'code' => $code,
            'user_id' => auth()->id()
        ]);

        return response()->json($response, $code);
    }

    /**
     * Validation Error Response
     */
    protected function validationErrorResponse(array $errors): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed. Please check your input.',
            'errors' => $errors
        ], 422);
    }

    /**
     * Not Found Response
     */
    protected function notFoundResponse(string $resource = 'Resource'): JsonResponse
    {
        return $this->errorResponse(
            "$resource not found. Please verify the ID or try again.",
            null,
            404
        );
    }

    /**
     * Server Error Response
     */
    protected function serverErrorResponse(string $message = 'An unexpected error occurred'): JsonResponse
    {
        return $this->errorResponse(
            $message . '. Please try again later or contact support.',
            null,
            500
        );
    }

    /**
     * Unauthorized Response
     */
    protected function unauthorizedResponse(string $message = 'Unauthorized access'): JsonResponse
    {
        return $this->errorResponse($message, null, 401);
    }

    /**
     * Forbidden Response
     */
    protected function forbiddenResponse(string $message = 'Access denied'): JsonResponse
    {
        return $this->errorResponse($message, null, 403);
    }
}
