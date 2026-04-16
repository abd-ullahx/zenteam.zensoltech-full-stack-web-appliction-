<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $primaryKey = 'department_id';

    protected $fillable = [
        'department_name',
        'description',
        'department_code',
    ];

    // Accessor to get name easily
    public function getNameAttribute()
    {
        return $this->department_name;
    }

    // Relationship with job positions
    public function jobPositions()
    {
        return $this->hasMany(JobPosition::class, 'department', 'department_name');
    }

    // Relationship with employee profiles
    public function employeeProfiles()
    {
        return $this->hasMany(EmployeeProfile::class, 'department_id', 'department_id');
    }
}
