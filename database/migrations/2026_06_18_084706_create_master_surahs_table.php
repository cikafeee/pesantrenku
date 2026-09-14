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
        Schema::create('master_surah', function (Blueprint $table) {
            $table->id('id_surah');
            $table->integer('nomor_surah')->unique();
            $table->string('nama_surah');
            $table->integer('jumlah_ayat');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_surah');
    }
};
