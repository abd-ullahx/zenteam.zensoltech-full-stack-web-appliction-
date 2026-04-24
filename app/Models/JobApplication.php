<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'candidate_id',
        'job_position_id',
        'cover_letter',
        'resume_path',
        'additional_documents_path',
        'status',
        'applied_at',
        'offer_sent_at',
    ];

    protected $casts = [
        'applied_at' => 'datetime',
        'offer_sent_at' => 'datetime',
    ];

    // Relationships
    public function candidate()
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }

    public function jobPosition()
    {
        return $this->belongsTo(JobPosition::class);
    }

    public function interviews()
    {
        return $this->hasMany(Interview::class);
    }

    public function documentVerifications()
    {
        return $this->hasMany(DocumentVerification::class);
    }

    public function offer()
    {
        return $this->hasOne(Offer::class, 'job_application_id');
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'submitted' => '<span class="badge bg-primary">Submitted</span>',
            'under_review' => '<span class="badge bg-info">Under Review</span>',
            'shortlisted' => '<span class="badge bg-success">Shortlisted</span>',
            'interview_scheduled' => '<span class="badge bg-warning">Interview Scheduled</span>',
            'selected' => '<span class="badge bg-success">Selected</span>',
            'rejected' => '<span class="badge bg-danger">Rejected</span>',
            'withdrawn' => '<span class="badge bg-secondary">Withdrawn</span>',
            default => '<span class="badge bg-secondary">' . ucfirst(str_replace('_', ' ', $this->status)) . '</span>',
        };
    }

    public function getResumeUrlAttribute()
    {
        if ($this->resume_path) {
            return asset('storage/' . $this->resume_path);
        }
        return null;
    }

    public function getAdditionalDocumentsUrlAttribute()
    {
        if ($this->additional_documents_path) {
            return asset('storage/' . $this->additional_documents_path);
        }
        return null;
    }

    public function getHasInterviewAttribute()
    {
        return $this->interviews()->exists();
    }

    public function getLatestInterviewAttribute()
    {
        return $this->interviews()->latest()->first();
    }

    public function getDaysSinceSubmissionAttribute()
    {
        return $this->submitted_at ? $this->submitted_at->diffInDays(now()) : 0;
    }

    // Scopes
    public function scopeByCandidate($query, $candidateId)
    {
        return $query->where('candidate_id', $candidateId);
    }

    public function scopeByJobPosition($query, $jobId)
    {
        return $query->where('job_position_id', $jobId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['submitted', 'under_review']);
    }

    public function scopeShortlisted($query)
    {
        return $query->where('status', 'shortlisted');
    }

    public function scopeSelected($query)
    {
        return $query->where('status', 'selected');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeWithdrawn($query)
    {
        return $query->where('status', 'withdrawn');
    }

    public function scopeWithInterview($query)
    {
        return $query->whereHas('interviews');
    }

    public function scopeWithoutInterview($query)
    {
        return $query->whereDoesntHave('interviews');
    }

    // Methods
    public function canBeEdited()
    {
        return in_array($this->status, ['submitted']);
    }

    public function canBeWithdrawn()
    {
        return in_array($this->status, ['submitted', 'under_review']);
    }

    public function canBeShortlisted()
    {
        return in_array($this->status, ['submitted', 'under_review']);
    }

    public function canScheduleInterview()
    {
        return $this->status === 'shortlisted';
    }

    public function shortlist()
    {
        $this->update(['status' => 'shortlisted']);
    }

    public function reject()
    {
        $this->update(['status' => 'rejected']);
    }

    public function select()
    {
        $this->update(['status' => 'selected']);
    }

    public function withdraw($reason = null)
    {
        $this->update([
            'status' => 'withdrawn',
            'withdrawn_at' => now(),
            'withdrawal_reason' => $reason,
        ]);
    }

    public function moveToUnderReview()
    {
        $this->update(['status' => 'under_review']);
    }

    public function scheduleInterview()
    {
        $this->update(['status' => 'interview_scheduled']);
    }

    public function getProgressSteps()
    {
        return [
            'submitted' => $this->status === 'submitted' || $this->submitted_at,
            'under_review' => in_array($this->status, ['under_review', 'shortlisted', 'interview_scheduled', 'selected', 'rejected']),
            'shortlisted' => in_array($this->status, ['shortlisted', 'interview_scheduled', 'selected', 'rejected']),
            'interview_scheduled' => in_array($this->status, ['interview_scheduled', 'selected', 'rejected']),
            'selected' => $this->status === 'selected',
        ];
    }
}
