<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_juz', function (Blueprint $table) {
            $table->id('id_juz');

            $table
                ->unsignedTinyInteger('nomor_juz')
                ->unique();

            /*
             * Batas awal Juz.
             */
            $table->unsignedBigInteger('surah_awal_id');
            $table->unsignedSmallInteger('ayat_awal');

            /*
             * Batas akhir Juz.
             */
            $table->unsignedBigInteger('surah_akhir_id');
            $table->unsignedSmallInteger('ayat_akhir');

            /*
             * Referensi halaman Mushaf Madinah Hafs
             * dengan layout 604 halaman.
             */
            $table->unsignedSmallInteger('halaman_awal');
            $table->unsignedSmallInteger('halaman_akhir');
            $table->unsignedSmallInteger('jumlah_halaman');

            $table
                ->string('standar_mushaf', 100)
                ->default('Mushaf Madinah Hafs 604 halaman');

            $table->timestamps();

            $table->foreign('surah_awal_id')
                ->references('id_surah')
                ->on('master_surah')
                ->restrictOnDelete();

            $table->foreign('surah_akhir_id')
                ->references('id_surah')
                ->on('master_surah')
                ->restrictOnDelete();

            $table->index([
                'surah_awal_id',
                'ayat_awal',
            ]);

            $table->index([
                'surah_akhir_id',
                'ayat_akhir',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_juz');
    }
};
