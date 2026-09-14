<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Santri;
use App\Models\Kelas;


class Halaqah extends Model
{
    protected $table = 'halaqah';
    protected $primaryKey = 'id_halaqah';

    protected $fillable = [
        'kelas_id',
        'nama_halaqah',
        'grade_halaqah',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'id_kelas');
    }

    public function santri()
    {
        return $this->hasMany(Santri::class, 'halaqah_id', 'id_halaqah');
    }
}
