<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SystemPolicyUpdated extends Notification
{
    use Queueable;

    protected $changes;
    protected $adminName;

    /**
     * Create a new notification instance.
     */
    public function __construct($changes, $adminName)
    {
        $this->changes = $changes;
        $this->adminName = $adminName;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
                    ->subject('Important: System Policy Update')
                    ->greeting('Hello ' . $notifiable->name . ',')
                    ->line('The system administrator (' . $this->adminName . ') has updated the organization settings and policies.');

        foreach ($this->changes as $key => $value) {
            $mail->line('**' . ucfirst(str_replace('_', ' ', $key)) . ':** ' . $value);
        }

        return $mail->action('View Dashboard', url('/'))
                    ->line('Please ensure you are aligned with these updated policies.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'System Policy Updated',
            'message' => 'The system policies have been updated by ' . $this->adminName,
            'changes' => $this->changes,
            'type' => 'policy_update',
        ];
    }
}
