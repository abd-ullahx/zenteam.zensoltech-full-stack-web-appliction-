<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AccountStatusChangedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $userName;
    public $status;

    public function __construct($userName, $status)
    {
        $this->userName = $userName;
        $this->status = $status;
    }

    public function build()
    {
        $statusText = strcasecmp($this->status, 'active') === 0 ? 'Activated' : 'Deactivated';
        
        return $this->subject("Important: Your ZenTeams Account has been {$statusText}")
                    ->view('emails.account-status-changed');
    }
}
