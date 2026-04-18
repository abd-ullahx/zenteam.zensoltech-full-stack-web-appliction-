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
        'ip_address',
        'user_agent',
        'old_values',
        'new_values',
        'created_at',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    public $timestamps = false;

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessors
    public function getActionBadgeAttribute()
    {
        return match($this->action) {
            'created' => '<span class="badge bg-success">Created</span>',
            'updated' => '<span class="badge bg-primary">Updated</span>',
            'deleted' => '<span class="badge bg-danger">Deleted</span>',
            'login' => '<span class="badge bg-info">Login</span>',
            'logout' => '<span class="badge bg-secondary">Logout</span>',
            'approved' => '<span class="badge bg-success">Approved</span>',
            'rejected' => '<span class="badge bg-danger">Rejected</span>',
            'corrected' => '<span class="badge bg-warning">Corrected</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->action) . '</span>',
        };
    }

    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    // Scopes
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    public function scopeByModel($query, $entityType, $entityId = null)
    {
        $query->where('entity_type', $entityType);
        if ($entityId) {
            $query->where('entity_id', $entityId);
        }
    }

    public function scopeRecent($query, $hours = 24)
    {
        return $query->where('created_at', '>=', now()->subHours($hours));
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    // Static methods for logging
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
            'new_values' => $newValues,
            'created_at' => now(),
        ]);
    }

    public static function logLogin($userId)
    {
        $user = User::find($userId);
        return self::log(
            $userId,
            'login',
            'User',
            $userId,
            "User {$user->name} logged in"
        );
    }

    public static function logLogout($userId)
    {
        $user = User::find($userId);
        return self::log(
            $userId,
            'logout',
            'User',
            $userId,
            "User {$user->name} logged out"
        );
    }

    public static function logModelCreated($model, $userId = null)
    {
        $userId = $userId ?? auth()->id();
        return self::log(
            $userId,
            'created',
            class_basename($model),
            $model->id,
            "Created {$model->getMorphClass()} #{$model->id}",
            null,
            $model->getAttributes()
        );
    }

    public static function logModelUpdated($model, $oldValues, $newValues, $userId = null)
    {
        $userId = $userId ?? auth()->id();
        return self::log(
            $userId,
            'updated',
            class_basename($model),
            $model->id,
            "Updated {$model->getMorphClass()} #{$model->id}",
            $oldValues,
            $newValues
        );
    }

    public static function logModelDeleted($model, $userId = null)
    {
        $userId = $userId ?? auth()->id();
        return self::log(
            $userId,
            'deleted',
            class_basename($model),
            $model->id,
            "Deleted {$model->getMorphClass()} #{$model->id}",
            $model->getAttributes(),
            null
        );
    }

    public static function logAttendanceCorrection($attendance, $correction)
    {
        return self::log(
            $correction->user_id,
            'corrected',
            'Attendance',
            $attendance->id,
            "Attendance correction requested for {$attendance->created_at->format('Y-m-d')}",
            [
                'check_in_time' => $attendance->check_in_time,
                'check_out_time' => $attendance->check_out_time,
            ],
            [
                'check_in_time' => $correction->requested_check_in,
                'check_out_time' => $correction->requested_check_out,
            ]
        );
    }

    public static function logLeaveApproval($leaveRequest, $userId)
    {
        return self::log(
            $userId,
            'approved',
            'LeaveRequest',
            $leaveRequest->id,
            "Approved leave request for {$leaveRequest->user->name} ({$leaveRequest->start_date->format('Y-m-d')} to {$leaveRequest->end_date->format('Y-m-d')})"
        );
    }

    public static function logLeaveRejection($leaveRequest, $userId)
    {
        return self::log(
            $userId,
            'rejected',
            'LeaveRequest',
            $leaveRequest->id,
            "Rejected leave request for {$leaveRequest->user->name} ({$leaveRequest->start_date->format('Y-m-d')} to {$leaveRequest->end_date->format('Y-m-d')}) - {$leaveRequest->rejection_reason}"
        );
    }

    public static function logTaskAssignment($task, $userId)
    {
        return self::log(
            $userId,
            'assigned',
            'Task',
            $task->id,
            "Assigned task '{$task->title}' to {$task->assignedUser->name}"
        );
    }

    // Methods
    public function getChanges()
    {
        if (!$this->old_values || !$this->new_values) {
            return [];
        }

        $changes = [];
        foreach ($this->new_values as $key => $newValue) {
            $oldValue = $this->old_values[$key] ?? null;
            if ($oldValue !== $newValue) {
                $changes[$key] = [
                    'old' => $oldValue,
                    'new' => $newValue,
                ];
            }
        }

        return $changes;
    }

    public function hasChanges($changes, $attributes = null)
    {
        return !empty($this->getChanges());
    }
}
