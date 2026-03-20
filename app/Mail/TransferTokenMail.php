<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TransferTokenMail extends Mailable
{
    use Queueable, SerializesModels;

    public $token;
    public $amount;
    public $user;

    public function __construct($token, $amount, $user)
    {
        $this->token = $token;
        $this->amount = $amount;
        $this->user = $user;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your VaultBank Transfer Token',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.transfer-token',
        );
    }
}