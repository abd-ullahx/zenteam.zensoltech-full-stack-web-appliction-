<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\AttendanceCorrection;
use App\Models\AuditLog;
use App\Models\User;
use App\Models\JobApplication;
use App\Models\SystemSetting;
use App\Models\Notification;
use App\Exports\ReportsExport;
use App\Mail\PolicyUpdatedMail;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_projects' => \App\Models\Project::count(),
            'pending_approvals' => LeaveRequest::where('status', 'pending')->count() + AttendanceCorrection::where('status', 'pending')->count(),
            'active_employees' => User::whereIn('role', ['employee', 'manager', 'hr'])->where('status', 'active')->count(),
            'total_candidates' => JobApplication::count(),
            'new_leaves' => LeaveRequest::where('status', 'pending')->count(),
        ];
        

            
        // Recent User Registrations
        $recentUsers = User::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Attendance Trends (Last 5 days)
        $attendanceTrends = [];
        for ($i = 4; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dayName = $date->format('D');
            
            $presentCount = Attendance::whereDate('date', $date)->count();
            $totalCount = User::where('role', 'employee')->where('status', 'active')->count();
            $absentCount = max(0, $totalCount - $presentCount);
            
            $attendanceTrends[] = [
                'day' => $dayName,
                'present' => $presentCount,
                'absent' => $absentCount,
                'present_percent' => $totalCount > 0 ? ($presentCount / $totalCount) * 100 : 0,
                'absent_percent' => $totalCount > 0 ? ($absentCount / $totalCount) * 100 : 0,
            ];
        }

        return view('Admin.dashboard', compact('stats', 'recentUsers', 'attendanceTrends'));
    }

    public function candidates(Request $request)
    {
        $query = JobApplication::with(['candidate', 'jobPosition']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('candidate', function($sq) use ($search) {
                    $sq->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                })->orWhereHas('jobPosition', function($sq) use ($search) {
                    $sq->where('title', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('status')) {
            // 'approved' on frontend covers both 'selected' and 'offer_accepted' DB statuses
            if ($request->status === 'approved') {
                $query->whereIn('status', ['selected', 'offer_accepted']);
            } else {
                $query->where('status', $request->status);
            }
        }

        $applications = $query->latest()->paginate(5)->withQueryString();

        return view('Admin.condidates', compact('applications'));
    }

    public function showCandidateProfile($id)
    {
        $application = JobApplication::with(['candidate.candidateProfile', 'jobPosition', 'interviews'])->findOrFail($id);
        return view('Admin.candidate_profile', compact('application'));
    }

    private function handleFileResponse($filePath)
    {
        if (!$filePath) {
            return redirect()->back()->with('error', 'File not found.');
        }

        $fullPath = storage_path('app/public/' . $filePath);

        if (!file_exists($fullPath)) {
            return redirect()->back()->with('error', 'File does not exist on server.');
        }

        $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));

        if ($extension === 'pdf') {
            return response()->file($fullPath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . basename($fullPath) . '"'
            ]);
        }

        return response()->download($fullPath);
    }

    public function viewResume($id)
    {
        $application = JobApplication::findOrFail($id);
        return $this->handleFileResponse($application->resume_path);
    }

    public function viewDocument($id)
    {
        $application = JobApplication::findOrFail($id);
        return $this->handleFileResponse($application->additional_documents_path);
    }

    public function approveCandidate(Request $request, $id)
    {
        $application = JobApplication::with(['candidate', 'jobPosition'])->findOrFail($id);
        
        DB::transaction(function() use ($application) {
            // Update application status to selected (hired)
            $application->update(['status' => 'selected']);
            
            // Update user role to employee
            $user = $application->candidate;
            $user->update(['role' => 'employee']);
            
            // Create employee profile
            EmployeeProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'department' => $application->jobPosition->department ?? 'General',
                    'position' => $application->jobPosition->title ?? 'Employee',
                    'hire_date' => now(),
                    'gender' => $user->candidateProfile->gender ?? 'Other',
                    'employee_id' => EmployeeProfile::generateEmployeeId($user->candidateProfile->gender ?? 'Male'),
                ]
            );
        });

        return redirect()->back()->with('success', 'Candidate hired successfully! Employee profile created.');
    }

    public function rejectCandidate(Request $request, $id)
    {
        $application = JobApplication::findOrFail($id);
        $application->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Candidate rejected successfully.');
    }

    public function approval(Request $request)
    {
        $search = $request->input('search');

        $leaveQuery = LeaveRequest::with(['user', 'leaveType'])->where('status', 'pending');
        $attendanceQuery = AttendanceCorrection::with('user')->where('status', 'pending');

        $leaveHistoryQuery = LeaveRequest::with(['user', 'leaveType'])->whereIn('status', ['approved', 'rejected']);
        $attendanceHistoryQuery = AttendanceCorrection::with('user')->whereIn('status', ['approved', 'rejected']);

        if ($search) {
            $leaveQuery->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
            $attendanceQuery->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
            $leaveHistoryQuery->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
            $attendanceHistoryQuery->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $leaveRequests = $leaveQuery->paginate(5, ['*'], 'leaves_page')->withQueryString();
        $attendanceCorrections = $attendanceQuery->paginate(5, ['*'], 'attendance_page')->withQueryString();

        $leaveHistory = $leaveHistoryQuery->latest()->paginate(5, ['*'], 'leave_history_page')->withQueryString();
        $attendanceHistory = $attendanceHistoryQuery->latest()->paginate(5, ['*'], 'attendance_history_page')->withQueryString();
        
        return view('Admin.approval', compact('leaveRequests', 'attendanceCorrections', 'leaveHistory', 'attendanceHistory'));
    }

    public function approveLeave($id)
    {
        $leave = LeaveRequest::findOrFail($id);
        $leave->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Leave request approved.');
    }

    public function rejectLeave($id)
    {
        $leave = LeaveRequest::findOrFail($id);
        $leave->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Leave request rejected.');
    }

    public function approveAttendance($id)
    {
        $attendance = AttendanceCorrection::findOrFail($id);
        $attendance->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Attendance correction approved.');
    }

    public function rejectAttendance($id)
    {
        $attendance = AttendanceCorrection::findOrFail($id);
        $attendance->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Attendance correction rejected.');
    }

    public function attendance(Request $request)
    {
        $query = Attendance::with('user');

        if ($request->filled('search')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        if ($request->filled('status')) {
            if ($request->status === 'present') {
                $query->whereNotNull('check_in')->whereTime('check_in', '<=', '09:15:00');
            } elseif ($request->status === 'late') {
                $query->whereNotNull('check_in')->whereTime('check_in', '>', '09:15:00');
            } elseif ($request->status === 'absent') {
                $query->whereNull('check_in');
            }
        }

        $attendances = $query->orderBy('date', 'desc')->paginate(10)->withQueryString();

        return view('Admin.attendance', compact('attendances'));
    }





    public function reports()
    {
        // Auto-mark absents for today if it's after 10:00 AM
        if (now()->hour >= 10) {
            \Illuminate\Support\Facades\Artisan::call('attendance:process-daily');
        }

        // 1. Attendance Statistics (Current Month)
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        
        $attendanceStats = [
            'present' => Attendance::whereBetween('date', [$monthStart, $monthEnd])->whereNotNull('check_in')->whereTime('check_in', '<=', '09:15:00')->count(),
            'late' => Attendance::whereBetween('date', [$monthStart, $monthEnd])->whereNotNull('check_in')->whereTime('check_in', '>', '09:15:00')->count(),
            'absent' => Attendance::whereBetween('date', [$monthStart, $monthEnd])->whereNull('check_in')->count(),
        ];

        // 2. Leave Statistics
        $leaveStats = [
            'approved' => LeaveRequest::where('status', 'approved')->count(),
            'pending' => LeaveRequest::where('status', 'pending')->count(),
            'rejected' => LeaveRequest::where('status', 'rejected')->count(),
        ];

        // 3. Candidate Statistics
        $candidateStats = [
            'hired' => JobApplication::whereIn('status', ['selected', 'offer_accepted'])->count(),
            'rejected' => JobApplication::where('status', 'rejected')->count(),
            'pending' => JobApplication::whereIn('status', ['submitted', 'under_review', 'shortlisted', 'interview_scheduled', 'offered'])->count(),
        ];

        // 4. Department Distribution
        $departmentStats = \App\Models\Department::withCount('employeeProfiles')->get()->mapWithKeys(function($dept) {
            return [$dept->department_name => $dept->employee_profiles_count];
        })->toArray();

        // 5. Summary Stats for Cards
        $totalEmployees = User::whereIn('role', ['employee', 'manager', 'hr'])->count();
        $totalDepartments = \App\Models\Department::count();
        
        // Calculate Avg Attendance
        $avgAttendance = 0;
        $totalAttendanceRecords = Attendance::whereBetween('date', [$monthStart, $monthEnd])->count();
        if ($totalAttendanceRecords > 0) {
            $presentCount = Attendance::whereBetween('date', [$monthStart, $monthEnd])->whereNotNull('check_in')->count();
            $avgAttendance = round(($presentCount / $totalAttendanceRecords) * 100);
        }

        // Calculate Total Leave Days Used
        $totalLeaveDays = LeaveRequest::where('status', 'approved')->sum('days_requested');

        return view('Admin.reports', compact(
            'attendanceStats', 
            'leaveStats', 
            'candidateStats', 
            'departmentStats',
            'totalEmployees',
            'totalDepartments',
            'avgAttendance',
            'totalLeaveDays'
        ));
    }

    public function exportReport()
    {
        return Excel::download(new ReportsExport, 'ZenTeams_Report_' . now()->format('Y-m-d') . '.xlsx');
    }

    public function setting()
    {
        $settings = SystemSetting::pluck('value', 'key')->toArray();
        return view('Admin.setting', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $action = $request->input('action', 'save');
        $data = $request->except(['_token', '_method', 'action']);
        
        // Handle working days specially if it's an array
        if ($request->has('working_days')) {
            $data['working_days'] = implode(',', $request->working_days);
        } else {
            $data['working_days'] = '';
        }

        $changes = [];
        
        foreach ($data as $key => $value) {
            $oldValue = SystemSetting::get($key);
            if ($oldValue != $value) {
                SystemSetting::set($key, $value);
                // Only include important changes in the notification
                if (in_array($key, ['org_name', 'shift_start', 'shift_end', 'working_days', 'office_radius', 'address'])) {
                    $changes[$key] = $value;
                }
            }
        }

        if ($action === 'notify') {
            $shiftStart = SystemSetting::get('shift_start', '09:15');
            $shiftEnd = SystemSetting::get('shift_end', '18:00');
            $workingDays = SystemSetting::get('working_days', 'Mon,Tue,Wed,Thu,Fri,Sat');
            
            $summaryText = "Shift starts at {$shiftStart}, ends at {$shiftEnd} on days: {$workingDays}.";

            if (!empty($changes)) {
                $changeLabels = [
                    'org_name'     => 'Organization Name',
                    'shift_start'  => 'Shift Start Time',
                    'shift_end'    => 'Shift End Time',
                    'working_days' => 'Working Days',
                    'address'      => 'Office Address',
                ];
                $summaryText = collect($changes)
                    ->map(function($v, $k) use ($changeLabels) {
                        return ($changeLabels[$k] ?? ucfirst(str_replace('_', ' ', $k))) . ' updated to: ' . $v;
                    })
                    ->implode(' | ');
            }

            // Notify all active staff via the project's custom Notification model
            $users = User::whereIn('role', ['employee', 'manager', 'hr'])
                         ->where('status', 'active')
                         ->get();

            $adminName = Auth::user()->name;

            foreach ($users as $user) {
                // In-app notification
                Notification::createNotification(
                    $user->id,
                    '📢 System Policy Notification',
                    "Admin ({$adminName}) has broadcasted current company policies: {$summaryText}",
                    'warning'
                );

                // Email notification — silent fail to prevent page crash
                try {
                    Mail::to($user->email)->send(
                        new PolicyUpdatedMail(
                            $user->name,
                            $adminName,
                            !empty($changes) ? $changes : [
                                'shift_start' => $shiftStart,
                                'shift_end' => $shiftEnd,
                                'working_days' => $workingDays
                            ]
                        )
                    );
                } catch (\Exception $e) {
                    Log::warning('Policy update email failed for user ' . $user->id . ': ' . $e->getMessage());
                }
            }
            
            return redirect()->back()->with('success', 'System settings broadcasted successfully. Staff have been notified.');
        }

        return redirect()->back()->with('success', 'System settings saved successfully.');
    }




}