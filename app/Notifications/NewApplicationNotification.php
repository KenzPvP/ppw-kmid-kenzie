<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class NewApplicationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $applicationId,
        public int $documentId,
        public string $applicantName,
        public string $applicantEmail,
        public string $openingTitle,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Lamaran baru KMID')
            ->greeting('Ada lamaran baru')
            ->line($this->applicantName.' ('.$this->applicantEmail.') mengirim lamaran untuk '.$this->openingTitle.'.')
            ->action('Unduh CV', URL::temporarySignedRoute(
                'applications.cv.download',
                now()->addDays(3),
                ['document' => $this->documentId],
            ));
    }

    /**
     * @return array<string, int|string>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'application_id' => $this->applicationId,
            'document_id' => $this->documentId,
            'applicant_name' => $this->applicantName,
            'applicant_email' => $this->applicantEmail,
            'opening_title' => $this->openingTitle,
            'message' => $this->applicantName.' melamar untuk '.$this->openingTitle.'.',
        ];
    }
}
