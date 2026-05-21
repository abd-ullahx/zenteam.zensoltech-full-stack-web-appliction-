<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\EmployeeProfile;
use App\Models\CandidateProfile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\UserAccountCreatedMail;
use App\Mail\UserAccountUpdatedMail;
use App\Mail\AccountStatusChangedMail;

class UserController extends Controller
{
    // ✅ Show all users
    public function index()
    {
        $users = User::with(['employeeProfile', 'candidateProfile'])->latest()->get();
        $departments = \App\Models\Department::all();
        return view('Admin.user', compact('users', 'departments'));
    }

    // ✅ Store user
    public function store(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\.\-]+$/'], // Only letters, spaces, dots, hyphens
            'email'    => 'required|email:rfc,dns|unique:users,email', // Strict RFC & DNS check
            'phone'    => ['required', 'string', 'min:10', 'max:20', 'unique:users,phone', 'regex:/^([0-9\s\-\+\(\)]*)$/'], // Proper phone format
            'role'     => 'required|in:admin,hr,manager,employee,candidate',
            'status'   => 'required|in:active,inactive',
            'gender'   => 'required|in:Male,Female,Other',
            'department' => 'nullable|string|max:100',
        ], [
            'name.regex' => 'The name may only contain letters, spaces, dots, and hyphens.',
            'phone.regex' => 'The phone number format is invalid.',
            'email.email' => 'Please provide a valid email address.'
        ]);

        // Auto-generate password
        $generatedPassword = \Illuminate\Support\Str::random(10);
        
        $user = DB::transaction(function () use ($request, $generatedPassword) {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'password' => Hash::make($generatedPassword),
                'role'     => $request->role,
                'status'   => $request->status,
            ]);

            // Create Profile based on role
            if (in_array($request->role, ['employee', 'manager', 'hr'])) {
                EmployeeProfile::create([
                    'user_id' => $user->id,
                    'gender'  => $request->gender,
                    'department' => $request->department ?? 'General',
                    'position' => ucfirst($request->role),
                    'hire_date' => now(),
                ]);
            } elseif ($request->role === 'candidate') {
                CandidateProfile::create([
                    'user_id' => $user->id,
                    'gender'  => $request->gender,
                ]);
            }
            // For 'admin' role, only the user record is created.
            
            return $user;
        });

        // Send Welcome Email
        try {
            Mail::to($user->email)->send(new UserAccountCreatedMail(
                $user->name,
                $user->email,
                $generatedPassword,
                $user->role
            ));
        } catch (\Exception $e) {
            Log::error("Failed to send welcome email to {$user->email}: " . $e->getMessage());
        }

        return redirect()->route('admin.user')
            ->with('success', 'User created successfully with an auto-generated password.');
    }

    // ✅ Edit user (for modal or form)
    public function edit($id)
    {
        $user = User::with(['employeeProfile', 'candidateProfile'])->findOrFail($id);
        $users = User::with(['employeeProfile', 'candidateProfile'])->latest()->get(); 

        return view('Admin.user', compact('user', 'users'));
    }

    // ✅ Update user
    public function update(Request $request, $id)
    {
        $user = User::with(['employeeProfile', 'candidateProfile'])->findOrFail($id);

        $request->validate([
            'name'     => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\.\-]+$/'],
            'email'    => 'required|email:rfc,dns|unique:users,email,' . $id,
            'phone'    => ['required', 'string', 'min:10', 'max:20', 'unique:users,phone,' . $id, 'regex:/^([0-9\s\-\+\(\)]*)$/'],
            'role'     => 'required|in:admin,hr,manager,employee,candidate',
            'status'   => 'required|in:active,inactive',
            'gender'   => 'required|in:Male,Female,Other',
            'password' => 'nullable|min:6',
            'department' => 'nullable|string|max:100',
        ], [
            'name.regex' => 'The name may only contain letters, spaces, dots, and hyphens.',
            'phone.regex' => 'The phone number format is invalid.',
            'email.email' => 'Please provide a valid email address.'
        ]);

        // Self-protection: Admin restrictions
        if (auth()->id() == $id) {
            if ($request->role !== 'admin' || $request->status !== 'active') {
                return back()->withErrors(['error' => 'You cannot change your own administrative role or deactivate your own account.']);
            }
            if ($user->email !== $request->email) {
                return back()->withErrors(['error' => 'For security reasons, you cannot change your own administrative email address. You may only update your password and other profile details.']);
            }
        }

        // Track changes
        $changes = [];
        $newEmail = null;
        $newPassword = null;

        if ($user->name !== $request->name) {
            $changes[] = "Name was updated to {$request->name}.";
        }
        if ($user->email !== $request->email) {
            $changes[] = "Email address was updated.";
            $newEmail = $request->email;
        }
        if ($user->phone !== $request->phone) {
            $changes[] = "Phone number was updated.";
        }
        if ($user->role !== $request->role) {
            $changes[] = "System role was changed to " . ucfirst($request->role) . ".";
        }
        $statusChanged = false;
        if ($user->status !== $request->status) {
            $statusChanged = true;
        }
        if ($request->filled('password')) {
            $changes[] = "Password was reset/changed.";
            $newPassword = $request->password;
        }

        // Department and Gender check
        $oldGender = $user->employeeProfile->gender ?? ($user->candidateProfile->gender ?? null);
        if ($oldGender && strcasecmp($oldGender, $request->gender) !== 0) {
            $changes[] = "Gender identity was updated.";
        }
        
        $oldDept = $user->employeeProfile->department ?? null;
        if (in_array($request->role, ['employee', 'manager', 'hr']) && $request->filled('department') && $oldDept !== $request->department) {
            $changes[] = "Department was updated to {$request->department}.";
        }

        DB::transaction(function () use ($request, $user) {
            $user->update([
                'name'   => $request->name,
                'email'  => $request->email,
                'phone'  => $request->phone,
                'role'   => $request->role,
                'status' => $request->status,
            ]);

            if ($request->filled('password')) {
                $user->update(['password' => Hash::make($request->password)]);
            }

            // Sync Profile
            if (in_array($request->role, ['employee', 'manager', 'hr'])) {
                EmployeeProfile::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'gender' => $request->gender,
                        'department' => $request->department ?? ($user->employeeProfile->department ?? 'General'),
                        'position' => $user->employeeProfile->position ?? ucfirst($request->role),
                        'hire_date' => $user->employeeProfile->hire_date ?? now(),
                    ]
                );
            } elseif ($request->role === 'candidate') {
                CandidateProfile::updateOrCreate(
                    ['user_id' => $user->id],
                    ['gender' => $request->gender]
                );
            }
        });

        // Send Email if there are changes
        if (!empty($changes)) {
            try {
                // Determine which email to send to (use new email if changed, else old)
                $targetEmail = $newEmail ?? $user->email;
                Mail::to($targetEmail)->send(new UserAccountUpdatedMail(
                    $request->name,
                    $changes,
                    $newEmail,
                    $newPassword
                ));
            } catch (\Exception $e) {
                Log::error("Failed to send update email to {$user->email}: " . $e->getMessage());
            }
        }

        // Send dedicated status change email
        if ($statusChanged) {
            try {
                $targetEmail = $newEmail ?? $user->email;
                Mail::to($targetEmail)->send(new AccountStatusChangedMail(
                    $request->name,
                    $request->status
                ));
            } catch (\Exception $e) {
                Log::error("Failed to send status update email to {$user->email}: " . $e->getMessage());
            }
        }

        return redirect()->route('admin.user')
            ->with('success', 'User and profile updated successfully. The user has been notified via email.');
    }

    // ✅ Delete user
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.user')
            ->with('success', 'User deleted successfully');
    }
}