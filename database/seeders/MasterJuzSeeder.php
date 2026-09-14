<?php

namespace Database\Seeders;

use App\Models\MasterJuz;
use App\Models\MasterSurah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MasterJuzSeeder extends Seeder
{
    public function run(): void
    {
        $surahIds = MasterSurah::query()
            ->pluck('id_surah', 'nomor_surah');

        $nomorSurahTersedia = $surahIds
            ->keys()
            ->map(fn($nomor) => (int) $nomor);

        $nomorSurahHilang = collect(range(1, 114))
            ->diff($nomorSurahTersedia)
            ->values();

        if ($nomorSurahHilang->isNotEmpty()) {
            throw new RuntimeException(
                'Master Surah belum lengkap. Nomor Surah yang hilang: '
                    . $nomorSurahHilang->implode(', ')
                    . '. Jalankan MasterSurahSeeder terlebih dahulu.'
            );
        }

        $dataJuz = [
            [
                'nomor_juz' => 1,
                'surah_awal' => 1,
                'ayat_awal' => 1,
                'surah_akhir' => 2,
                'ayat_akhir' => 141,
                'halaman_awal' => 1,
                'halaman_akhir' => 21,
            ],
            [
                'nomor_juz' => 2,
                'surah_awal' => 2,
                'ayat_awal' => 142,
                'surah_akhir' => 2,
                'ayat_akhir' => 252,
                'halaman_awal' => 22,
                'halaman_akhir' => 41,
            ],
            [
                'nomor_juz' => 3,
                'surah_awal' => 2,
                'ayat_awal' => 253,
                'surah_akhir' => 3,
                'ayat_akhir' => 92,
                'halaman_awal' => 42,
                'halaman_akhir' => 61,
            ],
            [
                'nomor_juz' => 4,
                'surah_awal' => 3,
                'ayat_awal' => 93,
                'surah_akhir' => 4,
                'ayat_akhir' => 23,
                'halaman_awal' => 62,
                'halaman_akhir' => 81,
            ],
            [
                'nomor_juz' => 5,
                'surah_awal' => 4,
                'ayat_awal' => 24,
                'surah_akhir' => 4,
                'ayat_akhir' => 147,
                'halaman_awal' => 82,
                'halaman_akhir' => 101,
            ],
            [
                'nomor_juz' => 6,
                'surah_awal' => 4,
                'ayat_awal' => 148,
                'surah_akhir' => 5,
                'ayat_akhir' => 82,
                'halaman_awal' => 102,
                'halaman_akhir' => 121,
            ],
            [
                'nomor_juz' => 7,
                'surah_awal' => 5,
                'ayat_awal' => 83,
                'surah_akhir' => 6,
                'ayat_akhir' => 110,
                'halaman_awal' => 122,
                'halaman_akhir' => 141,
            ],
            [
                'nomor_juz' => 8,
                'surah_awal' => 6,
                'ayat_awal' => 111,
                'surah_akhir' => 7,
                'ayat_akhir' => 87,
                'halaman_awal' => 142,
                'halaman_akhir' => 161,
            ],
            [
                'nomor_juz' => 9,
                'surah_awal' => 7,
                'ayat_awal' => 88,
                'surah_akhir' => 8,
                'ayat_akhir' => 40,
                'halaman_awal' => 162,
                'halaman_akhir' => 181,
            ],
            [
                'nomor_juz' => 10,
                'surah_awal' => 8,
                'ayat_awal' => 41,
                'surah_akhir' => 9,
                'ayat_akhir' => 92,
                'halaman_awal' => 182,
                'halaman_akhir' => 201,
            ],
            [
                'nomor_juz' => 11,
                'surah_awal' => 9,
                'ayat_awal' => 93,
                'surah_akhir' => 11,
                'ayat_akhir' => 5,
                'halaman_awal' => 202,
                'halaman_akhir' => 221,
            ],
            [
                'nomor_juz' => 12,
                'surah_awal' => 11,
                'ayat_awal' => 6,
                'surah_akhir' => 12,
                'ayat_akhir' => 52,
                'halaman_awal' => 222,
                'halaman_akhir' => 241,
            ],
            [
                'nomor_juz' => 13,
                'surah_awal' => 12,
                'ayat_awal' => 53,
                'surah_akhir' => 14,
                'ayat_akhir' => 52,
                'halaman_awal' => 242,
                'halaman_akhir' => 261,
            ],
            [
                'nomor_juz' => 14,
                'surah_awal' => 15,
                'ayat_awal' => 1,
                'surah_akhir' => 16,
                'ayat_akhir' => 128,
                'halaman_awal' => 262,
                'halaman_akhir' => 281,
            ],
            [
                'nomor_juz' => 15,
                'surah_awal' => 17,
                'ayat_awal' => 1,
                'surah_akhir' => 18,
                'ayat_akhir' => 74,
                'halaman_awal' => 282,
                'halaman_akhir' => 301,
            ],
            [
                'nomor_juz' => 16,
                'surah_awal' => 18,
                'ayat_awal' => 75,
                'surah_akhir' => 20,
                'ayat_akhir' => 135,
                'halaman_awal' => 302,
                'halaman_akhir' => 321,
            ],
            [
                'nomor_juz' => 17,
                'surah_awal' => 21,
                'ayat_awal' => 1,
                'surah_akhir' => 22,
                'ayat_akhir' => 78,
                'halaman_awal' => 322,
                'halaman_akhir' => 341,
            ],
            [
                'nomor_juz' => 18,
                'surah_awal' => 23,
                'ayat_awal' => 1,
                'surah_akhir' => 25,
                'ayat_akhir' => 20,
                'halaman_awal' => 342,
                'halaman_akhir' => 361,
            ],
            [
                'nomor_juz' => 19,
                'surah_awal' => 25,
                'ayat_awal' => 21,
                'surah_akhir' => 27,
                'ayat_akhir' => 55,
                'halaman_awal' => 362,
                'halaman_akhir' => 381,
            ],
            [
                'nomor_juz' => 20,
                'surah_awal' => 27,
                'ayat_awal' => 56,
                'surah_akhir' => 29,
                'ayat_akhir' => 45,
                'halaman_awal' => 382,
                'halaman_akhir' => 401,
            ],
            [
                'nomor_juz' => 21,
                'surah_awal' => 29,
                'ayat_awal' => 46,
                'surah_akhir' => 33,
                'ayat_akhir' => 30,
                'halaman_awal' => 402,
                'halaman_akhir' => 421,
            ],
            [
                'nomor_juz' => 22,
                'surah_awal' => 33,
                'ayat_awal' => 31,
                'surah_akhir' => 36,
                'ayat_akhir' => 27,
                'halaman_awal' => 422,
                'halaman_akhir' => 441,
            ],
            [
                'nomor_juz' => 23,
                'surah_awal' => 36,
                'ayat_awal' => 28,
                'surah_akhir' => 39,
                'ayat_akhir' => 31,
                'halaman_awal' => 442,
                'halaman_akhir' => 461,
            ],
            [
                'nomor_juz' => 24,
                'surah_awal' => 39,
                'ayat_awal' => 32,
                'surah_akhir' => 41,
                'ayat_akhir' => 46,
                'halaman_awal' => 462,
                'halaman_akhir' => 481,
            ],
            [
                'nomor_juz' => 25,
                'surah_awal' => 41,
                'ayat_awal' => 47,
                'surah_akhir' => 45,
                'ayat_akhir' => 37,
                'halaman_awal' => 482,
                'halaman_akhir' => 501,
            ],
            [
                'nomor_juz' => 26,
                'surah_awal' => 46,
                'ayat_awal' => 1,
                'surah_akhir' => 51,
                'ayat_akhir' => 30,
                'halaman_awal' => 502,
                'halaman_akhir' => 521,
            ],
            [
                'nomor_juz' => 27,
                'surah_awal' => 51,
                'ayat_awal' => 31,
                'surah_akhir' => 57,
                'ayat_akhir' => 29,
                'halaman_awal' => 522,
                'halaman_akhir' => 541,
            ],
            [
                'nomor_juz' => 28,
                'surah_awal' => 58,
                'ayat_awal' => 1,
                'surah_akhir' => 66,
                'ayat_akhir' => 12,
                'halaman_awal' => 542,
                'halaman_akhir' => 561,
            ],
            [
                'nomor_juz' => 29,
                'surah_awal' => 67,
                'ayat_awal' => 1,
                'surah_akhir' => 77,
                'ayat_akhir' => 50,
                'halaman_awal' => 562,
                'halaman_akhir' => 581,
            ],
            [
                'nomor_juz' => 30,
                'surah_awal' => 78,
                'ayat_awal' => 1,
                'surah_akhir' => 114,
                'ayat_akhir' => 6,
                'halaman_awal' => 582,
                'halaman_akhir' => 604,
            ],
        ];

        DB::transaction(function () use (
            $dataJuz,
            $surahIds
        ) {
            foreach ($dataJuz as $item) {
                $surahAwalId = $surahIds->get(
                    $item['surah_awal']
                );

                $surahAkhirId = $surahIds->get(
                    $item['surah_akhir']
                );

                if (!$surahAwalId || !$surahAkhirId) {
                    throw new RuntimeException(
                        'Master Surah untuk Juz '
                            . $item['nomor_juz']
                            . ' belum lengkap. '
                            . 'Pastikan nomor Surah '
                            . $item['surah_awal']
                            . ' dan '
                            . $item['surah_akhir']
                            . ' tersedia.'
                    );
                }

                MasterJuz::updateOrCreate(
                    [
                        'nomor_juz' =>
                        $item['nomor_juz'],
                    ],
                    [
                        'surah_awal_id' =>
                        $surahAwalId,

                        'ayat_awal' =>
                        $item['ayat_awal'],

                        'surah_akhir_id' =>
                        $surahAkhirId,

                        'ayat_akhir' =>
                        $item['ayat_akhir'],

                        'halaman_awal' =>
                        $item['halaman_awal'],

                        'halaman_akhir' =>
                        $item['halaman_akhir'],

                        'jumlah_halaman' =>
                        $item['halaman_akhir']
                            - $item['halaman_awal']
                            + 1,

                        'standar_mushaf' =>
                        'Mushaf Madinah Hafs 604 halaman',
                    ]
                );
            }
        });
    }
}
