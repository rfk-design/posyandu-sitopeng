<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengumumans', function (Blueprint $table) {
            $table->renameColumn('isi_pengumuman', 'isi');
            $table->renameColumn('tanggal', 'tanggal_kegiatan');
        });
    }

    public function down(): void
    {
        Schema::table('pengumumans', function (Blueprint $table) {
            $table->renameColumn('isi', 'isi_pengumuman');
            $table->renameColumn('tanggal_kegiatan', 'tanggal');
        });
    }
};
