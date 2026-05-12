<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Pemeriksaan;
use App\Models\Balita;

$balita = Balita::where('nama_balita', 'like', '%Rina Melati%')->first();
if ($balita) {
    $p = Pemeriksaan::where('balita_id', $balita->id)->whereBetween('tgl_periksa', ['2026-05-01', '2026-05-31'])->first();
    echo "Rina Melati Status Mei: " . ($p->status_bb ?? "N/A") . "\n";
}
