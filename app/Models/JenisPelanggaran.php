<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPelanggaran extends Model
{
    protected $table = 'jenis_pelanggaran';
    protected $primaryKey = 'id_jenis_pelanggaran';

    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'nama_pelanggaran',
        'poin',
        'status',
        'keterangan',
    ];

    public function pelanggaranSantri()
    {
        return $this->hasMany(PelanggaranSantri::class, 'jenis_pelanggaran_id', 'id_jenis_pelanggaran');
    }
}
