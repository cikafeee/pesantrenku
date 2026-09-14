<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Santri;
use App\Models\Halaqah;
use App\Models\Asrama;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';

    protected $fillable = [
        'nama_kelas',
        'kelas_berikutnya_id',
    ];

    public function santri()
    {
        return $this->hasMany(Santri::class, 'kelas_id', 'id_kelas');
    }

    public function halaqah()
    {
        return $this->hasMany(Halaqah::class, 'kelas_id', 'id_kelas');
    }

    public function asrama()
    {
        return $this->hasMany(Asrama::class, 'kelas_id', 'id_kelas');
    }

    public function kelasBerikutnya()
    {
        return $this->belongsTo(
            Kelas::class,
            'kelas_berikutnya_id',
            'id_kelas'
        );
    }

    public function kelasSebelumnya()
    {
        return $this->hasMany(
            Kelas::class,
            'kelas_berikutnya_id',
            'id_kelas'
        );
    }

    public function scopeUrutNatural($query)
    {
        return $query
            ->orderByRaw(
                'CAST(nama_kelas AS UNSIGNED) ASC'
            )
            ->orderBy('nama_kelas', 'asc');
    }
}
