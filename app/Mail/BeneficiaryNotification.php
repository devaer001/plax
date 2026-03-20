<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BeneficiaryNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $transferDetails;
    public $beneficiaryEmail;

    public function __construct($transferDetails, $beneficiaryEmail)
    {
        $this->transferDetails = $transferDetails;
        $this->beneficiaryEmail = $beneficiaryEmail;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Incoming transfer from VaultBank',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.beneficiary-notification',
        );
    }
}