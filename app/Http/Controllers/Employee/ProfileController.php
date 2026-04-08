<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\EmployeeProfile;
use App\Models\CandidateProfile;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Show employee profile
     */
    public function show()
    {
        $user = Auth::user();
        $profile = $user->employeeProfile;
        
        return view('employee.profile.show', compact('user', 'profile'));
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
            'name' => 'required|string|regex:/^[a-zA-Z\s]+$/|min:3|max:255',
            'phone' => 'required|string|regex:/^\d{11}$/',
            'address' => 'required|string|regex:/^[a-zA-Z0-9\s,.-]+$/|min:5|max:255',
            'emergency_contact_name' => 'required|string|regex:/^[a-zA-Z\s]+$/|min:3|max:255',
            'emergency_contact_phone' => 'required|string|regex:/^\d{11}$/',
            'emergency_contact_relationship' => 'required|string|regex:/^[a-zA-Z\s]+$/|min:3|max:100',
        ], [
            'name.regex' => 'Name should only contain letters and spaces.',
            'phone.regex' => 'Phone number must be exactly 11 digits.',
            'address.regex' => 'Address should only contain letters, numbers, spaces, and punctuation.',
            'address.required' => 'Address is required.',
            'emergency_contact_name.regex' => 'Emergency contact name should only contain letters and spaces.',
            'emergency_contact_phone.regex' => 'Emergency contact phone must be exactly 11 digits.',
            'emergency_contact_relationship.regex' => 'Relationship should only contain letters and spaces.',
        ]);

        // Format name to proper case (First Letter Capitalized)
        $formattedName = ucwords(strtolower($request->name));

        $user->update([
            'name' => $formattedName,
            'phone' => $request->phone,
        ]);

        // Update employee profile
        if ($user->employeeProfile) {
            $user->employeeProfile->update([
                'address' => $request->address,
                'emergency_contact_name' => ucwords(strtolower($request->emergency_contact_name)),
                'emergency_contact_phone' => $request->emergency_contact_phone,
                'emergency_contact_relationship' => ucwords(strtolower($request->emergency_contact_relationship)),
            ]);
        }

        // Notify user about profile update
        Notification::createNotification(
            $user->id,
            'Profile Updated',
            'Your profile information has been updated successfully.',
            'info',
            ['action' => 'profile_updated']
        );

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

        // Notify user about password change
        Notification::createNotification(
            $user->id,
            'Password Changed',
            'Your password has been changed successfully.',
            'warning',
            ['action' => 'password_changed']
        );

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

        // Notify user about photo update
        Notification::createNotification(
            $user->id,
            'Profile Photo Updated',
            'Your profile photo has been updated successfully.',
            'info',
            ['action' => 'photo_updated']
        );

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

        // Notify user about preferences update
        Notification::createNotification(
            $user->id,
            'Preferences Updated',
            'Your notification preferences have been updated.',
            'info',
            ['action' => 'preferences_updated']
        );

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

            // Notify user about document upload
            Notification::createNotification(
                $user->id,
                'Document Uploaded',
                "Your {$request->document_type} has been uploaded successfully.",
                'info',
                ['action' => 'document_uploaded', 'document_type' => $request->document_type]
            );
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

            // Notify user about document deletion
            Notification::createNotification(
                $user->id,
                'Document Deleted',
                "Your {$document['type']} has been deleted successfully.",
                'warning',
                ['action' => 'document_deleted', 'document_type' => $document['type']]
            );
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

    /**
     * Show candidate profile details
     */
    public function viewDetails()
    {
        $user = Auth::user();
        $profile = CandidateProfile::firstOrCreate(
            ['user_id' => $user->id],
            ['application_status' => 'pending']
        );
        
        return view('employee.view-details', compact('user', 'profile'));
    }

    /**
     * Update candidate profile
     */
    public function updateCandidateProfile(Request $request)
    {
        $user = Auth::user();
        $profile = CandidateProfile::where('user_id', $user->id)->first();

        $validated = $request->validate([
            'phone' => 'required|string|regex:/^\d{11}$/',
            'cnic' => 'required|string|regex:/^\d{13}$/',
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'nationality' => 'required|string|regex:/^[a-zA-Z\s]+$/|min:3|max:50',
            'current_address' => 'required|string|regex:/^[a-zA-Z0-9\s,.-]+$/|min:5|max:255',
            'permanent_address' => 'required|string|regex:/^[a-zA-Z0-9\s,.-]+$/|min:5|max:255',
            'emergency_contact_name' => 'required|string|regex:/^[a-zA-Z\s]+$/|min:3|max:255',
            'emergency_contact_phone' => 'required|string|regex:/^\d{11}$/',
        ], [
            'phone.regex' => 'Phone number must be exactly 11 digits.',
            'cnic.regex' => 'CNIC must be exactly 13 digits (without dashes).',
            'nationality.regex' => 'Nationality should only contain letters and spaces.',
            'current_address.required' => 'Current address is required.',
            'current_address.regex' => 'Current address should only contain letters, numbers, spaces, and punctuation.',
            'permanent_address.required' => 'Permanent address is required.',
            'permanent_address.regex' => 'Permanent address should only contain letters, numbers, spaces, and punctuation.',
            'emergency_contact_name.required' => 'Emergency contact name is required.',
            'emergency_contact_name.regex' => 'Emergency contact name should only contain letters and spaces.',
            'emergency_contact_phone.required' => 'Emergency contact phone is required.',
            'emergency_contact_phone.regex' => 'Emergency contact phone must be exactly 11 digits.',
        ]);

        $validated['nationality'] = ucwords(strtolower($validated['nationality']));
        $validated['emergency_contact_name'] = ucwords(strtolower($validated['emergency_contact_name']));

        $user->update([
            'phone' => $validated['phone'],
        ]);

        $profile->update($validated);

        return redirect()->route('employee.view-details')
            ->with('success', 'Profile updated successfully!');
    }
}
