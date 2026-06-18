<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'employee_id',
        'department',
        'position',
        'hire_date',
        'remote_eligible',
        'address',
        'permanent_address',
        'emergency_contact_name',
        'emergency_contact_phone',
        'hr_notes',
        'gender',
        'date_of_birth',
        'cnic',
        'nationality',
        'base_salary',
    ];

    /**
     * Generate next employee ID based on gender
     * TSM for male, TSF for female
     */
    public static function generateEmployeeId($gender)
    {
        $prefix = strtolower($gender) === 'female' ? 'TSF' : 'TSM';
        
        // Get the latest employee_id with this prefix
        $latest = self::where('employee_id', 'like', $prefix . '%')
            ->orderBy('employee_id', 'desc')
            ->first();
        
        if ($latest) {
            // Extract number from existing ID (e.g., TSM001 -> 001)
            $number = intval(substr($latest->employee_id, 3));
            $nextNumber = $number + 1;
        } else {
            $nextNumber = 1;
        }
        
        // Format with leading zeros (2 digits)
        return $prefix . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($profile) {
            // Auto-generate employee_id if not provided
            if (empty($profile->employee_id) && $profile->gender) {
                $profile->employee_id = self::generateEmployeeId($profile->gender);
            }
        });
    }

    protected $casts = [
        'hire_date' => 'date',
        'date_of_birth' => 'date',
        'remote_eligible' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function attendance()
    {
        return $this->hasManyThrough(Attendance::class, User::class, 'id', 'user_id');
    }

    public function assignedTasks()
    {
        return $this->hasManyThrough(
            Task::class,
            [User::class, 'task_assignments'],
            ['id', 'user_id', 'task_id'],
            ['user_id']
        );
    }

    // Accessors
    public function getFullNameAttribute()
    {
        return $this->user->name;
    }

    public function getEmployeeIdWithPrefixAttribute()
    {
        return 'EMP' . str_pad($this->employee_id, 4, '0', STR_PAD_LEFT);
    }

    public function getYearsOfServiceAttribute()
    {
        return $this->hire_date ? $this->hire_date->diffInYears(now()) : 0;
    }

    public function getEmergencyContactPhoneAttribute($value)
    {
        if (empty($value)) {
            return $value;
        }

        if (strpos($value, '+') === 0) {
            return $value;
        }

        if (strpos($value, '03') === 0 && strlen($value) === 11) {
            return '+92' . substr($value, 1);
        }

        if (strpos($value, '3') === 0 && strlen($value) === 10) {
            return '+92' . $value;
        }

        foreach (['92', '971', '31', '44', '1'] as $prefix) {
            if (strpos($value, $prefix) === 0) {
                return '+' . $value;
            }
        }

        if (preg_match('/^[0-9]+$/', $value)) {
            return '+' . $value;
        }

        return $value;
    }

    // Scopes
    public function scopeRemoteEligible($query)
    {
        return $query->where('remote_eligible', true);
    }

    public function scopeByDepartment($query, $department)
    {
        return $query->where('department', $department);
    }
}
