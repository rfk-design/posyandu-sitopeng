<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Ibu;
use App\Models\Pemeriksaan;
use App\Models\Pengumuman;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        // Statistik Utama
        $totalBalita = Balita::count();
        $totalIbu = Ibu::count();
        $totalPemeriksaan = Pemeriksaan::whereMonth('tgl_periksa', $now->month)
            ->whereYear('tgl_periksa', $now->year)
            ->count();
        $totalPengumuman = Pengumuman::count();

        // Balita Baru Bulan Ini (Gunakan tanggal_daftar)
        $balitaBaru = Balita::whereMonth('tanggal_daftar', $now->month)
            ->whereYear('tanggal_daftar', $now->year)
            ->count();

        // Statistik Kesehatan Bulan Ini
        $naik_bb = Pemeriksaan::whereMonth('tgl_periksa', $now->month)
            ->whereYear('tgl_periksa', $now->year)
            ->whereIn('status_bb', ['Naik', 'N'])
            ->count();

        $perlu_perhatian = Pemeriksaan::whereIn('id', function($query) {
                $query->select(DB::raw('MAX(id)'))
                      ->from('pemeriksaans')
                      ->groupBy('balita_id');
            })
            ->where(function($q) {
                $q->whereIn('status_bb', ['T', 'Turun'])
                  ->orWhere('status_stunting', 'Stunting')
                  ->orWhere('status_gizi', 'Risiko Gizi Buruk');
            })
            ->count();

        // Data Grafik (6 Bulan Terakhir)
        $chartData = DB::table('pemeriksaans')
            ->select(DB::raw("DATE_FORMAT(tgl_periksa, '%M') as bulan"), DB::raw('count(*) as total'))
            ->groupBy('bulan')
            ->orderBy('tgl_periksa', 'asc') 
            ->limit(6)
            ->get();

        $pemeriksaan_labels = $chartData->pluck('bulan');
        $pemeriksaan_data = $chartData->pluck('total');

        // Daftar Balita Kondisi Mengkhawatirkan (Berdasarkan Pemeriksaan Terakhir)
        $balitaBerisiko = Pemeriksaan::with('balita')
            ->whereIn('id', function($query) {
                $query->select(DB::raw('MAX(id)'))
                      ->from('pemeriksaans')
                      ->groupBy('balita_id');
            })
            ->where(function($q) {
                $q->whereIn('status_gizi', ['Obesitas', 'Gizi Buruk / BGM', 'Gizi Buruk', 'Gizi Kurang', 'Risiko Gizi Buruk'])
                  ->orWhere('status_stunting', 'Stunting');
            })
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'pemeriksaan_labels', 
            'pemeriksaan_data', 
            'totalBalita',
            'totalIbu',
            'totalPemeriksaan',
            'totalPengumuman',
            'balitaBaru',
            'naik_bb', 
            'perlu_perhatian',
            'balitaBerisiko'
        ));
    }
}
