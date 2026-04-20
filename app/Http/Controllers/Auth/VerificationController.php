<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function verify($token)
    {
        $user = User::where('email_verification_token', $token)->first();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Invalid verification token.');
        }

        $user->update([
            'status' => 'active',
            'email_verification_token' => null,
            'email_verified_at' => now(),
        ]);

        return redirect()->route('login')->with('success', 'Email verified successfully! You can now login.');
    }

    public function resend(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();
        
        if ($user->status === 'active') {
            return back()->with('info', 'Your email is already verified.');
        }

        // Resend verification email
        Mail::to($user->email)->send(new \App\Mail\EmailVerification($user));

        return back()->with('success', 'Verification email sent successfully!');
    }
}
