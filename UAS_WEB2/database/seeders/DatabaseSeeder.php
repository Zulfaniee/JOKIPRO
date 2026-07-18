<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Urutan penting: ranks dulu, baru users (joki profile butuh ranks)
        $this->call([
            RankSeeder::class,
            UserSeeder::class,
        ]);
    }
}
