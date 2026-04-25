<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\CandidateProfile;
use App\Mail\SendOtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class OtpController extends Controller
{
    /**
     * Send OTP to email
     */
    public function send(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email address',
                'errors' => $validator->errors()
            ], 422);
        }

        $email = $request->email;
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Store OTP in cache for 1 minute
        Cache::put('otp_' . $email, $otp, now()->addMinutes(1));
        Cache::put('otp_created_' . $email, now(), now()->addMinutes(1));
        
        // Send email
        try {
            Mail::to($email)->send(new SendOtpMail($otp));
            
            return response()->json([
                'success' => true,
                'message' => 'OTP sent successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send OTP. Please try again.'
            ], 500);
        }
    }

    /**
     * Resend OTP with 5-minute cooldown
     */
    public function resend(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email address',
                'errors' => $validator->errors()
            ], 422);
        }

        $email = $request->email;
        
        // Check if user data exists in cache
        $userData = Cache::get('register_user_' . $email);
        if (!$userData) {
            return response()->json([
                'success' => false,
                'message' => 'Registration session expired. Please register again.'
            ], 422);
        }

        // Check resend cooldown (5 minutes)
        $lastResend = Cache::get('otp_resend_' . $email);
        if ($lastResend && now()->diffInMinutes($lastResend) < 5) {
            $remainingMinutes = 5 - now()->diffInMinutes($lastResend);
            $remainingSeconds = (5 * 60) - now()->diffInSeconds($lastResend);
            
            return response()->json([
                'success' => false,
                'message' => "Please wait {$remainingMinutes} minutes before requesting another OTP.",
                'cooldown_remaining' => $remainingSeconds
            ], 429);
        }

        // Generate new OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Store OTP in cache for 1 minute
        Cache::put('otp_' . $email, $otp, now()->addMinutes(1));
        Cache::put('otp_created_' . $email, now(), now()->addMinutes(1));
        Cache::put('otp_resend_' . $email, now(), now()->addMinutes(5)); // 5-minute cooldown
        
        // Send email
        try {
            Mail::to($email)->send(new SendOtpMail($otp));
            
            return response()->json([
                'success' => true,
                'message' => 'OTP resent successfully',
                'cooldown' => 300 // 5 minutes in seconds
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send OTP. Please try again.'
            ], 500);
        }
    }

    /**
     * Verify OTP
     */
    public function verify(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string|size:6',
        ]);

        $email = $request->email;
        $otp = $request->otp;
        $cachedOtp = Cache::get('otp_' . $email);
        $otpCreated = Cache::get('otp_created_' . $email);

        // Check if OTP exists
        if (!$cachedOtp) {
            return redirect()->back()
                ->with('error', 'OTP not found. Please register again.');
        }

        // Check if OTP expired (1 minute)
        if ($otpCreated && now()->diffInMinutes($otpCreated) >= 1) {
            return redirect()->route('register')
                ->with('error', 'OTP expired. Please register again to get a new OTP.');
        }

        // Check if OTP matches
        if ($cachedOtp !== $otp) {
            return redirect()->back()
                ->with('error', 'Invalid OTP. Please try again.');
        }

        // OTP verified - get user data from cache
        $userData = Cache::get('register_user_' . $email);
        
        if (!$userData) {
            return redirect()->route('login')
                ->with('error', 'Registration session expired. Please register again.');
        }

        try {
            // Create the user in database
            $user = User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'phone' => $userData['phone'],
                'password' => $userData['password'],
                'role' => $userData['role'],
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            // Create candidate profile
            if ($user->role === 'candidate') {
                CandidateProfile::create([
                    'user_id' => $user->id,
                ]);
            }

            // Clear cache records
            Cache::forget('otp_' . $email);
            Cache::forget('otp_created_' . $email);
            Cache::forget('register_user_' . $email);

            return redirect()->route('login')
                ->with('success', 'Your account has been verified successfully. Please login.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Registration failed: ' . $e->getMessage());
        }
    }
}
