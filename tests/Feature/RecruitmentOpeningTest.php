<?php

namespace Tests\Feature;

use App\Models\RecruitmentOpening;
use App\Models\RecruitmentPeriod;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecruitmentOpeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_describes_kmid_as_a_programming_community(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Komunitas Programmer UGM')
            ->assertSee('Coding Study Group')
            ->assertDontSee('Islam dan Dakwah');
    }

    public function test_public_page_shows_open_recruitment_only(): void
    {
        $openPeriod = RecruitmentPeriod::factory()->create([
            'name' => 'Open Recruitment KMID',
            'status' => 'open',
        ]);
        $closedPeriod = RecruitmentPeriod::factory()->create([
            'name' => 'Rekrutmen Lama',
            'status' => 'closed',
        ]);
        RecruitmentOpening::factory()->for($openPeriod)->create([
            'title' => 'Web Developer',
        ]);
        RecruitmentOpening::factory()->for($closedPeriod)->create([
            'title' => 'Pendaftaran Sudah Ditutup',
        ]);

        $this->get(route('recruitment-openings.index'))
            ->assertOk()
            ->assertSee('Web Developer')
            ->assertDontSee('Pendaftaran Sudah Ditutup')
            ->assertSee('Open Recruitment KMID');
    }

    public function test_admin_can_create_recruitment_opening_with_poster(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $period = RecruitmentPeriod::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.recruitment-openings.create'))
            ->assertOk()
            ->assertViewIs('recruitment-openings.create');

        $response = $this->post(route('admin.recruitment-openings.store'), [
            ...$this->validOpeningData($period),
            'poster' => UploadedFile::fake()->image('poster.png'),
        ]);

        $response->assertRedirect(route('recruitment-openings.index'));
        $response->assertSessionHas('success');

        $opening = RecruitmentOpening::query()->firstOrFail();
        $this->assertDatabaseHas('recruitment_openings', [
            'id' => $opening->id,
            'recruitment_period_id' => $period->id,
            'division' => 'Web & App Development',
            'contribution_type' => 'Kepengurusan',
        ]);
        Storage::disk('public')->assertExists($opening->poster);
    }

    public function test_admin_can_update_recruitment_opening_and_replace_its_poster(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $period = RecruitmentPeriod::factory()->create();
        $previousPoster = 'recruitment-posters/old-poster.png';
        Storage::disk('public')->put($previousPoster, 'old poster');
        $opening = RecruitmentOpening::factory()->for($period)->create([
            'poster' => $previousPoster,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.recruitment-openings.edit', $opening))
            ->assertOk()
            ->assertViewIs('recruitment-openings.edit');

        $response = $this->put(route('admin.recruitment-openings.update', $opening), [
            ...$this->validOpeningData($period),
            'title' => 'Koordinator Learning & Mentoring',
            'division' => 'Learning & Mentoring',
            'poster' => UploadedFile::fake()->image('new-poster.jpg'),
        ]);

        $response->assertRedirect(route('recruitment-openings.index'));
        $response->assertSessionHas('success');

        $opening->refresh();
        $this->assertDatabaseHas('recruitment_openings', [
            'id' => $opening->id,
            'title' => 'Koordinator Learning & Mentoring',
            'division' => 'Learning & Mentoring',
        ]);
        Storage::disk('public')->assertMissing($previousPoster);
        Storage::disk('public')->assertExists($opening->poster);
    }

    public function test_admin_can_delete_recruitment_opening_and_its_poster(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $period = RecruitmentPeriod::factory()->create();
        $poster = 'recruitment-posters/to-delete.png';
        Storage::disk('public')->put($poster, 'poster');
        $opening = RecruitmentOpening::factory()->for($period)->create([
            'poster' => $poster,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.recruitment-openings.destroy', $opening))
            ->assertRedirect(route('recruitment-openings.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('recruitment_openings', [
            'id' => $opening->id,
        ]);
        Storage::disk('public')->assertMissing($poster);
    }

    public function test_non_admin_cannot_manage_recruitment_openings(): void
    {
        $role = Role::create(['name' => 'user']);
        $user = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($user)
            ->get(route('admin.recruitment-openings.create'))
            ->assertForbidden();
    }

    public function test_invalid_poster_and_contribution_type_are_rejected(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $period = RecruitmentPeriod::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.recruitment-openings.store'), [
                ...$this->validOpeningData($period),
                'division' => 'Syiar & Media',
                'contribution_type' => 'Full-time employee',
                'poster' => UploadedFile::fake()->create('poster.svg', 100, 'image/svg+xml'),
            ])
            ->assertSessionHasErrors(['division', 'contribution_type', 'poster']);

        $this->assertDatabaseCount('recruitment_openings', 0);
        Storage::disk('public')->assertDirectoryEmpty('recruitment-posters');
    }

    private function createAdmin(): User
    {
        $role = Role::create(['name' => 'admin']);

        return User::factory()->create([
            'role_id' => $role->id,
            'level' => 'admin',
        ]);
    }

    /**
     * @return array<string, int|string>
     */
    private function validOpeningData(RecruitmentPeriod $period): array
    {
        return [
            'recruitment_period_id' => $period->id,
            'title' => 'Web Developer',
            'description' => 'Berkontribusi mengembangkan aplikasi dan produk digital komunitas.',
            'division' => 'Web & App Development',
            'location' => 'Sekretariat KMID UGM',
            'benefits' => 'Pelatihan dan pengalaman organisasi.',
            'contribution_type' => 'Kepengurusan',
        ];
    }
}
