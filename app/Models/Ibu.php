<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ibu extends Model
{
    protected $guarded = [];

    public function pelayananKbs()
    {
        return $this->hasMany(PelayananKb::class);
    }

    public function nifasPeriksaans()
    {
        return $this->hasMany(IbuNifasPeriksaan::class);
    }
}
