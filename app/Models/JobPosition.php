<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobPosition extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'requirements',
        'department',
        'location',
        'salary_range',
        'employment_type',
        'experience_level',
        'application_deadline',
        'status',
        'posted_by',
    ];

    protected $casts = [
        'application_deadline' => 'date',
    ];

    // Relationships
    public function postedBy()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }

    public function interviews()
    {
        return $this->hasMany(Interview::class);
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'open' => '<span class="badge bg-success">Open</span>',
            'closed' => '<span class="badge bg-danger">Closed</span>',
            'on_hold' => '<span class="badge bg-warning">On Hold</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->status) . '</span>',
        };
    }

    public function getEmploymentTypeBadgeAttribute()
    {
        return match($this->employment_type) {
            'full_time' => '<span class="badge bg-primary">Full Time</span>',
            'part_time' => '<span class="badge bg-info">Part Time</span>',
            'contract' => '<span class="badge bg-warning">Contract</span>',
            'internship' => '<span class="badge bg-secondary">Internship</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->employment_type) . '</span>',
        };
    }

    public function getExperienceLevelBadgeAttribute()
    {
        return match($this->experience_level) {
            'entry_level' => '<span class="badge bg-info">Entry Level</span>',
            'mid_level' => '<span class="badge bg-primary">Mid Level</span>',
            'senior_level' => '<span class="badge bg-warning">Senior Level</span>',
            'executive' => '<span class="badge bg-danger">Executive</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->experience_level) . '</span>',
        };
    }

    public function getIsExpiringSoonAttribute()
    {
        return $this->application_deadline <= now()->addDays(7) && $this->application_deadline >= today();
    }

    public function getIsExpiredAttribute()
    {
        return $this->application_deadline < today();
    }

    public function getDaysUntilDeadlineAttribute()
    {
        return $this->application_deadline->diffInDays(today(), false);
    }

    public function getApplicationCountAttribute()
    {
        return $this->applications()->count();
    }

    public function getPendingApplicationsCountAttribute()
    {
        return $this->applications()->where('status', 'submitted')->count();
    }

    // Scopes
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public function scopeExpiringSoon($query, $days = 7)
    {
        return $query->where('application_deadline', '<=', now()->addDays($days))
                    ->where('application_deadline', '>=', today())
                    ->where('status', 'open');
    }

    public function scopeExpired($query)
    {
        return $query->where('application_deadline', '<', today());
    }

    public function scopeByDepartment($query, $department)
    {
        return $query->where('department', $department);
    }

    public function scopeByLocation($query, $location)
    {
        return $query->where('location', 'like', "%{$location}%");
    }

    public function scopeByEmploymentType($query, $type)
    {
        return $query->where('employment_type', $type);
    }

    public function scopeByExperienceLevel($query, $level)
    {
        return $query->where('experience_level', $level);
    }

    // Methods
    public function canAcceptApplications()
    {
        return $this->status === 'open' && $this->application_deadline >= today();
    }

    public function close()
    {
        $this->update(['status' => 'closed']);
    }

    public function reopen()
    {
        $this->update(['status' => 'open']);
    }

    public function getApplicationStatistics()
    {
        $applications = $this->applications;
        
        return [
            'total' => $applications->count(),
            'submitted' => $applications->where('status', 'submitted')->count(),
            'under_review' => $applications->where('status', 'under_review')->count(),
            'shortlisted' => $applications->where('status', 'shortlisted')->count(),
            'interview_scheduled' => $applications->where('status', 'interview_scheduled')->count(),
            'selected' => $applications->where('status', 'selected')->count(),
            'rejected' => $applications->where('status', 'rejected')->count(),
        ];
    }
}
