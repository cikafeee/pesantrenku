<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
    |--------------------------------------------------------------------------
    | Tambahkan Snapshot Hasil Ujian Tahfizh
    |--------------------------------------------------------------------------
    */
    public function up(): void
    {
        Schema::table(
            'snapshot_santri_semester',
            function (Blueprint $table) {
                /*
                |--------------------------------------------------------------------------
                | Status Ujian Tahfizh
                |--------------------------------------------------------------------------
                */
                if (
                    !Schema::hasColumn(
                        'snapshot_santri_semester',
                        'status_validasi_tahfizh'
                    )
                ) {
                    $table
                        ->string(
                            'status_validasi_tahfizh',
                            30
                        )
                        ->nullable()
                        ->after('status_santri');
                }

                if (
                    !Schema::hasColumn(
                        'snapshot_santri_semester',
                        'status_keikutsertaan_tahfizh'
                    )
                ) {
                    $table
                        ->string(
                            'status_keikutsertaan_tahfizh',
                            30
                        )
                        ->nullable()
                        ->after('status_validasi_tahfizh');
                }

                if (
                    !Schema::hasColumn(
                        'snapshot_santri_semester',
                        'jenis_pelaksanaan_tahfizh'
                    )
                ) {
                    $table
                        ->string(
                            'jenis_pelaksanaan_tahfizh',
                            20
                        )
                        ->nullable()
                        ->after('status_keikutsertaan_tahfizh');
                }

                /*
                |--------------------------------------------------------------------------
                | Ketidakhadiran Ujian
                |--------------------------------------------------------------------------
                */
                if (
                    !Schema::hasColumn(
                        'snapshot_santri_semester',
                        'alasan_tidak_hadir_tahfizh'
                    )
                ) {
                    $table
                        ->string(
                            'alasan_tidak_hadir_tahfizh',
                            100
                        )
                        ->nullable()
                        ->after('jenis_pelaksanaan_tahfizh');
                }

                if (
                    !Schema::hasColumn(
                        'snapshot_santri_semester',
                        'tindak_lanjut_tahfizh'
                    )
                ) {
                    $table
                        ->string(
                            'tindak_lanjut_tahfizh',
                            100
                        )
                        ->nullable()
                        ->after('alasan_tidak_hadir_tahfizh');
                }

                if (
                    !Schema::hasColumn(
                        'snapshot_santri_semester',
                        'tanggal_ujian_susulan_tahfizh'
                    )
                ) {
                    $table
                        ->date(
                            'tanggal_ujian_susulan_tahfizh'
                        )
                        ->nullable()
                        ->after('tindak_lanjut_tahfizh');
                }

                if (
                    !Schema::hasColumn(
                        'snapshot_santri_semester',
                        'keterangan_tidak_hadir_tahfizh'
                    )
                ) {
                    $table
                        ->text(
                            'keterangan_tidak_hadir_tahfizh'
                        )
                        ->nullable()
                        ->after('tanggal_ujian_susulan_tahfizh');
                }

                /*
                |--------------------------------------------------------------------------
                | Data Pelaksanaan Ujian
                |--------------------------------------------------------------------------
                */
                if (
                    !Schema::hasColumn(
                        'snapshot_santri_semester',
                        'tanggal_ujian_tahfizh'
                    )
                ) {
                    $table
                        ->date(
                            'tanggal_ujian_tahfizh'
                        )
                        ->nullable()
                        ->after('keterangan_tidak_hadir_tahfizh');
                }

                if (
                    !Schema::hasColumn(
                        'snapshot_santri_semester',
                        'jumlah_juz_hafalan_tahfizh'
                    )
                ) {
                    $table
                        ->decimal(
                            'jumlah_juz_hafalan_tahfizh',
                            4,
                            2
                        )
                        ->nullable()
                        ->after('tanggal_ujian_tahfizh');
                }

                if (
                    !Schema::hasColumn(
                        'snapshot_santri_semester',
                        'materi_ujian_tahfizh'
                    )
                ) {
                    $table
                        ->text(
                            'materi_ujian_tahfizh'
                        )
                        ->nullable()
                        ->after('jumlah_juz_hafalan_tahfizh');
                }

                /*
                |--------------------------------------------------------------------------
                | Nilai Ujian Tahfizh
                |--------------------------------------------------------------------------
                */
                if (
                    !Schema::hasColumn(
                        'snapshot_santri_semester',
                        'nilai_hafalan_tahfizh'
                    )
                ) {
                    $table
                        ->decimal(
                            'nilai_hafalan_tahfizh',
                            5,
                            2
                        )
                        ->nullable()
                        ->after('materi_ujian_tahfizh');
                }

                if (
                    !Schema::hasColumn(
                        'snapshot_santri_semester',
                        'nilai_tahsin_tahfizh'
                    )
                ) {
                    $table
                        ->decimal(
                            'nilai_tahsin_tahfizh',
                            5,
                            2
                        )
                        ->nullable()
                        ->after('nilai_hafalan_tahfizh');
                }

                if (
                    !Schema::hasColumn(
                        'snapshot_santri_semester',
                        'nilai_akhir_tahfizh'
                    )
                ) {
                    $table
                        ->decimal(
                            'nilai_akhir_tahfizh',
                            5,
                            2
                        )
                        ->nullable()
                        ->after('nilai_tahsin_tahfizh');
                }

                if (
                    !Schema::hasColumn(
                        'snapshot_santri_semester',
                        'predikat_tahfizh'
                    )
                ) {
                    $table
                        ->string(
                            'predikat_tahfizh',
                            50
                        )
                        ->nullable()
                        ->after('nilai_akhir_tahfizh');
                }

                /*
                |--------------------------------------------------------------------------
                | Catatan dan Pengesahan
                |--------------------------------------------------------------------------
                */
                if (
                    !Schema::hasColumn(
                        'snapshot_santri_semester',
                        'catatan_muhafizh_tahfizh'
                    )
                ) {
                    $table
                        ->text(
                            'catatan_muhafizh_tahfizh'
                        )
                        ->nullable()
                        ->after('predikat_tahfizh');
                }

                if (
                    !Schema::hasColumn(
                        'snapshot_santri_semester',
                        'catatan_waka_tahfizh'
                    )
                ) {
                    $table
                        ->text(
                            'catatan_waka_tahfizh'
                        )
                        ->nullable()
                        ->after('catatan_muhafizh_tahfizh');
                }

                if (
                    !Schema::hasColumn(
                        'snapshot_santri_semester',
                        'tanggal_validasi_tahfizh'
                    )
                ) {
                    $table
                        ->timestamp(
                            'tanggal_validasi_tahfizh'
                        )
                        ->nullable()
                        ->after('catatan_waka_tahfizh');
                }
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Hapus Kolom Hasil Tahfizh
    |--------------------------------------------------------------------------
    */
    public function down(): void
    {
        $namaTabel =
            'snapshot_santri_semester';

        $kolomTahfizh = [
            'status_validasi_tahfizh',
            'status_keikutsertaan_tahfizh',
            'jenis_pelaksanaan_tahfizh',

            'alasan_tidak_hadir_tahfizh',
            'tindak_lanjut_tahfizh',
            'tanggal_ujian_susulan_tahfizh',
            'keterangan_tidak_hadir_tahfizh',

            'tanggal_ujian_tahfizh',
            'jumlah_juz_hafalan_tahfizh',
            'materi_ujian_tahfizh',

            'nilai_hafalan_tahfizh',
            'nilai_tahsin_tahfizh',
            'nilai_akhir_tahfizh',
            'predikat_tahfizh',

            'catatan_muhafizh_tahfizh',
            'catatan_waka_tahfizh',
            'tanggal_validasi_tahfizh',
        ];

        $kolomTersedia =
            array_values(
                array_filter(
                    $kolomTahfizh,
                    function (string $kolom) use (
                        $namaTabel
                    ): bool {
                        return Schema::hasColumn(
                            $namaTabel,
                            $kolom
                        );
                    }
                )
            );

        if ($kolomTersedia === []) {
            return;
        }

        Schema::table(
            $namaTabel,
            function (
                Blueprint $table
            ) use (
                $kolomTersedia
            ) {
                $table->dropColumn(
                    $kolomTersedia
                );
            }
        );
    }
};
