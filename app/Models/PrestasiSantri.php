<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrestasiSantri extends Model
{
    protected $table = 'prestasi_santri';
    protected $primaryKey = 'id_prestasi';

    protected $fillable = [
        'santri_id',
        'jenis_prestasi_id',
        'kelas_id',
        'tanggal',
        'tahun_pelajaran',
        'poin_positif',
        'bukti',
        'catatan',
        'diverifikasi_oleh',
    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class, 'santri_id', 'id_santri');
    }

    public function jenisPrestasi()
    {
        return $this->belongsTo(JenisPrestasi::class, 'jenis_prestasi_id', 'id_jenis_prestasi');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'id_kelas');
    }
}
