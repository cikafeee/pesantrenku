<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelanggaranSantri extends Model
{
    protected $table = 'pelanggaran_santri';
    protected $primaryKey = 'id_pelanggaran';

    protected $fillable = [
        'santri_id',
        'jenis_pelanggaran_id',
        'kelas_id',
        'tanggal',
        'tahun_pelajaran',
        'poin_negatif',
        'catatan',
        'bukti',
        'status_penyelesaian',
        'tindak_lanjut',
        'ditangani_oleh',
    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class, 'santri_id', 'id_santri');
    }

    public function jenisPelanggaran()
    {
        return $this->belongsTo(JenisPelanggaran::class, 'jenis_pelanggaran_id', 'id_jenis_pelanggaran');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'id_kelas');
    }
}
