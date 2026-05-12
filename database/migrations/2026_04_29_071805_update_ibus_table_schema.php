<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ibus', function (Blueprint $table) {
            $table->string('nik')->unique()->after('id')->nullable();
            $table->integer('umur')->after('nama_ibu')->nullable();
            $table->string('rt')->after('umur')->nullable();
            
            // For sqlite compatibility when changing enum, it's safer to just drop and recreate column or use string
            // But since this is MySQL/MariaDB, we can use DB statement or just string
        });
        
        // Use raw statement to change enum values in MySQL
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE ibus MODIFY COLUMN status ENUM('Hamil', 'Nifas', 'Menyusui', 'Lainnya') NOT NULL");
    }

    public function down(): void
    {
        Schema::table('ibus', function (Blueprint $table) {
            $table->dropColumn(['nik', 'umur', 'rt']);
        });
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE ibus MODIFY COLUMN status ENUM('Hamil', 'Menyusui') NOT NULL");
    }
};
