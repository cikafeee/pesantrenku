<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pindah_grade', function (Blueprint $table) {
            $table->id('id_pindah_grade');

            $table->unsignedBigInteger('santri_id');

            $table->unsignedBigInteger('kelas_id')->nullable();

            $table->unsignedBigInteger('halaqah_lama_id')->nullable();
            $table->unsignedBigInteger('muhafizh_lama_id')->nullable();

            $table->unsignedBigInteger('halaqah_baru_id')->nullable();
            $table->unsignedBigInteger('muhafizh_baru_id')->nullable();

            $table->date('tanggal_pindah');
            $table->text('alasan')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();

            $table->timestamps();

            $table->foreign('santri_id')
                ->references('id_santri')
                ->on('santri')
                ->onDelete('cascade');

            $table->foreign('kelas_id')
                ->references('id_kelas')
                ->on('kelas')
                ->onDelete('set null');

            $table->foreign('halaqah_lama_id')
                ->references('id_halaqah')
                ->on('halaqah')
                ->onDelete('set null');

            $table->foreign('muhafizh_lama_id')
                ->references('id_muhafizh')
                ->on('muhafizh')
                ->onDelete('set null');

            $table->foreign('halaqah_baru_id')
                ->references('id_halaqah')
                ->on('halaqah')
                ->onDelete('set null');

            $table->foreign('muhafizh_baru_id')
                ->references('id_muhafizh')
                ->on('muhafizh')
                ->onDelete('set null');

            $table->foreign('created_by')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pindah_grade');
    }
};
