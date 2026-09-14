<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE santri MODIFY status ENUM('Aktif', 'Lulus', 'Pindah', 'Dikeluarkan') NOT NULL DEFAULT 'Aktif'");
    }

    public function down(): void
    {
        DB::statement("UPDATE santri SET status = 'Tidak Aktif' WHERE status IN ('Lulus', 'Pindah', 'Dikeluarkan')");
        DB::statement("ALTER TABLE santri MODIFY status ENUM('Aktif', 'Tidak Aktif') NOT NULL DEFAULT 'Aktif'");
    }
};
