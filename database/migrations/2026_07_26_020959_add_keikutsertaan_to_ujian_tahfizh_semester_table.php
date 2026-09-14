<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table(
            'ujian_tahfizh_semester',
            function (Blueprint $table) {
                /*
                |--------------------------------------------------------------------------
                | Keikutsertaan Ujian
                |--------------------------------------------------------------------------
                |
                | Menggunakan string agar pilihan bisnis lebih mudah dikembangkan
                | tanpa perlu mengubah ENUM database.
                |
                */
                $table
                    ->string(
                        'status_keikutsertaan',
                        30
                    )
                    ->default('Mengikuti Ujian')
                    ->after('tahun_pelajaran');

                $table
                    ->string(
                        'jenis_pelaksanaan',
                        20
                    )
                    ->default('Reguler')
                    ->after('status_keikutsertaan');

                /*
                |--------------------------------------------------------------------------
                | Ketidakhadiran dan Tindak Lanjut
                |--------------------------------------------------------------------------
                */
                $table
                    ->string(
                        'alasan_tidak_hadir',
                        60
                    )
                    ->nullable()
                    ->after('jenis_pelaksanaan');

                $table
                    ->string(
                        'tindak_lanjut',
                        60
                    )
                    ->nullable()
                    ->after('alasan_tidak_hadir');

                $table
                    ->date(
                        'tanggal_ujian_susulan'
                    )
                    ->nullable()
                    ->after('tindak_lanjut');

                $table
                    ->text(
                        'keterangan_tidak_hadir'
                    )
                    ->nullable()
                    ->after('tanggal_ujian_susulan');

                $table->index(
                    [
                        'status_keikutsertaan',
                        'tindak_lanjut',
                    ],
                    'ujian_semester_keikutsertaan_tindak_lanjut_index'
                );
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Jumlah Hafalan Boleh Kosong
        |--------------------------------------------------------------------------
        |
        | Data ini tidak wajib tersedia ketika santri tidak hadir.
        | Kolom lain seperti tanggal, materi, dan nilai sudah nullable.
        |
        */
        DB::statement(
            '
                ALTER TABLE `ujian_tahfizh_semester`
                MODIFY `jumlah_juz_hafalan`
                DECIMAL(4,2)
                NULL
                DEFAULT NULL
            '
        );
    }

    public function down(): void
    {
        /*
         * Hindari kegagalan rollback karena record tidak hadir
         * mungkin mempunyai jumlah_juz_hafalan NULL.
         */
        DB::table(
            'ujian_tahfizh_semester'
        )
            ->whereNull(
                'jumlah_juz_hafalan'
            )
            ->update([
                'jumlah_juz_hafalan' => 0,
            ]);

        DB::statement(
            '
                ALTER TABLE `ujian_tahfizh_semester`
                MODIFY `jumlah_juz_hafalan`
                DECIMAL(4,2)
                NOT NULL
                DEFAULT 0.00
            '
        );

        Schema::table(
            'ujian_tahfizh_semester',
            function (Blueprint $table) {
                $table->dropIndex(
                    'ujian_semester_keikutsertaan_tindak_lanjut_index'
                );

                $table->dropColumn([
                    'status_keikutsertaan',
                    'jenis_pelaksanaan',
                    'alasan_tidak_hadir',
                    'tindak_lanjut',
                    'tanggal_ujian_susulan',
                    'keterangan_tidak_hadir',
                ]);
            }
        );
    }
};
