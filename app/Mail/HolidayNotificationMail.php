<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HolidayNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $recipientName;
    public $adminName;
    public $eventName;
    public $startDate;
    public $endDate;

    public function __construct(string $recipientName, string $adminName, string $eventName, string $startDate, string $endDate)
    {
        $this->recipientName = $recipientName;
        $this->adminName     = $adminName;
        $this->eventName     = $eventName;
        $this->startDate     = $startDate;
        $this->endDate       = $endDate;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            '📅 Upcoming Holiday Announcement: ' . $this->eventName . ' — ' . config('app.name')
        );
    }

    public function content(): Content
    {
        return new Content(
            'emails.holiday-notification'
        );
    }
}
