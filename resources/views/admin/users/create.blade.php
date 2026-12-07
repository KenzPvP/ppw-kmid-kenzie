@extends('layouts.admin')

@section('title', 'Tambah User Baru')
@section('page-header', 'Tambah User & Member Baru')
@section('page-subheader', 'Buat akun pengguna baru beserta perannya dan rincian biodata akademik')

@section('topbar-actions')
    <a href="{{ route('admin.users.index') }}" 
       class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-xl shadow-sm transition-all">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        <span>Kembali ke Daftar</span>
    </a>
@endsection

@section('content')
    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kolom 1 & 2: Informasi Akun & Biodata Mahasiswa -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Panel 1: Akun Login -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <div class="flex items-center gap-3 pb-4 mb-5 border-b border-slate-100">
                        <div class="w-8 h-8 rounded-lg bg-brand-100 text-brand-700 font-bold flex items-center justify-center text-xs">
                            1
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Informasi Kredensial Akun</h3>
                            <p class="text-xs text-slate-500">Kredensial untuk autentikasi dan peran akses</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="name" 
                                value="{{ old('name') }}"
                                class="w-full px-4 py-2.5 bg-slate-50 border @error('name') border-rose-400 bg-rose-50/20 @else border-slate-200 @enderror rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all"
                                placeholder="Contoh: Muhammad Haidar Farhan" 
                                required
                            >
                            @error('name') <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Alamat Email <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="email" 
                                name="email" 
                                value="{{ old('email') }}"
                                class="w-full px-4 py-2.5 bg-slate-50 border @error('email') border-rose-400 bg-rose-50/20 @else border-slate-200 @enderror rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all"
                                placeholder="Contoh: user@mail.ugm.ac.id" 
                                required
                            >
                            @error('email') <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p> @enderror
                            <p class="text-[11px] text-slate-500 mt-1">Digunakan untuk login dan notifikasi email.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Password <span class="text-rose-500">*</span>
                                </label>
                                <input 
                                    type="password" 
                                    name="password" 
                                    class="w-full px-4 py-2.5 bg-slate-50 border @error('password') border-rose-400 bg-rose-50/20 @else border-slate-200 @enderror rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all"
                                    placeholder="Minimal 6 karakter" 
                                    required
                                >
                                @error('password') <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Konfirmasi Password <span class="text-rose-500">*</span>
                                </label>
                                <input 
                                    type="password" 
                                    name="password_confirmation" 
                                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all"
                                    placeholder="Ulangi password" 
                                    required
                                >
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Pilihan Role / Tingkatan Akses <span class="text-rose-500">*</span>
                            </label>
                            <select 
                                name="role_id" 
                                class="w-full px-4 py-2.5 bg-slate-50 border @error('role_id') border-rose-400 bg-rose-50/20 @else border-slate-200 @enderror rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all cursor-pointer" 
                                required>
                                <option value="" disabled {{ old('role_id') ? '' : 'selected' }}>-- Pilih Role Pengguna --</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                        {{ ucfirst($role->name) }} &mdash; {{ $role->description }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role_id') <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Panel 2: Biodata Akademik -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <div class="flex items-center gap-3 pb-4 mb-5 border-b border-slate-100">
                        <div class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 font-bold flex items-center justify-center text-xs">
                            2
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Biodata Akademik Mahasiswa</h3>
                            <p class="text-xs text-slate-500">Data kemahasiswaan Universitas Gadjah Mada</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    NIM Mahasiswa <span class="text-rose-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    name="nim" 
                                    value="{{ old('nim') }}"
                                    class="w-full px-4 py-2.5 bg-slate-50 border @error('nim') border-rose-400 bg-rose-50/20 @else border-slate-200 @enderror rounded-xl text-sm text-slate-800 font-mono placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all"
                                    placeholder="Contoh: 24/512345/SV/12345" 
                                    required
                                >
                                @error('nim') <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Tahun Angkatan <span class="text-rose-500">*</span>
                                </label>
                                <input 
                                    type="number" 
                                    name="batch_year" 
                                    value="{{ old('batch_year', 2024) }}"
                                    min="2015" max="2030"
                                    class="w-full px-4 py-2.5 bg-slate-50 border @error('batch_year') border-rose-400 bg-rose-50/20 @else border-slate-200 @enderror rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all"
                                    required
                                >
                                @error('batch_year') <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Fakultas / Sekolah <span class="text-rose-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    name="faculty" 
                                    value="{{ old('faculty') }}"
                                    class="w-full px-4 py-2.5 bg-slate-50 border @error('faculty') border-rose-400 bg-rose-50/20 @else border-slate-200 @enderror rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all"
                                    placeholder="Contoh: Sekolah Vokasi" 
                                    required
                                >
                                @error('faculty') <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Program Studi / Jurusan <span class="text-rose-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    name="major" 
                                    value="{{ old('major') }}"
                                    class="w-full px-4 py-2.5 bg-slate-50 border @error('major') border-rose-400 bg-rose-50/20 @else border-slate-200 @enderror rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all"
                                    placeholder="Contoh: Teknologi Rekayasa Perangkat Lunak" 
                                    required
                                >
                                @error('major') <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Nomor WhatsApp / Telepon
                            </label>
                            <input 
                                type="text" 
                                name="phone_number" 
                                value="{{ old('phone_number') }}"
                                class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all"
                                placeholder="Contoh: 081234567890"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Alamat Domisili Yogyakarta
                            </label>
                            <textarea 
                                name="address" 
                                rows="2" 
                                class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all"
                                placeholder="Contoh: Pogung Dalangan, Sinduadi, Mlati, Sleman">{{ old('address') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom 3: Pilihan Divisi & Aksi Simpan -->
            <div class="space-y-6">
                <!-- Panel 3: Pilihan Divisi Komunitas -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <div class="flex items-center gap-3 pb-4 mb-5 border-b border-slate-100">
                        <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 font-bold flex items-center justify-center text-xs">
                            3
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Pilihan Divisi KMID</h3>
                            <p class="text-xs text-slate-500">Pilihan divisi pendaftaran anggota</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Pilihan Divisi 1 (Utama)
                            </label>
                            <select name="first_division" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all cursor-pointer">
                                <option value="">-- Tanpa Divisi (Umum) --</option>
                                @foreach ($divisions as $division)
                                    <option value="{{ $division }}" {{ old('first_division') === $division ? 'selected' : '' }}>{{ $division }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Pilihan Divisi 2 (Alternatif)
                            </label>
                            <select name="second_division" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all cursor-pointer">
                                <option value="">-- Pilihan Kedua (Opsional) --</option>
                                @foreach ($divisions as $division)
                                    <option value="{{ $division }}" {{ old('second_division') === $division ? 'selected' : '' }}>{{ $division }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Status Pendaftaran
                            </label>
                            <select name="status" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all cursor-pointer">
                                <option value="submitted" {{ old('status') === 'submitted' ? 'selected' : '' }}>Submitted (Baru Terdaftar)</option>
                                <option value="screening" {{ old('status') === 'screening' ? 'selected' : '' }}>Screening Berkas</option>
                                <option value="interview" {{ old('status') === 'interview' ? 'selected' : '' }}>Interview Wawancara</option>
                                <option value="accepted" {{ old('status') === 'accepted' ? 'selected' : '' }}>Accepted (Diterima)</option>
                                <option value="rejected" {{ old('status') === 'rejected' ? 'selected' : '' }}>Rejected (Tidak Diterima)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Surat Motivasi / Catatan
                            </label>
                            <textarea 
                                name="motivation_letter" 
                                rows="3" 
                                class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all"
                                placeholder="Alasan mendaftar...">{{ old('motivation_letter') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Panel Aksi Simpan -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-3">
                    <button type="submit" class="w-full py-3 px-4 bg-brand-600 hover:bg-brand-700 text-white rounded-xl text-sm font-bold shadow-md shadow-brand-600/20 transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan User Baru
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="w-full py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition-all flex items-center justify-center">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection
