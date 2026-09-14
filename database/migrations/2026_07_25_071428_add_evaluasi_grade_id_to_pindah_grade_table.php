<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
         * Field evaluasi lama dibuat nullable karena sekarang
         * data penilaian utama disimpan di evaluasi_grade.
         */
        if (
            Schema::hasColumn(
                'pindah_grade',
                'total_halaman_hafalan'
            )
        ) {
            DB::statement(
                'ALTER TABLE pindah_grade
                 MODIFY total_halaman_hafalan INT NULL'
            );
        }

        if (
            Schema::hasColumn(
                'pindah_grade',
                'status_tasmi'
            )
        ) {
            DB::statement(
                'ALTER TABLE pindah_grade
                 MODIFY status_tasmi VARCHAR(20) NULL'
            );
        }

        if (
            Schema::hasColumn(
                'pindah_grade',
                'nilai_evaluasi'
            )
        ) {
            DB::statement(
                'ALTER TABLE pindah_grade
                 MODIFY nilai_evaluasi INT NULL'
            );
        }

        if (
            Schema::hasColumn(
                'pindah_grade',
                'hasil_evaluasi_grade'
            )
        ) {
            DB::statement(
                'ALTER TABLE pindah_grade
                 MODIFY hasil_evaluasi_grade VARCHAR(50) NULL'
            );
        }

        Schema::table('pindah_grade', function (
            Blueprint $table
        ) {
            $table
                ->unsignedBigInteger('evaluasi_grade_id')
                ->nullable()
                ->unique()
                ->after('id_pindah_grade');

            $table
                ->foreign('evaluasi_grade_id')
                ->references('id_evaluasi_grade')
                ->on('evaluasi_grade')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pindah_grade', function (
            Blueprint $table
        ) {
            $table->dropForeign([
                'evaluasi_grade_id',
            ]);

            $table->dropUnique([
                'evaluasi_grade_id',
            ]);

            $table->dropColumn(
                'evaluasi_grade_id'
            );
        });
    }
};
