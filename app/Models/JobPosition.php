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
        'salary',
        'employment_type',
        'status',
        'posted_by',
    ];

    protected $casts = [
        //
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

    // Methods
    public function canAcceptApplications()
    {
        return $this->status === 'open';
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
