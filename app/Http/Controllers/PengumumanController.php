<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengumuman;

use App\Traits\LogsActivity;

class PengumumanController extends Controller
{
    use LogsActivity;
    public function index()
    {
        $pengumumans = Pengumuman::orderBy('tanggal_kegiatan', 'desc')->get();
        return view('pengumuman.index', compact('pengumumans'));
    }

    public function create()
    {
        return view('pengumuman.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string',
            'isi' => 'required|string',
            'tanggal_kegiatan' => 'required|date',
        ]);
        $pengumuman = Pengumuman::create($validated);
        $this->logActivity('Menambahkan pengumuman: ' . $pengumuman->judul, $pengumuman);
        return redirect()->route('pengumuman.index')->with('success', 'Data Pengumuman berhasil ditambahkan.');
    }

    public function edit(Pengumuman $pengumuman)
    {
        return view('pengumuman.edit', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $validated = $request->validate([
            'judul' => 'required|string',
            'isi' => 'required|string',
            'tanggal_kegiatan' => 'required|date',
        ]);
        $pengumuman->update($validated);
        $this->logActivity('Mengubah pengumuman: ' . $pengumuman->judul, $pengumuman);
        return redirect()->route('pengumuman.index')->with('success', 'Data Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $this->logActivity('Menghapus pengumuman: ' . $pengumuman->judul);
        $pengumuman->delete();
        return redirect()->route('pengumuman.index')->with('success', 'Data Pengumuman berhasil dihapus.');
    }
}
