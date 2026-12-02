<?php

namespace Database\Seeders;

use App\Models\LearningPath;
use App\Models\Product;
use App\Models\RoadmapStep;
use Illuminate\Database\Seeder;

/**
 * Isi awal roadmap 7 step. Aman dijalankan ulang: step dicocokkan lewat nomor,
 * dan aktivitasnya diganti dengan isi di file ini. Setelah tayang, ubah lewat Admin → Roadmap.
 */
class RoadmapSeeder extends Seeder
{
    public function run(): void
    {
        $paths = LearningPath::pluck('id', 'slug');

        foreach ($this->steps() as $number => $step) {
            $model = RoadmapStep::updateOrCreate(['number' => $number], [
                'label' => $step['label'],
                'title' => $step['title'],
                'goal' => $step['goal'],
                'description' => $step['description'],
                'materials' => trim($step['materials']),
                'output' => $step['output'],
                'is_published' => true,
            ]);

            $model->activities()->delete();
            foreach ($step['activities'] as $i => $text) {
                $model->activities()->create(['text' => $text, 'sort_order' => $i]);
            }
            foreach ($step['per_path'] ?? [] as $slug => $lines) {
                if (! isset($paths[$slug])) {
                    continue;
                }
                foreach ($lines as $i => $text) {
                    $model->activities()->create(['text' => $text, 'learning_path_id' => $paths[$slug], 'sort_order' => 100 + $i]);
                }
            }
        }

        // Tempelkan produk awal ke step yang relevan (hanya bila belum diatur admin).
        foreach (['checklist-cv-remote' => 5, 'starter-kit-cv-remote' => 5, 'bank-jawaban-interview' => 5, 'database-loker-remote' => 6] as $slug => $n) {
            Product::where('slug', $slug)->whereNull('roadmap_step')->update(['roadmap_step' => $n]);
        }
    }

    private function steps(): array
    {
        return [
            1 => [
                'label' => 'Self Discovery',
                'title' => 'Kenali diri dan potensimu',
                'goal' => 'Mengenali kemampuan, minat, pengalaman, dan potensi diri sebelum memulai karier remote.',
                'description' => 'Banyak orang langsung melamar tanpa tahu kekuatannya sendiri. Satu jam di step ini menghemat berminggu-minggu mencoba arah yang salah.',
                'output' => 'Personal Career Direction',
                'activities' => [
                    'Mengisi Remote Readiness Assessment di bawah',
                    'Menulis daftar skill yang sudah kamu miliki',
                    'Mencatat pengalaman kerja, organisasi, dan pendidikan',
                    'Menentukan minat dan tujuan kariermu',
                    'Mengukur tingkat kemampuan bahasa Inggrismu',
                    'Menentukan target pekerjaan remote (full-time, freelance, atau sampingan)',
                ],
                'materials' => <<<'MD'
### Alat bantu
- [EF SET](https://www.efset.org): tes bahasa Inggris gratis 15–50 menit, hasilnya setara level CEFR (A1–C2).
- [16Personalities](https://www.16personalities.com/id): gambaran gaya kerja. Pakai sebagai bahan refleksi, bukan patokan.

### Pertanyaan untuk dijawab sendiri
- Pekerjaan apa yang pernah membuatmu lupa waktu?
- Hal apa yang sering orang minta tolong kepadamu?
- Berapa jam per hari yang realistis untuk belajar?
MD,
            ],
            2 => [
                'label' => 'Career Selection',
                'title' => 'Pilih satu profesi remote',
                'goal' => 'Menentukan profesi remote yang sesuai dengan kemampuan, minat, dan potensimu.',
                'description' => 'Fokus pada satu profesi dulu. Setelah memilih, roadmap di bawah otomatis menampilkan aktivitas khusus profesi itu.',
                'output' => 'Selected Remote Career',
                'activities' => [
                    'Mengenal berbagai profesi remote di tabel di bawah',
                    'Mempelajari tanggung jawab harian setiap profesi',
                    'Memahami skill yang dibutuhkan setiap profesi',
                    'Mempelajari peluang dan jenjang kariernya',
                    'Membandingkan dua sampai tiga pilihan profesi',
                    'Menentukan satu profesi utama sebagai fokus',
                ],
                'materials' => <<<'MD'
### Cara membandingkan profesi
- Buka beberapa lowongan untuk profesi itu dan catat skill yang paling sering diminta.
- Cari 3 orang dengan profesi itu di LinkedIn, lihat perjalanan kariernya.
- Pilih yang skill dasarnya paling dekat dengan yang sudah kamu punya.
MD,
            ],
            3 => [
                'label' => 'Skill Development',
                'title' => 'Bangun kemampuan',
                'goal' => 'Mengembangkan kemampuan teknis dan nonteknis yang dibutuhkan profesi pilihanmu.',
                'description' => 'Pelajari secukupnya untuk bisa mengerjakan proyek nyata, lalu langsung praktik. Skill yang tidak dipakai cepat hilang.',
                'output' => 'Skill Development Plan',
                'activities' => [
                    'Membuat jadwal belajar mingguan',
                    'Melatih bahasa Inggris profesional, terutama menulis',
                    'Melatih komunikasi tertulis dan lisan',
                    'Belajar memakai tools kerja digital (Google Workspace, Slack, Zoom)',
                    'Melatih manajemen waktu',
                    'Mengerjakan latihan dan proyek sederhana',
                ],
                'per_path' => [
                    'customer-support-remote' => ['Menyelesaikan kursus customer service dasar', 'Mempelajari tools tiket seperti Zendesk atau Freshdesk', 'Berlatih menulis balasan untuk komplain, refund, dan pertanyaan teknis'],
                    'virtual-assistant' => ['Menguasai Google Sheets: rumus dasar, filter, dan sortir', 'Belajar Trello atau Notion untuk mengelola tugas', 'Berlatih mengatur jadwal dan email orang lain'],
                    'content-writer' => ['Mempelajari dasar SEO writing', 'Menulis satu artikel latihan per minggu', 'Belajar riset kata kunci dengan tools gratis'],
                    'social-media-specialist' => ['Menguasai Canva untuk konten', 'Mempelajari cara kerja algoritma tiap platform', 'Belajar membaca insight dan analitik akun'],
                    'web-developer' => ['Menguasai HTML, CSS, dan JavaScript', 'Belajar Git dan GitHub', 'Mendalami satu framework (React, Vue, atau Laravel)'],
                    'graphic-designer' => ['Mempelajari dasar tipografi, warna, dan komposisi', 'Menguasai Figma atau Canva tingkat lanjut', 'Mengerjakan brief desain latihan'],
                    'digital-marketer' => ['Mempelajari dasar funnel dan metrik pemasaran', 'Mendalami satu kanal: iklan berbayar, SEO, atau email', 'Belajar Google Analytics'],
                    'data-analyst' => ['Menguasai spreadsheet: pivot table dan grafik', 'Belajar SQL dasar', 'Belajar membuat dashboard di Looker Studio'],
                ],
                'materials' => <<<'MD'
### Bahasa Inggris
- [British Council LearnEnglish](https://learnenglish.britishcouncil.org): materi gratis dari dasar sampai mahir.
- [BBC Learning English](https://www.bbc.co.uk/learningenglish): latihan bisnis dan percakapan.

### Kursus gratis
- [HubSpot Academy](https://academy.hubspot.com): customer service, marketing, penjualan.
- [freeCodeCamp](https://www.freecodecamp.org): pemrograman dan analisis data.
- [Canva Design School](https://www.canva.com/designschool/): desain dasar.

Panduan per profesi yang lebih lengkap ada di halaman **Profesi**.
MD,
            ],
            4 => [
                'label' => 'Portfolio Building',
                'title' => 'Bangun portofolio',
                'goal' => 'Membuktikan kemampuan lewat hasil kerja nyata yang bisa ditunjukkan ke perusahaan atau klien.',
                'description' => 'Untuk kerja remote, portofolio sering lebih menentukan daripada ijazah. Tiga karya yang rapi dan dijelaskan dengan baik sudah cukup untuk mulai.',
                'output' => 'Professional Portfolio',
                'activities' => [
                    'Menentukan jenis portofolio yang cocok untuk profesimu',
                    'Membuat satu proyek simulasi',
                    'Mengerjakan satu proyek pribadi',
                    'Menulis studi kasus: masalah, proses, hasil',
                    'Mendokumentasikan hasil pekerjaan dengan rapi',
                    'Membuat halaman atau website portofolio',
                    'Mengumpulkan testimoni bila ada',
                ],
                'per_path' => [
                    'customer-support-remote' => ['Membuat dokumen berisi 3–5 contoh balasan pelanggan', 'Menulis satu artikel FAQ untuk produk fiktif'],
                    'virtual-assistant' => ['Membuat contoh spreadsheet riset atau database', 'Membuat SOP singkat untuk satu tugas admin'],
                    'content-writer' => ['Mengumpulkan 5 artikel terbaik dalam satu halaman', 'Menulis satu artikel tamu di blog orang lain'],
                    'social-media-specialist' => ['Mengelola satu akun selama 30 hari dan membuat laporannya'],
                    'web-developer' => ['Membangun 3 proyek dengan README yang jelas', 'Men-deploy minimal satu proyek supaya bisa dibuka online'],
                    'graphic-designer' => ['Mengunggah 6–8 karya ke Behance atau Dribbble'],
                    'digital-marketer' => ['Menjalankan kampanye kecil dan menulis studi kasusnya dengan angka'],
                    'data-analyst' => ['Menyelesaikan satu proyek analisis dari dataset publik', 'Membuat satu dashboard yang bisa dibuka online'],
                ],
                'materials' => <<<'MD'
### Tempat memajang karya
- [Notion](https://www.notion.so) atau [Google Sites](https://sites.google.com): halaman portofolio gratis tanpa coding.
- [Behance](https://www.behance.net): desain dan kreatif.
- [GitHub](https://github.com): kode dan proyek data.
- [Medium](https://medium.com): tulisan.

### Format studi kasus sederhana
1. Masalahnya apa
2. Apa yang kamu lakukan
3. Hasilnya apa (pakai angka bila bisa)
MD,
            ],
            5 => [
                'label' => 'Career Preparation',
                'title' => 'Persiapan melamar',
                'goal' => 'Menyiapkan semua kebutuhan profesional sebelum melamar pekerjaan remote.',
                'description' => 'Di step ini kamu menyiapkan semua yang akan dilihat perekrut. Gunakan cek kesiapan di bawah sebelum lanjut ke step 6.',
                'output' => 'Application Ready',
                'activities' => [
                    'Membuat CV profesional berbahasa Inggris yang ramah ATS',
                    'Membuat template cover letter',
                    'Mengoptimalkan profil LinkedIn',
                    'Menyiapkan profil di platform freelance bila perlu',
                    'Mempelajari cara menulis email lamaran',
                    'Berlatih menjawab pertanyaan interview',
                    'Melakukan simulasi interview dalam bahasa Inggris',
                    'Menentukan ekspektasi gaji atau tarif jasa',
                ],
                'per_path' => [
                    'web-developer' => ['Menyiapkan diri untuk tes teknis atau live coding'],
                    'graphic-designer' => ['Menyiapkan versi PDF portofolio untuk dilampirkan'],
                    'content-writer' => ['Menyiapkan writing sample yang relevan dengan tiap lamaran'],
                ],
                'materials' => <<<'MD'
### Referensi
- [LinkedIn](https://www.linkedin.com): lengkapi foto, headline, dan bagian *About*.
- [Glassdoor](https://www.glassdoor.com): kisaran gaji dan contoh pertanyaan interview per perusahaan.
- Artikel **CV ramah ATS** di halaman Panduan.

### Latihan interview
Rekam dirimu menjawab 5 pertanyaan umum dalam bahasa Inggris, lalu dengarkan ulang. Cara ini sederhana tapi efektif.
MD,
            ],
            6 => [
                'label' => 'Job Acquisition',
                'title' => 'Dapatkan pekerjaan atau klien pertama',
                'goal' => 'Mencari peluang, mengirim lamaran, mengikuti seleksi, dan mendapatkan pekerjaan remote atau klien pertama.',
                'description' => 'Ini permainan angka sekaligus kualitas. Kirim lamaran yang disesuaikan secara rutin, catat hasilnya, dan perbaiki dari setiap penolakan.',
                'output' => 'Job Offer / First Client',
                'activities' => [
                    'Mempelajari cara mencari loker remote yang aman',
                    'Membuat daftar perusahaan atau klien incaran',
                    'Memeriksa syarat lokasi dan negara kandidat di setiap loker',
                    'Mengirim lamaran pekerjaan yang disesuaikan',
                    'Mengirim proposal ke calon klien',
                    'Mengikuti interview dan tes',
                    'Mengirim follow-up 5–7 hari setelah melamar',
                    'Mengevaluasi hasil setiap proses lamaran',
                ],
                'materials' => <<<'MD'
### Tempat mencari
- Halaman **Loker** di situs ini — sudah dicek ke sumber resmi.
- [We Work Remotely](https://weworkremotely.com), [Remote OK](https://remoteok.com), [Wellfound](https://wellfound.com).
- [Upwork](https://www.upwork.com), [Fiverr](https://www.fiverr.com), [Projects.co.id](https://projects.co.id) untuk freelance.

### Perhatikan syarat lokasi
Banyak loker "remote" hanya untuk negara tertentu. Cari tulisan seperti *"US only"*, *"EU timezone"*, atau *"Worldwide"* sebelum melamar.

Ragu dengan sebuah loker? Gunakan **Cek loker palsu**.
MD,
            ],
            7 => [
                'label' => 'Remote Professional',
                'title' => 'Jadi remote worker profesional',
                'goal' => 'Beradaptasi dengan kerja remote, menjaga produktivitas, dan mengembangkan karier jangka panjang.',
                'description' => 'Mendapat pekerjaan baru setengah jalan. Yang membuat orang bertahan di kerja remote adalah disiplin, komunikasi, dan reputasi.',
                'output' => 'Sustainable Remote Career',
                'activities' => [
                    'Membangun rutinitas kerja harian',
                    'Mengatur jadwal dan jam kerja, termasuk perbedaan zona waktu',
                    'Menggunakan tools kolaborasi online dengan lancar',
                    'Meningkatkan komunikasi dengan tim atau klien',
                    'Mengelola proyek dan deadline',
                    'Mengelola penghasilan, pajak, dan keuangan',
                    'Membuat invoice dan laporan pekerjaan',
                    'Terus mengembangkan skill',
                    'Membangun reputasi dan personal branding',
                    'Merencanakan jenjang karier remote berikutnya',
                ],
                'materials' => <<<'MD'
### Alat kerja
- [Toggl Track](https://toggl.com/track/): mencatat jam kerja.
- [World Time Buddy](https://www.worldtimebuddy.com): mengatur jadwal lintas zona waktu.
- [Wise](https://wise.com) dan [Payoneer](https://www.payoneer.com): menerima pembayaran dari luar negeri.

### Keuangan
Pisahkan rekening kerja dan pribadi, sisihkan dana untuk pajak, dan pelajari kewajiban pajak penghasilan dari luar negeri di situs resmi [DJP](https://pajak.go.id).
MD,
            ],
        ];
    }
}
