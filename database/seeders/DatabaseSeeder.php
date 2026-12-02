<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([StarterContentSeeder::class, RoadmapSeeder::class]);

        // Loker contoh hanya untuk mencoba tampilan di komputer sendiri, tidak pernah di server.
        if (app()->environment('local')) {
            $this->call(DemoVacancySeeder::class);
        }
    }
}
