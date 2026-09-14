<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE absensi_tahfizh MODIFY status_absensi ENUM('Hadir', 'Izin', 'Sakit', 'Alpa') NOT NULL DEFAULT 'Alpa'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE absensi_tahfizh MODIFY status_absensi ENUM('Hadir', 'Izin', 'Sakit', 'Alpha') NOT NULL DEFAULT 'Alpha'");
    }
};
