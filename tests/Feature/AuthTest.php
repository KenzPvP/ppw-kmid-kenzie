<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_login_and_registration_pages(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertViewIs('auth.login');

        $this->get(route('register'))
            ->assertOk()
            ->assertViewIs('auth.register');
    }

    public function test_registration_creates_a_regular_user_even_if_an_admin_role_is_submitted(): void
    {
        $adminRole = Role::create(['name' => 'admin']);

        $response = $this->post(route('register.store'), [
            'name' => 'Akun Baru',
            'email' => 'akun.baru@example.test',
            'password' => 'password-rahasia',
            'password_confirmation' => 'password-rahasia',
            'role_id' => $adminRole->id,
            'level' => 'admin',
        ]);

        $user = User::where('email', 'akun.baru@example.test')->firstOrFail();

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame('user', $user->role->name);
        $this->assertSame('user', $user->level);
        $this->assertTrue(Hash::check('password-rahasia', $user->password));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'akun.baru@example.test',
            'role_id' => $user->role_id,
        ]);
    }

    public function test_admin_login_redirects_to_the_admin_dashboard(): void
    {
        $adminRole = Role::create(['name' => 'admin']);
        $admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'level' => 'admin',
            'password' => 'password-rahasia',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password-rahasia',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_regular_user_login_redirects_to_the_public_homepage(): void
    {
        $userRole = Role::create(['name' => 'user']);
        $user = User::factory()->create([
            'role_id' => $userRole->id,
            'password' => 'password-rahasia',
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password-rahasia',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rejects_an_incorrect_password(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password-salah',
        ])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_registration_rejects_mismatched_password_confirmation(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Akun Gagal',
            'email' => 'akun.gagal@example.test',
            'password' => 'password-rahasia',
            'password_confirmation' => 'konfirmasi-berbeda',
        ])
            ->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', [
            'email' => 'akun.gagal@example.test',
        ]);
    }

    public function test_guest_is_redirected_to_login_from_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_regular_user_cannot_access_admin_dashboard(): void
    {
        $userRole = Role::create(['name' => 'user']);
        $user = User::factory()->create(['role_id' => $userRole->id]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden()
            ->assertSee('Akun ini bukan admin')
            ->assertSee('Keluar dan ganti akun')
            ->assertSee('user');

        $this->get(route('admin.users.index'))
            ->assertForbidden();

        $this->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();

        $this->get(route('login'))
            ->assertOk()
            ->assertViewIs('auth.login');
    }

    public function test_regular_user_does_not_see_admin_dashboard_links(): void
    {
        $userRole = Role::create(['name' => 'user']);
        $user = User::factory()->create(['role_id' => $userRole->id]);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertDontSee('Dashboard Admin')
            ->assertDontSee(route('admin.users.index'));

        $this->get(route('member.index'))
            ->assertDontSee('Dashboard Admin')
            ->assertDontSee(route('admin.users.index'));
    }

    public function test_authenticated_regular_user_can_log_out_from_public_pages(): void
    {
        $userRole = Role::create(['name' => 'user']);
        $user = User::factory()->create(['role_id' => $userRole->id]);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertSee('Keluar')
            ->assertSee(route('logout'));

        $this->get(route('member.index'))
            ->assertSee('Keluar')
            ->assertSee(route('logout'));

        $this->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();

        $this->get(route('login'))
            ->assertOk()
            ->assertViewIs('auth.login');
    }

    public function test_authenticated_admin_can_log_out(): void
    {
        $adminRole = Role::create(['name' => 'admin']);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);

        $this->actingAs($admin)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
