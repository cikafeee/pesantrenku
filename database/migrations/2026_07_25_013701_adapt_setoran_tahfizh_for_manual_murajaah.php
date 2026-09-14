<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('setoran_tahfizh', function (Blueprint $table) {
            $table
                ->unsignedSmallInteger('jumlah_halaman_murajaah')
                ->nullable()
                ->after('ayat_akhir');
        });

        /*
         * Kolom lama berupa enum:
         * Lancar, Mengulang, Belum Lancar.
         *
         * Sekarang digunakan sebagai hasil khusus Ziyadah:
         * Tuntas, Belum Tuntas, atau null untuk Muraja'ah.
         */
        DB::statement("
            ALTER TABLE setoran_tahfizh
            MODIFY status_setoran VARCHAR(50) NULL DEFAULT NULL
        ");

        /*
         * Menyesuaikan data Ziyadah lama berdasarkan nilai.
         */
        DB::statement("
            UPDATE setoran_tahfizh
            SET status_setoran =
                CASE
                    WHEN nilai >= 80 THEN 'Tuntas'
                    WHEN nilai < 80 THEN 'Belum Tuntas'
                    ELSE NULL
                END
            WHERE jenis_setoran = 'Ziyadah'
        ");

        /*
         * Muraja'ah tidak menggunakan status hasil.
         * Nilai lama tidak langsung dihapus agar migration tidak
         * menghilangkan data secara diam-diam.
         */
        DB::statement("
            UPDATE setoran_tahfizh
            SET status_setoran = NULL
            WHERE jenis_setoran = 'Muraja''ah'
        ");
    }

    public function down(): void
    {
        /*
         * Mengembalikan nilai agar dapat diterima enum lama.
         */
        DB::statement("
            UPDATE setoran_tahfizh
            SET status_setoran =
                CASE
                    WHEN status_setoran = 'Tuntas' THEN 'Lancar'
                    WHEN status_setoran = 'Belum Tuntas' THEN 'Belum Lancar'
                    ELSE 'Lancar'
                END
        ");

        DB::statement("
            ALTER TABLE setoran_tahfizh
            MODIFY status_setoran ENUM(
                'Lancar',
                'Mengulang',
                'Belum Lancar'
            ) NOT NULL DEFAULT 'Lancar'
        ");

        Schema::table('setoran_tahfizh', function (Blueprint $table) {
            $table->dropColumn('jumlah_halaman_murajaah');
        });
    }
};
