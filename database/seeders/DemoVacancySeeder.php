<?php

namespace Database\Seeders;

use App\Models\Vacancy;
use Illuminate\Database\Seeder;

/**
 * Loker CONTOH untuk mencoba tampilan di komputer sendiri.
 * Semua perusahaan fiktif dan link mengarah ke example.com. Jangan dijalankan di server.
 * Hapus dengan: php artisan tinker --execute="App\Models\Vacancy::where('source','Data contoh')->delete()"
 */
class DemoVacancySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Customer Support Agent (Chat)', 'Contoh Toko Online', 'customer-support', 'full-time', 'indonesia', 'pemula', 'Rp4,5–6 jt/bulan', false],
            ['Customer Success Associate', 'Contoh SaaS Global', 'customer-support', 'full-time', 'global', 'pemula', '$700–900/bulan', true],
            ['Virtual Assistant Paruh Waktu', 'Contoh Agensi Properti', 'virtual-assistant', 'part-time', 'global', 'pemula', '$6/jam', true],
            ['Admin Media Sosial', 'Contoh Brand Kopi', 'marketing', 'part-time', 'indonesia', 'pemula', 'Rp2,5 jt/bulan', false],
            ['Content Writer SEO', 'Contoh Media Digital', 'writing', 'freelance', 'indonesia', 'pemula', 'Rp100 rb/artikel', false],
            ['Graphic Designer', 'Contoh Studio Kreatif', 'design', 'kontrak', 'indonesia', 'menengah', 'Rp6–8 jt/bulan', false],
            ['Frontend Developer (React)', 'Contoh Fintech Asia', 'developer', 'full-time', 'global', 'menengah', '$1.800–2.500/bulan', true],
            ['Data Entry & Riset', 'Contoh Startup Logistik', 'data', 'kontrak', 'indonesia', 'pemula', null, false],
        ];

        foreach ($rows as $i => [$title, $company, $category, $type, $scope, $level, $salary, $english]) {
            Vacancy::updateOrCreate(['title' => $title, 'company' => $company], [
                'category' => $category,
                'job_type' => $type,
                'scope' => $scope,
                'level' => $level,
                'salary_text' => $salary,
                'english_required' => $english,
                'description' => "**Ini loker contoh untuk mencoba tampilan.** Ganti atau hapus dari panel admin.\n\nKamu akan bekerja sepenuhnya dari rumah bersama tim yang tersebar di beberapa kota.\n\n- Jam kerja fleksibel\n- Laptop dan internet stabil disediakan sendiri",
                'requirements' => "- Komunikatif dan rapi menulis\n- Bisa bekerja mandiri tanpa diawasi\n- Terbiasa memakai Google Workspace",
                'apply_url' => 'https://example.com/lamar',
                'source' => 'Data contoh',
                'is_verified' => $i % 3 !== 2,
                'verified_note' => null,
                'verified_at' => $i % 3 !== 2 ? now()->subDays($i % 4) : null,
                'deadline' => now()->addDays(5 + $i * 4)->toDateString(),
                'is_published' => true,
                'published_at' => now()->subHours($i * 7),
            ]);
        }
    }
}
