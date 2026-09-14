<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kelas;
use App\Models\Halaqah;
use App\Models\Asrama;
use App\Models\SetoranTahfizh;
use App\Models\AbsensiTahfizh;
use App\Models\PelanggaranSantri;
use App\Models\PrestasiSantri;
use App\Models\Muhafizh;
use App\Models\Musyrif;
use App\Models\PerizinanSantri;
use App\Models\PindahGrade;
use App\Models\UjianKenaikanJuz;
use App\Models\EvaluasiGrade;
use App\Models\UjianTahfizhSemester;

class Santri extends Model
{
    protected $table = 'santri';
    protected $primaryKey = 'id_santri';

    protected $fillable = [
        'nis',
        'nama_santri',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'no_hp_wali',
        'kelas_id',
        'halaqah_id',
        'juz_aktif',
        'asrama_id',
        'muhafizh_id',
        'musyrif_id',
        'status',
        'foto',
        'angkatan',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'juz_aktif' => 'integer',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'id_kelas');
    }

    public function halaqah()
    {
        return $this->belongsTo(Halaqah::class, 'halaqah_id', 'id_halaqah');
    }

    public function setoranTahfizh()
    {
        return $this->hasMany(SetoranTahfizh::class, 'santri_id', 'id_santri');
    }

    public function absensiTahfizh()
    {
        return $this->hasMany(AbsensiTahfizh::class, 'santri_id', 'id_santri');
    }

    public function pelanggaranSantri()
    {
        return $this->hasMany(PelanggaranSantri::class, 'santri_id', 'id_santri');
    }

    public function prestasiSantri()
    {
        return $this->hasMany(PrestasiSantri::class, 'santri_id', 'id_santri');
    }

    public function tindakLanjutKedisiplinan()
    {
        return $this->hasMany(
            TindakLanjutKedisiplinan::class,
            'santri_id',
            'id_santri'
        );
    }

    public function muhafizh()
    {
        return $this->belongsTo(Muhafizh::class, 'muhafizh_id', 'id_muhafizh');
    }

    public function musyrif()
    {
        return $this->belongsTo(Musyrif::class, 'musyrif_id', 'id_musyrif');
    }

    public function asrama()
    {
        return $this->belongsTo(Asrama::class, 'asrama_id', 'id_asrama');
    }

    public function perizinanSantri()
    {
        return $this->hasMany(PerizinanSantri::class, 'santri_id', 'id_santri');
    }

    public function pindahGrade()
    {
        return $this->hasMany(PindahGrade::class, 'santri_id', 'id_santri');
    }

    public function ujianKenaikanJuz()
    {
        return $this->hasMany(
            UjianKenaikanJuz::class,
            'santri_id',
            'id_santri'
        );
    }

    public function evaluasiGrade()
    {
        return $this->hasMany(
            EvaluasiGrade::class,
            'santri_id',
            'id_santri'
        );
    }

    public function ujianTahfizhSemester()
    {
        return $this->hasMany(
            UjianTahfizhSemester::class,
            'santri_id',
            'id_santri'
        );
    }
}
