<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\EmployeeProfile;
use App\Models\CandidateProfile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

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
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'required|string|max:20|unique:users,phone',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,hr,manager,employee,candidate',
            'status'   => 'required|in:active,inactive,pending_verification',
            'gender'   => 'required|in:Male,Female,Other',
            'department' => 'nullable|string|max:100',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'password' => Hash::make($request->password),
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
        });

        return redirect()->route('admin.user')
            ->with('success', 'User and profile created successfully');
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
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $id,
            'phone'    => 'required|string|max:20|unique:users,phone,' . $id,
            'role'     => 'required|in:admin,hr,manager,employee,candidate',
            'status'   => 'required|in:active,inactive,pending_verification',
            'gender'   => 'required|in:Male,Female,Other',
            'password' => 'nullable|min:6',
            'department' => 'nullable|string|max:100',
        ]);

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

        return redirect()->route('admin.user')
            ->with('success', 'User and profile updated successfully');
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