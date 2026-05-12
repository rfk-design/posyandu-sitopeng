<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Balita;
use App\Models\Pemeriksaan;
use App\Traits\LogsActivity;
use Barryvdh\DomPDF\Facade\Pdf;

class BalitaController extends Controller
{
    use LogsActivity;

    public function index(Request $request)
    {
        $query = Balita::orderBy('nama_balita', 'asc');
        
        if ($request->filled('search')) {
            $query->where('nama_balita', 'like', '%' . $request->search . '%')
                  ->orWhere('nik', 'like', '%' . $request->search . '%');
        }

        $balitas = $query->get();
        $pengumumans = \App\Models\Pengumuman::orderBy('tanggal_kegiatan', 'desc')->get();
        return view('balita.index', compact('balitas', 'pengumumans'));
    }

    public function create()
    {
        return view('balita.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|string|unique:balitas,nik',
            'nama_balita' => 'required|string',
            'tgl_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'nama_ortu' => 'required|string',
            'alamat_rt' => 'required|string',
            'no_hp_ortu' => 'required|string',
            'bb_lahir' => 'required|numeric|min:0',
            'pb_lahir' => 'required|numeric|min:0',
            'status_ekonomi' => 'required|in:Gakin,Nongakin',
            'tanggal_daftar' => 'required|date',
        ]);

        $validated['is_gakin'] = ($request->status_ekonomi == 'Gakin');

        $balita = Balita::create($validated);
        $this->logActivity('Menambahkan Data Balita: ' . $balita->nama_balita . ' (NIK: ' . $balita->nik . ')', $balita);
        return redirect()->route('balita.index')->with('success', 'Data balita berhasil ditambahkan.');
    }

    public function show(Balita $balita)
    {
        $pemeriksaans = $balita->pemeriksaans()->orderBy('tgl_periksa', 'asc')->get();
        
        $history = [];
        $prevWeight = null;
        $is2T = false;

        foreach ($pemeriksaans as $index => $p) {
            $status = 'B'; 
            $delta = 0;
            $target = 0;

            if ($prevWeight !== null) {
                $delta = $p->bb - $prevWeight;
                $status = ($delta > 0) ? 'N' : 'T';
            }
            $prevWeight = $p->bb;

            if ($index > 0 && $status == 'T' && $history[$index-1]['status_bb'] == 'T') {
                $is2T = true;
            }

            $history[] = [
                'data' => $p,
                'status_bb' => $status,
                'delta' => $delta,
                'target' => $target
            ];
        }

        $history = array_reverse($history);
        return view('balita.show', compact('balita', 'history', 'is2T'));
    }

    public function edit(Balita $balita)
    {
        return view('balita.edit', compact('balita'));
    }

    public function update(Request $request, Balita $balita)
    {
        $validated = $request->validate([
            'nik' => 'required|string|unique:balitas,nik,' . $balita->id,
            'nama_balita' => 'required|string',
            'tgl_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'nama_ortu' => 'required|string',
            'alamat_rt' => 'required|string',
            'no_hp_ortu' => 'required|string',
            'bb_lahir' => 'required|numeric|min:0',
            'pb_lahir' => 'required|numeric|min:0',
            'status_ekonomi' => 'required|in:Gakin,Nongakin',
            'tanggal_daftar' => 'required|date',
        ]);

        $validated['is_gakin'] = ($request->status_ekonomi == 'Gakin');
        $balita->update($validated);
        $this->logActivity('Mengubah Data Balita: ' . $balita->nama_balita, $balita);
        return redirect()->route('balita.index')->with('success', 'Data balita berhasil diperbarui.');
    }

    public function destroy(Balita $balita)
    {
        $this->logActivity('Menghapus Data Balita: ' . $balita->nama_balita);
        $balita->delete();
        return redirect()->route('balita.index')->with('success', 'Data Balita berhasil dihapus.');
    }

    public function cetakPdf(Request $request)
    {
        $query = Balita::orderBy('nama_balita', 'asc');
        
        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereMonth('tanggal_daftar', $request->bulan)
                  ->whereYear('tanggal_daftar', $request->tahun);
        }

        $balitas = $query->get();
        $pdf = Pdf::loadView('balita.cetak_pdf', compact('balitas'));
        return $pdf->stream('Laporan_Data_Balita.pdf');
    }
    public function resetPin($id)
    {
        $balita = Balita::findOrFail($id);
        $newPin = rand(100000, 999999);
        
        // Buat Nomor KMS jika masih NULL (Contoh: KMS-Tahun-ID)
        $noKms = $balita->no_kms;
        if (!$noKms || empty($noKms)) {
            $noKms = 'KMS-' . date('Y') . '-' . str_pad($balita->id, 4, '0', STR_PAD_LEFT);
        }

        $balita->update([
            'no_kms' => $noKms,
            'pin' => $newPin
        ]);

        $this->logActivity('Reset PIN & KMS Balita: ' . $balita->nama_balita, $balita);
        return back()->with([
            'pin_baru' => $newPin,
            'no_kms' => $balita->no_kms
        ]);
    }
}
