<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ujian_kenaikan_juz', function (Blueprint $table) {
            $table->id('id_ujian_juz');

            $table->unsignedBigInteger('santri_id');
            $table->unsignedBigInteger('muhafizh_id')->nullable();

            /*
             * Contoh:
             * juz_diuji = 2
             * juz_tujuan = 3
             */
            $table->unsignedTinyInteger('juz_diuji');
            $table->unsignedTinyInteger('juz_tujuan');

            /*
             * Syarat ujian minimal 10 halaman atau setengah juz.
             */
            $table->unsignedSmallInteger('total_halaman_diuji');

            /*
             * Berdasarkan aturan pesantren:
             * Muhafizh memberikan 3 pertanyaan.
             */
            $table
                ->unsignedTinyInteger('jumlah_pertanyaan')
                ->default(3);

            /*
             * Rentang nilai yang digunakan 0–95.
             * Nilai di bawah 75 tetap disimpan sebagai ujian gagal.
             */
            $table->unsignedTinyInteger('nilai_ujian');

            $table->string('predikat', 50);

            $table->enum('status_ujian', [
                'Lulus',
                'Tidak Lulus',
            ]);

            $table->date('tanggal_ujian');
            $table->text('catatan')->nullable();

            /*
             * Menyimpan akun yang melakukan input sebagai audit.
             */
            $table->unsignedBigInteger('created_by')->nullable();

            $table->timestamps();

            $table->foreign('santri_id')
                ->references('id_santri')
                ->on('santri')
                ->cascadeOnDelete();

            $table->foreign('muhafizh_id')
                ->references('id_muhafizh')
                ->on('muhafizh')
                ->nullOnDelete();

            $table->foreign('created_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->index([
                'santri_id',
                'juz_diuji',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ujian_kenaikan_juz');
    }
};
