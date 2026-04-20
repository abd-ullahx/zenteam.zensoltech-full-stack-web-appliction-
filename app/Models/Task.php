<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'title',
        'description',
        'deadline',
        'priority',
        'status',
        'estimated_hours',
        'actual_hours',
        'progress_notes',
        'created_by',
        'completed_at',
        'completed_by',
    ];

    protected $casts = [
        'deadline' => 'date',
        'completed_at' => 'datetime',
    ];

    // Relationships
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function completedBy()
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    public function assignments()
    {
        return $this->hasMany(TaskAssignment::class);
    }

    public function assignedUsers()
    {
        return $this->belongsToMany(User::class, 'task_assignments')
            ->withPivot('assigned_at', 'assigned_by', 'reassignment_reason')
            ->withTimestamps();
    }

    public function assignedUser()
    {
        return $this->belongsToMany(User::class, 'task_assignments')
            ->withPivot('assigned_at', 'assigned_by', 'reassignment_reason')
            ->withTimestamps()
            ->limit(1);
    }

    public function comments()
    {
        return $this->hasMany(TaskComment::class);
    }

    // Accessors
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
            'pending' => '<span class="badge bg-secondary">Pending</span>',
            'in_progress' => '<span class="badge bg-primary">In Progress</span>',
            'completed' => '<span class="badge bg-success">Completed</span>',
            'cancelled' => '<span class="badge bg-danger">Cancelled</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->status) . '</span>',
        };
    }

    public function getIsOverdueAttribute()
    {
        return $this->deadline < today() && $this->status !== 'completed';
    }

    public function getDaysUntilDeadlineAttribute()
    {
        return $this->deadline->diffInDays(today(), false);
    }

    public function getIsDueSoonAttribute()
    {
        return $this->deadline >= today() && $this->deadline <= now()->addDays(3);
    }

    public function getCompletionTimeAttribute()
    {
        if ($this->completed_at) {
            return $this->created_at->diffInDays($this->completed_at);
        }
        return null;
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeOverdue($query)
    {
        return $query->where('deadline', '<', today())
                    ->where('status', '!=', 'completed');
    }

    public function scopeDueSoon($query, $days = 7)
    {
        return $query->where('deadline', '<=', now()->addDays($days))
                    ->where('deadline', '>=', today())
                    ->where('status', '!=', 'completed');
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeAssignedTo($query, $userId)
    {
        return $query->whereHas('assignments', function($q) use ($userId) {
            $q->where('user_id', $userId);
        });
    }

    // Methods
    public function assignTo($userId, $assignedBy = null)
    {
        // Remove existing assignments
        $this->assignments()->delete();
        
        // Create new assignment
        $this->assignments()->create([
            'user_id' => $userId,
            'assigned_by' => $assignedBy ?? auth()->id(),
            'assigned_at' => now(),
        ]);
    }

    public function markAsCompleted($completedBy = null)
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
            'completed_by' => $completedBy ?? auth()->id(),
        ]);
    }

    public function isAssignedTo($userId)
    {
        return $this->assignments()->where('user_id', $userId)->exists();
    }

    public function getCurrentAssignee()
    {
        return $this->assignedUser()->first();
    }
}
