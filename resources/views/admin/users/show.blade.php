@extends('layouts.admin')

@section('title', 'Detail User: ' . $user->name)
@section('page-header', 'Detail Akun Pengguna')
@section('page-subheader', 'Informasi lengkap akun, data akademik mahasiswa, dan riwayat pendaftaran divisi')

@section('topbar-actions')
    <a href="{{ route('admin.users.index') }}" 
       class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-xl shadow-sm transition-all">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        <span>Kembali ke Daftar</span>
    </a>
    <a href="{{ route('admin.users.edit', $user->id) }}" 
       class="inline-flex items-center gap-2 px-3.5 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold rounded-xl shadow-md shadow-brand-600/20 transition-all">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
        <span>Edit User</span>
    </a>
@endsection

@section('content')
    <!-- User Profile Hero (Tailwind Hero Card) -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 md:p-8 mb-6 flex flex-col sm:flex-row items-center sm:items-start gap-6 relative overflow-hidden">
        <div class="w-20 h-20 rounded-xl bg-kmid-blue text-white font-bold text-2xl flex items-center justify-center shrink-0">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div class="flex-1 text-center sm:text-left">
            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-3 mb-1.5">
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">{{ $user->name }}</h2>
                @if($user->role?->name === 'superadmin')
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-700 border border-rose-200">
                        Superadmin
                    </span>
                @elseif($user->role?->name === 'admin')
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-700 border border-sky-200">
                        Admin Divisi
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 border border-emerald-200">
                        User Biasa
                    </span>
                @endif
            </div>
            <p class="text-sm text-slate-500 flex flex-wrap items-center justify-center sm:justify-start gap-2">
                <span>{{ $user->email }}</span>
                <span class="text-slate-300">&bull;</span>
                <span>Terdaftar sejak {{ $user->created_at?->translatedFormat('d F Y') }}</span>
            </p>
        </div>
    </div>

    <!-- 2 Column Details Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Akun & Kontak -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-base font-bold text-slate-900 pb-3 mb-4 border-b border-slate-100 flex items-center gap-2">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span>Informasi Akun & Kontak</span>
            </h3>
            <div class="space-y-3.5 text-sm">
                <div class="flex justify-between items-center py-1 border-b border-slate-50">
                    <span class="text-slate-500 font-medium text-xs uppercase tracking-wider">ID Akun</span>
                    <span class="font-mono font-semibold text-slate-900">#{{ $user->id }}</span>
                </div>
                <div class="flex justify-between items-center py-1 border-b border-slate-50">
                    <span class="text-slate-500 font-medium text-xs uppercase tracking-wider">Nama Lengkap</span>
                    <span class="font-semibold text-slate-900">{{ $user->name }}</span>
                </div>
                <div class="flex justify-between items-center py-1 border-b border-slate-50">
                    <span class="text-slate-500 font-medium text-xs uppercase tracking-wider">Alamat Email</span>
                    <span class="font-semibold text-slate-900">{{ $user->email }}</span>
                </div>
                <div class="flex justify-between items-center py-1 border-b border-slate-50">
                    <span class="text-slate-500 font-medium text-xs uppercase tracking-wider">Role Hak Akses</span>
                    <span class="font-semibold text-slate-900">{{ ucfirst($user->role?->name ?? 'None') }}</span>
                </div>
                <div class="flex justify-between items-center py-1 border-b border-slate-50">
                    <span class="text-slate-500 font-medium text-xs uppercase tracking-wider">Deskripsi Peran</span>
                    <span class="text-slate-700 text-xs max-w-xs text-right">{{ $user->role?->description ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center py-1 border-b border-slate-50">
                    <span class="text-slate-500 font-medium text-xs uppercase tracking-wider">No. WhatsApp</span>
                    <span class="font-semibold text-slate-900">{{ $user->profile?->phone_number ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-start py-1">
                    <span class="text-slate-500 font-medium text-xs uppercase tracking-wider">Alamat Domisili</span>
                    <span class="text-slate-700 text-xs max-w-xs text-right">{{ $user->profile?->address ?? '-' }}</span>
                </div>
            </div>
        </div>

        <!-- Biodata Akademik Mahasiswa -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-base font-bold text-slate-900 pb-3 mb-4 border-b border-slate-100 flex items-center gap-2">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                <span>Biodata Akademik Mahasiswa</span>
            </h3>
            <div class="space-y-3.5 text-sm">
                <div class="flex justify-between items-center py-1 border-b border-slate-50">
                    <span class="text-slate-500 font-medium text-xs uppercase tracking-wider">NIM Mahasiswa</span>
                    <span class="font-mono font-bold text-slate-900">{{ $user->profile?->nim ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center py-1 border-b border-slate-50">
                    <span class="text-slate-500 font-medium text-xs uppercase tracking-wider">Fakultas / Sekolah</span>
                    <span class="font-semibold text-slate-900">{{ $user->profile?->faculty ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center py-1 border-b border-slate-50">
                    <span class="text-slate-500 font-medium text-xs uppercase tracking-wider">Program Studi / Jurusan</span>
                    <span class="font-semibold text-slate-900">{{ $user->profile?->major ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center py-1 border-b border-slate-50">
                    <span class="text-slate-500 font-medium text-xs uppercase tracking-wider">Tahun Angkatan</span>
                    <span class="font-semibold text-slate-900">{{ $user->profile?->batch_year ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center py-1">
                    <span class="text-slate-500 font-medium text-xs uppercase tracking-wider">Terakhir Diupdate</span>
                    <span class="text-slate-500 text-xs">{{ $user->updated_at?->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Pendaftaran Divisi (Jika Ada) -->
    @if($user->application)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-6">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Riwayat Pendaftaran & Rekrutmen Divisi</span>
                </h3>
                @php $status = $user->application->status ?? 'submitted'; @endphp
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-brand-100 text-brand-800 border border-brand-200">
                    Status: {{ ucfirst($status) }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/80">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Pilihan Divisi 1 (Utama)</span>
                    <span class="text-sm font-bold text-slate-900">{{ $user->application->first_division }}</span>
                </div>
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/80">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Pilihan Divisi 2 (Alternatif)</span>
                    <span class="text-sm font-bold text-slate-900">{{ $user->application->second_division ?? '-' }}</span>
                </div>
            </div>

            <div>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1.5">Surat Motivasi / Catatan Calon Member</span>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/80 text-sm text-slate-700 leading-relaxed">
                    {{ $user->application->motivation_letter ?? 'Tidak ada surat motivasi.' }}
                </div>
            </div>
        </div>
    @endif

    <!-- Delete Section Action -->
    <div class="bg-white rounded-2xl border border-rose-200/80 p-6 flex flex-col sm:flex-row items-center justify-between gap-4 bg-rose-50/20">
        <div>
            <h4 class="text-sm font-bold text-rose-950">Zona Bahaya (Hapus Akun)</h4>
            <p class="text-xs text-rose-700 mt-0.5">Menghapus akun user akan menghapus seluruh data profil dan riwayat aplikasinya secara permanen.</p>
        </div>
        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user &quot;{{ $user->name }}&quot; secara permanen?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold shadow-md shadow-rose-600/20 transition-all">
                Hapus Akun User Ini
            </button>
        </form>
    </div>
@endsection
