<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Dekopling Ibu Nifas dari Master Ibu
        Schema::table('ibu_nifas_periksaans', function (Blueprint $table) {
            $table->foreignId('ibu_id')->nullable()->change();
            $table->string('nama_ibu')->nullable()->after('ibu_id');
        });
    }

    public function down(): void
    {
        Schema::table('ibu_nifas_periksaans', function (Blueprint $table) {
            $table->foreignId('ibu_id')->nullable(false)->change();
            $table->dropColumn('nama_ibu');
        });
    }
};
