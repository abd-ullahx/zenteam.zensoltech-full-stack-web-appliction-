<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlyProgressReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'manager_id',
        'employee_id',
        'report_month',
        'reading_writing_marks',
        'listening_communication_marks',
        'professional_career_marks',
        'interpersonal_teamwork_marks',
        'basic_work_habits_marks',
        'feedback',
        'status',
        'complaint',
        'hr_response',
        'complained_at',
        'hr_responded_at',
    ];

    protected $casts = [
        'complained_at'   => 'datetime',
        'hr_responded_at' => 'datetime',
    ];

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function getTotalMarksAttribute()
    {
        return $this->reading_writing_marks + 
               $this->listening_communication_marks + 
               $this->professional_career_marks + 
               $this->interpersonal_teamwork_marks + 
               $this->basic_work_habits_marks;
    }

    public static function markLabel($mark)
    {
        switch ($mark) {
            case 4: return 'Below Average';
            case 6: return 'Average';
            case 8: return 'Good';
            case 10: return 'Exceptional';
            default: return 'Unknown';
        }
    }
}
