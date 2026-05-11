<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PolicyUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $recipientName;
    public $adminName;
    public $changes;
    public $changeLabels;

    public function __construct(string $recipientName, string $adminName, array $changes)
    {
        $this->recipientName = $recipientName;
        $this->adminName     = $adminName;
        $this->changes       = $changes;
        $this->changeLabels  = [
            'org_name'     => 'Organization Name',
            'shift_start'  => 'Shift Start Time',
            'shift_end'    => 'Shift End Time',
            'working_days' => 'Working Days',
            'address'      => 'Office Address',
            'phone'        => 'Phone Number',
            'email'        => 'Organization Email',
        ];
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '📢 Important: Company Policy Update — ' . config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.policy-updated',
        );
    }
}
