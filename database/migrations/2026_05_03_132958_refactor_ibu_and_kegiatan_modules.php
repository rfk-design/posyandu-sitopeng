<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Ibu Table Update (Master Biodata Statis)
        Schema::table('ibus', function (Blueprint $table) {
            $table->string('nama_suami')->nullable()->after('nama_ibu');
            $table->text('alamat')->nullable()->after('rt');
            // Menghapus field dinamis untuk dipindah ke log pelayanan
            if (Schema::hasColumn('ibus', 'status')) $table->dropColumn('status');
            if (Schema::hasColumn('ibus', 'status_nifas')) $table->dropColumn('status_nifas');
            if (Schema::hasColumn('ibus', 'dapat_vit_a')) $table->dropColumn('dapat_vit_a');
            if (Schema::hasColumn('ibus', 'jenis_kb')) $table->dropColumn('jenis_kb');
        });

        // 2. Pelayanan KB Table
        Schema::create('pelayanan_kbs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ibu_id')->constrained('ibus')->onDelete('cascade');
            $table->date('tgl_kunjungan');
            $table->string('jenis_kb');
            $table->timestamps();
        });

        // 3. Ibu Nifas & Vit A Table
        Schema::create('ibu_nifas_periksaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ibu_id')->constrained('ibus')->onDelete('cascade');
            $table->date('tgl_periksa');
            $table->boolean('status_nifas')->default(true);
            $table->date('tgl_vit_a_1')->nullable();
            $table->date('tgl_vit_a_2')->nullable();
            $table->timestamps();
        });

        // 4. Rename & Refactor Kegiatans to PusWus
        if (Schema::hasTable('kegiatans')) {
            Schema::rename('kegiatans', 'pus_wus');
            Schema::table('pus_wus', function (Blueprint $table) {
                if (Schema::hasColumn('pus_wus', 'kehadiran_petugas')) {
                    $table->dropColumn('kehadiran_petugas');
                }
                $table->date('tgl_data')->nullable()->after('id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pelayanan_kbs');
        Schema::dropIfExists('ibu_nifas_periksaans');
        
        if (Schema::hasTable('pus_wus')) {
            Schema::table('pus_wus', function (Blueprint $table) {
                $table->text('kehadiran_petugas')->nullable();
                $table->dropColumn('tgl_data');
            });
            Schema::rename('pus_wus', 'kegiatans');
        }

        Schema::table('ibus', function (Blueprint $table) {
            $table->dropColumn(['nama_suami', 'alamat']);
            $table->string('status')->nullable();
            $table->boolean('status_nifas')->default(false);
            $table->boolean('dapat_vit_a')->default(false);
            $table->string('jenis_kb')->nullable();
        });
    }
};
