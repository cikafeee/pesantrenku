<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            /*
            |--------------------------------------------------------------------------
            | Master Referensi
            |--------------------------------------------------------------------------
            */
            MasterSurahSeeder::class,
            MasterJuzSeeder::class,
            JenisPelanggaranSeeder::class,
            JenisPrestasiSeeder::class,
            PeriodeAkademikSeeder::class,

            /*
            |--------------------------------------------------------------------------
            | Master Struktur Pesantren
            |--------------------------------------------------------------------------
            */
            MasterPesantrenSeeder::class,

            /*
            |--------------------------------------------------------------------------
            | Data Demo Pesantren
            |--------------------------------------------------------------------------
            */
            DataPesantrenSeeder::class,

            /*
            |--------------------------------------------------------------------------
            | Akun Demo
            |--------------------------------------------------------------------------
            */
            UserSeeder::class,
        ]);
    }
}
