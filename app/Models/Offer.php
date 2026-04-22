<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_application_id',
        'candidate_id',
        'created_by',
        'position',
        'department',
        'salary',
        'join_date',
        'valid_until',
        'status',
        'offer_letter_path',
        'additional_notes',
        'sent_at',
        'accepted_at',
        'rejected_at',
        'rejection_reason',
    ];

    protected $casts = [
        'join_date' => 'date',
        'valid_until' => 'date',
        'sent_at' => 'datetime',
        'accepted_at' => 'datetime',
        'rejected_at' => 'datetime',
        'salary' => 'decimal:2',
    ];

    // Relationships
    public function jobApplication()
    {
        return $this->belongsTo(JobApplication::class);
    }

    public function candidate()
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Status badge accessor
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'draft' => '<span class="status-badge draft">draft</span>',
            'sent' => '<span class="status-badge sent">sent</span>',
            'accepted' => '<span class="status-badge accepted">accepted</span>',
            'rejected' => '<span class="status-badge rejected">rejected</span>',
            'expired' => '<span class="status-badge expired">expired</span>',
            default => '<span class="status-badge">unknown</span>',
        };
    }

    // Check if offer is expired
    public function getIsExpiredAttribute()
    {
        return $this->valid_until < now()->startOfDay();
    }

    // Formatted salary accessor (Monthly in PKR)
    public function getFormattedSalaryAttribute()
    {
        return 'PKR ' . number_format($this->salary, 0) . '/month';
    }

    // Scope for active offers
    public function scopeActive($query)
    {
        return $query->where('valid_until', '>=', now()->startOfDay());
    }

    // Scope for expired offers
    public function scopeExpired($query)
    {
        return $query->where('valid_until', '<', now()->startOfDay());
    }

    // Update status to expired if valid_until passed
    public function checkAndUpdateExpired()
    {
        if ($this->status === 'sent' && $this->is_expired) {
            $this->update(['status' => 'expired']);
        }
    }
}
