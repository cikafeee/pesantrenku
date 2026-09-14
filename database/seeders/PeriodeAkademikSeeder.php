<?php

namespace Database\Seeders;

use App\Models\PeriodeAkademik;
use Illuminate\Database\Seeder;

class PeriodeAkademikSeeder extends Seeder
{
    public function run(): void
    {
        $dataPeriode = [
            [
                'tahun_pelajaran' => '2026/2027',
                'semester' => 'Genap',
                'tanggal_mulai' => '2027-01-01',
                'tanggal_selesai' => '2027-06-30',
                'status' => 'Tidak Aktif',
            ],
            [
                'tahun_pelajaran' => '2026/2027',
                'semester' => 'Ganjil',
                'tanggal_mulai' => '2026-07-01',
                'tanggal_selesai' => '2026-12-31',
                'status' => 'Aktif',
            ],
            [
                'tahun_pelajaran' => '2027/2028',
                'semester' => 'Ganjil',
                'tanggal_mulai' => '2027-07-01',
                'tanggal_selesai' => '2027-12-31',
                'status' => 'Tidak Aktif',
            ],
        ];

        foreach ($dataPeriode as $item) {
            PeriodeAkademik::updateOrCreate(
                [
                    'tahun_pelajaran' => $item['tahun_pelajaran'],
                    'semester' => $item['semester'],
                ],
                [
                    'tanggal_mulai' => $item['tanggal_mulai'],
                    'tanggal_selesai' => $item['tanggal_selesai'],
                    'status' => $item['status'],
                ]
            );
        }
    }
}
