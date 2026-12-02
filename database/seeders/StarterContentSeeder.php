<?php

namespace Database\Seeders;

use App\Models\LearningPath;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Konten awal yang siap tayang: produk lapak, jalur belajar, dan artikel.
 * Aman dijalankan ulang (dicocokkan lewat slug). Ubah semuanya dari panel admin.
 */
class StarterContentSeeder extends Seeder
{
    public function run(): void
    {
        $products = $this->products();
        $this->paths($products);
        $this->posts();
    }

    /** @return array<string, Product> */
    private function products(): array
    {
        $items = [
            'ebook-kenali-dirimu' => [
                'name' => 'Ebook Kenali Dirimu (Gratis)',
                'tagline' => 'Panduan 30 menit menemukan modal dan arah kerja remote yang paling cocok untukmu.',
                'features' => ['16 halaman, nyaman dibaca di HP', 'Lembar kerja daftar pengalaman', 'Kuis minat: profesi remote yang cocok', 'Kartu Arah Karier untuk diisi'],
                'price' => 0, 'compare_price' => null, 'badge' => 'Gratis', 'is_featured' => false, 'sort_order' => 0,
                'description' => "Step 01 dari 7 langkah jadi remote worker, dalam bentuk ebook.\n\n## Isinya\n- Cara mengubah pengalaman sehari-hari menjadi skill yang dicari perekrut\n- Tabel level bahasa Inggris dan peluang kerjanya\n- Cek modal teknis sebelum melamar\n- Kerja tetap, freelance, atau sampingan: mana yang cocok\n- Kuis minat dan Kartu Arah Karier\n\n> Gratis. Ambil di lynk.id, file langsung dikirim ke email kamu.",
            ],
            'ebook-kenali-dirimu-lengkap' => [
                'name' => 'Ebook Kenali Dirimu: Edisi Lengkap',
                'tagline' => 'Audit diri 6 lensa untuk menemukan profesi remote yang paling masuk akal kamu kejar.',
                'features' => ['41 halaman, 4 lembar kerja, 3 asesmen berskor', 'Kuis minat karier RIASEC 24 soal', '8 profil profesi remote + matriks kecocokan', 'Rencana aksi 30 hari'],
                'price' => 29000, 'compare_price' => null, 'badge' => 'Edisi Lengkap', 'is_featured' => false, 'sort_order' => 1,
                'description' => "Versi lengkap dari ebook gratis Kenali Dirimu, untuk kamu yang ingin arah karier remote yang benar-benar dipikirkan, bukan tebakan.\n\n## Isinya\n- **Peta medan**: 4 bentuk kerja remote, mitos vs fakta, apa yang dicari perusahaan, dan tantangan nyatanya\n- **Audit diri 6 lensa**: pengalaman, skill, minat (kuis RIASEC), kecocokan dengan kerja remote, bahasa Inggris (standar CEFR), serta modal teknis, waktu, dan keuangan\n- **Sintesis**: 8 profil profesi remote, matriks kecocokan, 2 studi kasus, Kartu Arah Karier, dan rencana 30 hari\n\n## Disusun dari data\nMengacu pada EF English Proficiency Index 2025, standar CEFR dari Council of Europe, model minat karier Holland (RIASEC), riset tentang skill kerja remote, dan contoh syarat dari lowongan nyata. Semua sumber dicantumkan di halaman referensi.\n\n> Format PDF A5, nyaman dibaca di HP dan bisa dicetak. File langsung dikirim ke email setelah pembayaran di lynk.id.",
            ],
            'tabel-profesi-remote' => [
                'name' => 'Tabel 8 Profesi Remote (Gratis)',
                'tagline' => 'Bandingkan 8 profesi remote dalam satu tabel, lengkap dengan kata kunci lowongannya.',
                'features' => ['Perbandingan 8 profesi dalam 1 tabel', 'Level bahasa Inggris & lama belajar', 'Cocok untukmu jika…', 'Kata kunci untuk mencari lowongan'],
                'price' => 0, 'compare_price' => null, 'badge' => 'Gratis', 'is_featured' => false, 'sort_order' => 2,
                'description' => "Gambaran cepat 8 profesi remote untuk Step 02: customer support, virtual assistant, content writer, social media specialist, graphic designer, digital marketer, data analyst, dan web developer.\n\n> Gratis. Ambil di lynk.id, file langsung dikirim ke email kamu.",
            ],
            'peta-profesi-remote' => [
                'name' => 'Ebook Peta Profesi Remote',
                'tagline' => '8 profesi remote dibedah lengkap supaya kamu memilih dengan data, bukan ikut-ikutan.',
                'features' => ['39 halaman, 3 halaman per profesi', 'Contoh hari kerja, skill & tools dari lowongan', 'Jenjang karier & data gaji pasar', 'Matriks keputusan + riset 10 lowongan'],
                'price' => 29000, 'compare_price' => null, 'badge' => 'Edisi Lengkap', 'is_featured' => false, 'sort_order' => 3,
                'description' => "Ebook Step 02 dari seri Jalur Remote. Setiap profesi dibahas dalam tiga halaman dengan susunan yang sama, supaya mudah dibandingkan.\n\n## Setiap profil berisi\n- Contoh satu hari kerja dan tugas utama\n- Skill dan tools yang paling sering diminta lowongan\n- Kata kunci untuk mencari lowongan\n- Jenjang karier, plus-minus, dan cocok untuk siapa\n- Data gaji pasar Indonesia dari JobStreet (bila tersedia)\n- Langkah pertama yang bisa dilakukan minggu ini\n\n## Untuk memutuskan\nMatriks keputusan berbobot, lembar riset 10 lowongan, cara riset gaji sendiri, dan Kartu Keputusan Profesi.\n\n## Disusun dari data\nO*NET, Stack Overflow Developer Survey 2025, LinkedIn Skills on the Rise 2026, analisis lowongan data analyst, dan halaman gaji JobStreet Indonesia. Semua sumber dicantumkan.\n\n> Format PDF A5. File langsung dikirim ke email setelah pembayaran di lynk.id.",
            ],
            'checklist-cv-remote' => [
                'name' => 'Checklist CV Remote (Gratis)',
                'tagline' => 'Cek CV kamu dalam 10 menit sebelum kirim lamaran ke perusahaan remote.',
                'features' => ['20 poin cek CV ramah ATS', 'Contoh kalimat pencapaian', 'Daftar kata kerja bahasa Inggris untuk CV', 'Format PDF siap cetak'],
                'price' => 0, 'compare_price' => null, 'badge' => 'Gratis', 'is_featured' => false, 'sort_order' => 1,
                'description' => "Mulai dari sini kalau kamu belum yakin CV-mu sudah layak dikirim.\n\n## Untuk siapa?\n- Fresh graduate yang baru menyusun CV pertama\n- Karyawan kantor yang mau pindah ke kerja remote\n\n> Ambil gratis di lynk.id, file langsung dikirim ke email kamu.",
            ],
            'starter-kit-cv-remote' => [
                'name' => 'Starter Kit Lamaran Remote',
                'tagline' => 'Semua bahan melamar kerja remote dalam satu paket. Tinggal isi, langsung kirim.',
                'features' => [
                    '10 template CV ATS (Word & Google Docs), versi Indonesia + Inggris',
                    '6 template cover letter bahasa Inggris per profesi',
                    'Template email lamaran & follow-up',
                    'Template profil LinkedIn',
                    'Tracker lamaran (Google Sheets)',
                ],
                'price' => 49000, 'compare_price' => 99000, 'badge' => 'Terlaris', 'is_featured' => true, 'sort_order' => 2,
                'description' => "## Kenapa paket ini?\nPerusahaan remote menerima ratusan lamaran untuk satu posisi. CV yang tidak terbaca sistem ATS biasanya langsung tersingkir sebelum dilihat manusia.\n\nPaket ini berisi template yang sudah diuji terbaca ATS, dengan contoh isi untuk posisi remote yang paling sering dibuka: customer support, virtual assistant, penulis konten, social media, dan desainer.\n\n## Cara pakai\n1. Pilih template sesuai profesi\n2. Ganti contoh isi dengan pengalamanmu\n3. Pakai tracker untuk mencatat setiap lamaran\n\n> Bayar sekali, file bisa dipakai selamanya.",
            ],
            'database-loker-remote' => [
                'name' => 'Database Loker Remote (Excel)',
                'data_date' => '2026-12-02',
                'tagline' => 'Daftar perusahaan yang rutin membuka posisi remote, lengkap dengan link karier resminya.',
                'features' => [
                    'Ratusan perusahaan remote-friendly, lokal & luar negeri',
                    'Kolom bidang, level, wajib Inggris atau tidak',
                    'Link halaman karier resmi (bukan kontak pribadi)',
                    'Daftar situs loker remote tepercaya',
                    'Format Excel & Google Sheets, bisa difilter',
                ],
                'price' => 39000, 'compare_price' => 79000, 'badge' => 'Baru', 'is_featured' => false, 'sort_order' => 3,
                'description' => "Berhenti scroll tanpa arah. Simpan daftar ini dan cek halaman karier perusahaan incaranmu setiap minggu.\n\n## Yang tidak ada di file ini\nKami **tidak** menjual email atau nomor pribadi HRD. Semua link mengarah ke halaman karier resmi perusahaan.",
            ],
            'bank-jawaban-interview' => [
                'name' => 'Bank Jawaban Interview Remote',
                'tagline' => '100 pertanyaan interview kerja remote beserta contoh jawaban dalam bahasa Inggris & Indonesia.',
                'features' => [
                    '100 pertanyaan yang paling sering ditanyakan',
                    'Contoh jawaban bahasa Inggris + terjemahan',
                    'Pertanyaan khusus kerja remote (zona waktu, disiplin, tools)',
                    'Daftar pertanyaan balik untuk pewawancara',
                ],
                'price' => 35000, 'compare_price' => 59000, 'badge' => null, 'is_featured' => false, 'sort_order' => 4,
                'description' => "Interview dengan perusahaan luar negeri lewat video call bisa bikin grogi. Latih jawabanmu dulu supaya tetap tenang.\n\n## Contoh pertanyaan\n- *Why do you want to work remotely?*\n- *How do you manage your time without supervision?*\n- *Tell me about a time you handled an angry customer.*",
            ],
        ];

        $models = [];
        foreach ($items as $slug => $data) {
            $models[$slug] = Product::updateOrCreate(['slug' => $slug], $data + ['is_published' => true]);
        }

        // Contoh paket data loker per bidang (tampil di halaman Loker). Dibuat sebagai draft:
        // isi harga dan link lynk.id di admin, lalu centang "Tampilkan di lapak".
        $packs = [
            'loker-it-desember-2026' => ['Loker IT Desember 2026', 'developer, QA, data, dan IT support'],
            'loker-copywriting-desember-2026' => ['Loker Copywriting Desember 2026', 'copywriter, content writer, dan editor'],
        ];
        foreach ($packs as $slug => [$name, $roles]) {
            Product::firstOrCreate(['slug' => $slug], [
                'name' => $name,
                'tagline' => "Loker remote untuk {$roles}, dirangkum dalam satu file Excel.",
                'features' => ['Nama perusahaan, posisi, dan level', 'Link lamar ke halaman resmi', 'Keterangan wajib bahasa Inggris atau tidak', 'Format Excel dan Google Sheets'],
                'price' => 29000, 'data_date' => '2026-12-02', 'sort_order' => 10, 'is_published' => false,
            ]);
        }

        return $models;
    }

    /** @param array<string, Product> $products */
    private function paths(array $products): void
    {
        $kit = $products['starter-kit-cv-remote']->id;
        $interview = $products['bank-jawaban-interview']->id;

        $items = [
            'customer-support-remote' => [
                'title' => 'Customer Support Remote', 'icon' => 'headset', 'difficulty' => 'pemula', 'sort_order' => 1,
                'summary' => 'Membantu pelanggan lewat chat dan email. Pintu masuk paling ramah pemula ke dunia kerja remote.',
                'duration_text' => '3–6 minggu', 'salary_text' => 'Perkiraan Rp4–7 jt (lokal) · $500–1.200 (luar)', 'product_id' => $interview,
                'steps' => <<<'MD'
## Pahami pekerjaannya
Customer support menjawab pertanyaan dan keluhan pelanggan lewat chat, email, atau tiket. Yang dicari: sabar, rapi menulis, dan cepat belajar produk.

## Latih bahasa Inggris tertulis
Untuk perusahaan luar negeri, kamu lebih banyak **menulis** daripada bicara. Latih menulis balasan yang sopan dan singkat.
- [British Council LearnEnglish](https://learnenglish.britishcouncil.org) (gratis)
- Biasakan menulis 3 balasan email latihan per hari

## Ambil kursus dasar layanan pelanggan
- [HubSpot Academy](https://academy.hubspot.com) punya kursus customer service gratis bersertifikat

## Kenali tools yang dipakai
Kebanyakan perusahaan memakai Zendesk, Freshdesk, Intercom, atau Help Scout. Tonton tutorial dasarnya di YouTube dan sebutkan di CV.

## Siapkan CV dan contoh balasan
Buat dokumen berisi 3 contoh balasan ke pelanggan (komplain, refund, pertanyaan teknis). Ini jadi portofolio kecilmu.

## Lamar loker ramah pemula
Mulai dari loker berlabel **Ramah pemula**. Target 5 lamaran yang disesuaikan per minggu, bukan 50 lamaran asal kirim.
MD,
            ],
            'virtual-assistant' => [
                'title' => 'Virtual Assistant', 'icon' => 'folder', 'difficulty' => 'pemula', 'sort_order' => 2,
                'summary' => 'Membantu urusan administrasi bisnis dari jarak jauh: jadwal, email, data, dan riset.',
                'duration_text' => '4–6 minggu', 'salary_text' => 'Perkiraan $4–10 per jam (freelance)', 'product_id' => $kit,
                'steps' => <<<'MD'
## Pilih layanan yang kamu tawarkan
Jangan menawarkan "bisa semua". Pilih 2–3 layanan: kelola email & jadwal, input data, riset, atau admin media sosial.

## Kuasai Google Workspace
Gmail, Google Calendar, Docs, dan terutama **Sheets**. Ini alat kerja harian seorang VA.

## Belajar tools manajemen tugas
Trello, Notion, atau Asana. Buat satu papan kerja contoh untuk ditunjukkan ke klien.

## Buat portofolio sederhana
Contoh: spreadsheet riset 20 kompetitor, template jadwal mingguan, atau SOP singkat. Simpan di Google Drive dengan akses publik.

## Buat profil freelance
- [Upwork](https://www.upwork.com) dan [Fiverr](https://www.fiverr.com) untuk klien luar negeri
- [Projects.co.id](https://projects.co.id) untuk klien lokal

## Dapatkan klien pertama
Klien pertama biasanya datang dari kenalan atau tarif awal yang lebih rendah. Fokus pada ulasan bintang 5, bukan bayaran besar.
MD,
            ],
            'content-writer' => [
                'title' => 'Content Writer', 'icon' => 'pen', 'difficulty' => 'pemula', 'sort_order' => 3,
                'summary' => 'Menulis artikel, caption, dan konten web untuk bisnis. Cocok untuk yang suka menulis dan riset.',
                'duration_text' => '4–8 minggu', 'salary_text' => 'Perkiraan Rp50–300 rb per artikel', 'product_id' => $kit,
                'steps' => <<<'MD'
## Pelajari dasar SEO writing
Pahami kata kunci, judul yang menarik, dan struktur artikel. Cari "SEO writing basics" di [HubSpot Academy](https://academy.hubspot.com).

## Tulis 5 artikel contoh
Pilih satu topik yang kamu kuasai (keuangan, parenting, teknologi). Lima artikel bagus lebih kuat daripada dua puluh artikel biasa.

## Pajang portofolio
Unggah tulisanmu ke Medium atau Google Docs publik, lalu kumpulkan link-nya di satu halaman.

## Lamar dan pitching
Lamar loker writer remote, dan kirim pitching langsung ke blog atau brand yang kamu suka.
MD,
            ],
            'social-media-specialist' => [
                'title' => 'Social Media Specialist', 'icon' => 'phone', 'difficulty' => 'pemula', 'sort_order' => 4,
                'summary' => 'Mengelola akun media sosial bisnis: konten, jadwal posting, dan laporan performa.',
                'duration_text' => '4–8 minggu', 'salary_text' => 'Perkiraan Rp3–8 jt per bulan', 'product_id' => $kit,
                'steps' => <<<'MD'
## Pelajari dasar pemasaran digital
- [HubSpot Academy](https://academy.hubspot.com) punya kursus social media marketing gratis

## Kuasai Canva
Hampir semua klien memakai Canva. Pelajari di [Canva Design School](https://www.canva.com/designschool/).

## Kelola satu akun sebagai studi kasus
Pakai akun pribadi, UMKM keluarga, atau akun buatan sendiri. Posting rutin 30 hari dan catat pertumbuhannya.

## Buat laporan performa
Ubah hasil 30 hari tadi menjadi laporan singkat: jangkauan, engagement, dan pelajaran. Ini portofolio terkuatmu.

## Tawarkan ke UMKM
Banyak UMKM butuh admin sosmed paruh waktu yang bekerja dari rumah.
MD,
            ],
            'web-developer' => [
                'title' => 'Web Developer', 'icon' => 'code', 'difficulty' => 'menengah', 'sort_order' => 5,
                'summary' => 'Membangun situs dan aplikasi web. Belajarnya lebih lama, tapi peluang dan gaji remote-nya paling besar.',
                'duration_text' => '6–12 bulan', 'salary_text' => 'Perkiraan Rp8–20 jt (lokal) · $1.500+ (luar)', 'product_id' => $interview,
                'steps' => <<<'MD'
## HTML, CSS, dan JavaScript
Fondasi semua web. Ikuti kurikulum gratis:
- [freeCodeCamp](https://www.freecodecamp.org)
- [The Odin Project](https://www.theodinproject.com)

## Git dan GitHub
Semua tim remote memakai Git. Simpan semua latihanmu di [GitHub](https://github.com).

## Pilih satu framework
Pilih satu dan dalami: React, Vue, atau Laravel. Jangan lompat-lompat.

## Bangun 3 proyek nyata
Contoh: toko online sederhana, dashboard data, dan proyek untuk UMKM sungguhan. Lengkapi dengan README yang jelas.

## Lamar dan ikut komunitas
Cari loker di [We Work Remotely](https://weworkremotely.com) dan [Wellfound](https://wellfound.com). Aktif di komunitas developer untuk mendapat referensi.
MD,
            ],
            'graphic-designer' => [
                'title' => 'Graphic Designer', 'icon' => 'palette', 'difficulty' => 'pemula', 'sort_order' => 6,
                'summary' => 'Membuat materi visual untuk brand: konten media sosial, presentasi, kemasan, sampai identitas visual.',
                'duration_text' => '2–4 bulan', 'salary_text' => 'Perkiraan Rp4–9 jt (lokal) · $10–25/jam (freelance)', 'product_id' => $kit,
                'steps' => <<<'MD'
## Dasar desain
Pelajari tipografi, warna, komposisi, dan hierarki visual. Mulai dari [Canva Design School](https://www.canva.com/designschool/).

## Kuasai satu tools utama
Canva untuk mulai cepat, lalu Figma untuk pekerjaan yang lebih serius. [Figma](https://www.figma.com) gratis untuk pemakaian pribadi.

## Kerjakan brief latihan
Buat desain dari brief fiktif: feed Instagram, poster acara, dan presentasi perusahaan.

## Susun portofolio
Unggah 6–8 karya terbaik ke [Behance](https://www.behance.net) atau [Dribbble](https://dribbble.com), lengkap dengan penjelasan masalah dan solusinya.
MD,
            ],
            'digital-marketer' => [
                'title' => 'Digital Marketer', 'icon' => 'megaphone', 'difficulty' => 'pemula', 'sort_order' => 7,
                'summary' => 'Mendatangkan pelanggan lewat iklan online, SEO, email, dan konten. Hasil kerjanya terukur dengan angka.',
                'duration_text' => '2–4 bulan', 'salary_text' => 'Perkiraan Rp5–10 jt (lokal) · $800–1.500 (luar)', 'product_id' => $kit,
                'steps' => <<<'MD'
## Dasar pemasaran digital
Pahami funnel, target pasar, dan metrik dasar. Kursus gratis di [HubSpot Academy](https://academy.hubspot.com).

## Pilih satu kanal untuk didalami
Iklan berbayar (Meta Ads/Google Ads), SEO, atau email marketing. Jangan pelajari semuanya sekaligus.

## Belajar membaca data
Kuasai [Google Analytics](https://analytics.google.com) dan laporan iklan. Marketer yang bisa menjelaskan angka lebih mudah dipercaya klien.

## Jalankan kampanye kecil
Promosikan produk teman atau UMKM dengan anggaran kecil, lalu tulis studi kasusnya.
MD,
            ],
            'data-analyst' => [
                'title' => 'Data Analyst', 'icon' => 'chart', 'difficulty' => 'menengah', 'sort_order' => 8,
                'summary' => 'Mengolah data menjadi jawaban untuk keputusan bisnis. Cocok untuk yang suka angka dan teliti.',
                'duration_text' => '4–8 bulan', 'salary_text' => 'Perkiraan Rp7–15 jt (lokal) · $1.200+ (luar)', 'product_id' => $interview,
                'steps' => <<<'MD'
## Spreadsheet tingkat lanjut
Kuasai rumus, pivot table, dan grafik di Excel atau Google Sheets.

## SQL
Bahasa wajib untuk mengambil data. Latihan gratis di [SQLBolt](https://sqlbolt.com) dan [Mode SQL Tutorial](https://mode.com/sql-tutorial).

## Visualisasi data
Pelajari [Looker Studio](https://lookerstudio.google.com) atau Tableau Public untuk membuat dashboard.

## Proyek analisis
Ambil dataset publik dari [Kaggle](https://www.kaggle.com/datasets), analisis, lalu tulis temuannya dalam bahasa yang mudah dipahami.
MD,
            ],
        ];

        foreach ($items as $slug => $data) {
            LearningPath::updateOrCreate(['slug' => $slug], $data + ['is_published' => true]);
        }
    }

    private function posts(): void
    {
        $items = [
            'cara-membedakan-loker-wfh-asli-dan-palsu' => [
                'title' => 'Cara Membedakan Loker WFH Asli dan Penipuan',
                'category' => 'keamanan',
                'excerpt' => 'Tujuh tanda loker kerja dari rumah yang patut dicurigai, dan cara mengeceknya dalam 5 menit.',
                'body' => <<<'MD'
Loker "kerja dari rumah" adalah salah satu umpan penipuan paling sering. Kabar baiknya, polanya mudah dikenali.

## 1. Perusahaan asli tidak meminta uang
Biaya pendaftaran, pelatihan, seragam, atau "deposit" adalah tanda bahaya terbesar. **Perusahaan yang merekrut membayarmu, bukan sebaliknya.**

## 2. Waspadai tugas like, subscribe, dan rating
Awalnya kamu dibayar kecil supaya percaya. Lalu kamu diminta "top-up" untuk membuka tugas berikutnya. Uangnya tidak akan kembali.

## 3. Cek domain email rekruter
Perusahaan resmi biasanya mengirim email dari domain sendiri (nama@perusahaan.com), bukan dari Gmail.

## 4. Cari jejak perusahaannya
Ketik nama perusahaan di Google dan LinkedIn. Perusahaan asli punya situs, karyawan, dan halaman karier.

## 5. Tidak ada interview = curiga
Langsung "diterima" tanpa ditanya apa pun soal kemampuanmu bukan keberuntungan.

## 6. Jangan berikan OTP dan PIN
Tidak ada proses rekrutmen yang membutuhkan kode OTP atau PIN rekeningmu.

## 7. Didesak cepat memutuskan
"Slot tinggal dua" adalah trik supaya kamu tidak sempat berpikir.

> Ragu? Pakai alat **Cek Loker Palsu** di situs ini. Jawab 10 pertanyaan, hasilnya langsung keluar.
MD,
            ],
            'kerja-remote-tanpa-pengalaman-mulai-dari-mana' => [
                'title' => 'Kerja Remote Tanpa Pengalaman: Mulai dari Mana?',
                'category' => 'panduan',
                'excerpt' => 'Peta langkah sederhana untuk kamu yang belum pernah kerja remote sama sekali.',
                'body' => <<<'MD'
Banyak yang mengira kerja remote hanya untuk programmer atau orang yang jago bahasa Inggris. Kenyataannya, ada banyak posisi yang bisa dimulai dari nol.

## Posisi yang ramah pemula
- **Customer support**: menjawab chat dan email pelanggan
- **Virtual assistant**: membantu urusan admin pemilik bisnis
- **Admin media sosial**: mengelola akun Instagram atau TikTok bisnis
- **Content writer**: menulis artikel dan caption

## Langkah yang disarankan
1. **Pilih satu profesi dulu.** Fokus lebih cepat membuahkan hasil.
2. **Ikuti jalur belajarnya** (ada di menu Jalur Belajar).
3. **Buat portofolio kecil**, bahkan dari proyek latihan.
4. **Siapkan CV yang ramah ATS.**
5. **Lamar 5 loker per minggu yang benar-benar cocok**, masing-masing dengan cover letter yang disesuaikan.

## Berapa lama sampai dapat kerja?
Rata-rata 1–3 bulan kalau konsisten. Yang membedakan bukan bakat, tapi ketekunan memperbaiki lamaran setiap kali ditolak.
MD,
            ],
            'cv-ats-friendly-untuk-loker-remote' => [
                'title' => 'CV Ramah ATS untuk Loker Remote: Panduan Singkat',
                'category' => 'cv',
                'excerpt' => 'Kenapa CV kreatif sering gagal di sistem ATS, dan format yang aman dipakai.',
                'body' => <<<'MD'
ATS (*Applicant Tracking System*) adalah software yang menyaring CV sebelum dibaca manusia. Perusahaan remote hampir selalu memakainya karena pelamarnya sangat banyak.

## Yang membuat CV gagal terbaca
- Tabel dan kolom ganda
- Teks di dalam gambar atau ikon
- Font hias
- Grafik "skill bar" (contoh: Excel ●●●○○)

## Format yang aman
- Satu kolom, judul bagian yang jelas: **Summary, Experience, Education, Skills**
- Simpan sebagai PDF teks (bukan hasil scan)
- Pakai kata kunci dari deskripsi loker

## Tulis pencapaian, bukan tugas
Daripada *"Bertanggung jawab membalas chat pelanggan"*, tulis *"Membalas 80+ chat pelanggan per hari dengan rating kepuasan 4,8/5"*.

> Mau langsung pakai template yang sudah diuji ATS? Cek **Starter Kit Lamaran Remote** di lapak.
MD,
            ],
            'situs-loker-remote-tepercaya' => [
                'title' => '8 Situs Loker Remote Tepercaya untuk Orang Indonesia',
                'category' => 'panduan',
                'excerpt' => 'Tempat mencari loker remote dan proyek freelance yang aman, lokal maupun luar negeri.',
                'body' => <<<'MD'
Selain daftar loker di situs ini, berikut tempat lain yang layak kamu pantau.

## Loker remote luar negeri
- [We Work Remotely](https://weworkremotely.com): salah satu papan loker remote tertua
- [Remote OK](https://remoteok.com): banyak posisi startup
- [Wellfound](https://wellfound.com): khusus startup, bisa filter remote
- [LinkedIn](https://www.linkedin.com/jobs): pakai filter **Remote**

## Freelance
- [Upwork](https://www.upwork.com) dan [Fiverr](https://www.fiverr.com) untuk klien luar negeri
- [Projects.co.id](https://projects.co.id) untuk klien Indonesia

## Tips memakai situs-situs ini
1. Buat **alert** dengan kata kunci posisi incaranmu
2. Lamar di hari pertama loker tayang
3. Tetap waspada: situs besar pun kadang disusupi loker palsu
MD,
            ],
        ];

        $day = 0;
        foreach ($items as $slug => $data) {
            Post::updateOrCreate(['slug' => $slug], $data + ['is_published' => true, 'published_at' => now()->subDays($day += 2)]);
        }
    }
}
