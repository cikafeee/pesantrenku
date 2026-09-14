<?php

namespace App\Services;

use App\Models\MasterJuz;
use App\Models\Santri;
use App\Models\UjianKenaikanJuz;
use Illuminate\Support\Collection;

class HafalanTahfizhSemesterService
{
    private ?Collection $masterJuzByNomor = null;

    /**
     * Menghitung jumlah Juz yang sudah benar-benar dituntaskan santri
     * dan membentuk materi Ujian Tahfizh Semester secara otomatis.
     *
     * Prioritas sumber total hafalan:
     * 1. Juz tertinggi yang lulus Ujian Kenaikan Juz.
     * 2. Cadangan data lama: Juz aktif dikurangi satu.
     *
     * Juz yang masih Dalam Proses, Siap Ujian, atau Siap Ujian Ulang
     * belum dihitung sebagai Juz tuntas.
     */
    public function hitung(
        Santri $santri,
        ?int $juzLulusTertinggi = null
    ): array {
        if ($juzLulusTertinggi === null) {
            $juzLulusTertinggi =
                UjianKenaikanJuz::query()
                ->where(
                    'santri_id',
                    $santri->id_santri
                )
                ->where(
                    'status_ujian',
                    'Lulus'
                )
                ->max('juz_diuji');
        }

        $juzLulusTertinggi =
            max(
                min(
                    (int) ($juzLulusTertinggi ?? 0),
                    30
                ),
                0
            );

        /*
         * Cadangan untuk data lama yang sudah memiliki juz_aktif
         * tetapi belum mempunyai riwayat Ujian Kenaikan Juz.
         */
        $juzAktif =
            max(
                min(
                    (int) ($santri->juz_aktif ?: 1),
                    30
                ),
                1
            );

        $totalDariJuzAktif =
            max($juzAktif - 1, 0);

        $totalJuz =
            max(
                $juzLulusTertinggi,
                $totalDariJuzAktif
            );

        $totalJuz =
            min($totalJuz, 30);

        if ($totalJuz === 0) {
            return [
                'total_juz' => 0,

                'rentang_juz' =>
                'Belum ada Juz tuntas',

                'materi_ujian' =>
                'Belum ada Juz yang telah dituntaskan melalui Ujian Kenaikan Juz.',

                'materi_tersedia' => true,

                'pesan' => null,

                'sumber' =>
                $juzLulusTertinggi > 0
                    ? 'Ujian Kenaikan Juz'
                    : 'Juz aktif santri',
            ];
        }

        $masterJuzByNomor =
            $this->ambilMasterJuzByNomor();

        $masterJuzAwal =
            $masterJuzByNomor->get(1);

        $masterJuzAkhir =
            $masterJuzByNomor->get($totalJuz);

        if (
            !$masterJuzAwal
            ||
            !$masterJuzAkhir
            ||
            !$masterJuzAwal->surahAwal
            ||
            !$masterJuzAkhir->surahAkhir
            ||
            !$masterJuzAwal->ayat_awal
            ||
            !$masterJuzAkhir->ayat_akhir
        ) {
            return [
                'total_juz' => $totalJuz,

                'rentang_juz' =>
                $totalJuz === 1
                    ? 'Juz 1'
                    : 'Juz 1–' . $totalJuz,

                'materi_ujian' =>
                'Materi ujian otomatis belum tersedia.',

                'materi_tersedia' => false,

                'pesan' =>
                'Master Juz 1 atau Master Juz '
                    . $totalJuz
                    . ' belum memiliki batas Surah dan ayat yang lengkap.',

                'sumber' =>
                $juzLulusTertinggi > 0
                    ? 'Ujian Kenaikan Juz'
                    : 'Juz aktif santri',
            ];
        }

        $rentangJuz =
            $totalJuz === 1
            ? 'Juz 1'
            : 'Juz 1–' . $totalJuz;

        $materiUjian =
            $rentangJuz
            . ': '
            . $masterJuzAwal->surahAwal->nama_surah
            . ' ayat '
            . $masterJuzAwal->ayat_awal
            . ' sampai '
            . $masterJuzAkhir->surahAkhir->nama_surah
            . ' ayat '
            . $masterJuzAkhir->ayat_akhir
            . '.';

        return [
            'total_juz' => $totalJuz,

            'rentang_juz' => $rentangJuz,

            'materi_ujian' => $materiUjian,

            'materi_tersedia' => true,

            'pesan' => null,

            'sumber' =>
            $juzLulusTertinggi > 0
                ? 'Ujian Kenaikan Juz'
                : 'Juz aktif santri',
        ];
    }

    private function ambilMasterJuzByNomor(): Collection
    {
        if ($this->masterJuzByNomor !== null) {
            return $this->masterJuzByNomor;
        }

        $this->masterJuzByNomor =
            MasterJuz::query()
            ->with([
                'surahAwal',
                'surahAkhir',
            ])
            ->orderBy('nomor_juz')
            ->get()
            ->keyBy('nomor_juz');

        return $this->masterJuzByNomor;
    }
}
