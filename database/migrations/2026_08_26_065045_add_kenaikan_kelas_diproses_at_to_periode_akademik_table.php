<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table(
            'periode_akademik',
            function (Blueprint $table) {
                $table->timestamp(
                    'kenaikan_kelas_diproses_at'
                )
                    ->nullable()
                    ->after('status');
            }
        );
    }

    public function down(): void
    {
        Schema::table(
            'periode_akademik',
            function (Blueprint $table) {
                $table->dropColumn(
                    'kenaikan_kelas_diproses_at'
                );
            }
        );
    }
};
