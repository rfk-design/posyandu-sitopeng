<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Balita;
use App\Models\Pemeriksaan;

class WargaController extends Controller
{
    public function dashboard()
    {
        // Lindungi Route: Cek Session (Satpam Dashboard)
        if (!session()->has('warga_id')) {
            return redirect('/#area-login-warga')->with('error', 'Silakan login menggunakan Nomor KMS dan PIN terlebih dahulu.');
        }

        $balita = Balita::with(['pemeriksaans' => function($q) {
                            $q->orderBy('tgl_periksa', 'asc');
                        }])
                        ->find(session('warga_id'));

        // Jika data balita tidak ada (misal dihapus kader), hapus session dan tendang ke login
        if (!$balita) {
            session()->forget(['warga_id', 'warga_nama']);
            return redirect('/#area-login-warga')->with('error', 'Data akun warga tidak ditemukan atau telah dihapus.');
        }

        // 1. Ambil Data Tren & Status Terakhir
        $latest = $balita->pemeriksaans->last();
        $status_gizi = $latest->status_gizi ?? 'Gizi Baik';
        $status_bb = $latest->status_bb ?? 'B';
        
        // Warna & Icon Berdasarkan Status Gizi (Z-Score)
        $warna_gizi = 'success';
        $icon_gizi = 'fa-smile-beam';
        $pesan_gizi = 'Tumbuh kembang Ananda terpantau baik. Pertahankan asupan nutrisinya!';

        if (in_array($status_gizi, ['Obesitas', 'Gizi Buruk', 'Risiko Gizi Buruk', 'Gizi Buruk / BGM'])) {
            $warna_gizi = 'danger';
            $icon_gizi = ($status_gizi == 'Obesitas') ? 'fa-face-frown-open' : 'fa-face-frown';
            $pesan_gizi = "Waspada: Status gizi Ananda masuk kategori $status_gizi. Segera konsultasikan ke petugas!";
        } elseif (in_array($status_gizi, ['Gizi Lebih', 'Gizi Kurang'])) {
            $warna_gizi = 'warning';
            $icon_gizi = 'fa-face-meh';
            $pesan_gizi = "Perhatian: Status gizi Ananda masuk kategori $status_gizi. Pastikan pola makan dan asupan nutrisi seimbang.";
        }

        // Hitung Selisih untuk Alert Tren
        $riwayat = Pemeriksaan::where('balita_id', $balita->id)
                    ->orderBy('tgl_periksa', 'desc')
                    ->take(2)
                    ->get();
        
        $selisih = 0;
        if ($riwayat->count() >= 2) {
            $selisih = ($riwayat[0]->bb - $riwayat[1]->bb) * 1000; // Gram
        }

        // Variabel untuk evaluasi BB (KMS Alert)
        $evaluasiBB = [
            'status' => in_array($status_bb, ['N', 'B']) ? 'N' : 'T',
            'delta' => $selisih,
            'target' => 200, 
            'pesan' => $pesan_gizi
        ];

        // Health Status Logic for Alerts
        $isStunting = ($latest && in_array($latest->status_stunting, ['Stunting', 'Pendek', 'Sangat Pendek', 'Risiko Stunting']));
        $isRisikoGizi = ($latest && in_array($latest->status_bb, ['2T', 'BGM']));
        $isPerluPantauan = ($latest && $latest->status_bb == 'T');

        return view('warga.dashboard', compact('balita', 'evaluasiBB', 'status_gizi', 'warna_gizi', 'icon_gizi', 'isStunting', 'isRisikoGizi', 'isPerluPantauan'));
    }

    public function show(Request $request)
    {
        // Sembunyikan pencarian publik, arahkan ke login
        return redirect('/#area-login-warga');
    }
}
