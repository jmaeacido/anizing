<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationInvitation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $registrationUrl,
        public readonly int $expiresInHours,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'You’re invited to AniZing');
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.registration-invitation',
            text: 'mail.registration-invitation-text',
            with: [
                'appUrl' => rtrim((string) config('app.url'), '/'),
            ],
        );
    }
}
