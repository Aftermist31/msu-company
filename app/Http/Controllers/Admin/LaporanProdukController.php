<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProdukAlkes;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanProdukController extends Controller
{
    public function cetak()
    {
        $produk = ProdukAlkes::orderBy('nama_produk')->get();

        $pdf = Pdf::loadView('admin.produk-alkes.pdf', compact('produk'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-produk-alkes.pdf');
    }
}