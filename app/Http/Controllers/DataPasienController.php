<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\PendaftaranPasien;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class DataPasienController extends Controller
{
    /**
     * Halaman daftar semua data pasien unik dari tabel pasiens (master data)
     */
    public function index(Request $request): View
    {
        $search        = $request->input('search');
        $jenis_kelamin = $request->input('jenis_kelamin', 'semua');
        $sort          = $request->input('sort', 'terbaru');

        // Query dari tabel pasiens (master data) dengan agregasi kunjungan
        $query = Pasien::withCount('pendaftarans as total_kunjungan')
            ->addSelect(['kunjungan_terakhir' => PendaftaranPasien::selectRaw('MAX(tanggal_kunjungan)')
                ->whereColumn('no_rm', 'pasiens.no_rm')
            ]);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', '%' . $search . '%')
                  ->orWhere('nik', 'like', '%' . $search . '%')
                  ->orWhere('no_rm', 'like', '%' . $search . '%')
                  ->orWhere('no_hp', 'like', '%' . $search . '%');
            });
        }

        if ($jenis_kelamin !== 'semua') {
            $query->where('jenis_kelamin', $jenis_kelamin);
        }

        match ($sort) {
            'nama'    => $query->orderBy('nama_lengkap', 'asc'),
            'terlama' => $query->orderBy('created_at', 'asc'),
            default   => $query->orderBy('created_at', 'desc'),
        };

        $pasien = $query->paginate(10)->withQueryString();

        $stats = [
            'total_pasien'    => Pasien::count(),
            'laki_laki'       => Pasien::where('jenis_kelamin', 'L')->count(),
            'perempuan'       => Pasien::where('jenis_kelamin', 'P')->count(),
            'total_kunjungan' => PendaftaranPasien::count(),
        ];

        return view('data-pasien.index', compact('pasien', 'stats', 'search', 'jenis_kelamin', 'sort'));
    }

    /**
     * Memperbarui identitas data pasien berdasarkan no_rm
     * Karena sudah terpisah, cukup update tabel pasiens saja.
     */
    public function update(Request $request, $no_rm)
    {
        $pasien = Pasien::where('no_rm', $no_rm)->firstOrFail();

        $request->validate([
            'nama_lengkap'  => 'required|string|max:150',
            'nik'           => ['nullable', 'string', 'digits:16', Rule::unique('pasiens', 'nik')->ignore($pasien->id)],
            'no_bpjs'       => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'no_hp'         => 'nullable|string|max:20',
            'alamat'        => 'nullable|string',
        ], [
            'nik.digits' => 'NIK harus berjumlah 16 digit angka.',
            'nik.unique' => 'NIK tersebut sudah terdaftar untuk pasien lain.',
        ]);

        $pasien->update([
            'nama_lengkap'  => $request->nama_lengkap,
            'nik'           => $request->nik,
            'no_bpjs'       => $request->no_bpjs,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_hp'         => $request->no_hp,
            'alamat'        => $request->alamat,
        ]);

        return back()->with('success', 'Data identitas pasien berhasil diperbarui!');
    }

    /**
     * Hapus masal data master pasien beserta riwayat pendaftaran & pembayarannya
     */
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'no_rms'   => 'required|array|min:1',
            'no_rms.*' => 'required|string',
        ]);

        $noRms = $request->input('no_rms');
        $pasiens = Pasien::whereIn('no_rm', $noRms)->get();
        $count = 0;

        foreach ($pasiens as $pasien) {
            $pendaftaranIds = $pasien->pendaftarans()->pluck('id');
            if ($pendaftaranIds->isNotEmpty()) {
                $pembayaranIds = \App\Models\Pembayaran::whereIn('pendaftaran_pasien_id', $pendaftaranIds)->pluck('id');
                if ($pembayaranIds->isNotEmpty()) {
                    \App\Models\PembayaranDetail::whereIn('pembayaran_id', $pembayaranIds)->delete();
                    \App\Models\Pembayaran::whereIn('id', $pembayaranIds)->delete();
                }
                $pasien->pendaftarans()->delete();
            }
            $pasien->delete();
            $count++;
        }

        return back()->with('success', "Sebanyak {$count} data pasien berhasil dihapus secara masal!");
    }

    /**
     * Hapus data master pasien beserta riwayat pendaftaran & pembayarannya
     */
    public function destroy($no_rm)
    {
        $pasien = Pasien::where('no_rm', $no_rm)->firstOrFail();

        $pendaftaranIds = $pasien->pendaftarans()->pluck('id');

        if ($pendaftaranIds->isNotEmpty()) {
            $pembayaranIds = \App\Models\Pembayaran::whereIn('pendaftaran_pasien_id', $pendaftaranIds)->pluck('id');
            if ($pembayaranIds->isNotEmpty()) {
                \App\Models\PembayaranDetail::whereIn('pembayaran_id', $pembayaranIds)->delete();
                \App\Models\Pembayaran::whereIn('id', $pembayaranIds)->delete();
            }
            $pasien->pendaftarans()->delete();
        }

        $nama = $pasien->nama_lengkap;
        $pasien->delete();

        return back()->with('success', "Data pasien {$nama} ({$no_rm}) berhasil dihapus!");
    }
}
