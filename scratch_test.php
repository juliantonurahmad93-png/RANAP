<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$export = new App\Exports\LaporanExport([]);
if ($export instanceof Maatwebsite\Excel\Concerns\Export) {
    echo "SUCCESS: LaporanExport implements Maatwebsite\\Excel\\Concerns\\Export interface successfully!\n";
} else {
    echo "FAILED\n";
}
