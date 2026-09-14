<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tambahkan status Draft Terkunci.
     */
    public function up(): void
    {
        DB::statement("
            ALTER TABLE ujian_tahfizh_semester
            MODIFY status_validasi
            ENUM(
                'Draft',
                'Draft Terkunci',
                'Menunggu Validasi',
                'Disetujui'
            )
            NOT NULL
            DEFAULT 'Draft'
        ");
    }

    /**
     * Kembalikan struktur ke kondisi sebelumnya.
     */
    public function down(): void
    {
        /*
         * Nilai Draft Terkunci harus diubah dahulu
         * sebelum opsi ENUM tersebut dihapus.
         */
        DB::table('ujian_tahfizh_semester')
            ->where('status_validasi', 'Draft Terkunci')
            ->update([
                'status_validasi' => 'Draft',
            ]);

        DB::statement("
            ALTER TABLE ujian_tahfizh_semester
            MODIFY status_validasi
            ENUM(
                'Draft',
                'Menunggu Validasi',
                'Disetujui'
            )
            NOT NULL
            DEFAULT 'Draft'
        ");
    }
};
