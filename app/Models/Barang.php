<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barangs';

    protected $fillable = [
        'kategori_id',
        'nama_barang',
        'harga_beli',
        'harga_jual',
        'stok',
        'gambar'
    ];

    // Relasi Barang dimiliki oleh 1 Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}