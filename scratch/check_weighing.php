<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Balita;
use App\Models\Pemeriksaan;
use Carbon\Carbon;

$startDate = Carbon::now()->startOfMonth();
$endDate = Carbon::now()->endOfMonth();

foreach(['Adnan Naru', 'Mahito Febriansyah'] as $name) {
    $balita = Balita::where('nama_balita', $name)->first();
    if ($balita) {
        $count = Pemeriksaan::where('balita_id', $balita->id)
            ->whereBetween('tgl_periksa', [$startDate, $endDate])
            ->count();
        echo "$name (ID: {$balita->id}): $count weighings in May\n";
    } else {
        echo "$name not found\n";
    }
}
