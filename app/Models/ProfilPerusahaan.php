<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPerusahaan extends Model
{
    protected $table = 'profil_perusahaan';

    protected $fillable = [
        'nama_perusahaan',
        'tagline',
        'tentang',
        'alamat',
        'telepon',
        'email',
        'visi',
        'misi',
    ];
}