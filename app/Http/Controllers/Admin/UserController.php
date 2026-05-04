<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // ✅ Show all users
    public function index()
    {
        $users = User::latest()->get();
        return view('Admin.user', compact('users'));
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
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'status'   => $request->status,
        ]);

        return redirect()->route('admin.users')
            ->with('success', 'User created successfully');
    }

    // ✅ Edit user (for modal or form)
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $users = User::latest()->get(); // important if using same view

        return view('admin.user', compact('user', 'users'));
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
            'password' => 'nullable|min:6',
        ]);

        $user->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'phone'  => $request->phone,
            'role'   => $request->role,
            'status' => $request->status,
        ]);

        // ✅ Update password only if entered
        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        return redirect()->route('admin.users')
            ->with('success', 'User updated successfully');
    }

    // ✅ Delete user
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users')
            ->with('success', 'User deleted successfully');
    }
}