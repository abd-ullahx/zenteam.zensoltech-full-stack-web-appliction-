<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendance';

    protected $fillable = [
        'user_id',
        'check_in_time',
        'check_out_time',
        'attendance_type',
        'latitude',
        'longitude',
        'location_address',
        'corrected_at',
        'corrected_by',
        'correction_reason',
        'notes',
    ];

    protected $casts = [
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
        'corrected_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function corrections()
    {
        return $this->hasMany(AttendanceCorrection::class);
    }

    // Accessors
    public function getTotalHoursAttribute()
    {
        if ($this->check_in_time && $this->check_out_time) {
            return $this->check_in_time->diffInHours($this->check_out_time);
        }
        return 0;
    }

    public function getIsLateAttribute()
    {
        if ($this->check_in_time) {
            return $this->check_in_time->format('H:i') > '09:15';
        }
        return false;
    }

    public function getIsOvertimeAttribute()
    {
        if ($this->check_out_time) {
            return $this->check_out_time->format('H:i') > '18:00';
        }
        return false;
    }

    public function getOvertimeHoursAttribute()
    {
        if ($this->check_in_time && $this->check_out_time) {
            $checkoutTime = $this->check_out_time->copy();
            $regularEnd = $checkoutTime->copy()->setTime(18, 0, 0);
            
            if ($checkoutTime > $regularEnd) {
                return $checkoutTime->diffInHours($regularEnd);
            }
        }
        return 0;
    }

    // Scopes
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    public function scopePresent($query)
    {
        return $query->whereNotNull('check_in_time');
    }

    public function scopeAbsent($query)
    {
        return $query->whereNull('check_in_time');
    }

    public function scopeLate($query)
    {
        return $query->whereTime('check_in_time', '>', '09:15:00');
    }

    public function scopeOnSite($query)
    {
        return $query->where('attendance_type', 'on_site');
    }

    public function scopeRemote($query)
    {
        return $query->where('attendance_type', 'remote');
    }

    // Methods
    public function isCheckedOut()
    {
        return !is_null($this->check_out_time);
    }

    public function canCheckOut()
    {
        return !is_null($this->check_in_time) && is_null($this->check_out_time);
    }

    public function markCheckOut()
    {
        $this->update(['check_out_time' => now()]);
    }

    public function getDuration()
    {
        if ($this->check_in_time && $this->check_out_time) {
            return $this->check_in_time->diffForHumans($this->check_out_time, true);
        }
        return 'N/A';
    }
}
