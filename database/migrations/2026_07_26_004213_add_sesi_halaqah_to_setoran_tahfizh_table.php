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
        Schema::table(
            'setoran_tahfizh',
            function (Blueprint $table) {
                $table
                    ->enum(
                        'sesi_halaqah',
                        [
                            'Subuh',
                            'Ashar',
                            'Isya',
                        ]
                    )
                    ->nullable()
                    ->after('tanggal_setoran');

                $table->index(
                    'sesi_halaqah',
                    'setoran_tahfizh_sesi_halaqah_index'
                );
            }
        );
    }

    public function down(): void
    {
        Schema::table(
            'setoran_tahfizh',
            function (Blueprint $table) {
                $table->dropIndex(
                    'setoran_tahfizh_sesi_halaqah_index'
                );

                $table->dropColumn(
                    'sesi_halaqah'
                );
            }
        );
    }
};
