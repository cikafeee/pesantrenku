<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
    |--------------------------------------------------------------------------
    | Jalankan Migration
    |--------------------------------------------------------------------------
    */
    public function up(): void
    {
        Schema::create(
            'snapshot_santri_semester',
            function (Blueprint $table) {
                $table->bigIncrements(
                    'id_snapshot_santri'
                );

                /*
                |--------------------------------------------------------------------------
                | Header Snapshot
                |--------------------------------------------------------------------------
                */
                $table->unsignedBigInteger(
                    'snapshot_periode_id'
                );

                /*
                |--------------------------------------------------------------------------
                | Identitas Dasar Santri
                |--------------------------------------------------------------------------
                |
                | santri_id tetap disimpan sebagai referensi, tetapi nama
                | dan NIS juga disalin agar laporan historis tidak berubah.
                |
                */
                $table->unsignedBigInteger(
                    'santri_id'
                );

                $table->string(
                    'nis',
                    50
                );

                $table->string(
                    'nama_santri',
                    150
                );

                /*
                |--------------------------------------------------------------------------
                | Snapshot Kelas
                |--------------------------------------------------------------------------
                */
                $table->unsignedBigInteger(
                    'kelas_id'
                )->nullable();

                $table->string(
                    'nama_kelas',
                    100
                )->nullable();

                /*
                |--------------------------------------------------------------------------
                | Snapshot Halaqah dan Grade
                |--------------------------------------------------------------------------
                */
                $table->unsignedBigInteger(
                    'halaqah_id'
                )->nullable();

                $table->string(
                    'nama_halaqah',
                    100
                )->nullable();

                $table->string(
                    'grade_halaqah',
                    20
                )->nullable();

                /*
                |--------------------------------------------------------------------------
                | Snapshot Asrama
                |--------------------------------------------------------------------------
                */
                $table->unsignedBigInteger(
                    'asrama_id'
                )->nullable();

                $table->string(
                    'nama_asrama',
                    100
                )->nullable();

                /*
                |--------------------------------------------------------------------------
                | Snapshot Muhafizh
                |--------------------------------------------------------------------------
                */
                $table->unsignedBigInteger(
                    'muhafizh_id'
                )->nullable();

                $table->string(
                    'nama_muhafizh',
                    150
                )->nullable();

                /*
                |--------------------------------------------------------------------------
                | Snapshot Musyrif
                |--------------------------------------------------------------------------
                */
                $table->unsignedBigInteger(
                    'musyrif_id'
                )->nullable();

                $table->string(
                    'nama_musyrif',
                    150
                )->nullable();

                /*
                |--------------------------------------------------------------------------
                | Status Santri pada Periode Tersebut
                |--------------------------------------------------------------------------
                */
                $table->string(
                    'status_santri',
                    30
                )->nullable();

                $table->timestamps();

                /*
                |--------------------------------------------------------------------------
                | Foreign Key Header Snapshot
                |--------------------------------------------------------------------------
                */
                $table->foreign(
                    'snapshot_periode_id',
                    'fk_snapshot_santri_header'
                )
                    ->references(
                        'id_snapshot_periode'
                    )
                    ->on(
                        'snapshot_periode_semester'
                    )
                    ->cascadeOnUpdate()
                    ->cascadeOnDelete();

                /*
                |--------------------------------------------------------------------------
                | Satu Santri Hanya Sekali dalam Satu Snapshot
                |--------------------------------------------------------------------------
                */
                $table->unique(
                    [
                        'snapshot_periode_id',
                        'santri_id',
                    ],
                    'uq_snapshot_santri_periode_santri'
                );

                /*
                |--------------------------------------------------------------------------
                | NIS Juga Tidak Boleh Duplikat dalam Satu Snapshot
                |--------------------------------------------------------------------------
                */
                $table->unique(
                    [
                        'snapshot_periode_id',
                        'nis',
                    ],
                    'uq_snapshot_santri_periode_nis'
                );

                /*
                |--------------------------------------------------------------------------
                | Index untuk Filter Laporan
                |--------------------------------------------------------------------------
                */
                $table->index(
                    'kelas_id',
                    'idx_snapshot_santri_kelas'
                );

                $table->index(
                    'halaqah_id',
                    'idx_snapshot_santri_halaqah'
                );

                $table->index(
                    'asrama_id',
                    'idx_snapshot_santri_asrama'
                );

                $table->index(
                    'muhafizh_id',
                    'idx_snapshot_santri_muhafizh'
                );

                $table->index(
                    'musyrif_id',
                    'idx_snapshot_santri_musyrif'
                );

                $table->index(
                    'status_santri',
                    'idx_snapshot_santri_status'
                );
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Batalkan Migration
    |--------------------------------------------------------------------------
    */
    public function down(): void
    {
        Schema::dropIfExists(
            'snapshot_santri_semester'
        );
    }
};
