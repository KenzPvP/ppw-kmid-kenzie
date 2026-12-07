<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak | KMID</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-50 px-6 py-12 text-slate-900">
    <main class="w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
        <p class="text-sm font-bold uppercase tracking-widest text-kmid-blue">403 · Akses ditolak</p>
        @auth
            <h1 class="mt-3 text-2xl font-extrabold">Akses tidak diizinkan</h1>
            <p class="mt-3 text-sm leading-6 text-slate-600">
                Akun ini bukan admin. Anda masuk sebagai {{ auth()->user()->name }} dengan role {{ auth()->user()->role?->name ?? 'tanpa role' }}.
                Keluar terlebih dahulu, lalu masuk dengan akun yang memiliki akses.
            </p>
        @else
            <h1 class="mt-3 text-2xl font-extrabold">Tautan tidak valid atau sudah kedaluwarsa</h1>
            <p class="mt-3 text-sm leading-6 text-slate-600">
                Tautan unduhan CV ini tidak dapat digunakan. Minta tautan baru kepada pengelola rekrutmen.
            </p>
        @endauth

        <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-lg bg-kmid-orange px-5 py-3 text-sm font-bold text-slate-900 transition hover:bg-kmid-orange-hover sm:w-auto">
                        Keluar dan ganti akun
                    </button>
                </form>
            @endauth
            <a href="{{ route('home') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Kembali ke beranda
            </a>
        </div>
    </main>
</body>
</html>
