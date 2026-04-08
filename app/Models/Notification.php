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
        $notification = self::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'data' => $data,
        ]);

        // Broadcast real-time notification
        broadcast(new \App\Events\NotificationSent($userId, $notification))->toOthers();

        return $notification;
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

    public static function notifyProjectMessage($userId, $project, $sender, $message)
    {
        return self::createNotification(
            $userId,
            'New message in ' . $project->project_name,
            $sender->name . ': ' . \Illuminate\Support\Str::limit($message, 100),
            'info',
            [
                'project_id' => $project->id,
                'sender_id' => $sender->id,
                'sender_name' => $sender->name,
                'message' => $message,
            ]
        );
    }

    // Project Notifications
    public static function notifyProjectAssigned($userId, $project)
    {
        return self::createNotification(
            $userId,
            'New Project Assigned',
            "You have been assigned to project: {$project->project_name}",
            'info',
            ['project_id' => $project->id]
        );
    }

    public static function notifyProjectStatusChanged($userId, $project, $oldStatus, $newStatus)
    {
        return self::createNotification(
            $userId,
            'Project Status Updated',
            "Project '{$project->project_name}' status changed from " . str_replace('_', ' ', $oldStatus) . " to " . str_replace('_', ' ', $newStatus),
            'warning',
            ['project_id' => $project->id, 'old_status' => $oldStatus, 'new_status' => $newStatus]
        );
    }

    public static function notifyProjectDeadlineApproaching($userId, $project, $daysLeft)
    {
        return self::createNotification(
            $userId,
            'Project Deadline Approaching',
            "Project '{$project->project_name}' deadline is in {$daysLeft} days.",
            'warning',
            ['project_id' => $project->id, 'days_left' => $daysLeft]
        );
    }

    // Task Notifications
    public static function notifyTaskAssigned($userId, $task, $project = null)
    {
        $projectName = $project ? " in {$project->project_name}" : '';
        return self::createNotification(
            $userId,
            'New Task Assigned',
            "You have been assigned a new task{$projectName}: {$task->title}",
            'task',
            ['task_id' => $task->id, 'project_id' => $project?->id]
        );
    }

    public static function notifyTaskStatusUpdated($userId, $task, $oldStatus, $newStatus, $updatedBy)
    {
        return self::createNotification(
            $userId,
            'Task Status Updated',
            "Task '{$task->title}' status changed from " . str_replace('_', ' ', $oldStatus) . " to " . str_replace('_', ' ', $newStatus) . " by {$updatedBy->name}",
            'info',
            ['task_id' => $task->id, 'old_status' => $oldStatus, 'new_status' => $newStatus]
        );
    }

    public static function notifyTaskDueSoon($userId, $task, $hoursLeft)
    {
        return self::createNotification(
            $userId,
            'Task Due Soon',
            "Task '{$task->title}' is due in {$hoursLeft} hours.",
            'warning',
            ['task_id' => $task->id, 'hours_left' => $hoursLeft]
        );
    }

    public static function notifyTaskOverdue($userId, $task)
    {
        return self::createNotification(
            $userId,
            'Task Overdue',
            "Task '{$task->title}' is now overdue. Please update status or request extension.",
            'error',
            ['task_id' => $task->id]
        );
    }

    public static function notifyTaskCommentAdded($userId, $task, $commenter, $comment)
    {
        return self::createNotification(
            $userId,
            'New Comment on Task',
            "{$commenter->name} commented on '{$task->title}': " . \Illuminate\Support\Str::limit($comment, 50),
            'info',
            ['task_id' => $task->id, 'comment' => $comment]
        );
    }

    // Attendance Notifications
    public static function notifyAttendanceCheckIn($userId, $attendance)
    {
        return self::createNotification(
            $userId,
            'Checked In Successfully',
            "You checked in at {$attendance->check_in->format('g:i A')}.",
            'success',
            ['attendance_id' => $attendance->id]
        );
    }

    public static function notifyAttendanceCheckOut($userId, $attendance, $hoursWorked)
    {
        return self::createNotification(
            $userId,
            'Checked Out Successfully',
            "You checked out at {$attendance->check_out->format('g:i A')}. Total hours: {$hoursWorked}",
            'success',
            ['attendance_id' => $attendance->id, 'hours_worked' => $hoursWorked]
        );
    }

    public static function notifyAttendanceReminder($userId)
    {
        return self::createNotification(
            $userId,
            'Attendance Reminder',
            "Don't forget to check in for today!",
            'warning',
            []
        );
    }

    // Leave Notifications
    public static function notifyLeaveSubmitted($userId, $leaveRequest)
    {
        $days = $leaveRequest->start_date->diffInDays($leaveRequest->end_date) + 1;
        return self::createNotification(
            $userId,
            'Leave Request Submitted',
            "Your leave request for {$days} days has been submitted for approval.",
            'info',
            ['leave_request_id' => $leaveRequest->id]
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
        $reason = $leaveRequest->rejection_reason ? " Reason: {$leaveRequest->rejection_reason}" : '';
        return self::createNotification(
            $userId,
            'Leave Request Rejected',
            "Your leave request has been rejected.{$reason}",
            'error',
            ['leave_request_id' => $leaveRequest->id]
        );
    }

    public static function notifyLeaveStartingTomorrow($userId, $leaveRequest)
    {
        return self::createNotification(
            $userId,
            'Leave Starting Tomorrow',
            "Your approved leave starts tomorrow ({$leaveRequest->start_date->format('M j')}).",
            'info',
            ['leave_request_id' => $leaveRequest->id]
        );
    }

    // HR/Admin Notifications
    public static function notifyNewLeaveRequest($adminId, $leaveRequest, $employee)
    {
        $days = $leaveRequest->start_date->diffInDays($leaveRequest->end_date) + 1;
        return self::createNotification(
            $adminId,
            'New Leave Request',
            "{$employee->name} has requested {$days} days leave ({$leaveRequest->start_date->format('M j')} - {$leaveRequest->end_date->format('M j')}).",
            'info',
            ['leave_request_id' => $leaveRequest->id, 'employee_id' => $employee->id]
        );
    }

    public static function notifyNewAttendanceCorrection($adminId, $correction, $employee)
    {
        return self::createNotification(
            $adminId,
            'New Attendance Correction Request',
            "{$employee->name} has requested attendance correction for {$correction->attendance->created_at->format('M j, Y')}.",
            'info',
            ['correction_id' => $correction->id, 'employee_id' => $employee->id]
        );
    }

    public static function notifyNewJobApplication($adminId, $application, $candidate)
    {
        return self::createNotification(
            $adminId,
            'New Job Application',
            "{$candidate->name} has applied for {$application->jobPosition->title}.",
            'info',
            ['application_id' => $application->id, 'candidate_id' => $candidate->id]
        );
    }

    // Offer Letter Notifications
    public static function notifyOfferLetterSent($userId, $application)
    {
        return self::createNotification(
            $userId,
            'Offer Letter Available',
            "Congratulations! You have received an offer letter for {$application->jobPosition->title}. Please review and respond.",
            'success',
            ['application_id' => $application->id, 'offer_letter' => true]
        );
    }

    public static function notifyOfferAccepted($adminId, $application, $candidate)
    {
        return self::createNotification(
            $adminId,
            'Offer Accepted',
            "{$candidate->name} has accepted the offer for {$application->jobPosition->title}.",
            'success',
            ['application_id' => $application->id]
        );
    }

    public static function notifyOfferDeclined($adminId, $application, $candidate)
    {
        return self::createNotification(
            $adminId,
            'Offer Declined',
            "{$candidate->name} has declined the offer for {$application->jobPosition->title}.",
            'warning',
            ['application_id' => $application->id]
        );
    }

    // Daily Update Notifications
    public static function notifyDailyUpdateRequired($userId)
    {
        return self::createNotification(
            $userId,
            'Daily Update Required',
            "Please submit your daily update for today before end of day.",
            'warning',
            []
        );
    }

    public static function notifyDailyUpdateSubmitted($userId, $update)
    {
        return self::createNotification(
            $userId,
            'Daily Update Submitted',
            "Your daily update for {$update->created_at->format('M j, Y')} has been submitted successfully.",
            'success',
            ['daily_update_id' => $update->id]
        );
    }
}
