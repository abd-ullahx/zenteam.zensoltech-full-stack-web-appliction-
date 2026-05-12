<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'entity_type',
        'entity_id',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper to log an action
     * Matches order used in AuditService: userId, action, entityType, entityId, description, oldValues, newValues
     */
    public static function log($userId, $action, $entityType, $entityId, $description, $oldValues = null, $newValues = null)
    {
        return self::create([
            'user_id' => $userId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'old_values' => $oldValues,
            'new_values' => $newValues
        ]);
    }

    /**
     * Helper to log profile updates
     */
    public static function logProfileUpdate($user, $oldData, $newData)
    {
        return self::log(
            auth()->id() ?? $user->id,
            'Profile Update',
            'User',
            $user->id,
            "Profile updated for user: {$user->name}",
            $oldData,
            $newData
        );
    }

    /**
     * Helper to log leave approvals
     */
    public static function logLeaveApproval($leaveRequest, $adminId)
    {
        return self::log(
            $adminId,
            'Leave Approval',
            'LeaveRequest',
            $leaveRequest->id,
            "Approved leave request #{$leaveRequest->id} for user: " . ($leaveRequest->user->name ?? $leaveRequest->user_id),
            ['status' => 'pending'],
            ['status' => 'approved']
        );
    }

    /**
     * Helper to log leave rejections
     */
    public static function logLeaveRejection($leaveRequest, $adminId)
    {
        return self::log(
            $adminId,
            'Leave Rejection',
            'LeaveRequest',
            $leaveRequest->id,
            "Rejected leave request #{$leaveRequest->id} for user: " . ($leaveRequest->user->name ?? $leaveRequest->user_id),
            ['status' => 'pending'],
            ['status' => 'rejected']
        );
    }
}
