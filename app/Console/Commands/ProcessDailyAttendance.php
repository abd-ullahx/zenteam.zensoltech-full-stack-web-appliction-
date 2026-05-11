<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use Carbon\Carbon;

class ProcessDailyAttendance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:process-daily {date? : The date to process in YYYY-MM-DD format}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Marks employees as absent if they haven\'t checked in and are not on leave';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dateStr = $this->argument('date') ?: now()->toDateString();
        $date = Carbon::parse($dateStr);
        $today = $date->toDateString();
        
        $this->info("Processing attendance for: {$today}");

        // Skip Sundays
        if ($date->isSunday()) {
            $this->info("Today is Sunday, skipping attendance processing.");
            return;
        }

        // Get all active staff (exclude candidates and admins)
        $users = User::whereIn('role', ['employee', 'manager', 'hr'])
            ->where('status', 'active')
            ->get();

        $marked = 0;
        $skipped = 0;

        foreach ($users as $user) {
            // 1. Check if record already exists (already checked in or already marked absent)
            if (Attendance::where('user_id', $user->id)->where('date', $today)->exists()) {
                $skipped++;
                continue;
            }

            // 2. Check if user is on an approved leave for this date
            $onLeave = LeaveRequest::where('user_id', $user->id)
                ->where('status', 'approved')
                ->whereDate('start_date', '<=', $today)
                ->whereDate('end_date', '>=', $today)
                ->exists();

            if ($onLeave) {
                // If on leave, we don't mark as absent
                $skipped++;
                continue;
            }

            // 3. Create absent record
            Attendance::create([
                'user_id' => $user->id,
                'date' => $today,
                'month' => $date->format('F'),
                'check_in' => null,
                'check_out' => null,
                'attendance_type' => 'on_site',
            ]);
            
            $marked++;
        }

        $this->info("Attendance processing complete!");
        $this->info("Marked as Absent: {$marked}");
        $this->info("Skipped (Checked-in/On-Leave): {$skipped}");
    }
}
