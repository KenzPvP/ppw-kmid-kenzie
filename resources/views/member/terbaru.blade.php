<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>5 Member Terbaru | KMID</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col font-sans">
    <div class="max-w-4xl mx-auto px-4 py-10 w-full flex-1">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 mb-8 border-b border-slate-200">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 font-mono uppercase tracking-wider mb-2">
                    SOAL 2: 5 Member Terbaru
                </span>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">5 Member &amp; Pendaftar Terbaru</h1>
                <p class="text-xs text-slate-500 mt-1">Daftar mahasiswa yang paling baru mendaftar pada sistem KMID</p>
            </div>
            <a href="{{ route('member.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold rounded-xl shadow-sm transition-all self-start sm:self-auto">
                <span>&larr; Kembali ke Katalog Member</span>
            </a>
        </div>

        <!-- 5 Member Cards List -->
        <div class="space-y-4">
            @foreach ($latestMembers as $index => $item)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start sm:items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-kmid-blue text-white font-mono font-bold text-lg flex items-center justify-center shrink-0">
                            0{{ $index + 1 }}
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <h3 class="text-base font-bold text-slate-900">{{ $item->name }}</h3>
                                @if($item->role?->name === 'superadmin')
                                    <span class="text-[11px] px-2.5 py-0.5 rounded-full font-semibold bg-rose-100 text-rose-700 border border-rose-200">Superadmin</span>
                                @elseif($item->role?->name === 'admin')
                                    <span class="text-[11px] px-2.5 py-0.5 rounded-full font-semibold bg-sky-100 text-sky-700 border border-sky-200">Admin</span>
                                @else
                                    <span class="text-[11px] px-2.5 py-0.5 rounded-full font-semibold bg-emerald-100 text-emerald-700 border border-emerald-200">User Biasa</span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500 flex flex-wrap gap-x-3 gap-y-1">
                                <span><strong>NIM:</strong> <span class="font-mono">{{ $item->profile?->nim ?? '-' }}</span></span>
                                <span>&bull;</span>
                                <span><strong>Jurusan:</strong> {{ $item->profile?->major ?? '-' }} ({{ $item->profile?->faculty ?? '-' }})</span>
                            </p>
                            <p class="text-xs text-slate-600 mt-1">
                                <span class="font-semibold text-slate-700">Divisi Pilihan:</span> {{ $item->application?->first_division ?? 'Divisi Umum' }}
                            </p>
                        </div>
                    </div>

                    <div class="text-right sm:border-l sm:border-slate-100 sm:pl-6 shrink-0">
                        <span class="text-[11px] text-slate-400 uppercase font-mono block">Terdaftar</span>
                        <strong class="text-xs text-slate-800">{{ $item->created_at?->translatedFormat('d F Y') }}</strong>
                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $item->created_at?->diffForHumans() }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
