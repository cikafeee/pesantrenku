<?php

namespace Database\Seeders;

use App\Models\Asrama;
use App\Models\Halaqah;
use App\Models\Kelas;
use App\Models\Muhafizh;
use App\Models\Musyrif;
use App\Models\Santri;
use Illuminate\Database\Seeder;

class DataPesantrenSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedMusyrif();
        $this->seedMuhafizh();
        $this->seedSantri();
    }

    /*
    |--------------------------------------------------------------------------
    | 1. Musyrif Demo
    |--------------------------------------------------------------------------
    |
    | Dataset final:
    | - Asrama 01 → Ust. Muhammad Fallah
    | - Asrama 03 → Ust. Muhammad Fakih Adhnan
    | - Asrama 05 → Ust. Ahmad Fauzan
    |
    */

    private function seedMusyrif(): void
    {
        $dataMusyrif = [
            [
                'nama' => 'Ust. Muhammad Fallah',
                'hp' => '081300300001',
                'asrama' => '01',
            ],
            [
                'nama' => 'Ust. Muhammad Fakih Adhnan',
                'hp' => '081300300003',
                'asrama' => '03',
            ],
            [
                'nama' => 'Ust. Ahmad Fauzan',
                'hp' => '081300300004',
                'asrama' => '05',
            ],
        ];

        foreach ($dataMusyrif as $item) {
            $asrama = Asrama::where(
                'nama_asrama',
                $item['asrama']
            )->firstOrFail();

            Musyrif::updateOrCreate(
                [
                    'nama_musyrif' => $item['nama'],
                ],
                [
                    'no_hp' => $item['hp'],
                    'asrama_id' => $asrama->id_asrama,
                    'status' => 'Aktif',
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | 2. Muhafizh Demo
    |--------------------------------------------------------------------------
    |
    | Muhafizh tidak lagi ditentukan berdasarkan satu kelas penuh.
    |
    | Penempatan menggunakan:
    | - tingkat_kelas
    | - grade_halaqah
    |
    */

    private function seedMuhafizh(): void
    {
        $dataMuhafizh = [
            [
                'nama' => 'Ust. Aklam Hidr',
                'tingkat' => '7',
                'grade' => 'A',
                'kelompok' => '1',
                'kapasitas' => 20,
                'hp' => '086541213524',
            ],
            [
                'nama' => 'Ust. Rahman Abdullah Harif',
                'tingkat' => '7',
                'grade' => 'B',
                'kelompok' => '1',
                'kapasitas' => 11,
                'hp' => '081300200002',
            ],
            [
                'nama' => 'Ust. Ziyad Fathurrahman',
                'tingkat' => '7',
                'grade' => 'C',
                'kelompok' => '1',
                'kapasitas' => 14,
                'hp' => '081300200003',
            ],
        ];

        foreach ($dataMuhafizh as $item) {
            Muhafizh::updateOrCreate(
                [
                    'nama_muhafizh' => $item['nama'],
                ],
                [
                    'kelas_id' => null,
                    'halaqah_id' => null,
                    'tingkat_kelas' => $item['tingkat'],
                    'grade_halaqah' => $item['grade'],
                    'kelompok_halaqah' => $item['kelompok'],
                    'kapasitas_santri' => $item['kapasitas'],
                    'no_hp' => $item['hp'],
                    'status' => 'Aktif',
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | 3. Santri Demo
    |--------------------------------------------------------------------------
    |
    | Total: 28 santri
    | Angkatan: 2026
    |
    | Pembagian:
    | 7A = 10 santri → Asrama 01
    | 7B =  9 santri → Asrama 03
    | 7C =  9 santri → Asrama 05
    |
    */

    private function seedSantri(): void
    {
        $asramaByKelas = [
            '7A' => '01',
            '7B' => '03',
            '7C' => '05',
        ];

        $musyrifByKelas = [
            '7A' => 'Ust. Muhammad Fallah',
            '7B' => 'Ust. Muhammad Fakih Adhnan',
            '7C' => 'Ust. Ahmad Fauzan',
        ];

        $muhafizhByGrade = [
            'A' => 'Ust. Aklam Hidr',
            'B' => 'Ust. Rahman Abdullah Harif',
            'C' => 'Ust. Ziyad Fathurrahman',
        ];

        $dataSantri = [
            [
                'nis' => '2026001',
                'nama' => 'Ahmad Kamal Ramadhan',
                'tanggal_lahir' => '2011-01-12',
                'alamat' => 'Jl. Pesantren No. 1',
                'hp_wali' => '081211110001',
                'kelas' => '7A',
                'grade' => 'A',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026002',
                'nama' => 'Muhammad Fadhlan Alfarizi',
                'tanggal_lahir' => '2011-02-08',
                'alamat' => 'Jl. Pesantren No. 2',
                'hp_wali' => '081211110002',
                'kelas' => '7A',
                'grade' => 'A',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026003',
                'nama' => 'Rafi Haikal Pratama',
                'tanggal_lahir' => '2011-03-15',
                'alamat' => 'Jl. Pesantren No. 3',
                'hp_wali' => '081211110003',
                'kelas' => '7A',
                'grade' => 'B',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026004',
                'nama' => 'Faris Naufal Hakim',
                'tanggal_lahir' => '2011-04-21',
                'alamat' => 'Jl. Pesantren No. 4',
                'hp_wali' => '081211110004',
                'kelas' => '7B',
                'grade' => 'A',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026005',
                'nama' => 'Abdul Aziz Rahman',
                'tanggal_lahir' => '2011-07-23',
                'alamat' => 'Jl. Pesantren No. 7',
                'hp_wali' => '081211110007',
                'kelas' => '7C',
                'grade' => 'A',
                'juz_aktif' => 3,
            ],
            [
                'nis' => '2026006',
                'nama' => 'Fathan Alghifari',
                'tanggal_lahir' => '2011-08-11',
                'alamat' => 'Jl. Pesantren No. 8',
                'hp_wali' => '081211110008',
                'kelas' => '7C',
                'grade' => 'A',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026007',
                'nama' => 'Salman Rasyid Akbar',
                'tanggal_lahir' => '2011-09-19',
                'alamat' => 'Jl. Pesantren No. 9',
                'hp_wali' => '081211110009',
                'kelas' => '7C',
                'grade' => 'A',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026008',
                'nama' => 'Malik Fathan Alfarizi',
                'tanggal_lahir' => '2011-01-09',
                'alamat' => 'Jl. Pesantren No. 55',
                'hp_wali' => '081211110055',
                'kelas' => '7A',
                'grade' => 'A',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026009',
                'nama' => 'Umar Hafizh Firmansyah',
                'tanggal_lahir' => '2011-02-13',
                'alamat' => 'Jl. Pesantren No. 56',
                'hp_wali' => '081211110056',
                'kelas' => '7A',
                'grade' => 'A',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026010',
                'nama' => 'Tsaqif Nabil Hakim',
                'tanggal_lahir' => '2011-03-17',
                'alamat' => 'Jl. Pesantren No. 57',
                'hp_wali' => '081211110057',
                'kelas' => '7A',
                'grade' => 'B',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026011',
                'nama' => 'Zaki Fadhlan Rizqullah',
                'tanggal_lahir' => '2011-04-21',
                'alamat' => 'Jl. Pesantren No. 58',
                'hp_wali' => '081211110058',
                'kelas' => '7B',
                'grade' => 'A',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026012',
                'nama' => 'Faris Hilmi Alfaruq',
                'tanggal_lahir' => '2011-05-25',
                'alamat' => 'Jl. Pesantren No. 59',
                'hp_wali' => '081211110059',
                'kelas' => '7B',
                'grade' => 'B',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026013',
                'nama' => 'Rafiq Ahmad Fawwaz',
                'tanggal_lahir' => '2011-06-29',
                'alamat' => 'Jl. Pesantren No. 60',
                'hp_wali' => '081211110060',
                'kelas' => '7B',
                'grade' => 'B',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026014',
                'nama' => 'Ibrahim Maulana Zaidan',
                'tanggal_lahir' => '2011-07-02',
                'alamat' => 'Jl. Pesantren No. 61',
                'hp_wali' => '081211110061',
                'kelas' => '7C',
                'grade' => 'A',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026015',
                'nama' => 'Aqil Naufal Ramadhan',
                'tanggal_lahir' => '2011-08-06',
                'alamat' => 'Jl. Pesantren No. 62',
                'hp_wali' => '081211110062',
                'kelas' => '7C',
                'grade' => 'A',
                'juz_aktif' => 2,
            ],
            [
                'nis' => '2026016',
                'nama' => 'Fikri Zhafran Pratama',
                'tanggal_lahir' => '2009-08-13',
                'alamat' => 'Jl. Pesantren No. 28',
                'hp_wali' => '081211110028',
                'kelas' => '7A',
                'grade' => 'A',
                'juz_aktif' => 2,
            ],
            [
                'nis' => '2026017',
                'nama' => 'Muhammad Rafif Ihsan',
                'tanggal_lahir' => '2009-09-21',
                'alamat' => 'Jl. Pesantren No. 29',
                'hp_wali' => '081211110029',
                'kelas' => '7A',
                'grade' => 'B',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026018',
                'nama' => 'Yusuf Adnan Alfaruq',
                'tanggal_lahir' => '2009-10-27',
                'alamat' => 'Jl. Pesantren No. 30',
                'hp_wali' => '081211110030',
                'kelas' => '7A',
                'grade' => 'B',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026019',
                'nama' => 'Adhnan Rizal Farizi',
                'tanggal_lahir' => '2011-11-02',
                'alamat' => 'Jl. Pesantren No. 31',
                'hp_wali' => '081211110031',
                'kelas' => '7B',
                'grade' => 'C',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026020',
                'nama' => 'Haikal Dzuhri Ramadhan',
                'tanggal_lahir' => '2011-12-05',
                'alamat' => 'Jl. Pesantren No. 32',
                'hp_wali' => '081211110032',
                'kelas' => '7B',
                'grade' => 'A',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026021',
                'nama' => 'Nabil Fawwaz Hakim',
                'tanggal_lahir' => '2011-04-14',
                'alamat' => 'Jl. Pesantren No. 34',
                'hp_wali' => '081211110034',
                'kelas' => '7C',
                'grade' => 'A',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026022',
                'nama' => 'Daffa Salman Alfarizi',
                'tanggal_lahir' => '2011-05-18',
                'alamat' => 'Jl. Pesantren No. 35',
                'hp_wali' => '081211110035',
                'kelas' => '7C',
                'grade' => 'B',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026023',
                'nama' => 'Raka Hafizh Firmansyah',
                'tanggal_lahir' => '2011-06-22',
                'alamat' => 'Jl. Pesantren No. 36',
                'hp_wali' => '081211110036',
                'kelas' => '7C',
                'grade' => 'C',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026024',
                'nama' => 'Azhar Fattun Nashar',
                'tanggal_lahir' => '2007-05-04',
                'alamat' => 'Jl. Kronrong No. 08',
                'hp_wali' => '087656754121',
                'kelas' => '7A',
                'grade' => 'A',
                'juz_aktif' => 2,
            ],
            [
                'nis' => '2026025',
                'nama' => 'Ilham Maulana Yusuf',
                'tanggal_lahir' => '2006-07-10',
                'alamat' => 'Jl. Cagak No. 02',
                'hp_wali' => '087689126542',
                'kelas' => '7B',
                'grade' => 'A',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026026',
                'nama' => 'Rayyan Hafizh Fikri',
                'tanggal_lahir' => '2005-08-09',
                'alamat' => 'Jl. Abdurrahman Hanif',
                'hp_wali' => '087816251624',
                'kelas' => '7B',
                'grade' => 'C',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026027',
                'nama' => 'Rasyid Maulana Akbar',
                'tanggal_lahir' => '2004-07-10',
                'alamat' => 'Jl. Pondok Indah No. 02',
                'hp_wali' => '087126715621',
                'kelas' => '7B',
                'grade' => 'C',
                'juz_aktif' => 1,
            ],
            [
                'nis' => '2026028',
                'nama' => 'Harits Rizky Maulana',
                'tanggal_lahir' => '2007-06-10',
                'alamat' => 'Jl. Mangga 02',
                'hp_wali' => '087621782643',
                'kelas' => '7C',
                'grade' => 'B',
                'juz_aktif' => 1,
            ],
        ];

        foreach ($dataSantri as $item) {
            $kelas = Kelas::where(
                'nama_kelas',
                $item['kelas']
            )->firstOrFail();

            $halaqah = Halaqah::where(
                'kelas_id',
                $kelas->id_kelas
            )
                ->where(
                    'grade_halaqah',
                    $item['grade']
                )
                ->firstOrFail();

            $asrama = Asrama::where(
                'nama_asrama',
                $asramaByKelas[$item['kelas']]
            )->firstOrFail();

            $muhafizh = Muhafizh::where(
                'nama_muhafizh',
                $muhafizhByGrade[$item['grade']]
            )->firstOrFail();

            $musyrif = Musyrif::where(
                'nama_musyrif',
                $musyrifByKelas[$item['kelas']]
            )->firstOrFail();

            /*
            |--------------------------------------------------------------------------
            | firstOrNew digunakan agar:
            |
            | - jika santri sudah ada, data transaksi tidak hilang
            | - foto yang sudah diupload tidak ditimpa
            | - juz aktif hasil aktivitas sistem tidak di-reset
            | - pada database baru, juz aktif awal tetap bisa dibuat
            |--------------------------------------------------------------------------
            */

            $santri = Santri::firstOrNew([
                'nis' => $item['nis'],
            ]);

            $santriBaru = !$santri->exists;

            $santri->fill([
                'nama_santri' => $item['nama'],
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => $item['tanggal_lahir'],
                'angkatan' => '2026',
                'alamat' => $item['alamat'],
                'no_hp_wali' => $item['hp_wali'],
                'kelas_id' => $kelas->id_kelas,
                'halaqah_id' => $halaqah->id_halaqah,
                'asrama_id' => $asrama->id_asrama,
                'muhafizh_id' => $muhafizh->id_muhafizh,
                'musyrif_id' => $musyrif->id_musyrif,
                'status' => 'Aktif',
            ]);

            if ($santriBaru) {
                $santri->juz_aktif = $item['juz_aktif'];
            }

            $santri->save();
        }
    }
}
