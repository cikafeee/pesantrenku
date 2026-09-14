<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('santri', function (Blueprint $table) {
            $table
                ->unsignedTinyInteger('juz_aktif')
                ->nullable()
                ->after('halaqah_id');
        });

        /*
         * Mengisi juz aktif data lama berdasarkan Ziyadah terakhir.
         * Santri yang belum memiliki Ziyadah dimulai dari Juz 1.
         */
        $santriIds = DB::table('santri')
            ->orderBy('id_santri')
            ->pluck('id_santri');

        foreach ($santriIds as $santriId) {
            $juzTerakhir = DB::table('setoran_tahfizh')
                ->where('santri_id', $santriId)
                ->where('jenis_setoran', 'Ziyadah')
                ->whereNotNull('juz')
                ->orderByDesc('tanggal_setoran')
                ->orderByDesc('id_setoran')
                ->value('juz');

            DB::table('santri')
                ->where('id_santri', $santriId)
                ->update([
                    'juz_aktif' => $juzTerakhir ?: 1,
                ]);
        }

        /*
         * Setelah seluruh data terisi, jadikan wajib dengan default Juz 1.
         */
        DB::statement("
            ALTER TABLE santri
            MODIFY juz_aktif TINYINT UNSIGNED
            NOT NULL DEFAULT 1
        ");
    }

    public function down(): void
    {
        Schema::table('santri', function (Blueprint $table) {
            $table->dropColumn('juz_aktif');
        });
    }
};
