<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perizinan_santri', function (Blueprint $table) {
            $table->string('klasifikasi_izin')->default('Jarak Dekat')->after('jenis_izin');

            $table->string('diajukan_oleh')->nullable()->after('status_izin');

            $table->string('divalidasi_pengasuhan_oleh')->nullable()->after('diajukan_oleh');
            $table->dateTime('tanggal_validasi_pengasuhan')->nullable()->after('divalidasi_pengasuhan_oleh');

            $table->string('disetujui_kepala_oleh')->nullable()->after('tanggal_validasi_pengasuhan');
            $table->dateTime('tanggal_approval_kepala')->nullable()->after('disetujui_kepala_oleh');

            $table->string('diselesaikan_oleh')->nullable()->after('tanggal_approval_kepala');
            $table->dateTime('tanggal_selesai_izin')->nullable()->after('diselesaikan_oleh');
        });
    }

    public function down(): void
    {
        Schema::table('perizinan_santri', function (Blueprint $table) {
            $table->dropColumn([
                'klasifikasi_izin',
                'diajukan_oleh',
                'divalidasi_pengasuhan_oleh',
                'tanggal_validasi_pengasuhan',
                'disetujui_kepala_oleh',
                'tanggal_approval_kepala',
                'diselesaikan_oleh',
                'tanggal_selesai_izin',
            ]);
        });
    }
};
