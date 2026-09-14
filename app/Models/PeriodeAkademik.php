<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodeAkademik extends Model
{
    protected $table = 'periode_akademik';
    protected $primaryKey = 'id_periode';

    protected $fillable = [
        'tahun_pelajaran',
        'semester',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'kenaikan_kelas_diproses_at',
    ];

    protected $casts = [
        'kenaikan_kelas_diproses_at' => 'datetime',
    ];

    /*
|--------------------------------------------------------------------------
| Snapshot Identitas Santri Semester
|--------------------------------------------------------------------------
*/
    public function snapshotSemester()
    {
        return $this->hasOne(
            SnapshotPeriodeSemester::class,
            'periode_id',
            'id_periode'
        );
    }
}
