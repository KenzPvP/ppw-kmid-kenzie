<?php

namespace Database\Factories;

use App\Models\RecruitmentOpening;
use App\Models\RecruitmentPeriod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RecruitmentOpening>
 */
class RecruitmentOpeningFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'recruitment_period_id' => RecruitmentPeriod::factory(),
            'title' => fake()->jobTitle(),
            'description' => fake()->paragraphs(3, true),
            'division' => fake()->randomElement(RecruitmentOpening::DIVISIONS),
            'location' => 'Sekretariat KMID UGM',
            'poster' => null,
            'benefits' => fake()->sentence(),
            'contribution_type' => fake()->randomElement(RecruitmentOpening::CONTRIBUTION_TYPES),
        ];
    }
}
