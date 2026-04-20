<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Attendance;
use App\Models\AttendanceCorrection;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    public function logAttendanceCorrection(Attendance $attendance, AttendanceCorrection $correction)
    {
        return AuditLog::log(
            $correction->user_id,
            'corrected',
            'Attendance',
            $attendance->id,
            "Attendance correction requested for {$attendance->created_at->format('Y-m-d')}",
            [
                'original_check_in' => $attendance->check_in_time,
                'original_check_out' => $attendance->check_out_time,
                'original_type' => $attendance->attendance_type,
            ],
            [
                'requested_check_in' => $correction->requested_check_in,
                'requested_check_out' => $correction->requested_check_out,
                'correction_reason' => $correction->reason,
            ]
        );
    }

    public function logCorrectionApproval(AttendanceCorrection $correction)
    {
        return AuditLog::log(
            $correction->approved_by,
            'approved',
            'AttendanceCorrection',
            $correction->id,
            "Approved attendance correction for {$correction->attendance->created_at->format('Y-m-d')}",
            [
                'status' => 'pending',
            ],
            [
                'status' => 'approved',
                'approved_at' => now(),
                'approval_notes' => $correction->approval_notes,
            ]
        );
    }

    public function logCorrectionRejection(AttendanceCorrection $correction, $reason)
    {
        return AuditLog::log(
            $correction->rejected_by,
            'rejected',
            'AttendanceCorrection',
            $correction->id,
            "Rejected attendance correction for {$correction->attendance->created_at->format('Y-m-d')}",
            [
                'status' => 'pending',
            ],
            [
                'status' => 'rejected',
                'rejected_at' => now(),
                'rejection_reason' => $reason,
            ]
        );
    }

    public function logAttendanceUpdate(Attendance $attendance, $oldValues, $newValues)
    {
        return AuditLog::log(
            Auth::id(),
            'updated',
            'Attendance',
            $attendance->id,
            "Updated attendance record for {$attendance->created_at->format('Y-m-d')}",
            $oldValues,
            $newValues
        );
    }

    public function logLeaveApproval(LeaveRequest $leaveRequest)
    {
        return AuditLog::log(
            $leaveRequest->approved_by,
            'approved',
            'LeaveRequest',
            $leaveRequest->id,
            "Approved leave request for {$leaveRequest->user->name} ({$leaveRequest->start_date->format('Y-m-d')} to {$leaveRequest->end_date->format('Y-m-d')})",
            [
                'status' => 'pending',
            ],
            [
                'status' => 'approved',
                'approved_at' => now(),
                'approval_notes' => $leaveRequest->approval_notes,
            ]
        );
    }

    public function logLeaveRejection(LeaveRequest $leaveRequest)
    {
        return AuditLog::log(
            $leaveRequest->rejected_by,
            'rejected',
            'LeaveRequest',
            $leaveRequest->id,
            "Rejected leave request for {$leaveRequest->user->name} ({$leaveRequest->start_date->format('Y-m-d')} to {$leaveRequest->end_date->format('Y-m-d')}) - {$leaveRequest->rejection_reason}",
            [
                'status' => 'pending',
            ],
            [
                'status' => 'rejected',
                'rejected_at' => now(),
                'rejection_reason' => $leaveRequest->rejection_reason,
            ]
        );
    }

    public function logUserLogin(User $user)
    {
        return AuditLog::log(
            $user->id,
            'login',
            'User',
            $user->id,
            "User {$user->name} logged in from " . request()->ip(),
            null,
            [
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'login_time' => now(),
            ]
        );
    }

    public function logUserLogout(User $user)
    {
        return AuditLog::log(
            $user->id,
            'logout',
            'User',
            $user->id,
            "User {$user->name} logged out",
            null,
            [
                'logout_time' => now(),
            ]
        );
    }

    public function logFailedLogin($email, $reason = null)
    {
        return AuditLog::log(
            null,
            'failed_login',
            'User',
            null,
            "Failed login attempt for email: {$email}" . ($reason ? " - {$reason}" : ""),
            null,
            [
                'email' => $email,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'attempt_time' => now(),
                'reason' => $reason,
            ]
        );
    }

    public function logPasswordChange(User $user)
    {
        return AuditLog::log(
            $user->id,
            'password_changed',
            'User',
            $user->id,
            "User {$user->name} changed password",
            null,
            [
                'changed_at' => now(),
                'ip_address' => request()->ip(),
            ]
        );
    }

    public function logRoleChange(User $user, $oldRole, $newRole)
    {
        return AuditLog::log(
            Auth::id(),
            'role_changed',
            'User',
            $user->id,
            "Changed user {$user->name} role from {$oldRole} to {$newRole}",
            ['role' => $oldRole],
            ['role' => $newRole]
        );
    }

    public function logProfileUpdate(User $user, $oldValues, $newValues)
    {
        return AuditLog::log(
            $user->id,
            'profile_updated',
            'User',
            $user->id,
            "User {$user->name} updated profile",
            $oldValues,
            $newValues
        );
    }

    public function logTaskAssignment($task, $assignedTo, $assignedBy)
    {
        return AuditLog::log(
            $assignedBy,
            'task_assigned',
            'Task',
            $task->id,
            "Assigned task '{$task->title}' to user {$assignedTo}",
            null,
            [
                'task_id' => $task->id,
                'assigned_to' => $assignedTo,
                'assigned_by' => $assignedBy,
                'assigned_at' => now(),
            ]
        );
    }

    public function logTaskUpdate($task, $oldValues, $newValues)
    {
        return AuditLog::log(
            Auth::id(),
            'task_updated',
            'Task',
            $task->id,
            "Updated task '{$task->title}'",
            $oldValues,
            $newValues
        );
    }

    public function logProjectCreation($project)
    {
        return AuditLog::log(
            Auth::id(),
            'created',
            'Project',
            $project->id,
            "Created project '{$project->name}'",
            null,
            $project->toArray()
        );
    }

    public function logSystemConfiguration($configKey, $oldValue, $newValue)
    {
        return AuditLog::log(
            Auth::id(),
            'config_updated',
            'System',
            null,
            "Updated system configuration: {$configKey}",
            ['value' => $oldValue],
            ['value' => $newValue]
        );
    }

    public function getAuditTrail($entityType, $entityId, $limit = 50)
    {
        return AuditLog::where('entity_type', $entityType)
            ->where('entity_id', $entityId)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getUserActivity($userId, $startDate = null, $endDate = null, $limit = 100)
    {
        $query = AuditLog::where('user_id', $userId)
            ->with('user')
            ->orderBy('created_at', 'desc');

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        return $query->limit($limit)->get();
    }

    public function getSystemActivity($startDate = null, $endDate = null, $limit = 200)
    {
        $query = AuditLog::with('user')
            ->orderBy('created_at', 'desc');

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        return $query->limit($limit)->get();
    }

    public function getActivityStatistics($startDate = null, $endDate = null)
    {
        $query = AuditLog::query();

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        return [
            'total_activities' => $query->count(),
            'by_action' => $query->selectRaw('action, COUNT(*) as count')
                ->groupBy('action')
                ->orderBy('count', 'desc')
                ->get(),
            'by_user' => $query->with('user')
                ->selectRaw('user_id, COUNT(*) as count')
                ->groupBy('user_id')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get(),
            'by_model' => $query->selectRaw('entity_type, COUNT(*) as count')
                ->groupBy('entity_type')
                ->orderBy('count', 'desc')
                ->get(),
            'daily_activity' => $query->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date', 'desc')
                ->limit(30)
                ->get(),
        ];
    }

    public function exportAuditTrail($startDate, $endDate, $filters = [])
    {
        $query = AuditLog::with('user');

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (isset($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        if (isset($filters['entity_type'])) {
            $query->where('entity_type', $filters['entity_type']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function cleanupOldLogs($daysToKeep = 365)
    {
        $cutoffDate = now()->subDays($daysToKeep);
        
        $deletedCount = AuditLog::where('created_at', '<', $cutoffDate)->delete();
        
        return $deletedCount;
    }
}
