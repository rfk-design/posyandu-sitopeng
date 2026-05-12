<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PelayananKb;
use App\Models\Ibu;
use App\Traits\LogsActivity;
use Barryvdh\DomPDF\Facade\Pdf;

class PelayananKbController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $kbs = PelayananKb::with('ibu')->orderBy('tgl_kunjungan', 'desc')->get();
        return view('pelayanan_kb.index', compact('kbs'));
    }

    public function create()
    {
        $ibus = Ibu::orderBy('nama_ibu', 'asc')->get();
        return view('pelayanan_kb.create', compact('ibus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ibu_id' => 'nullable|exists:ibus,id',
            'nama_ibu' => 'required_without:ibu_id|nullable|string',
            'nik' => 'nullable|string',
            'tgl_kunjungan' => 'required|date',
            'jenis_kb' => 'required|string',
        ]);

        // Jika ibu_id dipilih, ambil nama_ibu dari master
        if ($request->filled('ibu_id')) {
            $ibu = Ibu::find($request->ibu_id);
            $validated['nama_ibu'] = $ibu->nama_ibu;
            $validated['nik'] = $ibu->nik;
        }

        $kb = PelayananKb::create($validated);
        $this->logActivity('Mencatat Pelayanan KB: ' . ($kb->nama_ibu ?? $kb->ibu->nama_ibu), $kb);
        return redirect()->route('pelayanan-kb.index')->with('success', 'Data Pelayanan KB berhasil dicatat.');
    }

    public function edit(PelayananKb $pelayananKb)
    {
        $ibus = Ibu::orderBy('nama_ibu', 'asc')->get();
        return view('pelayanan_kb.edit', compact('pelayananKb', 'ibus'));
    }

    public function update(Request $request, PelayananKb $pelayananKb)
    {
        $validated = $request->validate([
            'ibu_id' => 'nullable|exists:ibus,id',
            'nama_ibu' => 'required_without:ibu_id|nullable|string',
            'nik' => 'nullable|string',
            'tgl_kunjungan' => 'required|date',
            'jenis_kb' => 'required|string',
        ]);

        if ($request->filled('ibu_id')) {
            $ibu = Ibu::find($request->ibu_id);
            $validated['nama_ibu'] = $ibu->nama_ibu;
            $validated['nik'] = $ibu->nik;
        }

        $pelayananKb->update($validated);
        $this->logActivity('Mengubah Data Pelayanan KB: ' . ($pelayananKb->nama_ibu ?? $pelayananKb->ibu->nama_ibu), $pelayananKb);
        return redirect()->route('pelayanan-kb.index')->with('success', 'Data Pelayanan KB berhasil diperbarui.');
    }

    public function destroy(PelayananKb $pelayananKb)
    {
        $this->logActivity('Menghapus Data Pelayanan KB: ' . ($pelayananKb->nama_ibu ?? $pelayananKb->ibu->nama_ibu));
        $pelayananKb->delete();
        return redirect()->route('pelayanan-kb.index')->with('success', 'Data Pelayanan KB berhasil dihapus.');
    }

    public function cetakPdf(Request $request)
    {
        $query = PelayananKb::with('ibu')->orderBy('tgl_kunjungan', 'desc');

        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereMonth('tgl_kunjungan', $request->bulan)
                  ->whereYear('tgl_kunjungan', $request->tahun);
        }

        $kbs = $query->get();
        $pdf = Pdf::loadView('pelayanan_kb.cetak_pdf', compact('kbs'));
        return $pdf->stream('Laporan_Pelayanan_KB.pdf');
    }
}
