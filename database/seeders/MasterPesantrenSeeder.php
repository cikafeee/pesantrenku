<?php

namespace Database\Seeders;

use App\Models\Asrama;
use App\Models\Halaqah;
use App\Models\Kelas;
use Illuminate\Database\Seeder;

class MasterPesantrenSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Master Kelas
        |--------------------------------------------------------------------------
        |
        | Sistem mencakup jenjang SMP dan SMA.
        | Data santri demo saat ini difokuskan pada kelas 7A, 7B, dan 7C.
        |
        */

        $dataKelas = [
            // SMP
            '7A',
            '7B',
            '7C',
            '8A',
            '8B',
            '8C',
            '9A',
            '9B',
            '9C',

            // SMA
            '10(1)',
            '10(2)',
            '11(1)',
            '11(2)',
            '12(1)',
            '12(2)',
        ];

        foreach ($dataKelas as $namaKelas) {
            Kelas::updateOrCreate([
                'nama_kelas' => $namaKelas,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Ambil kelas yang digunakan oleh dataset demo
        |--------------------------------------------------------------------------
        */

        $kelas7A = Kelas::where('nama_kelas', '7A')->firstOrFail();
        $kelas7B = Kelas::where('nama_kelas', '7B')->firstOrFail();
        $kelas7C = Kelas::where('nama_kelas', '7C')->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | 2. Master Halaqah
        |--------------------------------------------------------------------------
        |
        | Setiap kelas memiliki:
        | Grade A = An-Nuur
        | Grade B = Al-Dhiya
        | Grade C = Al-Fajr
        |
        */

        $dataHalaqah = [
            [
                'kelas_id' => $kelas7A->id_kelas,
                'nama' => 'An-Nuur',
                'grade' => 'A',
            ],
            [
                'kelas_id' => $kelas7A->id_kelas,
                'nama' => 'Al-Dhiya',
                'grade' => 'B',
            ],
            [
                'kelas_id' => $kelas7A->id_kelas,
                'nama' => 'Al-Fajr',
                'grade' => 'C',
            ],

            [
                'kelas_id' => $kelas7B->id_kelas,
                'nama' => 'An-Nuur',
                'grade' => 'A',
            ],
            [
                'kelas_id' => $kelas7B->id_kelas,
                'nama' => 'Al-Dhiya',
                'grade' => 'B',
            ],
            [
                'kelas_id' => $kelas7B->id_kelas,
                'nama' => 'Al-Fajr',
                'grade' => 'C',
            ],

            [
                'kelas_id' => $kelas7C->id_kelas,
                'nama' => 'An-Nuur',
                'grade' => 'A',
            ],
            [
                'kelas_id' => $kelas7C->id_kelas,
                'nama' => 'Al-Dhiya',
                'grade' => 'B',
            ],
            [
                'kelas_id' => $kelas7C->id_kelas,
                'nama' => 'Al-Fajr',
                'grade' => 'C',
            ],
        ];

        foreach ($dataHalaqah as $item) {
            Halaqah::updateOrCreate(
                [
                    'kelas_id' => $item['kelas_id'],
                    'grade_halaqah' => $item['grade'],
                ],
                [
                    'nama_halaqah' => $item['nama'],
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Master Asrama Demo
        |--------------------------------------------------------------------------
        |
        | Dataset final:
        | 7A → Asrama 01
        | 7B → Asrama 03
        | 7C → Asrama 05
        |
        */

        Asrama::updateOrCreate(
            ['nama_asrama' => '01'],
            [
                'kelas_id' => $kelas7A->id_kelas,
                'keterangan' => 'Asrama santri kelas 7A',
                'status' => 'Aktif',
            ]
        );

        Asrama::updateOrCreate(
            ['nama_asrama' => '03'],
            [
                'kelas_id' => $kelas7B->id_kelas,
                'keterangan' => 'Asrama santri kelas 7B',
                'status' => 'Aktif',
            ]
        );

        Asrama::updateOrCreate(
            ['nama_asrama' => '05'],
            [
                'kelas_id' => $kelas7C->id_kelas,
                'keterangan' => 'Asrama santri kelas 7C',
                'status' => 'Aktif',
            ]
        );
    }
}
