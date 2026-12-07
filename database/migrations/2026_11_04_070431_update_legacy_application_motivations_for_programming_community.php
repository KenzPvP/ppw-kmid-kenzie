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
        $motivationMapping = [
            'Ingin memimpin digitalisasi dakwah kampus dan memperluas sinergi antar civitas akademika.' => 'Ingin membangun produk digital yang bermanfaat dan membantu komunitas programmer berkembang.',
            'Tertarik dalam pengembangan sumber daya manusia dan pendampingan calon anggota baru.' => 'Senang berbagi pengetahuan pemrograman dan mendampingi anggota saat belajar teknologi baru.',
            'Memperluas kemitraan strategis lembaga dengan organisasi dakwah lainnya.' => 'Ingin memperluas kolaborasi dengan komunitas teknologi dan mitra industri.',
            'Ingin berkontribusi nyata melalui aksi pemeriksaan kesehatan dan baksos masyarakat.' => 'Ingin membuat solusi digital yang membantu menjawab kebutuhan masyarakat.',
            'Membangun komunikasi publik yang inklusif bagi seluruh mahasiswa kampus.' => 'Ingin menghubungkan programmer lintas minat dan membuat kegiatan belajar yang inklusif.',
            'Membina ukhuwah mahasiswi melalui kajian keputrian dan program edukasi kesehatan.' => 'Tertarik merancang pengalaman aplikasi yang mudah digunakan dan aksesibel.',
            'Siap berkontribusi aktif dalam pengelolaan operasional dan sarana kegiatan.' => 'Ingin belajar mengelola infrastruktur aplikasi dan menjaga layanan komunitas tetap andal.',
            'Membantu pendampingan mental health dan self-growth kader organisasi.' => 'Ingin membangun lingkungan belajar pemrograman yang suportif dan kolaboratif.',
            'Ingin mengabdi langsung melalui program desa binaan dan ketahanan pangan.' => 'Ingin berkolaborasi membuat teknologi yang menjawab tantangan di sekitar kita.',
            'Menghadirkan riset data dan infografis lingkungan bernilai dakwah.' => 'Tertarik mengeksplorasi data dan kecerdasan buatan melalui proyek nyata.',
            'Mendukung advokasi mahasiswa dan kepatuhan hukum organisasi.' => 'Ingin memahami etika, privasi, dan tata kelola yang baik dalam pengembangan teknologi.',
            'Melakukan program konservasi alam dan penghijauan bersama masyarakat desa.' => 'Tertarik mengembangkan aplikasi yang mendukung keberlanjutan dan lingkungan.',
            'Melakukan analisis data survei mahasiswa untuk program kerja berbasis kebutuhan nyata.' => 'Ingin menggunakan analisis data untuk memahami kebutuhan pengguna dan mengevaluasi produk.',
            'Menjadi fasilitator training dan mentoring adik tingkat yang hangat dan suportif.' => 'Ingin memfasilitasi sesi coding dan membantu rekan mengembangkan portofolio.',
            'Mempelajari tata kelola komunitas mahasiswa berbasis riset kewilayahan.' => 'Ingin belajar praktik rekayasa perangkat lunak melalui kolaborasi dan proyek komunitas.',
        ];

        foreach ($motivationMapping as $oldMotivation => $newMotivation) {
            DB::table('applications')
                ->where('motivation_letter', $oldMotivation)
                ->update(['motivation_letter' => $newMotivation]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $motivationMapping = [
            'Ingin membangun produk digital yang bermanfaat dan membantu komunitas programmer berkembang.' => 'Ingin memimpin digitalisasi dakwah kampus dan memperluas sinergi antar civitas akademika.',
            'Senang berbagi pengetahuan pemrograman dan mendampingi anggota saat belajar teknologi baru.' => 'Tertarik dalam pengembangan sumber daya manusia dan pendampingan calon anggota baru.',
            'Ingin memperluas kolaborasi dengan komunitas teknologi dan mitra industri.' => 'Memperluas kemitraan strategis lembaga dengan organisasi dakwah lainnya.',
            'Ingin membuat solusi digital yang membantu menjawab kebutuhan masyarakat.' => 'Ingin berkontribusi nyata melalui aksi pemeriksaan kesehatan dan baksos masyarakat.',
            'Ingin menghubungkan programmer lintas minat dan membuat kegiatan belajar yang inklusif.' => 'Membangun komunikasi publik yang inklusif bagi seluruh mahasiswa kampus.',
            'Tertarik merancang pengalaman aplikasi yang mudah digunakan dan aksesibel.' => 'Membina ukhuwah mahasiswi melalui kajian keputrian dan program edukasi kesehatan.',
            'Ingin belajar mengelola infrastruktur aplikasi dan menjaga layanan komunitas tetap andal.' => 'Siap berkontribusi aktif dalam pengelolaan operasional dan sarana kegiatan.',
            'Ingin membangun lingkungan belajar pemrograman yang suportif dan kolaboratif.' => 'Membantu pendampingan mental health dan self-growth kader organisasi.',
            'Ingin berkolaborasi membuat teknologi yang menjawab tantangan di sekitar kita.' => 'Ingin mengabdi langsung melalui program desa binaan dan ketahanan pangan.',
            'Tertarik mengeksplorasi data dan kecerdasan buatan melalui proyek nyata.' => 'Menghadirkan riset data dan infografis lingkungan bernilai dakwah.',
            'Ingin memahami etika, privasi, dan tata kelola yang baik dalam pengembangan teknologi.' => 'Mendukung advokasi mahasiswa dan kepatuhan hukum organisasi.',
            'Tertarik mengembangkan aplikasi yang mendukung keberlanjutan dan lingkungan.' => 'Melakukan program konservasi alam dan penghijauan bersama masyarakat desa.',
            'Ingin menggunakan analisis data untuk memahami kebutuhan pengguna dan mengevaluasi produk.' => 'Melakukan analisis data survei mahasiswa untuk program kerja berbasis kebutuhan nyata.',
            'Ingin memfasilitasi sesi coding dan membantu rekan mengembangkan portofolio.' => 'Menjadi fasilitator training dan mentoring adik tingkat yang hangat dan suportif.',
            'Ingin belajar praktik rekayasa perangkat lunak melalui kolaborasi dan proyek komunitas.' => 'Mempelajari tata kelola komunitas mahasiswa berbasis riset kewilayahan.',
        ];

        foreach ($motivationMapping as $newMotivation => $oldMotivation) {
            DB::table('applications')
                ->where('motivation_letter', $newMotivation)
                ->update(['motivation_letter' => $oldMotivation]);
        }
    }
};
