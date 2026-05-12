<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('balitas', function (Blueprint $table) {
            $table->id();
            $table->string('nik')->unique();
            $table->string('nama_balita');
            $table->date('tgl_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('nama_ortu');
            $table->string('alamat_rt');
            $table->string('no_hp_ortu');
            $table->decimal('bb_lahir', 5, 2);
            $table->decimal('pb_lahir', 5, 2);
            $table->enum('status_ekonomi', ['Gakin', 'Nongakin']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('balitas');
    }
};
