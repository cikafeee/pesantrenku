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
                $table->unsignedTinyInteger(
                    'jumlah_halaman_tambahan'
                )
                    ->default(0)
                    ->after('jumlah_juz_hafalan');
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Konversi Data Desimal Lama
        |--------------------------------------------------------------------------
        |
        | Contoh:
        | 1.50 Juz menjadi 1 Juz + 10 halaman
        | 2.50 Juz menjadi 2 Juz + 10 halaman
        |
        | Konversi lama menggunakan pendekatan 20 halaman per Juz.
        | Setelah migration, input disimpan terpisah dan tidak memakai
        | angka desimal lagi.
        |
        */
        DB::table('ujian_tahfizh_semester')
            ->select([
                'id_ujian_tahfizh_semester',
                'jumlah_juz_hafalan',
            ])
            ->orderBy(
                'id_ujian_tahfizh_semester'
            )
            ->chunkById(
                100,
                function ($rows) {
                    foreach ($rows as $row) {
                        $nilaiLama = (float)
                        $row->jumlah_juz_hafalan;

                        $jumlahJuz = (int) floor(
                            $nilaiLama
                        );

                        $halamanTambahan = (int) round(
                            ($nilaiLama - $jumlahJuz)
                                * 20
                        );

                        if ($halamanTambahan >= 20) {
                            $jumlahJuz++;
                            $halamanTambahan = 0;
                        }

                        DB::table(
                            'ujian_tahfizh_semester'
                        )
                            ->where(
                                'id_ujian_tahfizh_semester',
                                $row
                                    ->id_ujian_tahfizh_semester
                            )
                            ->update([
                                'jumlah_juz_hafalan' =>
                                $jumlahJuz,

                                'jumlah_halaman_tambahan' =>
                                $halamanTambahan,
                            ]);
                    }
                },
                'id_ujian_tahfizh_semester'
            );
    }

    public function down(): void
    {
        Schema::table(
            'ujian_tahfizh_semester',
            function (Blueprint $table) {
                $table->dropColumn(
                    'jumlah_halaman_tambahan'
                );
            }
        );
    }
};
