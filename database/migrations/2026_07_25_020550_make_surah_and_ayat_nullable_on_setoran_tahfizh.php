<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE setoran_tahfizh
            MODIFY surah_id BIGINT UNSIGNED NULL
        ");

        DB::statement("
            ALTER TABLE setoran_tahfizh
            MODIFY ayat_awal INT NULL
        ");

        DB::statement("
            ALTER TABLE setoran_tahfizh
            MODIFY ayat_akhir INT NULL
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE setoran_tahfizh
            MODIFY surah_id BIGINT UNSIGNED NOT NULL
        ");

        DB::statement("
            ALTER TABLE setoran_tahfizh
            MODIFY ayat_awal INT NOT NULL
        ");

        DB::statement("
            ALTER TABLE setoran_tahfizh
            MODIFY ayat_akhir INT NOT NULL
        ");
    }
};
