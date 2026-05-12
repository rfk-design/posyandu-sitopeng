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
        Schema::create('standar_antropometris', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->integer('umur_bulan');
            $table->decimal('median', 8, 2);
            $table->decimal('sd1p', 8, 2);
            $table->decimal('sd2p', 8, 2);
            $table->decimal('sd3p', 8, 2);
            $table->decimal('sd1m', 8, 2);
            $table->decimal('sd2m', 8, 2);
            $table->decimal('sd3m', 8, 2);
            $table->timestamps();

            $table->unique(['jenis_kelamin', 'umur_bulan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('standar_antropometris');
    }
};
