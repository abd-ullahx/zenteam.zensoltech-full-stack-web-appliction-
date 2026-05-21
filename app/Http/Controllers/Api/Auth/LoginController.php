<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    protected $auditService;

    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
    }

    // ✅ LOGIN API
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        $user = Auth::user();

        // ✅ Check if user account is active
        if ($user->status === 'inactive') {
            Auth::logout();
            return response()->json([
                'message' => 'Your account is inactive. Please contact administration.'
            ], 403);
        }

        // ✅ Check if user has a valid role assigned
        if (empty($user->role)) {
            Auth::logout();
            return response()->json([
                'message' => 'Account not configured. Please contact administrator to assign a role.'
            ], 403);
        }

        // ✅ Block candidate role from mobile app login
        if ($user->role === 'candidate') {
            Auth::logout();
            return response()->json([
                'message' => 'Access denied. The ZenTeams mobile application is exclusively for active employees. Candidates, please access the portal via a web browser.'
            ], 403);
        }

        // ✅ Audit log login
        try {
            $this->auditService->logUserLogin($user);
        } catch (\Exception $e) {
            \Log::warning('Audit log failed: ' . $e->getMessage());
        }

        // ✅ Candidate profile check (same logic)
        $profileComplete = true;

        if ($user->role === 'candidate') {
            $profile = CandidateProfile::where('user_id', $user->id)->first();

            if (!$profile || !$this->isProfileComplete($profile)) {
                $profileComplete = false;
            }
        }

        // ✅ Create token (Sanctum)
        $token = $user->createToken('auth_token')->plainTextToken;

        // ✅ Role-based response (NO redirect)
        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
            'role' => $user->role,
            'profile_complete' => $profileComplete
        ]);
    }

    // ✅ LOGOUT API
    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user) {
            try {
                $this->auditService->logUserLogout($user);
            } catch (\Exception $e) {
                \Log::warning('Audit log failed: ' . $e->getMessage());
            }

            // delete current token
            $user->currentAccessToken()->delete();
        }

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }

    // ✅ PROFILE CHECK FUNCTION
    private function isProfileComplete($profile): bool
    {
        $requiredFields = [
            'cnic',
            'date_of_birth',
            'gender',
            'nationality',
            'permanent_address'
        ];

        foreach ($requiredFields as $field) {
            if (empty($profile->$field)) {
                return false;
            }
        }

        return true;
    }
}