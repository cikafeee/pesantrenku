<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class SnapshotSantriSemester extends Model
{
    protected $table =
    'snapshot_santri_semester';

    protected $primaryKey =
    'id_snapshot_santri';

    protected $fillable = [
        'snapshot_periode_id',
        'santri_id',

        'nis',
        'nama_santri',

        'kelas_id',
        'nama_kelas',

        'halaqah_id',
        'nama_halaqah',
        'grade_halaqah',

        'asrama_id',
        'nama_asrama',

        'muhafizh_id',
        'nama_muhafizh',

        'musyrif_id',
        'nama_musyrif',

        'status_santri',

        /*
        |--------------------------------------------------------------------------
        | Snapshot Hasil Ujian Tahfizh Semester
        |--------------------------------------------------------------------------
        */
        'status_validasi_tahfizh',
        'status_keikutsertaan_tahfizh',
        'jenis_pelaksanaan_tahfizh',

        'alasan_tidak_hadir_tahfizh',
        'tindak_lanjut_tahfizh',
        'tanggal_ujian_susulan_tahfizh',
        'keterangan_tidak_hadir_tahfizh',

        'tanggal_ujian_tahfizh',
        'jumlah_juz_hafalan_tahfizh',
        'materi_ujian_tahfizh',

        'nilai_hafalan_tahfizh',
        'nilai_tahsin_tahfizh',
        'nilai_akhir_tahfizh',
        'predikat_tahfizh',

        'catatan_muhafizh_tahfizh',
        'catatan_waka_tahfizh',
        'tanggal_validasi_tahfizh',
    ];

    protected $casts = [
        'tanggal_ujian_susulan_tahfizh' =>
        'date',

        'tanggal_ujian_tahfizh' =>
        'date',

        'tanggal_validasi_tahfizh' =>
        'datetime',

        'jumlah_juz_hafalan_tahfizh' =>
        'decimal:2',

        'nilai_hafalan_tahfizh' =>
        'decimal:2',

        'nilai_tahsin_tahfizh' =>
        'decimal:2',

        'nilai_akhir_tahfizh' =>
        'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Perlindungan Detail Snapshot Final
    |--------------------------------------------------------------------------
    |
    | Detail santri tidak boleh ditambah, diperbarui, atau dihapus apabila
    | header Snapshot Semester sudah berstatus Final.
    |
    */
    protected static function booted(): void
    {
        static::saving(
            function (
                SnapshotSantriSemester $detail
            ) {
                $snapshotSudahFinal =
                    SnapshotPeriodeSemester::query()
                    ->where(
                        'id_snapshot_periode',
                        $detail->snapshot_periode_id
                    )
                    ->where(
                        'status_snapshot',
                        SnapshotPeriodeSemester::STATUS_FINAL
                    )
                    ->exists();

                if ($snapshotSudahFinal) {
                    throw ValidationException::withMessages([
                        'snapshot' =>
                        'Detail santri tidak dapat diubah karena Snapshot Semester sudah Final.',
                    ]);
                }
            }
        );

        static::deleting(
            function (
                SnapshotSantriSemester $detail
            ) {
                $snapshotSudahFinal =
                    SnapshotPeriodeSemester::query()
                    ->where(
                        'id_snapshot_periode',
                        $detail->snapshot_periode_id
                    )
                    ->where(
                        'status_snapshot',
                        SnapshotPeriodeSemester::STATUS_FINAL
                    )
                    ->exists();

                if ($snapshotSudahFinal) {
                    throw ValidationException::withMessages([
                        'snapshot' =>
                        'Detail santri tidak dapat dihapus karena Snapshot Semester sudah Final.',
                    ]);
                }
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Header Snapshot
    |--------------------------------------------------------------------------
    */
    public function snapshotPeriode(): BelongsTo
    {
        return $this->belongsTo(
            SnapshotPeriodeSemester::class,
            'snapshot_periode_id',
            'id_snapshot_periode'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Referensi Data Santri Saat Ini
    |--------------------------------------------------------------------------
    |
    | Relasi ini hanya untuk referensi internal. Informasi historis laporan
    | tetap mengambil kolom snapshot, bukan relasi santri saat ini.
    |
    */
    public function santri(): BelongsTo
    {
        return $this->belongsTo(
            Santri::class,
            'santri_id',
            'id_santri'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Pemeriksaan Snapshot Tahfizh
    |--------------------------------------------------------------------------
    */
    public function tahfizhDisetujui(): bool
    {
        return
            $this->status_validasi_tahfizh
            === 'Disetujui';
    }

    public function mengikutiUjianTahfizh(): bool
    {
        return
            $this->status_keikutsertaan_tahfizh
            === UjianTahfizhSemester::STATUS_MENGIKUTI;
    }

    public function tidakMengikutiUjianTahfizh(): bool
    {
        return
            $this->status_keikutsertaan_tahfizh
            === UjianTahfizhSemester::STATUS_TIDAK_HADIR;
    }

    public function ujianTahfizhSusulan(): bool
    {
        return
            $this->mengikutiUjianTahfizh()
            &&
            $this->jenis_pelaksanaan_tahfizh
            === UjianTahfizhSemester::JENIS_SUSULAN;
    }

    public function tidakMendapatkanUjianSusulanTahfizh(): bool
    {
        return
            $this->tidakMengikutiUjianTahfizh()
            &&
            $this->tindak_lanjut_tahfizh
            === UjianTahfizhSemester::TINDAK_LANJUT_TANPA_SUSULAN;
    }
}
