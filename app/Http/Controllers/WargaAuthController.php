<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class WargaAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('warga.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'no_kms' => 'required|string',
            'pin' => 'required|numeric|digits:6',
        ]);

        try {
            $noKmsInput = trim($request->no_kms);
            $pinInput = trim($request->pin);

            // Tahap 1: Cari balita berdasarkan nomor KMS dan PIN secara tepat
            $balita = Balita::where('no_kms', $noKmsInput)
                            ->where('pin', $pinInput)
                            ->first();

            if (!$balita) {
                return back()->with('error', 'Login Gagal: Nomor KMS atau PIN Keamanan salah. Silakan cek kembali atau hubungi Kader.')->withInput();
            }

            // Login sukses, simpan ke session warga
            Session::put('warga_id', $balita->id);
            Session::put('warga_nama', $balita->nama_balita);
            Session::save(); // Pastikan session tersimpan

            // Audit Trail: Catat Aktivitas Warga
            try {
                \App\Models\ActivityLog::create([
                    'user_id' => null, 
                    'activity' => 'Warga Login KMS: ' . $balita->nama_balita,
                    'description' => 'Nomor KMS: ' . $balita->no_kms . ' | IP: ' . $request->ip(),
                    'ip_address' => $request->ip()
                ]);
            } catch (\Exception $logError) {
                // Jangan gagalkan login hanya karena gagal catat log, tapi tetap catat di log sistem
                \Illuminate\Support\Facades\Log::error('Gagal mencatat ActivityLog Warga: ' . $logError->getMessage());
            }

            return redirect()->route('warga.dashboard')->with('success', 'Selamat datang, Ayah/Bunda ' . $balita->nama_balita . '!');
        } catch (\Exception $e) {
            // Tampilkan error asli untuk memudahkan debugging
            return back()->with('error', 'Kendala Sistem: ' . $e->getMessage());
        }
    }

    public function logout()
    {
        session()->forget(['warga_id', 'warga_nama']);
        session()->flush(); // Pastikan semua session benar-benar bersih
        return redirect('/')->with('success', 'Berhasil keluar. Terima kasih telah memantau tumbuh kembang Ananda!');
    }
}
