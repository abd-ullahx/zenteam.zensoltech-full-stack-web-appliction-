<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'is_read',
        'read_at',
        'data',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'data' => 'array',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessors
    public function getTypeBadgeAttribute()
    {
        return match($this->type) {
            'info' => '<span class="badge bg-info">Info</span>',
            'success' => '<span class="badge bg-success">Success</span>',
            'warning' => '<span class="badge bg-warning">Warning</span>',
            'error' => '<span class="badge bg-danger">Error</span>',
            'task' => '<span class="badge bg-primary">Task</span>',
            'leave' => '<span class="badge bg-secondary">Leave</span>',
            'attendance' => '<span class="badge bg-dark">Attendance</span>',
            'interview' => '<span class="badge bg-info">Interview</span>',
            'application' => '<span class="badge bg-success">Application</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->type) . '</span>',
        };
    }

    public function getIsUnreadAttribute()
    {
        return !$this->is_read;
    }

    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeRecent($query, $hours = 24)
    {
        return $query->where('created_at', '>=', now()->subHours($hours));
    }

    // Methods
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    public function markAsUnread()
    {
        $this->update([
            'is_read' => false,
            'read_at' => null,
        ]);
    }

    // Static methods for creating notifications
    public static function createNotification($userId, $title, $message, $type = 'info', $data = [])
    {
        return self::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'data' => $data,
        ]);
    }

    public static function notifyTaskAssigned($userId, $task)
    {
        return self::createNotification(
            $userId,
            'New Task Assigned',
            "You have been assigned a new task: {$task->title}",
            'task',
            ['task_id' => $task->id]
        );
    }

    public static function notifyLeaveApproved($userId, $leaveRequest)
    {
        return self::createNotification(
            $userId,
            'Leave Request Approved',
            "Your leave request from {$leaveRequest->start_date->format('M j')} to {$leaveRequest->end_date->format('M j')} has been approved.",
            'success',
            ['leave_request_id' => $leaveRequest->id]
        );
    }

    public static function notifyLeaveRejected($userId, $leaveRequest)
    {
        return self::createNotification(
            $userId,
            'Leave Request Rejected',
            "Your leave request has been rejected. Reason: {$leaveRequest->rejection_reason}",
            'error',
            ['leave_request_id' => $leaveRequest->id]
        );
    }

    public static function notifyInterviewScheduled($userId, $interview)
    {
        return self::createNotification(
            $userId,
            'Interview Scheduled',
            "Interview scheduled for {$interview->interview_date->format('M j, Y')} at {$interview->interview_time->format('H:i')}",
            'interview',
            ['interview_id' => $interview->id]
        );
    }

    public static function notifyApplicationStatusChange($userId, $application)
    {
        return self::createNotification(
            $userId,
            'Application Status Updated',
            "Your application for {$application->jobPosition->title} is now: " . str_replace('_', ' ', ucfirst($application->status)),
            'application',
            ['application_id' => $application->id]
        );
    }

    public static function notifyAttendanceCorrection($userId, $correction)
    {
        return self::createNotification(
            $userId,
            'Attendance Correction Processed',
            "Your attendance correction request for {$correction->attendance->created_at->format('M j, Y')} has been {$correction->status}.",
            'attendance',
            ['correction_id' => $correction->id]
        );
    }
}
