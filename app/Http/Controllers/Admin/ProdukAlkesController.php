<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProdukAlkes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukAlkesController extends Controller
{
    // Menampilkan seluruh produk
public function index()
{
    $produk = ProdukAlkes::latest()->paginate(5);

    return view('admin.produk-alkes.index', compact('produk'));
}


public function create()
{
    return view('admin.produk-alkes.create');
}

public function store(Request $request)
{
    // Validasi input produk
    $validated = $request->validate([
        'nama_produk' => 'required|string|max:255',
        'kategori' => 'required|string|max:255',
        'kode_produk' => 'nullable|string|max:255',
        'deskripsi' => 'required|string',
        'ukuran' => 'nullable|string|max:255',
        'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        'status' => 'required|string|max:255',
    ]);

    // Upload gambar ke storage
    $validated['gambar'] = $request->file('gambar')
        ->store('produk', 'public');

    // Simpan data ke database
    ProdukAlkes::create($validated);

    return redirect()
        ->route('admin.produk-alkes.index')
        ->with('success', 'Produk berhasil ditambahkan!');
}


public function edit(string $id)
{
    $produk = ProdukAlkes::findOrFail($id);

    return view('admin.produk-alkes.edit', compact('produk'));
}

public function update(Request $request, string $id)
{
    $produk = ProdukAlkes::findOrFail($id);

    $validated = $request->validate([
        'nama_produk' => 'required|string|max:255',
        'kategori' => 'required|string|max:255',
        'kode_produk' => 'nullable|string|max:255',
        'deskripsi' => 'required|string',
        'ukuran' => 'nullable|string|max:255',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'status' => 'required|string|max:255',
    ]);

    if ($request->hasFile('gambar')) {
        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $validated['gambar'] = $request->file('gambar')
            ->store('produk', 'public');
    }

    $produk->update($validated);

    return redirect()
        ->route('admin.produk-alkes.index')
        ->with('success', 'Produk berhasil diperbarui!');
}

public function destroy(string $id)
{
    $produk = ProdukAlkes::findOrFail($id);

    if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
        Storage::disk('public')->delete($produk->gambar);
    }

    $produk->delete();

    return redirect()
        ->route('admin.produk-alkes.index')
        ->with('success', 'Produk berhasil dihapus!');
}

}
