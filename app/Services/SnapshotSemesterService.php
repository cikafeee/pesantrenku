<?php

namespace App\Services;

use App\Models\PeriodeAkademik;
use App\Models\Santri;
use App\Models\SnapshotPeriodeSemester;
use App\Models\SnapshotSantriSemester;
use App\Models\UjianTahfizhSemester;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SnapshotSemesterService
{
    /*
    |--------------------------------------------------------------------------
    | Sinkronkan Snapshot Draft
    |--------------------------------------------------------------------------
    |
    | Snapshot yang masih Draft boleh diperbarui berdasarkan data santri
    | dan hasil Ujian Tahfizh Semester resmi pada periode yang dipilih.
    |
    */
    public function sinkronkanDraft(
        PeriodeAkademik $periode,
        int $userId
    ): SnapshotPeriodeSemester {
        return DB::transaction(
            function () use (
                $periode,
                $userId
            ) {
                $snapshot =
                    $this->ambilAtauBuatHeader(
                        $periode,
                        $userId
                    );

                $this->pastikanMasihDraft(
                    $snapshot
                );

                $this->sinkronkanSantriAktif(
                    $snapshot,
                    $periode
                );

                $snapshot->update([
                    'generated_at' =>
                    now(),
                ]);

                return $snapshot->fresh([
                    'periode',
                    'detailSantri',
                ]);
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Finalkan Snapshot
    |--------------------------------------------------------------------------
    |
    | Sebelum dikunci, service melakukan sinkronisasi terakhir. Finalisasi
    | ditolak apabila hasil Tahfizh resmi seluruh santri belum lengkap.
    |
    */
    public function finalkan(
        PeriodeAkademik $periode,
        int $userId
    ): SnapshotPeriodeSemester {
        return DB::transaction(
            function () use (
                $periode,
                $userId
            ) {
                $snapshot =
                    $this->ambilAtauBuatHeader(
                        $periode,
                        $userId
                    );

                $this->pastikanMasihDraft(
                    $snapshot
                );

                $this->pastikanPeriodeBolehDifinalkan(
                    $periode
                );

                $this->sinkronkanSantriAktif(
                    $snapshot,
                    $periode
                );

                if (
                    !$snapshot
                        ->detailSantri()
                        ->exists()
                ) {
                    throw ValidationException::withMessages([
                        'snapshot' =>
                        'Snapshot tidak dapat difinalkan karena belum memiliki data santri.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Pastikan Hasil Tahfizh Resmi Sudah Final
                |--------------------------------------------------------------------------
                */
                $this->pastikanHasilTahfizhSiapDifinalkan(
                    $snapshot
                );

                $snapshot->update([
                    'status_snapshot' =>
                    SnapshotPeriodeSemester::STATUS_FINAL,

                    'generated_at' =>
                    now(),

                    'locked_at' =>
                    now(),

                    'locked_by' =>
                    $userId,
                ]);

                return $snapshot->fresh([
                    'periode',
                    'detailSantri',
                ]);
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Ambil atau Buat Header Snapshot
    |--------------------------------------------------------------------------
    */
    private function ambilAtauBuatHeader(
        PeriodeAkademik $periode,
        int $userId
    ): SnapshotPeriodeSemester {
        $snapshot =
            SnapshotPeriodeSemester::query()
            ->where(
                'periode_id',
                $periode->id_periode
            )
            ->lockForUpdate()
            ->first();

        if ($snapshot) {
            return $snapshot;
        }

        SnapshotPeriodeSemester::create([
            'periode_id' =>
            $periode->id_periode,

            'status_snapshot' =>
            SnapshotPeriodeSemester::STATUS_DRAFT,

            'generated_at' =>
            null,

            'locked_at' =>
            null,

            'created_by' =>
            $userId,

            'locked_by' =>
            null,
        ]);

        return SnapshotPeriodeSemester::query()
            ->where(
                'periode_id',
                $periode->id_periode
            )
            ->lockForUpdate()
            ->firstOrFail();
    }

    /*
    |--------------------------------------------------------------------------
    | Pastikan Snapshot Masih Draft
    |--------------------------------------------------------------------------
    */
    private function pastikanMasihDraft(
        SnapshotPeriodeSemester $snapshot
    ): void {
        if ($snapshot->isFinal()) {
            throw ValidationException::withMessages([
                'snapshot' =>
                'Snapshot semester sudah berstatus Final dan tidak dapat diubah kembali.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Pastikan Periode Boleh Difinalkan
    |--------------------------------------------------------------------------
    */
    private function pastikanPeriodeBolehDifinalkan(
        PeriodeAkademik $periode
    ): void {
        if ($periode->status === 'Aktif') {
            throw ValidationException::withMessages([
                'snapshot' =>
                'Snapshot periode aktif belum dapat difinalkan.',
            ]);
        }

        if (!$periode->tanggal_selesai) {
            throw ValidationException::withMessages([
                'snapshot' =>
                'Tanggal selesai periode belum tersedia.',
            ]);
        }

        $tanggalSelesai =
            Carbon::parse(
                $periode->tanggal_selesai
            )->endOfDay();

        if ($tanggalSelesai->gt(now())) {
            throw ValidationException::withMessages([
                'snapshot' =>
                'Snapshot belum dapat difinalkan sebelum tanggal akhir periode.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Sinkronkan Identitas dan Hasil Tahfizh Santri Aktif
    |--------------------------------------------------------------------------
    */
    private function sinkronkanSantriAktif(
        SnapshotPeriodeSemester $snapshot,
        PeriodeAkademik $periode
    ): void {
        $santriAktif =
            Santri::query()
            ->with([
                'kelas',
                'halaqah',
                'asrama',
                'muhafizh',
                'musyrif',
            ])
            ->where(
                'status',
                'Aktif'
            )
            ->orderBy(
                'id_santri'
            )
            ->get();

        $ujianTahfizhBySantri =
            collect();

        if ($santriAktif->isNotEmpty()) {
            $ujianTahfizhBySantri =
                UjianTahfizhSemester::query()
                ->whereIn(
                    'santri_id',
                    $santriAktif->pluck(
                        'id_santri'
                    )
                )
                ->where(
                    'semester',
                    $periode->semester
                )
                ->where(
                    'tahun_pelajaran',
                    $periode->tahun_pelajaran
                )
                ->where(
                    'status_validasi',
                    'Disetujui'
                )
                ->get()
                ->keyBy(
                    'santri_id'
                );
        }

        foreach ($santriAktif as $santri) {
            $ujianTahfizh =
                $ujianTahfizhBySantri->get(
                    $santri->id_santri
                );

            SnapshotSantriSemester::query()
                ->updateOrCreate(
                    [
                        'snapshot_periode_id' =>
                        $snapshot->id_snapshot_periode,

                        'santri_id' =>
                        $santri->id_santri,
                    ],
                    array_merge(
                        [
                            'nis' =>
                            (string) $santri->nis,

                            'nama_santri' =>
                            $santri->nama_santri,

                            'kelas_id' =>
                            $santri->kelas_id,

                            'nama_kelas' =>
                            $santri->kelas
                                ->nama_kelas
                                ?? null,

                            'halaqah_id' =>
                            $santri->halaqah_id,

                            'nama_halaqah' =>
                            $santri->halaqah
                                ->nama_halaqah
                                ?? null,

                            'grade_halaqah' =>
                            $santri->halaqah
                                ->grade_halaqah
                                ?? null,

                            'asrama_id' =>
                            $santri->asrama_id,

                            'nama_asrama' =>
                            $santri->asrama
                                ->nama_asrama
                                ?? null,

                            'muhafizh_id' =>
                            $santri->muhafizh_id,

                            'nama_muhafizh' =>
                            $santri->muhafizh
                                ->nama_muhafizh
                                ?? null,

                            'musyrif_id' =>
                            $santri->musyrif_id,

                            'nama_musyrif' =>
                            $santri->musyrif
                                ->nama_musyrif
                                ?? null,

                            'status_santri' =>
                            $santri->status,
                        ],
                        $this->bentukDataTahfizhSnapshot(
                            $ujianTahfizh
                        )
                    )
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Bentuk Payload Snapshot Tahfizh
    |--------------------------------------------------------------------------
    |
    | Seluruh kolom selalu dikirim. Dengan demikian, sinkronisasi ulang Draft
    | dapat membersihkan nilai lama apabila hasil resmi sudah tidak tersedia.
    |
    */
    private function bentukDataTahfizhSnapshot(
        ?UjianTahfizhSemester $ujian
    ): array {
        if (!$ujian) {
            return [
                'status_validasi_tahfizh' =>
                null,

                'status_keikutsertaan_tahfizh' =>
                null,

                'jenis_pelaksanaan_tahfizh' =>
                null,

                'alasan_tidak_hadir_tahfizh' =>
                null,

                'tindak_lanjut_tahfizh' =>
                null,

                'tanggal_ujian_susulan_tahfizh' =>
                null,

                'keterangan_tidak_hadir_tahfizh' =>
                null,

                'tanggal_ujian_tahfizh' =>
                null,

                'jumlah_juz_hafalan_tahfizh' =>
                null,

                'materi_ujian_tahfizh' =>
                null,

                'nilai_hafalan_tahfizh' =>
                null,

                'nilai_tahsin_tahfizh' =>
                null,

                'nilai_akhir_tahfizh' =>
                null,

                'predikat_tahfizh' =>
                null,

                'catatan_muhafizh_tahfizh' =>
                null,

                'catatan_waka_tahfizh' =>
                null,

                'tanggal_validasi_tahfizh' =>
                null,
            ];
        }

        return [
            'status_validasi_tahfizh' =>
            $ujian->status_validasi,

            'status_keikutsertaan_tahfizh' =>
            $ujian->status_keikutsertaan,

            'jenis_pelaksanaan_tahfizh' =>
            $ujian->jenis_pelaksanaan,

            'alasan_tidak_hadir_tahfizh' =>
            $ujian->alasan_tidak_hadir,

            'tindak_lanjut_tahfizh' =>
            $ujian->tindak_lanjut,

            'tanggal_ujian_susulan_tahfizh' =>
            $ujian->tanggal_ujian_susulan,

            'keterangan_tidak_hadir_tahfizh' =>
            $ujian->keterangan_tidak_hadir,

            'tanggal_ujian_tahfizh' =>
            $ujian->tanggal_ujian,

            'jumlah_juz_hafalan_tahfizh' =>
            $ujian->jumlah_juz_hafalan,

            'materi_ujian_tahfizh' =>
            $ujian->materi_ujian,

            'nilai_hafalan_tahfizh' =>
            $ujian->nilai_hafalan,

            'nilai_tahsin_tahfizh' =>
            $ujian->nilai_tahsin,

            'nilai_akhir_tahfizh' =>
            $ujian->nilai_akhir,

            'predikat_tahfizh' =>
            $ujian->predikat,

            'catatan_muhafizh_tahfizh' =>
            $ujian->catatan_muhafizh,

            'catatan_waka_tahfizh' =>
            $ujian->catatan_waka,

            'tanggal_validasi_tahfizh' =>
            $ujian->tanggal_validasi,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Pastikan Hasil Tahfizh Siap Dikunci
    |--------------------------------------------------------------------------
    */
    private function pastikanHasilTahfizhSiapDifinalkan(
        SnapshotPeriodeSemester $snapshot
    ): void {
        $detailBelumResmi =
            $snapshot
            ->detailSantri()
            ->where(
                function ($query) {
                    $query
                        ->whereNull(
                            'status_validasi_tahfizh'
                        )
                        ->orWhere(
                            'status_validasi_tahfizh',
                            '!=',
                            'Disetujui'
                        );
                }
            )
            ->orderBy(
                'nama_santri'
            )
            ->get();

        if ($detailBelumResmi->isNotEmpty()) {
            $namaSantri =
                $detailBelumResmi
                ->pluck(
                    'nama_santri'
                )
                ->take(3)
                ->implode(', ');

            throw ValidationException::withMessages([
                'snapshot' =>
                'Snapshot belum dapat difinalkan karena '
                    . $detailBelumResmi->count()
                    . ' santri belum memiliki hasil Ujian Tahfizh Semester yang disetujui. Contoh: '
                    . $namaSantri
                    . '.',
            ]);
        }

        $masihMenungguSusulan =
            $snapshot
            ->detailSantri()
            ->where(
                'status_keikutsertaan_tahfizh',
                UjianTahfizhSemester::STATUS_TIDAK_HADIR
            )
            ->where(
                'tindak_lanjut_tahfizh',
                UjianTahfizhSemester::TINDAK_LANJUT_SUSULAN
            )
            ->exists();

        if ($masihMenungguSusulan) {
            throw ValidationException::withMessages([
                'snapshot' =>
                'Snapshot belum dapat difinalkan karena masih ada santri yang menunggu Ujian Tahfizh Semester susulan.',
            ]);
        }

        $pesertaTidakLengkap =
            $snapshot
            ->detailSantri()
            ->where(
                'status_keikutsertaan_tahfizh',
                UjianTahfizhSemester::STATUS_MENGIKUTI
            )
            ->where(
                function ($query) {
                    $query
                        ->whereNull(
                            'tanggal_ujian_tahfizh'
                        )
                        ->orWhereNull(
                            'jumlah_juz_hafalan_tahfizh'
                        )
                        ->orWhereNull(
                            'nilai_hafalan_tahfizh'
                        )
                        ->orWhereNull(
                            'nilai_tahsin_tahfizh'
                        )
                        ->orWhereNull(
                            'nilai_akhir_tahfizh'
                        )
                        ->orWhereNull(
                            'predikat_tahfizh'
                        );
                }
            )
            ->exists();

        if ($pesertaTidakLengkap) {
            throw ValidationException::withMessages([
                'snapshot' =>
                'Snapshot belum dapat difinalkan karena terdapat hasil Ujian Tahfizh Semester peserta yang belum lengkap.',
            ]);
        }
    }
}
