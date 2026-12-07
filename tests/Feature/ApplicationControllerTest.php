<?php

namespace Tests\Feature;

use App\Jobs\SendApplicationMailJob;
use App\Mail\ApplicationReceivedMail;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\RecruitmentOpening;
use App\Models\RecruitmentPeriod;
use App\Models\Role;
use App\Models\User;
use App\Notifications\NewApplicationNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ApplicationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_apply_and_queue_confirmation_and_admin_notification(): void
    {
        Storage::fake('local');
        Queue::fake();
        Notification::fake();
        $applicant = User::factory()->create();
        $admin = $this->createAdmin();
        $opening = $this->createOpening();

        $response = $this->actingAs($applicant)->post(route('applications.store', $opening), [
            'cv' => UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.4\nResume\n%%EOF"),
            'motivation_letter' => 'Tertarik berkontribusi di KMID.',
        ]);

        $response->assertRedirect(route('recruitment-openings.index'));
        $response->assertSessionHas('success');

        $application = Application::query()->where('user_id', $applicant->id)->firstOrFail();
        $this->assertSame($opening->id, $application->recruitment_opening_id);
        $this->assertSame('submitted', $application->status);

        $document = ApplicationDocument::query()
            ->where('application_id', $application->id)
            ->where('document_type', 'cv')
            ->firstOrFail();
        Storage::disk('local')->assertExists($document->file_url);
        Queue::assertPushed(SendApplicationMailJob::class);
        Notification::assertSentTo($admin, NewApplicationNotification::class);
    }

    public function test_guest_is_redirected_to_login_before_applying(): void
    {
        $opening = $this->createOpening();

        $this->post(route('applications.store', $opening))
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_user_cannot_apply_to_a_closed_recruitment_period(): void
    {
        Storage::fake('local');
        $applicant = User::factory()->create();
        $opening = $this->createOpening('closed');

        $this->actingAs($applicant)
            ->post(route('applications.store', $opening), [
                'cv' => UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.4\nResume\n%%EOF"),
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('applications', 0);
        Storage::disk('local')->assertDirectoryEmpty('application-cvs');
    }

    public function test_invalid_cv_is_rejected_before_application_is_created(): void
    {
        Storage::fake('local');
        $applicant = User::factory()->create();
        $this->createAdmin();
        $opening = $this->createOpening();

        $this->actingAs($applicant)
            ->post(route('applications.store', $opening), [
                'cv' => UploadedFile::fake()->createWithContent('cv.txt', 'Not a PDF'),
            ])
            ->assertSessionHasErrors('cv');

        $this->assertDatabaseCount('applications', 0);
        $this->assertDatabaseCount('application_documents', 0);
        Storage::disk('local')->assertDirectoryEmpty('application-cvs');
    }

    public function test_user_cannot_apply_twice_in_the_same_recruitment_period(): void
    {
        Storage::fake('local');
        $applicant = User::factory()->create();
        $opening = $this->createOpening();
        Application::create([
            'recruitment_period_id' => $opening->recruitment_period_id,
            'user_id' => $applicant->id,
            'first_division' => $opening->division,
            'motivation_letter' => 'Lamaran sebelumnya.',
            'status' => 'submitted',
        ]);

        $this->actingAs($applicant)
            ->post(route('applications.store', $opening), [
                'cv' => UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.4\nResume\n%%EOF"),
            ])
            ->assertSessionHasErrors('application');

        $this->assertDatabaseCount('applications', 1);
        Storage::disk('local')->assertDirectoryEmpty('application-cvs');
    }

    public function test_cv_download_requires_a_valid_temporary_signature(): void
    {
        Storage::fake('local');
        $applicant = User::factory()->create();
        $opening = $this->createOpening();
        $application = Application::create([
            'recruitment_period_id' => $opening->recruitment_period_id,
            'recruitment_opening_id' => $opening->id,
            'user_id' => $applicant->id,
            'first_division' => $opening->division,
            'motivation_letter' => 'Lamaran KMID.',
            'status' => 'submitted',
        ]);
        $path = 'application-cvs/cv.pdf';
        Storage::disk('local')->put($path, "%PDF-1.4\nResume\n%%EOF");
        $document = $application->documents()->create([
            'document_type' => 'cv',
            'file_url' => $path,
        ]);

        $url = URL::temporarySignedRoute(
            'applications.cv.download',
            now()->addMinutes(10),
            ['document' => $document->id],
        );

        $this->get($url)->assertDownload('cv-'.$application->id.'.pdf');
        $this->get(route('applications.cv.download', $document))->assertForbidden();
    }

    public function test_admin_dashboard_displays_database_application_notifications(): void
    {
        $admin = $this->createAdmin();
        $applicant = User::factory()->create(['name' => 'Kenzie Pelamar']);
        $opening = $this->createOpening();
        $application = Application::create([
            'recruitment_period_id' => $opening->recruitment_period_id,
            'recruitment_opening_id' => $opening->id,
            'user_id' => $applicant->id,
            'first_division' => $opening->division,
            'motivation_letter' => 'Lamaran KMID.',
            'status' => 'submitted',
        ]);
        $document = $application->documents()->create([
            'document_type' => 'cv',
            'file_url' => 'application-cvs/cv.pdf',
        ]);

        Notification::sendNow($admin, new NewApplicationNotification(
            $application->id,
            $document->id,
            $applicant->name,
            $applicant->email,
            $opening->title,
        ));

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Notifikasi Lamaran Terbaru')
            ->assertSee('Kenzie Pelamar melamar untuk '.$opening->title)
            ->assertSee('Unduh CV');
    }

    public function test_confirmation_email_contains_a_temporary_signed_cv_link(): void
    {
        Storage::fake('local');
        Mail::fake();
        $applicant = User::factory()->create();
        $opening = $this->createOpening();
        $application = Application::create([
            'recruitment_period_id' => $opening->recruitment_period_id,
            'recruitment_opening_id' => $opening->id,
            'user_id' => $applicant->id,
            'first_division' => $opening->division,
            'motivation_letter' => 'Lamaran KMID.',
            'status' => 'submitted',
        ]);
        $path = 'application-cvs/cv.pdf';
        Storage::disk('local')->put($path, "%PDF-1.4\nResume\n%%EOF");
        $application->documents()->create([
            'document_type' => 'cv',
            'file_url' => $path,
        ]);

        (new SendApplicationMailJob($application->id))->handle();

        Mail::assertSent(ApplicationReceivedMail::class, function (ApplicationReceivedMail $mail) use ($applicant): bool {
            $content = $mail->render();

            return $mail->hasTo($applicant->email)
                && str_contains($content, 'Unduh CV')
                && str_contains($content, 'signature=');
        });
    }

    private function createAdmin(): User
    {
        $role = Role::create(['name' => 'admin']);

        return User::factory()->create([
            'role_id' => $role->id,
            'level' => 'admin',
        ]);
    }

    private function createOpening(string $periodStatus = 'open'): RecruitmentOpening
    {
        $period = RecruitmentPeriod::factory()->create(['status' => $periodStatus]);

        return RecruitmentOpening::factory()->for($period)->create([
            'title' => 'Pengembang Web KMID',
            'division' => 'Web & App Development',
        ]);
    }
}
