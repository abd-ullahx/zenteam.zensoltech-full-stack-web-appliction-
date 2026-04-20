<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Interview extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'candidate_id',
        'job_position_id',
        'interview_date',
        'interview_time',
        'interview_type',
        'location',
        'interviewer_id',
        'status',
        'outcome',
        'feedback',
        'rating',
        'notes',
        'scheduled_by',
        'completed_at',
        'completed_by',
        'requested_date',
        'requested_time',
        'reschedule_reason',
    ];

    protected $casts = [
        'interview_date' => 'date',
        'interview_time' => 'datetime',
        'completed_at' => 'datetime',
        'rating' => 'integer',
    ];

    // Relationships
    public function application()
    {
        return $this->belongsTo(JobApplication::class);
    }

    public function candidate()
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }

    public function jobPosition()
    {
        return $this->belongsTo(JobPosition::class);
    }

    public function interviewer()
    {
        return $this->belongsTo(User::class, 'interviewer_id');
    }

    public function scheduledBy()
    {
        return $this->belongsTo(User::class, 'scheduled_by');
    }

    public function completedBy()
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'scheduled' => '<span class="badge bg-primary">Scheduled</span>',
            'confirmed' => '<span class="badge bg-success">Confirmed</span>',
            'rescheduled' => '<span class="badge bg-warning">Rescheduled</span>',
            'completed' => '<span class="badge bg-info">Completed</span>',
            'cancelled' => '<span class="badge bg-danger">Cancelled</span>',
            'no_show' => '<span class="badge bg-danger">No Show</span>',
            'reschedule_requested' => '<span class="badge bg-warning">Reschedule Requested</span>',
            default => '<span class="badge bg-secondary">' . ucfirst(str_replace('_', ' ', $this->status)) . '</span>',
        };
    }

    public function getOutcomeBadgeAttribute()
    {
        return match($this->outcome) {
            'pass' => '<span class="badge bg-success">Pass</span>',
            'fail' => '<span class="badge bg-danger">Fail</span>',
            'no_show' => '<span class="badge bg-warning">No Show</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->outcome ?? 'Pending') . '</span>',
        };
    }

    public function getTypeBadgeAttribute()
    {
        return match($this->interview_type) {
            'onsite' => '<span class="badge bg-primary">On-site</span>',
            'video' => '<span class="badge bg-info">Video</span>',
            'phone' => '<span class="badge bg-secondary">Phone</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->interview_type) . '</span>',
        };
    }

    public function getFullDateTimeAttribute()
    {
        return $this->interview_date->format('Y-m-d') . ' ' . $this->interview_time->format('H:i');
    }

    public function getIsUpcomingAttribute()
    {
        return $this->interview_date >= today() && in_array($this->status, ['scheduled', 'confirmed']);
    }

    public function getIsPastAttribute()
    {
        return $this->interview_date < today() || $this->status === 'completed';
    }

    public function getIsTodayAttribute()
    {
        return $this->interview_date->isToday();
    }

    public function getDaysUntilInterviewAttribute()
    {
        return $this->interview_date->diffInDays(today(), false);
    }

    public function getRatingStarsAttribute()
    {
        if (!$this->rating) return '';
        
        $stars = '';
        for ($i = 1; $i <= 10; $i++) {
            if ($i <= $this->rating) {
                $stars .= '⭐';
            } else {
                $stars .= '☆';
            }
        }
        return $stars;
    }

    // Scopes
    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('interview_date', '>=', today())
                    ->whereIn('status', ['scheduled', 'confirmed']);
    }

    public function scopePast($query)
    {
        return $query->where('interview_date', '<', today())
                    ->orWhere('status', 'completed');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('interview_date', today());
    }

    public function scopeByInterviewer($query, $interviewerId)
    {
        return $query->where('interviewer_id', $interviewerId);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('interview_type', $type);
    }

    public function scopeByOutcome($query, $outcome)
    {
        return $query->where('outcome', $outcome);
    }

    // Methods
    public function confirm()
    {
        $this->update(['status' => 'confirmed', 'confirmed_at' => now()]);
    }

    public function complete($outcome, $feedback, $rating = null, $completedBy = null)
    {
        $this->update([
            'status' => 'completed',
            'outcome' => $outcome,
            'feedback' => $feedback,
            'rating' => $rating,
            'completed_at' => now(),
            'completed_by' => $completedBy ?? auth()->id(),
        ]);

        // Update application status based on outcome
        if ($outcome === 'pass') {
            $this->application->select();
        } elseif ($outcome === 'fail') {
            $this->application->reject();
        } elseif ($outcome === 'no_show') {
            $this->application->reject();
        }
    }

    public function reschedule($newDate, $newTime, $reason = null)
    {
        $this->update([
            'interview_date' => $newDate,
            'interview_time' => $newTime,
            'status' => 'rescheduled',
            'reschedule_reason' => $reason,
        ]);
    }

    public function cancel($reason = null)
    {
        $this->update([
            'status' => 'cancelled',
            'cancellation_reason' => $reason,
        ]);
    }

    public function markNoShow()
    {
        $this->update([
            'status' => 'no_show',
            'outcome' => 'no_show',
            'completed_at' => now(),
        ]);

        $this->application->reject();
    }

    public function requestReschedule($requestedDate, $requestedTime, $reason)
    {
        $this->update([
            'status' => 'reschedule_requested',
            'requested_date' => $requestedDate,
            'requested_time' => $requestedTime,
            'reschedule_reason' => $reason,
        ]);
    }

    public function canBeConfirmed()
    {
        return in_array($this->status, ['scheduled']);
    }

    public function canBeCompleted()
    {
        return in_array($this->status, ['scheduled', 'confirmed']);
    }

    public function canBeRescheduled()
    {
        return in_array($this->status, ['scheduled', 'confirmed']);
    }
}
