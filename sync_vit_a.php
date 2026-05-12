<?php

use App\Models\Pemeriksaan;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$count = 0;
foreach (Pemeriksaan::all() as $p) {
    if ($p->status_vit_a && ($p->vit_a === 'Tidak' || $p->vit_a === '-' || empty($p->vit_a))) {
        $p->vit_a = ($p->umur_bulan <= 12) ? 'Biru' : 'Merah';
        $p->save();
        $count++;
    }
}

echo "Synced $count examination records with specific Vitamin A types.";
