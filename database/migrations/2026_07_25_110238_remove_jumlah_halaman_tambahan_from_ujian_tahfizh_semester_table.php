<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (
            Schema::hasColumn(
                'ujian_tahfizh_semester',
                'jumlah_halaman_tambahan'
            )
        ) {
            Schema::table(
                'ujian_tahfizh_semester',
                function (Blueprint $table) {
                    $table->dropColumn(
                        'jumlah_halaman_tambahan'
                    );
                }
            );
        }
    }

    public function down(): void
    {
        if (
            !Schema::hasColumn(
                'ujian_tahfizh_semester',
                'jumlah_halaman_tambahan'
            )
        ) {
            Schema::table(
                'ujian_tahfizh_semester',
                function (Blueprint $table) {
                    $table
                        ->unsignedTinyInteger(
                            'jumlah_halaman_tambahan'
                        )
                        ->default(0)
                        ->after(
                            'jumlah_juz_hafalan'
                        );
                }
            );
        }
    }
};
