<x-mail::message>
# Halo, {{ $user->name }}!

Selamat datang di portal penerimaan member **{{ config('app.name') }} (Komunitas Programmer UGM)**.

Akun Anda telah berhasil didaftarkan menggunakan akun Google kampus (**{{ $user->email }}**). Mulai sekarang Anda dapat masuk cukup dengan menekan tombol **Login dengan Google** tanpa perlu mengingat kata sandi baru.

<x-mail::panel>
**Langkah Selanjutnya:**
- Lengkapi profil dan cek jadwal pembukaan divisi pada halaman **Open Recruitment**.
- Kirim lamaran keahlian dan unggah CV Anda melalui dashboard portal.
</x-mail::panel>

<x-mail::button :url="route('dashboard')">
Buka Dashboard
</x-mail::button>

Salam hangat,<br>
**Tim Rekrutmen {{ config('app.name') }}**
</x-mail::message>
