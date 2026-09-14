<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
         * Jangan menghapus status legacy secara diam-diam.
         * Migration dihentikan jika masih ada data lama yang memakai
         * status "Divalidasi Pengasuhan".
         */
        $hasLegacyStatus = DB::table('perizinan_santri')
            ->where('status_izin', 'Divalidasi Pengasuhan')
            ->exists();

        if ($hasLegacyStatus) {
            throw new RuntimeException(
                'Masih ada data perizinan dengan status Divalidasi Pengasuhan. '
                    . 'Sesuaikan data tersebut terlebih dahulu sebelum menjalankan migration.'
            );
        }

        /*
         * Menyesuaikan enum dengan alur Perizinan yang sekarang.
         */
        DB::statement("
            ALTER TABLE perizinan_santri
            MODIFY status_izin ENUM(
                'Diajukan',
                'Divalidasi Ketua Rayon',
                'Disetujui',
                'Ditolak',
                'Selesai'
            ) NOT NULL DEFAULT 'Diajukan'
        ");

        /*
         * Menghapus kolom dari rancangan lama:
         * Pengasuhan -> Kepala Kepesantrenan.
         */
        $legacyColumns = [
            'divalidasi_oleh_pengasuhan',
            'tanggal_validasi_pengasuhan',
            'disetujui_oleh_kepala',
            'tanggal_approval_kepala',
        ];

        $columnsToDrop = array_values(array_filter(
            $legacyColumns,
            fn(string $column): bool =>
            Schema::hasColumn('perizinan_santri', $column)
        ));

        if (!empty($columnsToDrop)) {
            Schema::table('perizinan_santri', function (Blueprint $table) use ($columnsToDrop) {
                $table->dropColumn($columnsToDrop);
            });
        }
    }

    public function down(): void
    {
        Schema::table('perizinan_santri', function (Blueprint $table) {
            if (!Schema::hasColumn('perizinan_santri', 'divalidasi_oleh_pengasuhan')) {
                $table->string('divalidasi_oleh_pengasuhan')->nullable();
            }

            if (!Schema::hasColumn('perizinan_santri', 'tanggal_validasi_pengasuhan')) {
                $table->dateTime('tanggal_validasi_pengasuhan')->nullable();
            }

            if (!Schema::hasColumn('perizinan_santri', 'disetujui_oleh_kepala')) {
                $table->string('disetujui_oleh_kepala')->nullable();
            }

            if (!Schema::hasColumn('perizinan_santri', 'tanggal_approval_kepala')) {
                $table->dateTime('tanggal_approval_kepala')->nullable();
            }
        });

        DB::statement("
            ALTER TABLE perizinan_santri
            MODIFY status_izin ENUM(
                'Diajukan',
                'Divalidasi Ketua Rayon',
                'Divalidasi Pengasuhan',
                'Disetujui',
                'Ditolak',
                'Selesai'
            ) NOT NULL DEFAULT 'Diajukan'
        ");
    }
};
