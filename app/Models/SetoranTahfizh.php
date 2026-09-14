<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Santri;
use App\Models\MasterSurah;

class SetoranTahfizh extends Model
{
    protected $table = 'setoran_tahfizh';
    protected $primaryKey = 'id_setoran';

    protected $fillable = [
        'santri_id',
        'jenis_setoran',
        'surah_id',
        'juz',
        'ayat_awal',
        'ayat_akhir',
        'jumlah_halaman_murajaah',
        'tanggal_setoran',
        'sesi_halaqah',
        'nilai',
        'status_setoran',
        'catatan',
    ];

    protected $casts = [
        'juz' => 'integer',
        'ayat_awal' => 'integer',
        'ayat_akhir' => 'integer',
        'jumlah_halaman_murajaah' => 'integer',
        'nilai' => 'integer',
    ];

    public function santri()
    {
        return $this->belongsTo(
            Santri::class,
            'santri_id',
            'id_santri'
        );
    }

    public function surah()
    {
        return $this->belongsTo(
            MasterSurah::class,
            'surah_id',
            'id_surah'
        );
    }
}
