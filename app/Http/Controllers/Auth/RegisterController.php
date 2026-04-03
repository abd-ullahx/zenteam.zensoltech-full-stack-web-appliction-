<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\SendOtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check if email already exists in database
        $existingUser = User::where('email', $request->email)->first();
        if ($existingUser) {
            return redirect()->back()
                ->with('error', 'This email address is already registered. Please use a different email or try logging in.')
                ->withInput();
        }

        try {
            $role = 'candidate';

            // Store user data in cache (not database) - expires in 10 minutes
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'role' => $role,
                'status' => 'pending_verification',
            ];
            Cache::put('register_user_' . $request->email, $userData, now()->addDays(30));

            // Store OTP with extended expiration but track creation time
            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            Cache::put('otp_' . $request->email, $otp, now()->addDays(30));
            Cache::put('otp_created_' . $request->email, now(), now()->addDays(30));

            try {
                Mail::to($request->email)->send(new SendOtpMail($otp));
            } catch (\Exception $e) {
                \Log::warning('OTP email failed for ' . $request->email . ': ' . $e->getMessage());
            }

            session(['otp_email' => $request->email]);

            return redirect()->route('otp.verify.page')
                ->with('success', 'Registration initiated. Please check your email for the verification code.');

        } catch (\Exception $e) {
            \Log::error('Registration failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'An unexpected error occurred. Please try again or contact support if the problem persists.')
                ->withInput();
        }
    }
}
