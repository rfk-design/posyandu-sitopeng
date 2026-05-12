<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeriksaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balitas')->cascadeOnDelete();
            $table->date('tgl_periksa');
            $table->integer('umur_bulan');
            $table->decimal('bb', 5, 2);
            $table->decimal('tb', 5, 2);
            $table->decimal('lk', 5, 2);
            $table->enum('status_bb', ['N', 'T', 'O', 'B'])->nullable();
            $table->enum('status_stunting', ['Stunting', 'Tidak Stunting'])->nullable();
            $table->enum('vit_a', ['Merah', 'Biru', 'Tidak']);
            $table->boolean('pmt');
            $table->boolean('asi_eksklusif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeriksaans');
    }
};
