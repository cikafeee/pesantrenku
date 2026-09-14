<?php

namespace Database\Seeders;

use App\Models\Muhafizh;
use App\Models\Musyrif;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $passwordDemo = 'password123';


        $simpanAkun = function (
            array $pencarian,
            array $data,
            string $emailDefault
        ) use ($passwordDemo) {
            $user = User::query()
                ->where($pencarian)
                ->first();

            if ($user) {
                $user->update([
                    'name' => $data['name'],
                    'password' => Hash::make($passwordDemo),
                    'role' => $data['role'],
                    'status' => 'Aktif',
                    'muhafizh_id' => $data['muhafizh_id'] ?? null,
                    'musyrif_id' => $data['musyrif_id'] ?? null,
                ]);

                return;
            }

            User::create([
                'name' => $data['name'],
                'email' => $emailDefault,
                'password' => Hash::make($passwordDemo),
                'role' => $data['role'],
                'status' => 'Aktif',
                'muhafizh_id' => $data['muhafizh_id'] ?? null,
                'musyrif_id' => $data['musyrif_id'] ?? null,
            ]);
        };

        /*
        |--------------------------------------------------------------------------
        | Role utama
        |--------------------------------------------------------------------------
        */

        $simpanAkun(
            ['role' => 'kepala'],
            [
                'name' => 'Kepala Kepesantrenan',
                'role' => 'kepala',
            ],
            'kepala@gmail.com'
        );

        $simpanAkun(
            ['role' => 'waka_tahfizh'],
            [
                'name' => 'Waka Tahfizh',
                'role' => 'waka_tahfizh',
            ],
            'waka.tahfizh@gmail.com'
        );

        $simpanAkun(
            ['role' => 'ketua_rayon'],
            [
                'name' => 'Ketua Rayon',
                'role' => 'ketua_rayon',
            ],
            'ketua.rayon@gmail.com'
        );

        /*
        |--------------------------------------------------------------------------
        | Muhafizh demo
        |--------------------------------------------------------------------------
        */

        $aklam = Muhafizh::where(
            'nama_muhafizh',
            'Ust. Aklam Hidr'
        )->firstOrFail();

        $rahman = Muhafizh::where(
            'nama_muhafizh',
            'Ust. Rahman Abdullah Harif'
        )->firstOrFail();

        $ziyad = Muhafizh::where(
            'nama_muhafizh',
            'Ust. Ziyad Fathurrahman'
        )->firstOrFail();

        $simpanAkun(
            [
                'role' => 'muhafizh',
                'muhafizh_id' => $aklam->id_muhafizh,
            ],
            [
                'name' => $aklam->nama_muhafizh,
                'role' => 'muhafizh',
                'muhafizh_id' => $aklam->id_muhafizh,
            ],
            'aklam@gmail.com'
        );

        $simpanAkun(
            [
                'role' => 'muhafizh',
                'muhafizh_id' => $rahman->id_muhafizh,
            ],
            [
                'name' => $rahman->nama_muhafizh,
                'role' => 'muhafizh',
                'muhafizh_id' => $rahman->id_muhafizh,
            ],
            'rahmanabdul@gmail.com'
        );

        $simpanAkun(
            [
                'role' => 'muhafizh',
                'muhafizh_id' => $ziyad->id_muhafizh,
            ],
            [
                'name' => $ziyad->nama_muhafizh,
                'role' => 'muhafizh',
                'muhafizh_id' => $ziyad->id_muhafizh,
            ],
            'ziyad@gmail.com'
        );

        /*
        |--------------------------------------------------------------------------
        | Musyrif demo
        |--------------------------------------------------------------------------
        */

        $fallah = Musyrif::where(
            'nama_musyrif',
            'Ust. Muhammad Fallah'
        )->firstOrFail();

        $fakih = Musyrif::whereIn(
            'nama_musyrif',
            [
                'Ust. Muhammad Fakih Adhnan',
                'Ust. Muhammad Fakhih Adhnan',
            ]
        )->firstOrFail();

        $ahmadFauzan = Musyrif::where(
            'nama_musyrif',
            'Ust. Ahmad Fauzan'
        )->firstOrFail();

        $simpanAkun(
            [
                'role' => 'musyrif',
                'musyrif_id' => $fallah->id_musyrif,
            ],
            [
                'name' => $fallah->nama_musyrif,
                'role' => 'musyrif',
                'musyrif_id' => $fallah->id_musyrif,
            ],
            'fallah@gmail.com'
        );

        $simpanAkun(
            [
                'role' => 'musyrif',
                'musyrif_id' => $fakih->id_musyrif,
            ],
            [
                'name' => $fakih->nama_musyrif,
                'role' => 'musyrif',
                'musyrif_id' => $fakih->id_musyrif,
            ],
            'fakih@gmail.com'
        );

        $simpanAkun(
            [
                'role' => 'musyrif',
                'musyrif_id' => $ahmadFauzan->id_musyrif,
            ],
            [
                'name' => $ahmadFauzan->nama_musyrif,
                'role' => 'musyrif',
                'musyrif_id' => $ahmadFauzan->id_musyrif,
            ],
            'ahmadfauzan@gmail.com'
        );
    }
}
