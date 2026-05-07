<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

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
        $updateData = ['read_at' => now()];
        
        // Only update is_read if column exists
        if (\Schema::hasColumn('notifications', 'is_read')) {
            $updateData['is_read'] = true;
        }
        
        $this->update($updateData);
    }

    public function markAsUnread()
    {
        $updateData = ['read_at' => null];
        
        // Only update is_read if column exists
        if (\Schema::hasColumn('notifications', 'is_read')) {
            $updateData['is_read'] = false;
        }
        
        $this->update($updateData);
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

        // Broadcast real-time notification (wrapped in try-catch to prevent errors)
        try {
            broadcast(new \App\Events\NotificationSent($userId, $notification))->toOthers();
        } catch (\Exception $e) {
            // Silently fail if broadcasting is not available
            Log::debug('Broadcasting failed: ' . $e->getMessage());
        }

        return $notification;
    }

    public static function notifyInterviewScheduled($userId, $interview)
    {
        return self::createNotification(
            $userId,
            "Interview: {$interview->interview_date->format('M j')} at {$interview->interview_time->format('g:i A')}",
            "Your interview has been scheduled. Please confirm your availability.",
            'interview',
            ['interview_id' => $interview->id]
        );
    }

    public static function notifyApplicationStatusChange($userId, $application)
    {
        $statusText = str_replace('_', ' ', ucfirst($application->status));
        return self::createNotification(
            $userId,
            "Application {$statusText}: {$application->jobPosition->title}",
            "Your job application status has been updated to {$statusText}",
            'application',
            ['application_id' => $application->id]
        );
    }

    public static function notifyAttendanceCorrection($userId, $correction)
    {
        $statusText = ucfirst($correction->status);
        $date = $correction->attendance ? $correction->attendance->created_at->format('M j, Y') : ($correction->request_date ? $correction->request_date->format('M j, Y') : 'requested date');
        
        return self::createNotification(
            $userId,
            "Attendance Correction {$statusText}",
            "Your attendance correction for {$date} was {$statusText}",
            $correction->status === 'approved' ? 'success' : 'warning',
            ['correction_id' => $correction->id]
        );
    }

    public static function notifyProjectMessage($userId, $project, $sender, $message)
    {
        return self::createNotification(
            $userId,
            'New Message in Project',
            "{$sender->name} sent a message in project \"{$project->name}\"",
            'info',
            [
                'project_id' => $project->id,
                'project_name' => $project->name,
                'sender_name' => $sender->name,
                'message' => $message,
                'type' => 'project_message'
            ]
        );
    }

    public static function notifyProjectAttachment($userId, $project, $sender, $filename)
    {
        return self::createNotification(
            $userId,
            'New Attachment in Project',
            "{$sender->name} shared \"{$filename}\" in project \"{$project->name}\"",
            'info',
            [
                'project_id' => $project->id,
                'project_name' => $project->name,
                'sender_name' => $sender->name,
                'filename' => $filename,
                'type' => 'project_attachment'
            ]
        );
    }

    // Project Notifications
    public static function notifyProjectAssigned($userId, $project)
    {
        return self::createNotification(
            $userId,
            'Project Assignment',
            "You've been added to '{$project->name}' as a team member",
            'project',
            ['project_id' => $project->id]
        );
    }

    public static function notifyProjectStatusChanged($userId, $project, $oldStatus, $newStatus)
    {
        $statusText = ucfirst(str_replace('_', ' ', $newStatus));
        return self::createNotification(
            $userId,
            "Project {$statusText}",
            "'{$project->name}' is now {$statusText}",
            'project',
            ['project_id' => $project->id, 'old_status' => $oldStatus, 'new_status' => $newStatus]
        );
    }

    public static function notifyProjectUpdated($userId, $project, $updatedBy)
    {
        return self::createNotification(
            $userId,
            'Project Updated',
            "'{$project->name}' has been updated by {$updatedBy->name}",
            'project',
            ['project_id' => $project->id, 'updated_by' => $updatedBy->id]
        );
    }

    public static function notifyProjectDeadlineApproaching($userId, $project, $daysLeft)
    {
        $dayText = $daysLeft == 1 ? 'day' : 'days';
        return self::createNotification(
            $userId,
            "Deadline Alert: {$daysLeft} {$dayText} remaining",
            "'{$project->name}' is due soon",
            'warning',
            ['project_id' => $project->id, 'days_left' => $daysLeft]
        );
    }

    public static function notifyProjectOverdue($userId, $project)
    {
        return self::createNotification(
            $userId,
            "Project Overdue: {$project->name}",
            "The project deadline was exceeded on " . ($project->end_date ? $project->end_date->format('M d, Y') : 'the target date') . ". Please update the status or timeline.",
            'error',
            ['project_id' => $project->id, 'type' => 'project_overdue']
        );
    }

    // Task Notifications
    public static function notifyTaskAssigned($userId, $task, $project = null)
    {
        $projectContext = $project ? " ({$project->name})" : '';
        return self::createNotification(
            $userId,
            "Task Assigned{$projectContext}",
            "New task: {$task->title}",
            'task',
            ['task_id' => $task->id, 'project_id' => $project?->id]
        );
    }

    public static function notifyTaskStatusUpdated($userId, $task, $oldStatus, $newStatus, $updatedBy)
    {
        $statusText = ucfirst(str_replace('_', ' ', $newStatus));
        return self::createNotification(
            $userId,
            "Task {$statusText}: {$task->title}",
            "Updated by {$updatedBy->name} from " . ucfirst(str_replace('_', ' ', $oldStatus)),
            'task',
            ['task_id' => $task->id, 'old_status' => $oldStatus, 'new_status' => $newStatus]
        );
    }

    public static function notifyTaskDueSoon($userId, $task, $hoursLeft)
    {
        return self::createNotification(
            $userId,
            "Due Soon: {$task->title}",
            "{$hoursLeft} hours remaining",
            'warning',
            ['task_id' => $task->id, 'hours_left' => $hoursLeft]
        );
    }

    public static function notifyTaskOverdue($userId, $task)
    {
        return self::createNotification(
            $userId,
            "Overdue: {$task->title}",
            "This task is past due. Please update status or request extension.",
            'error',
            ['task_id' => $task->id]
        );
    }

    public static function notifyTaskCommentAdded($userId, $task, $commenter, $comment)
    {
        return self::createNotification(
            $userId,
            "Comment on {$task->title}",
            "{$commenter->name}: " . \Illuminate\Support\Str::limit($comment, 60),
            'message',
            ['task_id' => $task->id, 'comment' => $comment]
        );
    }

    // Attendance Notifications
    public static function notifyAttendanceCheckIn($userId, $attendance)
    {
        return self::createNotification(
            $userId,
            'Attendance Recorded',
            "Checked in at {$attendance->check_in->format('g:i A')}",
            'success',
            ['attendance_id' => $attendance->id]
        );
    }

    public static function notifyAttendanceCheckOut($userId, $attendance, $hoursWorked)
    {
        return self::createNotification(
            $userId,
            'Check-out Complete',
            "{$hoursWorked} hours logged today",
            'success',
            ['attendance_id' => $attendance->id, 'hours_worked' => $hoursWorked]
        );
    }

    public static function notifyAttendanceReminder($userId)
    {
        return self::createNotification(
            $userId,
            'Reminder: Check In Required',
            "Please record your attendance for today",
            'warning',
            []
        );
    }

    // Leave Notifications
    public static function notifyLeaveSubmitted($userId, $leaveRequest)
    {
        $days = $leaveRequest->start_date->diffInDays($leaveRequest->end_date) + 1;
        $dayText = $days == 1 ? 'day' : 'days';
        return self::createNotification(
            $userId,
            'Leave Request Sent',
            "{$days} {$dayText} requested ({$leaveRequest->start_date->format('M j')} - {$leaveRequest->end_date->format('M j')})",
            'info',
            ['leave_request_id' => $leaveRequest->id]
        );
    }

    public static function notifyLeaveApproved($userId, $leaveRequest)
    {
        return self::createNotification(
            $userId,
            'Leave Approved',
            "Your leave from {$leaveRequest->start_date->format('M j')} to {$leaveRequest->end_date->format('M j')} has been approved",
            'success',
            ['leave_request_id' => $leaveRequest->id]
        );
    }

    public static function notifyLeaveRejected($userId, $leaveRequest)
    {
        $reason = $leaveRequest->rejection_reason ? " - {$leaveRequest->rejection_reason}" : '';
        return self::createNotification(
            $userId,
            'Leave Request Declined',
            "Your leave request was not approved{$reason}",
            'error',
            ['leave_request_id' => $leaveRequest->id]
        );
    }

    public static function notifyLeaveStartingTomorrow($userId, $leaveRequest)
    {
        return self::createNotification(
            $userId,
            'Leave Starts Tomorrow',
            "Your approved leave begins on {$leaveRequest->start_date->format('M j')}",
            'info',
            ['leave_request_id' => $leaveRequest->id]
        );
    }

    // HR/Admin Notifications
    public static function notifyNewLeaveRequest($adminId, $leaveRequest, $employee)
    {
        $days = $leaveRequest->start_date->diffInDays($leaveRequest->end_date) + 1;
        $dayText = $days == 1 ? 'day' : 'days';
        return self::createNotification(
            $adminId,
            "Leave Request: {$employee->name}",
            "{$days} {$dayText} leave requested ({$leaveRequest->start_date->format('M j')} - {$leaveRequest->end_date->format('M j')})",
            'alert',
            ['leave_request_id' => $leaveRequest->id, 'employee_id' => $employee->id]
        );
    }

    public static function notifyNewAttendanceCorrection($adminId, $correction, $employee)
    {
        $date = $correction->attendance ? $correction->attendance->created_at->format('M j, Y') : $correction->request_date->format('M j, Y');
        return self::createNotification(
            $adminId,
            "Attendance Correction: {$employee->name}",
            "Correction request for {$date} pending review",
            'alert',
            ['correction_id' => $correction->id, 'employee_id' => $employee->id]
        );
    }

    public static function notifyNewJobApplication($adminId, $application, $candidate)
    {
        return self::createNotification(
            $adminId,
            "New Applicant: {$application->jobPosition->title}",
            "{$candidate->name} submitted an application",
            'alert',
            ['application_id' => $application->id, 'candidate_id' => $candidate->id]
        );
    }

    // Offer Letter Notifications
    public static function notifyOfferLetterSent($userId, $application)
    {
        return self::createNotification(
            $userId,
            'Job Offer Received',
            "You've been offered the {$application->jobPosition->title} position. Please review.",
            'success',
            ['application_id' => $application->id, 'offer_letter' => true]
        );
    }

    public static function notifyOfferAccepted($adminId, $application, $candidate)
    {
        return self::createNotification(
            $adminId,
            "Offer Accepted: {$application->jobPosition->title}",
            "{$candidate->name} has accepted the job offer",
            'success',
            ['application_id' => $application->id]
        );
    }

    public static function notifyOfferDeclined($adminId, $application, $candidate)
    {
        return self::createNotification(
            $adminId,
            "Offer Declined: {$application->jobPosition->title}",
            "{$candidate->name} declined the job offer",
            'warning',
            ['application_id' => $application->id]
        );
    }

    // Daily Update Notifications
    public static function notifyDailyUpdateRequired($userId)
    {
        return self::createNotification(
            $userId,
            'Daily Update Pending',
            "Please submit your work summary for today",
            'warning',
            []
        );
    }

    public static function notifyDailyUpdateSubmitted($userId, $update)
    {
        $date = $update->created_at ? $update->created_at->format('M j, Y') : now()->format('M j, Y');
        
        return self::createNotification(
            $userId,
            'Daily Update Confirmed',
            "Work summary for {$date} submitted",
            'success',
            ['daily_update_id' => $update->id]
        );
    }
}
