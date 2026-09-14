<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class SnapshotPeriodeSemester extends Model
{

    public const STATUS_DRAFT = 'Draft';

    public const STATUS_FINAL = 'Final';

    protected $table =
    'snapshot_periode_semester';

    protected $primaryKey =
    'id_snapshot_periode';

    protected $fillable = [
        'periode_id',
        'status_snapshot',
        'generated_at',
        'locked_at',
        'created_by',
        'locked_by',
    ];

    protected $casts = [
        'generated_at' => 'datetime',
        'locked_at' => 'datetime',
    ];

    /*
|--------------------------------------------------------------------------
| Perlindungan Snapshot Final
|--------------------------------------------------------------------------
|
| Snapshot yang sudah Final tidak boleh diperbarui atau dihapus melalui
| Eloquent. Perubahan Draft menjadi Final tetap diperbolehkan.
|
*/
    protected static function booted(): void
    {
        static::updating(
            function (
                SnapshotPeriodeSemester $snapshot
            ) {
                $statusSebelumnya =
                    $snapshot->getOriginal(
                        'status_snapshot'
                    );

                if (
                    $statusSebelumnya
                    === self::STATUS_FINAL
                ) {
                    throw ValidationException::withMessages([
                        'snapshot' =>
                        'Snapshot Semester sudah Final dan tidak dapat diubah kembali.',
                    ]);
                }
            }
        );

        static::deleting(
            function (
                SnapshotPeriodeSemester $snapshot
            ) {
                if ($snapshot->isFinal()) {
                    throw ValidationException::withMessages([
                        'snapshot' =>
                        'Snapshot Semester yang sudah Final tidak dapat dihapus.',
                    ]);
                }
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Periode Akademik
    |--------------------------------------------------------------------------
    */
    public function periode(): BelongsTo
    {
        return $this->belongsTo(
            PeriodeAkademik::class,
            'periode_id',
            'id_periode'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Detail Santri pada Snapshot
    |--------------------------------------------------------------------------
    */
    public function detailSantri(): HasMany
    {
        return $this->hasMany(
            SnapshotSantriSemester::class,
            'snapshot_periode_id',
            'id_snapshot_periode'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Pemeriksaan Status
    |--------------------------------------------------------------------------
    */
    public function isDraft(): bool
    {
        return
            $this->status_snapshot
            === self::STATUS_DRAFT;
    }

    public function isFinal(): bool
    {
        return
            $this->status_snapshot
            === self::STATUS_FINAL;
    }
}
