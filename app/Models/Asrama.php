<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asrama extends Model
{
    protected $table = 'asrama';
    protected $primaryKey = 'id_asrama';

    protected $fillable = [
        'kelas_id',
        'nama_asrama',
        'keterangan',
        'status',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'id_kelas');
    }

    public function santri()
    {
        return $this->hasMany(Santri::class, 'asrama_id', 'id_asrama');
    }

    public function musyrif()
    {
        return $this->hasMany(Musyrif::class, 'asrama_id', 'id_asrama');
    }
}
