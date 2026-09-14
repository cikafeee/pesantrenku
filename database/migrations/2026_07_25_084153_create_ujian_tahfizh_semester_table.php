<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'ujian_tahfizh_semester',
            function (Blueprint $table) {
                $table->id(
                    'id_ujian_tahfizh_semester'
                );

                /*
                |--------------------------------------------------------------------------
                | Identitas Santri dan Muhafizh
                |--------------------------------------------------------------------------
                */
                $table->unsignedBigInteger(
                    'santri_id'
                );

                $table->unsignedBigInteger(
                    'muhafizh_id'
                )->nullable();

                /*
                |--------------------------------------------------------------------------
                | Periode Akademik
                |--------------------------------------------------------------------------
                */
                $table->enum(
                    'semester',
                    [
                        'Ganjil',
                        'Genap',
                    ]
                );

                $table->string(
                    'tahun_pelajaran',
                    20
                );

                $table->date(
                    'tanggal_ujian'
                )->nullable();

                /*
                |--------------------------------------------------------------------------
                | Materi dan Capaian Hafalan
                |--------------------------------------------------------------------------
                |
                | Mendukung nilai pecahan, misalnya:
                | 1,50 Juz
                | 2,25 Juz
                |
                */
                $table->decimal(
                    'jumlah_juz_hafalan',
                    4,
                    2
                )->default(0);

                $table->text(
                    'materi_ujian'
                )->nullable();

                /*
                |--------------------------------------------------------------------------
                | Penilaian
                |--------------------------------------------------------------------------
                */
                $table->unsignedTinyInteger(
                    'nilai_hafalan'
                )->nullable();

                $table->unsignedTinyInteger(
                    'nilai_tahsin'
                )->nullable();

                $table->decimal(
                    'nilai_akhir',
                    5,
                    2
                )->nullable();

                $table->string(
                    'predikat',
                    30
                )->nullable();

                $table->text(
                    'catatan_muhafizh'
                )->nullable();

                /*
                |--------------------------------------------------------------------------
                | Proses Validasi
                |--------------------------------------------------------------------------
                */
                $table->enum(
                    'status_validasi',
                    [
                        'Draft',
                        'Menunggu Validasi',
                        'Disetujui',
                    ]
                )->default('Draft');

                $table->dateTime(
                    'tanggal_pengajuan'
                )->nullable();

                $table->dateTime(
                    'tanggal_validasi'
                )->nullable();

                $table->text(
                    'catatan_waka'
                )->nullable();

                /*
                |--------------------------------------------------------------------------
                | User Pencatat dan Validator
                |--------------------------------------------------------------------------
                */
                $table->unsignedBigInteger(
                    'created_by'
                )->nullable();

                $table->unsignedBigInteger(
                    'validated_by'
                )->nullable();

                $table->timestamps();

                /*
                |--------------------------------------------------------------------------
                | Foreign Key
                |--------------------------------------------------------------------------
                */
                $table->foreign('santri_id')
                    ->references('id_santri')
                    ->on('santri')
                    ->cascadeOnDelete();

                $table->foreign('muhafizh_id')
                    ->references('id_muhafizh')
                    ->on('muhafizh')
                    ->nullOnDelete();

                $table->foreign('created_by')
                    ->references('id')
                    ->on('users')
                    ->nullOnDelete();

                $table->foreign('validated_by')
                    ->references('id')
                    ->on('users')
                    ->nullOnDelete();

                /*
                |--------------------------------------------------------------------------
                | Satu Santri Hanya Memiliki Satu Hasil per Semester
                |--------------------------------------------------------------------------
                */
                $table->unique(
                    [
                        'santri_id',
                        'semester',
                        'tahun_pelajaran',
                    ],
                    'ujian_tahfizh_semester_unique'
                );
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'ujian_tahfizh_semester'
        );
    }
};
