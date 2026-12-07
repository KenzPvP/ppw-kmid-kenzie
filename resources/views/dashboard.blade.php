<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <nav class="sticky top-0 z-20 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3 font-extrabold text-slate-900">
                <span class="grid size-9 place-items-center rounded-lg bg-kmid-blue text-xs font-bold text-white">KM</span>
                <span>{{ config('app.name') }} Portal</span>
            </a>

            <div class="flex items-center gap-3">
                @if ($user->isAdmin())
                    @php($unreadCount = $user->unreadNotifications()->count())
                    <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5">
                        <span class="text-xs font-semibold text-slate-700">Notifikasi</span>
                        <span class="inline-flex min-w-[1.25rem] items-center justify-center rounded-full {{ $unreadCount > 0 ? 'bg-rose-600 text-white' : 'bg-slate-200 text-slate-700' }} px-1.5 py-0.5 text-[11px] font-bold">
                            {{ $unreadCount }}
                        </span>
                        @if ($unreadCount > 0)
                            <form action="{{ route('notifikasi.baca') }}" method="POST">
                                @csrf
                                <button type="submit" class="rounded-lg bg-emerald-600 px-2.5 py-1 text-[11px] font-semibold text-white transition hover:bg-emerald-700">
                                    Tandai semua dibaca
                                </button>
                            </form>
                        @endif
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="hidden rounded-lg bg-kmid-blue px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-kmid-blue-hover sm:inline-block">
                        Admin Panel
                    </a>
                @endif

                <div class="flex items-center gap-2">
                    @if ($user->avatar)
                        <img src="{{ $user->avatar }}" class="size-8 rounded-full object-cover ring-1 ring-slate-200" alt="Avatar" referrerpolicy="no-referrer">
                    @endif
                    <span class="hidden text-sm font-semibold text-slate-700 sm:inline">{{ $user->name }}</span>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-rose-50 hover:text-rose-700">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-800">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid gap-6 md:grid-cols-12">
            <div class="md:col-span-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm">
                    @if ($user->avatar)
                        <img src="{{ $user->avatar }}" class="mx-auto mb-4 size-20 rounded-full object-cover ring-2 ring-emerald-500/30" alt="Avatar" referrerpolicy="no-referrer">
                    @else
                        <div class="mx-auto mb-4 grid size-20 place-items-center rounded-full bg-blue-50 text-2xl font-bold text-kmid-blue">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                    @endif
                    <h2 class="text-lg font-extrabold text-slate-900">{{ $user->name }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $user->email }}</p>
                    <div class="mt-3 flex items-center justify-center gap-2">
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $user->isAdmin() ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                            {{ $user->role?->name ?? $user->level ?? 'user' }}
                        </span>
                        @if ($user->google_id)
                            <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                Google SSO
                            </span>
                        @endif
                    </div>

                    <div class="mt-6 space-y-2 border-t border-slate-100 pt-4 text-left">
                        <a href="{{ route('recruitment-openings.index') }}" class="flex items-center justify-between rounded-lg bg-kmid-orange px-4 py-2.5 text-sm font-bold text-slate-900 transition hover:bg-kmid-orange-hover">
                            <span>Open Recruitment KMID</span>
                            <span>&rarr;</span>
                        </a>
                        <a href="{{ route('member.index') }}" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            <span>Katalog Member</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="md:col-span-8">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-bold text-slate-900">Notifikasi</h3>
                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-600">
                                {{ $user->unreadNotifications->count() }} belum dibaca
                            </span>
                        </div>
                        @if ($user->unreadNotifications->count())
                            <form action="{{ route('notifikasi.baca') }}" method="POST">
                                @csrf
                                <button type="submit" class="rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100">
                                    Tandai semua dibaca
                                </button>
                            </form>
                        @endif
                    </div>
                    <ul class="divide-y divide-slate-100">
                        @forelse ($notifikasi as $n)
                            <li class="flex items-start justify-between gap-4 px-6 py-4 {{ $n->read_at ? 'bg-white' : 'bg-emerald-50/40' }}">
                                <div>
                                    <p class="text-sm {{ $n->read_at ? 'text-slate-600' : 'font-semibold text-slate-900' }}">
                                        {{ $n->data['pesan'] ?? 'Notifikasi baru' }}
                                    </p>
                                    @if (!empty($n->data['email']))
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $n->data['email'] }}</p>
                                    @endif
                                </div>
                                <small class="shrink-0 text-xs text-slate-400">{{ $n->created_at->diffForHumans() }}</small>
                            </li>
                        @empty
                            <li class="px-6 py-8 text-center text-sm text-slate-400">
                                Belum ada notifikasi.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
