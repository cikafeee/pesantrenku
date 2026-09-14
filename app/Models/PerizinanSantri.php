<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Santri;
use App\Models\User;

class PerizinanSantri extends Model
{
    protected $table = 'perizinan_santri';
    protected $primaryKey = 'id_perizinan';

    protected $fillable = [
        'santri_id',
        'jenis_izin',
        'klasifikasi_izin',
        'tanggal_mulai',
        'tanggal_selesai',
        'status_izin',
        'disetujui_oleh',
        'diajukan_oleh',
        'catatan',
        'alasan_penolakan',

        'divalidasi_oleh_ketua_rayon',
        'tanggal_validasi_ketua_rayon',
        'disetujui_oleh_pengasuhan',
        'tanggal_approval_pengasuhan',

        'diselesaikan_oleh',
        'tanggal_selesai_izin',
        'tanggal_kembali',
        'status_kembali',
        'hari_terlambat',
        'catatan_kembali',

        'diajukan_by',
        'diubah_by',
        'divalidasi_ketua_rayon_by',
        'disetujui_pengasuhan_by',
        'ditolak_by',
        'diselesaikan_by',
    ];
    public function santri()
    {
        return $this->belongsTo(Santri::class, 'santri_id', 'id_santri');
    }

    public function pengaju()
    {
        return $this->belongsTo(User::class, 'diajukan_by', 'id');
    }

    public function pengubah()
    {
        return $this->belongsTo(User::class, 'diubah_by', 'id');
    }

    public function validatorKetuaRayon()
    {
        return $this->belongsTo(User::class, 'divalidasi_ketua_rayon_by', 'id');
    }

    public function penyetujuPengasuhan()
    {
        return $this->belongsTo(User::class, 'disetujui_pengasuhan_by', 'id');
    }

    public function penolak()
    {
        return $this->belongsTo(User::class, 'ditolak_by', 'id');
    }

    public function penyelesai()
    {
        return $this->belongsTo(User::class, 'diselesaikan_by', 'id');
    }
}
