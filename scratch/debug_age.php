<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Balita;
use Carbon\Carbon;

$endDate = Carbon::now()->startOfMonth();
echo "Reference Date: " . $endDate->toDateString() . "\n";
echo "----------------------------------------\n";

foreach(Balita::all() as $b) {
    if ($b->jenis_kelamin != 'L') continue;
    $birth = Carbon::parse($b->tgl_lahir);
    $days = $birth->diffInDays($endDate);
    $m = (int) floor($days / 30.4375);
    
    echo sprintf("%-15s | %s | Born: %s | m: %d | Registered: %s\n", 
        $b->nama_balita, 
        $b->jenis_kelamin, 
        $b->tgl_lahir, 
        $m,
        $b->tanggal_daftar ?: 'NULL'
    );
}
