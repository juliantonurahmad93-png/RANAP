<?php

namespace App\Http\Controllers;

use App\Models\PendaftaranPasien;
use App\Models\Pembayaran;
use App\Models\Obat;
use App\Models\JasaLayanan;
use App\Exports\LaporanExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    /**
     * Halaman utama Laporan
     */
    public function index(Request $request)
    {
        $data = $this->getLaporanData($request);
        return view('laporan.index', $data);
    }

    /**
     * Export laporan ke format Excel (.xlsx)
     */
    public function export(Request $request)
    {
        $data = $this->getLaporanData($request);
        
        $mode = $data['mode'];
        $filename = 'Laporan_PUSDIG_';

        if ($mode === 'rentang') {
            $filename .= $data['bulanDari'] . '_sd_' . $data['bulanSampai'] . '.xlsx';
        } else {
            $filename .= $data['bulan'] . '.xlsx';
        }

        return Excel::download(new LaporanExport($data), $filename);
    }

    /**
     * Helper untu mengambil data laporan berdasarkan request
     */
    private function getLaporanData(Request $request): array
    {
        $jenis     = $request->input('jenis', 'kunjungan');
        $mode      = $request->input('mode', 'bulanan'); // 'bulanan' | 'rentang'

        // ── Mode bulanan (default) ──────────────────────────────
        $bulan     = $request->input('bulan', now()->format('Y-m'));
        [$year, $month] = explode('-', $bulan);
        $dateFrom  = Carbon::create($year, $month, 1)->startOfMonth();
        $dateTo    = Carbon::create($year, $month, 1)->endOfMonth();

        // ── Mode rentang ────────────────────────────────────────
        $bulanDari   = $request->input('bulan_dari',   now()->startOfYear()->format('Y-m'));
        $bulanSampai = $request->input('bulan_sampai', now()->format('Y-m'));

        if ($mode === 'rentang') {
            [$yd, $md] = explode('-', $bulanDari);
            [$ys, $ms] = explode('-', $bulanSampai);
            $dateFrom  = Carbon::create($yd, $md, 1)->startOfMonth();
            $dateTo    = Carbon::create($ys, $ms, 1)->endOfMonth();
        }

        $periodeLabel = $dateFrom->isSameMonth($dateTo)
            ? $dateFrom->translatedFormat('F Y')
            : $dateFrom->translatedFormat('F Y') . ' – ' . $dateTo->translatedFormat('F Y');

        /* =====================================================
         *  LAPORAN KUNJUNGAN PASIEN
         * ===================================================== */
        $kunjunganHarian = PendaftaranPasien::selectRaw(
                'tanggal_kunjungan,
                 COUNT(*) as total,
                 SUM(CASE WHEN jenis_kunjungan = "Baru" THEN 1 ELSE 0 END) as baru,
                 SUM(CASE WHEN jenis_kunjungan = "Lama" THEN 1 ELSE 0 END) as lama,
                 SUM(CASE WHEN status_bpjs IN ("BPJS Aktif", "BPJS Belum Sinkron") THEN 1 ELSE 0 END) as bpjs,
                 SUM(CASE WHEN status_bpjs = "Non-BPJS (Umum)" THEN 1 ELSE 0 END) as umum'
            )
            ->whereBetween('tanggal_kunjungan', [$dateFrom->toDateString(), $dateTo->toDateString()])
            ->groupBy('tanggal_kunjungan')
            ->orderBy('tanggal_kunjungan')
            ->get();

        $kunjunganPerPoli = PendaftaranPasien::selectRaw('poli_tujuan, COUNT(*) as total')
            ->whereBetween('tanggal_kunjungan', [$dateFrom->toDateString(), $dateTo->toDateString()])
            ->groupBy('poli_tujuan')
            ->orderByDesc('total')
            ->get();

        $totalKunjungan = $kunjunganHarian->sum('total');
        $totalBaru      = $kunjunganHarian->sum('baru');
        $totalLama      = $kunjunganHarian->sum('lama');
        $totalBpjs      = $kunjunganHarian->sum('bpjs');
        $totalUmum      = $kunjunganHarian->sum('umum');

        /* =====================================================
         *  LAPORAN PENDAPATAN KASIR
         * ===================================================== */
        $pendapatanHarian = Pembayaran::selectRaw(
                'DATE(created_at) as tanggal,
                 COUNT(*) as total_transaksi,
                 SUM(total_bayar) as total_pendapatan,
                 SUM(total_poli) as pendapatan_poli,
                 SUM(total_obat) as pendapatan_obat,
                 SUM(total_layanan_tambahan) as pendapatan_layanan'
            )
            ->whereBetween('created_at', [$dateFrom->startOfDay(), $dateTo->endOfDay()])
            ->groupByRaw('DATE(created_at)')
            ->orderByRaw('DATE(created_at)')
            ->get();

        $pendapatanPerMetode = Pembayaran::selectRaw('metode_pembayaran, COUNT(*) as jumlah, SUM(total_bayar) as total')
            ->whereBetween('created_at', [$dateFrom->startOfDay(), $dateTo->endOfDay()])
            ->groupBy('metode_pembayaran')
            ->orderByDesc('total')
            ->get();

        $layananTambahanDetail = DB::table('pembayaran_details')
            ->join('pembayarans', 'pembayaran_details.pembayaran_id', '=', 'pembayarans.id')
            ->selectRaw('pembayaran_details.nama_item, SUM(pembayaran_details.jumlah) as total_kali, SUM(pembayaran_details.subtotal) as total_nilai')
            ->whereIn('pembayaran_details.jenis_item', ['layanan', 'layanan_tambahan'])
            ->whereBetween('pembayarans.created_at', [$dateFrom->startOfDay(), $dateTo->endOfDay()])
            ->groupBy('pembayaran_details.nama_item')
            ->orderByDesc('total_nilai')
            ->get();

        $totalPendapatan = $pendapatanHarian->sum('total_pendapatan');
        $totalTransaksi  = $pendapatanHarian->sum('total_transaksi');

        /* =====================================================
         *  LAPORAN FARMASI / OBAT
         * ===================================================== */
        $obatStokRendah = Obat::where('stok', '<=', 10)
            ->orderBy('stok')
            ->take(15)
            ->get();

        $obatTerlaris = DB::table('pembayaran_details')
            ->join('pembayarans', 'pembayaran_details.pembayaran_id', '=', 'pembayarans.id')
            ->selectRaw('pembayaran_details.nama_item, SUM(pembayaran_details.jumlah) as total_terjual, SUM(pembayaran_details.subtotal) as total_nilai')
            ->where('pembayaran_details.jenis_item', 'obat')
            ->whereBetween('pembayarans.created_at', [$dateFrom->startOfDay(), $dateTo->endOfDay()])
            ->groupBy('pembayaran_details.nama_item')
            ->orderByDesc('total_terjual')
            ->take(10)
            ->get();

        /* =====================================================
         *  LAPORAN JASA & LAYANAN
         * ===================================================== */
        $jasaTerpopuler = DB::table('pembayaran_details')
            ->join('pembayarans', 'pembayaran_details.pembayaran_id', '=', 'pembayarans.id')
            ->selectRaw('pembayaran_details.nama_item, SUM(pembayaran_details.jumlah) as total_kali, SUM(pembayaran_details.subtotal) as total_nilai')
            ->whereIn('pembayaran_details.jenis_item', ['layanan', 'layanan_tambahan', 'jasa_layanan'])
            ->whereBetween('pembayarans.created_at', [$dateFrom->startOfDay(), $dateTo->endOfDay()])
            ->groupBy('pembayaran_details.nama_item')
            ->orderByDesc('total_kali')
            ->take(10)
            ->get();

        $masterJasa         = JasaLayanan::orderBy('nama_layanan')->get();
        $totalJasa          = JasaLayanan::count();
        $totalJasaAktif     = JasaLayanan::where('is_aktif', true)->count();
        $totalPemakaianJasa = $jasaTerpopuler->sum('total_kali');
        $pendapatanJasa     = $jasaTerpopuler->sum('total_nilai');

        /* =====================================================
         *  GROWTH: periode sebelumnya dengan durasi yang sama
         * ===================================================== */
        $durationDays    = $dateFrom->diffInDays($dateTo) + 1;
        $prevDateTo      = $dateFrom->copy()->subDay();
        $prevDateFrom    = $prevDateTo->copy()->subDays($durationDays - 1);

        $kunjunganPrev   = PendaftaranPasien::whereBetween('tanggal_kunjungan', [$prevDateFrom->toDateString(), $prevDateTo->toDateString()])->count();
        $pendapatanPrev  = Pembayaran::whereBetween('created_at', [$prevDateFrom->startOfDay(), $prevDateTo->endOfDay()])->sum('total_bayar');

        $growthKunjungan  = $kunjunganPrev  > 0 ? round((($totalKunjungan - $kunjunganPrev)  / $kunjunganPrev)  * 100, 1) : 0;
        $growthPendapatan = $pendapatanPrev  > 0 ? round((($totalPendapatan - $pendapatanPrev) / $pendapatanPrev) * 100, 1) : 0;

        return compact(
            'jenis', 'mode',
            'bulan', 'bulanDari', 'bulanSampai',
            'periodeLabel',
            'kunjunganHarian', 'kunjunganPerPoli',
            'totalKunjungan', 'totalBaru', 'totalLama', 'totalBpjs', 'totalUmum',
            'pendapatanHarian', 'pendapatanPerMetode', 'layananTambahanDetail',
            'totalPendapatan', 'totalTransaksi',
            'obatStokRendah', 'obatTerlaris',
            'jasaTerpopuler', 'masterJasa',
            'totalJasa', 'totalJasaAktif', 'totalPemakaianJasa', 'pendapatanJasa',
            'growthKunjungan', 'growthPendapatan'
        );
    }
}
