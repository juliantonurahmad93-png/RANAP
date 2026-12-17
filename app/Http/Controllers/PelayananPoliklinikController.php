<?php

namespace App\Http\Controllers;

use App\Models\PelayananPoliklinik;
use Illuminate\Http\Request;

class PelayananPoliklinikController extends Controller
{
    public function index()
    {
        $polikliniks = PelayananPoliklinik::latest()->paginate(10);
        return view('pelayanan-poliklinik.index', compact('polikliniks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_poli' => 'required|string|max:100',
            'dokter_bertugas' => 'required|string|max:150',
            'tarif_praktek' => 'required|numeric|min:0',
        ]);

        PelayananPoliklinik::create($validated);

        return back()->with('success', 'Data Poliklinik berhasil ditambahkan.');
    }

    public function update(Request $request, PelayananPoliklinik $poliklinik)
    {
        $validated = $request->validate([
            'nama_poli' => 'required|string|max:100',
            'dokter_bertugas' => 'required|string|max:150',
            'tarif_praktek' => 'required|numeric|min:0',
        ]);

        $poliklinik->update($validated);

        return back()->with('success', 'Data Poliklinik berhasil diperbarui.');
    }

    public function destroy(PelayananPoliklinik $poliklinik)
    {
        $poliklinik->delete();
        return back()->with('success', 'Data Poliklinik berhasil dihapus.');
    }
}
