<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukAlkes extends Model
{
    protected $table = 'produk_alkes';

    protected $fillable = [
        'nama_produk',
        'kategori',
        'kode_produk',
        'deskripsi',
        'ukuran',
        'gambar',
        'status',
    ];
}
