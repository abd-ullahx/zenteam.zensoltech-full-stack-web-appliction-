<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\EmployeeProfile;
use App\Models\CandidateProfile;
use App\Models\Notification;
use App\Models\Document;
use App\Models\AuditLog;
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
        
        $validated = $request->validate([
            'name' => 'required|string|regex:/^[a-zA-Z\s]+$/|min:3|max:255',
            'phone' => ['required', 'string', 'regex:/^(\+92|0)?[0-9]{10,11}$/'],
            'address' => 'required|string|regex:/^[a-zA-Z0-9\s,.-]+$/|min:5|max:255',
            'permanent_address' => 'required|string|regex:/^[a-zA-Z0-9\s,.-]+$/|min:10|max:255',
            'emergency_contact_name' => 'required|string|regex:/^[a-zA-Z\s]+$/|min:3|max:255',
            'emergency_contact_phone' => ['required', 'string', 'regex:/^(\+92|0)?[0-9]{10,11}$/'],
            'emergency_contact_relationship' => 'required|string|regex:/^[a-zA-Z\s]+$/|min:3|max:100',
        ], [
            'name.regex' => 'Name should only contain letters and spaces.',
            'phone.regex' => 'Phone number must be in format 03XXXXXXXXX or +923XXXXXXXXX.',
            'address.regex' => 'Address should only contain letters, numbers, spaces, and punctuation.',
            'address.required' => 'Address is required.',
            'permanent_address.regex' => 'Permanent address should only contain letters, numbers, spaces, and punctuation.',
            'permanent_address.required' => 'Permanent address is required.',
            'permanent_address.min' => 'Permanent address must be at least 10 characters.',
            'emergency_contact_name.regex' => 'Emergency contact name should only contain letters and spaces.',
            'emergency_contact_phone.regex' => 'Emergency contact phone must be in format 03XXXXXXXXX or +923XXXXXXXXX.',
            'emergency_contact_relationship.regex' => 'Relationship should only contain letters and spaces.',
        ]);

        // Format name to proper case (First Letter Capitalized)
        $formattedName = ucwords(strtolower($validated['name']));

        // Normalize phone numbers: convert +92 to 0 prefix for consistent storage
        $normalizedPhone = $validated['phone'];
        if (str_starts_with($normalizedPhone, '+92')) {
            $normalizedPhone = '0' . substr($normalizedPhone, 3);
        }

        $normalizedEmergencyPhone = $validated['emergency_contact_phone'];
        if (str_starts_with($normalizedEmergencyPhone, '+92')) {
            $normalizedEmergencyPhone = '0' . substr($normalizedEmergencyPhone, 3);
        }

        $user->update([
            'name' => $formattedName,
            'phone' => $normalizedPhone,
        ]);

        // Update employee profile
        if ($user->employeeProfile) {
            $user->employeeProfile->update([
                'address' => $validated['address'],
                'permanent_address' => $validated['permanent_address'],
                'emergency_contact_name' => ucwords(strtolower($validated['emergency_contact_name'])),
                'emergency_contact_phone' => $normalizedEmergencyPhone,
                'emergency_contact_relationship' => ucwords(strtolower($validated['emergency_contact_relationship'])),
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
        $user = Auth::user()->load('documents');

        return view('employee.profile.documents', compact('user'));
    }

    public function uploadDocument(Request $request)
    {
        $request->validate([
            'document_type' => 'required|in:resume,certificate,identification,other',
            'document' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'description' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();

        if ($request->hasFile('document')) {
            $uploadedFile = $request->file('document');
            $storedName = time() . '_' . uniqid() . '.' . $uploadedFile->getClientOriginalExtension();

            // Store file in storage/app/private/documents
            $path = $uploadedFile->storeAs('documents', $storedName, 'private');

            // Create document record in database
            $document = Document::create([
                'user_id' => $user->id,
                'document_type' => $request->document_type,
                'original_name' => $uploadedFile->getClientOriginalName(),
                'stored_name' => $storedName,
                'file_path' => $path,
                'mime_type' => $uploadedFile->getMimeType(),
                'file_size' => $uploadedFile->getSize(),
                'description' => $request->description,
                'uploaded_at' => now(),
            ]);

            // Also update JSON column for backward compatibility
            $this->syncDocumentsJson($user);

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

    public function deleteDocument(Document $document)
    {
        $user = Auth::user();

        // Verify the document belongs to the current user
        if ($document->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $documentType = $document->document_type;

        // Delete the file from storage
        if (\Storage::disk('private')->exists($document->file_path)) {
            \Storage::disk('private')->delete($document->file_path);
        }

        // Delete the database record
        $document->delete();

        // Sync JSON column for backward compatibility
        $this->syncDocumentsJson($user);

        // Notify user about document deletion
        Notification::createNotification(
            $user->id,
            'Document Deleted',
            "Your {$documentType} has been deleted successfully.",
            'warning',
            ['action' => 'document_deleted', 'document_type' => $documentType]
        );

        return back()->with('success', 'Document deleted successfully.');
    }

    /**
     * Download a document file.
     */
    public function downloadDocument(Document $document)
    {
        $user = Auth::user();

        // Verify the document belongs to the current user
        if ($document->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        if (!\Storage::disk('private')->exists($document->file_path)) {
            abort(404, 'File not found.');
        }

        return \Storage::disk('private')->download(
            $document->file_path,
            $document->original_name
        );
    }

    /**
     * Sync documents to JSON column for backward compatibility.
     */
    private function syncDocumentsJson(User $user): void
    {
        $documents = $user->documents()->get()->map(function ($doc) {
            return [
                'id' => $doc->id,
                'type' => $doc->document_type,
                'filename' => $doc->stored_name,
                'original_name' => $doc->original_name,
                'description' => $doc->description,
                'uploaded_at' => $doc->uploaded_at->toISOString(),
            ];
        })->toArray();

        $user->update(['documents' => json_encode($documents)]);
    }

    public function activityLog()
    {
        $user = Auth::user();

        // Get real activities from audit log table
        $activities = AuditLog::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(50)
            ->get()
            ->map(function ($log) {
                return [
                    'action' => ucfirst($log->action),
                    'description' => $log->description,
                    'ip_address' => $log->ip_address,
                    'created_at' => $log->created_at,
                    'entity_type' => $log->entity_type,
                ];
            });

        return view('employee.profile.activity_log', compact('activities'));
    }

    /**
     * Show candidate profile details
     */
    public function viewDetails()
    {
        $user = Auth::user();
        
        // Load profile from appropriate table based on role
        if ($user->role === 'employee') {
            // For employees, check if profile exists
            $profile = EmployeeProfile::where('user_id', $user->id)->first();
            
            // If not exists, check candidate_profiles and copy data
            if (!$profile) {
                $candidateProfile = CandidateProfile::where('user_id', $user->id)->first();
                
                // Find actual conversion date from audit log or use user's updated_at
                try {
                    $conversionLog = \App\Models\AuditLog::where('entity_type', 'User')
                        ->where('entity_id', $user->id)
                        ->where('action', 'role_changed')
                        ->whereJsonContains('new_values', ['role' => 'employee'])
                        ->orderBy('created_at', 'desc')
                        ->first();
                    $hireDate = $conversionLog ? $conversionLog->created_at : ($user->updated_at ?? now());
                } catch (\Exception $e) {
                    // If audit_logs table doesn't exist, use user's updated_at
                    $hireDate = $user->updated_at ?? now();
                }
                
                if ($candidateProfile) {
                    // Copy candidate data to employee profile with defaults for required fields
                    $profile = EmployeeProfile::create([
                        'user_id' => $user->id,
                        'gender' => $candidateProfile->gender,
                        'cnic' => $candidateProfile->cnic,
                        'date_of_birth' => $candidateProfile->date_of_birth,
                        'nationality' => $candidateProfile->nationality,
                        'address' => $candidateProfile->current_address,
                        'permanent_address' => $candidateProfile->permanent_address,
                        'emergency_contact_name' => $candidateProfile->emergency_contact_name,
                        'emergency_contact_phone' => $candidateProfile->emergency_contact_phone,
                        'department' => 'Unassigned',
                        'position' => 'New Hire',
                        'hire_date' => $hireDate,
                    ]);
                } else {
                    // Create empty employee profile with defaults
                    $profile = EmployeeProfile::firstOrCreate(
                        ['user_id' => $user->id],
                        [
                            'department' => 'Unassigned',
                            'position' => 'New Hire',
                            'hire_date' => $hireDate,
                        ]
                    );
                }
            }
        } else {
            // For candidates, auto-create if not exists
            $profile = CandidateProfile::firstOrCreate(
                ['user_id' => $user->id]
            );
        }
        
        return view('employee.view-details', compact('user', 'profile'));
    }

    /**
     * Update candidate profile
     */
    public function updateCandidateProfile(Request $request)
    {
        try {
            $user = Auth::user();

            $validated = $request->validate([
            'phone' => ['required', 'string', 'regex:/^(\+92|0)?[0-9]{10,11}$/'],
            'cnic' => ['required', 'string', 'regex:/^(\d{5}-\d{7}-\d{1}|\d{13})$/', 'unique:candidate_profiles,cnic,' . $user->id . ',user_id', 'unique:employee_profiles,cnic,' . $user->id . ',user_id'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:' . now()->subYears(18)->format('Y-m-d'), 'after:' . now()->subYears(100)->format('Y-m-d')],
            'gender' => 'required|in:male,female,other',
            'nationality' => 'required|string|regex:/^[a-zA-Z\s]+$/|min:3|max:50',
            'current_address' => 'required|string|regex:/^[a-zA-Z0-9\s,.-]+$/|min:5|max:255',
            'permanent_address' => 'required|string|regex:/^[a-zA-Z0-9\s,.-]+$/|min:5|max:255',
            'emergency_contact_name' => 'required|string|regex:/^[a-zA-Z\s]+$/|min:3|max:255',
            'emergency_contact_phone' => ['required', 'string', 'regex:/^(\+92|0)?[0-9]{10,11}$/'],
        ], [
            'phone.regex' => 'Phone number must be in format 03XXXXXXXXX or +923XXXXXXXXX.',
            'cnic.regex' => 'CNIC must be 13 digits or in format 34502-8520385-4 (5-7-1 with dashes).',
            'cnic.unique' => 'This CNIC is already registered to another user.',
            'date_of_birth.before_or_equal' => 'You must be at least 18 years old.',
            'date_of_birth.after' => 'Date of birth cannot be more than 100 years ago.',
            'nationality.regex' => 'Nationality should only contain letters and spaces.',
            'current_address.required' => 'Current address is required.',
            'current_address.regex' => 'Current address should only contain letters, numbers, spaces, and punctuation.',
            'permanent_address.required' => 'Permanent address is required.',
            'permanent_address.regex' => 'Permanent address should only contain letters, numbers, spaces, and punctuation.',
            'emergency_contact_name.required' => 'Emergency contact name is required.',
            'emergency_contact_name.regex' => 'Emergency contact name should only contain letters and spaces.',
            'emergency_contact_phone.required' => 'Emergency contact phone is required.',
            'emergency_contact_phone.regex' => 'Emergency contact phone must be in format 03XXXXXXXXX or +923XXXXXXXXX.',
        ]);

        $validated['nationality'] = ucwords(strtolower($validated['nationality']));
        $validated['emergency_contact_name'] = ucwords(strtolower($validated['emergency_contact_name']));
        
        // Normalize CNIC by removing dashes before saving
        $validated['cnic'] = str_replace('-', '', $validated['cnic']);

        // Normalize phone numbers: convert +92 to 0 prefix for consistent storage
        $normalizedPhone = $validated['phone'];
        if (str_starts_with($normalizedPhone, '+92')) {
            $normalizedPhone = '0' . substr($normalizedPhone, 3);
        }
        $validated['phone'] = $normalizedPhone;

        $normalizedEmergencyPhone = $validated['emergency_contact_phone'];
        if (str_starts_with($normalizedEmergencyPhone, '+92')) {
            $normalizedEmergencyPhone = '0' . substr($normalizedEmergencyPhone, 3);
        }
        $validated['emergency_contact_phone'] = $normalizedEmergencyPhone;

        // Update user phone
        $user->update([
            'phone' => $validated['phone'],
        ]);

        // Save to appropriate table based on role
        if ($user->role === 'employee') {
            $profile = EmployeeProfile::where('user_id', $user->id)->first();
            if ($profile) {
                // Update existing employee profile
                $profile->update([
                    'gender' => $validated['gender'],
                    'cnic' => $validated['cnic'],
                    'date_of_birth' => $validated['date_of_birth'],
                    'nationality' => $validated['nationality'],
                    'address' => $validated['current_address'],
                    'permanent_address' => $validated['permanent_address'],
                    'emergency_contact_name' => $validated['emergency_contact_name'],
                    'emergency_contact_phone' => $validated['emergency_contact_phone'],
                ]);
            }
        } else {
            // Save to candidate_profiles table
            $profile = CandidateProfile::where('user_id', $user->id)->first();
            if ($profile) {
                $profile->update($validated);
            } else {
                // Create new candidate profile
                CandidateProfile::create(array_merge(
                    ['user_id' => $user->id, 'application_status' => 'pending'],
                    $validated
                ));
            }
        }

        // Check for Zensol redirect session
        if (session('zensol_redirect_job')) {
            $jobId = session('zensol_redirect_job');
            session()->forget('zensol_redirect_job'); // Clean session
            
            // Return JSON for AJAX requests
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Profile updated! Redirecting to application...',
                    'redirect_url' => route('jobs.apply', $jobId)
                ]);
            }
            
            return redirect()->route('jobs.apply', $jobId)
                ->with('success', 'Profile updated! Redirecting to application...');
        }

        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully!'
            ]);
        }

        return redirect()->route('employee.dashboard')
            ->with('success', 'Profile updated successfully!');
        } catch (\Exception $e) {
            // Return JSON for AJAX requests
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error updating profile: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Error updating profile: ' . $e->getMessage())
                ->withInput();
        }
    }
}
