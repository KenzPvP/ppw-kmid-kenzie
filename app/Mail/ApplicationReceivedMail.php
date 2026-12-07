<?php

namespace App\Mail;

use App\Models\Application;
use App\Models\ApplicationDocument;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class ApplicationReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Application $application,
        public ApplicationDocument $cvDocument,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Konfirmasi Lamaran KMID',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.applications.received',
            with: [
                'cvDownloadUrl' => URL::temporarySignedRoute(
                    'applications.cv.download',
                    now()->addDays(3),
                    ['document' => $this->cvDocument->id],
                ),
            ],
        );
    }
}
