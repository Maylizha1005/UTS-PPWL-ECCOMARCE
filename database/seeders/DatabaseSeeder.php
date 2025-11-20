<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Panggil seeder yang ingin dijalankan
        $this->call([
            AdminSeeder::class,
            CategorySeeder::class, // Tambahkan ini
        ]);
    }
}