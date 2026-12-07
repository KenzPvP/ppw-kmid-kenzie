<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Open Recruitment | KMID UGM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-50 font-sans text-slate-800 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="grid size-10 place-items-center rounded-lg bg-kmid-blue font-bold text-white">KM</span>
                <span>
                    <span class="block font-extrabold text-slate-900">KMID UGM</span>
                    <span class="block text-xs text-slate-500">Keluarga · Gerak · Dampak</span>
                </span>
            </a>
            <nav class="flex items-center gap-3 text-sm font-semibold">
                <a href="{{ route('home') }}" class="text-slate-600 transition hover:text-kmid-blue">Beranda</a>
                <a href="{{ route('member.index') }}" class="text-slate-600 transition hover:text-kmid-blue">Katalog Member</a>
                @can('access-admin-dashboard')
                    <a href="{{ route('admin.recruitment-openings.create') }}" class="rounded-lg bg-kmid-blue px-4 py-2 text-white transition hover:bg-kmid-blue-hover">
                        Tambah Kesempatan
                    </a>
                @endcan
                @auth
                    <span class="hidden text-slate-500 sm:inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-slate-600 transition hover:text-rose-700">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 transition hover:text-kmid-blue">Masuk Admin</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <section class="mb-10 rounded-2xl border border-blue-100 bg-blue-50 px-6 py-10 sm:px-10">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-kmid-orange-hover">Bertumbuh dan berkontribusi</p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl text-slate-900">Open Recruitment KMID</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600 sm:text-base">
                Temukan kesempatan untuk belajar, berkarya, dan memberi dampak bersama keluarga KMID UGM.
            </p>
        </section>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-800">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if ($openings->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                <h2 class="text-lg font-bold text-slate-900">Belum ada kesempatan yang dibuka</h2>
                <p class="mt-2 text-sm text-slate-500">Pantau halaman ini untuk informasi rekrutmen dan kegiatan KMID berikutnya.</p>
            </div>
        @else
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($openings as $opening)
                    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        @if ($opening->poster)
                            <img src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($opening->poster) }}" alt="Poster {{ $opening->title }}" class="h-48 w-full object-cover">
                        @else
                            <div class="grid h-40 place-items-center bg-blue-50 text-4xl font-bold text-kmid-blue">KMID</div>
                        @endif
                        <div class="space-y-4 p-5">
                            <div class="flex flex-wrap gap-2">
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-800">{{ $opening->division }}</span>
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ $opening->contribution_type }}</span>
                            </div>
                            <div>
                                <h2 class="text-lg font-extrabold text-slate-900">{{ $opening->title }}</h2>
                                <p class="mt-1 text-xs font-semibold text-slate-500">{{ $opening->recruitmentPeriod->name }}</p>
                            </div>
                            <p class="whitespace-pre-line text-sm leading-6 text-slate-600">{{ Illuminate\Support\Str::limit($opening->description, 220) }}</p>
                            <div class="space-y-1 text-xs text-slate-500">
                                <p><span class="font-bold text-slate-700">Lokasi:</span> {{ $opening->location }}</p>
                                @if ($opening->benefits)
                                    <p><span class="font-bold text-slate-700">Yang didapat:</span> {{ $opening->benefits }}</p>
                                @endif
                                <p><span class="font-bold text-slate-700">Periode:</span> {{ $opening->recruitmentPeriod->starts_at->format('d M Y') }} – {{ $opening->recruitmentPeriod->ends_at->format('d M Y') }}</p>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                                @guest
                                    <a href="{{ route('register') }}" class="text-sm font-bold text-kmid-blue transition hover:text-kmid-blue-hover">Bergabung dengan KMID &rarr;</a>
                                @else
                                    <form method="POST" action="{{ route('applications.store', $opening) }}" enctype="multipart/form-data" class="w-full space-y-3 border-t border-slate-100 pt-4">
                                        @csrf
                                        <label class="block text-xs font-semibold text-slate-700">
                                            Unggah CV (PDF, maks. 2 MB)
                                            <input type="file" name="cv" accept="application/pdf,.pdf" required class="mt-1 block w-full text-xs text-slate-600">
                                        </label>
                                        <label class="block text-xs font-semibold text-slate-700">
                                            Motivasi (opsional)
                                            <textarea name="motivation_letter" rows="2" maxlength="5000" class="mt-1 block w-full rounded-lg border border-slate-200 p-2 text-sm">{{ old('motivation_letter') }}</textarea>
                                        </label>
                                        <button type="submit" class="rounded-lg bg-kmid-orange px-4 py-2 text-sm font-bold text-slate-900 transition hover:bg-kmid-orange-hover">
                                            Kirim Lamaran
                                        </button>
                                    </form>
                                @endguest
                                @can('access-admin-dashboard')
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('admin.recruitment-openings.edit', $opening) }}" class="text-xs font-bold text-slate-600 hover:text-emerald-700">Edit</a>
                                        <form method="POST" action="{{ route('admin.recruitment-openings.destroy', $opening) }}" onsubmit="return confirm('Hapus kesempatan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-bold text-rose-600 hover:text-rose-800">Hapus</button>
                                        </form>
                                    </div>
                                @endcan
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">{{ $openings->links() }}</div>
        @endif
    </main>
</body>
</html>
