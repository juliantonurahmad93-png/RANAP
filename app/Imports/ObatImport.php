<?php

namespace App\Imports;

use App\Models\Obat;
use App\Models\KategoriObat;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class ObatImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    private int $importedCount = 0;

    public function model(array $row): ?Obat
    {
        // Skip baris kosong
        if (empty($row['nama_obat'])) {
            return null;
        }

        $kodeObat = $row['kode_obat'] ?? null;

        // Jika tidak ada kode, generate otomatis
        if (empty($kodeObat)) {
            $last = Obat::orderBy('id', 'desc')->first();
            $num  = $last ? ((int) substr($last->kode_obat, -4)) + 1 : 1;
            $kodeObat = 'OBT-' . str_pad($num, 4, '0', STR_PAD_LEFT);
        }

        // Cek apakah kode sudah ada → update
        $existing = Obat::where('kode_obat', $kodeObat)->first();
        if ($existing) {
            $existing->update([
                'nama_obat'   => $row['nama_obat'],
                'kategori'    => $row['kategori']   ?? 'Umum',
                'satuan'      => $row['satuan']      ?? 'Tablet',
                'harga'       => (float) str_replace(['.', ','], ['', '.'], $row['harga'] ?? 0),
                'stok'        => (int)   ($row['stok'] ?? 0),
                'keterangan'  => $row['keterangan'] ?? null,
            ]);
            $this->importedCount++;
            return null;
        }

        $this->importedCount++;
        return new Obat([
            'kode_obat'  => $kodeObat,
            'nama_obat'  => $row['nama_obat'],
            'kategori'   => $row['kategori']  ?? 'Umum',
            'satuan'     => $row['satuan']     ?? 'Tablet',
            'harga'      => (float) str_replace(['.', ','], ['', '.'], $row['harga'] ?? 0),
            'stok'       => (int)   ($row['stok'] ?? 0),
            'keterangan' => $row['keterangan'] ?? null,
        ]);
    }

    public function getImportedCount(): int
    {
        return $this->importedCount;
    }
}
