<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UjianKenaikanJuz extends Model
{
    protected $table = 'ujian_kenaikan_juz';
    protected $primaryKey = 'id_ujian_juz';

    protected $fillable = [
        'santri_id',
        'muhafizh_id',
        'juz_diuji',
        'juz_tujuan',
        'total_halaman_diuji',
        'jumlah_pertanyaan',
        'nilai_ujian',
        'predikat',
        'status_ujian',
        'tanggal_ujian',
        'catatan',
        'created_by',
    ];

    protected $casts = [
        'juz_diuji' => 'integer',
        'juz_tujuan' => 'integer',
        'total_halaman_diuji' => 'integer',
        'jumlah_pertanyaan' => 'integer',
        'nilai_ujian' => 'integer',
        'tanggal_ujian' => 'date',
    ];

    public function santri()
    {
        return $this->belongsTo(
            Santri::class,
            'santri_id',
            'id_santri'
        );
    }

    public function muhafizh()
    {
        return $this->belongsTo(
            Muhafizh::class,
            'muhafizh_id',
            'id_muhafizh'
        );
    }

    public function pembuat()
    {
        return $this->belongsTo(
            User::class,
            'created_by',
            'id'
        );
    }
}
