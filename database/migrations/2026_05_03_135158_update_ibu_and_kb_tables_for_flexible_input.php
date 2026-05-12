<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambahkan kembali kolom status pada tabel ibus
        Schema::table('ibus', function (Blueprint $table) {
            $table->string('status')->nullable()->after('rt');
        });

        // 2. Dekopling PelayananKb dari Master Ibu
        Schema::table('pelayanan_kbs', function (Blueprint $table) {
            $table->foreignId('ibu_id')->nullable()->change();
            $table->string('nama_ibu')->nullable()->after('ibu_id');
            $table->string('nik')->nullable()->after('nama_ibu');
        });
    }

    public function down(): void
    {
        Schema::table('pelayanan_kbs', function (Blueprint $table) {
            $table->foreignId('ibu_id')->nullable(false)->change();
            $table->dropColumn(['nama_ibu', 'nik']);
        });

        Schema::table('ibus', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
