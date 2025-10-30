<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ActivationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $activationLink;

    public function __construct($activationLink)
    {
        $this->activationLink = $activationLink;
    }

    public function build()
    {
        return $this->subject('Aktivasi Akun Anda')
            ->view('emails.activation')
            ->with([
                'activationLink' => $this->activationLink,
            ]);
    }
}
