<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Manual Attendance Request Validator
 * For requesting attendance corrections
 */
class ManualAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'request_date' => [
                'required',
                'date',
                'before_or_equal:today',  // Cannot request for future
                'after_or_equal:-30 days', // Max 30 days back
            ],
            'requested_check_in' => [
                'required',
                'date_format:H:i',  // 24-hour format HH:MM
            ],
            'requested_check_out' => [
                'required',
                'date_format:H:i',
                'after:requested_check_in', // Must be after check-in
            ],
            'reason' => [
                'required',
                'string',
                'min:20',  // Boundary: Detailed reason required
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'request_date.required' => 'Request date is required.',
            'request_date.before_or_equal' => 'Cannot request manual attendance for future dates.',
            'request_date.after_or_equal' => 'Manual attendance requests are only allowed for the last 30 days.',
            'requested_check_in.required' => 'Check-in time is required.',
            'requested_check_in.date_format' => 'Check-in time must be in HH:MM format (e.g., 09:00).',
            'requested_check_out.required' => 'Check-out time is required.',
            'requested_check_out.date_format' => 'Check-out time must be in HH:MM format (e.g., 17:00).',
            'requested_check_out.after' => 'Check-out time must be after check-in time.',
            'reason.required' => 'Reason for manual attendance is required.',
            'reason.min' => 'Please provide a detailed reason (minimum 20 characters).',
            'reason.max' => 'Reason cannot exceed 1000 characters.',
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
