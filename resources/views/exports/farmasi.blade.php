<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <table>
        <tr>
            <td colspan="6" style="font-size: 16px; font-weight: bold; text-align: center;">LAPORAN FARMASI DAN OBAT - PUSDIG</td>
        </tr>
        <tr>
            <td colspan="6" style="font-size: 12px; text-align: center;">Periode: {{ $periodeLabel }}</td>
        </tr>
        <tr><td></td></tr>

        <!-- Top 10 Obat Terlaris -->
        <tr style="background-color: #00685f; color: #ffffff; font-weight: bold;">
            <th colspan="6" style="background-color: #00685f; color: #ffffff;">TOP 10 OBAT TERLARIS (TERBANYAK KELUAR)</th>
        </tr>
        <tr style="background-color: #008378; color: #ffffff; font-weight: bold;">
            <th style="background-color: #008378; color: #ffffff;">No</th>
            <th colspan="3" style="background-color: #008378; color: #ffffff;">Nama Obat</th>
            <th style="background-color: #008378; color: #ffffff;">Total Terjual (Qty)</th>
            <th style="background-color: #008378; color: #ffffff;">Total Nilai Penjualan (Rp)</th>
        </tr>
        @forelse($obatTerlaris as $index => $item)
        <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td colspan="3">{{ $item->nama_item }}</td>
            <td style="text-align: right; font-weight: bold;">{{ (int) $item->total_terjual }}</td>
            <td style="text-align: right; vnd.ms-excel.numberformat:#,##0">{{ (float) $item->total_nilai }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align: center; color: #888888;">Belum ada penjualan obat pada periode ini</td>
        </tr>
        @endforelse
        <tr><td></td></tr>

        <!-- Peringatan Stok Obat Rendah -->
        <tr style="background-color: #ba1a1a; color: #ffffff; font-weight: bold;">
            <th colspan="6" style="background-color: #ba1a1a; color: #ffffff;">PERINGATAN STOK OBAT MENIPIS (STOK &lt;= 10)</th>
        </tr>
        <tr style="background-color: #d93838; color: #ffffff; font-weight: bold;">
            <th style="background-color: #d93838; color: #ffffff;">No</th>
            <th style="background-color: #d93838; color: #ffffff;">Kode Obat</th>
            <th style="background-color: #d93838; color: #ffffff;">Nama Obat</th>
            <th style="background-color: #d93838; color: #ffffff;">Kategori</th>
            <th style="background-color: #d93838; color: #ffffff;">Sisa Stok</th>
            <th style="background-color: #d93838; color: #ffffff;">Harga Jual (Rp)</th>
        </tr>
        @forelse($obatStokRendah as $index => $obat)
        <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td>{{ $obat->kode_obat }}</td>
            <td>{{ $obat->nama_obat }}</td>
            <td>{{ $obat->kategori ? $obat->kategori->nama : ($obat->kategori_obat ?: '-') }}</td>
            <td style="text-align: right; font-weight: bold; color: #ba1a1a;">{{ (int) $obat->stok }} {{ $obat->satuan }}</td>
            <td style="text-align: right; vnd.ms-excel.numberformat:#,##0">{{ (float) $obat->harga_jual }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align: center; color: #888888;">Semua stok obat dalam kondisi aman (&gt; 10)</td>
        </tr>
        @endforelse
    </table>
</body>
</html>
