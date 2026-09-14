<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tindak_lanjut_kedisiplinan', function (Blueprint $table) {
            $table->unsignedBigInteger('diajukan_oleh')->nullable()->after('catatan');
            $table->unsignedBigInteger('ditindaklanjuti_oleh')->nullable()->after('diajukan_oleh');
            $table->date('tanggal_diajukan')->nullable()->after('ditindaklanjuti_oleh');
            $table->date('tanggal_selesai')->nullable()->after('tanggal_diajukan');

            $table->foreign('diajukan_oleh')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('ditindaklanjuti_oleh')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tindak_lanjut_kedisiplinan', function (Blueprint $table) {
            $table->dropForeign(['diajukan_oleh']);
            $table->dropForeign(['ditindaklanjuti_oleh']);

            $table->dropColumn([
                'diajukan_oleh',
                'ditindaklanjuti_oleh',
                'tanggal_diajukan',
                'tanggal_selesai',
            ]);
        });
    }
};
