<?php

namespace App\Support;

/**
 * Daftar pilihan yang dipakai form admin, filter publik, dan validasi.
 * Ubah label di sini; key disimpan di database, jadi jangan ganti key yang sudah dipakai.
 */
class Options
{
    public const POST_CATEGORIES = [
        'panduan' => 'Panduan Remote',
        'cv' => 'CV & Portofolio',
        'interview' => 'Interview',
        'freelance' => 'Freelance',
        'skill' => 'Skill & Tools',
        'keamanan' => 'Anti Penipuan',
        'cerita' => 'Cerita & Curhat',
    ];

    public const JOB_CATEGORIES = [
        'customer-support' => 'Customer Support',
        'virtual-assistant' => 'Virtual Assistant & Admin',
        'writing' => 'Menulis & Konten',
        'design' => 'Desain & Kreatif',
        'marketing' => 'Marketing & Sosmed',
        'developer' => 'Developer & IT',
        'data' => 'Data & Riset',
        'lainnya' => 'Lainnya',
    ];

    public const JOB_TYPES = [
        'full-time' => 'Full-time',
        'part-time' => 'Part-time',
        'kontrak' => 'Kontrak',
        'freelance' => 'Freelance / Proyek',
        'magang' => 'Magang',
    ];

    public const SCOPES = [
        'indonesia' => 'Perusahaan Indonesia',
        'global' => 'Perusahaan Luar Negeri',
    ];

    public const LEVELS = [
        'pemula' => 'Ramah Pemula',
        'menengah' => 'Menengah',
        'senior' => 'Senior',
    ];

    public const DIFFICULTIES = [
        'pemula' => 'Mulai dari nol',
        'menengah' => 'Butuh dasar',
        'lanjut' => 'Lanjutan',
    ];

    public const INTERESTS = [
        'mulai' => 'Baru mau mulai',
        'cari-loker' => 'Lagi cari loker remote',
        'freelance' => 'Mau freelance',
        'pindah' => 'Kerja kantor, mau pindah remote',
    ];

    public static function label(array $options, ?string $key): string
    {
        return $options[$key] ?? (string) $key;
    }
}
