<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('absensi_tahfizh', function (Blueprint $table) {
            $table->id('id_absensi');

            $table->unsignedBigInteger('santri_id');
            $table->unsignedBigInteger('kelas_id');
            $table->unsignedBigInteger('halaqah_id');

            $table->date('tanggal');

            $table->enum('status_absensi', [
                'Hadir',
                'Izin',
                'Sakit',
                'Alfa'
            ])->default('Hadir');

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->foreign('santri_id')
                ->references('id_santri')
                ->on('santri')
                ->cascadeOnDelete();

            $table->foreign('kelas_id')
                ->references('id_kelas')
                ->on('kelas')
                ->cascadeOnDelete();

            $table->foreign('halaqah_id')
                ->references('id_halaqah')
                ->on('halaqah')
                ->cascadeOnDelete();

            $table->unique(['santri_id', 'tanggal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensi_tahfizh');
    }
};
