<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StandarAntropometriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dataL = [
            0 => [2.1, 2.4, 2.9, 3.3, 3.9, 4.3, 5.0],
            6 => [5.7, 6.4, 7.1, 7.9, 8.8, 9.8, 10.8],
            12 => [6.9, 7.7, 8.6, 9.6, 10.8, 12.0, 13.3],
            24 => [8.6, 9.7, 11.0, 12.2, 13.6, 15.0, 16.4],
            36 => [10.0, 11.3, 12.9, 14.3, 16.0, 17.8, 19.7],
            48 => [11.2, 12.7, 14.4, 16.3, 18.4, 20.3, 22.7],
            60 => [12.4, 14.1, 16.0, 18.3, 20.6, 23.0, 25.8]
        ];

        $dataP = [
            0 => [2.1, 2.4, 2.8, 3.2, 3.7, 4.2, 4.8],
            6 => [5.1, 5.7, 6.4, 7.3, 8.2, 9.3, 10.2],
            12 => [6.1, 7.0, 7.8, 8.9, 10.1, 11.5, 12.9],
            24 => [8.1, 9.0, 10.2, 11.5, 12.8, 14.2, 16.0],
            36 => [9.4, 10.8, 12.3, 13.9, 15.5, 17.2, 19.4],
            48 => [10.7, 12.3, 14.1, 16.1, 18.0, 19.9, 22.5],
            60 => [11.9, 13.7, 15.8, 18.2, 20.6, 22.8, 25.8]
        ];

        foreach (['L', 'P'] as $jk) {
            $ref = ($jk == 'L') ? $dataL : $dataP;
            $keys = array_keys($ref);
            
            for ($i = 0; $i <= 60; $i++) {
                // Cari key bawah dan atas
                $lower = 0; $upper = 60;
                foreach ($keys as $k) {
                    if ($k <= $i) $lower = $k;
                    if ($k >= $i) { $upper = $k; break; }
                }

                $val = [];
                if ($lower == $upper) {
                    $val = $ref[$lower];
                } else {
                    $dist = $upper - $lower;
                    $ratio = ($i - $lower) / $dist;
                    for ($j = 0; $j < 7; $j++) {
                        $val[$j] = $ref[$lower][$j] + ($ratio * ($ref[$upper][$j] - $ref[$lower][$j]));
                    }
                }

                \App\Models\StandarAntropometri::create([
                    'jenis_kelamin' => $jk,
                    'umur_bulan' => $i,
                    'sd3m' => $val[0],
                    'sd2m' => $val[1],
                    'sd1m' => $val[2],
                    'median' => $val[3],
                    'sd1p' => $val[4],
                    'sd2p' => $val[5],
                    'sd3p' => $val[6],
                ]);
            }
        }
    }
}
