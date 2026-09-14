<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('muhafizh', function (Blueprint $table) {
            if (!Schema::hasColumn('muhafizh', 'tingkat_kelas')) {
                $table->string('tingkat_kelas')->nullable()->after('nama_muhafizh');
            }

            if (!Schema::hasColumn('muhafizh', 'grade_halaqah')) {
                $table->string('grade_halaqah')->nullable()->after('tingkat_kelas');
            }

            if (!Schema::hasColumn('muhafizh', 'kelompok_halaqah')) {
                $table->string('kelompok_halaqah')->nullable()->after('grade_halaqah');
            }

            if (!Schema::hasColumn('muhafizh', 'kapasitas_santri')) {
                $table->integer('kapasitas_santri')->nullable()->after('kelompok_halaqah');
            }
        });
    }

    public function down(): void
    {
        Schema::table('muhafizh', function (Blueprint $table) {
            if (Schema::hasColumn('muhafizh', 'kapasitas_santri')) {
                $table->dropColumn('kapasitas_santri');
            }

            if (Schema::hasColumn('muhafizh', 'kelompok_halaqah')) {
                $table->dropColumn('kelompok_halaqah');
            }

            if (Schema::hasColumn('muhafizh', 'grade_halaqah')) {
                $table->dropColumn('grade_halaqah');
            }

            if (Schema::hasColumn('muhafizh', 'tingkat_kelas')) {
                $table->dropColumn('tingkat_kelas');
            }
        });
    }
};
