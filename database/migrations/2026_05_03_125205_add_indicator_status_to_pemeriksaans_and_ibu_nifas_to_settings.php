<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->boolean('status_asi')->default(false)->after('asi_eksklusif');
            $table->boolean('status_vit_a')->default(false)->after('vit_a');
        });

        Schema::table('pengaturans', function (Blueprint $table) {
            $table->integer('jumlah_ibu_nifas_vit_a')->default(0)->after('ketua_posyandu');
        });
    }

    public function down(): void
    {
        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->dropColumn(['status_asi', 'status_vit_a']);
        });

        Schema::table('pengaturans', function (Blueprint $table) {
            $table->dropColumn('jumlah_ibu_nifas_vit_a');
        });
    }
};
