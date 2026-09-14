<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddKelasIdToAsramaTable extends Migration
{
    public function up()
    {
        Schema::table('asrama', function (Blueprint $table) {
            $table->unsignedBigInteger('kelas_id')->nullable()->after('id_asrama');

            $table->foreign('kelas_id')
                ->references('id_kelas')
                ->on('kelas')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('asrama', function (Blueprint $table) {
            $table->dropForeign(['kelas_id']);
            $table->dropColumn('kelas_id');
        });
    }
}
