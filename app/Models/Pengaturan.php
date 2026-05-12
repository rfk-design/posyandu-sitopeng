<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $fillable = [
        'nama_posyandu',
        'kelurahan',
        'petugas_pembina',
        'ketua_posyandu',
        'jumlah_kader_manual',
    ];
}
