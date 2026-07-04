<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksis';

    protected $fillable = [
        'user_id',
        'kode_transaksi',
        'total_harga',
        'bayar',
        'kembalian'
    ];

    // Relasi Transaksi dicatat oleh 1 Kasir (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi 1 Transaksi memiliki banyak Detail Transaksi (struk belanja)
    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class);
    }
}