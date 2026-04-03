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
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relationship',
        'hr_notes',
    ];

    protected $casts = [
        'hire_date' => 'date',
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
