<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PaymentStatusChanged extends Mailable implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $studentName,
        public string $monthLabel,
        public bool $paid,
        public ?string $paidOn,
        public string $changedBy,
    ) {}

    public function envelope(): Envelope
    {
        $status = $this->paid ? 'Payment received' : 'Payment status changed to unpaid';

        return new Envelope(subject: "{$status} - {$this->monthLabel}");
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.payment-status-changed');
    }
}
