<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perizinan_santri', function (Blueprint $table) {
            if (Schema::hasColumn('perizinan_santri', 'divalidasi_pengasuhan_oleh')) {
                $table->renameColumn('divalidasi_pengasuhan_oleh', 'divalidasi_oleh_pengasuhan');
            }

            if (Schema::hasColumn('perizinan_santri', 'disetujui_kepala_oleh')) {
                $table->renameColumn('disetujui_kepala_oleh', 'disetujui_oleh_kepala');
            }
        });
    }

    public function down(): void
    {
        Schema::table('perizinan_santri', function (Blueprint $table) {
            if (Schema::hasColumn('perizinan_santri', 'divalidasi_oleh_pengasuhan')) {
                $table->renameColumn('divalidasi_oleh_pengasuhan', 'divalidasi_pengasuhan_oleh');
            }

            if (Schema::hasColumn('perizinan_santri', 'disetujui_oleh_kepala')) {
                $table->renameColumn('disetujui_oleh_kepala', 'disetujui_kepala_oleh');
            }
        });
    }
};
