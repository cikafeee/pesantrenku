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
        Schema::create('pelanggaran_santri', function (Blueprint $table) {
            $table->id('id_pelanggaran');

            $table->unsignedBigInteger('santri_id');
            $table->unsignedBigInteger('jenis_pelanggaran_id');
            $table->unsignedBigInteger('kelas_id')->nullable();

            $table->date('tanggal');
            $table->string('tahun_pelajaran', 20);
            $table->integer('poin_negatif')->default(0);

            $table->text('catatan')->nullable();
            $table->enum('status_penyelesaian', ['Belum Selesai', 'Selesai'])->default('Belum Selesai');
            $table->text('tindak_lanjut')->nullable();
            $table->string('ditangani_oleh')->nullable();

            $table->timestamps();

            $table->foreign('santri_id')
                ->references('id_santri')
                ->on('santri')
                ->cascadeOnDelete();

            $table->foreign('jenis_pelanggaran_id')
                ->references('id_jenis_pelanggaran')
                ->on('jenis_pelanggaran')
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
        Schema::dropIfExists('pelanggaran_santri');
    }
};
