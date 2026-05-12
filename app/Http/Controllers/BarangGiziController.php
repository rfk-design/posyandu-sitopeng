<?php

namespace App\Http\Controllers;

use App\Models\BarangGizi;
use Illuminate\Http\Request;

use App\Traits\LogsActivity;

class BarangGiziController extends Controller
{
    use LogsActivity;
    public function index()
    {
        $barangGizis = BarangGizi::orderBy('nama_barang', 'asc')->get();
        return view('barang_gizi.index', compact('barangGizis'));
    }

    public function create()
    {
        return view('barang_gizi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'sisa_bulan_lalu' => 'required|integer|min:0',
            'diterima_bulan_ini' => 'required|integer|min:0',
            'dikeluarkan_bulan_ini' => 'required|integer|min:0',
        ]);

        $validated['sisa_bulan_ini'] = ($validated['sisa_bulan_lalu'] + $validated['diterima_bulan_ini']) - $validated['dikeluarkan_bulan_ini'];

        $barang = BarangGizi::create($validated);
        $this->logActivity('Menambahkan stok barang gizi: ' . $barang->nama_barang, $barang);

        return redirect()->route('barang-gizi.index')->with('success', 'Data Barang Gizi berhasil ditambahkan.');
    }

    public function edit(BarangGizi $barangGizi)
    {
        return view('barang_gizi.edit', compact('barangGizi'));
    }

    public function update(Request $request, BarangGizi $barangGizi)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'sisa_bulan_lalu' => 'required|integer|min:0',
            'diterima_bulan_ini' => 'required|integer|min:0',
            'dikeluarkan_bulan_ini' => 'required|integer|min:0',
        ]);

        $validated['sisa_bulan_ini'] = ($validated['sisa_bulan_lalu'] + $validated['diterima_bulan_ini']) - $validated['dikeluarkan_bulan_ini'];

        $barangGizi->update($validated);
        $this->logActivity('Mengubah stok barang gizi: ' . $barangGizi->nama_barang, $barangGizi);

        return redirect()->route('barang-gizi.index')->with('success', 'Data Barang Gizi berhasil diperbarui.');
    }

    public function destroy(BarangGizi $barangGizi)
    {
        $this->logActivity('Menghapus data barang gizi: ' . $barangGizi->nama_barang);
        $barangGizi->delete();
        return redirect()->route('barang-gizi.index')->with('success', 'Data Barang Gizi berhasil dihapus.');
    }

    public function cetakPdf(Request $request)
    {
        $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer',
        ]);

        $barangGizis = BarangGizi::whereMonth('created_at', $request->bulan)
                                ->whereYear('created_at', $request->tahun)
                                ->orderBy('nama_barang', 'asc')
                                ->get();

        if ($barangGizis->isEmpty()) {
            return back()->with('error', 'Data Barang Gizi tidak ditemukan pada periode tersebut.');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('barang_gizi.cetak_pdf', [
            'barangGizis' => $barangGizis,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'pengaturan' => \App\Models\Pengaturan::first()
        ]);

        return $pdf->stream('Laporan_Barang_Gizi_' . $request->bulan . '_' . $request->tahun . '.pdf');
    }
}
