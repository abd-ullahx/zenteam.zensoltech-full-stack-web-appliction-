<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\DailyUpdate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class DailyUpdateController extends Controller
{
    /**
     * Show daily updates page with stats
     */
    public function index()
    {
        $user = Auth::user();
        $userId = $user->id;
        
        // Get daily update stats from database
        $dailyUpdateStats = $this->getDailyUpdateStats($userId);
        
        // Get user's daily updates
        $dailyUpdates = DailyUpdate::where('user_id', $userId)
            ->orderBy('date', 'desc')
            ->take(10)
            ->get();
        
        return view('employee.daily-updates', compact('dailyUpdateStats', 'dailyUpdates'));
    }
    
    /**
     * Get daily update statistics for user
     */
    private function getDailyUpdateStats($userId)
    {
        return Cache::remember('daily_update_stats_' . $userId, 300, function() use ($userId) {
            $last30Days = DailyUpdate::where('user_id', $userId)
                ->where('date', '>=', now()->subDays(30))
                ->get();
            
            $totalUpdates = $last30Days->count();
            $totalHours = $last30Days->sum('hours_worked');
            $avgHoursPerDay = $totalUpdates > 0 ? round($totalHours / $totalUpdates, 1) : 0;
            
            return [
                'total_updates' => $totalUpdates,
                'total_hours' => $totalHours,
                'avg_hours_per_day' => $avgHoursPerDay,
            ];
        });
    }
}
