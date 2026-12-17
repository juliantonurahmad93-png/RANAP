<?php

namespace App\Http\Controllers;

use App\Models\Kasir;
use App\Models\Obat;
use App\Models\PelayananPoliklinik;
use App\Models\Pembayaran;
use App\Models\PembayaranDetail;
use App\Models\PendaftaranPasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    /**
     * Tampilkan halaman utama Kasir & Pembayaran
     */
    public function index(Request $request)
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('pembayarans')) {
            try {
                \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            } catch (\Exception $e) {}
        }

        $search = $request->query('search');
        $statusFilter = $request->query('status', 'menunggu');

        // Query Pendaftaran Pasien untuk Kasir
        $queryPendaftaran = PendaftaranPasien::with('pasien')
            ->orderBy('created_at', 'desc');

        if ($statusFilter === 'menunggu') {
            $queryPendaftaran->whereIn('status_antrean', ['Menunggu', 'Dipanggil']);
        } elseif ($statusFilter === 'selesai') {
            $queryPendaftaran->where('status_antrean', 'Selesai');
        }

        if ($search) {
            $queryPendaftaran->where(function ($q) use ($search) {
                $q->where('no_antrian', 'like', "%{$search}%")
                  ->orWhere('no_rm', 'like', "%{$search}%")
                  ->orWhereHas('pasien', function ($qp) use ($search) {
                      $qp->where('nama_lengkap', 'like', "%{$search}%")
                         ->orWhere('nik', 'like', "%{$search}%");
                  });
            });
        }

        $pendaftarans = $queryPendaftaran->paginate(10)->withQueryString();

        // Data pendukung untuk Modal Kasir / Bayar
        $obats = Obat::orderBy('nama_obat', 'asc')->get();
        $polikliniks = PelayananPoliklinik::all();
        $jasaLayanans = class_exists(\App\Models\JasaLayanan::class) && \Illuminate\Support\Facades\Schema::hasTable('jasa_layanans')
            ? \App\Models\JasaLayanan::where('is_aktif', true)->orderBy('nama_layanan', 'asc')->get()
            : collect([]);

        // Riwayat Pembayaran Terakhir
        $riwayatPembayaran = Pembayaran::with('details')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Stats Kasir
        $today = now()->toDateString();
        $stats = [
            'total_transaksi' => Pembayaran::whereDate('created_at', $today)->count(),
            'total_omzet' => Pembayaran::whereDate('created_at', $today)->sum('total_bayar'),
            'pasien_menunggu' => PendaftaranPasien::whereIn('status_antrean', ['Menunggu', 'Dipanggil'])->count(),
            'pasien_selesai' => PendaftaranPasien::where('status_antrean', 'Selesai')->count(),
        ];

        return view('kasir.index', compact(
            'pendaftarans',
            'obats',
            'polikliniks',
            'jasaLayanans',
            'riwayatPembayaran',
            'stats',
            'search',
            'statusFilter'
        ));
    }

    /**
     * Process & Store Pembayaran (Bayar Kasir)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pendaftaran_pasien_id' => 'required|exists:pendaftaran_pasien,id',
            'metode_pembayaran' => 'required|string',
            'tarif_poli' => 'nullable|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0',
            'jumlah_dibayar' => 'required|numeric|min:0',
            'catatan'       => 'nullable|string',
            'waktu_keluar'  => 'nullable|date_format:H:i',
            'tanggal_keluar'=> 'nullable|date',
            // Arrays for medicines
            'obats' => 'nullable|array',
            'obats.*.id' => 'nullable|exists:obats,id',
            'obats.*.jumlah' => 'nullable|integer|min:1',
            'obats.*.harga' => 'nullable|numeric|min:0',
            // Arrays for custom services
            'layanan' => 'nullable|array',
            'layanan.*.nama' => 'nullable|string',
            'layanan.*.jumlah' => 'nullable|integer|min:1',
            'layanan.*.harga' => 'nullable|numeric|min:0',
        ]);

        $pendaftaran = PendaftaranPasien::with('pasien')->findOrFail($validated['pendaftaran_pasien_id']);

        DB::beginTransaction();
        try {
            $totalPoli = intval($validated['tarif_poli'] ?? 0);
            $totalObat = 0;
            $totalLayanan = 0;
            $detailsToInsert = [];

            // 1. Details Poli
            if ($totalPoli > 0) {
                $detailsToInsert[] = [
                    'jenis_item' => 'poli',
                    'nama_item' => 'Jasa Layanan Poli ' . $pendaftaran->poli_tujuan,
                    'harga' => $totalPoli,
                    'jumlah' => 1,
                    'subtotal' => $totalPoli,
                ];
            }

            // 2. Details Obat
            if (!empty($validated['obats'])) {
                foreach ($validated['obats'] as $itemObat) {
                    if (!empty($itemObat['id']) && !empty($itemObat['jumlah'])) {
                        $obatModel = Obat::find($itemObat['id']);
                        if ($obatModel) {
                            $qty = intval($itemObat['jumlah']);
                            $harga = intval($itemObat['harga'] ?? $obatModel->harga);
                            $subtotalObat = $harga * $qty;
                            $totalObat += $subtotalObat;

                            $detailsToInsert[] = [
                                'jenis_item' => 'obat',
                                'nama_item' => $obatModel->nama_obat . ' (' . $obatModel->satuan . ')',
                                'harga' => $harga,
                                'jumlah' => $qty,
                                'subtotal' => $subtotalObat,
                            ];

                            // Potong stok obat bila tersedia
                            if ($obatModel->stok >= $qty) {
                                $obatModel->decrement('stok', $qty);
                            }
                        }
                    }
                }
            }

            // 3. Details Layanan Tambahan
            if (!empty($validated['layanan'])) {
                foreach ($validated['layanan'] as $itemLayanan) {
                    if (!empty($itemLayanan['nama']) && !empty($itemLayanan['harga'])) {
                        $qty = intval($itemLayanan['jumlah'] ?? 1);
                        $harga = intval($itemLayanan['harga']);
                        $subtotalLayanan = $harga * $qty;
                        $totalLayanan += $subtotalLayanan;

                        $detailsToInsert[] = [
                            'jenis_item' => 'layanan_tambahan',
                            'nama_item' => trim($itemLayanan['nama']),
                            'harga' => $harga,
                            'jumlah' => $qty,
                            'subtotal' => $subtotalLayanan,
                        ];
                    }
                }
            }

            $subtotal = $totalPoli + $totalObat + $totalLayanan;
            $diskon = intval($validated['diskon'] ?? 0);
            $totalBayar = max(0, $subtotal - $diskon);

            // Jika metode BPJS / Gratis, jumlah dibayar disesuaikan
            $jumlahDibayar = intval($validated['jumlah_dibayar']);
            if ($validated['metode_pembayaran'] === 'BPJS / Gratis') {
                $totalBayar = 0;
                $jumlahDibayar = 0;
                $kembalian = 0;
            } else {
                $kembalian = max(0, $jumlahDibayar - $totalBayar);
            }

            // Simpan data Pembayaran
            $pembayaran = Pembayaran::create([
                'no_nota' => Pembayaran::generateNoNota(),
                'pendaftaran_pasien_id' => $pendaftaran->id,
                'no_rm' => $pendaftaran->no_rm,
                'nama_pasien' => $pendaftaran->nama_lengkap ?? 'Pasien Umum',
                'total_poli' => $totalPoli,
                'total_obat' => $totalObat,
                'total_layanan_tambahan' => $totalLayanan,
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'total_bayar' => $totalBayar,
                'jumlah_dibayar' => $jumlahDibayar,
                'kembalian' => $kembalian,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'status_pembayaran' => 'Lunas',
                'kasir_name'    => auth()->user()->name ?? 'Kasir Puskesmas',
                'catatan'       => $validated['catatan'] ?? null,
                'waktu_keluar'  => (!empty($validated['tanggal_keluar']) && !empty($validated['waktu_keluar']))
                    ? $validated['tanggal_keluar'] . ' ' . $validated['waktu_keluar'] . ':00'
                    : now()->format('Y-m-d H:i:s'),
            ]);

            // Simpan Rincian Details
            foreach ($detailsToInsert as $detail) {
                $pembayaran->details()->create($detail);
            }

            // CRITICAL STEP: Update status antrean pendaftaran pasien menjadi "Selesai"
            $pendaftaran->update([
                'status_antrean' => 'Selesai',
            ]);

            DB::commit();

            return redirect()->route('kasir.index')
                ->with('success', "Pembayaran untuk {$pendaftaran->nama_lengkap} (Nota: {$pembayaran->no_nota}) BERHASIL disimpan! Status pasien kini 'Selesai'.")
                ->with('show_nota_id', $pembayaran->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan Cetak Nota Pembayaran
     */
    public function nota($id)
    {
        $pembayaran = Pembayaran::with(['details', 'pendaftaran.pasien'])->findOrFail($id);
        return view('kasir.nota', compact('pembayaran'));
    }
}
