<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perizinan_santri', function (Blueprint $table) {
            $table->string('divalidasi_oleh_ketua_rayon')->nullable()->after('disetujui_oleh');
            $table->timestamp('tanggal_validasi_ketua_rayon')->nullable()->after('divalidasi_oleh_ketua_rayon');

            $table->string('disetujui_oleh_pengasuhan')->nullable()->after('tanggal_validasi_ketua_rayon');
            $table->timestamp('tanggal_approval_pengasuhan')->nullable()->after('disetujui_oleh_pengasuhan');
        });
    }

    public function down(): void
    {
        Schema::table('perizinan_santri', function (Blueprint $table) {
            $table->dropColumn([
                'divalidasi_oleh_ketua_rayon',
                'tanggal_validasi_ketua_rayon',
                'disetujui_oleh_pengasuhan',
                'tanggal_approval_pengasuhan',
            ]);
        });
    }
};
