<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
    |--------------------------------------------------------------------------
    | Pemeriksaan Index Database
    |--------------------------------------------------------------------------
    */
    private function indexExists(
        string $tableName,
        string $indexName
    ): bool {
        $hasil = DB::selectOne(
            '
                SELECT COUNT(*) AS jumlah
                FROM information_schema.statistics
                WHERE table_schema = DATABASE()
                  AND table_name = ?
                  AND index_name = ?
            ',
            [
                $tableName,
                $indexName,
            ]
        );

        return
            (int) ($hasil->jumlah ?? 0)
            > 0;
    }

    public function up(): void
    {
        $uniqueAbsensi =
            'absensi_tahfizh_santri_tanggal_sesi_unique';

        /*
        |--------------------------------------------------------------------------
        | Unique Absensi per Santri, Tanggal, dan Sesi
        |--------------------------------------------------------------------------
        */
        if (
            !$this->indexExists(
                'absensi_tahfizh',
                $uniqueAbsensi
            )
        ) {
            Schema::table(
                'absensi_tahfizh',
                function (
                    Blueprint $table
                ) use (
                    $uniqueAbsensi
                ) {
                    $table->unique(
                        [
                            'santri_id',
                            'tanggal',
                            'sesi_halaqah',
                        ],
                        $uniqueAbsensi
                    );
                }
            );
        }

        $indexSetoran =
            'setoran_tahfizh_santri_tanggal_sesi_index';

        /*
        |--------------------------------------------------------------------------
        | Index Pencarian Setoran
        |--------------------------------------------------------------------------
        */
        if (
            !$this->indexExists(
                'setoran_tahfizh',
                $indexSetoran
            )
        ) {
            Schema::table(
                'setoran_tahfizh',
                function (
                    Blueprint $table
                ) use (
                    $indexSetoran
                ) {
                    $table->index(
                        [
                            'santri_id',
                            'tanggal_setoran',
                            'sesi_halaqah',
                        ],
                        $indexSetoran
                    );
                }
            );
        }
    }

    public function down(): void
    {
        $indexSetoran =
            'setoran_tahfizh_santri_tanggal_sesi_index';

        if (
            $this->indexExists(
                'setoran_tahfizh',
                $indexSetoran
            )
        ) {
            Schema::table(
                'setoran_tahfizh',
                function (
                    Blueprint $table
                ) use (
                    $indexSetoran
                ) {
                    $table->dropIndex(
                        $indexSetoran
                    );
                }
            );
        }

        $uniqueAbsensi =
            'absensi_tahfizh_santri_tanggal_sesi_unique';

        if (
            $this->indexExists(
                'absensi_tahfizh',
                $uniqueAbsensi
            )
        ) {
            Schema::table(
                'absensi_tahfizh',
                function (
                    Blueprint $table
                ) use (
                    $uniqueAbsensi
                ) {
                    $table->dropUnique(
                        $uniqueAbsensi
                    );
                }
            );
        }
    }
};
