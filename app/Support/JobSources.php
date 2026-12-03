<?php

namespace App\Support;

/**
 * Sumber cari kerja yang ditampilkan sebagai kartu di halaman /loker.
 * Ubah, tambah, atau hapus langsung di sini.
 *
 * tags: dipakai sebagai label kecil di kartu.
 */
class JobSources
{
    public const GROUPS = [
        'lokal' => [
            'title' => 'Portal loker Indonesia',
            'intro' => 'Banyak loker WFH dan hybrid dari perusahaan lokal. Cocok kalau belum percaya diri berbahasa Inggris.',
            'color' => ['#3a4bc0', '#e6e9fa'],
            'items' => [
                ['name' => 'LinkedIn Jobs', 'url' => 'https://www.linkedin.com/jobs', 'desc' => 'Portal kerja terbesar. Pakai filter "Remote", lalu aktifkan alert untuk posisi incaranmu.', 'tags' => ['Lokal & luar', 'Remote']],
                ['name' => 'JobStreet', 'url' => 'https://id.jobstreet.com', 'desc' => 'Portal loker paling populer di Indonesia. Cari dengan kata kunci "remote" atau "WFH".', 'tags' => ['Lokal']],
                ['name' => 'Glints', 'url' => 'https://glints.com/id', 'desc' => 'Banyak loker startup dan posisi untuk fresh graduate. Ada filter kerja remote.', 'tags' => ['Lokal', 'Fresh grad']],
                ['name' => 'Kalibrr', 'url' => 'https://www.kalibrr.id', 'desc' => 'Loker dari perusahaan teknologi dan korporat. Banyak posisi IT dan hybrid.', 'tags' => ['Lokal']],
                ['name' => 'Dealls', 'url' => 'https://dealls.com', 'desc' => 'Fokus startup dan magang, cocok untuk yang baru mulai berkarier.', 'tags' => ['Lokal', 'Magang']],
                ['name' => 'Karirhub Kemnaker', 'url' => 'https://karirhub.kemnaker.go.id', 'desc' => 'Portal loker resmi Kementerian Ketenagakerjaan. Gratis dan lowongannya terverifikasi.', 'tags' => ['Lokal', 'Pemerintah']],
            ],
        ],
        'remote-luar' => [
            'title' => 'Loker remote luar negeri',
            'intro' => 'Melamar jadi karyawan atau kontrak bulanan di perusahaan luar. Baca bagian lokasi: pilih yang "Worldwide", "Anywhere", atau "APAC".',
            'color' => ['#1f8a5b', '#e3f4ea'],
            'items' => [
                ['name' => 'We Work Remotely', 'url' => 'https://weworkremotely.com', 'desc' => 'Salah satu papan loker remote tertua. Banyak posisi developer, desain, dan customer support.', 'tags' => ['Luar negeri', 'Inggris']],
                ['name' => 'Remote OK', 'url' => 'https://remoteok.com', 'desc' => 'Ribuan loker remote dari startup. Gaji sering dicantumkan.', 'tags' => ['Luar negeri', 'Inggris']],
                ['name' => 'Remotive', 'url' => 'https://remotive.com', 'desc' => 'Loker remote yang dikurasi. Bisa filter loker yang terbuka untuk Asia.', 'tags' => ['Luar negeri', 'Inggris']],
                ['name' => 'Wellfound', 'url' => 'https://wellfound.com', 'desc' => 'Khusus startup. Gaji dan saham biasanya ditulis jelas di lowongan.', 'tags' => ['Luar negeri', 'Startup']],
                ['name' => 'Himalayas', 'url' => 'https://himalayas.app', 'desc' => 'Bisa filter loker berdasarkan negara yang diterima, termasuk Indonesia.', 'tags' => ['Luar negeri', 'Inggris']],
            ],
        ],
        'freelance' => [
            'title' => 'Freelance & proyek',
            'intro' => 'Dibayar per proyek. Platform jadi perantara pembayaran, jadi lebih aman daripada transfer langsung.',
            'color' => ['#e0562c', '#fdeae3'],
            'items' => [
                ['name' => 'Upwork', 'url' => 'https://www.upwork.com', 'desc' => 'Marketplace freelance terbesar. Kamu mengirim proposal ke proyek yang dipasang klien.', 'tags' => ['Luar negeri', 'Proyek']],
                ['name' => 'Fiverr', 'url' => 'https://www.fiverr.com', 'desc' => 'Pajang jasamu dalam bentuk paket, klien yang datang membeli. Cocok untuk desain, video, terjemahan.', 'tags' => ['Luar negeri', 'Jasa paket']],
                ['name' => 'Freelancer.com', 'url' => 'https://www.freelancer.com', 'desc' => 'Mirip Upwork dengan sistem bid per proyek. Banyak proyek kecil untuk memulai.', 'tags' => ['Luar negeri', 'Proyek']],
                ['name' => 'Contra', 'url' => 'https://contra.com', 'desc' => 'Portofolio sekaligus tempat cari klien, tanpa potongan komisi dari freelancer.', 'tags' => ['Luar negeri', 'Tanpa komisi']],
                ['name' => 'Projects.co.id', 'url' => 'https://projects.co.id', 'desc' => 'Proyek dari klien Indonesia, dari penulisan sampai pemrograman. Bisa pakai bahasa Indonesia.', 'tags' => ['Lokal', 'Proyek']],
                ['name' => 'Fastwork', 'url' => 'https://fastwork.id', 'desc' => 'Pajang jasamu untuk klien Indonesia, mirip Fiverr versi lokal.', 'tags' => ['Lokal', 'Jasa paket']],
            ],
        ],
        'migran' => [
            'title' => 'Kerja langsung di luar negeri',
            'intro' => 'Bukan remote: kamu berangkat dan bekerja di negara tujuan. Selalu lewat jalur resmi pemerintah.',
            'color' => ['#7a4bb5', '#efe8f8'],
            'items' => [
                ['name' => 'SISKOP2MI', 'url' => 'https://siskop2mi.bp2mi.go.id', 'desc' => 'Portal resmi pemerintah untuk lowongan kerja luar negeri: cari loker, daftar, dan pantau seleksi.', 'tags' => ['Luar negeri', 'Pemerintah']],
            ],
        ],
    ];
}
