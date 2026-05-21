<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserAccountCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $userName;
    public $emailAddress;
    public $password;
    public $role;

    public function __construct($userName, $emailAddress, $password, $role)
    {
        $this->userName = $userName;
        $this->emailAddress = $emailAddress;
        $this->password = $password;
        $this->role = $role;
    }

    public function build()
    {
        return $this->subject('Welcome to ZenTeams - Your Account Credentials')
                    ->view('emails.user-account-created');
    }
}
