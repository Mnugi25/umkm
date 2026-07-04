<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;
use App\Models\Kategori;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil kategori dari database untuk relasi id-nya
        $makanan = Kategori::where('nama_kategori', 'Makanan Ringan')->first();
        $minuman = Kategori::where('nama_kategori', 'Minuman')->first();
        $mandi = Kategori::where('nama_kategori', 'Kebutuhan Mandi')->first();
        $pokok = Kategori::where('nama_kategori', 'Bahan Pokok')->first();

        // Data barang
        $barangs = [
            [
                'kategori_id' => $makanan->id,
                'nama_barang' => 'Chitato Sapi Panggang',
                'harga_beli' => 8000,
                'harga_jual' => 10500,
                'stok' => 50,
                'gambar' => null,
            ],
            [
                'kategori_id' => $makanan->id,
                'nama_barang' => 'Oreo Vanilla 133g',
                'harga_beli' => 7000,
                'harga_jual' => 9000,
                'stok' => 40,
                'gambar' => null,
            ],
            [
                'kategori_id' => $minuman->id,
                'nama_barang' => 'Coca-Cola 390ml',
                'harga_beli' => 4500,
                'harga_jual' => 6000,
                'stok' => 30,
                'gambar' => null,
            ],
            [
                'kategori_id' => $minuman->id,
                'nama_barang' => 'Teh Pucuk Harum 350ml',
                'harga_beli' => 2500,
                'harga_jual' => 3500,
                'stok' => 100,
                'gambar' => null,
            ],
            [
                'kategori_id' => $mandi->id,
                'nama_barang' => 'Sabun Cair Lifebuoy 400ml',
                'harga_beli' => 18000,
                'harga_jual' => 23000,
                'stok' => 25,
                'gambar' => null,
            ],
            [
                'kategori_id' => $mandi->id,
                'nama_barang' => 'Pasta Gigi Pepsodent 190g',
                'harga_beli' => 11000,
                'harga_jual' => 14500,
                'stok' => 35,
                'gambar' => null,
            ],
            [
                'kategori_id' => $pokok->id,
                'nama_barang' => 'Minyak Goreng Sania 2L',
                'harga_beli' => 32000,
                'harga_jual' => 37000,
                'stok' => 15,
                'gambar' => null,
            ],
            [
                'kategori_id' => $pokok->id,
                'nama_barang' => 'Beras Pandan Wangi 5kg',
                'harga_beli' => 68000,
                'harga_jual' => 78000,
                'stok' => 20,
                'gambar' => null,
            ],
        ];

        foreach ($barangs as $barang) {
            Barang::create($barang);
        }
    }
}
