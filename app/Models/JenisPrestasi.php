<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPrestasi extends Model
{
    protected $table = 'jenis_prestasi';
    protected $primaryKey = 'id_jenis_prestasi';

    protected $fillable = [
        'nama_prestasi',
        'tingkat',
        'poin',
        'status',
        'keterangan',
    ];

    public function prestasiSantri()
    {
        return $this->hasMany(PrestasiSantri::class, 'jenis_prestasi_id', 'id_jenis_prestasi');
    }
}
