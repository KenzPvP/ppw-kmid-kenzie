<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | KMID Komunitas Programmer</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-sans text-slate-900">
    <main class="grid min-h-screen lg:grid-cols-2">
        <section class="hidden flex-col justify-between bg-kmid-blue p-12 text-white lg:flex">
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-lg font-extrabold tracking-wide">
                <span class="grid size-11 place-items-center rounded-2xl bg-white/15 text-sm">KM</span>
                KMID PROGRAMMER COMMUNITY
            </a>
            <div class="max-w-lg">
                <p class="mb-4 text-sm font-bold uppercase tracking-[0.25em] text-kmid-orange">Admin Dashboard</p>
                <h1 class="text-5xl font-extrabold leading-tight">Kelola komunitas dan ruang belajar programmer KMID.</h1>
                <p class="mt-6 max-w-md text-lg leading-8 text-blue-100">Masuk untuk mengelola akun pengguna, role, dan pendaftaran anggota.</p>
            </div>
            <p class="text-sm text-blue-100">© {{ date('Y') }} KMID Komunitas Programmer UGM</p>
        </section>

        <section class="flex items-center justify-center bg-slate-50 px-6 py-12">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-10 inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-kmid-blue">
                    <span aria-hidden="true">←</span> Kembali ke beranda
                </a>

                <div class="mb-8">
                    <p class="mb-3 text-sm font-bold uppercase tracking-[0.2em] text-kmid-blue">Selamat datang</p>
                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-950">Masuk ke akun Anda</h2>
                    <p class="mt-2 text-slate-500">Gunakan email terdaftar atau akun Google kampus (@mail.ugm.ac.id).</p>
                </div>

                @if (session('error'))
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                        {{ session('success') }}
                    </div>
                @endif

                <a href="{{ route('google.redirect') }}"
                   class="mb-6 flex w-full items-center justify-center gap-3 rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-800 transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-kmid-blue/15">
                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" width="20" height="20" alt="Google">
                    <span>Login dengan Google (@mail.ugm.ac.id)</span>
                </a>

                <div class="relative mb-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-slate-200"></div>
                    </div>
                    <div class="relative flex justify-center text-xs font-semibold uppercase tracking-wider">
                        <span class="bg-white px-3 text-slate-400">atau masuk dengan email</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Alamat email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-kmid-blue focus:ring-4 focus:ring-kmid-blue/10"
                               placeholder="nama@email.com">
                        @error('email')
                            <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Kata sandi</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-kmid-blue focus:ring-4 focus:ring-kmid-blue/10"
                               placeholder="Masukkan kata sandi">
                        @error('password')
                            <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember" value="1" class="size-4 rounded border-slate-300 text-kmid-blue focus:ring-kmid-blue">
                        Ingat saya
                    </label>

                    <button type="submit" class="w-full rounded-lg bg-kmid-orange px-5 py-3.5 font-bold text-slate-900 transition hover:bg-kmid-orange-hover focus:outline-none focus:ring-4 focus:ring-kmid-orange/30">
                        Masuk
                    </button>
                </form>

                <p class="mt-8 text-center text-sm text-slate-500">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}" class="font-bold text-kmid-blue hover:text-kmid-blue-hover">Daftar pengguna</a>
                </p>
            </div>
        </section>
    </main>
</body>
</html>
