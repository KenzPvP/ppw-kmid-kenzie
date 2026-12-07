<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $divisionMapping = [
            'Syiar & Media' => 'Web & App Development',
            'PSDM & Kaderisasi' => 'Learning & Mentoring',
            'Humas & Jaringan' => 'Community & Events',
            'Keilmuan & Riset' => 'Data & AI',
            'Sosial Masyarakat' => 'Tech for Society',
            'Kemuslimahan' => 'UI/UX & Product Design',
            'Sarana & Logistik' => 'Infrastructure & DevOps',
        ];

        DB::table('recruitment_openings')
            ->where('title', 'Lomba ngoding 10 detik')
            ->where('description', 'Lu ngoding 10 detik, gw kasih 10 juta. Beneran dah kata gw mah ya')
            ->update([
                'title' => 'Web Developer',
                'description' => 'Berkontribusi mengembangkan aplikasi dan produk digital komunitas.',
                'division' => 'Web & App Development',
            ]);

        foreach ($divisionMapping as $oldDivision => $newDivision) {
            DB::table('applications')
                ->where('first_division', $oldDivision)
                ->update(['first_division' => $newDivision]);
            DB::table('applications')
                ->where('second_division', $oldDivision)
                ->update(['second_division' => $newDivision]);
            DB::table('recruitment_openings')
                ->where('division', $oldDivision)
                ->update(['division' => $newDivision]);
        }

        DB::table('recruitment_periods')
            ->where('name', 'Open Recruitment Pengurus & Member KMID 2026/2027')
            ->update([
                'name' => 'Open Recruitment Komunitas Programmer KMID 2026/2027',
                'commitment_template_url' => null,
            ]);

        $roleDescriptions = [
            'superadmin' => [
                'Super Administrator dengan kendali penuh sistem dan verifikasi akhir',
                'Super Administrator dengan kendali penuh komunitas dan platform',
            ],
            'admin' => [
                'Administrator Divisi & Reviewer Seleksi Pendaftaran',
                'Administrator komunitas dan pengelola program',
            ],
            'user' => [
                'Member Biasa / Calon Anggota Baru KMID',
                'Anggota komunitas programmer KMID',
            ],
        ];

        foreach ($roleDescriptions as $role => [$oldDescription, $newDescription]) {
            DB::table('roles')
                ->where('name', $role)
                ->where('description', $oldDescription)
                ->update(['description' => $newDescription]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('recruitment_openings')
            ->where('title', 'Web Developer')
            ->where('description', 'Berkontribusi mengembangkan aplikasi dan produk digital komunitas.')
            ->update([
                'title' => 'Lomba ngoding 10 detik',
                'description' => 'Lu ngoding 10 detik, gw kasih 10 juta. Beneran dah kata gw mah ya',
                'division' => 'Keilmuan & Riset',
            ]);

        $divisionMapping = [
            'Web & App Development' => 'Syiar & Media',
            'Learning & Mentoring' => 'PSDM & Kaderisasi',
            'Community & Events' => 'Humas & Jaringan',
            'Data & AI' => 'Keilmuan & Riset',
            'Tech for Society' => 'Sosial Masyarakat',
            'UI/UX & Product Design' => 'Kemuslimahan',
            'Infrastructure & DevOps' => 'Sarana & Logistik',
        ];

        foreach ($divisionMapping as $newDivision => $oldDivision) {
            DB::table('applications')
                ->where('first_division', $newDivision)
                ->update(['first_division' => $oldDivision]);
            DB::table('applications')
                ->where('second_division', $newDivision)
                ->update(['second_division' => $oldDivision]);
            DB::table('recruitment_openings')
                ->where('division', $newDivision)
                ->update(['division' => $oldDivision]);
        }

        DB::table('recruitment_periods')
            ->where('name', 'Open Recruitment Komunitas Programmer KMID 2026/2027')
            ->update([
                'name' => 'Open Recruitment Pengurus & Member KMID 2026/2027',
                'commitment_template_url' => 'https://example.com/docs/surat_komitmen.pdf',
            ]);

        $roleDescriptions = [
            'superadmin' => [
                'Super Administrator dengan kendali penuh komunitas dan platform',
                'Super Administrator dengan kendali penuh sistem dan verifikasi akhir',
            ],
            'admin' => [
                'Administrator komunitas dan pengelola program',
                'Administrator Divisi & Reviewer Seleksi Pendaftaran',
            ],
            'user' => [
                'Anggota komunitas programmer KMID',
                'Member Biasa / Calon Anggota Baru KMID',
            ],
        ];

        foreach ($roleDescriptions as $role => [$newDescription, $oldDescription]) {
            DB::table('roles')
                ->where('name', $role)
                ->where('description', $newDescription)
                ->update(['description' => $oldDescription]);
        }
    }
};
