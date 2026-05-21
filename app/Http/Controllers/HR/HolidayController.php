<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Holiday;
use App\Models\User;
use App\Models\Notification;
use App\Mail\HolidayNotificationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class HolidayController extends Controller
{
    public function index()
    {
        $holidays = Holiday::orderBy('start_date', 'asc')->get();
        return view('hr.holidays', compact('holidays'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $holiday = Holiday::create([
            'event_name' => $request->event_name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        // Get all active staff to notify
        $users = User::whereIn('role', ['employee', 'manager', 'hr'])
                     ->where('status', 'active')
                     ->get();

        $hrName = Auth::user()->name;
        $dateStr = $holiday->start_date->format('F d, Y');
        if ($holiday->start_date->format('Y-m-d') !== $holiday->end_date->format('Y-m-d')) {
            $dateStr .= ' to ' . $holiday->end_date->format('F d, Y');
        }

        foreach ($users as $user) {
            // Create in-app notification
            Notification::createNotification(
                $user->id,
                '📅 New Company Holiday Scheduled',
                "HR has scheduled a holiday: {$holiday->event_name} on {$dateStr}.",
                'info'
            );

            // Send Email Announcement
            try {
                Mail::to($user->email)->send(
                    new HolidayNotificationMail(
                        $user->name,
                        $hrName,
                        $holiday->event_name,
                        $holiday->start_date->format('Y-m-d'),
                        $holiday->end_date->format('Y-m-d')
                    )
                );
            } catch (\Exception $e) {
                Log::warning("Holiday email notification failed for user {$user->id}: " . $e->getMessage());
            }
        }

        return redirect()->back()->with('success', 'Holiday scheduled successfully! Staff have been notified.');
    }

    public function destroy($id)
    {
        $holiday = Holiday::findOrFail($id);
        $holiday->delete();

        return redirect()->back()->with('success', 'Holiday deleted successfully!');
    }
}
