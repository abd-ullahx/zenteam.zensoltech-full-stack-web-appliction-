<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserAccountUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $userName;
    public $changes;
    public $newEmail;
    public $newPassword;

    public function __construct($userName, $changes, $newEmail = null, $newPassword = null)
    {
        $this->userName = $userName;
        $this->changes = $changes;
        $this->newEmail = $newEmail;
        $this->newPassword = $newPassword;
    }

    public function build()
    {
        return $this->subject('ZenTeams - Your Account Information Has Been Updated')
                    ->view('emails.user-account-updated');
    }
}
