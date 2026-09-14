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
        Schema::create('prestasi_santri', function (Blueprint $table) {
            $table->id('id_prestasi');

            $table->unsignedBigInteger('santri_id');
            $table->unsignedBigInteger('jenis_prestasi_id');
            $table->unsignedBigInteger('kelas_id')->nullable();

            $table->date('tanggal');
            $table->string('tahun_pelajaran', 20);
            $table->integer('poin_positif')->default(0);

            $table->string('bukti')->nullable();
            $table->text('catatan')->nullable();
            $table->string('diverifikasi_oleh')->nullable();

            $table->timestamps();

            $table->foreign('santri_id')
                ->references('id_santri')
                ->on('santri')
                ->cascadeOnDelete();

            $table->foreign('jenis_prestasi_id')
                ->references('id_jenis_prestasi')
                ->on('jenis_prestasi')
                ->cascadeOnDelete();

            $table->foreign('kelas_id')
                ->references('id_kelas')
                ->on('kelas')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestasi_santri');
    }
};
