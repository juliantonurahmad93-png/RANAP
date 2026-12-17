<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriObatController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = \App\Models\KategoriObat::query();
        
        if ($search) {
            $query->where('nama_kategori', 'like', "%{$search}%");
        }
        
        $kategoris = $query->orderBy('nama_kategori')->paginate(10)->withQueryString();
        return view('farmasi.kategori', compact('kategoris', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori_obats,nama_kategori',
            'deskripsi' => 'nullable|string',
        ]);

        \App\Models\KategoriObat::create($validated);
        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $kategori = \App\Models\KategoriObat::findOrFail($id);
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori_obats,nama_kategori,' . $kategori->id,
            'deskripsi' => 'nullable|string',
        ]);

        $kategori->update($validated);
        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = \App\Models\KategoriObat::findOrFail($id);
        $kategori->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
