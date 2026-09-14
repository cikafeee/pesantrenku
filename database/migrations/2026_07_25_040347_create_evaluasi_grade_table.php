<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluasi_grade', function (Blueprint $table) {
            $table->id('id_evaluasi_grade');

            /*
             * Santri yang dievaluasi.
             */
            $table->unsignedBigInteger('santri_id');

            /*
             * Muhafizh yang mengajukan rekomendasi.
             */
            $table->unsignedBigInteger('muhafizh_id')->nullable();

            /*
             * Snapshot periode evaluasi.
             *
             * Kita simpan semester dan tahun pelajaran agar riwayat
             * tetap dapat dibaca walaupun periode akademik berubah.
             */
            $table->string('semester', 20);
            $table->string('tahun_pelajaran', 20);

            /*
             * Grade santri saat rekomendasi dibuat.
             */
            $table->string('grade_saat_ini', 10)->nullable();

            /*
             * Nilai dihitung dari seluruh Ziyadah pada semester aktif.
             */
            $table->decimal(
                'nilai_rata_rata_ziyadah',
                5,
                2
            )->nullable();

            $table
                ->unsignedInteger('jumlah_setoran_ziyadah')
                ->default(0);

            /*
             * Rekomendasi awal dari Muhafizh.
             */
            $table->enum('rekomendasi_muhafizh', [
                'Naik Grade',
                'Tetap Grade',
            ]);

            $table->text('catatan_muhafizh')->nullable();

            /*
             * Status proses validasi oleh Waka Tahfizh.
             */
            $table->enum('status_validasi', [
                'Menunggu',
                'Disetujui',
                'Ditolak',
            ])->default('Menunggu');

            /*
             * Keputusan final Waka.
             * Masih nullable saat pengajuan belum diperiksa.
             */
            $table->enum('hasil_evaluasi_final', [
                'Naik Grade',
                'Tetap Grade',
            ])->nullable();

            /*
             * Hanya digunakan ketika keputusan final adalah Naik Grade.
             */
            $table
                ->unsignedBigInteger('halaqah_baru_id')
                ->nullable();

            $table
                ->unsignedBigInteger('muhafizh_baru_id')
                ->nullable();

            $table->text('catatan_waka')->nullable();

            $table
                ->date('tanggal_pengajuan')
                ->nullable();

            $table
                ->date('tanggal_validasi')
                ->nullable();

            /*
             * Audit akun pengguna.
             */
            $table
                ->unsignedBigInteger('created_by')
                ->nullable();

            $table
                ->unsignedBigInteger('validated_by')
                ->nullable();

            $table->timestamps();

            $table->foreign('santri_id')
                ->references('id_santri')
                ->on('santri')
                ->cascadeOnDelete();

            $table->foreign('muhafizh_id')
                ->references('id_muhafizh')
                ->on('muhafizh')
                ->nullOnDelete();

            $table->foreign('halaqah_baru_id')
                ->references('id_halaqah')
                ->on('halaqah')
                ->nullOnDelete();

            $table->foreign('muhafizh_baru_id')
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
             * Satu santri hanya boleh mempunyai satu pengajuan
             * dalam semester dan tahun pelajaran yang sama.
             */
            $table->unique(
                [
                    'santri_id',
                    'semester',
                    'tahun_pelajaran',
                ],
                'evaluasi_grade_periode_unique'
            );

            $table->index([
                'status_validasi',
                'semester',
                'tahun_pelajaran',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluasi_grade');
    }
};
