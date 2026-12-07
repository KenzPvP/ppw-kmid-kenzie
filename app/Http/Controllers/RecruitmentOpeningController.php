<?php

namespace App\Http\Controllers;

use App\Models\RecruitmentOpening;
use App\Models\RecruitmentPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class RecruitmentOpeningController extends Controller
{
    public function index(): View
    {
        $query = RecruitmentOpening::query()
            ->with('recruitmentPeriod')
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if (! auth()->user()?->can('access-admin-dashboard')) {
            $query->whereHas('recruitmentPeriod', function ($periods): void {
                $periods->where('status', 'open');
            });
        }

        return view('recruitment-openings.index', [
            'openings' => $query->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('recruitment-openings.create', [
            'opening' => new RecruitmentOpening,
            'periods' => RecruitmentPeriod::query()->orderByDesc('starts_at')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedOpeningData($request);
        $poster = $validated['poster'] ?? null;
        unset($validated['poster']);

        if ($poster instanceof UploadedFile) {
            $validated['poster'] = $this->storePoster($poster);
        }

        try {
            RecruitmentOpening::create($validated);
        } catch (Throwable $exception) {
            if (isset($validated['poster'])) {
                $this->deletePoster($validated['poster']);
            }

            throw $exception;
        }

        return redirect()->route('recruitment-openings.index')
            ->with('success', 'Kesempatan bergabung berhasil ditambahkan.');
    }

    public function edit(RecruitmentOpening $recruitmentOpening): View
    {
        return view('recruitment-openings.edit', [
            'opening' => $recruitmentOpening,
            'periods' => RecruitmentPeriod::query()->orderByDesc('starts_at')->get(),
        ]);
    }

    public function update(Request $request, RecruitmentOpening $recruitmentOpening): RedirectResponse
    {
        $validated = $this->validatedOpeningData($request);
        $poster = $validated['poster'] ?? null;
        $previousPoster = $recruitmentOpening->poster;
        unset($validated['poster']);

        if ($poster instanceof UploadedFile) {
            $validated['poster'] = $this->storePoster($poster);
        }

        try {
            $recruitmentOpening->update($validated);
        } catch (Throwable $exception) {
            if (isset($validated['poster'])) {
                $this->deletePoster($validated['poster']);
            }

            throw $exception;
        }

        if ($poster instanceof UploadedFile && $previousPoster !== null) {
            $this->deletePoster($previousPoster);
        }

        return redirect()->route('recruitment-openings.index')
            ->with('success', 'Kesempatan bergabung berhasil diperbarui.');
    }

    public function destroy(RecruitmentOpening $recruitmentOpening): RedirectResponse
    {
        $poster = $recruitmentOpening->poster;
        $recruitmentOpening->delete();

        if ($poster !== null) {
            $this->deletePoster($poster);
        }

        return redirect()->route('recruitment-openings.index')
            ->with('success', 'Kesempatan bergabung berhasil dihapus.');
    }

    /**
     * @return array{recruitment_period_id: int, title: string, description: string, division: string, location: string, poster: UploadedFile|null, benefits: string|null, contribution_type: string}
     */
    private function validatedOpeningData(Request $request): array
    {
        return $request->validate([
            'recruitment_period_id' => ['required', 'integer', 'exists:recruitment_periods,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'division' => ['required', 'string', Rule::in(RecruitmentOpening::DIVISIONS)],
            'location' => ['required', 'string', 'max:255'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'benefits' => ['nullable', 'string', 'max:5000'],
            'contribution_type' => ['required', 'string', Rule::in(RecruitmentOpening::CONTRIBUTION_TYPES)],
        ]);
    }

    private function storePoster(UploadedFile $poster): string
    {
        $path = $poster->store('recruitment-posters', 'public');

        if ($path === false) {
            throw new RuntimeException('Poster rekrutmen gagal disimpan.');
        }

        return $path;
    }

    private function deletePoster(string $path): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('Poster rekrutmen gagal dihapus.');
        }
    }
}
