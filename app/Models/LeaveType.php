<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'days_per_year',
        'is_paid',
        'requires_approval',
        'can_be_carried_forward',
        'max_carry_forward_days',
        'is_active',
    ];

    protected $casts = [
        'is_paid' => 'boolean',
        'requires_approval' => 'boolean',
        'can_be_carried_forward' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Accessor to map days_per_year to database column days_allowed_per_year
    public function getDaysPerYearAttribute($value)
    {
        return $this->attributes['days_allowed_per_year'] ?? null;
    }

    public function setDaysPerYearAttribute($value)
    {
        $this->attributes['days_allowed_per_year'] = $value;
    }

    // Relationships
    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function approvedLeaveRequests()
    {
        return $this->hasMany(LeaveRequest::class)->where('status', 'approved');
    }

    // Accessors
    public function getIsActiveBadgeAttribute()
    {
        return $this->is_active ? 
            '<span class="badge bg-success">Active</span>' : 
            '<span class="badge bg-secondary">Inactive</span>';
    }

    public function getIsPaidBadgeAttribute()
    {
        return $this->is_paid ? 
            '<span class="badge bg-primary">Paid</span>' : 
            '<span class="badge bg-warning">Unpaid</span>';
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePaid($query)
    {
        return $query->where('is_paid', true);
    }

    public function scopeUnpaid($query)
    {
        return $query->where('is_paid', false);
    }

    // Methods
    public function isAvailableForUser($userId)
    {
        return $this->is_active;
    }

    public function getUsedDaysByUser($userId, $year = null)
    {
        $year = $year ?: now()->year;
        
        return $this->leaveRequests()
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->whereYear('start_date', $year)
            ->sum('days_requested');
    }

    public function getRemainingDaysForUser($userId, $year = null)
    {
        $totalDays = $this->days_per_year;
        $usedDays = $this->getUsedDaysByUser($userId, $year);
        
        return max(0, $totalDays - $usedDays);
    }
}
