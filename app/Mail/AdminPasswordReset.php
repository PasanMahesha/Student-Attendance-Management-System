<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class AdminPasswordReset extends Mailable implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $adminName,
        public string $adminEmail,
        public string $password,
        public string $resetBy,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your admin password has been reset');
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.admin-password-reset');
    }
}
