<?php

namespace App\Http\Controllers;

use App\Models\JasaLayanan;
use App\Imports\JasaLayananImport;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class JasaLayananController extends Controller
{
    /**
     * Tampilkan daftar master Jasa & Layanan (tanpa kategori)
     */
    public function index(Request $request)
    {
        $search       = $request->query('search');
        $statusFilter = $request->query('status');

        $query = JasaLayanan::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_layanan', 'like', "%{$search}%")
                  ->orWhere('nama_layanan', 'like', "%{$search}%")
                  ->orWhere('satuan', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        if ($statusFilter !== null && $statusFilter !== '') {
            if ($statusFilter === 'aktif') {
                $query->where('is_aktif', true);
            } elseif ($statusFilter === 'nonaktif') {
                $query->where('is_aktif', false);
            }
        }

        $jasaLayanans = $query->orderBy('nama_layanan', 'asc')
                              ->paginate(10)
                              ->withQueryString();

        // Quick Statistics
        $stats = [
            'total'     => JasaLayanan::count(),
            'aktif'     => JasaLayanan::where('is_aktif', true)->count(),
            'nonaktif'  => JasaLayanan::where('is_aktif', false)->count(),
            'rata_tarif' => JasaLayanan::avg('tarif') ?: 0,
        ];

        $nextKode = JasaLayanan::generateKodeLayanan();

        return view('jasa-layanan.index', compact(
            'jasaLayanans',
            'stats',
            'search',
            'statusFilter',
            'nextKode'
        ));
    }

    /**
     * Simpan data Jasa & Layanan baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_layanan' => 'nullable|string|max:50|unique:jasa_layanans,kode_layanan',
            'nama_layanan' => 'required|string|max:150',
            'tarif'        => 'required|numeric|min:0',
            'satuan'       => 'nullable|string|max:50',
            'keterangan'   => 'nullable|string|max:500',
            'is_aktif'     => 'nullable|boolean',
        ]);

        if (empty($validated['kode_layanan'])) {
            $validated['kode_layanan'] = JasaLayanan::generateKodeLayanan();
        }

        $validated['satuan']   = $validated['satuan'] ?: 'Per Tindakan';
        $validated['is_aktif'] = $request->has('is_aktif') ? (bool)$request->is_aktif : true;

        JasaLayanan::create($validated);

        return redirect()->route('jasa-layanan.index')
            ->with('success', "Jasa/Layanan '{$validated['nama_layanan']}' berhasil ditambahkan.");
    }

    /**
     * Perbarui data Jasa & Layanan
     */
    public function update(Request $request, JasaLayanan $jasa_layanan)
    {
        $validated = $request->validate([
            'kode_layanan' => [
                'required', 'string', 'max:50',
                Rule::unique('jasa_layanans', 'kode_layanan')->ignore($jasa_layanan->id),
            ],
            'nama_layanan' => 'required|string|max:150',
            'tarif'        => 'required|numeric|min:0',
            'satuan'       => 'nullable|string|max:50',
            'keterangan'   => 'nullable|string|max:500',
            'is_aktif'     => 'nullable|boolean',
        ]);

        $validated['satuan']   = $validated['satuan'] ?: 'Per Tindakan';
        $validated['is_aktif'] = $request->has('is_aktif') ? (bool)$request->is_aktif : false;

        $jasa_layanan->update($validated);

        return redirect()->route('jasa-layanan.index')
            ->with('success', "Data '{$jasa_layanan->nama_layanan}' berhasil diperbarui.");
    }

    /**
     * Hapus masal data Jasa & Layanan
     */
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'required|integer',
        ]);

        $count = JasaLayanan::whereIn('id', $request->input('ids'))->delete();

        return redirect()->route('jasa-layanan.index')
            ->with('success', "Sebanyak {$count} Jasa/Layanan berhasil dihapus secara masal.");
    }

    /**
     * Hapus data Jasa & Layanan
     */
    public function destroy(JasaLayanan $jasa_layanan)
    {
        $nama = $jasa_layanan->nama_layanan;
        $jasa_layanan->delete();

        return redirect()->route('jasa-layanan.index')
            ->with('success', "Jasa/Layanan '{$nama}' berhasil dihapus.");
    }

    /**
     * Toggle status aktif/nonaktif
     */
    public function toggleStatus(JasaLayanan $jasa_layanan)
    {
        $jasa_layanan->update(['is_aktif' => !$jasa_layanan->is_aktif]);
        $statusText = $jasa_layanan->is_aktif ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('jasa-layanan.index')
            ->with('success', "Status layanan '{$jasa_layanan->nama_layanan}' berhasil {$statusText}.");
    }

    /**
     * Import data Jasa & Layanan dari file Excel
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
            $import = new JasaLayananImport();
            Excel::import($import, $request->file('file'));

            $count  = $import->getImportedCount();
            $errors = $import->failures();

            $msg = "Import berhasil: {$count} data Jasa & Layanan diproses.";
            if (count($errors) > 0) {
                $msg .= ' ' . count($errors) . ' baris dilewati (format tidak valid).';
            }

            return redirect()->route('jasa-layanan.index')->with('success', $msg);
        } catch (\Exception $e) {
            return redirect()->route('jasa-layanan.index')
                ->with('error', 'Gagal mengimpor: ' . $e->getMessage());
        }
    }

    /**
     * Download template Excel untuk import Jasa & Layanan
     */
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Jasa & Layanan');

        // ── Header Row ──────────────────────────────────────────
        $labels = ['Kode Layanan', 'Nama Layanan *', 'Tarif (Rp) *', 'Satuan', 'Keterangan', 'Status (aktif/nonaktif)'];
        $keys   = ['kode_layanan', 'nama_layanan', 'tarif', 'satuan', 'keterangan', 'status'];

        foreach ($labels as $i => $label) {
            $col = chr(65 + $i);
            $sheet->setCellValue($col . '1', $label);
        }

        // Style header
        $sheet->getStyle('A1:F1')->applyFromArray([
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '006A63'],
            ],
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FFFFFF']]],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(22);

        // ── Contoh Data ─────────────────────────────────────────
        $contoh = [
            ['JL-0001', 'Konsultasi Dokter Umum',           15000,  'Per Kunjungan', '',    'aktif'],
            ['JL-0002', 'Pemeriksaan Gula Darah Puasa',     25000,  'Per Tes',       '',    'aktif'],
            ['JL-0003', 'Pemeriksaan Asam Urat',            30000,  'Per Tes',       '',    'aktif'],
            ['',        'Tindakan Injeksi',                  10000,  'Per Tindakan',  '',    'aktif'],
            ['',        'Perawatan Luka Sederhana',          35000,  'Per Tindakan',  '',    'aktif'],
            ['',        'Nebulizer / Uap',                   50000,  'Per Sesi',     '',    'aktif'],
            ['',        'Pemeriksaan Hemoglobin (Hb)',       20000,  'Per Tes',       '',    'aktif'],
            ['',        'EKG / Elektrokardiogram',          100000,  'Per Pemeriksaan', '',  'aktif'],
        ];

        foreach ($contoh as $rowIdx => $rowData) {
            $r = $rowIdx + 2;
            foreach ($rowData as $colIdx => $val) {
                $col = chr(65 + $colIdx);
                $sheet->setCellValue($col . $r, $val);
            }
            $bg = ($rowIdx % 2 === 0) ? 'F0FDFA' : 'FFFFFF';
            $sheet->getStyle("A{$r}:F{$r}")->applyFromArray([
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bg]],
                'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'C5E4DF']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        // ── Instruksi ────────────────────────────────────────────
        $noteRow = count($contoh) + 3;
        $sheet->setCellValue("A{$noteRow}", 'PETUNJUK PENGISIAN:');
        $sheet->getStyle("A{$noteRow}")->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF006400'));

        $notes = [
            '1. Kolom bertanda * WAJIB diisi.',
            '2. Kolom "kode_layanan" boleh dikosongkan, sistem akan membuat kode otomatis.',
            '3. Jika "kode_layanan" sudah ada, data akan DIPERBARUI.',
            '4. Kolom "satuan" contoh: Per Tindakan, Per Tes, Per Kunjungan, Per Sesi, Per Pemeriksaan.',
            '5. Kolom "tarif" diisi angka saja (tanpa Rp, titik, atau koma).',
            '6. Kolom "status": isi "aktif" atau "nonaktif". Default: aktif.',
        ];
        foreach ($notes as $k => $note) {
            $sheet->setCellValue("A" . ($noteRow + 1 + $k), $note);
            $sheet->getStyle("A" . ($noteRow + 1 + $k))->getFont()->setSize(9)->setItalic(true);
        }

        // ── Column widths ────────────────────────────────────────
        $widths = [15, 40, 15, 20, 30, 22];
        foreach ($widths as $i => $w) {
            $sheet->getColumnDimension(chr(65 + $i))->setWidth($w);
        }
        $sheet->freezePane('A2');

        $writer   = new Xlsx($spreadsheet);
        $filename = 'template_import_jasa_layanan.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
