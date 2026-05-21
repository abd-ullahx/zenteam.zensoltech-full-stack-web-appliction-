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
        $profile = $user->employeeProfile;        if (!$profile) {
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

    /**
     * Upload or update profile photo via API.
     */
    public function updatePhoto(Request $request)
    {
        try {
            $request->validate([
                'profile_photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            $user = $request->user();

            if ($user->role === 'candidate') {
                return response()->json([
                    'success' => false,
                    'message' => 'Access denied. Candidates cannot update profile photos via this endpoint.'
                ], 403);
            }

            if ($request->hasFile('profile_photo')) {
                $photo = $request->file('profile_photo');
                $photoName = time() . '.' . $photo->getClientOriginalExtension();
                $photo->move(public_path('uploads/profile_photos'), $photoName);

                // Delete old photo if exists
                if ($user->profile_photo) {
                    $oldPhotoPath = public_path('uploads/profile_photos/' . $user->profile_photo);
                    if (file_exists($oldPhotoPath)) {
                        @unlink($oldPhotoPath);
                    }
                }

                $user->update(['profile_photo' => $photoName]);

                // Create notification
                \App\Models\Notification::createNotification(
                    $user->id,
                    'Profile Photo Updated',
                    'Your profile photo has been updated successfully via mobile app.',
                    'info',
                    ['action' => 'photo_updated']
                );

                return response()->json([
                    'success' => true,
                    'message' => 'Profile photo updated successfully.',
                    'profile_photo_url' => $user->profile_photo_url
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'No image file uploaded.'
            ], 400);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile photo.',
                'debug' => $e->getMessage()
            ], 500);
        }
    }
}
