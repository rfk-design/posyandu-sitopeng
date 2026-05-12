<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('balitas', function (Blueprint $table) {
            $table->boolean('is_gakin')->default(false)->after('status_ekonomi');
        });

        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->boolean('status_bgm')->default(false)->after('status_stunting');
        });
    }

    public function down(): void
    {
        Schema::table('balitas', function (Blueprint $table) {
            $table->dropColumn('is_gakin');
        });

        Schema::table('pemeriksaans', function (Blueprint $table) {
            $table->dropColumn('status_bgm');
        });
    }
};
