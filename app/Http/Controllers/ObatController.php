<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;
use App\Imports\ObatImport;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ObatController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $query = Obat::query();
        
        if ($search) {
            $query->where('nama_obat', 'like', "%{$search}%")
                  ->orWhere('kode_obat', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
        }
        
        $obats    = $query->orderBy('nama_obat')->paginate(10)->withQueryString();
        $kategoris = \App\Models\KategoriObat::orderBy('nama_kategori')->get();
        
        return view('farmasi.index', compact('obats', 'search', 'kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_obat'  => 'required|string|unique:obats,kode_obat',
            'nama_obat'  => 'required|string|max:255',
            'kategori'   => 'required|string|max:255',
            'satuan'     => 'required|string|max:100',
            'harga'      => 'required|numeric|min:0',
            'stok'       => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        Obat::create($validated);

        return redirect()->route('farmasi.index')->with('success', 'Data obat/MBHP berhasil ditambahkan.');
    }

    public function update(Request $request, Obat $farmasi)
    {
        $validated = $request->validate([
            'kode_obat'  => 'required|string|unique:obats,kode_obat,' . $farmasi->id,
            'nama_obat'  => 'required|string|max:255',
            'kategori'   => 'required|string|max:255',
            'satuan'     => 'required|string|max:100',
            'harga'      => 'required|numeric|min:0',
            'stok'       => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $farmasi->update($validated);

        return redirect()->route('farmasi.index')->with('success', 'Data obat/MBHP berhasil diperbarui.');
    }

    /**
     * Hapus masal data obat/MBHP
     */
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'required|integer',
        ]);

        $count = Obat::whereIn('id', $request->input('ids'))->delete();

        return redirect()->route('farmasi.index')
            ->with('success', "Sebanyak {$count} data obat/MBHP berhasil dihapus secara masal.");
    }

    public function destroy(Obat $farmasi)
    {
        $farmasi->delete();
        return redirect()->route('farmasi.index')->with('success', 'Data obat/MBHP berhasil dihapus.');
    }

    /**
     * Import data obat/MBHP dari file Excel
     */
    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'file.required' => 'File Excel wajib dipilih.',
            'file.mimes'    => 'Format file harus Excel (.xlsx, .xls) atau CSV.',
            'file.max'      => 'Ukuran file maksimal 5 MB.',
        ]);

        try {
            $import = new ObatImport();
            Excel::import($import, $request->file('file'));

            $count  = $import->getImportedCount();
            $errors = $import->failures();

            $msg = "Import berhasil: {$count} data obat/MBHP diproses.";
            if (count($errors) > 0) {
                $msg .= ' ' . count($errors) . ' baris dilewati (format tidak valid).';
            }

            return redirect()->route('farmasi.index')->with('success', $msg);
        } catch (\Exception $e) {
            return redirect()->route('farmasi.index')
                ->with('error', 'Gagal mengimpor: ' . $e->getMessage());
        }
    }

    /**
     * Download template Excel untuk import Obat & MBHP
     */
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Obat & MBHP');

        // ── Header Row ──────────────────────────────────────────
        $headers = ['kode_obat', 'nama_obat', 'kategori', 'satuan', 'harga', 'stok', 'keterangan'];
        $labels  = ['Kode Obat', 'Nama Obat / MBHP *', 'Kategori *', 'Satuan *', 'Harga (Rp) *', 'Stok *', 'Keterangan'];

        foreach ($headers as $i => $h) {
            $col = chr(65 + $i);
            $sheet->setCellValue($col . '1', $labels[$i]);
        }

        // Style header
        $sheet->getStyle('A1:G1')->applyFromArray([
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '00685F'],
            ],
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FFFFFF']]],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(22);

        // ── Contoh Data ─────────────────────────────────────────
        $contoh = [
            ['OBT-0001', 'Amoksisilin 500mg',        'Antibiotik',   'Kapsul',    5000,   200, 'Antibiotik oral'],
            ['OBT-0002', 'Paracetamol 500mg',         'Analgesik',    'Tablet',    1500,   500, ''],
            ['',         'Masker Bedah (3 ply)',      'BMHP',         'Pcs',       2500,   1000, 'Bahan medis habis pakai'],
            ['',         'Sarung Tangan Latex (M)',   'BMHP',         'Pasang',    5000,   300, ''],
            ['',         'Spuit 3cc',                 'BMHP',         'Pcs',       3500,   250, 'Alat suntik sekali pakai'],
            ['',         'Alkohol Swab',              'BMHP',         'Pcs',       500,    1000, ''],
        ];

        foreach ($contoh as $rowIdx => $rowData) {
            $r = $rowIdx + 2;
            foreach ($rowData as $colIdx => $val) {
                $col = chr(65 + $colIdx);
                $sheet->setCellValue($col . $r, $val);
            }
            // Alternating row color
            $bg = ($rowIdx % 2 === 0) ? 'F0FDFA' : 'FFFFFF';
            $sheet->getStyle("A{$r}:G{$r}")->applyFromArray([
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bg]],
                'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D1E7E5']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        // ── Instruksi ────────────────────────────────────────────
        $noteRow = count($contoh) + 3;
        $sheet->setCellValue("A{$noteRow}", 'PETUNJUK PENGISIAN:');
        $sheet->getStyle("A{$noteRow}")->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF006400'));

        $notes = [
            '1. Kolom bertanda * WAJIB diisi.',
            '2. Kolom "kode_obat" boleh dikosongkan, sistem akan membuat kode otomatis.',
            '3. Jika "kode_obat" sudah ada di database, data akan DIPERBARUI (bukan duplikat).',
            '4. Kolom "kategori" contoh: Antibiotik, Analgesik, Vitamin, BMHP, dll.',
            '5. Kolom "satuan" contoh: Tablet, Kapsul, Botol, Pcs, Pasang, Lembar, dll.',
            '6. Kolom "harga" diisi angka saja (tanpa Rp, titik, atau koma).',
        ];
        foreach ($notes as $k => $note) {
            $sheet->setCellValue("A" . ($noteRow + 1 + $k), $note);
            $sheet->getStyle("A" . ($noteRow + 1 + $k))->getFont()->setSize(9)->setItalic(true);
        }

        // ── Column widths ────────────────────────────────────────
        $widths = [15, 35, 18, 12, 14, 10, 30];
        foreach ($widths as $i => $w) {
            $sheet->getColumnDimension(chr(65 + $i))->setWidth($w);
        }

        // ── Freeze header ────────────────────────────────────────
        $sheet->freezePane('A2');

        // Output
        $writer   = new Xlsx($spreadsheet);
        $filename = 'template_import_obat_mbhp.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control'       => 'max-age=0',
        ]);
    }
}
