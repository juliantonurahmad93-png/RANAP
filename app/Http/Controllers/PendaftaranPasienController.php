<?php

namespace App\Http\Controllers;

use App\Exports\PendaftaranExport;
use App\Models\Pasien;
use App\Models\PendaftaranPasien;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class PendaftaranPasienController extends Controller
{
    /**
     * Daftar pendaftaran pasien hari ini
     */
    public function index(Request $request): View
    {
        $poli    = $request->input('poli', 'semua');
        $status  = $request->input('status', 'semua');
        $search  = $request->input('search');
        $tanggal = $request->input('tanggal', now()->toDateString()); // default: hari ini

        // Base query — filter tanggal hanya jika bukan 'semua'
        $query = PendaftaranPasien::byPoli($poli)->with('pasien');

        if ($tanggal && $tanggal !== 'semua') {
            $query->whereDate('tanggal_kunjungan', $tanggal);
        }

        if ($status && $status !== 'semua') {
            $query->where('status_antrean', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('no_antrian', 'like', '%' . $search . '%')
                  ->orWhere('no_rm', 'like', '%' . $search . '%')
                  ->orWhereHas('pasien', function ($qp) use ($search) {
                      $qp->where('nama_lengkap', 'like', '%' . $search . '%')
                         ->orWhere('nik', 'like', '%' . $search . '%')
                         ->orWhere('no_rm', 'like', '%' . $search . '%');
                  });
            });
        }

        $pasien = $query->orderBy('tanggal_kunjungan', 'desc')
                        ->orderBy('no_antrian')
                        ->paginate(15)
                        ->withQueryString();

        // Helper closure untuk stats (scope tanggal kondisional)
        $statsQuery = function () use ($tanggal) {
            $q = PendaftaranPasien::query();
            if ($tanggal && $tanggal !== 'semua') {
                $q->whereDate('tanggal_kunjungan', $tanggal);
            }
            return $q;
        };

        $stats = [
            'total'       => (clone $statsQuery())->count(),
            'menunggu'    => (clone $statsQuery())->where('status_antrean', 'Menunggu')->count(),
            'dilayani'    => (clone $statsQuery())->where('status_antrean', 'Dipanggil')->count(),
            'selesai'     => (clone $statsQuery())->where('status_antrean', 'Selesai')->count(),
            'pasien_baru' => (clone $statsQuery())->where('jenis_kunjungan', 'Baru')->count(),
            'pasien_lama' => (clone $statsQuery())->where('jenis_kunjungan', 'Lama')->count(),
        ];

        $polikliniks = \App\Models\PelayananPoliklinik::orderBy('nama_poli')->get();

        // Count per poli (tab filter)
        $countPerPoli = ['semua' => (clone $statsQuery())->count()];
        foreach ($polikliniks as $p) {
            $countPerPoli[$p->nama_poli] = (clone $statsQuery())->where('poli_tujuan', $p->nama_poli)->count();
        }

        return view('pendaftaran.index', compact(
            'pasien', 'stats', 'countPerPoli', 'poli', 'status', 'search', 'polikliniks', 'tanggal'
        ));
    }

    /**
     * Search data pasien berdasarkan NIK atau No RM untuk Pasien Lama
     */
    public function searchPasien(Request $request): \Illuminate\Http\JsonResponse
    {
        $keyword = trim($request->query('nik', ''));

        if (!$keyword) {
            return response()->json(['found' => false, 'message' => 'Masukkan NIK atau Nomor RM.']);
        }

        // Cari dari tabel pasiens (master data)
        $pasien = Pasien::where('nik', $keyword)
            ->orWhere('no_rm', $keyword)
            ->first();

        if ($pasien) {
            return response()->json([
                'found' => true,
                'pasien' => [
                    'no_rm'         => $pasien->no_rm,
                    'nama_lengkap'  => $pasien->nama_lengkap,
                    'nik'           => $pasien->nik,
                    'tanggal_lahir' => $pasien->tanggal_lahir ? $pasien->tanggal_lahir->format('Y-m-d') : null,
                    'jenis_kelamin' => $pasien->jenis_kelamin,
                    'no_hp'         => $pasien->no_hp,
                    'alamat'        => $pasien->alamat,
                    'no_bpjs'       => $pasien->no_bpjs,
                ]
            ]);
        }

        return response()->json(['found' => false, 'message' => 'Data pasien dengan NIK/No. RM tersebut belum terdaftar.']);
    }

    /**
     * Simpan data pendaftaran pasien baru / lama
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap'    => 'required|string|max:150',
            'nik'             => [
                'nullable',
                'digits:16',
                function ($attribute, $value, $fail) use ($request) {
                    if (empty($value)) return;

                    $jenisKunjungan = $request->input('jenis_kunjungan');
                    $noRm = $request->input('no_rm');

                    $existingPasien = Pasien::where('nik', $value)->first();

                    if ($jenisKunjungan === 'Baru' && $existingPasien) {
                        $fail("NIK '{$value}' sudah terdaftar atas nama pasien {$existingPasien->nama_lengkap} (No. RM: {$existingPasien->no_rm}). Silakan beralih ke 'Pasien Lama (Cari NIK)' jika pasien ini sudah pernah terdaftar.");
                    } elseif ($jenisKunjungan === 'Lama' && $existingPasien && $noRm && $existingPasien->no_rm !== $noRm) {
                        $fail("NIK '{$value}' sudah terdaftar pada pasien lain ({$existingPasien->nama_lengkap} - No. RM: {$existingPasien->no_rm}).");
                    }
                },
            ],
            'no_bpjs'         => 'nullable|string|max:20',
            'tanggal_lahir'   => 'nullable|date',
            'jenis_kelamin'   => 'nullable|in:L,P',
            'no_hp'           => 'nullable|string|max:20',
            'alamat'          => 'nullable|string',
            'jenis_kunjungan' => 'required|in:Baru,Lama',
            'poli_tujuan'     => 'required|string|max:100',
            'keluhan_utama'   => 'nullable|string',
            'no_rm'           => 'nullable|string|max:50',
            'tanggal_kunjungan' => 'nullable|date',
            'waktu_berobat'   => 'nullable|date_format:H:i',
        ], [
            'nik.digits'            => 'NIK harus berjumlah 16 digit angka.',
            'nama_lengkap.required' => 'Nama lengkap pasien wajib diisi.',
            'poli_tujuan.required'   => 'Poli tujuan wajib dipilih.',
        ]);

        if ($validated['jenis_kunjungan'] === 'Lama') {
            // Pasien lama: cari di tabel pasiens
            $pasienRecord = null;
            if (!empty($validated['no_rm'])) {
                $pasienRecord = Pasien::where('no_rm', $validated['no_rm'])->first();
            }
            if (!$pasienRecord && !empty($validated['nik'])) {
                $pasienRecord = Pasien::where('nik', $validated['nik'])->first();
            }

            if ($pasienRecord) {
                $no_rm = $pasienRecord->no_rm;
                // Update data pasien jika ada perubahan
                $pasienRecord->update([
                    'nama_lengkap' => $validated['nama_lengkap'],
                    'nik'          => $validated['nik'] ?? $pasienRecord->nik,
                    'no_bpjs'      => $validated['no_bpjs'] ?? $pasienRecord->no_bpjs,
                    'tanggal_lahir'=> $validated['tanggal_lahir'] ?? $pasienRecord->tanggal_lahir,
                    'jenis_kelamin'=> $validated['jenis_kelamin'] ?? $pasienRecord->jenis_kelamin,
                    'no_hp'        => $validated['no_hp'] ?? $pasienRecord->no_hp,
                    'alamat'       => $validated['alamat'] ?? $pasienRecord->alamat,
                ]);
            } else {
                // Belum ada di DB, buat baru meski jenis_kunjungan = Lama
                $no_rm = Pasien::generateNoRm();
                Pasien::create([
                    'no_rm'         => $no_rm,
                    'nama_lengkap'  => $validated['nama_lengkap'],
                    'nik'           => $validated['nik'] ?? null,
                    'no_bpjs'       => $validated['no_bpjs'] ?? null,
                    'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                    'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                    'no_hp'         => $validated['no_hp'] ?? null,
                    'alamat'        => $validated['alamat'] ?? null,
                ]);
            }
        } else {
            // Pasien baru: buat entri di tabel pasiens
            $no_rm = Pasien::generateNoRm();
            Pasien::create([
                'no_rm'         => $no_rm,
                'nama_lengkap'  => $validated['nama_lengkap'],
                'nik'           => $validated['nik'] ?? null,
                'no_bpjs'       => $validated['no_bpjs'] ?? null,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                'no_hp'         => $validated['no_hp'] ?? null,
                'alamat'        => $validated['alamat'] ?? null,
            ]);
        }

        $no_antrian = PendaftaranPasien::generateNoAntrian($validated['poli_tujuan']);

        $pendaftaran = PendaftaranPasien::create([
            'no_rm'             => $no_rm,
            'no_antrian'        => $no_antrian,
            'jenis_kunjungan'   => $validated['jenis_kunjungan'],
            'poli_tujuan'       => $validated['poli_tujuan'],
            'keluhan_utama'     => $validated['keluhan_utama'] ?? null,
            'status_bpjs'       => !empty($validated['no_bpjs']) ? 'BPJS Aktif' : 'Non-BPJS (Umum)',
            'status_antrean'    => 'Menunggu',
            'tanggal_kunjungan' => $validated['tanggal_kunjungan'] ?? now()->toDateString(),
            'waktu_berobat'     => (!empty($validated['tanggal_kunjungan']) && !empty($validated['waktu_berobat']))
                ? $validated['tanggal_kunjungan'] . ' ' . $validated['waktu_berobat'] . ':00'
                : now()->format('Y-m-d H:i:s'),
        ]);

        return redirect()->route('pendaftaran.index')
            ->with('success', "Pasien {$validated['nama_lengkap']} ({$validated['jenis_kunjungan']}) berhasil didaftarkan. No Antrian: {$no_antrian}")
            ->with('new_antrian', $no_antrian);
    }

    /**
     * Update detail kunjungan/pendaftaran (Poli, Keluhan, dsb)
     */
    public function update(Request $request, PendaftaranPasien $pendaftaran): RedirectResponse
    {
        $validated = $request->validate([
            'jenis_kunjungan' => 'required|in:Baru,Lama',
            'poli_tujuan'     => 'required|string|max:100',
            'keluhan_utama'   => 'nullable|string',
        ]);

        $pendaftaran->update($validated);

        $nama = $pendaftaran->pasien?->nama_lengkap ?? $pendaftaran->no_rm;
        return back()->with('success', "Data kunjungan pasien {$nama} berhasil diperbarui.");
    }

    /**
     * Update status antrean pasien (Panggil, Selesai, dll)
     */
    public function updateStatus(Request $request, PendaftaranPasien $pendaftaran): RedirectResponse
    {
        $request->validate([
            'status_antrean' => 'required|in:Menunggu,Dipanggil,Selesai,UGD',
        ]);

        $pendaftaran->update(['status_antrean' => $request->status_antrean]);

        return back()->with('success', "Status antrean {$pendaftaran->no_antrian} diperbarui menjadi: {$request->status_antrean}");
    }

    /**
     * Hapus / Batalkan pendaftaran (kunjungan saja, master pasien tetap ada)
     */
    public function destroy(PendaftaranPasien $pendaftaran): RedirectResponse
    {
        $nama = $pendaftaran->pasien?->nama_lengkap ?? $pendaftaran->no_rm;
        $pendaftaran->delete();

        return redirect()->route('pendaftaran.index')
            ->with('success', "Pendaftaran kunjungan {$nama} berhasil dibatalkan. Data master pasien tetap tersimpan.");
    }
    /**
     * Export data pendaftaran pasien ke Excel
     */
    public function export(Request $request)
    {
        $tanggalMulai = $request->input('dari', now()->startOfMonth()->toDateString());
        $tanggalAkhir = $request->input('sampai', now()->toDateString());
        $poli         = $request->input('poli');
        $status       = $request->input('status');
        $search       = $request->input('search');

        $filename = 'Pendaftaran_Pasien_' . $tanggalMulai . '_sd_' . $tanggalAkhir . '.xlsx';

        return Excel::download(
            new PendaftaranExport($tanggalMulai, $tanggalAkhir, $poli, $status, $search),
            $filename
        );
    }
}
