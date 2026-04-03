<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\EmployeeProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $user->load('employeeProfile');
        
        return view('employee.profile.show', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        $user->load('employeeProfile');
        
        return view('employee.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'emergency_contact_relationship' => 'nullable|string|max:100',
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        // Update employee profile
        if ($user->employeeProfile) {
            $user->employeeProfile->update([
                'address' => $request->address,
                'emergency_contact_name' => $request->emergency_contact_name,
                'emergency_contact_phone' => $request->emergency_contact_phone,
                'emergency_contact_relationship' => $request->emergency_contact_relationship,
            ]);
        }

        return redirect()->route('employee.profile.show')
            ->with('success', 'Profile updated successfully.');
    }

    public function changePassword()
    {
        return view('employee.profile.change_password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('employee.profile.show')
            ->with('success', 'Password changed successfully.');
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = Auth::user();
        
        if ($request->hasFile('profile_photo')) {
            $photo = $request->file('profile_photo');
            $photoName = time() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('uploads/profile_photos'), $photoName);
            
            // Delete old photo if exists
            if ($user->profile_photo) {
                $oldPhotoPath = public_path('uploads/profile_photos/' . $user->profile_photo);
                if (file_exists($oldPhotoPath)) {
                    unlink($oldPhotoPath);
                }
            }
            
            $user->update(['profile_photo' => $photoName]);
        }

        return back()->with('success', 'Profile photo updated successfully.');
    }

    public function preferences()
    {
        $user = Auth::user();
        
        return view('employee.profile.preferences', compact('user'));
    }

    public function updatePreferences(Request $request)
    {
        $request->validate([
            'email_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
            'task_reminders' => 'boolean',
            'deadline_alerts' => 'boolean',
            'language' => 'required|in:en,es,fr,de',
            'timezone' => 'required|string|max:50',
        ]);

        $user = Auth::user();
        
        $user->update([
            'email_notifications' => $request->boolean('email_notifications'),
            'sms_notifications' => $request->boolean('sms_notifications'),
            'task_reminders' => $request->boolean('task_reminders'),
            'deadline_alerts' => $request->boolean('deadline_alerts'),
            'language' => $request->language,
            'timezone' => $request->timezone,
        ]);

        return back()->with('success', 'Preferences updated successfully.');
    }

    public function documents()
    {
        $user = Auth::user();
        
        return view('employee.profile.documents', compact('user'));
    }

    public function uploadDocument(Request $request)
    {
        $request->validate([
            'document_type' => 'required|in:resume,certificate,identification,other',
            'document' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'description' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();
        
        if ($request->hasFile('document')) {
            $document = $request->file('document');
            $documentName = time() . '_' . $document->getClientOriginalName();
            $document->move(public_path('uploads/documents'), $documentName);
            
            // Store document info in database (would need a documents table)
            // For now, we'll just store in user profile as JSON
            $documents = $user->documents ?? [];
            $documents[] = [
                'type' => $request->document_type,
                'filename' => $documentName,
                'original_name' => $document->getClientOriginalName(),
                'description' => $request->description,
                'uploaded_at' => now()->toISOString(),
            ];
            
            $user->update(['documents' => json_encode($documents)]);
        }

        return back()->with('success', 'Document uploaded successfully.');
    }

    public function deleteDocument($index)
    {
        $user = Auth::user();
        $documents = json_decode($user->documents ?? '[]', true);
        
        if (isset($documents[$index])) {
            $document = $documents[$index];
            $documentPath = public_path('uploads/documents/' . $document['filename']);
            
            if (file_exists($documentPath)) {
                unlink($documentPath);
            }
            
            unset($documents[$index]);
            $documents = array_values($documents); // Re-index array
            
            $user->update(['documents' => json_encode($documents)]);
        }

        return back()->with('success', 'Document deleted successfully.');
    }

    public function activityLog()
    {
        $user = Auth::user();
        
        // This would typically come from an audit log table
        // For now, we'll just show a placeholder
        $activities = collect([
            [
                'action' => 'Login',
                'description' => 'Logged in to the system',
                'ip_address' => request()->ip(),
                'created_at' => now()->subMinutes(30),
            ],
            [
                'action' => 'Task Updated',
                'description' => 'Updated task status to "In Progress"',
                'ip_address' => request()->ip(),
                'created_at' => now()->subHours(2),
            ],
        ]);

        return view('employee.profile.activity_log', compact('activities'));
    }
}
