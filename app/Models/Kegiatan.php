<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $fillable = [
        'jumlah_wus',
        'jumlah_pus',
        'kehadiran_petugas',
    ];
}
