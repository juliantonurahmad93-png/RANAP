<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class DatabaseManagementService
{
    /**
     * Tables that MUST NEVER be wiped (User management, auth, migrations, sessions).
     */
    protected array $protectedTables = [
        'users',
        'roles',
        'permissions',
        'model_has_roles',
        'model_has_permissions',
        'role_has_permissions',
        'password_reset_tokens',
        'passkeys',
        'sessions',
        'migrations',
    ];

    /**
     * Categorized operational tables for selective wiping.
     */
    protected array $tableCategories = [
        'pasien' => [
            'label' => 'Data Pasien & Pendaftaran',
            'description' => 'Rekam medis, biodata pasien, dan riwayat pendaftaran antrean.',
            'tables' => ['pasiens', 'pendaftaran_pasien'],
        ],
        'pelayanan' => [
            'label' => 'Pelayanan Poliklinik & Kasir',
            'description' => 'Data poliklinik, riwayat transaksi pembayaran dan nota kasir.',
            'tables' => ['pelayanan_polikliniks', 'pembayarans', 'pembayaran_details'],
        ],
        'farmasi' => [
            'label' => 'Farmasi, Obat & MBHP',
            'description' => 'Data obat, stok MBHP, dan kategori obat.',
            'tables' => ['obats', 'kategori_obats'],
        ],
        'jasa' => [
            'label' => 'Jasa & Layanan',
            'description' => 'Tarif jasa tindakan dan tarif layanan medis.',
            'tables' => ['jasa_layanans'],
        ],
        'system' => [
            'label' => 'Cache & Antrian Sistem',
            'description' => 'Temporary cache, queue jobs, dan failed jobs.',
            'tables' => ['cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs'],
        ],
    ];

    /**
     * Get backup storage path.
     */
    public function getBackupDirectory(): string
    {
        $dir = storage_path('app/backups');
        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        return $dir;
    }

    /**
     * Check if a table is protected.
     */
    public function isTableProtected(string $tableName): bool
    {
        return in_array(strtolower($tableName), $this->protectedTables, true);
    }

    /**
     * Get list of all protected tables.
     */
    public function getProtectedTables(): array
    {
        return $this->protectedTables;
    }

    /**
     * Get available table categories.
     */
    public function getTableCategories(): array
    {
        return $this->tableCategories;
    }

    /**
     * Get statistics of database tables.
     */
    public function getTableStatistics(): array
    {
        $dbName = DB::connection()->getDatabaseName();
        $tables = DB::select('SHOW TABLES');
        $tableKey = 'Tables_in_' . $dbName;

        // Query table sizes from information_schema
        $sizes = DB::select("
            SELECT TABLE_NAME, DATA_LENGTH, INDEX_LENGTH, TABLE_ROWS
            FROM information_schema.TABLES
            WHERE TABLE_SCHEMA = ?
        ", [$dbName]);

        $sizeMap = [];
        foreach ($sizes as $s) {
            $sizeMap[$s->TABLE_NAME] = [
                'bytes' => (int) ($s->DATA_LENGTH + $s->INDEX_LENGTH),
                'rows' => (int) ($s->TABLE_ROWS ?? 0),
            ];
        }

        $result = [];
        $totalBytes = 0;
        $totalRows = 0;

        foreach ($tables as $t) {
            $name = $t->$tableKey ?? reset($t);
            $isProtected = $this->isTableProtected($name);

            // Get live row count
            try {
                $actualRows = DB::table($name)->count();
            } catch (\Throwable $e) {
                $actualRows = $sizeMap[$name]['rows'] ?? 0;
            }

            $bytes = $sizeMap[$name]['bytes'] ?? 0;
            $totalBytes += $bytes;
            $totalRows += $actualRows;

            // Determine category
            $category = 'Lainnya';
            if ($isProtected) {
                $category = 'Manajemen User & Sistem (Terlindungi)';
            } else {
                foreach ($this->tableCategories as $cat) {
                    if (in_array($name, $cat['tables'], true)) {
                        $category = $cat['label'];
                        break;
                    }
                }
            }

            $result[] = [
                'name' => $name,
                'category' => $category,
                'rows' => $actualRows,
                'size_bytes' => $bytes,
                'size_formatted' => $this->formatBytes($bytes),
                'is_protected' => $isProtected,
            ];
        }

        return [
            'database_name' => $dbName,
            'total_tables' => count($result),
            'total_size_bytes' => $totalBytes,
            'total_size_formatted' => $this->formatBytes($totalBytes),
            'total_rows' => $totalRows,
            'tables' => $result,
        ];
    }

    /**
     * Get all backup files in storage.
     */
    public function getBackups(): array
    {
        $dir = $this->getBackupDirectory();
        $files = File::files($dir);

        $backups = [];
        foreach ($files as $file) {
            if ($file->getExtension() === 'sql') {
                $bytes = $file->getSize();
                $mtime = $file->getMTime();
                $backups[] = [
                    'filename' => $file->getFilename(),
                    'path' => $file->getPathname(),
                    'size_bytes' => $bytes,
                    'size_formatted' => $this->formatBytes($bytes),
                    'created_at' => Carbon::createFromTimestamp($mtime),
                    'created_at_formatted' => Carbon::createFromTimestamp($mtime)->translatedFormat('d M Y, H:i:s'),
                ];
            }
        }

        // Sort latest first
        usort($backups, fn($a, $b) => $b['created_at']->timestamp <=> $a['created_at']->timestamp);

        return $backups;
    }

    /**
     * Create a new database backup.
     */
    public function backup(): array
    {
        @set_time_limit(300);
        @ini_set('memory_limit', '512M');

        $dir = $this->getBackupDirectory();
        $filename = 'backup-pusdig-' . date('Y-m-d_H-i-s') . '.sql';
        $destination = $dir . DIRECTORY_SEPARATOR . $filename;

        $mysqldumpBinary = $this->findMysqldumpBinary();

        $dumpSuccess = false;
        $method = 'php';

        if ($mysqldumpBinary) {
            try {
                $this->dumpViaMysqldump($mysqldumpBinary, $destination);
                if (File::exists($destination) && File::size($destination) > 0) {
                    $dumpSuccess = true;
                    $method = 'mysqldump';
                }
            } catch (\Throwable $e) {
                // If mysqldump fails, fallback to PHP dump
                $dumpSuccess = false;
            }
        }

        if (!$dumpSuccess) {
            $this->dumpViaPhp($destination);
            $method = 'php';
        }

        $size = File::size($destination);

        return [
            'filename' => $filename,
            'path' => $destination,
            'size_bytes' => $size,
            'size_formatted' => $this->formatBytes($size),
            'method' => $method,
        ];
    }

    /**
     * Restore database from an SQL file.
     */
    public function restore(string $filePath): void
    {
        @set_time_limit(600);
        @ini_set('memory_limit', '512M');

        if (!File::exists($filePath)) {
            throw new \Exception("File backup tidak ditemukan: {$filePath}");
        }

        $mysqlBinary = $this->findMysqlBinary();
        $restored = false;

        if ($mysqlBinary) {
            try {
                $this->restoreViaMysqlBinary($mysqlBinary, $filePath);
                $restored = true;
            } catch (\Throwable $e) {
                $restored = false;
            }
        }

        if (!$restored) {
            $this->restoreViaPhp($filePath);
        }
    }

    /**
     * Wipe all operational data, strictly preserving user management & auth.
     *
     * @param string $mode 'all' or comma-separated categories 'pasien,pelayanan,farmasi,jasa,system'
     * @return array Summary of wiped tables and their deleted counts
     */
    public function wipeData(string $mode = 'all', array $selectedCategories = []): array
    {
        @set_time_limit(300);

        $tablesToWipe = [];

        if ($mode === 'all') {
            // Collect all non-protected tables in current database
            $dbName = DB::connection()->getDatabaseName();
            $tables = DB::select('SHOW TABLES');
            $tableKey = 'Tables_in_' . $dbName;

            foreach ($tables as $t) {
                $tableName = $t->$tableKey ?? reset($t);
                if (!$this->isTableProtected($tableName)) {
                    $tablesToWipe[] = $tableName;
                }
            }
        } else {
            // Filter by selected categories
            foreach ($selectedCategories as $catKey) {
                if (isset($this->tableCategories[$catKey])) {
                    foreach ($this->tableCategories[$catKey]['tables'] as $tbl) {
                        if (!$this->isTableProtected($tbl) && Schema::hasTable($tbl)) {
                            $tablesToWipe[] = $tbl;
                        }
                    }
                }
            }
        }

        // Deduplicate
        $tablesToWipe = array_unique($tablesToWipe);

        $wipedInfo = [];
        $totalRowsDeleted = 0;

        DB::statement('SET FOREIGN_KEY_CHECKS = 0');

        try {
            foreach ($tablesToWipe as $table) {
                if (Schema::hasTable($table)) {
                    $count = DB::table($table)->count();
                    DB::table($table)->truncate();
                    $wipedInfo[] = [
                        'table' => $table,
                        'rows_deleted' => $count,
                    ];
                    $totalRowsDeleted += $count;
                }
            }
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS = 1');
        }

        return [
            'tables' => $wipedInfo,
            'total_tables' => count($wipedInfo),
            'total_rows_deleted' => $totalRowsDeleted,
        ];
    }

    /**
     * Dump database using pure PHP PDO.
     */
    public function dumpViaPhp(string $destinationPath): void
    {
        $pdo = DB::connection()->getPdo();
        $dbName = DB::connection()->getDatabaseName();

        $handle = fopen($destinationPath, 'w');
        if (!$handle) {
            throw new \Exception("Gagal membuka file tujuan: {$destinationPath}");
        }

        $header = "-- =====================================================\n"
                . "-- PUSDIG (Puskesmas Digital) Database Backup\n"
                . "-- Database: `{$dbName}`\n"
                . "-- Generated at: " . date('Y-m-d H:i:s') . "\n"
                . "-- Engine: PHP PDO Native Dump\n"
                . "-- =====================================================\n\n"
                . "/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;\n"
                . "/*!40101 SET NAMES utf8mb4 */;\n"
                . "/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;\n"
                . "/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;\n\n";
        fwrite($handle, $header);

        $tables = DB::select('SHOW TABLES');
        $tableKey = 'Tables_in_' . $dbName;

        foreach ($tables as $t) {
            $table = $t->$tableKey ?? reset($t);

            // Table Structure
            fwrite($handle, "-- -----------------------------------------------------\n");
            fwrite($handle, "-- Table structure for table `{$table}`\n");
            fwrite($handle, "-- -----------------------------------------------------\n");
            fwrite($handle, "DROP TABLE IF EXISTS `{$table}`;\n");

            $createTable = DB::select("SHOW CREATE TABLE `{$table}`");
            $createSql = $createTable[0]->{'Create Table'} ?? null;
            if ($createSql) {
                fwrite($handle, $createSql . ";\n\n");
            }

            // Table Data
            fwrite($handle, "-- Dumping data for table `{$table}`\n");
            $rows = DB::table($table)->get();

            if ($rows->count() > 0) {
                // Chunk rows to optimize memory and query length
                $chunks = $rows->chunk(100);
                foreach ($chunks as $chunk) {
                    $insertSql = "INSERT INTO `{$table}` VALUES \n";
                    $valueRows = [];

                    foreach ($chunk as $row) {
                        $values = [];
                        foreach ((array) $row as $val) {
                            if (is_null($val)) {
                                $values[] = 'NULL';
                            } elseif (is_numeric($val) && !is_string($val)) {
                                $values[] = $val;
                            } else {
                                $values[] = $pdo->quote((string) $val);
                            }
                        }
                        $valueRows[] = "(" . implode(', ', $values) . ")";
                    }

                    $insertSql .= implode(",\n", $valueRows) . ";\n";
                    fwrite($handle, $insertSql);
                }
            }

            fwrite($handle, "\n");
        }

        $footer = "/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;\n"
                . "/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;\n"
                . "-- Backup completed on " . date('Y-m-d H:i:s') . "\n";
        fwrite($handle, $footer);

        fclose($handle);
    }

    /**
     * Restore database using pure PHP execution.
     */
    public function restoreViaPhp(string $filePath): void
    {
        $pdo = DB::connection()->getPdo();
        $sql = file_get_contents($filePath);

        if ($sql === false || trim($sql) === '') {
            throw new \Exception("File backup kosong atau tidak dapat dibaca.");
        }

        DB::statement('SET FOREIGN_KEY_CHECKS = 0');

        try {
            // Multi-query execution
            DB::unprepared($sql);
        } catch (\Throwable $e) {
            // If bulk unprepared fails, fallback to line-by-line statement parser
            $this->executeSqlByStatements($filePath);
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS = 1');
        }
    }

    /**
     * Fallback parser to execute SQL statement by statement.
     */
    protected function executeSqlByStatements(string $filePath): void
    {
        $handle = fopen($filePath, 'r');
        if (!$handle) {
            throw new \Exception("Gagal membuka file SQL: {$filePath}");
        }

        $buffer = '';
        while (($line = fgets($handle)) !== false) {
            $trimmed = trim($line);
            // Skip comments and empty lines
            if ($trimmed === '' || str_starts_with($trimmed, '--') || str_starts_with($trimmed, '/*')) {
                continue;
            }

            $buffer .= $line;

            if (str_ends_with($trimmed, ';')) {
                try {
                    DB::unprepared($buffer);
                } catch (\Throwable $e) {
                    // Ignore non-fatal comments or already set variables
                }
                $buffer = '';
            }
        }

        fclose($handle);
    }

    /**
     * Execute mysqldump command line.
     */
    protected function dumpViaMysqldump(string $binary, string $destinationPath): void
    {
        $config = config('database.connections.mysql');
        $host = $config['host'] ?? '127.0.0.1';
        $port = $config['port'] ?? '3306';
        $user = $config['username'] ?? 'root';
        $password = $config['password'] ?? '';
        $database = $config['database'] ?? 'pusdig';

        $cmd = sprintf(
            '"%s" --host=%s --port=%s --user=%s %s %s --result-file="%s"',
            $binary,
            escapeshellarg($host),
            escapeshellarg((string) $port),
            escapeshellarg($user),
            $password !== '' ? '--password=' . escapeshellarg($password) : '',
            escapeshellarg($database),
            $destinationPath
        );

        exec($cmd, $output, $returnCode);

        if ($returnCode !== 0) {
            throw new \Exception("mysqldump gagal dengan exit code {$returnCode}: " . implode("\n", $output));
        }
    }

    /**
     * Execute mysql command line to restore database.
     */
    protected function restoreViaMysqlBinary(string $binary, string $filePath): void
    {
        $config = config('database.connections.mysql');
        $host = $config['host'] ?? '127.0.0.1';
        $port = $config['port'] ?? '3306';
        $user = $config['username'] ?? 'root';
        $password = $config['password'] ?? '';
        $database = $config['database'] ?? 'pusdig';

        $cmd = sprintf(
            '"%s" --host=%s --port=%s --user=%s %s %s',
            $binary,
            escapeshellarg($host),
            escapeshellarg((string) $port),
            escapeshellarg($user),
            $password !== '' ? '--password=' . escapeshellarg($password) : '',
            escapeshellarg($database)
        );

        $descriptors = [
            0 => ['file', $filePath, 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = proc_open($cmd, $descriptors, $pipes);

        if (is_resource($process)) {
            $stdout = stream_get_contents($pipes[1]);
            $stderr = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            $status = proc_close($process);

            if ($status !== 0) {
                throw new \Exception("mysql restore gagal dengan code {$status}: {$stderr} {$stdout}");
            }
        } else {
            throw new \Exception("Gagal menjalankan proses mysql restore binary.");
        }
    }

    /**
     * Find mysqldump binary in common directories.
     */
    protected function findMysqldumpBinary(): ?string
    {
        $candidates = [
            'C:\\Program Files\\MariaDB 12.3\\bin\\mysqldump.exe',
            'C:\\xampp\\mysql\\bin\\mysqldump.exe',
            'C:\\laragon\\bin\\mysql\\mysql-8.0.30-winx64\\bin\\mysqldump.exe',
            'C:\\Program Files\\MySQL\\MySQL Server 8.0\\bin\\mysqldump.exe',
            'mysqldump',
            'mysqldump.exe',
            '/usr/bin/mysqldump',
            '/usr/local/bin/mysqldump',
        ];

        // Also dynamically search MariaDB paths
        $mariadbGlob = glob('C:\\Program Files\\MariaDB*\\bin\\mysqldump.exe');
        if (!empty($mariadbGlob)) {
            array_unshift($candidates, $mariadbGlob[0]);
        }

        foreach ($candidates as $path) {
            if ($this->isExecutable($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Find mysql binary in common directories.
     */
    protected function findMysqlBinary(): ?string
    {
        $candidates = [
            'C:\\Program Files\\MariaDB 12.3\\bin\\mysql.exe',
            'C:\\xampp\\mysql\\bin\\mysql.exe',
            'C:\\laragon\\bin\\mysql\\mysql-8.0.30-winx64\\bin\\mysql.exe',
            'C:\\Program Files\\MySQL\\MySQL Server 8.0\\bin\\mysql.exe',
            'mysql',
            'mysql.exe',
            '/usr/bin/mysql',
            '/usr/local/bin/mysql',
        ];

        $mariadbGlob = glob('C:\\Program Files\\MariaDB*\\bin\\mysql.exe');
        if (!empty($mariadbGlob)) {
            array_unshift($candidates, $mariadbGlob[0]);
        }

        foreach ($candidates as $path) {
            if ($this->isExecutable($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Check if a path is executable or in PATH.
     */
    protected function isExecutable(string $path): bool
    {
        if (File::exists($path)) {
            return true;
        }

        // Test if in PATH
        $testCmd = (DIRECTORY_SEPARATOR === '\\') ? "where.exe {$path} 2>nul" : "which {$path} 2>/dev/null";
        @exec($testCmd, $out, $code);
        return $code === 0;
    }

    /**
     * Format bytes to human readable format.
     */
    public function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
