<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilPerusahaan;
use Illuminate\Http\Request;

class ProfilPerusahaanController extends Controller
{
public function index()
{
    $profil = ProfilPerusahaan::latest()->paginate(5);

    return view('admin.profil-perusahaan.index', compact('profil'));
}
    public function create()
    {
        return view('admin.profil-perusahaan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'tentang' => 'required|string',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
        ]);

        ProfilPerusahaan::create($validated);

        return redirect()->route('admin.profil-perusahaan.index')
            ->with('success', 'Profil perusahaan berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $profil = ProfilPerusahaan::findOrFail($id);

        return view('admin.profil-perusahaan.edit', compact('profil'));
    }

    public function update(Request $request, string $id)
    {
        $profil = ProfilPerusahaan::findOrFail($id);

        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'tentang' => 'required|string',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
        ]);

        $profil->update($validated);

        return redirect()->route('admin.profil-perusahaan.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $profil = ProfilPerusahaan::findOrFail($id);
        $profil->delete();

        return redirect()->route('admin.profil-perusahaan.index')
            ->with('success', 'Profil perusahaan berhasil dihapus!');
    }
}