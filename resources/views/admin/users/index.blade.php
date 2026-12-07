@extends('layouts.admin')

@section('title', 'Manajemen User & Role')
@section('page-header', 'Manajemen Data User & Role')
@section('page-subheader', 'Kelola akun pengguna, tingkatan peran hak akses, biodata mahasiswa, dan pendaftaran')

@section('topbar-actions')
    <a href="{{ route('admin.users.create') }}" 
       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm shadow-md shadow-brand-600/20 transition-all hover:scale-[1.02]">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        <span>Tambah User Baru</span>
    </a>
@endsection

@section('content')
    <!-- 1. Statistik Dashboard Metrik (Tailwind Cards) -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <!-- Total Users -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500 font-mono">Total User</span>
                <span class="p-1.5 rounded-lg bg-slate-100 text-slate-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-slate-900">{{ $stats['total'] }}</div>
            <div class="text-[11px] text-slate-500 mt-1">Semua akun sistem</div>
        </div>

        <section class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Notifikasi Lamaran Terbaru</h2>
                <span class="text-xs text-slate-500">{{ $notifications->count() }} notifikasi</span>
            </div>
            @forelse ($notifications as $notification)
                <div class="flex flex-col gap-2 border-t border-slate-100 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ $notification['message'] ?? 'Notifikasi baru' }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $notification['applicant_email'] ?? '' }}</p>
                    </div>
                    @if (! empty($notification['cv_download_url']))
                        <a href="{{ $notification['cv_download_url'] }}" class="text-sm font-bold text-brand-700 hover:text-brand-900">Unduh CV</a>
                    @endif
                </div>
            @empty
                <p class="border-t border-slate-100 pt-3 text-sm text-slate-500">Belum ada notifikasi lamaran.</p>
            @endforelse
        </section>

        <!-- Superadmin -->
        <div class="bg-white p-4 rounded-2xl border border-rose-200/80 shadow-sm hover:shadow-md transition-all bg-gradient-to-b from-rose-50/30 to-white">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold uppercase tracking-wider text-rose-700 font-mono">Superadmin</span>
                <span class="p-1.5 rounded-lg bg-rose-100 text-rose-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-rose-950">{{ $stats['superadmin'] }}</div>
            <div class="text-[11px] text-rose-600 mt-1">Kendali penuh</div>
        </div>

        <!-- Admin Divisi -->
        <div class="bg-white p-4 rounded-2xl border border-sky-200/80 shadow-sm hover:shadow-md transition-all bg-gradient-to-b from-sky-50/30 to-white">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold uppercase tracking-wider text-sky-700 font-mono">Admin Divisi</span>
                <span class="p-1.5 rounded-lg bg-sky-100 text-sky-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-sky-950">{{ $stats['admin'] }}</div>
            <div class="text-[11px] text-sky-600 mt-1">Reviewer seleksi</div>
        </div>

        <!-- User Biasa -->
        <div class="bg-white p-4 rounded-2xl border border-emerald-200/80 shadow-sm hover:shadow-md transition-all bg-gradient-to-b from-emerald-50/30 to-white">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 font-mono">User Biasa</span>
                <span class="p-1.5 rounded-lg bg-emerald-100 text-emerald-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-emerald-950">{{ $stats['user'] }}</div>
            <div class="text-[11px] text-emerald-600 mt-1">Member & calon</div>
        </div>

        <!-- Pendaftar / Aplikasi -->
        <div class="bg-white p-4 rounded-2xl border border-amber-200/80 shadow-sm hover:shadow-md transition-all bg-gradient-to-b from-amber-50/30 to-white">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-700 font-mono">Pendaftar</span>
                <span class="p-1.5 rounded-lg bg-amber-100 text-amber-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-amber-950">{{ $stats['applications'] }}</div>
            <div class="text-[11px] text-amber-600 mt-1">Aplikasi divisi</div>
        </div>
    </div>

    <!-- 2. Toolbar Filter & Pencarian (Tailwind Toolbar) -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm mb-6 flex flex-col md:flex-row gap-4 items-center justify-between">
        <form action="{{ route('admin.users.index') }}" method="GET" class="w-full flex flex-col sm:flex-row gap-3 items-center">
            <!-- Search Input -->
            <div class="relative flex-1 w-full">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input 
                    type="text" 
                    name="search" 
                    class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all"
                    placeholder="Cari berdasarkan nama, email, NIM, atau jurusan..." 
                    value="{{ $search }}"
                >
            </div>

            <!-- Role Dropdown -->
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">Role:</label>
                <select 
                    name="role" 
                    onchange="this.form.submit()" 
                    class="w-full sm:w-auto px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all cursor-pointer">
                    <option value="all" {{ $currentRole === 'all' ? 'selected' : '' }}>Semua Role</option>
                    @foreach ($roles as $r)
                        <option value="{{ $r->name }}" {{ $currentRole === $r->name ? 'selected' : '' }}>
                            {{ ucfirst($r->name) }} @if($r->name === 'user') (User Biasa) @endif
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="px-4 py-2.5 bg-kmid-blue hover:bg-kmid-blue-hover text-white rounded-lg text-sm font-semibold transition-colors">
                    Cari
                </button>

                @if(!empty($search) || $currentRole !== 'all')
                    <a href="{{ route('admin.users.index') }}" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-medium transition-all whitespace-nowrap">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- 3. Tabel Data User (Tailwind Table Component) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/75 text-[11px] font-bold text-slate-500 uppercase font-mono tracking-wider">
                        <th class="py-3.5 px-6">User / Akun</th>
                        <th class="py-3.5 px-6">NIM & Akademik</th>
                        <th class="py-3.5 px-6">Role</th>
                        <th class="py-3.5 px-6">Pilihan Divisi</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6">Terdaftar</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($users as $u)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <!-- User Name & Email -->
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-kmid-blue text-white font-bold flex items-center justify-center text-sm shrink-0">
                                        {{ strtoupper(substr($u->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 hover:text-brand-600 transition-colors">
                                            <a href="{{ route('admin.users.show', $u->id) }}">{{ $u->name }}</a>
                                        </div>
                                        <div class="text-xs text-slate-500">{{ $u->email }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- NIM & Jurusan -->
                            <td class="py-4 px-6">
                                <div class="font-mono text-xs font-semibold text-slate-700">
                                    {{ $u->profile?->nim ?? '-' }}
                                </div>
                                <div class="text-xs text-slate-500 truncate max-w-[180px]">
                                    {{ $u->profile?->major ?? '-' }} ({{ $u->profile?->batch_year ?? '-' }})
                                </div>
                            </td>

                            <!-- Role Badge -->
                            <td class="py-4 px-6">
                                @if($u->role?->name === 'superadmin')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Superadmin
                                    </span>
                                @elseif($u->role?->name === 'admin')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-700 border border-sky-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span> Admin Divisi
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> User Biasa
                                    </span>
                                @endif
                            </td>

                            <!-- Division -->
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-xs font-medium text-slate-700">
                                    {{ $u->application?->first_division ?? 'Divisi Umum' }}
                                </span>
                            </td>

                            <!-- Status -->
                            <td class="py-4 px-6">
                                @php $st = $u->application?->status ?? 'submitted'; @endphp
                                @if($st === 'accepted')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-brand-100 text-brand-800 border border-brand-200">Accepted</span>
                                @elseif($st === 'interview')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">Interview</span>
                                @elseif($st === 'rejected')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">Rejected</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">{{ ucfirst($st) }}</span>
                                @endif
                            </td>

                            <!-- Date -->
                            <td class="py-4 px-6 text-xs text-slate-500 whitespace-nowrap">
                                {{ $u->created_at?->format('d M Y') }}
                            </td>

                            <!-- Action Buttons -->
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.users.show', $u->id) }}" 
                                       class="p-1.5 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors" title="Lihat Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $u->id) }}" 
                                       class="p-1.5 rounded-lg text-amber-600 hover:text-amber-800 hover:bg-amber-50 transition-colors" title="Edit User">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user &quot;{{ $u->name }}&quot;?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-rose-600 hover:text-rose-800 hover:bg-rose-50 transition-colors" title="Hapus User">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-6 text-center text-slate-500">
                                <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-3 text-slate-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </div>
                                <h4 class="text-base font-bold text-slate-800">Data user tidak ditemukan</h4>
                                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                                    @if(!empty($search))
                                        Tidak ada pengguna yang cocok dengan kata kunci "{{ $search }}".
                                    @else
                                        Belum ada data user pada sistem. Silakan tambahkan user baru.
                                    @endif
                                </p>
                                <div class="mt-4">
                                    <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-xl text-xs font-semibold shadow-sm transition-all">
                                        + Tambah User Sekarang
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($users->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                <div>
                    Menampilkan <span class="font-bold text-slate-700">{{ $users->firstItem() ?? 0 }}</span> - <span class="font-bold text-slate-700">{{ $users->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-700">{{ $users->total() }}</span> user
                </div>
                <div>
                    {{ $users->links() }}
                </div>
            </div>
        @endif
    </div>
@endsection
