<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class StudentRemoved extends Mailable implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $studentName, public string $removedBy) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Student registration removed');
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.student-removed');
    }
}
