<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IbuNifasPeriksaan extends Model
{
    protected $guarded = [];

    public function ibu()
    {
        return $this->belongsTo(Ibu::class);
    }
}
