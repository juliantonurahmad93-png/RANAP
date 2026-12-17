<?php

namespace App\Exports;

use App\Exports\Sheets\KunjunganSheetExport;
use App\Exports\Sheets\PendapatanSheetExport;
use App\Exports\Sheets\FarmasiSheetExport;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class LaporanExport implements Export, WithMultipleSheets
{
    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        $jenis = $this->data['jenis'] ?? 'kunjungan';

        $sheets = [];

        // Susun urutan sheet berdasarkan jenis yang aktif lebih dahulu
        if ($jenis === 'pendapatan') {
            $sheets[] = new PendapatanSheetExport($this->data);
            $sheets[] = new KunjunganSheetExport($this->data);
            $sheets[] = new FarmasiSheetExport($this->data);
        } elseif ($jenis === 'farmasi') {
            $sheets[] = new FarmasiSheetExport($this->data);
            $sheets[] = new KunjunganSheetExport($this->data);
            $sheets[] = new PendapatanSheetExport($this->data);
        } else {
            $sheets[] = new KunjunganSheetExport($this->data);
            $sheets[] = new PendapatanSheetExport($this->data);
            $sheets[] = new FarmasiSheetExport($this->data);
        }

        return $sheets;
    }
}
