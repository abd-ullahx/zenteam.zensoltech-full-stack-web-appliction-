<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

/**
 * Dashboard Data Service
 * Centralized data fetching for dashboard to reduce controller duplication
 */
class DashboardDataService
{
    /**
     * Get today's attendance for current user
     */
    public function getTodayAttendance(?int $userId = null): ?Attendance
    {
        $userId = $userId ?? Auth::id();
        
        return Cache::remember("attendance_today_{$userId}", 300, function() use ($userId) {
            return Attendance::where('user_id', $userId)
                ->whereDate('date', today())
                ->first();
        });
    }

    /**
     * Get assigned tasks with stats
     */
    public function getTaskStats(int $userId): array
    {
        return Cache::remember("task_stats_{$userId}", 600, function() use ($userId) {
            $total = Task::whereHas('assignments', fn($q) => $q->where('user_id', $userId))->count();
            $completed = Task::whereHas('assignments', fn($q) => $q->where('user_id', $userId))
                ->where('status', 'completed')
                ->count();
            $pending = $total - $completed;
            $completionRate = $total > 0 ? round(($completed / $total) * 100) : 0;

            return [
                'total' => $total,
                'completed' => $completed,
                'pending' => $pending,
                'completion_rate' => $completionRate
            ];
        });
    }

    /**
     * Get upcoming deadlines
     */
    public function getUpcomingDeadlines(int $userId, int $days = 7, int $limit = 5)
    {
        return Task::whereHas('assignments', fn($q) => $q->where('user_id', $userId))
            ->where('status', '!=', 'completed')
            ->whereBetween('deadline', [today(), now()->addDays($days)])
            ->orderBy('deadline', 'asc')
            ->take($limit)
            ->get();
    }

    /**
     * Get recent attendance history
     */
    public function getRecentAttendance(int $userId, int $days = 7)
    {
        return Attendance::where('user_id', $userId)
            ->whereDate('date', '>=', now()->subDays($days))
            ->orderBy('date', 'desc')
            ->get();
    }

    /**
     * Get leave statistics
     */
    public function getLeaveStats(int $userId): array
    {
        $pending = LeaveRequest::where('user_id', $userId)->where('status', 'pending')->count();
        $approved = LeaveRequest::where('user_id', $userId)->where('status', 'approved')->count();
        $rejected = LeaveRequest::where('user_id', $userId)->where('status', 'rejected')->count();

        return [
            'pending' => $pending,
            'approved' => $approved,
            'rejected' => $rejected,
            'total' => $pending + $approved + $rejected
        ];
    }

    /**
     * Clear all dashboard caches for a user
     */
    public function clearUserCache(int $userId): void
    {
        Cache::forget("attendance_today_{$userId}");
        Cache::forget("task_stats_{$userId}");
        Cache::forget("leave_balances_{$userId}");
    }
}
