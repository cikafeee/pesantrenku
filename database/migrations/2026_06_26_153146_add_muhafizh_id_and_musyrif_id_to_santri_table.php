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
            $table->unsignedBigInteger('muhafizh_id')->nullable()->after('halaqah_id');
            $table->unsignedBigInteger('musyrif_id')->nullable()->after('muhafizh_id');

            $table->foreign('muhafizh_id')
                ->references('id_muhafizh')
                ->on('muhafizh')
                ->nullOnDelete();

            $table->foreign('musyrif_id')
                ->references('id_musyrif')
                ->on('musyrif')
                ->nullOnDelete();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('santri', function (Blueprint $table) {
            $table->dropForeign(['muhafizh_id']);
            $table->dropForeign(['musyrif_id']);
            $table->dropColumn(['muhafizh_id', 'musyrif_id']);
        });
    }
};
