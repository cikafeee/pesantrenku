<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pindah_grade', function (Blueprint $table) {
            $table->string('semester')->nullable()->after('tanggal_pindah');
            $table->unsignedInteger('total_halaman_hafalan')->default(0)->after('semester');
            $table->enum('status_tasmi', ['Sudah', 'Belum'])->default('Belum')->after('total_halaman_hafalan');
            $table->unsignedTinyInteger('nilai_evaluasi')->nullable()->after('status_tasmi');
            $table->enum('hasil_evaluasi_grade', ['Naik Grade', 'Tetap Grade', 'Turun Grade'])->nullable()->after('nilai_evaluasi');
            $table->text('catatan_evaluasi')->nullable()->after('hasil_evaluasi_grade');
        });
    }

    public function down(): void
    {
        Schema::table('pindah_grade', function (Blueprint $table) {
            $table->dropColumn([
                'semester',
                'total_halaman_hafalan',
                'status_tasmi',
                'nilai_evaluasi',
                'hasil_evaluasi_grade',
                'catatan_evaluasi',
            ]);
        });
    }
};
