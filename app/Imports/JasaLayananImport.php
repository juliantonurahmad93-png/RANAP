<?php

namespace App\Imports;

use App\Models\JasaLayanan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class JasaLayananImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    private int $importedCount = 0;

    public function model(array $row): ?JasaLayanan
    {
        // Skip baris kosong
        if (empty($row['nama_layanan'])) {
            return null;
        }

        $kode = $row['kode_layanan'] ?? null;
        if (empty($kode)) {
            $kode = JasaLayanan::generateKodeLayanan();
        }

        $tarif    = (float) str_replace(['.', ','], ['', '.'], $row['tarif'] ?? 0);
        $satuan   = $row['satuan']     ?? 'Per Tindakan';
        $ket      = $row['keterangan'] ?? null;
        $isAktif  = isset($row['status']) ? (strtolower($row['status']) !== 'nonaktif') : true;

        // Cek apakah kode sudah ada → update
        $existing = JasaLayanan::where('kode_layanan', $kode)->first();
        if ($existing) {
            $existing->update([
                'nama_layanan' => $row['nama_layanan'],
                'tarif'        => $tarif,
                'satuan'       => $satuan,
                'keterangan'   => $ket,
                'is_aktif'     => $isAktif,
            ]);
            $this->importedCount++;
            return null;
        }

        $this->importedCount++;
        return new JasaLayanan([
            'kode_layanan' => $kode,
            'nama_layanan' => $row['nama_layanan'],
            'tarif'        => $tarif,
            'satuan'       => $satuan,
            'keterangan'   => $ket,
            'is_aktif'     => $isAktif,
        ]);
    }

    public function getImportedCount(): int
    {
        return $this->importedCount;
    }
}
