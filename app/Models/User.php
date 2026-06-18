<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'status',
        'profile_photo',
        'email_verification_token',
        'email_verified_at',
        'email_notifications',
        'sms_notifications',
        'task_reminders',
        'deadline_alerts',
        'language',
        'timezone',
        'documents',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'email_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
            'task_reminders' => 'boolean',
            'deadline_alerts' => 'boolean',
            'documents' => 'array',
        ];
    }

    // Relationships
    public function employeeProfile()
    {
        return $this->hasOne(EmployeeProfile::class);
    }

    public function candidateProfile()
    {
        return $this->hasOne(CandidateProfile::class);
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function monthlySalaries()
    {
        return $this->hasMany(MonthlySalary::class);
    }

    public function jobApplications()
    {
        return $this->hasMany(JobApplication::class, 'candidate_id');
    }

    public function interviews()
    {
        return $this->hasMany(Interview::class, 'candidate_id');
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_team_members', 'user_id', 'project_id')
            ->withPivot('role', 'joined_at', 'added_by')
            ->withTimestamps();
    }

    public function createdProjects()
    {
        return $this->hasMany(Project::class, 'created_by');
    }

    public function assignedTasks()
    {
        return $this->belongsToMany(Task::class, 'task_assignments')
            ->withPivot('assigned_at', 'assigned_by', 'reassignment_reason')
            ->withTimestamps();
    }

    public function createdTasks()
    {
        return $this->hasMany(Task::class, 'created_by');
    }

    public function attendanceCorrections()
    {
        return $this->hasMany(AttendanceCorrection::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    // Accessors
    public function getIsEmployeeAttribute()
    {
        return $this->role === 'employee';
    }

    public function getFullNameAttribute()
    {
        return $this->name;
    }

    public function getProfilePhotoUrlAttribute()
    {
        if ($this->profile_photo) {
            return asset('uploads/profile_photos/' . $this->profile_photo);
        }
        
        // Default avatar based on name
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=7F9CF5&background=EBF4FF';
    }

    public function getPhoneAttribute($value)
    {
        if (empty($value)) {
            return $value;
        }

        // Already has a + prefix — return as-is (already formatted)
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

    /**
     * Check if the user has completed their mandatory profile fields.
     */
    public function isProfileComplete(): bool
    {
        if ($this->role === 'admin') {
            return true;
        }

        // Get whichever profile exists
        $profile = $this->employeeProfile ?: $this->candidateProfile;

        if (!$profile) {
            return false;
        }

        // Common mandatory fields for all non-admin users
        $hasCnic = !empty($profile->cnic);
        $hasDob = !empty($profile->date_of_birth);
        $hasGender = !empty($profile->gender);
        $hasAddress = !empty($profile->address) || !empty($profile->current_address);

        if (in_array($this->role, ['employee', 'manager', 'hr'])) {
            return $hasCnic && $hasDob && $hasGender && $hasAddress;
        }

        if ($this->role === 'candidate') {
            // Candidates also need these plus job-specific fields for total completeness
            // but for system access we check these core fields
            return $hasCnic && $hasDob && $hasGender && $hasAddress;
        }

        return false;
    }
}
