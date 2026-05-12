<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaturan;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::first();
        if (!$pengaturan) {
            $pengaturan = Pengaturan::create([
                'nama_posyandu' => 'Posyandu Cempaka II',
                'kelurahan' => 'Kalijaga',
                'petugas_pembina' => 'Bd. Nukke',
                'ketua_posyandu' => 'Susanti',
            ]);
        }
        return view('pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_posyandu' => 'required|string|max:255',
            'kelurahan' => 'required|string|max:255',
            'petugas_pembina' => 'required|string|max:255',
            'ketua_posyandu' => 'required|string|max:255',
            'jumlah_kader_manual' => 'required|integer|min:0',
            'jumlah_ibu_nifas_vit_a' => 'required|integer|min:0',
        ]);

        $pengaturan = Pengaturan::first();
        if ($pengaturan) {
            $pengaturan->update($validated);
        } else {
            Pengaturan::create($validated);
        }

        return redirect()->route('pengaturan.index')->with('success', 'Pengaturan Posyandu berhasil diperbarui.');
    }
}
