<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Asrama;

class Musyrif extends Model
{
    protected $table = 'musyrif';
    protected $primaryKey = 'id_musyrif';

    protected $fillable = [
        'nama_musyrif',
        'no_hp',
        'status',
        'asrama_id',
    ];

    public function santri()
    {
        return $this->hasMany(Santri::class, 'musyrif_id', 'id_musyrif');
    }

    public function asrama()
    {
        return $this->belongsTo(Asrama::class, 'asrama_id', 'id_asrama');
    }
}
