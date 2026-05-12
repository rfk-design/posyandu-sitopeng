<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemeriksaan;
use App\Traits\LogsActivity;
use Barryvdh\DomPDF\Facade\Pdf;

class ArsipController extends Controller
{
    use LogsActivity;

    public function index(Request $request)
    {
        $query = Pemeriksaan::with('balita')->where('is_archived', true);
        
        if ($request->filled('tahun')) {
            $query->whereYear('tgl_periksa', $request->tahun);
        }

        $arsip = $query->orderBy('tgl_periksa', 'desc')->paginate(20);
        return view('arsip.index', compact('arsip'));
    }

    public function tutupBuku(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer|min:2000|max:2099',
        ]);

        $year = $request->tahun;
        $pemeriksaans = Pemeriksaan::with('balita')
            ->whereYear('tgl_periksa', $year)
            ->where('is_archived', false)
            ->get();

        if ($pemeriksaans->isEmpty()) {
            return back()->with('error', 'Tidak ada data aktif di tahun ' . $year . ' untuk diarsipkan.');
        }

        $this->logActivity('Melakukan Tutup Buku & Arsip Tahun ' . $year);

        // Generate PDF as backup
        $pdf = Pdf::loadView('pemeriksaan.cetak_pdf', ['pemeriksaans' => $pemeriksaans]);
        
        // Update records to archived
        Pemeriksaan::whereYear('tgl_periksa', $year)
            ->where('is_archived', false)
            ->update(['is_archived' => true]);

        return $pdf->download("Arsip_Tahunan_{$year}.pdf");
    }
}
