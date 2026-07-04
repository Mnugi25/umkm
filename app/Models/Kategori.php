<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategoris';
    
    protected $fillable = [
        'nama_kategori'
    ];

    // Relasi 1 Kategori memiliki banyak Barang
    public function barang()
    {
        return $this->hasMany(Barang::class);
    }
}