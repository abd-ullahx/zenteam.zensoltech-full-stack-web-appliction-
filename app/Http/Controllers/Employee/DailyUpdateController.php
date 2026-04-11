<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\DailyUpdate;
use App\Models\Notification;
use Illuminate\Http\Request;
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
     * Store a new daily update
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'date' => 'required|date|before_or_equal:today',
            'hours_worked' => 'required|numeric|min:0|max:24',
            'tasks_completed' => 'required|string|min:1|max:1000',
            'notes' => 'required|string|min:5|max:1000',
            'challenges' => 'nullable|string|max:1000',
        ]);

        try {
            // Create new daily update (allow multiple per day)
            $update = DailyUpdate::create([
                'user_id' => $user->id,
                'date' => $request->date,
                'hours_worked' => $request->hours_worked,
                'tasks_completed' => $request->tasks_completed,
                'notes' => $request->notes,
                'challenges' => $request->challenges,
            ]);

            // Clear cached stats
            Cache::forget('daily_update_stats_' . $user->id);

            // Notify user about successful submission
            Notification::notifyDailyUpdateSubmitted($user->id, $update);

            return redirect()->route('employee.daily-updates')
                ->with('success', 'Your daily update for ' . $request->date . ' has been submitted successfully. Hours worked: ' . $request->hours_worked);
        } catch (\Exception $e) {
            return redirect()->route('employee.daily-updates')
                ->with('error', 'Failed to submit daily update. Error: ' . $e->getMessage());
        }
    }

    /**
     * Update an existing daily update
     */
    public function update(Request $request, DailyUpdate $dailyUpdate)
    {
        // Ensure user can only update their own updates
        if ($dailyUpdate->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'date' => 'required|date|before_or_equal:today',
            'hours_worked' => 'required|numeric|min:0|max:24',
            'tasks_completed' => 'required|string|min:1|max:1000',
            'notes' => 'required|string|min:5|max:1000',
            'challenges' => 'nullable|string|max:1000',
        ]);

        try {
            $dailyUpdate->update([
                'date' => $request->date,
                'hours_worked' => $request->hours_worked,
                'tasks_completed' => $request->tasks_completed,
                'notes' => $request->notes,
                'challenges' => $request->challenges,
            ]);

            // Clear cached stats
            Cache::forget('daily_update_stats_' . auth()->id());

            return redirect()->route('employee.daily-updates')
                ->with('success', 'Daily update for ' . $request->date . ' has been updated successfully.');
        } catch (\Exception $e) {
            return redirect()->route('employee.daily-updates')
                ->with('error', 'Failed to update daily update. Please try again.');
        }
    }

    /**
     * Delete a daily update
     */
    public function destroy(DailyUpdate $dailyUpdate)
    {
        // Ensure user can only delete their own updates
        if ($dailyUpdate->user_id !== auth()->id()) {
            abort(403);
        }

        try {
            $date = $dailyUpdate->date;
            $dailyUpdate->delete();

            // Clear cached stats
            Cache::forget('daily_update_stats_' . auth()->id());

            return back()->with('success', 'Daily update for ' . $date . ' has been deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete daily update. Please try again.');
        }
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

    /**
     * Get recent daily update activities for dashboard
     */
    public static function getRecentActivities($userId, $limit = 3)
    {
        $activities = [];
        
        $dailyUpdates = DailyUpdate::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->take($limit)
            ->get();

        foreach ($dailyUpdates as $update) {
            $activities[] = [
                'type' => 'daily_update',
                'title' => 'Daily Update Submitted',
                'description' => $update->hours_worked . ' hours worked on ' . $update->date->format('M d, Y'),
                'time' => $update->created_at,
                'icon' => 'fa-clipboard-check',
                'badge_class' => 'badge-soft-info'
            ];
        }
        
        return $activities;
    }
}
