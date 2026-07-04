<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            ['nama_kategori' => 'Makanan Ringan'],
            ['nama_kategori' => 'Minuman'],
            ['nama_kategori' => 'Kebutuhan Mandi'],
            ['nama_kategori' => 'Bahan Pokok'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}