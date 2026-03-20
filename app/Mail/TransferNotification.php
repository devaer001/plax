<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TransferNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $transferDetails;
    public $beneficiaryEmail;
    public $type; // 'sender' or 'beneficiary'

    public function __construct($transferDetails, $beneficiaryEmail, $type = 'beneficiary')
    {
        $this->transferDetails = $transferDetails;
        $this->beneficiaryEmail = $beneficiaryEmail;
        $this->type = $type;
    }

    public function envelope(): Envelope
    {
        $subject = $this->type == 'sender' 
            ? 'Incoming Wire' 
            : 'You received a transfer';
            
        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.transfer-notification',
        );
    }
}