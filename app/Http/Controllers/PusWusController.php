<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PusWus;
use App\Traits\LogsActivity;
use Barryvdh\DomPDF\Facade\Pdf;

class PusWusController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $data = PusWus::orderBy('tgl_data', 'desc')->get();
        return view('pus_wus.index', compact('data'));
    }

    public function create()
    {
        return view('pus_wus.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tgl_data' => 'required|date',
            'jumlah_pus' => 'required|integer|min:0',
            'jumlah_wus' => 'required|integer|min:0',
        ]);
        $puswus = PusWus::create($validated);
        $this->logActivity('Mencatat Data PUS/WUS', $puswus);
        return redirect()->route('pus-wus.index')->with('success', 'Data PUS/WUS berhasil dicatat.');
    }

    public function edit(PusWus $pusWu)
    {
        return view('pus_wus.edit', compact('pusWu'));
    }

    public function update(Request $request, PusWus $pusWu)
    {
        $validated = $request->validate([
            'tgl_data' => 'required|date',
            'jumlah_pus' => 'required|integer|min:0',
            'jumlah_wus' => 'required|integer|min:0',
        ]);
        $pusWu->update($validated);
        $this->logActivity('Mengubah Data PUS/WUS', $pusWu);
        return redirect()->route('pus-wus.index')->with('success', 'Data PUS/WUS berhasil diperbarui.');
    }

    public function destroy(PusWus $pusWu)
    {
        $this->logActivity('Menghapus Data PUS/WUS');
        $pusWu->delete();
        return redirect()->route('pus-wus.index')->with('success', 'Data PUS/WUS berhasil dihapus.');
    }

    public function cetakPdf(Request $request)
    {
        $query = PusWus::orderBy('tgl_data', 'desc');

        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereMonth('tgl_data', $request->bulan)
                  ->whereYear('tgl_data', $request->tahun);
        }

        $data = $query->get();
        $pdf = Pdf::loadView('pus_wus.cetak_pdf', compact('data'));
        return $pdf->stream('Laporan_Data_PUS_WUS.pdf');
    }
}
