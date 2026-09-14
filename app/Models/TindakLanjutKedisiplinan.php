<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TindakLanjutKedisiplinan extends Model
{
    protected $table = 'tindak_lanjut_kedisiplinan';
    protected $primaryKey = 'id_tindak_lanjut';

    protected $fillable = [
        'santri_id',
        'tahun_pelajaran',
        'poin_saat_tindakan',
        'jenis_tindak_lanjut',
        'tanggal_tindak_lanjut',
        'status',
        'ditangani_oleh',
        'nomor_surat',
        'hasil_penanganan',
        'catatan',
        'diajukan_oleh',
        'ditindaklanjuti_oleh',
        'tanggal_diajukan',
        'tanggal_selesai',
    ];

    protected $casts = [
        'tanggal_tindak_lanjut' => 'date',
        'tanggal_diajukan' => 'date',
        'tanggal_selesai' => 'date',
        'poin_saat_tindakan' => 'integer',
    ];

    public function santri()
    {
        return $this->belongsTo(
            Santri::class,
            'santri_id',
            'id_santri'
        );
    }

    public function pengaju()
    {
        return $this->belongsTo(
            User::class,
            'diajukan_oleh',
            'id'
        );
    }

    public function penindakLanjut()
    {
        return $this->belongsTo(
            User::class,
            'ditindaklanjuti_oleh',
            'id'
        );
    }
}
