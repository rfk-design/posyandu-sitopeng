<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Pemeriksaan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Traits\LogsActivity;

class PemeriksaanController extends Controller
{
    use LogsActivity;
    public function index(Request $request)
    {
        $bulan = $request->get('bulan', now()->month);
        $tahun = $request->get('tahun', now()->year);

        $query = Pemeriksaan::with('balita')
            ->where('is_archived', false)
            ->whereMonth('tgl_periksa', $bulan)
            ->whereYear('tgl_periksa', $tahun);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('balita', function($q) use ($search) {
                $q->where('nama_balita', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $pemeriksaans = $query->orderBy('tgl_periksa', 'desc')->paginate(20);
        return view('pemeriksaan.index', compact('pemeriksaans', 'bulan', 'tahun'));
    }

    public function create()
    {
        $balitas = Balita::orderBy('nama_balita', 'asc')->get();
        return view('pemeriksaan.create', compact('balitas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'balita_id' => 'required|exists:balitas,id',
            'tgl_periksa' => 'required|date',
            'bb' => 'required|numeric|min:0',
            'tb' => 'required|numeric|min:0',
            'lk' => 'required|numeric|min:0',
            'vit_a' => 'required|string|in:Tidak,Biru,Merah',
            'pmt' => 'required|boolean',
            'status_asi' => 'required|boolean',
        ]);

        $balita = Balita::find($validated['balita_id']);
        $tglPeriksa = Carbon::parse($validated['tgl_periksa']);
        $umurBulan = $balita->getUmurBulan($tglPeriksa);
        $validated['umur_bulan'] = $umurBulan;

        // Sync backward compatibility fields
        $validated['asi_eksklusif'] = $validated['status_asi'];
        $validated['status_vit_a'] = ($validated['vit_a'] !== 'Tidak');

        // 1. Logika Status BB Otomatis
        $previous = Pemeriksaan::where('balita_id', $validated['balita_id'])
            ->where('tgl_periksa', '<', $tglPeriksa->format('Y-m-d'))
            ->orderBy('tgl_periksa', 'desc')
            ->first();

        $status_bb = 'B';
        $warning = null;

        if ($previous) {
            $prevDate = Carbon::parse($previous->tgl_periksa);
            $kbmTable = [
                0 => 0.8, 1 => 0.9, 2 => 0.8, 3 => 0.6, 4 => 0.5, 5 => 0.4,
                6 => 0.3, 7 => 0.3, 8 => 0.3, 9 => 0.3, 10 => 0.3, 11 => 0.3,
                12 => 0.2 
            ];

            $umurSekarang = $validated['umur_bulan'];
            $kbmTarget = ($umurSekarang <= 11) ? ($kbmTable[$umurSekarang] ?? 0.2) : 0.2;

            // Logika 'O' (Bulan Lalu Kosong): 
            // Cek selisih bulan secara absolut menggunakan startOfMonth
            $diffInMonths = (int) $prevDate->copy()->startOfMonth()->diffInMonths($tglPeriksa->copy()->startOfMonth());

            if ($diffInMonths > 1) {
                $status_bb = 'O'; 
            } else {
                $kenaikan = $validated['bb'] - $previous->bb;
                if ($kenaikan >= $kbmTarget) {
                    $status_bb = 'N';
                } else {
                    // Cek apakah 2T (Jika sebelumnya sudah T atau 2T)
                    $status_bb = in_array($previous->status_bb, ['T', '2T']) ? '2T' : 'T';
                }
            }

            // Validasi Kenaikan BB Ekstrem
            if (abs($validated['bb'] - $previous->bb) > 4) {
                $warning = "⚠️ Peringatan: Perubahan BB sangat ekstrem (" . ($validated['bb'] - $previous->bb) . " kg). Pastikan timbangan dan input data sudah benar.";
            }
        }

        $validated['status_bb'] = $status_bb;
        
        // 2. Logika Stunting (TB/U) Berdasarkan Standar Kemenkes
        // Pastikan umur dibulatkan ke bawah (floor) untuk akurasi index
        $statusStunting = $this->hitungStatusStunting($balita->jenis_kelamin, $umurBulan, $validated['tb']);
        $validated['status_stunting'] = (string) trim($statusStunting);

        $validated['status_gizi'] = $this->hitungStatusGizi($balita, $umurBulan, $validated['bb']);
        
        // Cek BGM untuk flag boolean (<-3 SD)
        $validated['status_bgm'] = ($validated['status_gizi'] == 'Gizi Buruk / BGM');

        $pemeriksaan = Pemeriksaan::create($validated);
        $this->logActivity('Menambahkan data pemeriksaan balita: ' . $balita->nama_balita, $pemeriksaan);

        $msg = "Pemeriksaan berhasil disimpan.<br>BB: <b>{$status_bb}</b> | Gizi: <b>{$validated['status_gizi']}</b>";
        return redirect()->back()->with('success', $msg);
    }

    public function hitungStatusStunting($jk, $umurBulan, $tb)
    {
        // Data Standar Antropometri TB/U WHO
        // Format: [umur => [Median, -2SD, -3SD]]
        $standarL = [
            0 => [49.9, 46.1, 44.2], 6 => [67.6, 63.3, 61.2], 12 => [75.7, 71.0, 68.6],
            24 => [87.1, 81.0, 78.0], 36 => [96.1, 89.2, 85.8], 48 => [103.3, 94.9, 91.2],
            60 => [110.0, 100.7, 96.0]
        ];
        $standarP = [
            0 => [49.1, 45.4, 43.6], 6 => [65.7, 61.2, 58.9], 12 => [74.0, 68.9, 66.3],
            24 => [85.7, 80.0, 77.1], 36 => [95.1, 87.7, 84.1], 48 => [102.7, 94.1, 90.0],
            60 => [109.4, 99.9, 95.2]
        ];

        $data = ($jk == 'L') ? $standarL : $standarP;

        // Cari index umur terdekat (pembulatan ke bawah)
        $keys = array_keys($data);
        $umurRef = 0;
        foreach ($keys as $key) {
            if ($umurBulan >= $key) $umurRef = $key;
        }

        $valMedian = $data[$umurRef][0];
        $minTB = $data[$umurRef][1]; // Nilai -2SD
        $extremeTB = $data[$umurRef][2]; // Nilai -3SD

        if ($tb < $extremeTB) {
            return 'Sangat Pendek';
        } elseif ($tb < $minTB) {
            return 'Pendek';
        } else {
            return 'Normal';
        }
    }

    public function hitungStatusGizi($balita, $umurBulan, $bb)
    {
        // Ambil standar presisi dari database
        $standard = \App\Models\StandarAntropometri::where('jenis_kelamin', $balita->jenis_kelamin)
            ->where('umur_bulan', $umurBulan)
            ->first();

        if (!$standard) {
            // Fallback jika data bulan spesifik tidak ada, cari yang terdekat
            $standard = \App\Models\StandarAntropometri::where('jenis_kelamin', $balita->jenis_kelamin)
                ->orderByRaw("ABS(umur_bulan - $umurBulan) ASC")
                ->first();
        }

        if (!$standard) return 'Data Standar Tidak Ditemukan';

        $valPlus3SD  = (float)$standard->sd3p;
        $valPlus2SD  = (float)$standard->sd2p;
        $valPlus1SD  = (float)$standard->sd1p;
        $valMedian   = (float)$standard->median;
        $valMinus1SD = (float)$standard->sd1m;
        $valMinus2SD = (float)$standard->sd2m;
        $valMinus3SD = (float)$standard->sd3m;

        // Hitung Z-Score BB/U
        if ($bb >= $valMedian) {
            $sd_unit = $valPlus1SD - $valMedian;
        } else {
            $sd_unit = $valMedian - $valMinus1SD;
        }
        
        $z_score = ($bb - $valMedian) / ($sd_unit ?: 1);

        // Klasifikasi Status Gizi (BB/U)
        if ($z_score < -3 || $bb < $valMinus3SD) {
            return 'Gizi Buruk / BGM';
        } elseif ($z_score >= -3 && $z_score < -2) {
            return 'Gizi Kurang';
        } elseif ($z_score >= -2 && $z_score <= 1) {
            return 'Gizi Baik';
        } elseif ($z_score > 1 && $z_score <= 2) {
            return 'Risiko Gizi Lebih';
        } else {
            return 'Gizi Lebih';
        }
    }

    public function update(Request $request, Pemeriksaan $pemeriksaan)
    {
        $validated = $request->validate([
            'balita_id' => 'required|exists:balitas,id',
            'tgl_periksa' => 'required|date',
            'bb' => 'required|numeric|min:0',
            'tb' => 'required|numeric|min:0',
            'lk' => 'required|numeric|min:0',
            'vit_a' => 'required|string|in:Tidak,Biru,Merah',
            'pmt' => 'required|boolean',
            'status_asi' => 'required|boolean',
        ]);

        $balita = Balita::find($validated['balita_id']);
        $tglPeriksa = Carbon::parse($validated['tgl_periksa']);
        $umurBulan = $pemeriksaan->balita->getUmurBulan($tglPeriksa);
        $validated['umur_bulan'] = $umurBulan;

        // Sync backward compatibility fields
        $validated['asi_eksklusif'] = $validated['status_asi'];
        $validated['status_vit_a'] = ($validated['vit_a'] !== 'Tidak');

        // Logika Status BB
        $previous = Pemeriksaan::where('balita_id', $validated['balita_id'])
            ->where('tgl_periksa', '<', $tglPeriksa->format('Y-m-d'))
            ->where('id', '!=', $pemeriksaan->id)
            ->orderBy('tgl_periksa', 'desc')
            ->first();

        $status_bb = 'B';
        if ($previous) {
            $prevDate = Carbon::parse($previous->tgl_periksa);
            
            // Logika 'O' (Bulan Lalu Kosong) yang sama dengan store
            $diffInMonths = (int) $prevDate->copy()->startOfMonth()->diffInMonths($tglPeriksa->copy()->startOfMonth());

            if ($diffInMonths > 1) {
                $status_bb = 'O';
            } else {
                $status_bb = ($validated['bb'] > $previous->bb) ? 'N' : 'T';
            }
        }

        $validated['status_bb'] = $status_bb;

        // 2. Logika Stunting (TB/U) Berdasarkan Standar Kemenkes
        // Pastikan umur dibulatkan ke bawah (floor) untuk akurasi index
        $statusStunting = $this->hitungStatusStunting($balita->jenis_kelamin, $umurBulan, $validated['tb']);
        $validated['status_stunting'] = (string) trim($statusStunting);

        $validated['status_gizi'] = $this->hitungStatusGizi($balita, $umurBulan, $validated['bb']);
        
        // Cek BGM untuk flag boolean (<-3 SD)
        $validated['status_bgm'] = ($validated['status_gizi'] == 'Gizi Buruk / BGM');

        $pemeriksaan->update($validated);
        $this->logActivity('Mengubah data pemeriksaan balita: ' . $balita->nama_balita, $pemeriksaan);

        return redirect()->route('pemeriksaan.index')->with('success', 'Data pemeriksaan berhasil diperbarui.');
    }

    public function show(Pemeriksaan $pemeriksaan)
    {
        $riwayat = Pemeriksaan::where('balita_id', $pemeriksaan->balita_id)
            ->orderBy('tgl_periksa', 'asc')
            ->get();
            
        $kmsData = $this->getKmsDatasets($pemeriksaan->balita->jenis_kelamin);

        return view('pemeriksaan.show', compact('pemeriksaan', 'riwayat', 'kmsData'));
    }

    private function getKmsDatasets($jk)
    {
        $standards = \App\Models\StandarAntropometri::where('jenis_kelamin', $jk)
            ->orderBy('umur_bulan', 'asc')
            ->get();

        $datasets = [
            'sd3m' => [], 'sd2m' => [], 'sd1m' => [], 'median' => [], 
            'sd1p' => [], 'sd2p' => [], 'sd3p' => []
        ];

        foreach ($standards as $s) {
            $datasets['sd3m'][] = ['x' => $s->umur_bulan, 'y' => (float)$s->sd3m];
            $datasets['sd2m'][] = ['x' => $s->umur_bulan, 'y' => (float)$s->sd2m];
            $datasets['sd1m'][] = ['x' => $s->umur_bulan, 'y' => (float)$s->sd1m];
            $datasets['median'][] = ['x' => $s->umur_bulan, 'y' => (float)$s->median];
            $datasets['sd1p'][] = ['x' => $s->umur_bulan, 'y' => (float)$s->sd1p];
            $datasets['sd2p'][] = ['x' => $s->umur_bulan, 'y' => (float)$s->sd2p];
            $datasets['sd3p'][] = ['x' => $s->umur_bulan, 'y' => (float)$s->sd3p];
        }

        return $datasets;
    }

    public function edit(Pemeriksaan $pemeriksaan)
    {
        $balitas = Balita::orderBy('nama_balita', 'asc')->get();
        return view('pemeriksaan.edit', compact('pemeriksaan', 'balitas'));
    }

    public function destroy(Pemeriksaan $pemeriksaan)
    {
        $this->logActivity('Menghapus data pemeriksaan balita ID: ' . $pemeriksaan->id . ' (Balita: ' . $pemeriksaan->balita->nama_balita . ')');
        $pemeriksaan->delete();
        return redirect()->route('pemeriksaan.index')->with('success', 'Data pemeriksaan berhasil dihapus.');
    }

    public function cetakPdf($id)
    {
        $balita = Balita::with(['pemeriksaans' => function($q) {
            $q->orderBy('tgl_periksa', 'asc');
        }])->findOrFail($id);

        // Pastikan Status Gizi & Stunting terisi (fallback jika di DB kosong)
        foreach ($balita->pemeriksaans as $p) {
            if (!$p->status_gizi) {
                $p->status_gizi = $this->hitungStatusGizi($balita, $p->umur_bulan, $p->bb);
            }
            if (!$p->status_stunting) {
                $p->status_stunting = $this->hitungStatusStunting($balita->jenis_kelamin, $p->umur_bulan, $p->tb);
            }
        }

        return view('pemeriksaan.cetak_kms', compact('balita'));
    }
    public function cetakLaporan(Request $request)
    {
        $query = Pemeriksaan::with('balita')->orderBy('tgl_periksa', 'desc');

        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereMonth('tgl_periksa', $request->bulan)
                  ->whereYear('tgl_periksa', $request->tahun);
        }

        $pemeriksaans = $query->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pemeriksaan.cetak_pdf', compact('pemeriksaans'));
        return $pdf->stream('Rekap_Pemeriksaan_Balita.pdf');
    }
}
