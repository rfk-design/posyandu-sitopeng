<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Posyandu extends Model
{
    protected $fillable = ['nama_pos', 'lokasi_rw'];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
