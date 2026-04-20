<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Apply Leave Request Validator
 * Comprehensive validation for tester requirements
 */
class ApplyLeaveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'leave_type_id' => [
                'required',
                'integer',
                'exists:leave_types,id',  // Database integrity check
            ],
            'start_date' => [
                'required',
                'date',
                'after_or_equal:today',  // Boundary: Cannot apply for past dates
                'before_or_equal:+1 year', // Boundary: Max 1 year in advance
            ],
            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',  // Logic: End must be after start
                'before_or_equal:+1 year',
            ],
            'reason' => [
                'required',
                'string',
                'min:10',  // Boundary: Minimum meaningful reason
                'max:500', // Boundary: Max character limit
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'leave_type_id.required' => 'Leave type is required.',
            'leave_type_id.exists' => 'Selected leave type is invalid.',
            'start_date.required' => 'Start date is required.',
            'start_date.after_or_equal' => 'Start date cannot be in the past.',
            'start_date.before_or_equal' => 'Leave can only be applied up to 1 year in advance.',
            'end_date.required' => 'End date is required.',
            'end_date.after_or_equal' => 'End date must be on or after start date.',
            'reason.required' => 'Reason for leave is required.',
            'reason.min' => 'Reason must be at least 10 characters long.',
            'reason.max' => 'Reason cannot exceed 500 characters.',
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
