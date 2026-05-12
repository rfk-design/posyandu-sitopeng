<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengaturan;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        Pengaturan::create([
            'nama_posyandu' => 'Posyandu Cempaka II',
            'kelurahan' => 'Kalijaga',
            'petugas_pembina' => 'Bd. Nukke',
            'ketua_posyandu' => 'Susanti',
        ]);
    }
}
