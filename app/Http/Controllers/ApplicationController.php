<?php

namespace App\Http\Controllers;

use App\Jobs\SendApplicationMailJob;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\RecruitmentOpening;
use App\Models\User;
use App\Notifications\NewApplicationNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ApplicationController extends Controller
{
    public function store(Request $request, RecruitmentOpening $opening): RedirectResponse
    {
        $validated = $request->validate([
            'cv' => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'motivation_letter' => ['nullable', 'string', 'max:5000'],
        ]);

        abort_unless($opening->recruitmentPeriod?->status === 'open', 403);

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        if ($user->applications()
            ->where('recruitment_period_id', $opening->recruitment_period_id)
            ->exists()) {
            return back()->withErrors([
                'application' => 'Anda sudah mengirim lamaran untuk periode rekrutmen ini.',
            ]);
        }

        $admins = User::query()
            ->where('level', 'admin')
            ->whereHas('role', fn ($query) => $query->whereIn('name', ['admin', 'superadmin']))
            ->get();
        abort_unless($admins->isNotEmpty(), 503, 'Belum ada akun admin yang dapat menerima notifikasi lamaran.');

        $disk = Storage::disk('local');
        $cvPath = $disk->putFile('application-cvs', $validated['cv']);

        if (! is_string($cvPath)) {
            throw new RuntimeException('CV gagal disimpan.');
        }

        try {
            $application = DB::transaction(function () use ($opening, $user, $validated, $cvPath): Application {
                $application = $user->applications()->create([
                    'recruitment_period_id' => $opening->recruitment_period_id,
                    'recruitment_opening_id' => $opening->id,
                    'first_division' => $opening->division,
                    'motivation_letter' => $validated['motivation_letter']
                        ?? 'Mengajukan diri untuk kesempatan bergabung dengan KMID.',
                    'status' => 'submitted',
                ]);

                $application->documents()->create([
                    'document_type' => 'cv',
                    'file_url' => $cvPath,
                ]);

                return $application;
            });
        } catch (Throwable $exception) {
            if ($disk->exists($cvPath) && ! $disk->delete($cvPath)) {
                throw new RuntimeException('CV gagal dibersihkan setelah penyimpanan lamaran gagal.', previous: $exception);
            }

            throw $exception;
        }

        SendApplicationMailJob::dispatch($application->id)->afterCommit();

        $cvDocument = $application->documents()
            ->where('document_type', 'cv')
            ->firstOrFail();

        Notification::send(
            $admins,
            (new NewApplicationNotification(
                $application->id,
                $cvDocument->id,
                $user->name,
                $user->email,
                $opening->title,
            ))->afterCommit(),
        );

        return redirect()->route('recruitment-openings.index')
            ->with('success', 'Lamaran berhasil dikirim. Silakan cek email untuk konfirmasi.');
    }

    public function downloadCv(ApplicationDocument $document): StreamedResponse
    {
        abort_unless($document->document_type === 'cv', 404);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($document->file_url), 404);

        return $disk->download($document->file_url, 'cv-'.$document->application_id.'.pdf');
    }
}
