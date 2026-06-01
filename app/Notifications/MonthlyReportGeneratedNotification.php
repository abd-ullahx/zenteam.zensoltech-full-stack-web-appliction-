<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MonthlyReportGeneratedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    protected $report;

    public function __construct($report)
    {
        $this->report = $report;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Monthly Progress Report for ' . $this->report->employee->name . ' (' . $this->report->report_month . ') has been generated.',
            'report_id' => $this->report->id,
            'type' => 'monthly_progress_report'
        ];
    }
}
