<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama' => 'Elektronik'],
            ['nama' => 'Pakaian'],
            ['nama' => 'Makanan & Minuman'],
            ['nama' => 'Kesehatan & Kecantikan'],
            ['nama' => 'Rumah Tangga'],
            ['nama' => 'Olahraga'],
            ['nama' => 'Buku & Alat Tulis'],
            ['nama' => 'Mainan & Hobi'],
            ['nama' => 'Otomotif'],
            ['nama' => 'Lainnya'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert([
                'nama' => $category['nama'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}