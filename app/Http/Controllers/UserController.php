<?php

namespace App\Http\Controllers;

use App\Mail\ApplicationStatusUpdatedMail;
use App\Models\Application;
use App\Models\RecruitmentOpening;
use App\Models\RecruitmentPeriod;
use App\Models\Role;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Tampilkan halaman Dashboard Admin manajemen data User.
     */
    public function index(Request $request): View
    {
        $query = User::with(['role', 'profile', 'application']);

        // Pencarian multi-kolom (Nama, Email, NIM, Jurusan, Fakultas)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('profile', function ($pq) use ($search) {
                        $pq->where('nim', 'like', "%{$search}%")
                            ->orWhere('major', 'like', "%{$search}%")
                            ->orWhere('faculty', 'like', "%{$search}%");
                    });
            });
        }

        // Filter berdasarkan Role
        if ($request->filled('role') && $request->role !== 'all') {
            $selectedRole = $request->role;
            $query->whereHas('role', function ($rq) use ($selectedRole) {
                $rq->where('name', $selectedRole);
            });
        }

        // Data utama dengan pagination
        $users = $query->latest()->paginate(10)->withQueryString();

        // Statistik Dashboard Ringkas
        $totalUsers = User::count();
        $totalSuperadmin = User::whereHas('role', fn ($q) => $q->where('name', 'superadmin'))->count();
        $totalAdmin = User::whereHas('role', fn ($q) => $q->where('name', 'admin'))->count();
        $totalUserBiasa = User::whereHas('role', fn ($q) => $q->where('name', 'user'))->count();
        $totalApplications = Application::count();

        $stats = [
            'total' => $totalUsers,
            'superadmin' => $totalSuperadmin,
            'admin' => $totalAdmin,
            'user' => $totalUserBiasa,
            'applications' => $totalApplications,
        ];

        $roles = Role::all();
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->limit(10)
            ->get()
            ->map(static function (DatabaseNotification $notification): array {
                $data = $notification->data;
                $data['cv_download_url'] = isset($data['document_id'])
                    ? URL::temporarySignedRoute(
                        'applications.cv.download',
                        now()->addMinutes(30),
                        ['document' => $data['document_id']],
                    )
                    : null;

                return $data;
            });

        return view('admin.users.index', [
            'users' => $users,
            'roles' => $roles,
            'stats' => $stats,
            'notifications' => $notifications,
            'search' => $request->search ?? '',
            'currentRole' => $request->role ?? 'all',
        ]);
    }

    /**
     * Tampilkan form pembuatan user baru.
     */
    public function create(): View
    {
        $roles = Role::all();
        $periods = RecruitmentPeriod::all();

        return view('admin.users.create', [
            'roles' => $roles,
            'periods' => $periods,
            'divisions' => RecruitmentOpening::DIVISIONS,
        ]);
    }

    /**
     * Simpan user baru ke basis data.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role_id' => ['required', 'exists:roles,id'],
            'nim' => ['required', 'string', 'max:50', 'unique:user_profiles,nim'],
            'faculty' => ['required', 'string', 'max:255'],
            'major' => ['required', 'string', 'max:255'],
            'batch_year' => ['required', 'numeric', 'min:2015', 'max:2030'],
            'phone_number' => ['nullable', 'string', 'max:25'],
            'address' => ['nullable', 'string'],
            'first_division' => ['nullable', 'string', Rule::in(RecruitmentOpening::DIVISIONS)],
            'second_division' => ['nullable', 'string', Rule::in(RecruitmentOpening::DIVISIONS)],
            'status' => ['nullable', 'string', 'in:submitted,screening,interview,accepted,rejected'],
            'motivation_letter' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar pada sistem.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role_id.required' => 'Pilihan Role wajib dipilih.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM ini sudah terdaftar pada akun lain.',
            'faculty.required' => 'Fakultas / Sekolah wajib diisi.',
            'major.required' => 'Program Studi / Jurusan wajib diisi.',
            'batch_year.required' => 'Tahun angkatan wajib diisi.',
        ]);

        $role = Role::findOrFail($validated['role_id']);

        $statusApplication = DB::transaction(function () use ($validated, $role): ?Application {
            // 1. Buat User
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role_id' => $validated['role_id'],
                'level' => $this->levelForRole($role),
            ]);

            // 2. Buat User Profile
            UserProfile::create([
                'user_id' => $user->id,
                'nim' => $validated['nim'],
                'full_name' => $validated['name'],
                'faculty' => $validated['faculty'],
                'major' => $validated['major'],
                'batch_year' => $validated['batch_year'],
                'phone_number' => $validated['phone_number'] ?? null,
                'address' => $validated['address'] ?? null,
            ]);

            // 3. Buat Application Rekrutmen jika pilar divisi diisi
            if (! empty($validated['first_division'])) {
                $period = RecruitmentPeriod::first() ?? RecruitmentPeriod::create([
                    'name' => 'Open Recruitment Komunitas Programmer KMID',
                    'starts_at' => now()->toDateString(),
                    'ends_at' => now()->addMonth()->toDateString(),
                    'status' => 'open',
                ]);

                return Application::create([
                    'recruitment_period_id' => $period->id,
                    'user_id' => $user->id,
                    'first_division' => $validated['first_division'],
                    'second_division' => $validated['second_division'] ?? null,
                    'motivation_letter' => $validated['motivation_letter'] ?? 'Tertarik belajar dan berkontribusi dalam proyek komunitas programmer.',
                    'status' => $validated['status'] ?? 'submitted',
                ]);
            }

            return null;
        });

        if ($statusApplication instanceof Application) {
            $this->queueApplicationStatusEmail($statusApplication);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'User dan akun member baru berhasil ditambahkan!');
    }

    /**
     * Tampilkan rincian detail profil & akun user.
     */
    public function show(User $user): View
    {
        $user->load(['role', 'profile', 'application.recruitmentPeriod', 'applications']);

        return view('admin.users.show', [
            'user' => $user,
        ]);
    }

    /**
     * Tampilkan form untuk mengedit user.
     */
    public function edit(User $user): View
    {
        $user->load(['role', 'profile', 'application']);
        $roles = Role::all();

        return view('admin.users.edit', [
            'user' => $user,
            'roles' => $roles,
            'divisions' => RecruitmentOpening::DIVISIONS,
        ]);
    }

    /**
     * Perbarui data user di basis data.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'role_id' => ['required', 'exists:roles,id'],
            'nim' => ['required', 'string', 'max:50', Rule::unique('user_profiles', 'nim')->ignore($user->profile?->id)],
            'faculty' => ['required', 'string', 'max:255'],
            'major' => ['required', 'string', 'max:255'],
            'batch_year' => ['required', 'numeric', 'min:2015', 'max:2030'],
            'phone_number' => ['nullable', 'string', 'max:25'],
            'address' => ['nullable', 'string'],
            'first_division' => ['nullable', 'string', Rule::in(RecruitmentOpening::DIVISIONS)],
            'second_division' => ['nullable', 'string', Rule::in(RecruitmentOpening::DIVISIONS)],
            'status' => ['nullable', 'string', 'in:submitted,screening,interview,accepted,rejected'],
            'motivation_letter' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'password.min' => 'Password baru minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'role_id.required' => 'Role wajib dipilih.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM ini sudah digunakan oleh akun lain.',
            'faculty.required' => 'Fakultas / Sekolah wajib diisi.',
            'major.required' => 'Program Studi / Jurusan wajib diisi.',
            'batch_year.required' => 'Tahun angkatan wajib diisi.',
        ]);

        $role = Role::findOrFail($validated['role_id']);

        $statusApplication = DB::transaction(function () use ($validated, $user, $role): ?Application {
            // 1. Update Akun User
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role_id' => $validated['role_id'],
                'level' => $this->levelForRole($role),
            ];

            if (! empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $user->update($userData);

            // 2. Update atau Buat User Profile
            UserProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nim' => $validated['nim'],
                    'full_name' => $validated['name'],
                    'faculty' => $validated['faculty'],
                    'major' => $validated['major'],
                    'batch_year' => $validated['batch_year'],
                    'phone_number' => $validated['phone_number'] ?? null,
                    'address' => $validated['address'] ?? null,
                ]
            );

            // 3. Update atau Buat Application jika divisi diisi
            if (! empty($validated['first_division'])) {
                $period = RecruitmentPeriod::first() ?? RecruitmentPeriod::create([
                    'name' => 'Open Recruitment Komunitas Programmer KMID',
                    'starts_at' => now()->toDateString(),
                    'ends_at' => now()->addMonth()->toDateString(),
                    'status' => 'open',
                ]);

                $existingApplication = Application::query()
                    ->where('user_id', $user->id)
                    ->where('recruitment_period_id', $period->id)
                    ->first();

                $application = Application::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'recruitment_period_id' => $period->id,
                    ],
                    [
                        'first_division' => $validated['first_division'],
                        'second_division' => $validated['second_division'] ?? null,
                        'motivation_letter' => $validated['motivation_letter'] ?? 'Tertarik belajar dan berkontribusi dalam proyek komunitas programmer.',
                        'status' => $validated['status'] ?? 'submitted',
                    ]
                );

                if ($existingApplication === null || $existingApplication->status !== $application->status) {
                    return $application;
                }
            }

            return null;
        });

        if ($statusApplication instanceof Application) {
            $this->queueApplicationStatusEmail($statusApplication);
        }

        return redirect()->route('admin.users.index')
            ->with('success', "Data user \"{$user->name}\" berhasil diperbarui!");
    }

    /**
     * Hapus user dari basis data.
     */
    public function destroy(User $user): RedirectResponse
    {
        $userName = $user->name;

        DB::transaction(function () use ($user) {
            // Cascade delete profile & applications
            $user->profile()?->delete();
            $user->applications()?->delete();
            $user->delete();
        });

        return redirect()->route('admin.users.index')
            ->with('success', "User \"{$userName}\" berhasil dihapus dari sistem.");
    }

    private function levelForRole(Role $role): string
    {
        return in_array($role->name, ['admin', 'superadmin'], true) ? 'admin' : 'user';
    }

    private function queueApplicationStatusEmail(Application $application): void
    {
        if (! in_array($application->status, ['accepted', 'rejected'], true)) {
            return;
        }

        $application->loadMissing(['user', 'recruitmentOpening']);

        Mail::to($application->user->email)
            ->queue(new ApplicationStatusUpdatedMail($application));
    }
}
