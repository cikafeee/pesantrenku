<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UjianTahfizhSemester extends Model
{
    protected $table =
    'ujian_tahfizh_semester';

    protected $primaryKey =
    'id_ujian_tahfizh_semester';

    /*
    |--------------------------------------------------------------------------
    | Status Keikutsertaan
    |--------------------------------------------------------------------------
    */
    public const STATUS_MENGIKUTI =
    'Mengikuti Ujian';

    public const STATUS_TIDAK_HADIR =
    'Tidak Hadir';

    /*
    |--------------------------------------------------------------------------
    | Jenis Pelaksanaan
    |--------------------------------------------------------------------------
    */
    public const JENIS_REGULER =
    'Reguler';

    public const JENIS_SUSULAN =
    'Susulan';

    /*
    |--------------------------------------------------------------------------
    | Tindak Lanjut Ketidakhadiran
    |--------------------------------------------------------------------------
    */
    public const TINDAK_LANJUT_SUSULAN =
    'Dijadwalkan Ujian Susulan';

    public const TINDAK_LANJUT_TANPA_SUSULAN =
    'Tidak Mendapatkan Ujian Susulan';

    /*
    |--------------------------------------------------------------------------
    | Penanda Santri Belum Layak Ujian
    |--------------------------------------------------------------------------
    |
    | Penanda ini menggunakan kolom yang sudah tersedia agar tidak
    | memerlukan perubahan struktur database.
    |
    */
    public const KETERANGAN_BELUM_LAYAK_UJIAN =
    'Belum layak mengikuti Ujian Tahfizh Semester karena belum memiliki Juz hafalan yang tuntas.';

    /*
    |--------------------------------------------------------------------------
    | Pilihan Alasan Tidak Hadir
    |--------------------------------------------------------------------------
    */
    public const ALASAN_TIDAK_HADIR = [
        'Sakit',
        'Izin Resmi',
        'Dispensasi/Tugas Pesantren',
        'Keadaan Darurat',
        'Tanpa Keterangan',
        'Lainnya',
    ];

    protected $fillable = [
        'santri_id',
        'muhafizh_id',

        'semester',
        'tahun_pelajaran',

        'status_keikutsertaan',
        'jenis_pelaksanaan',

        'alasan_tidak_hadir',
        'tindak_lanjut',
        'tanggal_ujian_susulan',
        'keterangan_tidak_hadir',

        'tanggal_ujian',
        'jumlah_juz_hafalan',
        'materi_ujian',

        'nilai_hafalan',
        'nilai_tahsin',
        'nilai_akhir',
        'predikat',

        'catatan_muhafizh',

        'status_validasi',
        'tanggal_pengajuan',
        'tanggal_validasi',
        'catatan_waka',

        'created_by',
        'validated_by',
    ];

    protected $casts = [
        'tanggal_ujian' =>
        'date',

        'tanggal_ujian_susulan' =>
        'date',

        'tanggal_pengajuan' =>
        'datetime',

        'tanggal_validasi' =>
        'datetime',

        'jumlah_juz_hafalan' =>
        'decimal:2',

        'nilai_hafalan' =>
        'integer',

        'nilai_tahsin' =>
        'integer',

        'nilai_akhir' =>
        'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | Pemeriksaan Status
    |--------------------------------------------------------------------------
    */

    public function mengikutiUjian(): bool
    {
        return
            $this->status_keikutsertaan
            === self::STATUS_MENGIKUTI;
    }

    public function tidakHadir(): bool
    {
        return
            $this->status_keikutsertaan
            === self::STATUS_TIDAK_HADIR;
    }

    public function menungguUjianSusulan(): bool
    {
        return
            $this->tidakHadir()
            &&
            $this->tindak_lanjut
            === self::TINDAK_LANJUT_SUSULAN;
    }

    public function tidakMendapatkanSusulan(): bool
    {
        return
            $this->tidakHadir()
            &&
            $this->tindak_lanjut
            === self::TINDAK_LANJUT_TANPA_SUSULAN;
    }

    public function belumLayakUjian(): bool
    {
        return
            $this->tidakMendapatkanSusulan()
            &&
            trim(
                (string) $this->keterangan_tidak_hadir
            )
            === self::KETERANGAN_BELUM_LAYAK_UJIAN;
    }

    /*
    |--------------------------------------------------------------------------
    | Perhitungan Nilai
    |--------------------------------------------------------------------------
    */

    public static function hitungNilaiAkhir(
        int|float $nilaiHafalan,
        int|float $nilaiTahsin
    ): float {
        return round(
            (
                ((float) $nilaiHafalan * 0.50)
                +
                ((float) $nilaiTahsin * 0.50)
            ),
            2
        );
    }

    public static function tentukanPredikat(
        int|float $nilaiAkhir
    ): string {
        $nilai =
            (float) $nilaiAkhir;

        return match (true) {
            $nilai >= 90 =>
            'Mumtaz',

            $nilai >= 85 =>
            'Jayyid Jiddan',

            $nilai >= 80 =>
            'Jayyid',

            $nilai >= 75 =>
            'Maqbul',

            default =>
            'Belum Memenuhi',
        };
    }
}
