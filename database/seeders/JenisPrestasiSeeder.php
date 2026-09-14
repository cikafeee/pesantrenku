<?php

namespace Database\Seeders;

use App\Models\JenisPrestasi;
use Illuminate\Database\Seeder;

class JenisPrestasiSeeder extends Seeder
{
    public function run(): void
    {
        $dataPrestasi = [
            [
                'nama_prestasi' => 'Menambah hafalan Alquran 1 juz selama 3 pekan',
                'tingkat' => 'Pesantren',
                'poin' => 15,
            ],
            [
                'nama_prestasi' => 'Menjadi duta pesantren untuk mengharumkan nama baik pesantren',
                'tingkat' => 'Pesantren',
                'poin' => 5,
            ],
            [
                'nama_prestasi' => 'Menjadi Petugas Paskibra dan upacara di pesantren',
                'tingkat' => 'Pesantren',
                'poin' => 5,
            ],
            [
                'nama_prestasi' => 'Menjadi Paskibra HUT RI',
                'tingkat' => 'Kota',
                'poin' => 15,
            ],
            [
                'nama_prestasi' => 'Berpartisipasi aktif secara fisik dan non fisik dalam menyukseskan kegiatan pesantren (OSPMQ, kepanitiaan)',
                'tingkat' => 'Pesantren',
                'poin' => 5,
            ],
            [
                'nama_prestasi' => 'Juara 1 & 2 perlombaan internal',
                'tingkat' => 'Pesantren',
                'poin' => 2,
            ],
            [
                'nama_prestasi' => 'Berprestasi dalam kegiatan perlombaan di luar kepesantrenan (Pemenang I)',
                'tingkat' => 'Kota',
                'poin' => 15,
            ],
            [
                'nama_prestasi' => 'Berprestasi dalam kegiatan perlombaan di luar kepesantrenan (Pemenang II)',
                'tingkat' => 'Kota',
                'poin' => 10,
            ],
            [
                'nama_prestasi' => 'Berprestasi dalam kegiatan perlombaan di luar kepesantrenan (Pemenang III)',
                'tingkat' => 'Kota',
                'poin' => 5,
            ],
            [
                'nama_prestasi' => 'Berprestasi dalam kegiatan perlombaan di luar kepesantrenan (Pemenang I)',
                'tingkat' => 'Antar Sekolah',
                'poin' => 10,
            ],
            [
                'nama_prestasi' => 'Berprestasi dalam kegiatan perlombaan di luar kepesantrenan (Pemenang II)',
                'tingkat' => 'Antar Sekolah',
                'poin' => 7,
            ],
            [
                'nama_prestasi' => 'Berprestasi dalam kegiatan perlombaan di luar kepesantrenan (Pemenang III)',
                'tingkat' => 'Antar Sekolah',
                'poin' => 5,
            ],
            [
                'nama_prestasi' => 'Berprestasi dalam kegiatan perlombaan di luar kepesantrenan (Harapan I)',
                'tingkat' => 'Antar Sekolah',
                'poin' => 4,
            ],
            [
                'nama_prestasi' => 'Berprestasi dalam kegiatan perlombaan di luar kepesantrenan (Harapan II)',
                'tingkat' => 'Antar Sekolah',
                'poin' => 4,
            ],
        ];

        foreach ($dataPrestasi as $item) {
            JenisPrestasi::updateOrCreate(
                [
                    'nama_prestasi' => $item['nama_prestasi'],
                    'tingkat' => $item['tingkat'],
                ],
                [
                    'poin' => $item['poin'],
                    'status' => 'Aktif',
                    'keterangan' => null,
                ]
            );
        }
    }
}
