<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecruitmentPeriod extends Model
{
    use HasFactory;

    protected $table = 'recruitment_periods';

    protected $fillable = [
        'name',
        'starts_at',
        'ends_at',
        'commitment_template_url',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'date',
            'ends_at' => 'date',
        ];
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function openings(): HasMany
    {
        return $this->hasMany(RecruitmentOpening::class);
    }
}
