<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MemberSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberRecruitmentTest extends TestCase
{
    use RefreshDatabase;

    /**
     * SOAL 1: Buatkan seeder yang memuat minimal 20 data.
     */
    public function test_seeder_populates_at_least_20_members(): void
    {
        $this->seed(MemberSeeder::class);

        $memberCount = User::whereNotNull('role_id')->count();
        $this->assertGreaterThanOrEqual(20, $memberCount);
    }

    /**
     * SOAL 2: TAMPILKAN 5 MEMBER / PENDAFTAR TERBARU.
     */
    public function test_displays_latest_5_members(): void
    {
        $this->seed(MemberSeeder::class);

        $response = $this->get('/member/terbaru');
        $response->assertStatus(200);
        $response->assertViewHas('latestMembers');

        $latest = $response->viewData('latestMembers');
        $this->assertCount(5, $latest);
    }

    /**
     * SOAL 3: FILTER BERDASARKAN ROLE.
     */
    public function test_filter_members_by_role(): void
    {
        $this->seed(MemberSeeder::class);

        $response = $this->get('/member?role=admin');
        $response->assertStatus(200);
        $response->assertViewHas('members');

        $members = $response->viewData('members');
        foreach ($members as $member) {
            $this->assertEquals('admin', $member->role->name);
        }
    }

    /**
     * SOAL 4: TAMPILKAN STATISTIK MEMBER.
     */
    public function test_member_statistics_are_calculated(): void
    {
        $this->seed(MemberSeeder::class);

        $response = $this->get('/member');
        $response->assertStatus(200);
        $response->assertViewHas('statistics');

        $stats = $response->viewData('statistics');
        $this->assertArrayHasKey('total_members', $stats);
        $this->assertArrayHasKey('total_user_biasa', $stats);
        $this->assertArrayHasKey('total_admin', $stats);
        $this->assertArrayHasKey('total_superadmin', $stats);
        $this->assertArrayHasKey('total_kas_format', $stats);
    }

    /**
     * SOAL 5: PENCARIAN MEMBER.
     */
    public function test_search_member_by_name_or_keyword(): void
    {
        $this->seed(MemberSeeder::class);

        $response = $this->get('/member?cari=Fadhil');
        $response->assertStatus(200);
        $response->assertSee('Ahmad Fadhil Prasetya');
        $response->assertSee('value="Fadhil"', false);

        $emptyResponse = $this->get('/member?cari=NamaTidakAda99999');
        $emptyResponse->assertStatus(200);
        $emptyResponse->assertSee('Data Member Tidak Ditemukan');
    }
}
