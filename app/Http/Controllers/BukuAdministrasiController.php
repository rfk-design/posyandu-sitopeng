<?php

namespace App\Http\Controllers;

use App\Models\Administrasi;
use Illuminate\Http\Request;

class BukuAdministrasiController extends Controller
{
    public function index()
    {
        $data = Administrasi::all();
        return view('buku-administrasi.index', compact('data'));
    }

    public function create()
    {
        return view('buku-administrasi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bayi' => 'required',
            'nama_ortu' => 'required',
            'nik' => 'nullable',
            'tgl_lahir' => 'required|date',
            'lp' => 'required',
            'alamat' => 'nullable',
        ]);

        Administrasi::create($request->all());

        return redirect()->route('buku-administrasi.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Administrasi $buku_administrasi)
    {
        $administrasi = $buku_administrasi;
        return view('buku-administrasi.edit', compact('administrasi'));
    }

    public function update(Request $request, Administrasi $buku_administrasi)
    {
        $validated = $request->validate([
            'nama_bayi' => 'required',
            'nama_ortu' => 'required',
            'nik' => 'nullable',
            'tgl_lahir' => 'required|date',
            'lp' => 'required',
            'alamat' => 'nullable',
        ]);

        $buku_administrasi->update($request->all());

        return redirect()->route('buku-administrasi.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Administrasi $buku_administrasi)
    {
        $buku_administrasi->delete();
        return redirect()->route('buku-administrasi.index')->with('success', 'Data berhasil dihapus');
    }

    public function cetakLaporan()
    {
        $data = Administrasi::all();
        return view('buku-administrasi.cetak', compact('data'));
    }
}
