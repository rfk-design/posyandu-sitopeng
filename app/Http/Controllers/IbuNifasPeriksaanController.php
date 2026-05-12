<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IbuNifasPeriksaan;
use App\Models\Ibu;
use App\Traits\LogsActivity;
use Barryvdh\DomPDF\Facade\Pdf;

class IbuNifasPeriksaanController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $nifas = IbuNifasPeriksaan::with('ibu')->orderBy('tgl_periksa', 'desc')->get();
        return view('ibu_nifas.index', compact('nifas'));
    }

    public function create()
    {
        $ibus = Ibu::orderBy('nama_ibu', 'asc')->get();
        return view('ibu_nifas.create', compact('ibus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ibu_id' => 'nullable|exists:ibus,id',
            'nama_ibu' => 'required_without:ibu_id|nullable|string',
            'tgl_periksa' => 'required|date',
            'status_nifas' => 'required|boolean',
            'tgl_vit_a_1' => 'nullable|date',
            'tgl_vit_a_2' => 'nullable|date',
        ]);

        if ($request->filled('ibu_id')) {
            $ibu = Ibu::find($request->ibu_id);
            $validated['nama_ibu'] = $ibu->nama_ibu;
        }

        $nifas = IbuNifasPeriksaan::create($validated);
        $this->logActivity('Mencatat Pemeriksaan Nifas & Vit A: ' . ($nifas->nama_ibu ?? $nifas->ibu->nama_ibu), $nifas);
        return redirect()->route('ibu-nifas.index')->with('success', 'Data Pemeriksaan Nifas berhasil dicatat.');
    }

    public function edit(IbuNifasPeriksaan $ibuNifa)
    {
        $ibus = Ibu::orderBy('nama_ibu', 'asc')->get();
        return view('ibu_nifas.edit', compact('ibuNifa', 'ibus'));
    }

    public function update(Request $request, IbuNifasPeriksaan $ibuNifa)
    {
        $validated = $request->validate([
            'ibu_id' => 'nullable|exists:ibus,id',
            'nama_ibu' => 'required_without:ibu_id|nullable|string',
            'tgl_periksa' => 'required|date',
            'status_nifas' => 'required|boolean',
            'tgl_vit_a_1' => 'nullable|date',
            'tgl_vit_a_2' => 'nullable|date',
        ]);

        if ($request->filled('ibu_id')) {
            $ibu = Ibu::find($request->ibu_id);
            $validated['nama_ibu'] = $ibu->nama_ibu;
        }

        $ibuNifa->update($validated);
        $this->logActivity('Mengubah Data Pemeriksaan Nifas: ' . ($ibuNifa->nama_ibu ?? $ibuNifa->ibu->nama_ibu), $ibuNifa);
        return redirect()->route('ibu-nifas.index')->with('success', 'Data Pemeriksaan Nifas berhasil diperbarui.');
    }

    public function destroy(IbuNifasPeriksaan $ibuNifa)
    {
        $this->logActivity('Menghapus Data Pemeriksaan Nifas: ' . ($ibuNifa->nama_ibu ?? $ibuNifa->ibu->nama_ibu));
        $ibuNifa->delete();
        return redirect()->route('ibu-nifas.index')->with('success', 'Data Pemeriksaan Nifas berhasil dihapus.');
    }

    public function cetakPdf(Request $request)
    {
        $query = IbuNifasPeriksaan::with('ibu')->orderBy('tgl_periksa', 'desc');

        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereMonth('tgl_periksa', $request->bulan)
                  ->whereYear('tgl_periksa', $request->tahun);
        }

        $nifas = $query->get();
        $pdf = Pdf::loadView('ibu_nifas.cetak_pdf', compact('nifas'));
        return $pdf->stream('Laporan_Pemeriksaan_Nifas.pdf');
    }
}
