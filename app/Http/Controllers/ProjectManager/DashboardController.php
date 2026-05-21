<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Project;
use App\Models\LeaveRequest;
use App\Models\AttendanceCorrection;
use App\Models\User;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userId = $user->id;
        $today = today();

        // Managed projects
        $managedProjectIds = Project::where('created_by', $userId)
            ->orWhereHas('teamMembers', function($q) use ($userId) {
                $q->where('project_team_members.user_id', $userId)->where('project_team_members.role', 'manager');
            })
            ->pluck('id');

        // Unique team members managed by this manager
        $teamMemberIds = User::whereHas('projects', function($q) use ($managedProjectIds) {
                $q->whereIn('projects.id', $managedProjectIds);
            })->pluck('id');
            
        $totalTeamMembers = $teamMemberIds->count();

        // Personal Attendance stats for today
        $attendanceToday = Attendance::where('user_id', $userId)->whereDate('date', $today)->first();
        
        // Team stats
        $teamAttendanceToday = Attendance::whereIn('user_id', $teamMemberIds)->whereDate('date', $today)->count();
        $teamPendingLeaves = LeaveRequest::whereIn('user_id', $teamMemberIds)->where('status', 'pending')->count();
        $teamPendingCorrections = AttendanceCorrection::whereIn('user_id', $teamMemberIds)->where('status', 'pending')->count();

        $stats = [
            'active_projects' => Project::whereIn('id', $managedProjectIds)->where('status', 'active')->count(),
            'total_projects' => $managedProjectIds->count(),
            'attendance_status' => $attendanceToday ? ($attendanceToday->is_late ? 'Late' : 'Present') : 'Absent',
            'pending_requests' => $teamPendingLeaves + $teamPendingCorrections,
            'team_members_count' => $totalTeamMembers,
            'team_present_today' => $teamAttendanceToday,
        ];

        // Team Attendance Trend (Last 7 Days)
        $attendanceTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = Attendance::whereIn('user_id', $teamMemberIds)->whereDate('date', $date)->count();
            $attendanceTrend[] = [
                'day' => $date->format('D'),
                'count' => $count
            ];
        }

        // Team Leave Status Distribution
        $leaveStatusStats = LeaveRequest::whereIn('user_id', $teamMemberIds)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Fetch projects managed by the manager (Latest 5)
        $projects = Project::whereIn('id', $managedProjectIds)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        // Add calculated attributes for progress
        foreach($projects as $project) {
            $project->tasks_count = 0;
            $project->completed_tasks_count = 0;
            $statusProgress = [
                'active' => 45,
                'completed' => 100,
                'on_hold' => 20,
            ];
            $project->mock_progress = isset($statusProgress[$project->status]) ? $statusProgress[$project->status] : 0;
        }

        $stats['avg_progress'] = $projects->count() > 0 ? round($projects->avg('mock_progress')) : 0;

        // Show ONLY manager's own activities (Latest 5)
        $recentActivities = $this->getManagerOwnActivities($userId);

        return view('Project_Manager.dashboard', compact(
            'stats',
            'projects',
            'recentActivities',
            'attendanceTrend',
            'leaveStatusStats'
        ));
    }

    private function getManagerOwnActivities($userId)
    {
        $activities = [];

        // Manager's own leave requests
        $leaves = LeaveRequest::where('user_id', $userId)
            ->with(['user', 'leaveType'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        foreach ($leaves as $leave) {
            $activities[] = [
                'type' => 'leave',
                'title' => 'My Leave Request',
                'description' => ($leave->leaveType->name ?? 'Leave') . ' for ' . $leave->days_requested . ' days',
                'time' => $leave->created_at,
                'icon' => 'fa-calendar-alt',
                'status' => $leave->status
            ];
        }

        // Manager's own attendance corrections
        $corrections = AttendanceCorrection::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        foreach ($corrections as $correction) {
            $activities[] = [
                'type' => 'attendance',
                'title' => 'My Attendance Correction',
                'description' => 'Request for ' . ($correction->request_date ? $correction->request_date->format('M d, Y') : 'N/A'),
                'time' => $correction->created_at,
                'icon' => 'fa-fingerprint',
                'status' => $correction->status
            ];
        }

        usort($activities, function($a, $b) {
            return $b['time']->timestamp - $a['time']->timestamp;
        });

        return array_slice($activities, 0, 5);
    }
    public function profile()
    {
        $user = Auth::user();
        $user->load('employeeProfile');
        $profile = $user->employeeProfile;
        
        return view('Project_Manager.profile', compact('user', 'profile'));
    }

    public function updateProfile(Request $request)
    {
        try {
            $user = Auth::user();
            $profile = $user->employeeProfile;

            $validated = $request->validate([
                'phone' => ['required', 'string', 'regex:/^(\+92|0)?[0-9]{10,11}$/'],
                'cnic' => ['required', 'string', 'regex:/^(\d{5}-\d{7}-\d{1}|\d{13})$/', 'unique:employee_profiles,cnic,' . ($profile->id ?? 0)],
                'date_of_birth' => ['required', 'date', 'before_or_equal:' . now()->subYears(18)->format('Y-m-d')],
                'gender' => 'required|in:male,female,other',
                'nationality' => 'required|string|min:3|max:50',
                'emergency_contact_name' => 'required|string|min:3|max:255',
                'emergency_contact_phone' => ['required', 'string', 'regex:/^(\+92|0)?[0-9]{10,11}$/'],
                'address' => 'required|string|min:5|max:255',
                'permanent_address' => 'required|string|min:5|max:255',
            ]);

            // Normalize CNIC
            $validated['cnic'] = str_replace('-', '', $validated['cnic']);

            // Normalize phone numbers
            foreach (['phone', 'emergency_contact_phone'] as $field) {
                if (str_starts_with($validated[$field], '+92')) {
                    $validated[$field] = '0' . substr($validated[$field], 3);
                }
            }

            // Update user
            $user->update(['phone' => $validated['phone']]);

            // Update or create employee profile
            if ($profile) {
                $profile->update([
                    'cnic' => $validated['cnic'],
                    'date_of_birth' => $validated['date_of_birth'],
                    'gender' => $validated['gender'],
                    'nationality' => $validated['nationality'],
                    'address' => $validated['address'],
                    'permanent_address' => $validated['permanent_address'],
                    'emergency_contact_name' => $validated['emergency_contact_name'],
                    'emergency_contact_phone' => $validated['emergency_contact_phone'],
                ]);
            } else {
                \App\Models\EmployeeProfile::create([
                    'user_id' => $user->id,
                    'cnic' => $validated['cnic'],
                    'date_of_birth' => $validated['date_of_birth'],
                    'gender' => $validated['gender'],
                    'nationality' => $validated['nationality'],
                    'address' => $validated['address'],
                    'permanent_address' => $validated['permanent_address'],
                    'emergency_contact_name' => $validated['emergency_contact_name'],
                    'emergency_contact_phone' => $validated['emergency_contact_phone'],
                    'department' => 'Management',
                    'position' => 'Project Manager'
                ]);
            }

            // Notify
            \App\Models\Notification::createNotification(
                $user->id,
                'Profile Updated',
                'Your personal information has been successfully updated.',
                'info',
                ['action' => 'profile_updated']
            );

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Profile updated successfully!'
                ]);
            }

            return back()->with('success', 'Profile updated successfully!');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage()
                ], 422);
            }
            return back()->with('error', 'Error updating profile: ' . $e->getMessage())->withInput();
        }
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
            
            if ($user->profile_photo) {
                $oldPhotoPath = public_path('uploads/profile_photos/' . $user->profile_photo);
                if (file_exists($oldPhotoPath)) {
                    unlink($oldPhotoPath);
                }
            }
            
            $user->update(['profile_photo' => $photoName]);
        }

        \App\Models\Notification::createNotification(
            $user->id,
            'Profile Photo Updated',
            'Your profile photo has been updated successfully.',
            'info',
            ['action' => 'photo_updated']
        );

        return back()->with('success', 'Profile photo updated successfully.');
    }
}
