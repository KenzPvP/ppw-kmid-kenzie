<!DOCTYPE html>
<html lang="id" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') | KMID Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-full flex flex-col md:flex-row text-slate-800 antialiased selection:bg-kmid-blue selection:text-white">
    <!-- Sidebar -->
    <aside class="w-full md:w-64 bg-white text-slate-600 shrink-0 flex flex-col border-r border-slate-200 z-20">
        <!-- Brand Header -->
        <div class="h-16 px-6 border-b border-slate-200 flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-kmid-blue flex items-center justify-center text-white font-bold text-sm tracking-wider">
                KM
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-900 tracking-tight flex items-center gap-1.5">
                    KMID <span class="text-xs px-2 py-0.5 rounded-md bg-blue-50 text-kmid-blue font-semibold">Admin</span>
                </h2>
                <p class="text-[11px] text-slate-500 font-medium">Sistem Manajemen User</p>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="p-4 space-y-1.5 flex-1 overflow-y-auto">
            @if(auth()->user()?->level === 'admin')
            <div class="px-3 pt-2 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                Menu Utama
            </div>
            
            <a href="{{ route('admin.users.index') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('admin.users.*') && !request()->routeIs('admin.users.create') ? 'bg-blue-50 text-kmid-blue border-l-2 border-kmid-orange' : 'text-slate-600 hover:bg-slate-50 hover:text-kmid-blue' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span>Daftar User & Role</span>
            </a>

            <a href="{{ route('admin.users.create') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('admin.users.create') ? 'bg-blue-50 text-kmid-blue border-l-2 border-kmid-orange' : 'text-slate-600 hover:bg-slate-50 hover:text-kmid-blue' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                <span>Tambah User Baru</span>
            </a>
            @endif

            <div class="px-3 pt-6 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                Portal Mahasiswa
            </div>

            <a href="{{ route('member.index') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-kmid-blue transition-colors">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span>Katalog Member (Tugas)</span>
            </a>

            <a href="{{ route('member.terbaru') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-kmid-blue transition-colors">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>5 Member Terbaru</span>
            </a>

            <a href="{{ route('recruitment-openings.index') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('recruitment-openings.*', 'admin.recruitment-openings.*') ? 'bg-blue-50 text-kmid-blue border-l-2 border-kmid-orange' : 'text-slate-600 hover:bg-slate-50 hover:text-kmid-blue' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <span>Open Recruitment</span>
            </a>

            <a href="{{ route('home') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-kmid-blue transition-colors">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Beranda KMID</span>
            </a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-slate-200 text-xs text-slate-500">
            <div class="font-semibold text-slate-700">PPW2 Pertemuan 5</div>
            <div class="text-[11px] mt-0.5">Praktikum Pemrograman Web 2</div>
        </div>
    </aside>

    <!-- Main Section -->
    <main class="flex-1 flex flex-col min-w-0 bg-slate-50/60 min-h-screen">
        <!-- Topbar -->
        <header class="min-h-16 px-6 md:px-8 bg-white border-b border-slate-200 flex items-center justify-between gap-4 sticky top-0 z-10">
            <div>
                <h1 class="text-lg font-bold text-slate-900 tracking-tight leading-tight">
                    @yield('page-header', 'Dashboard Admin')
                </h1>
                <p class="text-xs text-slate-500 hidden sm:block">
                    @yield('page-subheader', 'Kelola akun user, role, biodata mahasiswa, dan pendaftaran')
                </p>
            </div>
            <div class="flex items-center gap-3">
                @yield('topbar-actions')
                @auth
                    @if(auth()->user()->isAdmin())
                        @php($unreadCount = auth()->user()->unreadNotifications()->count())
                        <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5">
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-700 hover:text-brand-700">
                                <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                <span>Notifikasi</span>
                                <span class="inline-flex min-w-[1.25rem] items-center justify-center rounded-full {{ $unreadCount > 0 ? 'bg-rose-600 text-white' : 'bg-slate-200 text-slate-700' }} px-1.5 py-0.5 text-[11px] font-bold">
                                    {{ $unreadCount }}
                                </span>
                            </a>
                            @if($unreadCount > 0)
                                <form method="POST" action="{{ route('notifikasi.baca') }}">
                                    @csrf
                                    <button type="submit" class="rounded-lg bg-brand-600 px-2.5 py-1 text-[11px] font-semibold text-white transition hover:bg-brand-700">
                                        Tandai semua dibaca
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif
                    @if(auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" alt="Avatar" class="h-8 w-8 rounded-full object-cover ring-1 ring-slate-200" referrerpolicy="no-referrer">
                    @endif
                    <span class="hidden text-sm font-medium text-slate-600 sm:inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700">
                            Keluar
                        </button>
                    </form>
                @endauth
            </div>
        </header>

        <!-- Content Area -->
        <div class="p-5 md:p-8 flex-1 max-w-7xl w-full mx-auto">
            <!-- Flash Message Success -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm animate-fade-in">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-600 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-sm font-semibold">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Validation Errors Alert -->
            @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-rose-100 flex items-center justify-center text-rose-600 shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-sm font-bold text-rose-900">Terdapat kesalahan pengisian data:</h4>
                            <ul class="mt-1.5 list-disc list-inside text-xs space-y-1 text-rose-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Main Yield -->
            @yield('content')
        </div>
    </main>

    @stack('scripts')
</body>
</html>
