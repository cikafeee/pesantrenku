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
        Schema::create('tindak_lanjut_kedisiplinan', function (Blueprint $table) {
            $table->id('id_tindak_lanjut');

            $table->unsignedBigInteger('santri_id');
            $table->string('tahun_pelajaran', 9);

            // Snapshot poin ketika tindak lanjut dicatat.
            $table->unsignedInteger('poin_saat_tindakan')->default(0);

            $table->string('jenis_tindak_lanjut');
            $table->date('tanggal_tindak_lanjut');

            $table->enum('status', [
                'Belum Dilaksanakan',
                'Dalam Proses',
                'Selesai',
            ])->default('Belum Dilaksanakan');

            $table->string('ditangani_oleh')->nullable();
            $table->string('nomor_surat')->nullable();
            $table->text('hasil_penanganan')->nullable();
            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->foreign('santri_id')
                ->references('id_santri')
                ->on('santri')
                ->cascadeOnDelete();

            $table->index(['santri_id', 'tahun_pelajaran']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tindak_lanjut_kedisiplinan');
    }
};
