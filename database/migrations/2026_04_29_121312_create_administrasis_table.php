<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('administrasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bayi');
            $table->string('nama_ortu');
            $table->string('nik')->nullable();
            $table->date('tgl_lahir');
            $table->enum('lp', ['L', 'P']);
            $table->text('alamat')->nullable();
            
            // Imunisasi
            $table->date('hb0')->nullable();
            $table->date('bcg')->nullable();
            $table->date('dpt1')->nullable();
            $table->date('dpt2')->nullable();
            $table->date('dpt3')->nullable();
            $table->date('polio1')->nullable();
            $table->date('polio2')->nullable();
            $table->date('polio3')->nullable();
            $table->date('polio4')->nullable();
            $table->date('pcv1')->nullable();
            $table->date('pcv2')->nullable();
            $table->date('pcv3')->nullable();
            $table->date('ipv1')->nullable();
            $table->date('ipv2')->nullable();
            $table->date('rv1')->nullable();
            $table->date('rv2')->nullable();
            $table->date('rv3')->nullable();
            $table->date('mr1')->nullable();
            $table->date('mr2')->nullable();
            
            $table->string('sertifikat')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('administrasis');
    }
};
