<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ibu;
use App\Traits\LogsActivity;
use Barryvdh\DomPDF\Facade\Pdf;

class IbuController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $ibus = Ibu::orderBy('nama_ibu', 'asc')->get();
        return view('ibu.index', compact('ibus'));
    }

    public function create()
    {
        return view('ibu.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|string|unique:ibus,nik',
            'nama_ibu' => 'required|string',
            'nama_suami' => 'nullable|string',
            'umur' => 'required|integer|min:10',
            'rt' => 'required|string',
            'alamat' => 'nullable|string',
            'status' => 'nullable|string',
        ]);
        $ibu = Ibu::create($validated);
        $this->logActivity('Menambahkan Master Data Ibu: ' . $ibu->nama_ibu, $ibu);
        return redirect()->route('ibu.index')->with('success', 'Master Data Ibu berhasil ditambahkan.');
    }

    public function edit(Ibu $ibu)
    {
        return view('ibu.edit', compact('ibu'));
    }

    public function update(Request $request, Ibu $ibu)
    {
        $validated = $request->validate([
            'nik' => 'required|string|unique:ibus,nik,' . $ibu->id,
            'nama_ibu' => 'required|string',
            'nama_suami' => 'nullable|string',
            'umur' => 'required|integer|min:10',
            'rt' => 'required|string',
            'alamat' => 'nullable|string',
            'status' => 'nullable|string',
        ]);
        $ibu->update($validated);
        $this->logActivity('Mengubah Master Data Ibu: ' . $ibu->nama_ibu, $ibu);
        return redirect()->route('ibu.index')->with('success', 'Master Data Ibu berhasil diperbarui.');
    }

    public function destroy(Ibu $ibu)
    {
        $this->logActivity('Menghapus Master Data Ibu: ' . $ibu->nama_ibu);
        $ibu->delete();
        return redirect()->route('ibu.index')->with('success', 'Master Data Ibu berhasil dihapus.');
    }

    public function cetakPdf(Request $request)
    {
        $query = Ibu::orderBy('nama_ibu', 'asc');
        
        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereMonth('created_at', $request->bulan)
                  ->whereYear('created_at', $request->tahun);
        }

        $ibus = $query->get();
        $pdf = Pdf::loadView('ibu.cetak_pdf', compact('ibus'));
        return $pdf->stream('Laporan_Master_Data_Ibu.pdf');
    }
}
