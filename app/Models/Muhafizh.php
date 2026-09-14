<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kelas;
use App\Models\Halaqah;
use App\Models\EvaluasiGrade;
use App\Models\UjianTahfizhSemester;

class Muhafizh extends Model
{
    protected $table = 'muhafizh';
    protected $primaryKey = 'id_muhafizh';

    protected $fillable = [
        'nama_muhafizh',
        'tingkat_kelas',
        'grade_halaqah',
        'kelompok_halaqah',
        'kapasitas_santri',
        'halaqah_id',
        'kelas_id',
        'no_hp',
        'status',
    ];

    public function santri()
    {
        return $this->hasMany(Santri::class, 'muhafizh_id', 'id_muhafizh');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'id_kelas');
    }

    public function halaqah()
    {
        return $this->belongsTo(Halaqah::class, 'halaqah_id', 'id_halaqah');
    }

    public function evaluasiGrade()
    {
        return $this->hasMany(
            EvaluasiGrade::class,
            'muhafizh_id',
            'id_muhafizh'
        );
    }

    public function ujianTahfizhSemester()
    {
        return $this->hasMany(
            UjianTahfizhSemester::class,
            'muhafizh_id',
            'id_muhafizh'
        );
    }
}
