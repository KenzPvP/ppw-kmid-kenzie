<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberController extends Controller
{
    /**
     * Menampilkan daftar member & pendaftar baru dengan filter, pencarian, dan statistik.
     */
    public function index(Request $request): View
    {
        $query = User::with(['role', 'profile', 'application']);

        // SOAL 5: Pencarian berdasarkan Nama, Email, NIM, atau Jurusan
        if ($request->filled('cari')) {
            $keyword = trim($request->cari);
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhereHas('profile', function ($profileQuery) use ($keyword) {
                        $profileQuery->where('nim', 'like', "%{$keyword}%")
                            ->orWhere('major', 'like', "%{$keyword}%")
                            ->orWhere('faculty', 'like', "%{$keyword}%");
                    });
            });
        }

        // SOAL 3: Filter berdasarkan Role (User Biasa, Admin, Superadmin)
        if ($request->filled('role') && $request->role !== 'semua') {
            $selectedRole = $request->role;
            $query->whereHas('role', function ($roleQuery) use ($selectedRole) {
                $roleQuery->where('name', $selectedRole);
            });
        }

        // Filter opsional berdasarkan status seleksi aplikasi
        if ($request->filled('status') && $request->status !== 'semua') {
            $selectedStatus = $request->status;
            $query->whereHas('application', function ($appQuery) use ($selectedStatus) {
                $appQuery->where('status', $selectedStatus);
            });
        }

        // Data utama hasil filter / pencarian
        $members = $query->latest()->get();

        // SOAL 2: Tampilkan 5 Member / Pendaftar Terbaru
        $latestMembers = User::with(['role', 'profile', 'application'])
            ->latest()
            ->take(5)
            ->get();

        // SOAL 4: Statistik Member / Pendaftar
        $totalMembers = User::count();
        $totalUserBiasa = User::whereHas('role', fn ($q) => $q->where('name', 'user'))->count();
        $totalAdmin = User::whereHas('role', fn ($q) => $q->where('name', 'admin'))->count();
        $totalSuperadmin = User::whereHas('role', fn ($q) => $q->where('name', 'superadmin'))->count();
        $totalAccepted = Application::where('status', 'accepted')->count();
        $totalInProcess = Application::whereIn('status', ['submitted', 'screening', 'interview'])->count();

        // Simulasi kas/iuran pendaftaran member baru (Format Rupiah)
        $biayaPendaftaranPerMember = 50000;
        $totalKasPendaftaran = $totalMembers * $biayaPendaftaranPerMember;
        $kasTertinggi = $biayaPendaftaranPerMember;
        $kasTerendah = $biayaPendaftaranPerMember;

        $statistics = [
            'total_members' => $totalMembers,
            'total_user_biasa' => $totalUserBiasa,
            'total_admin' => $totalAdmin,
            'total_superadmin' => $totalSuperadmin,
            'total_accepted' => $totalAccepted,
            'total_in_process' => $totalInProcess,
            'total_kas_format' => 'Rp '.number_format($totalKasPendaftaran, 0, ',', '.'),
            'kas_per_member_format' => 'Rp '.number_format($biayaPendaftaranPerMember, 0, ',', '.'),
        ];

        // Daftar role untuk dropdown filter
        $roles = Role::all();

        return view('member.index', [
            'members' => $members,
            'latestMembers' => $latestMembers,
            'roles' => $roles,
            'statistics' => $statistics,
            'keyword' => $request->cari ?? '',
            'currentRole' => $request->role ?? 'semua',
            'currentStatus' => $request->status ?? 'semua',
        ]);
    }

    /**
     * SOAL 2: Menampilkan halaman khusus 5 Member / Pendaftar Terbaru.
     */
    public function terbaru(): View
    {
        $latestMembers = User::with(['role', 'profile', 'application'])
            ->latest()
            ->take(5)
            ->get();

        return view('member.terbaru', [
            'latestMembers' => $latestMembers,
        ]);
    }
}
