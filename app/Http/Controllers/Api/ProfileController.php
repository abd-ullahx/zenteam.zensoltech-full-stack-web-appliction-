<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Get the authenticated user's profile details.
     */
    public function show(Request $request)
    {
        $user = $request->user();

        // Safety check to ensure candidates don't access the profile endpoint either
        if ($user->role === 'candidate') {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Candidates cannot access mobile profile endpoints.'
            ], 403);
        }

        // Fetch Employee Profile
        $profile = $user->employeeProfile;

        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'Employee profile not found. Please contact HR to create your profile.'
            ], 404);
        }

        // Return user & profile details
        return response()->json([
            'success' => true,
            'message' => 'Profile retrieved successfully',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'status' => $user->status,
                'profile_photo_url' => $user->profile_photo_url,
            ],
            'profile' => [
                'employee_id' => $profile->employee_id,
                'department' => $profile->department ?? 'Unassigned',
                'position' => $profile->position ?? 'New Hire',
                'hire_date' => $profile->hire_date ? $profile->hire_date->format('Y-m-d') : null,
                'address' => $profile->address ?? $profile->current_address,
                'permanent_address' => $profile->permanent_address,
                'gender' => $profile->gender,
                'date_of_birth' => $profile->date_of_birth ? $profile->date_of_birth->format('Y-m-d') : null,
                'cnic' => $profile->cnic,
                'nationality' => $profile->nationality,
                'emergency_contact_name' => $profile->emergency_contact_name,
                'emergency_contact_phone' => $profile->emergency_contact_phone,
            ]
        ], 200);
    }
}
