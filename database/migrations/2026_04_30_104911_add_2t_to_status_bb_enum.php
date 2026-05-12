<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE pemeriksaans MODIFY COLUMN status_bb ENUM('N', 'T', 'O', 'B', '2T')");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE pemeriksaans MODIFY COLUMN status_bb ENUM('N', 'T', 'O', 'B')");
    }
};
