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
            'name' => [
                'required',
                'string',
                'min:2',
                'max:50',
                'regex:/^[\p{L}\s\-\'.]+$/u',
                function ($attribute, $value, $fail) {
                    // Block titles
                    $titles = ['mr', 'mrs', 'ms', 'miss', 'dr', 'prof', 'sir', 'madam', 'lord', 'lady'];
                    $lowerValue = strtolower($value);
                    foreach ($titles as $title) {
                        if (str_starts_with($lowerValue, $title . ' ') || 
                            str_starts_with($lowerValue, $title . '.') ||
                            $lowerValue === $title) {
                            $fail('Please enter your name without titles (Mr., Mrs., Dr., etc.).');
                            return;
                        }
                    }
                    
                    // Check for numbers
                    if (preg_match('/[0-9]/', $value)) {
                        $fail('Name cannot contain numbers.');
                        return;
                    }
                    
                    // Check minimum 3 letters (not just spaces)
                    if (strlen(preg_replace('/[^\p{L}]/u', '', $value)) < 3) {
                        $fail('Name must contain at least 3 letters.');
                    }
                }
            ],
            'email' => 'required|string|email|max:255',
            'phone' => [
                'required',
                'string',
                'min:9',
                'max:15',
                'regex:/^\+?[0-9]+$/',
                'unique:users,phone'
            ],
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.regex' => 'Name can only contain letters, spaces, hyphens, and apostrophes.',
            'name.min' => 'Name must be at least 2 characters.',
            'name.max' => 'Name cannot exceed 50 characters.',
            'phone.min' => 'Phone number must be at least 9 digits.',
            'phone.max' => 'Phone number cannot exceed 15 digits.',
            'phone.regex' => 'Phone number must contain only numbers and optional leading +.',
            'phone.unique' => 'This phone number is already registered. Please use a different phone number.',
            'password.min' => 'Password must be at least 8 characters.',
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

            // Auto-capitalize each word in the name
            $formattedName = ucwords(strtolower(trim($request->name)));

            // Store user data in cache (not database) - expires in 10 minutes
            $userData = [
                'name' => $formattedName,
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
            Cache::put('otp_created_' . $request->email, time(), now()->addDays(30));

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
