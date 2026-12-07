<div class="mx-auto max-w-3xl space-y-6">
    <section class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <label for="recruitment_period_id" class="mb-1.5 block text-sm font-bold text-slate-700">Periode rekrutmen</label>
            <select id="recruitment_period_id" name="recruitment_period_id" required class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-kmid-blue focus:outline-none focus:ring-4 focus:ring-kmid-blue/10">
                <option value="">Pilih periode rekrutmen</option>
                @foreach ($periods as $period)
                    <option value="{{ $period->id }}" @selected((string) old('recruitment_period_id', $opening->recruitment_period_id) === (string) $period->id)>
                        {{ $period->name }} ({{ $period->status }})
                    </option>
                @endforeach
            </select>
            @error('recruitment_period_id') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="title" class="mb-1.5 block text-sm font-bold text-slate-700">Nama peran / kesempatan</label>
            <input id="title" name="title" value="{{ old('title', $opening->title) }}" required maxlength="255" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-kmid-blue focus:outline-none focus:ring-4 focus:ring-kmid-blue/10">
            @error('title') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="division" class="mb-1.5 block text-sm font-bold text-slate-700">Divisi KMID</label>
                <select id="division" name="division" required class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-kmid-blue focus:outline-none focus:ring-4 focus:ring-kmid-blue/10">
                    <option value="">Pilih divisi</option>
                    @foreach (\App\Models\RecruitmentOpening::DIVISIONS as $division)
                        <option value="{{ $division }}" @selected(old('division', $opening->division) === $division)>{{ $division }}</option>
                    @endforeach
                </select>
                @error('division') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="contribution_type" class="mb-1.5 block text-sm font-bold text-slate-700">Jenis kontribusi</label>
                <select id="contribution_type" name="contribution_type" required class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-kmid-blue focus:outline-none focus:ring-4 focus:ring-kmid-blue/10">
                    <option value="">Pilih jenis kontribusi</option>
                    @foreach (\App\Models\RecruitmentOpening::CONTRIBUTION_TYPES as $type)
                        <option value="{{ $type }}" @selected(old('contribution_type', $opening->contribution_type) === $type)>{{ $type }}</option>
                    @endforeach
                </select>
                @error('contribution_type') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="location" class="mb-1.5 block text-sm font-bold text-slate-700">Lokasi kegiatan</label>
            <input id="location" name="location" value="{{ old('location', $opening->location) }}" required maxlength="255" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-kmid-blue focus:outline-none focus:ring-4 focus:ring-kmid-blue/10">
            @error('location') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" class="mb-1.5 block text-sm font-bold text-slate-700">Deskripsi peran dan kualifikasi</label>
            <textarea id="description" name="description" rows="6" required class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-kmid-blue focus:outline-none focus:ring-4 focus:ring-kmid-blue/10">{{ old('description', $opening->description) }}</textarea>
            @error('description') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="benefits" class="mb-1.5 block text-sm font-bold text-slate-700">Manfaat / dukungan kegiatan <span class="font-normal text-slate-400">(opsional)</span></label>
            <textarea id="benefits" name="benefits" rows="3" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-kmid-blue focus:outline-none focus:ring-4 focus:ring-kmid-blue/10">{{ old('benefits', $opening->benefits) }}</textarea>
            @error('benefits') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="poster" class="mb-1.5 block text-sm font-bold text-slate-700">Poster rekrutmen <span class="font-normal text-slate-400">(JPG, PNG, atau WebP, maks. 2 MB)</span></label>
            <input id="poster" name="poster" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-slate-300 bg-white text-sm file:mr-4 file:border-0 file:bg-blue-50 file:px-4 file:py-3 file:font-bold file:text-kmid-blue">
            @error('poster') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
            @if ($opening->poster)
                <img src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($opening->poster) }}" alt="Poster saat ini" class="mt-3 h-32 rounded-xl object-cover">
                <p class="mt-1 text-xs text-slate-500">Kosongkan jika tidak ingin mengganti poster.</p>
            @endif
        </div>
    </section>

    <div class="flex flex-wrap justify-end gap-3">
        <a href="{{ route('recruitment-openings.index') }}" class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Batal</a>
        <button type="submit" class="rounded-lg bg-kmid-orange px-5 py-3 text-sm font-bold text-slate-900 transition hover:bg-kmid-orange-hover">Simpan Kesempatan</button>
    </div>
</div>
