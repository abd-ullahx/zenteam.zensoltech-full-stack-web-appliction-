<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'start_date',
        'end_date',
        'priority',
        'status',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // Relationships
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function teamMembers()
    {
        return $this->belongsToMany(User::class, 'project_team_members', 'project_id', 'user_id')
            ->withPivot('role', 'joined_at', 'added_by')
            ->withTimestamps();
    }

    public function completedTasks()
    {
        return $this->tasks()->where('status', 'completed');
    }

    public function activeTasks()
    {
        return $this->tasks()->where('status', '!=', 'completed');
    }

    // Accessors
    public function getProgressPercentageAttribute()
    {
        $totalTasks = $this->tasks()->count();
        if ($totalTasks === 0) return 0;
        
        $completedTasks = $this->tasks()->where('status', 'completed')->count();
        return round(($completedTasks / $totalTasks) * 100, 2);
    }

    public function getDaysRemainingAttribute()
    {
        return $this->end_date->diffInDays(today(), false);
    }

    public function getIsOverdueAttribute()
    {
        return $this->end_date < today() && $this->status !== 'completed';
    }

    public function getPriorityBadgeAttribute()
    {
        return match($this->priority) {
            'low' => '<span class="badge bg-info">Low</span>',
            'medium' => '<span class="badge bg-primary">Medium</span>',
            'high' => '<span class="badge bg-warning">High</span>',
            'critical' => '<span class="badge bg-danger">Critical</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->priority) . '</span>',
        };
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'active' => '<span class="badge bg-success">Active</span>',
            'on_hold' => '<span class="badge bg-warning">On Hold</span>',
            'completed' => '<span class="badge bg-primary">Completed</span>',
            'cancelled' => '<span class="badge bg-danger">Cancelled</span>',
            'archived' => '<span class="badge bg-secondary">Archived</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->status) . '</span>',
        };
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeOverdue($query)
    {
        return $query->where('end_date', '<', today())
                    ->where('status', '!=', 'completed');
    }

    public function scopeEndingSoon($query, $days = 7)
    {
        return $query->where('end_date', '<=', now()->addDays($days))
                    ->where('end_date', '>=', today())
                    ->where('status', 'active');
    }

    // Methods
    public function canBeDeleted()
    {
        return $this->tasks()->count() === 0;
    }

    public function getTeamSize()
    {
        return $this->teamMembers()->count();
    }

    public function getTaskStatistics()
    {
        $total = $this->tasks()->count();
        $completed = $this->tasks()->where('status', 'completed')->count();
        $inProgress = $this->tasks()->where('status', 'in_progress')->count();
        $pending = $this->tasks()->where('status', 'pending')->count();
        $overdue = $this->tasks()->where('deadline', '<', today())
                           ->where('status', '!=', 'completed')->count();

        return compact('total', 'completed', 'inProgress', 'pending', 'overdue');
    }
}
