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
        Schema::create('perizinan_santri', function (Blueprint $table) {
            $table->id('id_perizinan');

            $table->unsignedBigInteger('santri_id');

            $table->enum('jenis_izin', [
                'Pulang',
                'Sakit',
                'Keperluan Keluarga',
                'Kegiatan Sekolah',
                'Lainnya',
            ]);

            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();

            $table->text('alasan')->nullable();

            $table->enum('status_izin', [
                'Diajukan',
                'Disetujui',
                'Ditolak',
                'Selesai',
            ])->default('Diajukan');

            $table->string('disetujui_oleh')->nullable();
            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->foreign('santri_id')
                ->references('id_santri')
                ->on('santri')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perizinan_santri');
    }
};
