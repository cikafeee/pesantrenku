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
        Schema::create('setoran_tahfizh', function (Blueprint $table) {
            $table->id('id_setoran');

            $table->unsignedBigInteger('santri_id');
            $table->unsignedBigInteger('surah_id');

            $table->integer('ayat_awal');
            $table->integer('ayat_akhir');

            $table->date('tanggal_setoran');

            $table->enum('status_setoran', [
                'Lancar',
                'Mengulang',
                'Belum Lancar'
            ])->default('Lancar');

            $table->integer('nilai')->nullable();

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->foreign('santri_id')
                ->references('id_santri')
                ->on('santri')
                ->cascadeOnDelete();

            $table->foreign('surah_id')
                ->references('id_surah')
                ->on('master_surah')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setoran_tahfizh');
    }
};
