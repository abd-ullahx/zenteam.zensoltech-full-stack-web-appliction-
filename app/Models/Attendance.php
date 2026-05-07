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
        'month',
        'date',
        'check_in',
        'check_out',
        'total_hours',
        'latitude',
        'longitude',
        'attendance_type',
        'verified_by',
    ];

    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
        'date' => 'date',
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
        if ($this->check_in && $this->check_out) {
            return $this->check_in->diffInHours($this->check_out);
        }
        return 0;
    }

    public function getIsLateAttribute()
    {
        if ($this->check_in) {
            return $this->check_in->format('H:i') > '09:15';
        }
        return false;
    }

    public function getIsOvertimeAttribute()
    {
        if ($this->check_out) {
            return $this->check_out->format('H:i') > '18:00';
        }
        return false;
    }

    public function getOvertimeHoursAttribute()
    {
        if ($this->check_in && $this->check_out) {
            $checkoutTime = $this->check_out->copy();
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
        return $query->whereDate('date', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('date', now()->month)
                    ->whereYear('date', now()->year);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    public function scopePresent($query)
    {
        return $query->whereNotNull('check_in');
    }

    public function scopeAbsent($query)
    {
        return $query->whereNull('check_in');
    }

    public function scopeLate($query)
    {
        return $query->whereTime('check_in', '>', '09:15:00');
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
        return !is_null($this->check_out);
    }

    public function canCheckOut()
    {
        return !is_null($this->check_in) && is_null($this->check_out);
    }

    public function markCheckOut()
    {
        $this->update(['check_out' => now()]);
    }

    public function getDuration()
    {
        if ($this->check_in && $this->check_out) {
            return $this->check_in->diffForHumans($this->check_out, true);
        }
        return 'N/A';
    }
}
