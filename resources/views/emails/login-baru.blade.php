<x-mail::message>
# Aktivitas Login Terdeteksi

Halo **{{ $user->name }}**,

Akun Anda baru saja masuk ke portal **{{ config('app.name') }}** menggunakan Google SSO.

<x-mail::panel>
- **Email Akun:** {{ $user->email }}
- **Waktu Login:** {{ $waktuLogin }}
- **Alamat IP:** {{ $ipAddress }}
</x-mail::panel>

Jika aktivitas ini memang dilakukan oleh Anda, Anda dapat mengabaikan email ini. Jika bukan Anda, segera hubungi pengurus KMID UGM.

<x-mail::button :url="route('dashboard')">
Buka Dashboard
</x-mail::button>

Salam,<br>
**Tim Keamanan {{ config('app.name') }}**
</x-mail::message>
