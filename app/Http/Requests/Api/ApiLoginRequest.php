<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * API Login Request
 * Validates with boundary testing for tester requirements
 */
class ApiLoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'email',
                'max:255',  // Boundary: Max email length
            ],
            'password' => [
                'required',
                'string',
                'min:6',    // Boundary: Minimum password length
                'max:128',  // Boundary: Maximum password length
            ],
            'device_name' => [
                'nullable',
                'string',
                'max:100',  // Boundary: Prevent device name overflow
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email field is required. Please provide your email address.',
            'email.email' => 'Please enter a valid email address (e.g., user@example.com).',
            'email.max' => 'Email address is too long. Maximum 255 characters allowed.',
            'password.required' => 'Password is required. Please enter your password.',
            'password.min' => 'Password must be at least 6 characters.',
            'password.max' => 'Password is too long. Maximum 128 characters allowed.',
            'device_name.max' => 'Device name is too long. Maximum 100 characters allowed.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422)
        );
    }
}
