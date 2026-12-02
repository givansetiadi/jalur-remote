<?php

namespace Database\Seeders;

use App\Models\LearningPath;
use App\Models\Product;
use App\Models\RoadmapStep;
use Illuminate\Database\Seeder;

/**
 * Isi awal roadmap 7 step: setiap step berisi poin penting (judul + penjelasan).
 * Aman dijalankan ulang: step dicocokkan lewat nomor dan poinnya diganti dengan isi di file ini.
 * Setelah tayang, ubah lewat Admin > Roadmap.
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
            foreach ($step['points'] as $i => [$title, $body]) {
                $model->activities()->create(['text' => $title, 'body' => $body, 'sort_order' => $i]);
            }
            foreach ($step['per_path'] ?? [] as $slug => $points) {
                if (! isset($paths[$slug])) {
                    continue;
                }
                foreach ($points as $i => [$title, $body]) {
                    $model->activities()->create(['text' => $title, 'body' => $body, 'learning_path_id' => $paths[$slug], 'sort_order' => 100 + $i]);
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
                'description' => 'Banyak orang langsung melamar tanpa tahu kekuatannya sendiri, lalu menyerah setelah puluhan penolakan. Luangkan satu sampai dua jam di sini sebelum memilih arah.',
                'output' => 'Personal Career Direction',
                'points' => [
                    ['Kamu tidak mulai dari nol', 'Tulis semua yang pernah kamu kerjakan: pekerjaan, magang, organisasi, jualan online, membantu usaha keluarga. Kerja remote menilai apa yang **bisa kamu kerjakan**, bukan hanya gelar. Contoh: pernah mengurus toko online berarti kamu sudah punya pengalaman membalas pelanggan, mencatat pesanan, dan mengelola stok. Itu modal untuk posisi customer support atau virtual assistant.'],
                    ['Ukur bahasa Inggrismu dengan jujur', "Ikuti tes gratis seperti EF SET untuk tahu levelmu (A1 sampai C2). Sebagai patokan kasar:\n\n- **A2 sampai B1**: cukup untuk banyak posisi remote di perusahaan Indonesia dan pekerjaan yang lebih banyak tertulis.\n- **B2 ke atas**: aman untuk perusahaan luar negeri yang sering rapat lewat video.\n\nLevel yang masih rendah bukan alasan berhenti. Mulai dari perusahaan lokal sambil terus belajar."],
                    ['Cek modal teknis', 'Kamu butuh laptop yang lancar membuka banyak tab, internet yang stabil untuk video call, headset dengan mikrofon, dan tempat kerja yang cukup tenang. Untuk posisi customer support, beberapa perusahaan meminta bukti tes kecepatan internet di formulir lamaran.'],
                    ['Tentukan bentuk kerja yang dicari', "- **Full-time**: gaji tetap dan jam kerja jelas, kadang mengikuti zona waktu negara lain.\n- **Freelance**: dibayar per proyek. Lebih bebas, tapi kamu harus mencari klien sendiri dan penghasilannya naik turun.\n- **Sampingan**: beberapa jam per minggu di samping pekerjaan utama.\n\nPilihan ini menentukan tempat kamu mencari dan cara melamar di step 6."],
                    ['Hitung waktu yang realistis', 'Tentukan berapa jam per hari yang benar-benar bisa kamu pakai untuk belajar. Sebagai gambaran, dengan satu sampai dua jam per hari, banyak orang butuh dua sampai empat bulan untuk siap melamar posisi pemula. Target yang realistis membuatmu tidak cepat merasa gagal.'],
                ],
                'materials' => <<<'MD'
### Alat bantu
- [EF SET](https://www.efset.org): tes bahasa Inggris gratis, hasilnya setara level CEFR (A1 sampai C2).
- [Speedtest](https://www.speedtest.net): cek kecepatan internetmu.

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
                'description' => 'Fokus pada satu profesi. Bandingkan pilihan di tabel bawah, lalu pilih satu. Pilihanmu dipakai untuk menampilkan tips khusus profesi di step 3 sampai 5.',
                'output' => 'Selected Remote Career',
                'points' => [
                    ['Ada profesi yang cepat dimulai, ada yang butuh waktu', 'Customer support, virtual assistant, admin media sosial, dan content writer bisa dipelajari dalam hitungan minggu. Developer dan data analyst butuh berbulan-bulan, tapi gajinya umumnya lebih tinggi. Kalau kamu butuh penghasilan dalam waktu dekat, mulai dari kelompok pertama dulu.'],
                    ['Baca lowongan sungguhan sebelum memutuskan', 'Buka sepuluh lowongan untuk profesi yang kamu incar, lalu catat skill dan tools yang paling sering disebut. Daftar itulah bahan belajarmu di step 3. Cara ini lebih akurat daripada silabus kursus mana pun, karena langsung dari yang dicari perusahaan.'],
                    ['Pilih yang paling dekat dengan modalmu', 'Jangan memilih hanya karena gajinya besar. Profesi yang dekat dengan pengalaman dan minatmu akan lebih cepat dikuasai. Contoh: pernah menjaga toko online cocok ke customer support atau virtual assistant. Suka menulis caption cocok ke content writer atau social media.'],
                    ['Fokus pada satu profesi', 'Melamar sebagai orang yang "bisa semua" justru kurang meyakinkan. Perekrut mencari orang yang jelas keahliannya. Setelah dapat pekerjaan pertama, kamu bisa melebar ke skill lain.'],
                    ['Lihat jenjang kariernya', 'Pilih profesi yang punya tangga ke atas. Contoh: customer support bisa naik ke senior support, team lead, atau customer success. Virtual assistant bisa naik ke executive assistant atau operations. Profesi dengan jenjang yang jelas lebih aman untuk jangka panjang.'],
                ],
                'materials' => <<<'MD'
### Cara membandingkan profesi
- Buka beberapa lowongan untuk tiap profesi dan catat skill yang paling sering diminta.
- Cari tiga orang dengan profesi itu di LinkedIn dan lihat perjalanan kariernya.
- Baca halaman **Profesi** untuk langkah belajar tiap profesi.
MD,
            ],
            3 => [
                'label' => 'Skill Development',
                'title' => 'Bangun kemampuan',
                'goal' => 'Mengembangkan kemampuan teknis dan nonteknis yang dibutuhkan profesi pilihanmu.',
                'description' => 'Tujuan step ini bukan mengoleksi sertifikat, tapi bisa mengerjakan pekerjaan nyata. Pelajari secukupnya, lalu langsung praktik.',
                'output' => 'Skill Development Plan',
                'points' => [
                    ['Belajar secukupnya, lalu langsung praktik', 'Setiap selesai satu materi, buat sesuatu dari materi itu. Kursus yang ditonton tanpa hasil karya tidak bisa ditunjukkan ke perekrut. Hasil latihan di step ini akan menjadi bahan portofolio di step 4.'],
                    ['Utamakan bahasa Inggris tertulis', 'Sebagian besar kerja remote terjadi lewat chat, email, dan dokumen, bukan rapat. Latihan yang efektif: tulis ulang pesan atau email kerja dalam bahasa Inggris setiap hari, lalu periksa dengan LanguageTool atau Grammarly. Biasakan kalimat pendek dan jelas.'],
                    ['Kuasai tools kerja jarak jauh', 'Hampir semua tim remote memakai Google Workspace (Docs, Sheets, Drive, termasuk cara berbagi akses), Slack untuk chat, Zoom atau Google Meet untuk rapat, dan Notion atau Trello untuk tugas. Sebutkan tools yang kamu kuasai di CV karena sering dipakai sebagai kata kunci.'],
                    ['Latih komunikasi tanpa harus ditanya', "Skill yang paling membedakan remote worker yang dipercaya: memberi kabar sebelum diminta. Biasakan menulis update singkat:\n\n- Apa yang sudah selesai\n- Apa kendalanya\n- Apa langkah berikutnya\n\nAtasan yang tidak bisa melihatmu bekerja akan menilai dari kabar yang kamu kirim."],
                    ['Buat jadwal belajar mingguan', 'Pakai jam yang sama setiap hari dan pasang target mingguan, bukan harian. Contoh: "minggu ini selesai modul Sheets dan membuat satu tabel laporan". Target mingguan lebih tahan terhadap hari yang berantakan.'],
                ],
                'per_path' => [
                    'customer-support-remote' => [['Yang perlu dikuasai customer support', 'Ikuti kursus customer service gratis di HubSpot Academy, kenali cara kerja tools tiket seperti Zendesk atau Freshdesk lewat video tutorial, dan latih menulis balasan untuk tiga situasi: komplain, permintaan refund, dan pertanyaan teknis. Yang dinilai: empati, kejelasan, dan kecepatan.']],
                    'virtual-assistant' => [['Yang perlu dikuasai virtual assistant', 'Kuasai Google Sheets (rumus dasar, filter, sortir), Google Calendar untuk mengatur jadwal orang lain, dan Trello atau Notion untuk mengelola tugas. Latih juga menulis email atas nama orang lain dengan bahasa yang sopan dan ringkas.']],
                    'content-writer' => [['Yang perlu dikuasai content writer', 'Pelajari dasar SEO: kata kunci, struktur judul, dan cara menulis yang mudah dipindai. Tulis satu artikel latihan setiap minggu tentang topik yang kamu kuasai, dan pelajari riset kata kunci dengan tools gratis seperti Google Trends.']],
                    'social-media-specialist' => [['Yang perlu dikuasai social media specialist', 'Kuasai Canva untuk membuat konten, pahami format yang disukai tiap platform (Reels, carousel, thread), dan belajar membaca insight akun: jangkauan, interaksi, dan pengikut baru. Klien membayar untuk hasil, jadi biasakan menghubungkan konten dengan angka.']],
                    'web-developer' => [['Yang perlu dikuasai web developer', 'Kuasai HTML, CSS, dan JavaScript lewat kurikulum gratis seperti freeCodeCamp atau The Odin Project. Pelajari Git dan GitHub sejak awal, lalu dalami satu framework saja (React, Vue, atau Laravel) sampai bisa membuat aplikasi utuh.']],
                    'graphic-designer' => [['Yang perlu dikuasai graphic designer', 'Pelajari dasar tipografi, warna, komposisi, dan hierarki visual. Kuasai Figma untuk pekerjaan profesional dan Canva untuk pekerjaan cepat. Kerjakan brief latihan dengan batasan nyata: ukuran, pesan, dan target audiens.']],
                    'digital-marketer' => [['Yang perlu dikuasai digital marketer', 'Pahami funnel pemasaran dan metrik dasar seperti CTR, CPC, dan conversion rate. Pilih satu kanal untuk didalami (iklan berbayar, SEO, atau email), lalu pelajari Google Analytics supaya bisa menjelaskan hasil kerjamu dengan data.']],
                    'data-analyst' => [['Yang perlu dikuasai data analyst', 'Mulai dari spreadsheet tingkat lanjut (pivot table, VLOOKUP atau XLOOKUP, grafik), lanjut ke SQL dasar, lalu visualisasi dengan Looker Studio atau Tableau Public. Latih juga menjelaskan temuan dalam bahasa yang mudah dipahami orang non-teknis.']],
                ],
                'materials' => <<<'MD'
### Bahasa Inggris
- [British Council LearnEnglish](https://learnenglish.britishcouncil.org): materi gratis dari dasar sampai mahir.
- [BBC Learning English](https://www.bbc.co.uk/learningenglish): latihan bahasa Inggris bisnis.
- [LanguageTool](https://languagetool.org): pemeriksa tata bahasa gratis.

### Kursus gratis
- [HubSpot Academy](https://academy.hubspot.com): customer service, marketing, penjualan.
- [freeCodeCamp](https://www.freecodecamp.org): pemrograman dan analisis data.
- [Canva Design School](https://www.canva.com/designschool/): desain dasar.
MD,
            ],
            4 => [
                'label' => 'Portfolio Building',
                'title' => 'Bangun portofolio',
                'goal' => 'Membuktikan kemampuan lewat hasil kerja nyata yang bisa ditunjukkan ke perusahaan atau klien.',
                'description' => 'Untuk kerja remote, portofolio sering lebih menentukan daripada ijazah. Perekrut tidak bisa bertemu langsung denganmu, jadi hasil kerjamu yang berbicara.',
                'output' => 'Professional Portfolio',
                'points' => [
                    ['Tiga karya yang dijelaskan lebih kuat dari sepuluh sertifikat', 'Perekrut ingin melihat apa yang bisa kamu kerjakan. Tiga contoh kerja yang rapi, masing-masing dengan penjelasan singkat, jauh lebih meyakinkan daripada daftar sertifikat kursus.'],
                    ['Belum punya klien? Buat proyek simulasi', 'Ambil masalah nyata dari bisnis yang ada, lalu kerjakan solusinya. Contoh: menulis ulang halaman FAQ sebuah toko online, merancang ulang feed Instagram UMKM, atau membuat dashboard dari data penjualan publik. Beri label jujur seperti "proyek latihan" atau "konsep".'],
                    ['Tulis studi kasus, bukan hanya pajang hasil', "Untuk setiap karya, jelaskan tiga hal:\n\n1. Masalahnya apa\n2. Apa yang kamu lakukan dan kenapa\n3. Hasilnya apa, pakai angka bila ada\n\nPerekrut menilai cara berpikirmu, bukan hanya hasil akhirnya."],
                    ['Kumpulkan dalam satu link', 'Pakai Notion, Google Sites, Behance, atau GitHub sesuai profesimu. Pastikan link bisa dibuka tanpa login dan tampil rapi di HP, karena perekrut juga sering membuka link dari ponsel.'],
                    ['Kerjakan satu atau dua proyek untuk orang sungguhan', 'Tawarkan bantuan ke UMKM, komunitas, atau teman dengan tarif rendah atau gratis, dengan syarat mereka memberi testimoni tertulis. Testimoni dari klien nyata membuat perekrut lebih yakin bahwa kamu sudah pernah bekerja dengan orang lain.'],
                ],
                'per_path' => [
                    'customer-support-remote' => [['Portofolio customer support', 'Buat dokumen berisi tiga sampai lima contoh balasan pelanggan untuk situasi berbeda, plus satu artikel FAQ untuk produk fiktif. Tambahkan catatan singkat tentang alasan kamu memilih kalimat tertentu.']],
                    'virtual-assistant' => [['Portofolio virtual assistant', 'Tunjukkan contoh spreadsheet riset atau database yang rapi, template jadwal mingguan, dan SOP singkat untuk satu tugas admin. Simpan di Google Drive dengan akses "siapa saja yang memiliki link".']],
                    'content-writer' => [['Portofolio content writer', 'Kumpulkan lima artikel terbaik dalam satu halaman, dengan topik yang mirip dengan niche yang kamu incar. Kalau bisa, terbitkan satu artikel tamu di blog orang lain sebagai bukti tulisanmu pernah dimuat pihak lain.']],
                    'social-media-specialist' => [['Portofolio social media specialist', 'Kelola satu akun selama 30 hari (akun pribadi, UMKM keluarga, atau akun baru), lalu buat laporan sebelum dan sesudah: jangkauan, interaksi, dan pengikut. Laporan berangka seperti ini adalah portofolio terkuat untuk profesi ini.']],
                    'web-developer' => [['Portofolio web developer', 'Bangun tiga proyek yang bisa dibuka online, masing-masing dengan README yang menjelaskan fitur, teknologi, dan cara menjalankannya. Kode yang rapi di GitHub ikut dinilai, bukan hanya tampilan.']],
                    'graphic-designer' => [['Portofolio graphic designer', 'Unggah enam sampai delapan karya terbaik ke Behance atau Dribbble. Untuk setiap karya, tampilkan brief, proses (sketsa atau alternatif), dan hasil akhir.']],
                    'digital-marketer' => [['Portofolio digital marketer', 'Jalankan satu kampanye kecil, misalnya iklan Rp100 ribu untuk produk teman, lalu tulis studi kasusnya lengkap dengan angka: biaya, klik, dan hasil. Angka kecil tapi jujur lebih dihargai daripada klaim besar tanpa bukti.']],
                    'data-analyst' => [['Portofolio data analyst', 'Selesaikan satu proyek analisis dari dataset publik (misalnya dari Kaggle), buat dashboard yang bisa dibuka online, lalu tulis ringkasan temuan dan rekomendasi dalam satu halaman.']],
                ],
                'materials' => <<<'MD'
### Tempat memajang karya
- [Notion](https://www.notion.so) atau [Google Sites](https://sites.google.com): halaman portofolio gratis tanpa coding.
- [Behance](https://www.behance.net): desain dan kreatif.
- [GitHub](https://github.com): kode dan proyek data.
- [Medium](https://medium.com): tulisan.
MD,
            ],
            5 => [
                'label' => 'Career Preparation',
                'title' => 'Persiapan melamar',
                'goal' => 'Menyiapkan semua kebutuhan profesional sebelum melamar pekerjaan remote.',
                'description' => 'Semua yang akan dilihat perekrut disiapkan di step ini. Lamaran yang rapi sejak awal menghemat banyak penolakan.',
                'output' => 'Application Ready',
                'points' => [
                    ['CV berbahasa Inggris yang terbaca ATS', "Perusahaan remote menerima banyak lamaran dan memakai sistem penyaring otomatis (ATS). Supaya lolos:\n\n- Satu sampai dua halaman, satu kolom, tanpa tabel, foto, atau grafik skill\n- Pakai kata kunci dari lowongan yang kamu lamar\n- Tulis pencapaian, bukan tugas. Bukan \"membalas chat pelanggan\", tapi \"membalas 80+ chat per hari dengan rating kepuasan 4,8/5\"\n- Simpan sebagai PDF dari dokumen teks, bukan hasil scan"],
                    ['Cover letter pendek dan spesifik', "Cukup tiga paragraf:\n\n1. Kenapa tertarik dengan perusahaan ini (sebutkan hal spesifik)\n2. Bukti bahwa kamu bisa mengerjakan tugasnya\n3. Ajakan untuk lanjut bicara\n\nMengganti nama perusahaan saja di template yang sama akan mudah ketahuan."],
                    ['LinkedIn sebagai etalase', 'Pakai foto wajah yang jelas, headline berisi profesi dan spesialisasi (misalnya "Customer Support | SaaS & E-commerce", bukan "Fresh graduate looking for opportunity"), bagian About yang singkat, dan aktifkan Open to Work dengan preferensi remote. Perekrut sering mengecek LinkedIn untuk mencocokkan isi CV.'],
                    ['Siapkan jawaban interview yang paling sering muncul', 'Latih jawaban untuk: "Tell me about yourself", "Why do you want to work remotely?", "How do you manage your time?", dan pertanyaan tentang pengalaman menyelesaikan masalah. Untuk yang terakhir, pakai pola STAR: situasi, tugas, tindakan, hasil. Rekam dirimu menjawab, lalu dengarkan ulang.'],
                    ['Tentukan angka gaji atau tarif sebelum ditanya', 'Riset kisaran dari lowongan yang mencantumkan gaji dan dari Glassdoor. Siapkan angka dalam rupiah dan dolar. Untuk freelance, hitung tarif per jam dari target penghasilan bulanan dibagi jam kerja yang realistis. Orang yang ragu menyebut angka biasanya mendapat tawaran lebih rendah.'],
                    ['Uji perangkat sebelum interview video', 'Cek kamera, mikrofon, pencahayaan, latar belakang, dan koneksi sehari sebelumnya. Interview remote juga menilai apakah kamu siap bekerja jarak jauh, dan masalah teknis di hari H memberi kesan sebaliknya.'],
                ],
                'per_path' => [
                    'web-developer' => [['Persiapan khusus web developer', 'Siapkan diri untuk tes teknis: take-home project atau live coding. Latih soal di platform seperti LeetCode tingkat mudah, dan biasakan menjelaskan cara berpikirmu sambil mengetik kode.']],
                    'graphic-designer' => [['Persiapan khusus graphic designer', 'Siapkan versi PDF portofolio (8 sampai 12 halaman) untuk dilampirkan, karena tidak semua perekrut mau membuka link. Bersiaplah juga untuk tes desain singkat.']],
                    'content-writer' => [['Persiapan khusus content writer', 'Siapkan dua sampai tiga writing sample yang relevan untuk tiap jenis lowongan, misalnya artikel SEO, copy iklan, dan email marketing. Kirim yang paling cocok dengan lowongan, bukan semuanya.']],
                ],
                'materials' => <<<'MD'
### Referensi
- [LinkedIn](https://www.linkedin.com): lengkapi profil sebelum mulai melamar.
- [Glassdoor](https://www.glassdoor.com): kisaran gaji dan contoh pertanyaan interview per perusahaan.
- Artikel **CV ramah ATS** di halaman Panduan.
MD,
            ],
            6 => [
                'label' => 'Job Acquisition',
                'title' => 'Dapatkan pekerjaan atau klien pertama',
                'goal' => 'Mencari peluang, mengirim lamaran, mengikuti seleksi, dan mendapatkan pekerjaan remote atau klien pertama.',
                'description' => 'Mencari kerja remote adalah soal konsistensi dan perbaikan. Kirim lamaran yang disesuaikan secara rutin, catat hasilnya, dan perbaiki dari setiap penolakan.',
                'output' => 'Job Offer / First Client',
                'points' => [
                    ['Cari di tempat yang tepat', 'Untuk pekerjaan tetap: halaman Loker di situs ini, papan loker remote seperti We Work Remotely dan Remote OK, LinkedIn dengan filter Remote, dan halaman karier perusahaan incaranmu. Untuk freelance: Upwork, Fiverr, dan Projects.co.id.'],
                    ['Baca syarat lokasi sebelum melamar', 'Tulisan "remote" tidak selalu berarti bisa dari Indonesia. Perhatikan kalimat seperti "US only", "EU timezone", atau "must be authorized to work in…". Lewati lowongan yang tidak cocok supaya tenagamu tidak terbuang. Cari kata kunci "worldwide", "anywhere", atau "APAC".'],
                    ['Kualitas lamaran lebih penting dari jumlah', 'Lima sampai sepuluh lamaran yang disesuaikan per minggu lebih efektif daripada lima puluh lamaran yang sama persis. Sesuaikan ringkasan CV dan cover letter dengan kata kunci di setiap lowongan.'],
                    ['Catat setiap lamaran', 'Buat spreadsheet berisi tanggal, perusahaan, posisi, link, status, dan tanggal follow-up. Setelah beberapa minggu, polanya akan terlihat: di tahap mana kamu paling sering gagal.'],
                    ['Follow-up dengan sopan', 'Lima sampai tujuh hari setelah melamar, atau sehari setelah interview, kirim pesan singkat yang menunjukkan kamu masih tertarik. Satu kali follow-up cukup. Lebih dari itu terkesan mendesak.'],
                    ['Belajar dari penolakan', "Penolakan memberi petunjuk:\n\n- **Tidak ada panggilan sama sekali**: perbaiki CV atau sasaran lowonganmu.\n- **Gagal di interview**: latih jawaban dan cara bercerita.\n- **Gagal di tes**: perkuat skill teknisnya.\n\nMinta feedback setiap kali ditolak. Tidak semua membalas, tapi yang membalas sangat berharga."],
                    ['Jangan pernah membayar untuk melamar', 'Lowongan yang meminta biaya pendaftaran, deposit, kode OTP, atau tugas "like dan subscribe berbayar" adalah penipuan. Perusahaan yang asli membayarmu, bukan sebaliknya. Ragu? Pakai alat Cek loker palsu.'],
                ],
                'materials' => <<<'MD'
### Tempat mencari
- [We Work Remotely](https://weworkremotely.com), [Remote OK](https://remoteok.com), [Wellfound](https://wellfound.com)
- [Upwork](https://www.upwork.com), [Fiverr](https://www.fiverr.com), [Projects.co.id](https://projects.co.id) untuk freelance
- Halaman **Loker** dan **Cek loker palsu** di situs ini
MD,
            ],
            7 => [
                'label' => 'Remote Professional',
                'title' => 'Jadi remote worker profesional',
                'goal' => 'Beradaptasi dengan kerja remote, menjaga produktivitas, dan mengembangkan karier jangka panjang.',
                'description' => 'Mendapat pekerjaan baru setengah jalan. Yang membuat orang bertahan dan naik di kerja remote adalah disiplin, komunikasi, dan reputasi.',
                'output' => 'Sustainable Remote Career',
                'points' => [
                    ['Bangun rutinitas yang jelas', 'Tentukan jam mulai dan selesai yang tetap, dan pisahkan tempat kerja dari tempat istirahat bila memungkinkan. Tanpa batas yang jelas, kerja remote mudah membuat jam kerja melebar dan cepat lelah.'],
                    ['Kelola perbedaan zona waktu', 'Sepakati jam yang sama-sama online dengan tim, cantumkan zona waktumu di profil Slack, dan pakai World Time Buddy saat menjadwalkan rapat. Untuk klien Amerika, siapkan diri bekerja di malam hari atau minta sebagian besar komunikasi dilakukan tertulis.'],
                    ['Komunikasi proaktif', 'Kirim update tanpa diminta, balas pesan dalam jam kerja, dan tanyakan ulang instruksi yang kurang jelas sebelum mengerjakan. Di kerja remote, pekerjaan yang tidak terlihat sering dianggap tidak dikerjakan.'],
                    ['Kelola penghasilan dan pajak', 'Untuk bayaran dari luar negeri, bandingkan biaya Wise, Payoneer, dan PayPal karena kurs dan biayanya berbeda. Pisahkan rekening kerja dari rekening pribadi, sisihkan dana untuk pajak, dan pelajari cara melaporkan penghasilan dari luar negeri di SPT lewat situs resmi DJP.'],
                    ['Invoice dan laporan kerja yang rapi', 'Sebagai freelancer, invoice minimal berisi rincian pekerjaan, tarif, total, tanggal jatuh tempo, dan cara pembayaran. Kalau dibayar per jam, catat waktu kerja dengan Toggl Track supaya tagihanmu bisa dipertanggungjawabkan.'],
                    ['Terus naik level', 'Minta feedback rutin, ambil tanggung jawab tambahan, dan perbarui portofolio setiap selesai proyek baru. Berbagi pengalaman kerja di LinkedIn atau Threads membangun reputasi yang membuat tawaran berikutnya datang sendiri.'],
                ],
                'materials' => <<<'MD'
### Alat kerja
- [Toggl Track](https://toggl.com/track/): mencatat jam kerja.
- [World Time Buddy](https://www.worldtimebuddy.com): mengatur jadwal lintas zona waktu.
- [Wise](https://wise.com) dan [Payoneer](https://www.payoneer.com): menerima pembayaran dari luar negeri.
- [DJP](https://pajak.go.id): informasi resmi pajak penghasilan.
MD,
            ],
        ];
    }
}
