<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluasiGrade extends Model
{
    protected $table = 'evaluasi_grade';
    protected $primaryKey = 'id_evaluasi_grade';

    protected $fillable = [
        'santri_id',
        'muhafizh_id',
        'semester',
        'tahun_pelajaran',
        'grade_saat_ini',

        'nilai_rata_rata_ziyadah',
        'jumlah_setoran_ziyadah',

        'rekomendasi_muhafizh',
        'catatan_muhafizh',

        'status_validasi',
        'hasil_evaluasi_final',

        'halaqah_baru_id',
        'muhafizh_baru_id',

        'catatan_waka',
        'tanggal_pengajuan',
        'tanggal_validasi',

        'created_by',
        'validated_by',
    ];

    protected $casts = [
        'nilai_rata_rata_ziyadah' => 'decimal:2',
        'jumlah_setoran_ziyadah' => 'integer',
        'tanggal_pengajuan' => 'date',
        'tanggal_validasi' => 'date',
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

    public function halaqahBaru()
    {
        return $this->belongsTo(
            Halaqah::class,
            'halaqah_baru_id',
            'id_halaqah'
        );
    }

    public function muhafizhBaru()
    {
        return $this->belongsTo(
            Muhafizh::class,
            'muhafizh_baru_id',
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

    public function validator()
    {
        return $this->belongsTo(
            User::class,
            'validated_by',
            'id'
        );
    }
}
