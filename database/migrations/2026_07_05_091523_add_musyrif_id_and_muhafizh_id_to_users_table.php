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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('musyrif_id')->nullable()->after('role');
            $table->unsignedBigInteger('muhafizh_id')->nullable()->after('musyrif_id');

            $table->foreign('musyrif_id')
                ->references('id_musyrif')
                ->on('musyrif')
                ->nullOnDelete();

            $table->foreign('muhafizh_id')
                ->references('id_muhafizh')
                ->on('muhafizh')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['musyrif_id']);
            $table->dropForeign(['muhafizh_id']);

            $table->dropColumn(['musyrif_id', 'muhafizh_id']);
        });
    }
};
