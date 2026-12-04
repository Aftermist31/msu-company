<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProdukAlkes;

class ProdukAlkesSeeder extends Seeder
{
    public function run(): void
    {
        $produk = [
            ['nama_produk' => 'Timbangan Bayi', 
            'kategori' => 'Timbangan', 
            'kode_produk' => 'MSU-001', 
            'deskripsi' => 'Alat untuk mengukur berat badan bayi.', 
            'ukuran' => '-', 
            'gambar' => 'images/produk/timbangan-bayi.jpg', 
            'status' => 'Tersedia'],

            ['nama_produk' => 'Timbangan Dewasa', 
            'kategori' => 'Timbangan', 
            'kode_produk' => 'MSU-002', 
            'deskripsi' => 'Alat untuk mengukur berat badan orang dewasa.', 
            'ukuran' => '-', 
            'gambar' => 'images/produk/timbangan-dewasa.jpg', 
            'status' => 'Tersedia'],

            ['nama_produk' => 'Vaccine Carrier 3 Liter', 
            'kategori' => 'Cold Chain', 
            'kode_produk' => 'MSU-003', 
            'deskripsi' => 'Wadah pembawa vaksin kapasitas 3 liter.', 
            'ukuran' => '3 Liter', 
            'gambar' => 'images/produk/vaccine-carrier-3l.jpg', 
            'status' => 'Tersedia'],

            ['nama_produk' => 'Vaccine Carrier 7 Liter',
             'kategori' => 'Cold Chain', 
             'kode_produk' => 'MSU-004', 
             'deskripsi' => 'Wadah pembawa vaksin kapasitas 7 liter.', 
             'ukuran' => '7 Liter', 
             'gambar' => 'images/produk/vaccine-carrier-7l.jpg', 
             'status' => 'Tersedia'],

            ['nama_produk' => 'Vaccine Carrier 11 Liter', 
            'kategori' => 'Cold Chain', 
            'kode_produk' => 'MSU-005', 
            'deskripsi' => 'Wadah pembawa vaksin kapasitas 11 liter.', 
            'ukuran' => '11 Liter', 
            'gambar' => 'images/produk/vaccine-carrier-11l.jpg', 
            'status' => 'Tersedia'],

            ['nama_produk' => 'Vaccine Carrier 20 Liter', 
            'kategori' => 'Cold Chain', 
            'kode_produk' => 'MSU-006', 
            'deskripsi' => 'Wadah pembawa vaksin kapasitas 20 liter.', 
            'ukuran' => '20 Liter', 
            'gambar' => 'images/produk/vaccine-carrier-20l.jpg', 
            'status' => 'Tersedia'],

            ['nama_produk' => 'Pengukur Tinggi Badan Dewasa', 
            'kategori' => 'Antropometri', 
            'kode_produk' => 'MSU-007', 
            'deskripsi' => 'Alat ukur tinggi badan dewasa.', 
            'ukuran' => '-', 
            'gambar' => 'images/produk/pengukur-dewasa.jpg', 
            'status' => 'Tersedia'],

            ['nama_produk' => 'Pengukur Tinggi Badan Anak', 
            'kategori' => 'Antropometri', 
            'kode_produk' => 'MSU-008', 
            'deskripsi' => 'Alat ukur tinggi badan anak.', 
            'ukuran' => '-', 
            'gambar' => 'images/produk/pengukur-anak.jpg', 
            'status' => 'Tersedia'],

            ['nama_produk' => 'Pitalila', 
            'kategori' => 'Antropometri', 
            'kode_produk' => 'MSU-009', 
            'deskripsi' => 'Alat ukur untuk keperluan antropometri.', 
            'ukuran' => '-', 
            'gambar' => 'images/produk/pitalila.jpg', 
            'status' => 'Tersedia'],

            ['nama_produk' => 'Waist Ruler', 
            'kategori' => 'Antropometri', 
            'kode_produk' => 'MSU-010', 
            'deskripsi' => 'Alat bantu pengukuran lingkar pinggang.', 
            'ukuran' => '-', 
            'gambar' => 'images/produk/waist-ruler.jpg', 
            'status' => 'Tersedia'],
            
        ];

        foreach ($produk as $item) {
            ProdukAlkes::create($item);
        }
    }
}

