<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_gizis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->integer('sisa_bulan_lalu')->default(0);
            $table->integer('diterima_bulan_ini')->default(0);
            $table->integer('dikeluarkan_bulan_ini')->default(0);
            $table->integer('sisa_bulan_ini')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_gizis');
    }
};
