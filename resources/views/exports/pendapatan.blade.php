<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <table>
        <tr>
            <td colspan="7" style="font-size: 16px; font-weight: bold; text-align: center;">LAPORAN PENDAPATAN KASIR - PUSDIG</td>
        </tr>
        <tr>
            <td colspan="7" style="font-size: 12px; text-align: center;">Periode: {{ $periodeLabel }}</td>
        </tr>
        <tr><td></td></tr>

        <!-- Ringkasan KPI -->
        <tr style="background-color: #00685f; color: #ffffff; font-weight: bold;">
            <th colspan="2" style="background-color: #00685f; color: #ffffff;">Ringkasan Pendapatan</th>
            <th colspan="5" style="background-color: #00685f; color: #ffffff;">Jumlah / Nominal</th>
        </tr>
        <tr>
            <td colspan="2">Total Transaksi Selesai</td>
            <td colspan="5" style="font-weight: bold;">{{ (int) $totalTransaksi }} Transaksi</td>
        </tr>
        <tr>
            <td colspan="2">Total Pendapatan Kasir</td>
            <td colspan="5" style="font-weight: bold; color: #00685f; text-align: right; vnd.ms-excel.numberformat:#,##0">{{ (float) $totalPendapatan }}</td>
        </tr>
        <tr><td></td></tr>

        <!-- Detail Pendapatan Harian -->
        <tr style="background-color: #008378; color: #ffffff; font-weight: bold;">
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">No</th>
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">Tanggal</th>
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">Total Transaksi</th>
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">Pendapatan Poli (Rp)</th>
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">Pendapatan Obat (Rp)</th>
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">Layanan Tambahan (Rp)</th>
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">Total Pendapatan (Rp)</th>
        </tr>
        @foreach($pendapatanHarian as $index => $item)
        <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
            <td style="text-align: right;">{{ (int) $item->total_transaksi }}</td>
            <td style="text-align: right; vnd.ms-excel.numberformat:#,##0">{{ (float) $item->pendapatan_poli }}</td>
            <td style="text-align: right; vnd.ms-excel.numberformat:#,##0">{{ (float) $item->pendapatan_obat }}</td>
            <td style="text-align: right; vnd.ms-excel.numberformat:#,##0">{{ (float) $item->pendapatan_layanan }}</td>
            <td style="text-align: right; font-weight: bold; vnd.ms-excel.numberformat:#,##0">{{ (float) $item->total_pendapatan }}</td>
        </tr>
        @endforeach
        <tr style="font-weight: bold; background-color: #f2f3ff;">
            <td colspan="2" style="text-align: center;">TOTAL</td>
            <td style="text-align: right;">{{ (int) $totalTransaksi }}</td>
            <td style="text-align: right; vnd.ms-excel.numberformat:#,##0">{{ (float) $pendapatanHarian->sum('pendapatan_poli') }}</td>
            <td style="text-align: right; vnd.ms-excel.numberformat:#,##0">{{ (float) $pendapatanHarian->sum('pendapatan_obat') }}</td>
            <td style="text-align: right; vnd.ms-excel.numberformat:#,##0">{{ (float) $pendapatanHarian->sum('pendapatan_layanan') }}</td>
            <td style="text-align: right; vnd.ms-excel.numberformat:#,##0">{{ (float) $totalPendapatan }}</td>
        </tr>
        <tr><td></td></tr>

        <!-- Rincian & Keterangan Layanan Tambahan -->
        <tr style="background-color: #00685f; color: #ffffff; font-weight: bold;">
            <th colspan="7" style="background-color: #00685f; color: #ffffff;">RINCIAN DAN KETERANGAN LAYANAN TAMBAHAN</th>
        </tr>
        <tr style="background-color: #008378; color: #ffffff; font-weight: bold;">
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">No</th>
            <th colspan="3" style="background-color: #008378; color: #ffffff; font-weight: bold;">Nama Layanan / Tindakan Tambahan</th>
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">Frekuensi Penggunaan</th>
            <th colspan="2" style="background-color: #008378; color: #ffffff; font-weight: bold;">Total Nilai Pendapatan (Rp)</th>
        </tr>
        @forelse($layananTambahanDetail as $index => $lt)
        <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td colspan="3">{{ $lt->nama_item }}</td>
            <td style="text-align: right;">{{ (int) $lt->total_kali }} Kali</td>
            <td colspan="2" style="text-align: right; font-weight: bold; vnd.ms-excel.numberformat:#,##0">{{ (float) $lt->total_nilai }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="7" style="text-align: center; color: #888888;">Belum ada tindakan/layanan tambahan pada periode ini</td>
        </tr>
        @endforelse
        @if($layananTambahanDetail->count() > 0)
        <tr style="font-weight: bold; background-color: #f2f3ff;">
            <td colspan="4" style="text-align: center;">TOTAL LAYANAN TAMBAHAN</td>
            <td style="text-align: right;">{{ (int) $layananTambahanDetail->sum('total_kali') }} Kali</td>
            <td colspan="2" style="text-align: right; vnd.ms-excel.numberformat:#,##0">{{ (float) $layananTambahanDetail->sum('total_nilai') }}</td>
        </tr>
        @endif
        <tr><td></td></tr>

        <!-- Metode Pembayaran -->
        <tr style="background-color: #008378; color: #ffffff; font-weight: bold;">
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">No</th>
            <th colspan="3" style="background-color: #008378; color: #ffffff; font-weight: bold;">Metode Pembayaran</th>
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">Jumlah Transaksi</th>
            <th colspan="2" style="background-color: #008378; color: #ffffff; font-weight: bold;">Total Pendapatan (Rp)</th>
        </tr>
        @foreach($pendapatanPerMetode as $index => $metode)
        <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td colspan="3">{{ strtoupper($metode->metode_pembayaran ?: 'Tunai') }}</td>
            <td style="text-align: right;">{{ (int) $metode->jumlah }}</td>
            <td colspan="2" style="text-align: right; font-weight: bold; vnd.ms-excel.numberformat:#,##0">{{ (float) $metode->total }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
