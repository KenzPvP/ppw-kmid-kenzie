<?php

namespace App\Jobs;

use App\Mail\ApplicationReceivedMail;
use App\Models\Application;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendApplicationMailJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public int $applicationId) {}

    public function handle(): void
    {
        $application = Application::query()
            ->with(['user', 'recruitmentOpening'])
            ->findOrFail($this->applicationId);

        $cvDocument = $application->documents()
            ->where('document_type', 'cv')
            ->firstOrFail();

        Mail::to($application->user->email)
            ->send(new ApplicationReceivedMail($application, $cvDocument));
    }
}
