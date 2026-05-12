<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update enum to include 'Normal' and 'Severely Stunting'
        DB::statement("ALTER TABLE pemeriksaans MODIFY COLUMN status_stunting ENUM('Normal', 'Stunting', 'Severely Stunting', 'Tidak Stunting') NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE pemeriksaans MODIFY COLUMN status_stunting ENUM('Stunting', 'Tidak Stunting') NULL");
    }
};
