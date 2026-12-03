<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\RoadmapStep;
use Illuminate\Database\Seeder;

/**
 * Isi awal roadmap 7 step. Sengaja singkat: satu kalimat tujuan dan 3-4 poin satu baris per step.
 * Aman dijalankan ulang: step dicocokkan lewat nomor dan poinnya diganti dengan isi di file ini.
 * Setelah tayang, ubah lewat Admin > Roadmap.
 */
class RoadmapSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->steps() as $number => [$label, $title, $goal, $output, $points]) {
            $model = RoadmapStep::updateOrCreate(['number' => $number], [
                'label' => $label,
                'title' => $title,
                'goal' => $goal,
                'description' => null,
                'materials' => null,
                'output' => $output,
                'is_published' => true,
            ]);

            $model->activities()->delete();
            foreach ($points as $i => $text) {
                $model->activities()->create(['text' => $text, 'sort_order' => $i]);
            }
        }

        // Tempelkan produk awal ke step yang relevan (hanya bila belum diatur admin).
        foreach (['ebook-kenali-dirimu' => 1, 'ebook-kenali-dirimu-lengkap' => 1, 'tabel-profesi-remote' => 2, 'peta-profesi-remote' => 2, 'checklist-cv-remote' => 5, 'starter-kit-cv-remote' => 5, 'ebook-cv-klien-luar-negeri' => 5, '50-jawaban-interview-luar-negeri' => 5, '100-remote-job-websites' => 6, 'database-loker-remote' => 6] as $slug => $n) {
            Product::where('slug', $slug)->whereNull('roadmap_step')->update(['roadmap_step' => $n]);
        }
    }

    /** [label, judul, tujuan satu kalimat, output, poin satu baris] */
    private function steps(): array
    {
        return [
            1 => ['Self Discovery', 'Kenali dirimu', 'Lihat modal yang sudah kamu punya sebelum memilih arah.', 'Tahu arah karier', [
                'Tulis semua pengalamanmu, termasuk organisasi dan jualan online',
                'Cek level bahasa Inggrismu lewat tes gratis EF SET',
                'Pastikan punya laptop dan internet yang stabil',
                'Tentukan mau kerja tetap, freelance, atau sampingan',
            ]],
            2 => ['Career Selection', 'Pilih satu profesi', 'Fokus ke satu profesi yang paling dekat dengan modalmu.', 'Profesi pilihan', [
                'Pemula paling cepat mulai dari customer support, VA, atau content writer',
                'Baca 10 lowongan profesi itu dan catat skill yang sering diminta',
                'Pilih satu dulu, jangan melamar sebagai orang yang "bisa semua"',
            ]],
            3 => ['Skill Development', 'Belajar skill intinya', 'Pelajari secukupnya, lalu langsung praktik.', 'Skill siap pakai', [
                'Pelajari skill dari daftar lowongan yang kamu catat di step 2',
                'Latih bahasa Inggris tertulis, karena kerja remote banyak lewat chat',
                'Kuasai Google Workspace, Slack, dan Zoom',
                'Setiap selesai belajar, buat satu hasil karya',
            ]],
            4 => ['Portfolio Building', 'Buat portofolio', 'Tunjukkan bukti, bukan sekadar sertifikat.', 'Portofolio', [
                'Siapkan 3 contoh kerja terbaik',
                'Belum punya klien? Buat proyek latihan dari masalah nyata',
                'Kumpulkan semuanya dalam satu link yang bisa dibuka di HP',
            ]],
            5 => ['Career Preparation', 'Siapkan lamaran', 'Rapikan semua yang akan dilihat perekrut.', 'Siap melamar', [
                'CV bahasa Inggris, 1-2 halaman, tanpa tabel dan foto',
                'Cover letter singkat: 3 paragraf, beda untuk tiap perusahaan',
                'Lengkapi profil LinkedIn',
                'Latih jawaban interview yang paling sering ditanyakan',
            ]],
            6 => ['Job Acquisition', 'Mulai melamar', 'Rutin melamar, catat hasilnya, perbaiki dari penolakan.', 'Dapat kerja atau klien', [
                'Kirim 5-10 lamaran yang disesuaikan setiap minggu',
                'Cek syarat lokasi: tidak semua "remote" bisa dari Indonesia',
                'Follow-up 5-7 hari setelah melamar',
                'Jangan pernah membayar untuk melamar kerja',
            ]],
            7 => ['Remote Professional', 'Bertahan dan naik level', 'Jaga kepercayaan tim dan terus berkembang.', 'Karier remote yang stabil', [
                'Punya jam kerja yang tetap',
                'Kabari progres kerjamu tanpa harus ditanya',
                'Pisahkan rekening kerja dan sisihkan untuk pajak',
            ]],
        ];
    }
}
