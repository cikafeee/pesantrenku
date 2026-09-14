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
        Schema::table('santri', function (Blueprint $table) {
            $table->foreign('kelas_id')
                ->references('id_kelas')
                ->on('kelas')
                ->nullOnDelete();

            $table->foreign('halaqah_id')
                ->references('id_halaqah')
                ->on('halaqah')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('santri', function (Blueprint $table) {
            $table->dropForeign(['kelas_id']);
            $table->dropForeign(['halaqah_id']);
        });
    }
};
