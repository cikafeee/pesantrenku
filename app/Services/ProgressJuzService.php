<?php

namespace App\Services;

use App\Models\MasterJuz;
use App\Models\Santri;
use App\Models\SetoranTahfizh;
use App\Models\UjianKenaikanJuz;
use Illuminate\Validation\ValidationException;

class ProgressJuzService
{
    /**
     * Mengambil status progres Juz aktif seorang santri.
     */
    public function hitung(Santri $santri): array
    {
        $juzAktif = (int) ($santri->juz_aktif ?: 1);

        $masterJuz = MasterJuz::with([
            'surahAwal',
            'surahAkhir',
        ])
            ->where('nomor_juz', $juzAktif)
            ->first();

        if (!$masterJuz) {
            return [
                'nomor_juz' => $juzAktif,
                'status_kode' => 'master_tidak_ditemukan',
                'status_label' => 'Master Juz Tidak Ditemukan',
                'siap_ujian' => false,
                'juz_selesai' => false,
                'rekomendasi' =>
                'Data Master Juz belum tersedia.',
                'master_juz' => null,
                'ziyadah_terakhir' => null,
                'ujian_terakhir' => null,
            ];
        }

        /*
         * Hanya mencari Ziyadah pada Juz aktif.
         * Muraja'ah tidak menentukan progres hafalan baru.
         */
        $ziyadahTerakhir = SetoranTahfizh::with('surah')
            ->where('santri_id', $santri->id_santri)
            ->where('jenis_setoran', 'Ziyadah')
            ->where('juz', $juzAktif)
            ->orderByDesc('tanggal_setoran')
            ->orderByDesc('id_setoran')
            ->first();

        /*
         * Mencari ujian terakhir pada Juz aktif.
         */
        $ujianTerakhir = UjianKenaikanJuz::query()
            ->where('santri_id', $santri->id_santri)
            ->where('juz_diuji', $juzAktif)
            ->orderByDesc('tanggal_ujian')
            ->orderByDesc('id_ujian_juz')
            ->first();

        if (!$ziyadahTerakhir) {
            return [
                'nomor_juz' => $juzAktif,
                'status_kode' => 'belum_mulai',
                'status_label' => 'Belum Mulai',
                'siap_ujian' => false,
                'juz_selesai' => false,
                'rekomendasi' =>
                'Mulai setoran Ziyadah pada Juz '
                    . $juzAktif
                    . '.',
                'master_juz' => $masterJuz,
                'ziyadah_terakhir' => null,
                'ujian_terakhir' => $ujianTerakhir,
            ];
        }

        /*
         * Memastikan apakah setoran terakhir sudah mencapai
         * batas akhir Juz aktif.
         */
        $mencapaiBatasAkhir =
            (int) $ziyadahTerakhir->surah_id ===
            (int) $masterJuz->surah_akhir_id
            &&
            (int) $ziyadahTerakhir->ayat_akhir >=
            (int) $masterJuz->ayat_akhir;

        /*
         * Apabila bagian terakhir Juz belum tuntas,
         * santri harus mengulang bagian yang sama.
         */
        if (
            $ziyadahTerakhir->status_setoran
            === 'Belum Tuntas'
        ) {
            return [
                'nomor_juz' => $juzAktif,
                'status_kode' => 'belum_tuntas',
                'status_label' => 'Belum Tuntas',
                'siap_ujian' => false,
                'juz_selesai' => false,
                'rekomendasi' =>
                'Ulangi Ziyadah terakhir sampai berstatus Tuntas.',
                'master_juz' => $masterJuz,
                'ziyadah_terakhir' => $ziyadahTerakhir,
                'ujian_terakhir' => $ujianTerakhir,
            ];
        }

        /*
         * Ziyadah terakhir sudah Tuntas, tetapi belum mencapai
         * ayat terakhir Juz aktif.
         */
        if (!$mencapaiBatasAkhir) {
            return [
                'nomor_juz' => $juzAktif,
                'status_kode' => 'dalam_proses',
                'status_label' => 'Dalam Proses',
                'siap_ujian' => false,
                'juz_selesai' => false,
                'rekomendasi' =>
                'Lanjutkan Ziyadah sampai '
                    . ($masterJuz->surahAkhir->nama_surah ?? 'Surah terakhir')
                    . ' ayat '
                    . $masterJuz->ayat_akhir
                    . '.',
                'master_juz' => $masterJuz,
                'ziyadah_terakhir' => $ziyadahTerakhir,
                'ujian_terakhir' => $ujianTerakhir,
            ];
        }

        /*
         * Juz 30 tidak mempunyai kenaikan menuju Juz 31.
         */
        if ($juzAktif >= 30) {
            return [
                'nomor_juz' => 30,
                'status_kode' => 'juz_30_selesai',
                'status_label' => 'Juz 30 Selesai',
                'siap_ujian' => false,
                'juz_selesai' => true,
                'rekomendasi' =>
                'Santri telah menyelesaikan Juz 30.',
                'master_juz' => $masterJuz,
                'ziyadah_terakhir' => $ziyadahTerakhir,
                'ujian_terakhir' => $ujianTerakhir,
            ];
        }

        /*
         * Apabila pernah mengikuti ujian pada Juz ini
         * dan hasil terakhir Tidak Lulus, tampilkan status
         * Siap Ujian Ulang.
         */
        if (
            $ujianTerakhir &&
            $ujianTerakhir->status_ujian === 'Tidak Lulus'
        ) {
            return [
                'nomor_juz' => $juzAktif,
                'status_kode' => 'siap_ujian_ulang',
                'status_label' => 'Siap Ujian Ulang',
                'siap_ujian' => true,
                'juz_selesai' => true,
                'rekomendasi' =>
                'Juz '
                    . $juzAktif
                    . ' telah selesai. Lakukan Muraja\'ah dan ujian ulang.',
                'master_juz' => $masterJuz,
                'ziyadah_terakhir' => $ziyadahTerakhir,
                'ujian_terakhir' => $ujianTerakhir,
            ];
        }

        return [
            'nomor_juz' => $juzAktif,
            'status_kode' => 'siap_ujian',
            'status_label' => 'Siap Ujian',
            'siap_ujian' => true,
            'juz_selesai' => true,
            'rekomendasi' =>
            'Juz '
                . $juzAktif
                . ' telah selesai. Lakukan Ujian Kenaikan Juz.',
            'master_juz' => $masterJuz,
            'ziyadah_terakhir' => $ziyadahTerakhir,
            'ujian_terakhir' => $ujianTerakhir,
        ];
    }

    /**
     * Memastikan santri boleh mengikuti Ujian Kenaikan Juz.
     */
    public function pastikanSiapUjian(Santri $santri): array
    {
        $progress = $this->hitung($santri);

        if (!$progress['siap_ujian']) {
            throw ValidationException::withMessages([
                'santri_id' =>
                'Santri belum dapat mengikuti Ujian Kenaikan Juz. '
                    . $progress['rekomendasi'],
            ]);
        }

        return $progress;
    }

    /**
     * Memastikan Ziyadah baru masih boleh ditambahkan.
     *
     * Setelah satu Juz selesai, yang diperbolehkan hanya:
     * - Muraja'ah
     * - Ujian Kenaikan Juz
     */
    public function pastikanBolehTambahZiyadah(
        Santri $santri
    ): void {
        $progress = $this->hitung($santri);

        if ($progress['juz_selesai']) {
            throw ValidationException::withMessages([
                'juz' =>
                'Juz '
                    . $progress['nomor_juz']
                    . ' sudah selesai. '
                    . 'Silakan lakukan Muraja\'ah atau Ujian Kenaikan Juz.',
            ]);
        }
    }
}
