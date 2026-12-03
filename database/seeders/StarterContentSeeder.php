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
                'lynk_url' => 'https://lynk.id/ivansetiadi/q1zq4g9162p8',
                'description' => "Step 01 dari 7 langkah jadi remote worker, dalam bentuk ebook.\n\n## Isinya\n- Cara mengubah pengalaman sehari-hari menjadi skill yang dicari perekrut\n- Tabel level bahasa Inggris dan peluang kerjanya\n- Cek modal teknis sebelum melamar\n- Kerja tetap, freelance, atau sampingan: mana yang cocok\n- Kuis minat dan Kartu Arah Karier\n\n> Gratis. Ambil di lynk.id, file langsung dikirim ke email kamu.",
            ],
            'ebook-kenali-dirimu-lengkap' => [
                'name' => 'Ebook Kenali Dirimu: Edisi Lengkap',
                'tagline' => 'Audit diri 6 lensa untuk menemukan profesi remote yang paling masuk akal kamu kejar.',
                'features' => ['41 halaman, 4 lembar kerja, 3 asesmen berskor', 'Kuis minat karier RIASEC 24 soal', '8 profil profesi remote + matriks kecocokan', 'Rencana aksi 30 hari'],
                'price' => 29000, 'compare_price' => null, 'badge' => 'Edisi Lengkap', 'is_featured' => false, 'sort_order' => 1,
                'lynk_url' => 'https://lynk.id/ivansetiadi/e50ypoj02wg5',
                'description' => "Versi lengkap dari ebook gratis Kenali Dirimu, untuk kamu yang ingin arah karier remote yang benar-benar dipikirkan, bukan tebakan.\n\n## Isinya\n- **Peta medan**: 4 bentuk kerja remote, mitos vs fakta, apa yang dicari perusahaan, dan tantangan nyatanya\n- **Audit diri 6 lensa**: pengalaman, skill, minat (kuis RIASEC), kecocokan dengan kerja remote, bahasa Inggris (standar CEFR), serta modal teknis, waktu, dan keuangan\n- **Sintesis**: 8 profil profesi remote, matriks kecocokan, 2 studi kasus, Kartu Arah Karier, dan rencana 30 hari\n\n## Disusun dari data\nMengacu pada EF English Proficiency Index 2025, standar CEFR dari Council of Europe, model minat karier Holland (RIASEC), riset tentang skill kerja remote, dan contoh syarat dari lowongan nyata. Semua sumber dicantumkan di halaman referensi.\n\n> Format PDF A5, nyaman dibaca di HP dan bisa dicetak. File langsung dikirim ke email setelah pembayaran di lynk.id.",
            ],
            'tabel-profesi-remote' => [
                'name' => 'Tabel 8 Profesi Remote (Gratis)',
                'tagline' => 'Bandingkan 8 profesi remote dalam satu tabel, lengkap dengan kata kunci lowongannya.',
                'features' => ['Perbandingan 8 profesi dalam 1 tabel', 'Level bahasa Inggris & lama belajar', 'Cocok untukmu jika…', 'Kata kunci untuk mencari lowongan'],
                'price' => 0, 'compare_price' => null, 'badge' => 'Gratis', 'is_featured' => false, 'sort_order' => 2,
                'lynk_url' => 'https://lynk.id/ivansetiadi/kxpd96p2qvg7',
                'description' => "Gambaran cepat 8 profesi remote untuk Step 02: customer support, virtual assistant, content writer, social media specialist, graphic designer, digital marketer, data analyst, dan web developer.\n\n> Gratis. Ambil di lynk.id, file langsung dikirim ke email kamu.",
            ],
            'peta-profesi-remote' => [
                'name' => 'Ebook Peta Profesi Remote',
                'tagline' => '8 profesi remote dibedah lengkap supaya kamu memilih dengan data, bukan ikut-ikutan.',
                'features' => ['39 halaman, 3 halaman per profesi', 'Contoh hari kerja, skill & tools dari lowongan', 'Jenjang karier & data gaji pasar', 'Matriks keputusan + riset 10 lowongan'],
                'price' => 29000, 'compare_price' => null, 'badge' => 'Edisi Lengkap', 'is_featured' => false, 'sort_order' => 3,
                'lynk_url' => 'https://lynk.id/ivansetiadi/8nmj984jwjm6',
                'description' => "Ebook Step 02 dari seri Remote Kerja. Setiap profesi dibahas dalam tiga halaman dengan susunan yang sama, supaya mudah dibandingkan.\n\n## Setiap profil berisi\n- Contoh satu hari kerja dan tugas utama\n- Skill dan tools yang paling sering diminta lowongan\n- Kata kunci untuk mencari lowongan\n- Jenjang karier, plus-minus, dan cocok untuk siapa\n- Data gaji pasar Indonesia dari JobStreet (bila tersedia)\n- Langkah pertama yang bisa dilakukan minggu ini\n\n## Untuk memutuskan\nMatriks keputusan berbobot, lembar riset 10 lowongan, cara riset gaji sendiri, dan Kartu Keputusan Profesi.\n\n## Disusun dari data\nO*NET, Stack Overflow Developer Survey 2025, LinkedIn Skills on the Rise 2026, analisis lowongan data analyst, dan halaman gaji JobStreet Indonesia. Semua sumber dicantumkan.\n\n> Format PDF A5. File langsung dikirim ke email setelah pembayaran di lynk.id.",
            ],
            'checklist-cv-remote' => [
                'name' => 'Checklist CV Remote (Gratis)',
                'tagline' => 'Cek CV kamu dalam 10 menit sebelum kirim lamaran ke perusahaan remote.',
                'features' => ['20 poin cek CV ramah ATS', 'Rumus & contoh kalimat pencapaian per profesi', '60 kata kerja bahasa Inggris untuk CV', 'PDF 10 halaman, siap cetak'],
                'price' => 0, 'compare_price' => null, 'badge' => 'Gratis', 'is_featured' => false, 'sort_order' => 1,
                'lynk_url' => 'https://lynk.id/ivansetiadi/43xlnw6kj80m',
                'description' => "Mulai dari sini kalau kamu belum yakin CV-mu sudah layak dikirim.\n\n## Untuk siapa?\n- Fresh graduate yang baru menyusun CV pertama\n- Karyawan kantor yang mau pindah ke kerja remote\n\n> Ambil gratis di lynk.id, file langsung dikirim ke email kamu.",
            ],
            'starter-kit-cv-remote' => [
                'name' => 'Starter Kit Lamaran Remote',
                'tagline' => 'Semua bahan melamar kerja remote dalam satu paket. Tinggal isi, langsung kirim.',
                'features' => [
                    '10 template CV ATS (Word & Google Docs), versi Indonesia + Inggris',
                    '6 template cover letter bahasa Inggris per profesi',
                    '8 template email lamaran & follow-up (Inggris + Indonesia)',
                    'Template profil LinkedIn',
                    'Tracker lamaran (Excel & Google Sheets)',
                    'Panduan pemakaian PDF',
                ],
                'price' => 49000, 'compare_price' => null, 'badge' => null, 'is_featured' => true, 'sort_order' => 2,
                'lynk_url' => 'https://lynk.id/ivansetiadi/7y0m31ppz1ky',
                'description' => "## Kenapa paket ini?\nLoker remote bisa dilamar orang dari banyak kota, bahkan banyak negara, jadi pelamarnya banyak. Banyak perusahaan menyaring lamaran dengan sistem ATS. CV yang formatnya sulit dibaca sistem berisiko salah terbaca atau terlewat.\n\nPaket ini berisi template satu kolom yang aman dibaca ATS, dengan contoh isi untuk posisi remote yang paling sering dibuka: customer support, virtual assistant, penulis konten, social media, dan desainer.\n\n## Cara pakai\n1. Pilih template sesuai profesi\n2. Ganti contoh isi dengan pengalamanmu\n3. Pakai tracker untuk mencatat setiap lamaran\n\n> Bayar sekali, file bisa dipakai selamanya.",
            ],
            'database-loker-remote' => [
                'name' => 'Database Loker Remote (Excel)',
                'data_date' => '2026-12-02',
                'tagline' => 'Daftar perusahaan yang rutin membuka posisi remote, lengkap dengan link karier resminya.',
                'features' => [
                    'Perusahaan remote-friendly, lokal & luar negeri',
                    'Kolom bidang, level, wajib Inggris atau tidak',
                    'Link halaman karier resmi (bukan kontak pribadi)',
                    'Daftar situs loker remote tepercaya',
                    'Format Excel & Google Sheets, bisa difilter',
                ],
                // Tidak dijual lagi: halaman /loker sekarang hanya mengarahkan ke sumber loker resmi.
                'price' => 39000, 'compare_price' => null, 'badge' => 'Baru', 'is_featured' => false, 'sort_order' => 3, 'is_published' => false,
                'description' => "Berhenti scroll tanpa arah. Simpan daftar ini dan cek halaman karier perusahaan incaranmu setiap minggu.\n\n## Yang tidak ada di file ini\nKami **tidak** menjual email atau nomor pribadi HRD. Semua link mengarah ke halaman karier resmi perusahaan.",
            ],
            'bank-jawaban-interview' => [
                'name' => 'Bank Jawaban Interview Remote',
                'tagline' => '100 pertanyaan interview kerja remote beserta contoh jawaban dalam bahasa Inggris & Indonesia.',
                'features' => [
                    '100 pertanyaan interview dalam 10 kategori',
                    'Contoh jawaban bahasa Inggris + terjemahan',
                    'Pertanyaan khusus kerja remote (zona waktu, disiplin, tools)',
                    '15 pertanyaan balik untuk pewawancara',
                    'PDF 51 halaman',
                ],
                'price' => 35000, 'compare_price' => null, 'badge' => null, 'is_featured' => false, 'sort_order' => 4,
                'description' => "Interview dengan perusahaan luar negeri lewat video call bisa bikin grogi. Latih jawabanmu dulu supaya tetap tenang.\n\n## Contoh pertanyaan\n- *Why do you want to work remotely?*\n- *How do you manage your time without supervision?*\n- *Tell me about a time you handled an angry customer.*",
            ],
            'ebook-cv-klien-luar-negeri' => [
                'name' => 'Ebook CV yang Dilirik Klien Luar Negeri',
                'tagline' => 'Contoh penulisan dan format CV bahasa Inggris untuk kerja remote dan klien internasional.',
                'features' => [
                    '6 contoh CV lengkap bahasa Inggris (CS, VA, writer, desainer, sosmed, developer)',
                    'Aturan CV per negara: foto, data pribadi, panjang, ejaan',
                    '30+ contoh kalimat sebelum & sesudah',
                    'Kamus istilah Indonesia ke Inggris (S1, SMK, staf TU, dll.)',
                    'Profil Upwork & template proposal',
                    'PDF 31 halaman',
                ],
                'price' => 39000, 'compare_price' => null, 'badge' => 'Baru', 'is_featured' => false, 'sort_order' => 4,
                'lynk_url' => 'https://lynk.id/ivansetiadi/p4q3n1nym9nm',
                'description' => "Lowongan remote dibuka untuk pelamar dari banyak negara. CV-mu dibaca berdampingan dengan CV dari Filipina, India, dan Eropa. Ebook ini menunjukkan format dan cara menulis yang mudah dipahami perekrut dan klien luar negeri.\n\n## Isinya\n- Yang dilihat perekrut dalam 30 detik pertama\n- Aturan CV untuk AS, Inggris, Australia, dan Eropa\n- Tabel jam kerja negara klien dalam WIB\n- Rumus menulis summary dan poin pengalaman\n- 6 contoh CV lengkap yang bisa langsung ditiru\n- Profil Upwork, proposal, dan email lamaran\n\n> Semua contoh berbahasa Inggris, dengan penjelasan dalam bahasa Indonesia.",
            ],
            '100-remote-job-websites' => [
                'name' => 'Ebook 100+ Remote Job Websites',
                'tagline' => 'Direktori 129 situs tempat mencari kerja remote dan klien luar negeri. Semua dicek masih aktif.',
                'features' => [
                    '129 situs dalam 12 kategori, semua bisa diklik',
                    'Dicek aktif satu per satu: tanpa situs mati atau domain dijual',
                    '11 platform khusus Indonesia',
                    'Strategi memilih situs sesuai level pengalaman',
                    'Tanda bahaya loker palsu & cara cek lokasi yang diterima',
                    'PDF 29 halaman',
                ],
                'price' => 29000, 'compare_price' => null, 'badge' => 'Baru', 'is_featured' => false, 'sort_order' => 5,
                'lynk_url' => 'https://lynk.id/ivansetiadi/xoym1zl8o0kw',
                'description' => "Banyak daftar situs kerja remote di internet berisi situs yang sudah tutup, berganti pemilik, atau domainnya dijual. Daftar ini dicek satu per satu pada Desember 2026.\n\n## Isinya\n- Papan loker remote, portal besar, dan startup\n- Situs khusus developer, desainer, penulis, dan penerjemah\n- Marketplace freelance global dan Indonesia\n- Platform melatih AI dan tugas mikro\n- Lowongan PBB, organisasi sosial, dan relawan online\n- Rutinitas mingguan dan checklist sebelum melamar\n\n> Kami tidak menerima bayaran dari situs mana pun yang dicantumkan.",
            ],
            '50-jawaban-interview-luar-negeri' => [
                'name' => 'Ebook 50 Contoh Jawaban Interview Remote Luar Negeri',
                'tagline' => 'Pertanyaan khas perusahaan luar negeri, dibedah satu per satu: yang dinilai, contoh jawaban, dan jebakannya.',
                'features' => [
                    '50 pertanyaan, satu halaman penuh per pertanyaan',
                    'Struktur jawaban diberi warna: konteks, aksi, hasil, kaitan',
                    'Gaji dalam USD, status kontraktor, zona waktu, AI, tes take-home',
                    'Jawaban yang menjatuhkan + pertanyaan lanjutan',
                    '100 frasa kunci bahasa Inggris + artinya',
                    'Lembar bank cerita & rencana latihan 7 hari',
                    'PDF 69 halaman',
                ],
                'price' => 39000, 'compare_price' => null, 'badge' => 'Baru', 'is_featured' => false, 'sort_order' => 4,
                'lynk_url' => 'https://lynk.id/ivansetiadi/re4v673jewqo',
                'description' => "Interview dengan perusahaan luar negeri punya pertanyaan yang jarang muncul di interview lokal: gaji dalam dolar, status kontraktor, zona waktu, kerja async, dan pemakaian AI. Ebook ini membedah 50 pertanyaan itu satu per satu.\n\n## Di setiap halaman\n- Yang sebenarnya dinilai pewawancara\n- Contoh jawaban bahasa Inggris dengan struktur berwarna\n- Jawaban yang sering diucapkan tapi menjatuhkan\n- Pertanyaan lanjutan yang biasanya menyusul\n- Frasa kunci dan kotak latihan\n\n> Berbeda dari Bank Jawaban Interview Remote: ebook ini lebih sedikit pertanyaan, tapi jauh lebih dalam per pertanyaan.",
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
                'duration_text' => '3–6 minggu', 'salary_text' => 'Rp3,75–5,48 jt/bln · Sumber: JobStreet', 'product_id' => $interview,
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
                'duration_text' => '4–6 minggu', 'salary_text' => '$10–20/jam · Sumber: Upwork (rata-rata global)', 'product_id' => $kit,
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
                'duration_text' => '4–8 minggu', 'salary_text' => 'Rata-rata Rp5,5–6,1 jt/bln · Sumber: JobStreet', 'product_id' => $kit,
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
                'duration_text' => '4–8 minggu', 'salary_text' => 'Belum ada data tepercaya · Cek gaji di lowongan', 'product_id' => $kit,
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
                'summary' => 'Membangun situs dan aplikasi web. Belajarnya lebih lama, tapi lowongan remote-nya banyak, termasuk dari luar negeri.',
                'duration_text' => '6–12 bulan', 'salary_text' => 'Rata-rata Rp4,7 jt/bln · Sumber: Indeed Indonesia', 'product_id' => $interview,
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
                'duration_text' => '2–4 bulan', 'salary_text' => 'Rp3,75–6,25 jt/bln · Sumber: JobStreet', 'product_id' => $kit,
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
                'duration_text' => '2–4 bulan', 'salary_text' => 'Rata-rata Rp5,8 jt/bln · Sumber: Indeed Indonesia', 'product_id' => $kit,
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
                'duration_text' => '4–8 bulan', 'salary_text' => 'Rp4,5–7,5 jt/bln · Sumber: JobStreet', 'product_id' => $interview,
                'steps' => <<<'MD'
## Spreadsheet tingkat lanjut
Kuasai rumus, pivot table, dan grafik di Excel atau Google Sheets.

## SQL
Bahasa wajib untuk mengambil data. Latihan gratis di [SQLBolt](https://sqlbolt.com) dan [SQL Tutorial ThoughtSpot](https://www.thoughtspot.com/sql-tutorial).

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
            'tempat-cari-kerja-remote-upwork-dan-lainnya' => [
                'title' => 'Tempat Cari Kerja Remote: Upwork, Fiverr, dan Alternatifnya',
                'category' => 'panduan',
                'excerpt' => 'Peta lengkap tempat mencari klien dan loker remote dari Indonesia: cara kerjanya, potongan biayanya, dan cocok untuk siapa.',
                'body' => <<<'MD'
Bingung harus mulai dari mana? Tempat mencari kerja remote ada 3 jenis, dan cara mainnya berbeda:

1. **Marketplace freelance**: kamu dibayar per proyek, platform jadi perantara pembayaran (contoh: Upwork, Fiverr)
2. **Papan loker remote**: kamu melamar jadi karyawan atau kontrak bulanan di perusahaan (contoh: We Work Remotely)
3. **Situs loker umum dengan filter remote**: lowongan biasa yang bisa dikerjakan dari rumah (contoh: LinkedIn, Glints)

Pilih yang sesuai tujuanmu. Kalau butuh penghasilan cepat dan fleksibel, mulai dari marketplace. Kalau ingin gaji tetap tiap bulan, fokus ke papan loker.

## Marketplace freelance luar negeri

### Upwork
[upwork.com](https://www.upwork.com): marketplace freelance terbesar. Klien memasang proyek, kamu mengirim **proposal** untuk melamar.

- **Cocok untuk:** penulis, desainer, developer, virtual assistant, admin data, customer support
- **Cara kerja:** setiap proposal butuh **Connects** (kredit lamaran). Akun gratis dapat jatah Connects bulanan, sisanya dibeli
- **Potongan:** biaya layanan untuk freelancer bervariasi per kontrak (Upwork menyebut kisaran 0–15%). Persentasenya ditampilkan sebelum kamu mengirim proposal
- **Tips:** profil harus lengkap dan spesifik. Lamar proyek kecil dulu untuk mengumpulkan ulasan bintang 5 pertama
- **Tantangan:** persaingan ketat dan profil baru kadang butuh waktu untuk disetujui

### Fiverr
[fiverr.com](https://www.fiverr.com): kebalikan Upwork. Kamu **memajang jasa** dalam bentuk paket (disebut *gig*), lalu klien yang datang membeli.

- **Cocok untuk:** jasa yang bisa dipaketkan dengan jelas, misalnya desain logo, edit video pendek, terjemahan, voice over
- **Potongan:** sekitar 20% dari setiap pesanan
- **Tips:** buat 3 paket harga (Basic, Standard, Premium), judul gig berisi kata kunci yang dicari pembeli, dan contoh karya di gambar sampul
- **Tantangan:** gig baru bisa sepi berminggu-minggu sampai dapat ulasan pertama

### Freelancer.com
[freelancer.com](https://www.freelancer.com): mirip Upwork, pakai sistem bid (penawaran) per proyek. Potongan untuk freelancer umumnya sekitar 10% dari nilai proyek. Banyak proyek kecil, tapi juga banyak penawaran harga sangat murah.

### Contra
[contra.com](https://contra.com): platform portofolio + freelance yang **tidak memotong komisi dari freelancer**. Cocok untuk desainer, developer, dan kreator yang sudah punya contoh karya rapi.

### Toptal
[toptal.com](https://www.toptal.com): hanya menerima freelancer berpengalaman lewat seleksi berlapis. Bayarannya tinggi, tapi bukan untuk pemula. Simpan sebagai target jangka panjang.

## Marketplace freelance lokal

Belum percaya diri berbahasa Inggris? Mulai dari klien Indonesia dulu:

- [Projects.co.id](https://projects.co.id): proyek dari klien Indonesia, dari penulisan sampai pemrograman
- [Fastwork.id](https://fastwork.id): mirip Fiverr, kamu memajang jasa dan klien yang memesan

Pengalaman dan ulasan dari sini tetap berguna sebagai portofolio saat nanti pindah ke klien luar negeri.

## Papan loker remote (karyawan & kontrak)

Di sini kamu melamar seperti kerja biasa: kirim CV, ikut interview, lalu digaji bulanan.

- [We Work Remotely](https://weworkremotely.com): salah satu papan loker remote tertua
- [Remote OK](https://remoteok.com): banyak posisi startup
- [Remotive](https://remotive.com): dikurasi, bisa filter lokasi
- [Wellfound](https://wellfound.com): khusus startup
- [Himalayas](https://himalayas.app): bisa filter loker berdasarkan negara yang diterima

**Penting:** banyak loker "remote" sebenarnya hanya untuk penduduk negara tertentu (misalnya *US only*). Selalu baca bagian lokasi sebelum melamar, cari tulisan seperti *Worldwide*, *Anywhere*, atau *APAC*.

## Situs loker umum dengan filter remote

- [LinkedIn Jobs](https://www.linkedin.com/jobs): pakai filter **Remote**, lalu aktifkan alert
- [Glints](https://glints.com/id), [Kalibrr](https://www.kalibrr.com), dan [JobStreet](https://id.jobstreet.com): banyak loker WFH dari perusahaan Indonesia

Selain itu, pantau juga [daftar loker di Remote Kerja](/loker) yang sudah kami cek satu per satu.

## Cara menerima bayaran dari luar negeri

Uang dari platform luar biasanya dalam dolar. Jalur yang umum dipakai freelancer Indonesia:

- **Payoneer**: banyak didukung marketplace, bisa ditarik ke rekening bank Indonesia
- **PayPal**: praktis, tapi perhatikan kurs konversinya
- **Wise**: sering lebih murah untuk konversi mata uang
- **Transfer langsung ke bank**: tersedia di beberapa platform, biasanya kena biaya per penarikan

Bandingkan total biaya (potongan platform + biaya tarik + kurs) sebelum memilih. Potongan kecil di tiap langkah bisa jadi besar kalau dijumlah.

## Strategi untuk pemula

1. **Pilih satu jasa yang spesifik**, bukan "bisa semuanya"
2. **Siapkan 3 contoh karya** sebelum membuat akun
3. **Fokus ke 1–2 platform dulu.** Profil yang aktif di satu tempat lebih baik daripada lima profil setengah jadi
4. **Kirim lamaran sedikit tapi personal.** Sebut masalah klien dan cara kamu menyelesaikannya
5. **Sabar di 1–3 bulan pertama.** Ulasan pertama adalah yang paling sulit, setelah itu jalannya lebih mudah

## Waspada penipuan

Klien asli di Upwork atau Fiverr **tidak akan** memintamu:

- pindah chat ke Telegram atau WhatsApp sebelum kontrak dimulai
- membayar biaya pendaftaran, pelatihan, atau alat kerja
- menerima pembayaran di luar platform

Ragu dengan satu tawaran? Cek dulu lewat [alat cek loker palsu](/cek-loker-palsu).

> Biaya dan aturan tiap platform bisa berubah sewaktu-waktu. Selalu cek halaman biaya resmi masing-masing sebelum mendaftar.
MD,
            ],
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
2. **Ikuti langkah belajarnya** (ada di menu Profesi).
3. **Buat portofolio kecil**, bahkan dari proyek latihan.
4. **Siapkan CV yang ramah ATS.**
5. **Lamar 5 loker per minggu yang benar-benar cocok**, masing-masing dengan cover letter yang disesuaikan.

## Berapa lama sampai dapat kerja?
Tidak ada angka pasti. Bergantung pada profesi, kesiapan portofolio, dan seberapa rutin kamu melamar. Yang paling membedakan biasanya bukan bakat, tapi ketekunan memperbaiki lamaran setiap kali ditolak.
MD,
            ],
            'cv-ats-friendly-untuk-loker-remote' => [
                'title' => 'CV Ramah ATS untuk Loker Remote: Panduan Singkat',
                'category' => 'cv',
                'excerpt' => 'Kenapa CV kreatif sering gagal di sistem ATS, dan format yang aman dipakai.',
                'body' => <<<'MD'
ATS (*Applicant Tracking System*) adalah software untuk mengelola dan menyaring lamaran. Banyak perusahaan memakainya, terutama yang pelamarnya banyak seperti loker remote. Rekruter lalu mencari dan membaca CV lewat sistem ini.

## Yang berisiko membuat CV salah terbaca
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

> Mau langsung pakai template satu kolom yang aman dibaca ATS? Cek **Starter Kit Lamaran Remote** di lapak.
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
- [Remotive](https://remotive.com): loker remote yang dikurasi, bisa filter lokasi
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
            'pertanyaan-interview-kerja-remote' => [
                'title' => 'Pertanyaan Interview Kerja Remote dan Cara Menjawabnya',
                'category' => 'interview',
                'excerpt' => 'Pertanyaan yang hampir selalu muncul di interview kerja remote, plus kerangka jawaban yang rapi.',
                'body' => <<<'MD'
Interview kerja remote mirip interview biasa, tapi ada satu hal yang selalu dicari: **apakah kamu bisa dipercaya bekerja tanpa diawasi**. Hampir semua pertanyaan mengarah ke sana.

## 1. "Kenapa kamu ingin kerja remote?"
Hindari jawaban yang hanya soal dirimu ("biar tidak macet", "biar bisa santai"). Arahkan ke cara kerjamu.

> Contoh: *"Saya paling produktif saat bisa mengatur fokus sendiri. Saya terbiasa mencatat target harian dan melaporkan progres tanpa harus ditanya."*

## 2. "Bagaimana kamu mengatur waktu tanpa atasan di sebelahmu?"
Sebutkan sistem yang nyata, bukan sifat. Misalnya: daftar tugas harian, jam kerja tetap, dan laporan singkat di akhir hari.

## 3. "Ceritakan saat kamu menghadapi masalah sulit"
Pakai kerangka **STAR**:
- **Situation**: situasinya apa
- **Task**: tugasmu apa
- **Action**: apa yang kamu lakukan
- **Result**: hasilnya apa

Pengalaman organisasi, jualan online, atau proyek kuliah boleh dipakai. Yang dinilai cara berpikirmu.

## 4. "Tools apa yang biasa kamu pakai?"
Sebutkan yang memang pernah kamu pakai: Google Docs dan Sheets, Zoom atau Google Meet, Trello atau Notion, Slack. Jangan mengaku mahir kalau baru sekali coba.

## 5. "Kamu ada pertanyaan untuk kami?"
Selalu siapkan 2 pertanyaan. Contoh:
- Bagaimana tim berkomunikasi sehari-hari?
- Seperti apa ukuran sukses di 3 bulan pertama?

## Cek teknis sebelum mulai
- Tes kamera dan mikrofon 15 menit sebelumnya
- Pastikan internet stabil, siapkan hotspot cadangan
- Latar belakang rapi dan cahaya dari depan
- Cek zona waktu jadwalnya dua kali
MD,
            ],
            'interview-bahasa-inggris-untuk-pemula' => [
                'title' => 'Interview Bahasa Inggris untuk Pemula: Persiapan 7 Hari',
                'category' => 'interview',
                'excerpt' => 'Belum lancar bahasa Inggris tapi dapat panggilan interview? Ini persiapan seminggu yang realistis.',
                'body' => <<<'MD'
Kamu tidak perlu terdengar seperti penutur asli. Yang dinilai: **jelas, sopan, dan bisa dimengerti**. Persiapan seminggu sudah cukup untuk membuat perbedaan besar.

## Hari 1–2: Siapkan cerita perkenalan
Tulis perkenalan 60 detik: siapa kamu, pengalaman yang relevan, dan kenapa tertarik dengan posisinya. Baca keras-keras sampai hafal alurnya, bukan hafal kata per kata.

## Hari 3–4: Latih 5 pertanyaan umum
- *Tell me about yourself.*
- *Why do you want this job?*
- *Why do you want to work remotely?*
- *What is your biggest strength?*
- *Do you have any questions for us?*

Rekam jawabanmu di HP, lalu dengarkan ulang. Perbaiki bagian yang terlalu panjang.

## Hari 5: Kalimat penyelamat
Hafalkan kalimat untuk situasi canggung:
- *"Sorry, could you repeat the question?"*
- *"Let me think for a moment."*
- *"What I mean is..."*
- *"Could you clarify what you mean by...?"*

Meminta pertanyaan diulang itu wajar dan jauh lebih baik daripada menjawab hal yang salah.

## Hari 6: Simulasi
Minta teman berperan sebagai pewawancara lewat video call. Kalau tidak ada, latihan dengan merekam diri sendiri.

## Hari 7: Istirahat dan cek teknis
Jangan belajar materi baru. Cek kamera, mikrofon, internet, dan zona waktu jadwal interview.

## Sumber latihan gratis
- [British Council LearnEnglish](https://learnenglish.britishcouncil.org)
- [EF SET](https://www.efset.org) untuk mengukur levelmu
MD,
            ],
            'mulai-freelance-dari-nol' => [
                'title' => 'Mulai Freelance dari Nol: Dapat Klien Pertama',
                'category' => 'freelance',
                'excerpt' => 'Klien pertama adalah yang paling sulit. Ini cara realistis untuk mendapatkannya tanpa portofolio panjang.',
                'body' => <<<'MD'
Freelance berarti kamu menjual jasa per proyek, bukan bekerja sebagai karyawan tetap. Tantangan terbesarnya di awal: belum ada yang mengenalmu.

## 1. Pilih satu jasa yang spesifik
"Bisa desain, nulis, dan edit video" terdengar ragu-ragu. Lebih kuat: *"Desain feed Instagram untuk UMKM kuliner."* Spesifik membuat klien langsung paham.

## 2. Buat 3 contoh karya
Belum punya klien? Buat proyek latihan. Desain ulang feed brand yang kamu suka, tulis 3 artikel contoh, atau buat 1 video pendek. Tandai sebagai **proyek latihan**, jangan diaku sebagai pekerjaan klien.

## 3. Mulai dari lingkaran terdekat
Klien pertama sering datang dari orang yang sudah mengenalmu: teman yang punya usaha, UMKM di sekitar rumah, atau komunitas. Tawarkan dengan jelas apa yang kamu kerjakan dan berapa biayanya.

## 4. Baru masuk ke platform
Setelah punya contoh karya, buat profil di:
- [Projects.co.id](https://projects.co.id) untuk klien Indonesia
- [Upwork](https://www.upwork.com) atau [Fiverr](https://www.fiverr.com) untuk klien luar negeri

Di platform, kirim proposal yang **membahas masalah klien**, bukan daftar kemampuanmu.

## 5. Selalu pakai kesepakatan tertulis
Sebelum mulai, tulis: lingkup kerja, jumlah revisi, tenggat, harga, dan cara pembayaran. Untuk proyek baru dengan klien baru, minta uang muka.

## Yang perlu diingat
Penghasilan freelance tidak tetap. Sisihkan sebagian setiap kali dibayar untuk bulan yang sepi.
MD,
            ],
            'cara-menentukan-tarif-freelance' => [
                'title' => 'Cara Menentukan Tarif Freelance Pertamamu',
                'category' => 'freelance',
                'excerpt' => 'Takut kemahalan, tapi juga tidak mau dibayar murah. Ini cara menghitung tarif yang masuk akal.',
                'body' => <<<'MD'
Salah satu pertanyaan yang paling sering muncul: "Aku harus pasang harga berapa?" Tidak ada angka yang benar untuk semua orang, tapi ada cara menghitungnya.

## 1. Hitung kebutuhan bulananmu
Jumlahkan kebutuhan hidup, internet, listrik, dan tabungan. Misalnya kebutuhanmu **X rupiah per bulan**.

## 2. Hitung jam kerja yang benar-benar dibayar
Freelancer tidak dibayar untuk semua jam kerjanya. Sebagian waktu habis untuk mencari klien, membalas pesan, dan revisi. Anggap hanya sekitar setengah jam kerjamu yang ditagihkan.

## 3. Dapatkan tarif per jam
**Tarif per jam = kebutuhan bulanan ÷ jam yang ditagihkan per bulan.**

Contoh hitungan (ilustrasi): kebutuhan Rp4 juta, jam yang ditagihkan 80 jam per bulan, berarti tarif minimal sekitar Rp50 ribu per jam.

## 4. Ubah jadi harga per proyek
Klien biasanya lebih suka harga per proyek. Perkirakan berapa jam yang dibutuhkan, kalikan tarif per jam, lalu tambahkan cadangan untuk revisi.

## 5. Cek harga pasar
Lihat profil freelancer lain dengan jasa sejenis di platform yang kamu pakai. Posisikan dirimu di kisaran bawah-tengah saat masih baru, lalu naikkan setelah punya ulasan.

## Kesalahan yang sering terjadi
- **Revisi tanpa batas.** Tulis jumlah revisi di kesepakatan.
- **Tidak minta uang muka.** Untuk klien baru, minta sebagian di depan.
- **Tidak pernah menaikkan harga.** Tinjau tarifmu setiap beberapa bulan.
MD,
            ],
            'tools-wajib-kerja-remote' => [
                'title' => 'Tools Wajib untuk Kerja Remote (Semuanya Ada Versi Gratis)',
                'category' => 'skill',
                'excerpt' => 'Aplikasi yang hampir pasti kamu pakai di kerja remote, dan cara belajarnya sebelum diterima.',
                'body' => <<<'MD'
Perusahaan remote bekerja lewat aplikasi. Kalau kamu sudah terbiasa sebelum diterima, kamu terlihat jauh lebih siap saat interview.

## Dokumen dan data
- **Google Docs, Sheets, Drive**: menulis, mengolah data, dan berbagi file. Pelajari berbagi akses, komentar, dan riwayat versi.
- **Microsoft Word dan Excel**: masih banyak dipakai, terutama untuk laporan.

## Komunikasi
- **Slack**: chat kerja per kanal. Biasakan menulis pesan yang lengkap dalam satu kali kirim.
- **Zoom atau Google Meet**: meeting video. Pelajari berbagi layar dan merekam.
- **Email**: tetap penting untuk komunikasi resmi.

## Mengatur pekerjaan
- **Trello**: papan tugas sederhana dengan kartu.
- **Notion**: catatan, dokumentasi, dan daftar tugas dalam satu tempat.
- **Google Calendar**: jadwal dan zona waktu.

## Rekam layar
- **Loom**: merekam layar sambil menjelaskan. Sangat berguna untuk menjelaskan sesuatu tanpa meeting.

## Cara belajar paling cepat
Pakai tools ini untuk proyek pribadimu. Contoh: catat rencana belajar di Notion, buat anggaran bulanan di Google Sheets, lalu rekam penjelasannya dengan Loom. Hasilnya bisa sekalian jadi portofolio kecil.

> Saat menulis CV, sebutkan tools yang memang sudah kamu pakai di bagian **Skills**.
MD,
            ],
            'belajar-bahasa-inggris-gratis-untuk-kerja-remote' => [
                'title' => 'Belajar Bahasa Inggris Gratis untuk Kerja Remote',
                'category' => 'skill',
                'excerpt' => 'Fokus ke bahasa Inggris tertulis dulu. Ini sumber gratis dan rutinitas 20 menit sehari.',
                'body' => <<<'MD'
Di banyak posisi remote, kamu lebih sering **menulis** daripada berbicara: chat, email, dan laporan. Jadi mulailah dari menulis.

## Ukur levelmu dulu
Ikuti tes gratis di [EF SET](https://www.efset.org). Hasilnya memakai skala CEFR (A1 sampai C2) yang bisa kamu cantumkan di CV.

## Sumber belajar gratis
- [British Council LearnEnglish](https://learnenglish.britishcouncil.org): materi tata bahasa, menulis, dan mendengar
- [Duolingo](https://www.duolingo.com): latihan kosakata harian
- YouTube: cari video tentang *business English* atau *email writing*

## Rutinitas 20 menit sehari
1. **5 menit**: baca satu artikel pendek berbahasa Inggris di bidang profesimu
2. **10 menit**: tulis satu balasan email latihan (keluhan pelanggan, minta tenggat tambahan, laporan progres)
3. **5 menit**: catat 5 kosakata baru beserta contoh kalimatnya

## Kalimat kerja yang sering dipakai
- *"Thanks for the update."*
- *"I'll get back to you by end of day."*
- *"Could you share more details about...?"*
- *"Just a quick reminder about..."*

## Tidak harus sempurna
Banyak orang diterima kerja remote dengan bahasa Inggris yang belum sempurna. Yang penting pesanmu jelas dan sopan.
MD,
            ],
            'ditolak-berkali-kali-wajar' => [
                'title' => 'Ditolak Berkali-kali Itu Wajar. Ini Cara Membacanya',
                'category' => 'cerita',
                'excerpt' => 'Penolakan bukan vonis. Kadang itu petunjuk bagian lamaran mana yang perlu diperbaiki.',
                'body' => <<<'MD'
Kalau kamu sudah melamar puluhan kali dan belum ada kabar, kamu tidak sendirian. Loker remote dilamar orang dari banyak kota, bahkan banyak negara. Persaingannya memang ketat.

Penolakan memang tidak enak. Tapi pola penolakan bisa memberi tahu bagian mana yang perlu diperbaiki.

## Tidak ada balasan sama sekali
Biasanya masalah di **CV**. Mungkin tidak terbaca sistem ATS, atau tidak memakai kata kunci dari deskripsi loker. Coba format satu kolom dan sesuaikan isinya untuk setiap loker.

## Sering lolos berkas, gagal di tes
Skill teknisnya perlu dipertajam. Lihat lagi langkah belajar di halaman profesimu dan tambah latihan.

## Sering sampai interview, lalu berhenti
Cara bercerita yang perlu dilatih. Siapkan contoh pengalaman dengan kerangka STAR dan latih dengan rekaman.

## Jaga dirimu juga
- Batasi waktu mencari loker, misalnya 1–2 jam sehari
- Catat lamaran di satu tabel supaya tidak terasa berantakan
- Rayakan kemajuan kecil: lolos berkas, dapat balasan, selesai satu portofolio
- Ceritakan ke orang yang kamu percaya

Ditolak bukan berarti kamu tidak mampu. Seringnya, kamu hanya belum ketemu loker yang pas, atau lamaranmu belum menunjukkan kemampuanmu yang sebenarnya.
MD,
            ],
            'sisi-kerja-remote-yang-jarang-dibahas' => [
                'title' => 'Sisi Kerja Remote yang Jarang Dibahas',
                'category' => 'cerita',
                'excerpt' => 'Kerja dari rumah tidak selalu santai. Kenali tantangannya supaya kamu lebih siap.',
                'body' => <<<'MD'
Media sosial sering menampilkan kerja remote sebagai laptop di pinggir pantai. Kenyataannya lebih biasa, dan ada tantangan yang perlu kamu tahu sebelum memulainya.

## Batas kerja dan istirahat jadi kabur
Kantor ada di rumah, jadi pekerjaan mudah terbawa sampai malam. **Tetapkan jam kerja** dan matikan notifikasi kerja di luar jam itu.

## Bisa terasa sepi
Tidak ada obrolan di pantry atau makan siang bareng. Jadwalkan waktu bertemu teman, ikut komunitas, atau sesekali kerja dari kafe atau coworking space.

## Zona waktu
Kalau timmu di negara lain, meeting bisa jatuh di malam hari. Tanyakan soal ini sejak interview supaya tidak kaget.

## Semua harus tertulis
Kamu tidak bisa menoleh ke meja sebelah untuk bertanya. Biasakan menulis pertanyaan dan laporan dengan jelas dan lengkap.

## Fasilitas kamu urus sendiri
Internet, listrik, kursi yang nyaman, dan laptop biasanya jadi tanggunganmu. Hitung ini saat membandingkan tawaran gaji.

## Tapi tetap layak dikejar
Tidak ada waktu terbuang di perjalanan, waktu lebih fleksibel, dan kesempatan bekerja untuk perusahaan dari mana saja. Asal kamu tahu tantangannya dari awal, kamu bisa mengaturnya.
MD,
            ],
            'cara-menulis-cover-letter-kerja-remote' => [
                'title' => 'Cara Menulis Cover Letter untuk Kerja Remote',
                'category' => 'cv',
                'excerpt' => 'Cover letter singkat yang dibaca sampai habis: 3 paragraf, langsung ke inti.',
                'body' => <<<'MD'
Cover letter adalah surat pengantar lamaran. Untuk loker remote, cover letter yang baik itu **singkat dan spesifik**. Rekruter membaca banyak surat setiap hari.

## Struktur 3 paragraf
**1. Pembuka.** Sebut posisi yang kamu lamar dan satu alasan kamu cocok.

**2. Bukti.** Satu atau dua pengalaman yang relevan dengan tugas di deskripsi loker. Pakai angka kalau ada.

**3. Penutup.** Tunjukkan kesiapan kerja remote (jam kerja, tools, komunikasi) dan ajak lanjut ke interview.

## Contoh singkat (ilustrasi)
> *Dear Hiring Team,*
>
> *I'm applying for the Customer Support position. I enjoy solving customer problems through clear, friendly writing.*
>
> *At my previous role in an online shop, I handled customer chats every day and kept a simple log of common issues to speed up replies.*
>
> *I'm comfortable working remotely with Google Workspace and Slack, and I can work during your team's hours. I'd love to discuss how I can help your customers.*

## Yang perlu dihindari
- Menyalin isi CV kalimat per kalimat
- Surat yang sama untuk semua loker
- Lebih dari satu halaman
- Salah menulis nama perusahaan (sering terjadi saat menyalin)

> Template cover letter per profesi ada di **Starter Kit Lamaran Remote**.
MD,
            ],
            'data-yang-tidak-boleh-dikirim-saat-melamar' => [
                'title' => 'Data yang Tidak Boleh Kamu Kirim Saat Melamar Kerja',
                'category' => 'keamanan',
                'excerpt' => 'Melamar kerja tidak butuh PIN, OTP, atau foto KTP sambil selfie. Kenali batasnya.',
                'body' => <<<'MD'
Penipu sering menyamar sebagai rekruter untuk mengambil data pribadimu. Data itu bisa dipakai untuk pinjaman online atas namamu atau membobol rekeningmu.

## Jangan pernah kirim
- **Kode OTP** dalam bentuk apa pun
- **PIN atau password** rekening, e-wallet, dan email
- **Foto KTP sambil selfie** sebelum ada kontrak kerja yang jelas
- **Foto kartu ATM** atau nomor kartu kredit
- **Akses login** akun media sosial pribadimu

## Yang wajar diminta saat melamar
- CV dan portofolio
- Nama, email, nomor telepon
- Link LinkedIn atau contoh karya

## Kapan data identitas boleh diberikan?
Biasanya **setelah kamu menerima tawaran kerja resmi**: ada surat penawaran atau kontrak, email dari domain perusahaan, dan kamu sudah mengecek perusahaannya. Data seperti NPWP atau nomor rekening untuk gaji diminta di tahap ini.

## Kalau terlanjur mengirim
1. Ganti password akun terkait dan aktifkan verifikasi dua langkah
2. Hubungi bank atau penyedia e-wallet
3. Kalau sudah transfer uang, laporkan ke [Indonesia Anti-Scam Centre OJK](https://iasc.ojk.go.id) secepatnya
4. Laporkan nomor rekening pelaku ke [cekrekening.id](https://cekrekening.id), dan kasus penipuannya ke [patrolisiber.id](https://patrolisiber.id)

> Ragu dengan sebuah loker? Pakai alat **Cek Loker Palsu** di situs ini.
MD,
            ],
        ];

        $day = 0;
        foreach ($items as $slug => $data) {
            Post::updateOrCreate(['slug' => $slug], $data + ['is_published' => true, 'published_at' => now()->subDays($day += 2)]);
        }
    }
}
