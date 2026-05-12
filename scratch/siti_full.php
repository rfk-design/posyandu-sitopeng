<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Pemeriksaan;
use App\Models\Balita;

$balita = Balita::where('nama_balita', 'like', '%Siti Kusmini%')->first();
if ($balita) {
    $recs = Pemeriksaan::where('balita_id', $balita->id)->orderBy('tgl_periksa', 'asc')->get();
    foreach ($recs as $r) {
        echo "{$r->tgl_periksa}: {$r->status_bb}\n";
    }
}
