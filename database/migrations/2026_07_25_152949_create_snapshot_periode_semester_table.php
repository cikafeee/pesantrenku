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
            'snapshot_periode_semester',
            function (Blueprint $table) {
                $table->bigIncrements(
                    'id_snapshot_periode'
                );

                /*
                |--------------------------------------------------------------------------
                | Periode Akademik
                |--------------------------------------------------------------------------
                */
                $table->unsignedBigInteger(
                    'periode_id'
                );

                /*
                |--------------------------------------------------------------------------
                | Status Snapshot
                |--------------------------------------------------------------------------
                |
                | Draft:
                | Masih dapat disinkronkan dengan data santri terbaru.
                |
                | Final:
                | Sudah dikunci dan tidak boleh berubah lagi.
                |
                */
                $table->string(
                    'status_snapshot',
                    20
                )->default('Draft');

                /*
                |--------------------------------------------------------------------------
                | Informasi Pembuatan dan Penguncian
                |--------------------------------------------------------------------------
                */
                $table->timestamp(
                    'generated_at'
                )->nullable();

                $table->timestamp(
                    'locked_at'
                )->nullable();

                $table->unsignedBigInteger(
                    'created_by'
                )->nullable();

                $table->unsignedBigInteger(
                    'locked_by'
                )->nullable();

                $table->timestamps();

                /*
                |--------------------------------------------------------------------------
                | Satu Periode Hanya Memiliki Satu Snapshot
                |--------------------------------------------------------------------------
                */
                $table->unique(
                    'periode_id',
                    'uq_snapshot_periode_semester_periode'
                );

                /*
                |--------------------------------------------------------------------------
                | Foreign Key Periode
                |--------------------------------------------------------------------------
                */
                $table->foreign(
                    'periode_id',
                    'fk_snapshot_periode_semester_periode'
                )
                    ->references('id_periode')
                    ->on('periode_akademik')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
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
            'snapshot_periode_semester'
        );
    }
};
