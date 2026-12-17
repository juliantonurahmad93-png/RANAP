<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <table>
        <tr>
            <td colspan="7" style="font-size: 16px; font-weight: bold; text-align: center;">LAPORAN KUNJUNGAN PASIEN - PUSDIG</td>
        </tr>
        <tr>
            <td colspan="7" style="font-size: 12px; text-align: center;">Periode: {{ $periodeLabel }}</td>
        </tr>
        <tr><td></td></tr>

        <!-- Ringkasan KPI -->
        <tr style="background-color: #00685f; color: #ffffff; font-weight: bold;">
            <th colspan="2" style="background-color: #00685f; color: #ffffff;">Ringkasan KPI</th>
            <th colspan="5" style="background-color: #00685f; color: #ffffff;">Jumlah</th>
        </tr>
        <tr>
            <td colspan="2">Total Kunjungan Pasien</td>
            <td colspan="5" style="font-weight: bold;">{{ number_format($totalKunjungan) }}</td>
        </tr>
        <tr>
            <td colspan="2">Pasien Baru</td>
            <td colspan="5">{{ number_format($totalBaru) }} ({{ $totalKunjungan > 0 ? round(($totalBaru / $totalKunjungan) * 100, 1) : 0 }}%)</td>
        </tr>
        <tr>
            <td colspan="2">Pasien Lama</td>
            <td colspan="5">{{ number_format($totalLama) }} ({{ $totalKunjungan > 0 ? round(($totalLama / $totalKunjungan) * 100, 1) : 0 }}%)</td>
        </tr>
        <tr>
            <td colspan="2">Pasien BPJS (Aktif / Belum Sinkron)</td>
            <td colspan="5">{{ number_format($totalBpjs) }} ({{ $totalKunjungan > 0 ? round(($totalBpjs / $totalKunjungan) * 100, 1) : 0 }}%)</td>
        </tr>
        <tr>
            <td colspan="2">Pasien Non-BPJS (Umum)</td>
            <td colspan="5">{{ number_format($totalUmum) }} ({{ $totalKunjungan > 0 ? round(($totalUmum / $totalKunjungan) * 100, 1) : 0 }}%)</td>
        </tr>
        <tr><td></td></tr>

        <!-- Tabel Detail Harian -->
        <tr style="background-color: #008378; color: #ffffff; font-weight: bold;">
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">No</th>
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">Tanggal Kunjungan</th>
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">Pasien Baru</th>
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">Pasien Lama</th>
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">BPJS</th>
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">Non-BPJS (Umum)</th>
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">Total Kunjungan</th>
        </tr>
        @foreach($kunjunganHarian as $index => $item)
        <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td>{{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->translatedFormat('d F Y') }}</td>
            <td style="text-align: right;">{{ $item->baru }}</td>
            <td style="text-align: right;">{{ $item->lama }}</td>
            <td style="text-align: right;">{{ $item->bpjs }}</td>
            <td style="text-align: right;">{{ $item->umum }}</td>
            <td style="text-align: right; font-weight: bold;">{{ $item->total }}</td>
        </tr>
        @endforeach
        <tr style="font-weight: bold; background-color: #f2f3ff;">
            <td colspan="2" style="text-align: center;">TOTAL</td>
            <td style="text-align: right;">{{ $totalBaru }}</td>
            <td style="text-align: right;">{{ $totalLama }}</td>
            <td style="text-align: right;">{{ $totalBpjs }}</td>
            <td style="text-align: right;">{{ $totalUmum }}</td>
            <td style="text-align: right;">{{ $totalKunjungan }}</td>
        </tr>
        <tr><td></td></tr>

        <!-- Distribusi Poli -->
        <tr style="background-color: #008378; color: #ffffff; font-weight: bold;">
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">No</th>
            <th colspan="3" style="background-color: #008378; color: #ffffff; font-weight: bold;">Poliklinik / Layanan</th>
            <th colspan="2" style="background-color: #008378; color: #ffffff; font-weight: bold;">Jumlah Kunjungan</th>
            <th style="background-color: #008378; color: #ffffff; font-weight: bold;">Persentase</th>
        </tr>
        @foreach($kunjunganPerPoli as $index => $poli)
        <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td colspan="3">{{ $poli->poli_tujuan ?: 'Umum' }}</td>
            <td colspan="2" style="text-align: right;">{{ $poli->total }}</td>
            <td style="text-align: right;">{{ $totalKunjungan > 0 ? round(($poli->total / $totalKunjungan) * 100, 1) : 0 }}%</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
