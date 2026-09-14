<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi_tahfizh', function (Blueprint $table) {
            $table->unsignedInteger('total_kehadiran')->default(0)->after('status_absensi');
        });
    }

    public function down(): void
    {
        Schema::table('absensi_tahfizh', function (Blueprint $table) {
            $table->dropColumn('total_kehadiran');
        });
    }
};
