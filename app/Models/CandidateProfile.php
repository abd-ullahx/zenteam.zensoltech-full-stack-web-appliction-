<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'cnic',
        'date_of_birth',
        'gender',
        'nationality',
        'current_address',
        'permanent_address',
        'emergency_contact_name',
        'emergency_contact_phone',
        'resume_file',
        'education',
        'experience',
        'skills',
        'portfolio_url',
        'linkedin_url',
        'github_url',
        'address',
        'expected_salary',
        'notice_period',
        'current_company',
        'current_position',
        'hr_notes',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jobApplications()
    {
        return $this->hasManyThrough(
            JobApplication::class,
            User::class,
            'id',
            'candidate_id'
        );
    }

    // Accessors
    public function getFullNameAttribute()
    {
        return $this->user->name;
    }

    public function getResumeUrlAttribute()
    {
        if ($this->resume_file) {
            return asset('uploads/resumes/' . $this->resume_file);
        }
        return null;
    }

    public function getSkillsArrayAttribute()
    {
        return $this->skills ? explode(',', $this->skills) : [];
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

    public function getProfileCompletenessAttribute()
    {
        $fields = [
            'education' => $this->education ? 20 : 0,
            'experience' => $this->experience ? 20 : 0,
            'skills' => $this->skills ? 20 : 0,
            'resume_file' => $this->resume_file ? 20 : 0,
            'portfolio_url' => $this->portfolio_url ? 10 : 0,
            'linkedin_url' => $this->linkedin_url ? 10 : 0,
        ];
        return array_sum($fields);
    }

    // Scopes
    public function scopeWithResume($query)
    {
        return $query->whereNotNull('resume_file');
    }

    public function scopeBySkills($query, $skills)
    {
        foreach ($skills as $skill) {
            $query->orWhere('skills', 'like', '%' . $skill . '%');
        }
        return $query;
    }
}
