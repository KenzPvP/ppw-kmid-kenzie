<?php

namespace App\Models;

use Database\Factories\RecruitmentOpeningFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecruitmentOpening extends Model
{
    /** @use HasFactory<RecruitmentOpeningFactory> */
    use HasFactory;

    public const DIVISIONS = [
        'Web & App Development',
        'Data & AI',
        'UI/UX & Product Design',
        'Infrastructure & DevOps',
        'Learning & Mentoring',
        'Community & Events',
        'Tech for Society',
    ];

    public const CONTRIBUTION_TYPES = [
        'Kepengurusan',
        'Kepanitiaan',
        'Relawan',
    ];

    protected $fillable = [
        'recruitment_period_id',
        'title',
        'description',
        'division',
        'location',
        'poster',
        'benefits',
        'contribution_type',
    ];

    public function recruitmentPeriod(): BelongsTo
    {
        return $this->belongsTo(RecruitmentPeriod::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
