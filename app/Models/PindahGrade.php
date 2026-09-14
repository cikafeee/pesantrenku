<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\EvaluasiGrade;

class PindahGrade extends Model
{
    protected $table = 'pindah_grade';
    protected $primaryKey = 'id_pindah_grade';

    protected $fillable = [
        'evaluasi_grade_id',
        'santri_id',
        'kelas_id',
        'halaqah_lama_id',
        'muhafizh_lama_id',
        'halaqah_baru_id',
        'muhafizh_baru_id',
        'tanggal_pindah',
        'semester',
        'total_halaman_hafalan',
        'status_tasmi',
        'nilai_evaluasi',
        'hasil_evaluasi_grade',
        'catatan_evaluasi',
        'alasan',
        'created_by',

    ];

    protected $casts = [
        'tanggal_pindah' => 'date',
        'total_halaman_hafalan' => 'integer',
        'nilai_evaluasi' => 'integer',
    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class, 'santri_id', 'id_santri');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'id_kelas');
    }

    public function halaqahLama()
    {
        return $this->belongsTo(Halaqah::class, 'halaqah_lama_id', 'id_halaqah');
    }

    public function halaqahBaru()
    {
        return $this->belongsTo(Halaqah::class, 'halaqah_baru_id', 'id_halaqah');
    }

    public function muhafizhLama()
    {
        return $this->belongsTo(Muhafizh::class, 'muhafizh_lama_id', 'id_muhafizh');
    }

    public function muhafizhBaru()
    {
        return $this->belongsTo(Muhafizh::class, 'muhafizh_baru_id', 'id_muhafizh');
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function evaluasiGrade()
    {
        return $this->belongsTo(
            EvaluasiGrade::class,
            'evaluasi_grade_id',
            'id_evaluasi_grade'
        );
    }
}
