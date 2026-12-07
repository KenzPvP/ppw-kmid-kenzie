<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penerimaan Member Baru & Manajemen Role | KMID</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">
    <!-- Header Navigation Bar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-lg bg-kmid-blue flex items-center justify-center text-white font-bold text-sm">
                        KM
                    </div>
                    <div>
                        <h1 class="text-base font-bold text-slate-900 tracking-tight leading-none group-hover:text-emerald-600 transition-colors">
                            KMID <span class="text-xs font-normal text-slate-500">&middot; Penerimaan Member</span>
                        </h1>
                        <p class="text-[11px] text-slate-400 font-medium">UGM Organization</p>
                    </div>
                </a>
            </div>

            <nav class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-all">
                    Beranda
                </a>
                <a href="{{ route('member.index') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 transition-all">
                    Katalog Member
                </a>
                <a href="{{ route('member.terbaru') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-all">
                    5 Member Terbaru
                </a>
                <a href="{{ route('recruitment-openings.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-all">
                    Open Recruitment
                </a>
                @can('access-admin-dashboard')
                    <a href="{{ route('admin.users.index') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-bold bg-kmid-blue text-white hover:bg-kmid-blue-hover transition-colors flex items-center gap-1.5">
                        <span>Dashboard Admin (CRUD)</span>
                        <span class="text-emerald-400">&rarr;</span>
                    </a>
                @endcan
                @auth
                    <span class="text-xs text-slate-500">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3.5 py-1.5 rounded-xl text-xs font-bold border border-slate-200 text-slate-700 hover:bg-slate-100 transition-all">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-bold bg-kmid-orange text-slate-900 hover:bg-kmid-orange-hover transition-colors">
                        Masuk Admin
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Main Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full space-y-8">
        <!-- SOAL 2: HIGHLIGHT 5 MEMBER TERBARU (Tailwind Grid Cards) -->
        <section class="rounded-2xl border border-blue-100 bg-blue-50 p-6 md:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-white text-kmid-blue border border-blue-100 uppercase tracking-wider mb-2">
                        SOAL 2: 5 Member Terbaru
                    </span>
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900">Member &amp; Calon Anggota Paling Baru</h2>
                    <p class="text-xs text-slate-600 mt-1">5 pendaftar terkini yang bergabung dalam sistem rekrutmen KMID</p>
                </div>
                <a href="{{ route('member.terbaru') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-kmid-blue hover:bg-kmid-blue-hover text-xs font-semibold text-white transition-colors self-start sm:self-auto">
                    <span>Lihat Halaman Khusus</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <!-- 5 Latest Member Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3.5">
                @forelse ($latestMembers as $index => $latest)
                    <div class="bg-white rounded-xl p-4 border border-slate-200 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <span class="w-6 h-6 rounded-lg bg-blue-50 text-kmid-blue text-[11px] font-bold flex items-center justify-center">
                                    0{{ $index + 1 }}
                                </span>
                                @if($latest->role?->name === 'superadmin')
                                    <span class="text-[10px] px-2 py-0.5 rounded-md font-semibold bg-rose-500/20 text-rose-300 border border-rose-500/30">Superadmin</span>
                                @elseif($latest->role?->name === 'admin')
                                    <span class="text-[10px] px-2 py-0.5 rounded-md font-semibold bg-sky-500/20 text-sky-300 border border-sky-500/30">Admin</span>
                                @else
                                    <span class="text-[10px] px-2 py-0.5 rounded-md font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">User</span>
                                @endif
                            </div>
                            <h4 class="font-bold text-sm text-slate-900 line-clamp-1 mb-1">{{ $latest->name }}</h4>
                            <p class="text-xs text-slate-500 font-mono">{{ $latest->profile?->nim ?? '-' }}</p>
                            <p class="text-xs text-slate-600 mt-1 line-clamp-1">{{ $latest->application?->first_division ?? 'Divisi Umum' }}</p>
                        </div>
                        <div class="mt-3 pt-2.5 border-t border-slate-100 text-[10px] text-slate-500">
                            {{ $latest->created_at?->diffForHumans() }}
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 col-span-5 text-center py-4">Belum ada data member terbaru.</p>
                @endforelse
            </div>
        </section>

        <!-- SOAL 3 & SOAL 5: FILTER ROLE & FORM PENCARIAN -->
        <section class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <span class="text-xs font-mono font-bold text-slate-500 uppercase tracking-wider">
                        SOAL 3 &middot; Filter Role &nbsp;|&nbsp; SOAL 5 &middot; Form Pencarian
                    </span>
                    <h2 class="text-xl font-bold text-slate-900 tracking-tight">Katalog Member &amp; Calon Anggota KMID</h2>
                </div>
            </div>

            <!-- Toolbar Pencarian & Filter -->
            <form action="{{ route('member.index') }}" method="GET" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row gap-3 items-center justify-between">
                <!-- SOAL 5: Form Input Text + Tombol Cari -->
                <div class="relative flex-1 w-full">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input 
                        type="text" 
                        name="cari" 
                        class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                        placeholder="Cari berdasarkan nama, NIM, email, atau jurusan..." 
                        value="{{ $keyword }}"
                    >
                </div>

                <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                    <!-- SOAL 3: Dropdown Pilihan Role -->
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Role:</label>
                    <select 
                        name="role" 
                        onchange="this.form.submit()" 
                        class="px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                        <option value="semua" {{ $currentRole === 'semua' ? 'selected' : '' }}>Semua Role (Default)</option>
                        @foreach ($roles as $r)
                            <option value="{{ $r->name }}" {{ $currentRole === $r->name ? 'selected' : '' }}>
                                {{ ucfirst($r->name) }} @if($r->name === 'user') (User Biasa) @endif
                            </option>
                        @endforeach
                    </select>

                    <!-- Filter Status -->
                    <select 
                        name="status" 
                        onchange="this.form.submit()" 
                        class="px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                        <option value="semua" {{ $currentStatus === 'semua' ? 'selected' : '' }}>Semua Status</option>
                        <option value="accepted" {{ $currentStatus === 'accepted' ? 'selected' : '' }}>Accepted</option>
                        <option value="interview" {{ $currentStatus === 'interview' ? 'selected' : '' }}>Interview</option>
                        <option value="screening" {{ $currentStatus === 'screening' ? 'selected' : '' }}>Screening</option>
                        <option value="submitted" {{ $currentStatus === 'submitted' ? 'selected' : '' }}>Submitted</option>
                    </select>

                    <button type="submit" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-semibold transition-all">
                        Cari
                    </button>

                    @if(!empty($keyword) || ($currentRole !== 'semua') || ($currentStatus !== 'semua'))
                        <a href="{{ route('member.index') }}" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-medium transition-all">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <!-- Tabel Data Member (Tailwind Table Component) -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/75 text-[11px] font-bold text-slate-500 uppercase font-mono tracking-wider">
                                <th class="py-3.5 px-6">No</th>
                                <th class="py-3.5 px-6">Nama &amp; Email</th>
                                <th class="py-3.5 px-6">NIM / Angkatan</th>
                                <th class="py-3.5 px-6">Fakultas &amp; Jurusan</th>
                                <th class="py-3.5 px-6">Role Akun</th>
                                <th class="py-3.5 px-6">Pilihan Divisi</th>
                                <th class="py-3.5 px-6">Status Seleksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($members as $index => $m)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-4 px-6 text-slate-400 font-mono text-xs">{{ $index + 1 }}</td>
                                    <td class="py-4 px-6">
                                        <div class="font-bold text-slate-900">{{ $m->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $m->email }}</div>
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="font-mono text-xs font-semibold text-slate-700">{{ $m->profile?->nim ?? '-' }}</div>
                                        <div class="text-xs text-slate-500">Angkatan {{ $m->profile?->batch_year ?? '-' }}</div>
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="font-medium text-slate-800">{{ $m->profile?->major ?? '-' }}</div>
                                        <div class="text-xs text-slate-500">{{ $m->profile?->faculty ?? '-' }}</div>
                                    </td>
                                    <td class="py-4 px-6">
                                        @if($m->role?->name === 'superadmin')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-700 border border-rose-200">
                                                Superadmin
                                            </span>
                                        @elseif($m->role?->name === 'admin')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-sky-100 text-sky-700 border border-sky-200">
                                                Admin
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                                User Biasa
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-xs font-medium text-slate-700">
                                            {{ $m->application?->first_division ?? 'Divisi Umum' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        @php $st = $m->application?->status ?? 'submitted'; @endphp
                                        @if($st === 'accepted')
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">Accepted</span>
                                        @elseif($st === 'interview')
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">Interview</span>
                                        @elseif($st === 'rejected')
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">Rejected</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">{{ ucfirst($st) }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <!-- SOAL 5: TAMPILKAN PESAN JIKA TIDAK DITEMUKAN -->
                                <tr>
                                    <td colspan="7" class="py-12 px-6 text-center text-slate-500">
                                        <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-3 text-slate-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        </div>
                                        <h4 class="text-base font-bold text-slate-800">Data Member Tidak Ditemukan</h4>
                                        <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                                            @if(!empty($keyword))
                                                Tidak ditemukan member atau pendaftar dengan kata kunci "<strong>{{ $keyword }}</strong>"
                                                @if($currentRole !== 'semua') pada role <strong>{{ ucfirst($currentRole) }}</strong>@endif.
                                            @else
                                                Tidak ada data member yang cocok dengan filter yang dipilih.
                                            @endif
                                        </p>
                                        <div class="mt-4">
                                            <a href="{{ route('member.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-kmid-blue hover:bg-kmid-blue-hover text-white rounded-lg text-xs font-semibold transition-colors">
                                                Tampilkan Semua Data
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- SOAL 4: TAMPILKAN STATISTIK MEMBER (Tailwind Stat Cards) -->
        <section class="space-y-4 pt-4">
            <div>
                <span class="text-xs font-mono font-bold text-emerald-600 uppercase tracking-wider">
                    SOAL 4 &middot; Kotak Statistik Data
                </span>
                <h2 class="text-xl font-bold text-slate-900 tracking-tight">Ringkasan Statistik Anggota &amp; Pendaftaran</h2>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
                <!-- Total Member -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400 font-mono block mb-1">Total Member</span>
                    <div class="text-2xl font-extrabold text-slate-900">{{ $statistics['total_members'] }}</div>
                    <span class="text-[11px] text-slate-500">Semua pendaftar</span>
                </div>

                <!-- User Biasa -->
                <div class="bg-white p-5 rounded-2xl border border-emerald-200/80 shadow-sm bg-gradient-to-b from-emerald-50/20 to-white">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 font-mono block mb-1">User Biasa</span>
                    <div class="text-2xl font-extrabold text-emerald-950">{{ $statistics['total_user_biasa'] }}</div>
                    <span class="text-[11px] text-emerald-600">Calon anggota</span>
                </div>

                <!-- Admin Divisi -->
                <div class="bg-white p-5 rounded-2xl border border-sky-200/80 shadow-sm bg-gradient-to-b from-sky-50/20 to-white">
                    <span class="text-xs font-bold uppercase tracking-wider text-sky-600 font-mono block mb-1">Admin Divisi</span>
                    <div class="text-2xl font-extrabold text-sky-950">{{ $statistics['total_admin'] }}</div>
                    <span class="text-[11px] text-sky-600">Reviewer pendaftaran</span>
                </div>

                <!-- Superadmin -->
                <div class="bg-white p-5 rounded-2xl border border-rose-200/80 shadow-sm bg-gradient-to-b from-rose-50/20 to-white">
                    <span class="text-xs font-bold uppercase tracking-wider text-rose-600 font-mono block mb-1">Superadmin</span>
                    <div class="text-2xl font-extrabold text-rose-950">{{ $statistics['total_superadmin'] }}</div>
                    <span class="text-[11px] text-rose-600">Hak kendali penuh</span>
                </div>

                <!-- Diterima -->
                <div class="bg-white p-5 rounded-2xl border border-teal-200/80 shadow-sm bg-gradient-to-b from-teal-50/20 to-white">
                    <span class="text-xs font-bold uppercase tracking-wider text-teal-600 font-mono block mb-1">Diterima</span>
                    <div class="text-2xl font-extrabold text-teal-950">{{ $statistics['total_accepted'] }}</div>
                    <span class="text-[11px] text-teal-600">{{ $statistics['total_in_process'] }} dalam proses</span>
                </div>

                <!-- Total Kas (Rupiah) -->
                <div class="bg-white p-5 rounded-2xl border border-amber-200/80 shadow-sm bg-gradient-to-b from-amber-50/20 to-white">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-600 font-mono block mb-1">Total Iuran Kas (Rp)</span>
                    <div class="text-lg font-extrabold text-amber-950 leading-tight">{{ $statistics['total_kas_format'] }}</div>
                    <span class="text-[11px] text-amber-600 font-medium">Format Rupiah</span>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-6 mt-12 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} KMID &mdash; Komunitas Programmer UGM &middot; Praktikum Pemrograman Web 2 Pertemuan 5
    </footer>
</body>
</html>
