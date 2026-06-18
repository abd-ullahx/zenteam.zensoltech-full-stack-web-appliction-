<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = [
        'complainant_id',
        'complainant_role',
        'respondent_id',
        'complaint_type',
        'description',
        'evidence',
        'status',
        'hr_response',
        'hr_assigned_to',
        'resolved_at',
        'priority',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function complainant()
    {
        return $this->belongsTo(User::class, 'complainant_id');
    }

    public function respondent()
    {
        return $this->belongsTo(User::class, 'respondent_id');
    }

    public function hrAssignedTo()
    {
        return $this->belongsTo(User::class, 'hr_assigned_to');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeUnderReview($query)
    {
        return $query->where('status', 'under_review');
    }

    public function scopeForHR($query)
    {
        return $query->whereIn('status', ['pending', 'under_review']);
    }
}

