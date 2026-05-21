<?php

namespace App\Mail;

use App\Models\JobApplication;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationStatusMail extends Mailable
{
    use SerializesModels;

    public $application;
    public $status;
    public $statusMessage;

    /**
     * Create a new message instance.
     */
    public function __construct(JobApplication $application, string $status, string $statusMessage)
    {
        $this->application = $application;
        $this->status = $status;
        $this->statusMessage = $statusMessage;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = match($this->status) {
            'selected' => 'Congratulations! You have been selected - ' . $this->application->jobPosition->title,
            'approved' => 'Application Approved - ' . $this->application->jobPosition->title,
            'rejected' => 'Application Status Update - ' . $this->application->jobPosition->title,
            default => 'Application Status Update - ' . $this->application->jobPosition->title,
        };

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.application-status',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
