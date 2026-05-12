<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangGizi extends Model
{
    protected $fillable = [
        'nama_barang',
        'sisa_bulan_lalu',
        'diterima_bulan_ini',
        'dikeluarkan_bulan_ini',
        'sisa_bulan_ini',
    ];
}
