<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceCorrection;
use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $managedProjectIds = $this->getManagedProjectIds($user->id);
        
        // Get team members for the manager
        $teamMembers = User::where('role', 'employee')
            ->whereHas('projects', function ($q) use ($managedProjectIds) {
                $q->whereIn('project_id', $managedProjectIds);
            })
            ->pluck('id');
        
        // Date filtering
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        // Search functionality
        $search = $request->get('search');
        
        // Base query
        $query = Attendance::with(['user.employeeProfile'])
            ->whereIn('user_id', $teamMembers)
            ->whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', $endDate);
        
        // Apply search
        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        // Get attendance records
        $attendances = $query->orderBy('date', 'desc')
            ->orderBy('check_in', 'desc')
            ->paginate(50);
        
        // Get statistics
        $statistics = $this->getAttendanceStatistics($teamMembers, $startDate, $endDate);
        
        // Get team members for filters
        $members = User::whereIn('id', $teamMembers)
            ->with('employeeProfile')
            ->orderBy('name')
            ->get();
        
        return view('Project_Manager.attendance', compact(
            'attendances',
            'statistics',
            'members',
            'startDate',
            'endDate',
            'search'
        ));
    }
    
    private function getManagedProjectIds($userId)
    {
        return Project::where('created_by', $userId)
            ->orWhereHas('teamMembers', function ($q) use ($userId) {
                $q->where('project_team_members.user_id', $userId)
                    ->where('project_team_members.role', 'manager');
            })
            ->pluck('id');
    }
    
    private function getAttendanceStatistics($teamMembers, $startDate, $endDate)
    {
        $stats = Attendance::whereIn('user_id', $teamMembers)
            ->whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', $endDate)
            ->selectRaw('
                COUNT(*) as total_days,
                SUM(CASE WHEN check_in IS NOT NULL THEN 1 ELSE 0 END) as present_days,
                SUM(CASE WHEN check_in IS NOT NULL AND TIME(check_in) > "09:15:00" THEN 1 ELSE 0 END) as late_days,
                SUM(CASE WHEN check_in IS NULL THEN 1 ELSE 0 END) as absent_days,
                AVG(TIMESTAMPDIFF(HOUR, check_in, check_out)) as avg_hours,
                SUM(TIMESTAMPDIFF(HOUR, check_in, check_out)) as total_hours
            ')
            ->first();
        
        $attendanceRate = $stats->total_days > 0 
            ? round(($stats->present_days / $stats->total_days) * 100, 1) 
            : 0;
        
        return [
            'total_days' => $stats->total_days ?? 0,
            'present_days' => $stats->present_days ?? 0,
            'late_days' => $stats->late_days ?? 0,
            'absent_days' => $stats->absent_days ?? 0,
            'avg_hours' => round($stats->avg_hours ?? 0, 1),
            'total_hours' => round($stats->total_hours ?? 0, 1),
            'attendance_rate' => $attendanceRate
        ];
    }

    public function markAttendance()
    {
        $user = Auth::user();
        $managedProjectIds = $this->getManagedProjectIds($user->id);
        
        $employees = User::where('role', 'employee')
            ->whereHas('projects', function ($q) use ($managedProjectIds) {
                $q->whereIn('project_id', $managedProjectIds);
            })
            ->with('employeeProfile')
            ->orderBy('name')
            ->get();
            
        return view('Project_Manager.markattendance', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date|before_or_equal:today',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after:check_in',
            'status' => 'required|in:present,absent,late,half_day,leave'
        ]);
        
        $user = Auth::user();
        $managedProjectIds = $this->getManagedProjectIds($user->id);
        
        // Verify the employee is under manager's supervision
        $isManaged = User::where('id', $request->user_id)
            ->whereHas('projects', function ($q) use ($managedProjectIds) {
                $q->whereIn('project_id', $managedProjectIds);
            })
            ->exists();
            
        if (!$isManaged) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to mark attendance for this employee.'
            ], 403);
        }
        
        // Check if attendance already exists for this date and user
        $existing = Attendance::where('user_id', $request->user_id)
            ->whereDate('date', $request->date)
            ->first();
            
        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Attendance already exists for this date.'
            ], 422);
        }
        
        // Create attendance record
        $attendance = Attendance::create([
            'user_id' => $request->user_id,
            'date' => $request->date,
            'check_in' => $request->check_in ? Carbon::createFromFormat('H:i', $request->check_in) : null,
            'check_out' => $request->check_out ? Carbon::createFromFormat('H:i', $request->check_out) : null,
            'status' => $request->status,
            'marked_by' => $user->id,
            'notes' => $request->notes
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Attendance marked successfully',
            'attendance' => $attendance->load('user.employeeProfile')
        ]);
    }

    public function corrections()
    {
        $user = Auth::user();
        $managedProjectIds = $this->getManagedProjectIds($user->id);
        
        $teamMembers = User::where('role', 'employee')
            ->whereHas('projects', function ($q) use ($managedProjectIds) {
                $q->whereIn('project_id', $managedProjectIds);
            })
            ->pluck('id');
        
        $corrections = AttendanceCorrection::with(['user.employeeProfile', 'attendance'])
            ->whereIn('user_id', $teamMembers)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('Project_Manager.attendance_corrections', compact('corrections'));
    }
    
    public function approveCorrection(AttendanceCorrection $correction)
    {
        $user = Auth::user();
        $managedProjectIds = $this->getManagedProjectIds($user->id);
        
        // Verify authorization
        $isAuthorized = User::where('id', $correction->user_id)
            ->whereHas('projects', function ($q) use ($managedProjectIds) {
                $q->whereIn('project_id', $managedProjectIds);
            })
            ->exists();
            
        if (!$isAuthorized) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized action'
            ], 403);
        }
        
        // Update attendance record
        if ($correction->attendance) {
            $correction->attendance->update([
                'check_in' => $correction->requested_check_in,
                'check_out' => $correction->requested_check_out,
                'status' => $correction->requested_status
            ]);
        }
        
        // Update correction status
        $correction->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now()
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Correction approved successfully'
        ]);
    }
    
    public function rejectCorrection(AttendanceCorrection $correction, Request $request)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);
        
        $user = Auth::user();
        $managedProjectIds = $this->getManagedProjectIds($user->id);
        
        // Verify authorization
        $isAuthorized = User::where('id', $correction->user_id)
            ->whereHas('projects', function ($q) use ($managedProjectIds) {
                $q->whereIn('project_id', $managedProjectIds);
            })
            ->exists();
            
        if (!$isAuthorized) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized action'
            ], 403);
        }
        
        // Update correction status
        $correction->update([
            'status' => 'rejected',
            'rejected_by' => $user->id,
            'rejected_at' => now(),
            'rejection_reason' => $request->rejection_reason
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Correction rejected successfully'
        ]);
    }

    public function calendar()
    {
        $user = Auth::user();
        $managedProjectIds = $this->getManagedProjectIds($user->id);
        
        $teamMembers = User::where('role', 'employee')
            ->whereHas('projects', function ($q) use ($managedProjectIds) {
                $q->whereIn('project_id', $managedProjectIds);
            })
            ->with('employeeProfile')
            ->orderBy('name')
            ->get();
            
        return view('Project_Manager.attendance_calendar', compact('teamMembers'));
    }
    
    public function getCalendarData(Request $request)
    {
        $user = Auth::user();
        $managedProjectIds = $this->getManagedProjectIds($user->id);
        
        $teamMembers = User::where('role', 'employee')
            ->whereHas('projects', function ($q) use ($managedProjectIds) {
                $q->whereIn('project_id', $managedProjectIds);
            })
            ->pluck('id');
        
        $date = $request->get('date', now()->format('Y-m'));
        $startDate = Carbon::createFromFormat('Y-m', $date)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        
        $attendances = Attendance::with(['user.employeeProfile'])
            ->whereIn('user_id', $teamMembers)
            ->whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', $endDate)
            ->get();
            
        return response()->json([
            'success' => true,
            'data' => $attendances
        ]);
    }

    public function checkOut(Request $request)
    {
        $request->validate([
            'attendance_id' => 'required|exists:attendance,id'
        ]);
        
        $user = Auth::user();
        $attendance = Attendance::findOrFail($request->attendance_id);
        
        $managedProjectIds = $this->getManagedProjectIds($user->id);
        
        // Verify authorization
        $isAuthorized = User::where('id', $attendance->user_id)
            ->whereHas('projects', function ($q) use ($managedProjectIds) {
                $q->whereIn('project_id', $managedProjectIds);
            })
            ->exists();
            
        if (!$isAuthorized) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized action'
            ], 403);
        }
        
        $attendance->update([
            'check_out' => now(),
            'status' => 'present'
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Check out recorded successfully',
            'attendance' => $attendance->fresh()
        ]);
    }
    
    public function export(Request $request)
    {
        $user = Auth::user();
        $managedProjectIds = $this->getManagedProjectIds($user->id);
        
        $teamMembers = User::where('role', 'employee')
            ->whereHas('projects', function ($q) use ($managedProjectIds) {
                $q->whereIn('project_id', $managedProjectIds);
            })
            ->pluck('id');
        
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        $attendances = Attendance::with(['user.employeeProfile'])
            ->whereIn('user_id', $teamMembers)
            ->whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', $endDate)
            ->orderBy('date')
            ->orderBy('user_id')
            ->get();
        
        $csvData = [];
        $csvData[] = ['Date', 'Employee Name', 'Employee ID', 'Department', 'Check In', 'Check Out', 'Hours', 'Status'];
        
        foreach ($attendances as $attendance) {
            $hours = $attendance->check_in && $attendance->check_out 
                ? $attendance->check_in->diffInHours($attendance->check_out) 
                : 0;
                
            $csvData[] = [
                $attendance->date->format('Y-m-d'),
                $attendance->user->name,
                $attendance->user->employeeProfile->employee_id ?? 'N/A',
                $attendance->user->employeeProfile->department ?? 'N/A',
                $attendance->check_in?->format('H:i'),
                $attendance->check_out?->format('H:i'),
                $hours . ' hrs',
                ucfirst($attendance->status)
            ];
        }
        
        $filename = "attendance_report_{$startDate}_to_{$endDate}.csv";
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        
        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}
