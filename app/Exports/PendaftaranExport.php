<?php

namespace App\Exports;

use App\Models\PendaftaranPasien;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class PendaftaranExport implements FromCollection, WithHeadings, WithStyles, WithTitle, ShouldAutoSize
{
    protected string $tanggalMulai;
    protected string $tanggalAkhir;
    protected ?string $poli;
    protected ?string $status;
    protected ?string $search;

    public function __construct(
        string $tanggalMulai,
        string $tanggalAkhir,
        ?string $poli = null,
        ?string $status = null,
        ?string $search = null
    ) {
        $this->tanggalMulai = $tanggalMulai;
        $this->tanggalAkhir = $tanggalAkhir;
        $this->poli         = $poli;
        $this->status       = $status;
        $this->search       = $search;
    }

    public function title(): string
    {
        return 'Data Pendaftaran';
    }

    public function collection(): Collection
    {
        $query = PendaftaranPasien::with('pasien')
            ->whereBetween('tanggal_kunjungan', [$this->tanggalMulai, $this->tanggalAkhir])
            ->orderBy('tanggal_kunjungan', 'desc')
            ->orderBy('no_antrian', 'asc');

        if ($this->poli && $this->poli !== 'semua') {
            $query->where('poli_tujuan', $this->poli);
        }

        if ($this->status && $this->status !== 'semua') {
            $query->where('status_antrean', $this->status);
        }

        if ($this->search) {
            $s = $this->search;
            $query->where(function ($q) use ($s) {
                $q->where('no_antrian', 'like', "%{$s}%")
                  ->orWhere('no_rm', 'like', "%{$s}%")
                  ->orWhereHas('pasien', function ($qp) use ($s) {
                      $qp->where('nama_lengkap', 'like', "%{$s}%")
                         ->orWhere('nik', 'like', "%{$s}%");
                  });
            });
        }

        $rows = $query->get();
        $no   = 0;

        return $rows->map(function ($row) use (&$no) {
            $no++;
            $pasien = $row->pasien;

            return [
                $no,
                $row->no_antrian,
                $row->no_rm,
                $pasien?->nama_lengkap ?? '-',
                $pasien?->nik ?? '-',
                $pasien?->no_bpjs ?? '-',
                $pasien?->jenis_kelamin === 'L' ? 'Laki-laki' : ($pasien?->jenis_kelamin === 'P' ? 'Perempuan' : '-'),
                $pasien?->tanggal_lahir ? $pasien->tanggal_lahir->format('d/m/Y') : '-',
                $pasien?->no_hp ?? '-',
                $pasien?->alamat ?? '-',
                $row->jenis_kunjungan,
                $row->poli_tujuan,
                $row->keluhan_utama ?? '-',
                $row->status_bpjs,
                $row->status_antrean,
                $row->tanggal_kunjungan ? $row->tanggal_kunjungan->format('d/m/Y') : '-',
                $row->waktu_berobat ? $row->waktu_berobat->format('d/m/Y H:i') : '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'No. Antrean',
            'No. RM',
            'Nama Lengkap',
            'NIK',
            'No. BPJS',
            'Jenis Kelamin',
            'Tanggal Lahir',
            'No. HP',
            'Alamat',
            'Jenis Kunjungan',
            'Poli Tujuan',
            'Keluhan Utama',
            'Status BPJS',
            'Status Antrean',
            'Tanggal Kunjungan',
            'Waktu Masuk',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        // Header row
        $sheet->getStyle('A1:Q1')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '00685F']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '004D45']]],
        ]);

        // Freeze header
        $sheet->freezePane('A2');

        // Alternate row colors + borders
        for ($i = 2; $i <= $lastRow; $i++) {
            $color = ($i % 2 === 0) ? 'F0FDFA' : 'FFFFFF';
            $sheet->getStyle("A{$i}:Q{$i}")->applyFromArray([
                'fill'    => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $color]],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CCCCCC']]],
            ]);
        }

        // Center col A (No)
        if ($lastRow >= 2) {
            $sheet->getStyle("A2:A{$lastRow}")
                  ->getAlignment()
                  ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        $sheet->getRowDimension(1)->setRowHeight(22);

        return [];
    }
}
