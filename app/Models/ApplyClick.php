<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ApplyClick extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'user_id',
        'source',
        'ip_address',
        'user_agent',
        'is_authenticated',
        'is_profile_complete',
        'tracking_id',
        'redirect_type',
        'clicked_at'
    ];

    protected $casts = [
        'is_authenticated' => 'boolean',
        'is_profile_complete' => 'boolean',
        'clicked_at' => 'datetime',
    ];

    /**
     * Get the job that was clicked.
     */
    public function job()
    {
        return $this->belongsTo(JobPosition::class, 'job_id');
    }

    /**
     * Get the user who clicked (if authenticated).
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope to get clicks by source.
     */
    public function scopeBySource($query, $source)
    {
        return $query->where('source', $source);
    }

    /**
     * Scope to get clicks within date range.
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('clicked_at', [$startDate, $endDate]);
    }

    /**
     * Scope to get authenticated user clicks.
     */
    public function scopeAuthenticated($query)
    {
        return $query->where('is_authenticated', true);
    }

    /**
     * Scope to get clicks from users with complete profiles.
     */
    public function scopeProfileComplete($query)
    {
        return $query->where('is_profile_complete', true);
    }
}
