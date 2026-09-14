<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->unsignedBigInteger('kelas_berikutnya_id')
                ->nullable()
                ->after('nama_kelas');

            $table->foreign('kelas_berikutnya_id')
                ->references('id_kelas')
                ->on('kelas')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->dropForeign([
                'kelas_berikutnya_id'
            ]);

            $table->dropColumn(
                'kelas_berikutnya_id'
            );
        });
    }
};
