<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Balita extends Model
{
    protected $fillable = [
        'nik',
        'nama_balita',
        'tgl_lahir',
        'jenis_kelamin',
        'nama_ortu',
        'alamat_rt',
        'no_hp_ortu',
        'bb_lahir',
        'pb_lahir',
        'status_ekonomi',
        'is_gakin',
        'no_kms',
        'pin',
        'tanggal_daftar',
    ];

    public function pemeriksaans()
    {
        return $this->hasMany(Pemeriksaan::class);
    }

    public function getUmurBulan($targetDate = null)
    {
        $birthDate = \Carbon\Carbon::parse($this->tgl_lahir)->startOfDay();
        $target = $targetDate ? \Carbon\Carbon::parse($targetDate)->startOfDay() : \Carbon\Carbon::now()->startOfDay();
        
        return (int) $birthDate->diffInMonths($target);
    }

    /**
     * Format umur balita menjadi total bulan (Contoh: '53 bln')
     */
    public function formatUmur($targetDate = null, $short = true)
    {
        $totalMonths = $this->getUmurBulan($targetDate);
        return $totalMonths . ($short ? ' bln' : ' Bulan');
    }
}
