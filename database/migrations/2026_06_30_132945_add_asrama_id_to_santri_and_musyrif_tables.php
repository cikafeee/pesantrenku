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
        if (!Schema::hasColumn('santri', 'asrama_id')) {
            Schema::table('santri', function (Blueprint $table) {
                $table->unsignedBigInteger('asrama_id')->nullable()->after('musyrif_id');
            });
        }

        Schema::table('santri', function (Blueprint $table) {
            $table->foreign('asrama_id')
                ->references('id_asrama')
                ->on('asrama')
                ->nullOnDelete();
        });

        if (!Schema::hasColumn('musyrif', 'asrama_id')) {
            Schema::table('musyrif', function (Blueprint $table) {
                $table->unsignedBigInteger('asrama_id')->nullable()->after('nama_musyrif');
            });
        }

        Schema::table('musyrif', function (Blueprint $table) {
            $table->foreign('asrama_id')
                ->references('id_asrama')
                ->on('asrama')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('santri', function (Blueprint $table) {
            $table->dropForeign(['asrama_id']);
            $table->dropColumn('asrama_id');
        });

        Schema::table('musyrif', function (Blueprint $table) {
            $table->dropForeign(['asrama_id']);
            $table->dropColumn('asrama_id');
        });
    }
};
