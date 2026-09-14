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
        Schema::table('muhafizh', function (Blueprint $table) {
            $table->unsignedBigInteger('halaqah_id')->nullable()->after('id_muhafizh');

            $table->foreign('halaqah_id')
                ->references('id_halaqah')
                ->on('halaqah')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('muhafizh', function (Blueprint $table) {
            $table->dropForeign(['halaqah_id']);
            $table->dropColumn('halaqah_id');
        });
    }
};
