<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota | KMID Komunitas Programmer</title>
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
                <p class="mb-4 text-sm font-bold uppercase tracking-[0.25em] text-kmid-orange">Bergabung bersama kami</p>
                <h1 class="text-5xl font-extrabold leading-tight">Buat akun pengguna baru.</h1>
                <p class="mt-6 max-w-md text-lg leading-8 text-blue-100">Akun yang didaftarkan akan memiliki akses pengguna biasa.</p>
            </div>
            <p class="text-sm text-blue-100">© {{ date('Y') }} KMID Komunitas Programmer UGM</p>
        </section>

        <section class="flex items-center justify-center bg-slate-50 px-6 py-12">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-10 inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-kmid-blue">
                    <span aria-hidden="true">←</span> Kembali ke beranda
                </a>

                <div class="mb-8">
                    <p class="mb-3 text-sm font-bold uppercase tracking-[0.2em] text-kmid-blue">Registrasi</p>
                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-950">Daftar pengguna</h2>
                    <p class="mt-2 text-slate-500">Lengkapi data berikut untuk membuat akun.</p>
                </div>

                <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nama lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                               class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-kmid-blue focus:ring-4 focus:ring-kmid-blue/10"
                               placeholder="Nama lengkap">
                        @error('name')
                            <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Alamat email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"
                               class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-kmid-blue focus:ring-4 focus:ring-kmid-blue/10"
                               placeholder="nama@email.com">
                        @error('email')
                            <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Kata sandi</label>
                        <input id="password" name="password" type="password" required autocomplete="new-password"
                               class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-kmid-blue focus:ring-4 focus:ring-kmid-blue/10"
                               placeholder="Minimal 8 karakter">
                        @error('password')
                            <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">Konfirmasi kata sandi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                               class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-kmid-blue focus:ring-4 focus:ring-kmid-blue/10"
                               placeholder="Ulangi kata sandi">
                    </div>

                    <button type="submit" class="w-full rounded-lg bg-kmid-orange px-5 py-3.5 font-bold text-slate-900 transition hover:bg-kmid-orange-hover focus:outline-none focus:ring-4 focus:ring-kmid-orange/30">
                        Buat akun
                    </button>
                </form>

                <p class="mt-8 text-center text-sm text-slate-500">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="font-bold text-kmid-blue hover:text-kmid-blue-hover">Masuk</a>
                </p>
            </div>
        </section>
    </main>
</body>
</html>
