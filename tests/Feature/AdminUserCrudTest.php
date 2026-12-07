<?php

namespace Tests\Feature;

use App\Mail\ApplicationStatusUpdatedMail;
use App\Models\Application;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\MemberSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminUserCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MemberSeeder::class);
        $this->actingAs(User::whereHas('role', fn ($query) => $query->whereIn('name', ['admin', 'superadmin']))->firstOrFail());
    }

    /**
     * Test index dashboard admin menampilkan daftar user.
     */
    public function test_admin_can_view_user_list_dashboard(): void
    {
        $response = $this->get(route('admin.users.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.users.index');
        $response->assertViewHas(['users', 'roles', 'stats']);
    }

    /**
     * Test form create dapat diakses.
     */
    public function test_admin_can_view_create_user_form(): void
    {
        $response = $this->get(route('admin.users.create'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.users.create');
        $response->assertViewHas('roles');
    }

    /**
     * Test pembuatan user baru (Store / Create).
     */
    public function test_admin_can_store_new_user(): void
    {
        $userRole = Role::where('name', 'user')->first();

        $payload = [
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@mail.ugm.ac.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_id' => $userRole->id,
            'nim' => '24/999999/SV/99999',
            'faculty' => 'Sekolah Vokasi',
            'major' => 'Teknologi Rekayasa Perangkat Lunak',
            'batch_year' => 2024,
            'phone_number' => '081299998888',
            'address' => 'Pogung Baru, Sleman',
            'first_division' => 'Web & App Development',
            'status' => 'submitted',
        ];

        $response = $this->post(route('admin.users.store'), $payload);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@mail.ugm.ac.id',
            'role_id' => $userRole->id,
            'level' => 'user',
        ]);

        $this->assertDatabaseHas('user_profiles', [
            'nim' => '24/999999/SV/99999',
            'major' => 'Teknologi Rekayasa Perangkat Lunak',
        ]);
    }

    /**
     * Test menampilkan detail user (Show / Read).
     */
    public function test_admin_can_view_user_detail(): void
    {
        $user = User::first();

        $response = $this->get(route('admin.users.show', $user->id));

        $response->assertStatus(200);
        $response->assertViewIs('admin.users.show');
        $response->assertSee($user->name);
    }

    /**
     * Test form edit user dapat diakses.
     */
    public function test_admin_can_view_edit_user_form(): void
    {
        $user = User::first();

        $response = $this->get(route('admin.users.edit', $user->id));

        $response->assertStatus(200);
        $response->assertViewIs('admin.users.edit');
        $response->assertViewHas(['user', 'roles']);
    }

    /**
     * Test pembaruan data user (Update).
     */
    public function test_admin_can_update_user(): void
    {
        $user = User::first();
        $adminRole = Role::where('name', 'admin')->first();

        $payload = [
            'name' => 'Nama User Terupdate',
            'email' => $user->email,
            'role_id' => $adminRole->id,
            'nim' => $user->profile?->nim ?? '24/111111/TK/11111',
            'faculty' => 'Fakultas Teknik',
            'major' => 'Teknik Elektro',
            'batch_year' => 2023,
            'phone_number' => '081234567899',
            'address' => 'Sleman, DIY',
            'first_division' => 'Community & Events',
            'status' => 'accepted',
        ];

        $response = $this->put(route('admin.users.update', $user->id), $payload);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama User Terupdate',
            'role_id' => $adminRole->id,
            'level' => 'admin',
        ]);
    }

    public function test_status_change_to_rejected_queues_a_custom_email(): void
    {
        $application = Application::query()->where('status', 'submitted')->firstOrFail();
        $user = $application->user()->firstOrFail();
        $profile = $user->profile;
        $role = Role::findOrFail($user->role_id);
        Mail::fake();

        $this->put(route('admin.users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'role_id' => $role->id,
            'nim' => $profile->nim,
            'faculty' => $profile->faculty,
            'major' => $profile->major,
            'batch_year' => $profile->batch_year,
            'first_division' => $application->first_division,
            'status' => 'rejected',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => 'rejected',
        ]);
        Mail::assertQueued(ApplicationStatusUpdatedMail::class);
    }

    public function test_admin_cannot_assign_a_legacy_division(): void
    {
        $user = User::whereHas('application')->firstOrFail();

        $response = $this->put(route('admin.users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'role_id' => $user->role_id,
            'nim' => $user->profile->nim,
            'faculty' => $user->profile->faculty,
            'major' => $user->profile->major,
            'batch_year' => $user->profile->batch_year,
            'first_division' => 'Syiar & Media',
            'status' => 'submitted',
        ]);

        $response->assertSessionHasErrors(['first_division']);
    }

    /**
     * Test penghapusan user (Delete / Destroy).
     */
    public function test_admin_can_delete_user(): void
    {
        $user = User::latest()->first();
        $userId = $user->id;

        $response = $this->delete(route('admin.users.destroy', $userId));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('users', [
            'id' => $userId,
        ]);
    }
}
