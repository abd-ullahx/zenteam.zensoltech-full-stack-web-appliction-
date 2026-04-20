<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Check In Request Validator
 * Boundary testing for tester requirements
 */
class CheckInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',  // Boundary: Valid latitude range
            ],
            'longitude' => [
                'nullable',
                'numeric',
                'between:-180,180', // Boundary: Valid longitude range
            ],
            'attendance_type' => [
                'nullable',
                'in:on_site,remote', // Boundary: Only allowed values
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'latitude.numeric' => 'Latitude must be a valid number.',
            'latitude.between' => 'Latitude must be between -90 and 90 degrees.',
            'longitude.numeric' => 'Longitude must be a valid number.',
            'longitude.between' => 'Longitude must be between -180 and 180 degrees.',
            'attendance_type.in' => 'Attendance type must be either "on_site" or "remote".',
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
