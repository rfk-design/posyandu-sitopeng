<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Balita;
use App\Models\Pemeriksaan;
use App\Models\Ibu;
use App\Models\Pengaturan;
use App\Models\User;
use Carbon\Carbon;

use App\Traits\LogsActivity;

class LaporanF1Controller extends Controller
{
    use LogsActivity;
    public function cetak(Request $request)
    {
        $bulan = $request->input('bulan', Carbon::now()->format('Y-m'));
        $startDate = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $bulan)->endOfMonth();

        // Ambil data balita yang sudah terdaftar sampai bulan laporan
        // 1. Ambil data balita yang sudah terdaftar sampai akhir bulan ini
        // Termasuk yang tanggal_daftar-nya kosong (asumsi data lama)
        $balitas = Balita::where(function($q) use ($endDate) {
            $q->where('tanggal_daftar', '<=', $endDate->format('Y-m-d'))
              ->orWhereNull('tanggal_daftar');
        })->get();
        
        // 2. Ambil semua pemeriksaan di bulan ini
        $pemeriksaans = Pemeriksaan::with('balita')->whereBetween('tgl_periksa', [$startDate, $endDate])->get();

        // Helper function for calculations per age group
        $calcByAge = function ($gender, $minAge, $maxAge) use ($balitas, $pemeriksaans, $startDate, $endDate) {
            // Pastikan gender adalah string bersih 'L' atau 'P'
            $gender = trim(strtoupper($gender));

            // Filter balita terdaftar: Hitung umur berdasarkan AWAL BULAN laporan (startDate)
            // Gunakan unique('nik') untuk audit kebersihan data (Baris 1 & 2)
            $balitaGroup = $balitas->filter(function($b) use ($gender, $startDate, $minAge, $maxAge) {
                if (!$b->tgl_lahir) return false;
                $birthDate = Carbon::parse($b->tgl_lahir);
                
                // Jika lahir setelah awal bulan, dia adalah balita baru di bulan ini (belum masuk hitungan S awal)
                if ($birthDate->gt($startDate)) return false;

                $umur = $b->getUmurBulan($startDate);
                
                // Kriteria: Gender, Umur dalam range, dan Belum Lulus (> 59 bln di awal bulan diabaikan)
                return strval($b->jenis_kelamin) === $gender && $umur >= $minAge && $umur <= $maxAge && $umur <= 59;
            })->unique('nik');

            // Unikkan pemeriksaan berdasarkan balita_id
            $uniquePemeriksaans = $pemeriksaans->unique('balita_id');

            // Filter pemeriksaan: Tetap hitung semua yang datang, tapi kategorikan umur berdasarkan startDate agar sinkron
            $pemeriksaanGroup = $uniquePemeriksaans->filter(function ($p) use ($gender, $startDate, $minAge, $maxAge) {
                if (!$p->balita->tgl_lahir) return false;
                $birthDate = Carbon::parse($p->balita->tgl_lahir);
                
                $umur = $p->balita->getUmurBulan($startDate);
                return strval($p->balita->jenis_kelamin) === $gender && $umur >= $minAge && $umur <= $maxAge;
            });

            // 1. S (Semua balita terdaftar)
            $S = $balitaGroup->count();
            
            // 3-6. Status BB
            $N = $pemeriksaanGroup->where('status_bb', 'N')->count();
            $T = $pemeriksaanGroup->whereIn('status_bb', ['T', '2T'])->count();
            $O = $pemeriksaanGroup->where('status_bb', 'O')->count();
            $B = $pemeriksaanGroup->where('status_bb', 'B')->count();
            
            // 7. D (Total ditimbang)
            $D = $N + $T + $O + $B;

            // 2. K (Punya KMS)
            $K = max($S, $D); 

            // 8. S:36 (Khusus kelompok 25-36)
            // Menggunakan perhitungan umur STRICT (Presisi)
            $S36 = 0;
            if ($minAge == 25 && $maxAge == 36) {
                $S36 = $balitaGroup->filter(function ($b) use ($pemeriksaanGroup, $endDate) {
                    // Tentukan tanggal target: Gunakan waktu sekarang jika di bulan laporan, atau akhir bulan jika lampau
                    $targetDate = now()->isSameMonth($endDate) ? now() : $endDate;
                    
                    // 1. Cek apakah ada data pemeriksaan di bulan ini dengan umur_bulan = 36
                    // Ini adalah sumber data paling akurat karena dihitung saat penimbangan
                    $checkup = $pemeriksaanGroup->where('balita_id', $b->id)->first();
                    if ($checkup) {
                        return (int)$checkup->umur_bulan === 36;
                    }

                    // Gunakan logika umur kalender terhadap targetDate
                    $umurStrict = $b->getUmurBulan($targetDate);
                    
                    return $umurStrict === 36;
                })->count();
            }

            // 9. L:36 (Khusus kelompok 25-36) - HARUS TEPAT 36 BULAN SAAT DIPERIKSA & BB >= 11.5
            $L36 = 0;
            if ($minAge == 25 && $maxAge == 36) {
                $L36 = $pemeriksaanGroup->where('umur_bulan', 36)->where('bb', '>=', 11.5)->count();
            }

            // 10. - (Tidak hadir)
            // Sesuai instruksi: Baris 10 = Baris 2 (K) - Baris 7 (D)
            $TidakHadir = max(0, $K - $D);

            // 11. BGM
            $BGM = $pemeriksaanGroup->where('status_bgm', true)->count();
            
            // 12. 2T: Balita tidak naik 2x berturut-turut (Bulan ini T/2T AND Bulan lalu T/2T)
            // Sesuai instruksi: Cek riwayat berjenjang lintas bulan (Mei & April)
            $DuaT = 0;
            $uniqueBalitaIds = $pemeriksaanGroup->pluck('balita_id')->unique();
            
            foreach ($uniqueBalitaIds as $balitaId) {
                // Ambil data pemeriksaan terbaru bulan ini untuk balita tersebut
                $pCurrent = $pemeriksaanGroup->where('balita_id', $balitaId)->sortByDesc('tgl_periksa')->first();
                
                if ($pCurrent && in_array($pCurrent->status_bb, ['T', '2T'])) {
                    // Cari data di bulan sebelumnya
                    $prevMonthStart = $startDate->copy()->subMonth()->startOfMonth()->format('Y-m-d');
                    $prevMonthEnd = $startDate->copy()->subMonth()->endOfMonth()->format('Y-m-d');
                    
                    $hasPrevT = Pemeriksaan::where('balita_id', $balitaId)
                        ->whereBetween('tgl_periksa', [$prevMonthStart, $prevMonthEnd])
                        ->whereIn('status_bb', ['T', '2T'])
                        ->exists();
                        
                    if ($hasPrevT) {
                        $DuaT++;
                    }
                }
            }

            // Status Gizi
            $GiziBuruk = $pemeriksaanGroup->filter(function($p) {
                return in_array($p->status_gizi, ['Gizi Buruk', 'Gizi Buruk / BGM']);
            })->count();
            $GiziKurang = $pemeriksaanGroup->where('status_gizi', 'Gizi Kurang')->count();
            $GiziBaik = $pemeriksaanGroup->filter(function($p) {
                return in_array($p->status_gizi, ['Gizi Baik', null]);
            })->count();
            $GiziLebih = $pemeriksaanGroup->filter(function($p) {
                return in_array($p->status_gizi, ['Risiko Gizi Lebih', 'Obesitas', 'Gizi Lebih']);
            })->count();

            // 17. Gakin (Balita dari Keluarga Miskin)
            $Gakin = $balitaGroup->filter(function($b) {
                return $b->is_gakin == 1 || $b->status_ekonomi === 'Gakin';
            })->count();

            return [$S, $K, $N, $T, $O, $B, $D, $S36, $L36, $TidakHadir, $BGM, $DuaT, $GiziBuruk, $GiziKurang, $GiziBaik, $GiziLebih, $Gakin];
        };

        $ageGroups = [
            '0_12' => [0, 12],
            '13_24' => [13, 24],
            '25_36' => [25, 36],
            '37_59' => [37, 59],
        ];

        $rekap = [];
        foreach ($ageGroups as $key => $range) {
            $rekap[$key]['L'] = $calcByAge('L', $range[0], $range[1]);
            $rekap[$key]['P'] = $calcByAge('P', $range[0], $range[1]);
        }

        // Hitung Total Akhir untuk baris bawah (1-17)
        $grandTotal = array_fill(0, 17, 0);
        foreach ($rekap as $g) {
            for ($i = 0; $i < 17; $i++) {
                $grandTotal[$i] += ($g['L'][$i] + $g['P'][$i]);
            }
        }

        // --- B. INDIKATOR KHUSUS (18-24) - Berdiri Sendiri ---
        $targetDate = now()->isSameMonth($endDate) ? now() : $endDate;
        
        $khusus = [
            'bayi_6_bln' => [
                'L' => $balitas->filter(function($b) use ($targetDate) {
                    return $b->getUmurBulan($targetDate) === 6 && $b->jenis_kelamin == 'L';
                })->count(),
                'P' => $balitas->filter(function($b) use ($targetDate) {
                    return $b->getUmurBulan($targetDate) === 6 && $b->jenis_kelamin == 'P';
                })->count(),
            ],
            'asi_lulus_6_bln' => [
                'L' => $pemeriksaans->filter(function($p) use ($targetDate) {
                    return $p->balita->getUmurBulan($targetDate) === 6 && $p->asi_eksklusif == 1 && $p->balita->jenis_kelamin == 'L';
                })->count(),
                'P' => $pemeriksaans->filter(function($p) use ($targetDate) {
                    return $p->balita->getUmurBulan($targetDate) === 6 && $p->asi_eksklusif == 1 && $p->balita->jenis_kelamin == 'P';
                })->count(),
            ],
            'asi_0_6_bln' => [
                'L' => $pemeriksaans->filter(function($p) use ($targetDate) {
                    return $p->balita->getUmurBulan($targetDate) <= 6 && $p->asi_eksklusif == 1 && $p->balita->jenis_kelamin == 'L';
                })->count(),
                'P' => $pemeriksaans->filter(function($p) use ($targetDate) {
                    return $p->balita->getUmurBulan($targetDate) <= 6 && $p->asi_eksklusif == 1 && $p->balita->jenis_kelamin == 'P';
                })->count(),
            ],
            'bayi_6_12_bln' => [
                'L' => $balitas->filter(function($b) use ($targetDate) {
                    $u = $b->getUmurBulan($targetDate);
                    return $u >= 6 && $u <= 12 && $b->jenis_kelamin == 'L';
                })->count(),
                'P' => $balitas->filter(function($b) use ($targetDate) {
                    $u = $b->getUmurBulan($targetDate);
                    return $u >= 6 && $u <= 12 && $b->jenis_kelamin == 'P';
                })->count(),
            ],
            'vit_a_biru' => [
                'L' => $pemeriksaans->filter(function($p) use ($targetDate) {
                    $u = $p->balita->getUmurBulan($targetDate);
                    return $u >= 6 && $u <= 12 && $p->vit_a == 'Biru' && $p->balita->jenis_kelamin == 'L';
                })->count(),
                'P' => $pemeriksaans->filter(function($p) use ($targetDate) {
                    $u = $p->balita->getUmurBulan($targetDate);
                    return $u >= 6 && $u <= 12 && $p->vit_a == 'Biru' && $p->balita->jenis_kelamin == 'P';
                })->count(),
            ],
            'vit_a_merah' => [
                'L' => $pemeriksaans->filter(function($p) use ($targetDate) {
                    $u = $p->balita->getUmurBulan($targetDate);
                    return $u >= 13 && $u <= 59 && $p->vit_a == 'Merah' && $p->balita->jenis_kelamin == 'L';
                })->count(),
                'P' => $pemeriksaans->filter(function($p) use ($targetDate) {
                    $u = $p->balita->getUmurBulan($targetDate);
                    return $u >= 13 && $u <= 59 && $p->vit_a == 'Merah' && $p->balita->jenis_kelamin == 'P';
                })->count(),
            ],
            'ibu_nifas_vit_a' => [
                'L' => 0,
                'P' => \App\Models\IbuNifasPeriksaan::where('status_nifas', true)
                    ->where(function($q) {
                        $q->whereNotNull('tgl_vit_a_1')->orWhereNotNull('tgl_vit_a_2');
                    })
                    ->whereYear('tgl_periksa', $startDate->year)
                    ->whereMonth('tgl_periksa', $startDate->month)
                    ->count(),
            ],
        ];

        // Data BGM untuk Bagian IV
        $bgmList = $pemeriksaans->filter(function ($p) {
            return $p->status_bgm == true || $p->status_gizi == 'Gizi Buruk / BGM';
        });

        $labels = [
            "(S) Semua Balita terdaftar",
            "(K) Balita punya KMS",
            "(N) Balita yang Naik BB-nya",
            "(T) Balita yang Tidak Naik BB / Tetap / Turun",
            "(O) Balita bulan ini timbang, bulan lalu tidak",
            "(B) Balita yang Baru pertama kali timbang",
            "(D) Total Balita ditimbang bulan ini (N+T+O+B)",
            "(S:36) Balita berumur 36 bulan",
            "(L) Balita berumur 36 bulan dengan BB >= 11,5 kg",
            "(-) Balita Tidak Hadir (K - D)",
            "(BGM) Balita Bawah Garis Merah",
            "(2T) Balita tidak naik 2x berturut-turut",
            "Balita berstatus Gizi Buruk",
            "Balita berstatus Gizi Kurang",
            "Balita berstatus Gizi Baik",
            "Balita berstatus Gizi Lebih",
            "Balita dari Keluarga Miskin (Gakin)",
        ];

        $labelsKhusus = [
            "Bayi berumur 6 bulan",
            "Bayi yang mendapat ASI Eksklusif (Lulus 6 Bulan)",
            "Bayi ASI Eksklusif (Usia 0-6 Bulan)",
            "Bayi berumur 6-12 bulan",
            "Bayi 6-12 bulan mendapat Vitamin A (Kapsul Biru)",
            "Balita 13-59 bulan mendapat Vitamin A (Kapsul Merah)",
            "Ibu Nifas mendapat Vitamin A pemberian 1 & 2",
        ];

        $pengaturan = Pengaturan::first() ?? new Pengaturan([
            'nama_posyandu' => 'Posyandu Cempaka II',
            'kelurahan' => 'Kalijaga',
            'petugas_pembina' => 'Bd. Nukke',
            'ketua_posyandu' => 'Susanti'
        ]);

        $barangGizis = \App\Models\BarangGizi::orderBy('nama_barang', 'asc')->get();
        $jumlah_kader = $pengaturan->jumlah_kader_manual ?? 0;

        $this->logActivity('Mencetak Laporan F1/GIZI bulan: ' . $bulan);
        return view('laporan.cetak_f1', compact('bulan', 'labels', 'labelsKhusus', 'rekap', 'grandTotal', 'khusus', 'bgmList', 'pengaturan', 'barangGizis', 'jumlah_kader'));
    }
}
