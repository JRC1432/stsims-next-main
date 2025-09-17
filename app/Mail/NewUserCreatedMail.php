<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewUserCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $password;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $password)
    {
        $this->user = $user;
        $this->password = $password;
    }


    /**
     * Get the message envelope.
     */
    public function build()
    {
        return $this->subject('Welcome to STSIMS')
            ->view(('Mail.UserCreatedMail'))
            ->with([
                'user' => $this->user,
                'passrword' => $this->password, // This should be replaced with a secure password generation logic
            ]);
    }
}
