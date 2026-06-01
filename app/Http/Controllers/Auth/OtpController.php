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
        Cache::put('otp_created_' . $email, time(), now()->addMinutes(1));
        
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

        // Check resend counter limit (Max 3 resends)
        $resendCount = (int) Cache::get('otp_resend_count_' . $email, 0);
        if ($resendCount >= 3) {
            // Exceeded limit: Clear all cached OTP and registration data
            Cache::forget('otp_' . $email);
            Cache::forget('otp_created_' . $email);
            Cache::forget('register_user_' . $email);
            Cache::forget('otp_resend_count_' . $email);
            Cache::forget('otp_resend_' . $email);
            
            return response()->json([
                'success' => false,
                'message' => 'You have exceeded the maximum limit of 3 OTP resends. Your registration session has expired. Please register again.'
            ], 422);
        }

        // Generate new OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Store OTP in cache for 1 minute
        Cache::put('otp_' . $email, $otp, now()->addMinutes(1));
        Cache::put('otp_created_' . $email, time(), now()->addMinutes(1));
        
        // Increment resend counter
        $resendCount++;
        Cache::put('otp_resend_count_' . $email, $resendCount, now()->addMinutes(15));
        
        // Send email
        try {
            Mail::to($email)->send(new SendOtpMail($otp));
            
            return response()->json([
                'success' => true,
                'message' => 'OTP resent successfully',
                'resends_used' => $resendCount,
                'resends_remaining' => 3 - $resendCount,
                'cooldown' => 60 // 1 minute in seconds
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
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'OTP not found. Please register again.'
                ], 422);
            }
            return redirect()->back()
                ->with('error', 'OTP not found. Please register again.');
        }

        // Check if OTP expired (1 minute = 60 seconds)
        $createdTimestamp = $otpCreated instanceof \Illuminate\Support\Carbon ? $otpCreated->timestamp : (is_numeric($otpCreated) ? (int)$otpCreated : 0);
        if ($otpCreated && (time() - $createdTimestamp) >= 60) {
            // Clear registration data
            Cache::forget('otp_' . $email);
            Cache::forget('otp_created_' . $email);
            Cache::forget('register_user_' . $email);
            Cache::forget('otp_resend_count_' . $email);
            Cache::forget('otp_resend_' . $email);
            
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'OTP expired. Please register again.'
                ], 422);
            }
            return redirect()->route('register')
                ->with('error', 'OTP expired. Please register again to get a new OTP.');
        }

        // Check if OTP matches
        if ($cachedOtp !== $otp) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid OTP. Please try again.'
                ], 422);
            }
            return redirect()->back()
                ->with('error', 'Invalid OTP. Please try again.');
        }

        // OTP verified - get user data from cache
        $userData = Cache::get('register_user_' . $email);
        
        if (!$userData) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Registration session expired. Please register again.'
                ], 422);
            }
            return redirect()->route('login')
                ->with('error', 'Registration session expired. Please register again.');
        }

        try {
            // Check if user already exists (handles duplicate OTP submission)
            $existingUser = User::where('email', $userData['email'])->first();
            if ($existingUser) {
                // User already created (likely duplicate form submission)
                Cache::forget('otp_' . $email);
                Cache::forget('otp_created_' . $email);
                Cache::forget('register_user_' . $email);
                Cache::forget('otp_resend_count_' . $email);
                Cache::forget('otp_resend_' . $email);

                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Your account is already verified. Please login.',
                    ], 200);
                }
                return redirect()->route('login')
                    ->with('success', 'Your account is already verified. Please login.');
            }

            // Create the user in database (without password initially)
            $user = User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'phone' => $userData['phone'],
                'password' => 'temp', // temporary, will be overwritten below
                'role' => $userData['role'],
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            // Password is already hashed from RegisterController — update directly via DB to avoid double-hashing by model cast
            \DB::table('users')->where('id', $user->id)->update(['password' => $userData['password']]);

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
            Cache::forget('otp_resend_count_' . $email);
            Cache::forget('otp_resend_' . $email);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Your account has been verified successfully. Please login.',
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role,
                    ]
                ], 200);
            }

            return redirect()->route('login')
                ->with('success', 'Your account has been verified successfully. Please login.');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Registration failed: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()
                ->with('error', 'Registration failed: ' . $e->getMessage());
        }
    }
}
