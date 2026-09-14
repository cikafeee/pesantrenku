<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perizinan_santri', function (Blueprint $table) {
            $table->date('tanggal_kembali')->nullable()->after('tanggal_selesai');
            $table->string('status_kembali')->nullable()->after('tanggal_kembali');
            $table->integer('hari_terlambat')->default(0)->after('status_kembali');
            $table->text('catatan_kembali')->nullable()->after('hari_terlambat');
        });
    }

    public function down(): void
    {
        Schema::table('perizinan_santri', function (Blueprint $table) {
            $table->dropColumn([
                'tanggal_kembali',
                'status_kembali',
                'hari_terlambat',
                'catatan_kembali',
            ]);
        });
    }
};
