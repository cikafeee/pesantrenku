<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    private function indexExists(string $table, string $index): bool
    {
        $database = DB::getDatabaseName();

        $result = DB::select("
            SELECT COUNT(*) as total
            FROM INFORMATION_SCHEMA.STATISTICS
            WHERE TABLE_SCHEMA = ?
            AND TABLE_NAME = ?
            AND INDEX_NAME = ?
        ", [$database, $table, $index]);

        return (int) ($result[0]->total ?? 0) > 0;
    }

    public function up(): void
    {
        if (!Schema::hasColumn('absensi_tahfizh', 'sesi_halaqah')) {
            Schema::table('absensi_tahfizh', function (Blueprint $table) {
                $table->enum('sesi_halaqah', ['Subuh', 'Ashar', 'Isya'])
                    ->default('Subuh')
                    ->after('tanggal');
            });
        }

        if (!$this->indexExists('absensi_tahfizh', 'absensi_tahfizh_santri_id_index')) {
            DB::statement("
                ALTER TABLE absensi_tahfizh
                ADD INDEX absensi_tahfizh_santri_id_index (santri_id)
            ");
        }

        if ($this->indexExists('absensi_tahfizh', 'absensi_tahfizh_santri_id_tanggal_unique')) {
            DB::statement("
                ALTER TABLE absensi_tahfizh
                DROP INDEX absensi_tahfizh_santri_id_tanggal_unique
            ");
        }

        if (!$this->indexExists('absensi_tahfizh', 'absensi_tahfizh_santri_tanggal_sesi_unique')) {
            DB::statement("
                ALTER TABLE absensi_tahfizh
                ADD UNIQUE absensi_tahfizh_santri_tanggal_sesi_unique
                (santri_id, tanggal, sesi_halaqah)
            ");
        }
    }

    public function down(): void
    {
        if ($this->indexExists('absensi_tahfizh', 'absensi_tahfizh_santri_tanggal_sesi_unique')) {
            DB::statement("
                ALTER TABLE absensi_tahfizh
                DROP INDEX absensi_tahfizh_santri_tanggal_sesi_unique
            ");
        }

        if (!$this->indexExists('absensi_tahfizh', 'absensi_tahfizh_santri_id_tanggal_unique')) {
            DB::statement("
                ALTER TABLE absensi_tahfizh
                ADD UNIQUE absensi_tahfizh_santri_id_tanggal_unique
                (santri_id, tanggal)
            ");
        }

        if (Schema::hasColumn('absensi_tahfizh', 'sesi_halaqah')) {
            Schema::table('absensi_tahfizh', function (Blueprint $table) {
                $table->dropColumn('sesi_halaqah');
            });
        }
    }
};
