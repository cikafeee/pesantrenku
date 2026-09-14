<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('asrama', function (Blueprint $table) {
            $table->unique('nama_asrama');
        });
    }

    public function down()
    {
        Schema::table('asrama', function (Blueprint $table) {
            $table->dropUnique(['nama_asrama']);
        });
    }
};
