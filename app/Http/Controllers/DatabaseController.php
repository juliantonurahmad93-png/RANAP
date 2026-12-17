<?php

namespace App\Http\Controllers;

use App\Services\DatabaseManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DatabaseController extends Controller
{
    protected DatabaseManagementService $dbService;

    public function __construct(DatabaseManagementService $dbService)
    {
        $this->dbService = $dbService;
    }

    /**
     * Display database management dashboard.
     */
    public function index(Request $request)
    {
        $stats = $this->dbService->getTableStatistics();
        $backups = $this->dbService->getBackups();
        $categories = $this->dbService->getTableCategories();
        $protectedTables = $this->dbService->getProtectedTables();

        $activeTab = $request->query('tab', 'backup');

        return view('database.index', compact('stats', 'backups', 'categories', 'protectedTables', 'activeTab'));
    }

    /**
     * Create a new database backup.
     */
    public function backup(Request $request)
    {
        try {
            $result = $this->dbService->backup();

            if ($request->has('download_direct')) {
                return response()->download($result['path'], $result['filename']);
            }

            return redirect()->route('database.index', ['tab' => 'backup'])
                ->with('success', "Backup database berhasil dibuat: {$result['filename']} ({$result['size_formatted']}).");
        } catch (\Throwable $e) {
            return redirect()->route('database.index', ['tab' => 'backup'])
                ->with('error', "Gagal membuat backup database: " . $e->getMessage());
        }
    }

    /**
     * Download an existing backup file.
     */
    public function downloadBackup(string $filename)
    {
        $safeFilename = basename($filename);
        $filePath = $this->dbService->getBackupDirectory() . DIRECTORY_SEPARATOR . $safeFilename;

        if (!File::exists($filePath)) {
            return redirect()->route('database.index', ['tab' => 'backup'])
                ->with('error', "File backup '{$safeFilename}' tidak ditemukan.");
        }

        return response()->download($filePath, $safeFilename);
    }

    /**
     * Delete an existing backup file.
     */
    public function deleteBackup(string $filename)
    {
        $safeFilename = basename($filename);
        $filePath = $this->dbService->getBackupDirectory() . DIRECTORY_SEPARATOR . $safeFilename;

        if (File::exists($filePath)) {
            File::delete($filePath);
            return redirect()->route('database.index', ['tab' => 'backup'])
                ->with('success', "File backup '{$safeFilename}' berhasil dihapus.");
        }

        return redirect()->route('database.index', ['tab' => 'backup'])
            ->with('error', "File backup '{$safeFilename}' tidak ditemukan.");
    }

    /**
     * Restore database from uploaded SQL file.
     */
    public function restore(Request $request)
    {
        $request->validate([
            'backup_file' => ['required', 'file', 'max:102400'], // max 100MB
            'password' => ['required', 'string'],
        ], [
            'backup_file.required' => 'File backup wajib diunggah.',
            'backup_file.max' => 'Ukuran file backup maksimal 100 MB.',
            'password.required' => 'Password konfirmasi wajib diisi.',
        ]);

        // Verify Super Admin Password
        if (!Hash::check($request->password, auth()->user()->password)) {
            return redirect()->route('database.index', ['tab' => 'restore'])
                ->with('error', 'Konfirmasi gagal: Password Super Admin yang Anda masukkan salah.');
        }

        $file = $request->file('backup_file');
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['sql', 'txt'])) {
            return redirect()->route('database.index', ['tab' => 'restore'])
                ->with('error', 'Format file tidak didukung. Harap upload file berekstensi .sql');
        }

        try {
            $tempPath = $file->getRealPath();
            $this->dbService->restore($tempPath);

            return redirect()->route('database.index', ['tab' => 'restore'])
                ->with('success', 'Database berhasil di-restore dari file yang diunggah.');
        } catch (\Throwable $e) {
            return redirect()->route('database.index', ['tab' => 'restore'])
                ->with('error', 'Gagal me-restore database: ' . $e->getMessage());
        }
    }

    /**
     * Restore database from an existing backup in storage.
     */
    public function restoreFromFile(Request $request, string $filename)
    {
        $request->validate([
            'password' => ['required', 'string'],
        ], [
            'password.required' => 'Password konfirmasi wajib diisi.',
        ]);

        // Verify Super Admin Password
        if (!Hash::check($request->password, auth()->user()->password)) {
            return redirect()->route('database.index', ['tab' => 'backup'])
                ->with('error', 'Konfirmasi gagal: Password Super Admin yang Anda masukkan salah.');
        }

        $safeFilename = basename($filename);
        $filePath = $this->dbService->getBackupDirectory() . DIRECTORY_SEPARATOR . $safeFilename;

        if (!File::exists($filePath)) {
            return redirect()->route('database.index', ['tab' => 'backup'])
                ->with('error', "File backup '{$safeFilename}' tidak ditemukan.");
        }

        try {
            $this->dbService->restore($filePath);

            return redirect()->route('database.index', ['tab' => 'backup'])
                ->with('success', "Database berhasil di-restore dari file backup '{$safeFilename}'.");
        } catch (\Throwable $e) {
            return redirect()->route('database.index', ['tab' => 'backup'])
                ->with('error', "Gagal me-restore database dari file: " . $e->getMessage());
        }
    }

    /**
     * Wipe operational data, strictly preserving user management.
     */
    public function wipeData(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string'],
            'confirmation_text' => ['required', 'string'],
            'mode' => ['required', 'in:all,selective'],
            'categories' => ['nullable', 'array'],
        ], [
            'password.required' => 'Password Super Admin wajib diisi.',
            'confirmation_text.required' => 'Teks konfirmasi wajib diisi.',
            'mode.required' => 'Mode penghapusan wajib dipilih.',
        ]);

        // Verify Confirmation Text
        if (trim(strtoupper($request->confirmation_text)) !== 'HAPUS DATA') {
            return redirect()->route('database.index', ['tab' => 'wipe'])
                ->with('error', 'Konfirmasi gagal: Teks konfirmasi harus tepat "HAPUS DATA".');
        }

        // Verify Super Admin Password
        if (!Hash::check($request->password, auth()->user()->password)) {
            return redirect()->route('database.index', ['tab' => 'wipe'])
                ->with('error', 'Konfirmasi gagal: Password Super Admin yang Anda masukkan salah.');
        }

        $mode = $request->input('mode');
        $categories = $request->input('categories', []);

        if ($mode === 'selective' && empty($categories)) {
            return redirect()->route('database.index', ['tab' => 'wipe'])
                ->with('error', 'Pilih minimal satu kategori data yang ingin dihapus.');
        }

        try {
            // Automatically create a safety backup before wiping
            $this->dbService->backup();

            $result = $this->dbService->wipeData($mode, $categories);

            $msg = "Pembersihan database selesai! {$result['total_tables']} tabel dikosongkan ({$result['total_rows_deleted']} total baris data dihapus). Data pengguna dan hak akses tetap aman.";

            return redirect()->route('database.index', ['tab' => 'wipe'])
                ->with('success', $msg);
        } catch (\Throwable $e) {
            return redirect()->route('database.index', ['tab' => 'wipe'])
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
