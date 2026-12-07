<?php

namespace Tests\Feature;

use App\Jobs\KirimEmailSelamatDatang;
use App\Mail\LoginBaruMail;
use App\Mail\SelamatDatangMail;
use App\Models\Role;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class GoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_redirect_google_menambahkan_parameter_hd_mail_ugm(): void
    {
        $response = $this->get('/auth/google');

        $response->assertRedirect();
        $location = $response->headers->get('Location');
        $this->assertNotNull($location);
        $this->assertStringContainsString('hd=mail.ugm.ac.id', $location);
    }

    public function test_user_baru_email_ugm_bisa_login_dengan_google(): void
    {
        Queue::fake();
        Notification::fake();
        Mail::fake();

        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['description' => 'Admin']);
        $admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'level' => 'admin',
        ]);

        Socialite::fake('google', (new SocialiteUser)->map([
            'id' => '1234567890',
            'name' => 'Mahasiswa Uji UGM',
            'email' => 'mahasiswa.uji@mail.ugm.ac.id',
            'avatar' => 'https://example.com/a.png',
        ]));

        $this->get('/auth/google/callback')->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'mahasiswa.uji@mail.ugm.ac.id',
            'google_id' => '1234567890',
            'level' => 'user',
        ]);

        Queue::assertPushed(KirimEmailSelamatDatang::class);
        Notification::assertSentTo($admin, UserBaruNotification::class);
        Mail::assertQueued(LoginBaruMail::class, function (LoginBaruMail $mail) {
            return $mail->user->email === 'mahasiswa.uji@mail.ugm.ac.id'
                && $mail->ipAddress !== '';
        });
    }

    public function test_user_non_ugm_ditolak_saat_callback(): void
    {
        Queue::fake();
        Mail::fake();

        Socialite::fake('google', (new SocialiteUser)->map([
            'id' => '999999999',
            'name' => 'Pengguna Gmail',
            'email' => 'pengguna@gmail.com',
            'avatar' => 'https://example.com/b.png',
        ]));

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('/login');
        $response->assertSessionHas('error');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'pengguna@gmail.com']);
        Queue::assertNothingPushed();
        Mail::assertNothingQueued();
    }

    public function test_user_lama_tetap_mendapat_login_baru_mail_via_queue(): void
    {
        Queue::fake();
        Notification::fake();
        Mail::fake();

        $userRole = Role::firstOrCreate(['name' => 'user'], ['description' => 'User']);
        $existingUser = User::factory()->create([
            'email' => 'lama@mail.ugm.ac.id',
            'google_id' => '55555',
            'role_id' => $userRole->id,
            'level' => 'user',
        ]);

        Socialite::fake('google', (new SocialiteUser)->map([
            'id' => '55555',
            'name' => 'User Lama',
            'email' => 'lama@mail.ugm.ac.id',
            'avatar' => 'https://example.com/c.png',
        ]));

        $this->get('/auth/google/callback')->assertRedirect('/dashboard');

        Queue::assertNotPushed(KirimEmailSelamatDatang::class);
        Notification::assertNothingSent();
        Mail::assertQueued(LoginBaruMail::class, function (LoginBaruMail $mail) use ($existingUser) {
            return $mail->user->is($existingUser);
        });
    }

    public function test_halaman_dashboard_wajib_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_selamat_datang_mail_menggunakan_markdown_dan_merender_konten(): void
    {
        $user = User::factory()->make([
            'name' => 'Kenzie Ahmad Haidar',
            'email' => 'kenzie@mail.ugm.ac.id',
        ]);

        $mailable = new SelamatDatangMail($user);
        $mailable->assertSeeInHtml('Kenzie Ahmad Haidar');
        $mailable->assertSeeInHtml('kenzie@mail.ugm.ac.id');
        $mailable->assertSeeInHtml('Buka Dashboard');
    }

    public function test_admin_melihat_badge_notifikasi_dan_dapat_tandai_semua_dibaca(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['description' => 'Admin']);
        $admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'level' => 'admin',
        ]);
        $newUser = User::factory()->create(['email' => 'baru@mail.ugm.ac.id']);

        $admin->notifyNow(new UserBaruNotification($newUser));
        $this->assertEquals(1, $admin->unreadNotifications()->count());

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Tandai semua dibaca');

        $this->actingAs($admin)
            ->post('/notifikasi/baca-semua')
            ->assertRedirect();

        $this->assertEquals(0, $admin->fresh()->unreadNotifications()->count());
    }
}
