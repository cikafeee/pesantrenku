<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Santri;
use App\Models\Kelas;
use App\Models\Halaqah;

class AbsensiTahfizh extends Model
{
    protected $table = 'absensi_tahfizh';
    protected $primaryKey = 'id_absensi';

    protected $fillable = [
        'santri_id',
        'kelas_id',
        'halaqah_id',
        'tanggal',
        'sesi_halaqah',
        'status_absensi',
        'sumber_absensi',
        'total_kehadiran',
        'keterangan',
    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class, 'santri_id', 'id_santri');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'id_kelas');
    }

    public function halaqah()
    {
        return $this->belongsTo(Halaqah::class, 'halaqah_id', 'id_halaqah');
    }
}
