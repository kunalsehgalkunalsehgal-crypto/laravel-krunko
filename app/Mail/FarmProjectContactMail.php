<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FarmProjectContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $contact)
    {
    }

    public function build(): static
    {
        return $this
            ->subject(
                'The Farm Project Contact: ' .
                $this->contact['topic']
            )
            ->view('emails.farm-project-contact')
            ->with([
                'contact' => $this->contact
            ]);
    }
}
