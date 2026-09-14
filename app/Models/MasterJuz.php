<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterJuz extends Model
{
    protected $table = 'master_juz';
    protected $primaryKey = 'id_juz';

    protected $fillable = [
        'nomor_juz',
        'surah_awal_id',
        'ayat_awal',
        'surah_akhir_id',
        'ayat_akhir',
        'halaman_awal',
        'halaman_akhir',
        'jumlah_halaman',
        'standar_mushaf',
    ];

    protected $casts = [
        'nomor_juz' => 'integer',
        'surah_awal_id' => 'integer',
        'ayat_awal' => 'integer',
        'surah_akhir_id' => 'integer',
        'ayat_akhir' => 'integer',
        'halaman_awal' => 'integer',
        'halaman_akhir' => 'integer',
        'jumlah_halaman' => 'integer',
    ];

    public function surahAwal()
    {
        return $this->belongsTo(
            MasterSurah::class,
            'surah_awal_id',
            'id_surah'
        );
    }

    public function surahAkhir()
    {
        return $this->belongsTo(
            MasterSurah::class,
            'surah_akhir_id',
            'id_surah'
        );
    }
}
