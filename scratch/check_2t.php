<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Pemeriksaan;
use Carbon\Carbon;

$startDate = Carbon::create(2026, 5, 1)->startOfMonth();
$endDate = Carbon::create(2026, 5, 1)->endOfMonth();

$pemeriksaans = Pemeriksaan::with('balita')->whereBetween('tgl_periksa', [$startDate, $endDate])->get();

foreach ($pemeriksaans as $p) {
    if (in_array($p->status_bb, ['T', '2T'])) {
        $prevMonth = $startDate->copy()->subMonth();
        $hasPrevT = Pemeriksaan::where('balita_id', $p->balita_id)
            ->whereBetween('tgl_periksa', [$prevMonth->startOfMonth()->format('Y-m-d'), $prevMonth->endOfMonth()->format('Y-m-d')])
            ->whereIn('status_bb', ['T', '2T'])
            ->exists();
        
        echo "Balita: {$p->balita->nama_balita} | Status Mei: {$p->status_bb} | Has April T: " . ($hasPrevT ? "YES" : "NO") . "\n";
    }
}
