<?php

namespace Database\Seeders;

use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat data master Posyandu
        $posyandu = Posyandu::create([
            'nama_pos' => 'Mawar 1',
            'lokasi_rw' => '01'
        ]);

        // 2. Buat akun Kader
        User::create([
            'nama_lengkap' => 'Kader Desa Cempaka II',
            'username' => 'kadercempaka2',
            'email' => 'kader@desa.com',
            'password' => bcrypt('password123'),
            'role' => 'Kader',
            'posyandu_id' => $posyandu->id,
        ]);
        $this->call([
            PengaturanSeeder::class,
            StandarAntropometriSeeder::class,
        ]);

        // 3. Buat 5 data Balita Contoh
        $balitas = [
            ['nik' => '3201010000000001', 'nama_balita' => 'Ahmad Budi', 'tgl_lahir' => '2022-01-15', 'jenis_kelamin' => 'L', 'nama_ortu' => 'Siti Aminah', 'alamat_rt' => 'RT 01', 'no_hp_ortu' => '081234567890', 'bb_lahir' => 3.2, 'pb_lahir' => 50, 'status_ekonomi' => 'Nongakin'],
            ['nik' => '3201010000000002', 'nama_balita' => 'Siti Aisyah', 'tgl_lahir' => '2023-05-20', 'jenis_kelamin' => 'P', 'nama_ortu' => 'Budi Santoso', 'alamat_rt' => 'RT 02', 'no_hp_ortu' => '081234567891', 'bb_lahir' => 2.8, 'pb_lahir' => 48, 'status_ekonomi' => 'Gakin'],
            ['nik' => '3201010000000003', 'nama_balita' => 'Reza Fahlevi', 'tgl_lahir' => '2021-11-10', 'jenis_kelamin' => 'L', 'nama_ortu' => 'Wahyu Hidayat', 'alamat_rt' => 'RT 01', 'no_hp_ortu' => '081234567892', 'bb_lahir' => 3.5, 'pb_lahir' => 52, 'status_ekonomi' => 'Nongakin'],
            ['nik' => '3201010000000004', 'nama_balita' => 'Rina Melati', 'tgl_lahir' => '2024-02-28', 'jenis_kelamin' => 'P', 'nama_ortu' => 'Joko Anwar', 'alamat_rt' => 'RT 03', 'no_hp_ortu' => '081234567893', 'bb_lahir' => 3.0, 'pb_lahir' => 49, 'status_ekonomi' => 'Nongakin'],
            ['nik' => '3201010000000005', 'nama_balita' => 'Dimas Anggara', 'tgl_lahir' => '2023-08-05', 'jenis_kelamin' => 'L', 'nama_ortu' => 'Andi Wijaya', 'alamat_rt' => 'RT 02', 'no_hp_ortu' => '081234567894', 'bb_lahir' => 2.9, 'pb_lahir' => 47, 'status_ekonomi' => 'Gakin'],
        ];

        foreach ($balitas as $b) {
            \App\Models\Balita::create($b);
        }
    }
}
