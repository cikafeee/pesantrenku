<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('jenis_pelanggaran', 'pasal')) {
            Schema::table('jenis_pelanggaran', function (Blueprint $table) {
                $table->dropColumn('pasal');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('jenis_pelanggaran', 'pasal')) {
            Schema::table('jenis_pelanggaran', function (Blueprint $table) {
                $table->string('pasal')
                    ->nullable()
                    ->after('poin');
            });
        }
    }
};
