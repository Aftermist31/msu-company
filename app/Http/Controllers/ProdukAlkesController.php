<?php

namespace App\Http\Controllers;

use App\Models\ProdukAlkes;

class ProdukAlkesController extends Controller
{
    public function index()
    {
        $produk = ProdukAlkes::all();

        return view('produk-alkes', compact('produk'));
    }

    public function show($id)
    {
        $produk = ProdukAlkes::findOrFail($id);

        return view('produk-alkes-detail', compact('produk'));
    }
}
