<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceCorrection;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $manager = auth()->user();

        // Date range filter (default: current month)
        // Use separate Carbon instances to avoid mutation side effects
        $startDate    = $request->get('start_date', now()->copy()->startOfMonth()->format('Y-m-d'));
        $endDate      = $request->get('end_date', now()->copy()->format('Y-m-d'));
        $search       = trim($request->get('search', ''));
        $statusFilter = $request->get('status', '');

        // Ensure start is not after end
        if ($startDate > $endDate) {
            $startDate = $endDate;
        }

        // Get all team member IDs from projects managed by this manager
        $teamMemberIds = \App\Models\ProjectTeamMember::whereHas('project', function ($q) use ($manager) {
                $q->where('created_by', $manager->id);
            })
            ->pluck('user_id')
            ->unique()
            ->values();

        // If manager has no team, show only their own record
        if ($teamMemberIds->isEmpty()) {
            $teamMemberIds = collect([$manager->id]);
        }

        // Query attendances for team members
        $query = Attendance::with(['user', 'user.employeeProfile'])
            ->whereIn('user_id', $teamMemberIds)
            ->whereBetween('date', [$startDate, $endDate]);

        // Search by name or employee ID
        if ($search !== '') {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('employeeProfile', function ($eq) use ($search) {
                      $eq->where('employee_id', 'like', "%{$search}%");
                  });
            });
        }

        // Status filter: derive status from check_in / is_late logic
        if ($statusFilter === 'present') {
            $query->whereNotNull('check_in')->whereTime('check_in', '<=', '09:15:00');
        } elseif ($statusFilter === 'late') {
            $query->whereNotNull('check_in')->whereTime('check_in', '>', '09:15:00');
        } elseif ($statusFilter === 'absent') {
            $query->whereNull('check_in');
        } elseif ($statusFilter === 'leave') {
            // Show records where user has an approved leave covering that date
            $onLeaveUserIds = \App\Models\LeaveRequest::where('status', 'approved')
                ->whereIn('user_id', $teamMemberIds)
                ->where('start_date', '<=', $endDate)
                ->where('end_date', '>=', $startDate)
                ->pluck('user_id')
                ->unique();
            $query->whereIn('user_id', $onLeaveUserIds);
        }

        $attendances = $query->orderBy('date', 'desc')->paginate(50)->appends($request->query());
        $totalCount  = $attendances->total();

        // Derive status on each record and add working_hours alias
        foreach ($attendances as $att) {
            if (is_null($att->check_in)) {
                $att->status = 'absent';
            } elseif ($att->is_late) {
                $att->status = 'late';
            } else {
                $att->status = 'present';
            }
            // Cast to float for number_format() compatibility
            $att->working_hours = (float) $att->total_hours;
        }

        // Today's summary stats across team
        $today = now()->toDateString();
        $todayRecords = Attendance::whereIn('user_id', $teamMemberIds)
            ->whereDate('date', $today)
            ->get();

        $presentCount = $todayRecords->filter(fn($r) => !is_null($r->check_in) && !$r->is_late)->count();
        $lateCount    = $todayRecords->filter(fn($r) => !is_null($r->check_in) && $r->is_late)->count();
        $absentCount  = $todayRecords->filter(fn($r) => is_null($r->check_in))->count();
        $onLeaveCount = 0; // Leave integration can be added later

        return view('Project_Manager.attendance', compact(
            'attendances',
            'totalCount',
            'presentCount',
            'lateCount',
            'absentCount',
            'onLeaveCount'
        ));
    }

    public function manualAttendance()
    {
        $corrections = AttendanceCorrection::where('user_id', auth()->id())
            ->orderBy('request_date', 'desc')
            ->paginate(15);
            
        return view('Project_Manager.manual-attendance', compact('corrections'));
    }

    public function storeCorrection(Request $request)
    {
        $request->validate([
            'date' => 'required|date|before_or_equal:today',
            'attendance_type' => 'required|string|in:missed_check_in,missed_check_out,missed_both',
            'check_in' => 'required',
            'check_out' => 'required|after:check_in',
            'reason' => 'required|string|max:500',
        ]);

        $user = auth()->user();
        
        // Find existing attendance for that date if any
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $request->date)
            ->first();

        $correction = AttendanceCorrection::create([
            'user_id' => $user->id,
            'attendance_id' => $attendance?->id,
            'request_date' => $request->date,
            'attendance_type' => $request->attendance_type,
            'original_check_in' => $attendance?->check_in,
            'requested_check_in' => Carbon::parse($request->date . ' ' . $request->check_in),
            'requested_check_out' => Carbon::parse($request->date . ' ' . $request->check_out),
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        // Notify HR users
        $hrUsers = User::where('role', 'hr')->get();
        foreach ($hrUsers as $hr) {
            Notification::notifyNewAttendanceCorrection($hr->id, $correction, $user);
        }

        return redirect()->back()->with('success', 'Attendance correction request submitted successfully.');
    }

    public function corrections()
    {
        return $this->manualAttendance();
    }

    public function data(Request $request)
    {
        $user = auth()->user();
        $date = $request->get('date', today()->format('Y-m-d'));

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $date)
            ->first();

        $attendanceRecords = $attendance ? [[
            'id'          => $attendance->id,
            'user'        => [
                'name'              => $user->name,
                'profile_photo_url' => $user->profile_photo_url,
                'employee_profile'  => $user->employeeProfile ? [
                    'employee_id' => $user->employeeProfile->employee_id,
                    'department'  => $user->employeeProfile->department,
                ] : null,
            ],
            'check_in'           => $attendance->check_in ? $attendance->check_in->timezone('Asia/Karachi')->format('Y-m-d H:i:s') : null,
            'check_out'          => $attendance->check_out ? $attendance->check_out->timezone('Asia/Karachi')->format('Y-m-d H:i:s') : null,
            'check_in_formatted' => $attendance->check_in ? $attendance->check_in->timezone('Asia/Karachi')->format('h:i A') : null,
            'check_out_formatted'=> $attendance->check_out ? $attendance->check_out->timezone('Asia/Karachi')->format('h:i A') : null,
            'is_late'            => $attendance->is_late,
            'total_hours'        => ($attendance->check_in && $attendance->check_out)
                                    ? $attendance->check_in->timezone('Asia/Karachi')->diffInHours($attendance->check_out->timezone('Asia/Karachi')) : null,
        ]] : [];

        $monthlyRecords = Attendance::where('user_id', $user->id)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->get();

        return response()->json([
            'success'    => true,
            'attendance' => $attendanceRecords,
            'stats'      => [
                'present' => $monthlyRecords->whereNotNull('check_in')->count(),
                'late'    => $monthlyRecords->filter(fn($r) => $r->is_late)->count(),
                'leave'   => 0,
                'absent'  => now()->day - $monthlyRecords->whereNotNull('check_in')->count(),
            ],
        ]);
    }

    public function calendar()
    {
        return view('Project_Manager.attendance');
    }

    public function checkOut(Request $request)
    {
        return response()->json(['success' => true]);
    }
}
