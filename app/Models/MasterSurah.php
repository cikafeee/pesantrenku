<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SetoranTahfizh;

class MasterSurah extends Model
{
    protected $table = 'master_surah';
    protected $primaryKey = 'id_surah';

    protected $fillable = [
        'nomor_surah',
        'nama_surah',
        'jumlah_ayat',
    ];

    public function setoranTahfizh()
    {
        return $this->hasMany(SetoranTahfizh::class, 'surah_id', 'id_surah');
    }
}
