<?php

namespace App\Mail;

use App\Models\Student;
use App\Services\QrCodeService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StudentRegistered extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Student $student) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Welcome! Your student QR code');
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.student-registered');
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        $png = app(QrCodeService::class)->png($this->student->qr_token);

        return [
            Attachment::fromData(fn () => $png, 'student-qr-code.png')->withMime('image/png'),
        ];
    }
}
