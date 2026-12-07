<!DOCTYPE html>
<html lang="id" class="h-full bg-white scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="KMID adalah komunitas programmer Universitas Gadjah Mada untuk belajar, membangun proyek, dan berkolaborasi.">
    <title>KMID | Komunitas Programmer UGM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-800 antialiased font-sans">
    <!-- Navbar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 flex items-center justify-between py-3">
            <a href="#beranda" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-lg bg-kmid-blue flex items-center justify-center text-white font-bold text-base">
                    KM
                </div>
                <div>
                    <span class="text-lg font-extrabold text-slate-900 tracking-tight block leading-none">KMID UGM</span>
                    
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-semibold text-slate-600">
                <a href="#tentang" class="hover:text-kmid-blue transition-colors">Tentang</a>
                <a href="#kegiatan" class="hover:text-kmid-blue transition-colors">Kegiatan</a>
                <a href="#berita" class="hover:text-kmid-blue transition-colors">Berita</a>
                <a href="{{ route('member.index') }}" class="text-kmid-blue font-bold hover:text-kmid-blue-hover transition-colors">
                    Katalog Member (Tugas)
                </a>
                <a href="{{ route('recruitment-openings.index') }}" class="hover:text-kmid-blue transition-colors">
                    Open Recruitment
                </a>
                @can('access-admin-dashboard')
                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded-lg bg-kmid-blue text-white hover:bg-kmid-blue-hover transition-colors">
                        Dashboard Admin &rarr;
                    </a>
                @endcan
                @auth
                    <span class="text-xs text-slate-500">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 transition-colors">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-kmid-orange text-slate-900 hover:bg-kmid-orange-hover transition-colors">
                        Masuk Admin &rarr;
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section id="beranda" class="relative overflow-hidden pt-12 pb-20 lg:pt-20 lg:pb-28 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold uppercase tracking-wider font-mono">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Learn &middot; Build &middot; Share Code
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-[1.1]">
                        Belajar Kode, <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-600">Bangun Solusi</span>, Tumbuh Bersama.
                    </h1>
                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                        KMID adalah komunitas programmer UGM untuk belajar teknologi, membangun proyek bersama, dan berbagi karya yang bermanfaat.
                    </p>
                    <div class="flex flex-wrap items-center gap-3.5 pt-2">
                        <a href="{{ route('register') }}" class="px-6 py-3 rounded-lg bg-kmid-orange hover:bg-kmid-orange-hover text-slate-900 font-bold text-sm transition-colors flex items-center gap-2">
                            <span>Gabung Komunitas</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <a href="{{ route('member.index') }}" class="px-6 py-3 rounded-lg bg-white hover:bg-blue-50 text-kmid-blue font-semibold text-sm border border-slate-200 transition-colors flex items-center gap-2">
                            <span>Lihat Katalog Member</span>
                        </a>
                        <a href="{{ route('recruitment-openings.index') }}" class="px-6 py-3 rounded-lg bg-white hover:bg-blue-50 text-kmid-blue font-semibold text-sm border border-slate-200 transition-colors flex items-center gap-2">
                            <span>Lihat Open Recruitment</span>
                        </a>
                        @can('access-admin-dashboard')
                            <a href="{{ route('admin.users.index') }}" class="px-6 py-3 rounded-lg bg-kmid-blue hover:bg-kmid-blue-hover text-white font-semibold text-sm transition-colors flex items-center gap-2">
                                <span>Dashboard Admin (CRUD)</span>
                            </a>
                        @endcan
                    </div>
                </div>

                <div class="lg:col-span-5 relative">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white bg-slate-100 aspect-4/3 sm:aspect-square">
                        <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1000&q=85" 
                             alt="Mahasiswa KMID UGM" 
                             class="w-full h-full object-cover">
                    </div>
                    <!-- Badge Floating -->
                    <div class="absolute -bottom-6 -left-6 bg-white/95 backdrop-blur-md p-4 rounded-2xl border border-slate-200 shadow-xl hidden sm:flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 font-extrabold flex items-center justify-center text-lg">
                            14+
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">Tahun Bertumbuh</div>
                            <div class="text-[11px] text-slate-500">Sejak 2011 di Kampus UGM</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Impact Strip (Tailwind Grid) -->
        <section class="bg-blue-50 py-10 border-y border-blue-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 md:grid-cols-4 gap-8">
                @forelse ($impacts as $impact)
                    <div class="border-l-2 border-kmid-orange pl-5">
                        <div class="text-3xl sm:text-4xl font-bold text-kmid-blue font-mono">{{ $impact->value }}</div>
                        <div class="text-xs font-semibold text-slate-600 uppercase tracking-wider mt-1">{{ $impact->label }}</div>
                    </div>
                @empty
                    <div class="border-l-2 border-kmid-orange pl-5">
                        <div class="text-3xl sm:text-4xl font-bold text-kmid-blue font-mono">14+</div>
                        <div class="text-xs font-semibold text-slate-600 uppercase tracking-wider mt-1">Tahun Bertumbuh</div>
                    </div>
                    <div class="border-l-2 border-kmid-orange pl-5">
                        <div class="text-3xl sm:text-4xl font-bold text-kmid-blue font-mono">5</div>
                        <div class="text-xs font-semibold text-slate-600 uppercase tracking-wider mt-1">Ruang Kolaborasi</div>
                    </div>
                    <div class="border-l-2 border-kmid-orange pl-5">
                        <div class="text-3xl sm:text-4xl font-bold text-kmid-blue font-mono">20+</div>
                        <div class="text-xs font-semibold text-slate-600 uppercase tracking-wider mt-1">Anggota &amp; Alumni</div>
                    </div>
                    <div class="border-l-2 border-kmid-orange pl-5">
                        <div class="text-3xl sm:text-4xl font-bold text-kmid-blue font-mono">&infin;</div>
                        <div class="text-xs font-semibold text-slate-600 uppercase tracking-wider mt-1">Proyek Kolaboratif</div>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- About Section -->
        <section id="tentang" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 shadow-sm">
                <div class="max-w-3xl space-y-4">
                    <span class="text-xs font-bold font-mono text-emerald-600 uppercase tracking-wider">
                        01 / Tentang Kami
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                        {{ $about->title ?? 'Komunitas untuk belajar dan berkarya bersama.' }}
                    </h2>
                    <p class="text-slate-600 leading-relaxed text-base sm:text-lg">
                        {{ $about->content ?? 'KMID mempertemukan mahasiswa yang tertarik pada pemrograman dan teknologi. Lewat belajar bersama, mentoring, dan proyek kolaboratif, anggota dapat mengembangkan keterampilan sekaligus membangun portofolio.' }}
                    </p>
                    <div class="pt-4">
                        <a href="{{ route('member.index') }}" class="inline-flex items-center gap-2 text-emerald-600 hover:text-emerald-700 font-bold text-sm">
                            <span>Kenali Anggota Komunitas</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Activities Section -->
        <section id="kegiatan" class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <span class="text-xs font-bold font-mono text-emerald-600 uppercase tracking-wider">02 / Kegiatan Komunitas</span>
                    <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-1">Belajar, Membangun, Berbagi</h2>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse ($activities as $act)
                    <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                        <div class="h-48 bg-cover bg-center" style="background-image: url('{{ $act->cover_url ?? 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=900&q=80' }}')"></div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-[11px] font-mono font-bold text-emerald-600 uppercase tracking-wider block mb-1.5">
                                    {{ $act->location ?? 'UGM Yogyakarta' }}
                                </span>
                                <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $act->title }}</h3>
                                <p class="text-xs text-slate-600 leading-relaxed">{{ $act->description }}</p>
                            </div>
                        </div>
                    </article>
                @empty
                    <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm p-6">
                        <span class="text-[11px] font-mono font-bold text-emerald-600 uppercase tracking-wider block mb-2">Belajar Bersama</span>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Coding Study Group</h3>
                        <p class="text-xs text-slate-600">Belajar bahasa pemrograman, tools, dan konsep teknologi bersama anggota komunitas.</p>
                    </article>
                    <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm p-6">
                        <span class="text-[11px] font-mono font-bold text-emerald-600 uppercase tracking-wider block mb-2">Bangun Produk</span>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Collaborative Coding Sprint</h3>
                        <p class="text-xs text-slate-600">Mengerjakan aplikasi dan proyek open source secara kolaboratif dari ide hingga rilis.</p>
                    </article>
                    <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm p-6">
                        <span class="text-[11px] font-mono font-bold text-emerald-600 uppercase tracking-wider block mb-2">Berbagi Karya</span>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Tech Talk &amp; Project Showcase</h3>
                        <p class="text-xs text-slate-600">Berbagi pengalaman, mempresentasikan proyek, dan bertukar wawasan teknologi.</p>
                    </article>
                @endforelse
            </div>
        </section>

        <!-- CTA Rekrutmen -->
        <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-kmid-blue rounded-2xl p-8 sm:p-10 text-white flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="space-y-3 max-w-xl">
                    <span class="text-xs font-mono font-bold text-emerald-300 uppercase tracking-wider">Terbuka Untuk Mahasiswa UGM</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Mari Bangun Sesuatu Bersama.</h2>
                    <p class="text-sm text-emerald-100 leading-relaxed">
                        Baru mulai coding atau sudah berpengalaman? Bergabunglah untuk belajar, berkolaborasi, dan mengembangkan proyek bersama.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('register') }}" class="px-6 py-3 rounded-lg bg-kmid-orange text-slate-900 hover:bg-kmid-orange-hover font-bold text-sm transition-colors">
                        Gabung Komunitas Sekarang &rarr;
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <div>
                <strong>KMID &mdash; Komunitas Programmer UGM</strong> &middot; Universitas Gadjah Mada
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="hover:text-kmid-blue">Beranda</a>
                <a href="{{ route('member.index') }}" class="hover:text-kmid-blue">Katalog Member</a>
                <a href="{{ route('recruitment-openings.index') }}" class="hover:text-kmid-blue">Open Recruitment</a>
                @can('access-admin-dashboard')
                    <a href="{{ route('admin.users.index') }}" class="hover:text-kmid-blue">Dashboard Admin</a>
                @endcan
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="hover:text-kmid-blue">Keluar ({{ auth()->user()->name }})</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-kmid-blue">Masuk Admin</a>
                @endauth
            </div>
        </div>
    </footer>
</body>
</html>
