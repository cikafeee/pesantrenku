<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE perizinan_santri MODIFY status_izin ENUM(
            'Diajukan',
            'Divalidasi Ketua Rayon',
            'Divalidasi Pengasuhan',
            'Disetujui',
            'Ditolak',
            'Selesai'
        ) NOT NULL DEFAULT 'Diajukan'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE perizinan_santri MODIFY status_izin ENUM(
            'Diajukan',
            'Divalidasi Pengasuhan',
            'Disetujui',
            'Ditolak',
            'Selesai'
        ) NOT NULL DEFAULT 'Diajukan'");
    }
};
