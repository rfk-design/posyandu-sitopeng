<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemeriksaan extends Model
{
    protected $fillable = [
        'balita_id',
        'tgl_periksa',
        'umur_bulan',
        'bb',
        'tb',
        'lk',
        'status_bb',
        'status_stunting',
        'status_gizi',
        'status_bgm',
        'vit_a',
        'pmt',
        'asi_eksklusif',
    ];

    public function balita()
    {
        return $this->belongsTo(Balita::class);
    }
}
