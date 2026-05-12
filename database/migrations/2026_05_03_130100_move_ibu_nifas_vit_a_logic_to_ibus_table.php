<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ibus', function (Blueprint $table) {
            $table->boolean('status_nifas')->default(false)->after('status');
            $table->boolean('dapat_vit_a')->default(false)->after('status_nifas');
        });

        Schema::table('pengaturans', function (Blueprint $table) {
            if (Schema::hasColumn('pengaturans', 'jumlah_ibu_nifas_vit_a')) {
                $table->dropColumn('jumlah_ibu_nifas_vit_a');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ibus', function (Blueprint $table) {
            $table->dropColumn(['status_nifas', 'dapat_vit_a']);
        });

        Schema::table('pengaturans', function (Blueprint $table) {
            $table->integer('jumlah_ibu_nifas_vit_a')->default(0);
        });
    }
};
