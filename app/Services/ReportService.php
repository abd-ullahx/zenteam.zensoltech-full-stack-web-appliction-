<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Models\Task;
use App\Models\Project;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AttendanceExport;
use App\Exports\LeaveExport;

class ReportService
{
    public function generateAttendanceReport($filters)
    {
        $query = Attendance::with('user.employeeProfile');

        if (isset($filters['start_date'])) {
            $query->whereDate('created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->whereDate('created_at', '<=', $filters['end_date']);
        }

        if (isset($filters['department'])) {
            $query->whereHas('user.employeeProfile', function($q) use ($filters) {
                $q->where('department', $filters['department']);
            });
        }

        if (isset($filters['employee_id'])) {
            $query->where('user_id', $filters['employee_id']);
        }

        $attendances = $query->orderBy('created_at', 'desc')->get();

        return $this->processAttendanceData($attendances);
    }

    public function generateLeaveReport($filters)
    {
        $query = LeaveRequest::with('user.employeeProfile', 'leaveType');

        if (isset($filters['start_date'])) {
            $query->whereDate('start_date', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->whereDate('end_date', '<=', $filters['end_date']);
        }

        if (isset($filters['department'])) {
            $query->whereHas('user.employeeProfile', function($q) use ($filters) {
                $q->where('department', $filters['department']);
            });
        }

        $leaveRequests = $query->orderBy('created_at', 'desc')->get();

        return $this->processLeaveData($leaveRequests);
    }

    public function generatePerformanceReport($filters)
    {
        $query = Task::with('assignedUser.employeeProfile', 'project');

        if (isset($filters['start_date'])) {
            $query->whereDate('created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->whereDate('created_at', '<=', $filters['end_date']);
        }

        if (isset($filters['department'])) {
            $query->whereHas('assignedUser.employeeProfile', function($q) use ($filters) {
                $q->where('department', $filters['department']);
            });
        }

        $tasks = $query->orderBy('created_at', 'desc')->get();

        return $this->processPerformanceData($tasks);
    }

    private function processAttendanceData($attendances)
    {
        $data = [];
        $summary = [
            'total_employees' => $attendances->pluck('user_id')->unique()->count(),
            'total_days' => $attendances->count(),
            'present_days' => $attendances->whereNotNull('check_in_time')->count(),
            'absent_days' => $attendances->whereNull('check_in_time')->count(),
            'late_arrivals' => 0,
            'total_hours' => 0,
        ];

        foreach ($attendances as $attendance) {
            $totalHours = 0;
            if ($attendance->check_in_time && $attendance->check_out_time) {
                $totalHours = $attendance->check_in_time->diffInHours($attendance->check_out_time);
                $summary['total_hours'] += $totalHours;
            }

            if ($attendance->check_in_time && $attendance->check_in_time->format('H:i') > '09:15') {
                $summary['late_arrivals']++;
            }

            $data[] = [
                'employee_name' => $attendance->user->name,
                'employee_id' => $attendance->user->employeeProfile->employee_id ?? 'N/A',
                'department' => $attendance->user->employeeProfile->department ?? 'N/A',
                'date' => $attendance->created_at->format('Y-m-d'),
                'check_in' => $attendance->check_in_time ? $attendance->check_in_time->format('H:i') : 'N/A',
                'check_out' => $attendance->check_out_time ? $attendance->check_out_time->format('H:i') : 'N/A',
                'total_hours' => $totalHours,
                'attendance_type' => $attendance->attendance_type ?? 'on-site',
                'is_late' => $attendance->check_in_time && $attendance->check_in_time->format('H:i') > '09:15',
            ];
        }

        $summary['avg_hours_per_day'] = $summary['present_days'] > 0 ? 
            round($summary['total_hours'] / $summary['present_days'], 2) : 0;
        $summary['attendance_rate'] = $summary['total_days'] > 0 ? 
            round(($summary['present_days'] / $summary['total_days']) * 100, 2) : 0;

        return [
            'data' => $data,
            'summary' => $summary,
        ];
    }

    private function processLeaveData($leaveRequests)
    {
        $data = [];
        $summary = [
            'total_requests' => $leaveRequests->count(),
            'approved_requests' => $leaveRequests->where('status', 'approved')->count(),
            'rejected_requests' => $leaveRequests->where('status', 'rejected')->count(),
            'pending_requests' => $leaveRequests->where('status', 'pending')->count(),
            'total_leave_days' => $leaveRequests->where('status', 'approved')->sum('requested_days'),
        ];

        foreach ($leaveRequests as $leave) {
            $data[] = [
                'employee_name' => $leave->user->name,
                'employee_id' => $leave->user->employeeProfile->employee_id ?? 'N/A',
                'department' => $leave->user->employeeProfile->department ?? 'N/A',
                'leave_type' => $leave->leaveType->name,
                'start_date' => $leave->start_date->format('Y-m-d'),
                'end_date' => $leave->end_date->format('Y-m-d'),
                'days_requested' => $leave->days_requested,
                'reason' => $leave->reason,
                'status' => $leave->status,
                'applied_on' => $leave->created_at->format('Y-m-d'),
            ];
        }

        return [
            'data' => $data,
            'summary' => $summary,
        ];
    }

    private function processPerformanceData($tasks)
    {
        $data = [];
        $summary = [
            'total_tasks' => $tasks->count(),
            'completed_tasks' => $tasks->where('status', 'completed')->count(),
            'in_progress_tasks' => $tasks->where('status', 'in_progress')->count(),
            'pending_tasks' => $tasks->where('status', 'pending')->count(),
            'overdue_tasks' => $tasks->where('deadline', '<', today())->where('status', '!=', 'completed')->count(),
        ];

        foreach ($tasks as $task) {
            $completionTime = null;
            if ($task->status === 'completed' && $task->completed_at) {
                $completionTime = $task->created_at->diffInDays($task->completed_at);
            }

            $data[] = [
                'task_title' => $task->title,
                'project_name' => $task->project->name,
                'assigned_to' => $task->assignedUser->name ?? 'Unassigned',
                'employee_id' => $task->assignedUser->employeeProfile->employee_id ?? 'N/A',
                'department' => $task->assignedUser->employeeProfile->department ?? 'N/A',
                'status' => $task->status,
                'priority' => $task->priority,
                'deadline' => $task->deadline->format('Y-m-d'),
                'created_date' => $task->created_at->format('Y-m-d'),
                'completed_date' => $task->completed_at ? $task->completed_at->format('Y-m-d') : 'N/A',
                'completion_time_days' => $completionTime,
                'estimated_hours' => $task->estimated_hours ?? 'N/A',
                'actual_hours' => $task->actual_hours ?? 'N/A',
                'is_overdue' => $task->deadline < today() && $task->status !== 'completed',
            ];
        }

        $summary['completion_rate'] = $summary['total_tasks'] > 0 ? 
            round(($summary['completed_tasks'] / $summary['total_tasks']) * 100, 2) : 0;
        $summary['avg_completion_time'] = $tasks->where('status', 'completed')
            ->avg(function($task) {
                return $task->created_at->diffInDays($task->completed_at);
            }) ?? 0;

        return [
            'data' => $data,
            'summary' => $summary,
        ];
    }

    public function exportAttendanceCSV($data)
    {
        $filename = 'attendance_report_' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, [
                'Employee Name',
                'Employee ID',
                'Department',
                'Date',
                'Check In',
                'Check Out',
                'Total Hours',
                'Attendance Type',
                'Is Late',
            ]);

            // Data rows
            foreach ($data['data'] as $row) {
                fputcsv($file, [
                    $row['employee_name'],
                    $row['employee_id'],
                    $row['department'],
                    $row['date'],
                    $row['check_in'],
                    $row['check_out'],
                    $row['total_hours'],
                    $row['attendance_type'],
                    $row['is_late'] ? 'Yes' : 'No',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportLeaveCSV($data)
    {
        $filename = 'leave_report_' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, [
                'Employee Name',
                'Employee ID',
                'Department',
                'Leave Type',
                'Start Date',
                'End Date',
                'Requested Days',
                'Reason',
                'Status',
                'Applied On',
            ]);

            // Data rows
            foreach ($data['data'] as $row) {
                fputcsv($file, [
                    $row['employee_name'],
                    $row['employee_id'],
                    $row['department'],
                    $row['leave_type'],
                    $row['start_date'],
                    $row['end_date'],
                    $row['requested_days'],
                    $row['reason'],
                    ucfirst($row['status']),
                    $row['applied_on'],
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPerformanceCSV($data)
    {
        $filename = 'performance_report_' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, [
                'Task Title',
                'Project Name',
                'Assigned To',
                'Employee ID',
                'Department',
                'Status',
                'Priority',
                'Deadline',
                'Created Date',
                'Completed Date',
                'Completion Time (Days)',
                'Estimated Hours',
                'Actual Hours',
                'Is Overdue',
            ]);

            // Data rows
            foreach ($data['data'] as $row) {
                fputcsv($file, [
                    $row['task_title'],
                    $row['project_name'],
                    $row['assigned_to'],
                    $row['employee_id'],
                    $row['department'],
                    ucfirst($row['status']),
                    ucfirst($row['priority']),
                    $row['deadline'],
                    $row['created_date'],
                    $row['completed_date'],
                    $row['completion_time_days'] ?? 'N/A',
                    $row['estimated_hours'],
                    $row['actual_hours'],
                    $row['is_overdue'] ? 'Yes' : 'No',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
