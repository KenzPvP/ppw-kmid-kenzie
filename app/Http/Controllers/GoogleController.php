<?php

namespace App\Http\Controllers;

use App\Jobs\KirimEmailSelamatDatang;
use App\Mail\LoginBaruMail;
use App\Models\Role;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * 1) Arahkan user ke halaman login Google dengan pembatasan domain kampus.
     */
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')
            ->with(['hd' => 'mail.ugm.ac.id'])
            ->redirect();
    }

    /**
     * 2) Google mengembalikan user ke sini setelah proses autentikasi.
     */
    public function callback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->with('error', 'Login dengan Google gagal atau dibatalkan. Silakan coba lagi.');
        }

        $email = strtolower((string) $googleUser->getEmail());

        // Tugas 2: Tolak user yang emailnya tidak diakhiri @mail.ugm.ac.id
        if (! str_ends_with($email, '@mail.ugm.ac.id')) {
            return redirect()->route('login')
                ->with('error', 'Akses ditolak. Hanya email kampus (@mail.ugm.ac.id) yang diizinkan untuk masuk.');
        }

        // 3) Cari user berdasarkan google_id atau email (jika dulu daftar manual)
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        $userBaru = false;

        if (! $user) {
            // 4a) Belum terdaftar -> buat akun calon member baru
            $userRole = Role::firstOrCreate(
                ['name' => 'user'],
                ['description' => 'Member Biasa / Calon Anggota Baru KMID']
            );

            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $email,
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'role_id' => $userRole->id,
                'level' => 'user',
                'email_verified_at' => now(),
            ]);

            $userBaru = true;
        } else {
            // 4b) Sudah terdaftar -> perbarui data Google-nya
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
            ]);
        }

        // 5) Login-kan user ke aplikasi Laravel
        Auth::login($user, remember: true);
        $request->session()->regenerate();

        // 6) Khusus user baru: kirim email selamat datang & notifikasi admin lewat queue
        if ($userBaru) {
            KirimEmailSelamatDatang::dispatch($user);

            $admins = User::where('level', 'admin')->get();
            foreach ($admins as $admin) {
                $admin->notify(new UserBaruNotification($user));
            }
        }

        // Tugas 3: Kirim email notifikasi login baru via queue setiap kali user login
        Mail::to($user->email)->queue(new LoginBaruMail(
            user: $user,
            waktuLogin: now()->format('d M Y H:i:s'),
            ipAddress: $request->ip() ?? '127.0.0.1',
        ));

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang, '.$user->name.'!');
    }
}
