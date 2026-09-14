<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perizinan_santri', function (Blueprint $table) {
            $table->unsignedBigInteger('diajukan_by')->nullable()->after('diajukan_oleh');
            $table->unsignedBigInteger('diubah_by')->nullable()->after('diajukan_by');

            $table->unsignedBigInteger('divalidasi_ketua_rayon_by')->nullable()->after('tanggal_validasi_ketua_rayon');
            $table->unsignedBigInteger('disetujui_pengasuhan_by')->nullable()->after('tanggal_approval_pengasuhan');

            $table->unsignedBigInteger('ditolak_by')->nullable()->after('alasan_penolakan');
            $table->unsignedBigInteger('diselesaikan_by')->nullable()->after('diselesaikan_oleh');

            $table->foreign('diajukan_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('diubah_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('divalidasi_ketua_rayon_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('disetujui_pengasuhan_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('ditolak_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('diselesaikan_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('perizinan_santri', function (Blueprint $table) {
            $table->dropForeign(['diajukan_by']);
            $table->dropForeign(['diubah_by']);
            $table->dropForeign(['divalidasi_ketua_rayon_by']);
            $table->dropForeign(['disetujui_pengasuhan_by']);
            $table->dropForeign(['ditolak_by']);
            $table->dropForeign(['diselesaikan_by']);

            $table->dropColumn([
                'diajukan_by',
                'diubah_by',
                'divalidasi_ketua_rayon_by',
                'disetujui_pengasuhan_by',
                'ditolak_by',
                'diselesaikan_by',
            ]);
        });
    }
};
