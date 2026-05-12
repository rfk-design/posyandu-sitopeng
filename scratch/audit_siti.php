<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Balita;

$balita = Balita::where('nama_balita', 'like', '%Siti Kusmini%')->with(['pemeriksaans' => function($q) {
    $q->orderBy('tgl_periksa', 'desc');
}])->first();

if ($balita) {
    echo "Balita: " . $balita->nama_balita . "\n";
    foreach ($balita->pemeriksaans as $p) {
        echo "Tgl: {$p->tgl_periksa} | BB: {$p->bb} | Status BB: {$p->status_bb}\n";
    }
} else {
    echo "Siti Kusmini not found\n";
}
