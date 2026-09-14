<?php

namespace App\Http\Controllers;

use App\Models\PeriodeAkademik;
use App\Models\Santri;
use App\Models\Kelas;
use App\Models\Asrama;
use App\Models\UjianTahfizhSemester;
use App\Models\SnapshotPeriodeSemester;
use App\Models\SnapshotSantriSemester;
use App\Models\PelanggaranSantri;
use App\Models\PrestasiSantri;
use App\Models\PerizinanSantri;
use App\Models\AbsensiTahfizh;
use App\Services\SnapshotSemesterService;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class LaporanAkhirSemesterController extends Controller
{
    /*
|--------------------------------------------------------------------------
| Akses Sinkronisasi Snapshot
|--------------------------------------------------------------------------
*/
    private function pastikanBolehSinkronkanSnapshot(): void
    {
        $role = strtolower(
            Auth::user()->role ?? ''
        );

        if (
            !in_array(
                $role,
                [
                    'pengasuhan',
                    'kepala',
                ],
                true
            )
        ) {
            abort(
                403,
                'Anda tidak memiliki akses untuk menyinkronkan Snapshot Semester.'
            );
        }
    }

    /*
|--------------------------------------------------------------------------
| Akses Finalisasi Snapshot
|--------------------------------------------------------------------------
*/
    private function pastikanBolehFinalkanSnapshot(): void
    {
        $role = strtolower(
            Auth::user()->role ?? ''
        );

        if ($role !== 'kepala') {
            abort(
                403,
                'Hanya Kepala yang dapat memfinalkan Snapshot Semester.'
            );
        }
    }

    private function pastikanAksesLaporan()
    {
        $role = strtolower(Auth::user()->role ?? '');

        if (!in_array($role, ['pengasuhan', 'kepala'])) {
            abort(403, 'Anda tidak memiliki akses ke laporan akhir semester.');
        }
    }

    private function hitungSisaPoin($totalNegatif, $totalPositif)
    {
        $poinAwal = 100;

        $sisaPoin = $poinAwal - $totalNegatif + $totalPositif;

        return max(min($sisaPoin, 100), 0);
    }

    /*
    |--------------------------------------------------------------------------
    | Normalisasi Hasil Tahfizh dari Snapshot
    |--------------------------------------------------------------------------
    |
    | View dan export tetap memakai nama atribut yang sama seperti model
    | UjianTahfizhSemester, meskipun sumbernya adalah Snapshot Semester.
    |
    */
    private function bentukUjianTahfizhDariSnapshot(
        ?SnapshotSantriSemester $snapshotSantri
    ): ?object {
        if (
            !$snapshotSantri
            ||
            $snapshotSantri->status_validasi_tahfizh
            !== 'Disetujui'
        ) {
            return null;
        }

        return (object) [
            'status_validasi' =>
            $snapshotSantri
                ->status_validasi_tahfizh,

            'status_keikutsertaan' =>
            $snapshotSantri
                ->status_keikutsertaan_tahfizh,

            'jenis_pelaksanaan' =>
            $snapshotSantri
                ->jenis_pelaksanaan_tahfizh,

            'alasan_tidak_hadir' =>
            $snapshotSantri
                ->alasan_tidak_hadir_tahfizh,

            'tindak_lanjut' =>
            $snapshotSantri
                ->tindak_lanjut_tahfizh,

            'tanggal_ujian_susulan' =>
            $snapshotSantri
                ->tanggal_ujian_susulan_tahfizh,

            'keterangan_tidak_hadir' =>
            $snapshotSantri
                ->keterangan_tidak_hadir_tahfizh,

            'tanggal_ujian' =>
            $snapshotSantri
                ->tanggal_ujian_tahfizh,

            'jumlah_juz_hafalan' =>
            $snapshotSantri
                ->jumlah_juz_hafalan_tahfizh,

            'materi_ujian' =>
            $snapshotSantri
                ->materi_ujian_tahfizh,

            'nilai_hafalan' =>
            $snapshotSantri
                ->nilai_hafalan_tahfizh,

            'nilai_tahsin' =>
            $snapshotSantri
                ->nilai_tahsin_tahfizh,

            'nilai_akhir' =>
            $snapshotSantri
                ->nilai_akhir_tahfizh,

            'predikat' =>
            $snapshotSantri
                ->predikat_tahfizh,

            'catatan_muhafizh' =>
            $snapshotSantri
                ->catatan_muhafizh_tahfizh,

            'catatan_waka' =>
            $snapshotSantri
                ->catatan_waka_tahfizh,

            'tanggal_validasi' =>
            $snapshotSantri
                ->tanggal_validasi_tahfizh,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Status Hasil Tahfizh untuk Laporan
    |--------------------------------------------------------------------------
    */
    private function tentukanStatusNilaiTahfizh(
        ?object $ujianTahfizh
    ): string {
        if (
            !$ujianTahfizh
            ||
            (
                $ujianTahfizh->status_validasi
                ?? null
            ) !== 'Disetujui'
        ) {
            return 'Belum Disetujui';
        }

        if (
            (
                $ujianTahfizh
                ->status_keikutsertaan
                ?? null
            ) ===
            UjianTahfizhSemester::STATUS_MENGIKUTI
        ) {
            return 'Disetujui';
        }

        if (
            (
                $ujianTahfizh
                ->status_keikutsertaan
                ?? null
            ) ===
            UjianTahfizhSemester::STATUS_TIDAK_HADIR
            &&
            (
                $ujianTahfizh
                ->tindak_lanjut
                ?? null
            ) ===
            UjianTahfizhSemester::TINDAK_LANJUT_TANPA_SUSULAN
        ) {
            return 'Tidak Mengikuti Ujian';
        }

        return 'Belum Disetujui';
    }

    public function index(Request $request)
    {
        $this->pastikanAksesLaporan();

        $keyword = $request->keyword;
        $kelasId = $request->kelas_id;
        $asramaId = $request->asrama_id;

        /*
|--------------------------------------------------------------------------
| Periode Akademik yang Dipilih
|--------------------------------------------------------------------------
|
| Jika periode_id tidak dikirim, laporan otomatis memakai
| periode akademik yang sedang aktif.
|
*/
        $periodeAktif = PeriodeAkademik::query()
            ->where('status', 'Aktif')
            ->first();

        $periodeId = $request->filled('periode_id')
            ? (int) $request->periode_id
            : null;

        $periodeDipilih = $periodeId !== null
            ? PeriodeAkademik::query()
            ->where(
                'id_periode',
                $periodeId
            )
            ->first()
            : $periodeAktif;

        /*
|--------------------------------------------------------------------------
| Periode dari URL Tidak Ditemukan
|--------------------------------------------------------------------------
*/
        if (
            $periodeId !== null
            &&
            !$periodeDipilih
        ) {
            return redirect()
                ->route(
                    'laporan-akhir-semester.index'
                )
                ->with(
                    'error',
                    'Periode akademik yang dipilih tidak ditemukan.'
                );
        }

        /*
|--------------------------------------------------------------------------
| Informasi Periode Laporan
|--------------------------------------------------------------------------
*/
        $semester =
            $periodeDipilih->semester
            ?? 'Ganjil';

        $tahunPelajaran =
            $periodeDipilih->tahun_pelajaran
            ?? date('Y') . '/' . (date('Y') + 1);

        $periodeId =
            $periodeDipilih->id_periode
            ?? null;

        $tanggalMulaiPeriode =
            $periodeDipilih->tanggal_mulai
            ?? null;

        $tanggalSelesaiPeriode =
            $periodeDipilih->tanggal_selesai
            ?? null;

        $statusAkhirFilter =
            $request->status_akhir;

        /*
        |--------------------------------------------------------------------------
        | Pemeriksaan Filter Utama Laporan
        |--------------------------------------------------------------------------
        |
        | Rekap baru ditampilkan apabila pengguna memilih minimal salah satu
        | filter Kelas, Asrama, atau Status Akhir.
        |
        */
        $filterUtamaDipilih =
            $request->filled('kelas_id')
            ||
            $request->filled('asrama_id')
            ||
            $request->filled('status_akhir');

        /*
        |--------------------------------------------------------------------------
        | Daftar Seluruh Periode
        |--------------------------------------------------------------------------
        |
        | Periode terbaru diletakkan pada pilihan paling atas.
        |
        */
        $periodeAkademik =
            PeriodeAkademik::query()
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id_periode')
            ->get();

        /*
|--------------------------------------------------------------------------
| Informasi Snapshot Periode
|--------------------------------------------------------------------------
*/
        $snapshotPeriode = null;

        $statusSnapshot = 'Belum Dibuat';

        $jumlahSantriSnapshot = 0;

        $bolehSinkronkanSnapshot = false;

        $bolehFinalkanSnapshot = false;

        if ($periodeDipilih) {
            $snapshotPeriode =
                SnapshotPeriodeSemester::query()
                ->withCount('detailSantri')
                ->where(
                    'periode_id',
                    $periodeDipilih->id_periode
                )
                ->first();

            $statusSnapshot =
                $snapshotPeriode
                ? $snapshotPeriode->status_snapshot
                : 'Belum Dibuat';

            $jumlahSantriSnapshot =
                $snapshotPeriode
                ? (int) $snapshotPeriode
                    ->detail_santri_count
                : 0;

            /*
            * Snapshot Belum Dibuat atau masih Draft
            * masih dapat disinkronkan.
            */
            $bolehSinkronkanSnapshot =
                !$snapshotPeriode
                ||
                $snapshotPeriode->isDraft();

            /*
            * Finalisasi hanya untuk Kepala,
            * periode tidak aktif, dan tanggalnya selesai.
            */
            $roleLogin = strtolower(
                Auth::user()->role ?? ''
            );

            $periodeSudahBerakhir =
                $periodeDipilih->tanggal_selesai
                &&
                Carbon::parse(
                    $periodeDipilih->tanggal_selesai
                )
                ->endOfDay()
                ->lte(now());

            $periodeTidakAktif =
                $periodeDipilih->status
                !== 'Aktif';

            $snapshotBelumFinal =
                !$snapshotPeriode
                ||
                $snapshotPeriode->isDraft();

            $bolehFinalkanSnapshot =
                $roleLogin === 'kepala'
                &&
                $periodeSudahBerakhir
                &&
                $periodeTidakAktif
                &&
                $snapshotBelumFinal;
        }

        /*
        |--------------------------------------------------------------------------
        | Sumber Identitas Laporan
        |--------------------------------------------------------------------------
        |
        | Jika detail Snapshot tersedia, identitas santri pada laporan diambil
        | dari Snapshot. Jika belum tersedia, laporan sementara memakai data
        | santri saat ini.
        |
        */

        $menggunakanSnapshot =
            $snapshotPeriode !== null
            &&
            $jumlahSantriSnapshot > 0;

        if (!$periodeDipilih) {
            $laporan = collect();

            $kelas = Kelas::query()
                ->orderBy(
                    'nama_kelas',
                    'asc'
                )
                ->get();

            $asrama = Asrama::with('kelas')
                ->where('status', 'Aktif')
                ->orderByRaw(
                    "CASE WHEN kelas_id IS NULL THEN 1 ELSE 0 END"
                )
                ->orderBy('kelas_id', 'asc')
                ->orderBy('nama_asrama', 'asc')
                ->get();

            return view(
                'laporan-akhir-semester.index',
                compact(
                    'periodeAktif',
                    'periodeAkademik',
                    'periodeDipilih',
                    'periodeId',

                    'laporan',
                    'kelas',
                    'asrama',

                    'keyword',
                    'kelasId',
                    'asramaId',

                    'semester',
                    'tahunPelajaran',
                    'statusAkhirFilter',

                    /*
                    |--------------------------------------------------------------------------
                    | Informasi Snapshot
                    |--------------------------------------------------------------------------
                    */
                    'snapshotPeriode',
                    'statusSnapshot',
                    'jumlahSantriSnapshot',
                    'bolehSinkronkanSnapshot',
                    'bolehFinalkanSnapshot',
                    'menggunakanSnapshot',
                )
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Daftar Identitas Santri
        |--------------------------------------------------------------------------
        |
        | Snapshot diprioritaskan agar kelas, grade, asrama, Muhafizh, dan
        | identitas lainnya tidak berubah pada laporan semester sebelumnya.
        |
        */
        if (!$filterUtamaDipilih) {
            /*
            * Halaman awal hanya menampilkan filter.
            * Data santri belum diproses sebelum filter utama dipilih.
            */
            $dataSantri = collect();
        } elseif ($menggunakanSnapshot) {
            $dataSantri =
                SnapshotSantriSemester::query()
                ->where(
                    'snapshot_periode_id',
                    $snapshotPeriode
                        ->id_snapshot_periode
                )
                ->when(
                    $keyword,
                    function ($query) use ($keyword) {
                        $query->where(
                            function ($subQuery) use (
                                $keyword
                            ) {
                                $subQuery
                                    ->where(
                                        'nis',
                                        'like',
                                        "%{$keyword}%"
                                    )
                                    ->orWhere(
                                        'nama_santri',
                                        'like',
                                        "%{$keyword}%"
                                    )
                                    ->orWhere(
                                        'nama_kelas',
                                        'like',
                                        "%{$keyword}%"
                                    );
                            }
                        );
                    }
                )
                ->when(
                    $kelasId,
                    function ($query) use ($kelasId) {
                        $query->where(
                            'kelas_id',
                            $kelasId
                        );
                    }
                )
                ->when(
                    $asramaId,
                    function ($query) use ($asramaId) {
                        $query->where(
                            'asrama_id',
                            $asramaId
                        );
                    }
                )
                ->orderBy('nama_santri')
                ->get();
        } else {
            $dataSantri = Santri::with([
                'kelas',
                'halaqah',
                'asrama',
                'musyrif',
                'muhafizh',
            ])
                ->where('status', 'Aktif')
                ->when(
                    $keyword,
                    function ($query) use ($keyword) {
                        $query->where(
                            function ($subQuery) use (
                                $keyword
                            ) {
                                $subQuery
                                    ->where(
                                        'nis',
                                        'like',
                                        "%{$keyword}%"
                                    )
                                    ->orWhere(
                                        'nama_santri',
                                        'like',
                                        "%{$keyword}%"
                                    )
                                    ->orWhereHas(
                                        'kelas',
                                        function (
                                            $kelasQuery
                                        ) use ($keyword) {
                                            $kelasQuery->where(
                                                'nama_kelas',
                                                'like',
                                                "%{$keyword}%"
                                            );
                                        }
                                    );
                            }
                        );
                    }
                )
                ->when(
                    $kelasId,
                    function ($query) use ($kelasId) {
                        $query->where(
                            'kelas_id',
                            $kelasId
                        );
                    }
                )
                ->when(
                    $asramaId,
                    function ($query) use ($asramaId) {
                        $query->where(
                            'asrama_id',
                            $asramaId
                        );
                    }
                )
                ->orderBy('nama_santri')
                ->get();
        }

        /*
|--------------------------------------------------------------------------
| Daftar ID Santri untuk Mengambil Nilai
|--------------------------------------------------------------------------
*/
        $santriIds = $dataSantri
            ->map(
                function ($item) use (
                    $menggunakanSnapshot
                ) {
                    return (int) (
                        $menggunakanSnapshot
                        ? $item->santri_id
                        : $item->id_santri
                    );
                }
            )
            ->filter()
            ->values();

        /*
|--------------------------------------------------------------------------
| Nilai Ujian Tahfizh Semester yang Sudah Disetujui
|--------------------------------------------------------------------------
*/
        $ujianTahfizhBySantri = collect();

        /*
         * Ketika laporan memakai Snapshot Semester, hasil Tahfizh
         * juga wajib dibaca dari Snapshot agar histori tidak berubah.
         */
        if (
            !$menggunakanSnapshot
            &&
            $santriIds->isNotEmpty()
        ) {
            $ujianTahfizhBySantri =
                UjianTahfizhSemester::query()
                ->whereIn(
                    'santri_id',
                    $santriIds
                )
                ->where(
                    'semester',
                    $semester
                )
                ->where(
                    'tahun_pelajaran',
                    $tahunPelajaran
                )
                ->where(
                    'status_validasi',
                    'Disetujui'
                )
                ->get()
                ->keyBy('santri_id');
        }

        $laporan = $dataSantri->map(
            function ($item) use (
                $tahunPelajaran,
                $tanggalMulaiPeriode,
                $tanggalSelesaiPeriode,
                $ujianTahfizhBySantri,
                $menggunakanSnapshot
            ) {

                /*
                    |--------------------------------------------------------------------------
                    | Normalisasi Identitas Santri
                    |--------------------------------------------------------------------------
                    |
                    | Format ini membuat view tidak perlu mengetahui apakah identitas berasal
                    | dari Snapshot atau dari tabel santri saat ini.
                    |
                    */
                $santriId = (int) (
                    $menggunakanSnapshot
                    ? $item->santri_id
                    : $item->id_santri
                );

                $identitas = (object) [
                    'id_santri' =>
                    $santriId,

                    'nis' =>
                    (string) $item->nis,

                    'nama_santri' =>
                    $item->nama_santri,

                    'kelas_id' =>
                    $menggunakanSnapshot
                        ? $item->kelas_id
                        : $item->kelas_id,

                    'nama_kelas' =>
                    $menggunakanSnapshot
                        ? $item->nama_kelas
                        : (
                            $item->kelas
                            ->nama_kelas
                            ?? null
                        ),

                    'halaqah_id' =>
                    $menggunakanSnapshot
                        ? $item->halaqah_id
                        : $item->halaqah_id,

                    'nama_halaqah' =>
                    $menggunakanSnapshot
                        ? $item->nama_halaqah
                        : (
                            $item->halaqah
                            ->nama_halaqah
                            ?? null
                        ),

                    'grade_halaqah' =>
                    $menggunakanSnapshot
                        ? $item->grade_halaqah
                        : (
                            $item->halaqah
                            ->grade_halaqah
                            ?? null
                        ),

                    'asrama_id' =>
                    $menggunakanSnapshot
                        ? $item->asrama_id
                        : $item->asrama_id,

                    'nama_asrama' =>
                    $menggunakanSnapshot
                        ? $item->nama_asrama
                        : (
                            $item->asrama
                            ->nama_asrama
                            ?? null
                        ),

                    'muhafizh_id' =>
                    $menggunakanSnapshot
                        ? $item->muhafizh_id
                        : $item->muhafizh_id,

                    'nama_muhafizh' =>
                    $menggunakanSnapshot
                        ? $item->nama_muhafizh
                        : (
                            $item->muhafizh
                            ->nama_muhafizh
                            ?? null
                        ),

                    'musyrif_id' =>
                    $menggunakanSnapshot
                        ? $item->musyrif_id
                        : $item->musyrif_id,

                    'nama_musyrif' =>
                    $menggunakanSnapshot
                        ? $item->nama_musyrif
                        : (
                            $item->musyrif
                            ->nama_musyrif
                            ?? null
                        ),

                    'status_santri' =>
                    $menggunakanSnapshot
                        ? $item->status_santri
                        : $item->status,
                ];
                /*
            |--------------------------------------------------------------------------
            | Nilai Tahfizh Resmi Santri
            |--------------------------------------------------------------------------
            */
                $ujianTahfizh =
                    $menggunakanSnapshot
                    ? $this
                    ->bentukUjianTahfizhDariSnapshot(
                        $item
                    )
                    : $ujianTahfizhBySantri->get(
                        $santriId
                    );

                $statusNilaiTahfizh =
                    $this
                    ->tentukanStatusNilaiTahfizh(
                        $ujianTahfizh
                    );

                $tahfizhMengikuti =
                    $statusNilaiTahfizh
                    === 'Disetujui';

                $tahfizhTidakMengikuti =
                    $statusNilaiTahfizh
                    === 'Tidak Mengikuti Ujian';

                /*
|--------------------------------------------------------------------------
| Rekap Poin Pelanggaran
|--------------------------------------------------------------------------
*/
                $totalNegatif =
                    PelanggaranSantri::query()
                    ->where(
                        'santri_id',
                        $santriId
                    )
                    ->where(
                        'tahun_pelajaran',
                        $tahunPelajaran
                    )
                    ->when(
                        $tanggalMulaiPeriode
                            &&
                            $tanggalSelesaiPeriode,
                        function ($query) use (
                            $tanggalMulaiPeriode,
                            $tanggalSelesaiPeriode
                        ) {
                            $query->whereBetween(
                                'tanggal',
                                [
                                    $tanggalMulaiPeriode,
                                    $tanggalSelesaiPeriode,
                                ]
                            );
                        }
                    )
                    ->sum('poin_negatif');

                /*
|--------------------------------------------------------------------------
| Rekap Poin Prestasi
|--------------------------------------------------------------------------
*/
                $totalPositif =
                    PrestasiSantri::query()
                    ->where(
                        'santri_id',
                        $santriId
                    )
                    ->where(
                        'tahun_pelajaran',
                        $tahunPelajaran
                    )
                    ->when(
                        $tanggalMulaiPeriode
                            &&
                            $tanggalSelesaiPeriode,
                        function ($query) use (
                            $tanggalMulaiPeriode,
                            $tanggalSelesaiPeriode
                        ) {
                            $query->whereBetween(
                                'tanggal',
                                [
                                    $tanggalMulaiPeriode,
                                    $tanggalSelesaiPeriode,
                                ]
                            );
                        }
                    )
                    ->sum('poin_positif');

                $poinAwal = 100;

                $sisaPoin =
                    $this->hitungSisaPoin(
                        $totalNegatif,
                        $totalPositif
                    );

                $poinAkhir = $sisaPoin;

                /*
|--------------------------------------------------------------------------
| Rekap Perizinan
|--------------------------------------------------------------------------
*/
                $perizinan =
                    PerizinanSantri::query()
                    ->where(
                        'santri_id',
                        $santriId
                    )
                    ->when(
                        $tanggalMulaiPeriode
                            &&
                            $tanggalSelesaiPeriode,
                        function ($query) use (
                            $tanggalMulaiPeriode,
                            $tanggalSelesaiPeriode
                        ) {
                            $query->whereBetween(
                                'tanggal_mulai',
                                [
                                    $tanggalMulaiPeriode,
                                    $tanggalSelesaiPeriode,
                                ]
                            );
                        }
                    )
                    ->get();

                $totalIzin =
                    $perizinan->count();

                $totalHariIzin =
                    $perizinan->sum(
                        function ($izin) {
                            $mulai =
                                Carbon::parse(
                                    $izin->tanggal_mulai
                                );

                            $selesai =
                                $izin->tanggal_selesai
                                ? Carbon::parse(
                                    $izin->tanggal_selesai
                                )
                                : $mulai;

                            return
                                $mulai->diffInDays(
                                    $selesai
                                )
                                + 1;
                        }
                    );

                /*
|--------------------------------------------------------------------------
| Rekap Absensi Sakit
|--------------------------------------------------------------------------
*/
                $totalSakit =
                    AbsensiTahfizh::query()
                    ->where(
                        'santri_id',
                        $santriId
                    )
                    ->where(
                        'status_absensi',
                        'Sakit'
                    )
                    ->when(
                        $tanggalMulaiPeriode
                            &&
                            $tanggalSelesaiPeriode,
                        function ($query) use (
                            $tanggalMulaiPeriode,
                            $tanggalSelesaiPeriode
                        ) {
                            $query->whereBetween(
                                'tanggal',
                                [
                                    $tanggalMulaiPeriode,
                                    $tanggalSelesaiPeriode,
                                ]
                            );
                        }
                    )
                    ->count();

                /*
|--------------------------------------------------------------------------
| Rekap Absensi Alpa
|--------------------------------------------------------------------------
*/
                $totalAlpa =
                    AbsensiTahfizh::query()
                    ->where(
                        'santri_id',
                        $santriId
                    )
                    ->where(
                        'status_absensi',
                        'Alpa'
                    )
                    ->when(
                        $tanggalMulaiPeriode
                            &&
                            $tanggalSelesaiPeriode,
                        function ($query) use (
                            $tanggalMulaiPeriode,
                            $tanggalSelesaiPeriode
                        ) {
                            $query->whereBetween(
                                'tanggal',
                                [
                                    $tanggalMulaiPeriode,
                                    $tanggalSelesaiPeriode,
                                ]
                            );
                        }
                    )
                    ->count();

                $statusAkhir =
                    $this->getStatusAkhir(
                        $poinAkhir,
                        $totalHariIzin
                    );

                return [
                    /*
                    |--------------------------------------------------------------------------
                    | Identitas Santri untuk Laporan
                    |--------------------------------------------------------------------------
                    */
                    'identitas' =>
                    $identitas,

                    'santri_id' =>
                    $santriId,

                    'sumber_identitas' =>
                    $menggunakanSnapshot
                        ? 'Snapshot Semester'
                        : 'Data Santri Saat Ini',

                    /*
                     * Dipertahankan sementara untuk mencegah
                     * bagian lama lain mengalami error.
                     */
                    'santri' =>
                    $item,

                    /*
                    |--------------------------------------------------------------------------
                    | Rekap Akhir Nilai Tahfizh
                    |--------------------------------------------------------------------------
                    */
                    'ujian_tahfizh' =>
                    $ujianTahfizh,

                    'status_nilai_tahfizh' =>
                    $statusNilaiTahfizh,

                    'status_keikutsertaan_tahfizh' =>
                    $ujianTahfizh
                        ->status_keikutsertaan
                        ?? null,

                    'jenis_pelaksanaan_tahfizh' =>
                    $tahfizhMengikuti
                        ? (
                            $ujianTahfizh
                            ->jenis_pelaksanaan
                            ?? null
                        )
                        : null,

                    'alasan_tidak_hadir_tahfizh' =>
                    $tahfizhTidakMengikuti
                        ? (
                            $ujianTahfizh
                            ->alasan_tidak_hadir
                            ?? null
                        )
                        : null,

                    'tindak_lanjut_tahfizh' =>
                    $tahfizhTidakMengikuti
                        ? (
                            $ujianTahfizh
                            ->tindak_lanjut
                            ?? null
                        )
                        : null,

                    'keterangan_tidak_hadir_tahfizh' =>
                    $tahfizhTidakMengikuti
                        ? (
                            $ujianTahfizh
                            ->keterangan_tidak_hadir
                            ?? null
                        )
                        : null,

                    'total_hafalan_juz' =>
                    $tahfizhMengikuti
                        ? (int) $ujianTahfizh
                            ->jumlah_juz_hafalan
                        : null,

                    'materi_ujian_tahfizh' =>
                    $tahfizhMengikuti
                        ? $ujianTahfizh
                        ->materi_ujian
                        : null,

                    'nilai_hafalan' =>
                    $tahfizhMengikuti
                        ? $ujianTahfizh
                        ->nilai_hafalan
                        : null,

                    'nilai_tahsin' =>
                    $tahfizhMengikuti
                        ? $ujianTahfizh
                        ->nilai_tahsin
                        : null,

                    'nilai_akhir_tahfizh' =>
                    $tahfizhMengikuti
                        ? $ujianTahfizh
                        ->nilai_akhir
                        : null,

                    'predikat_tahfizh' =>
                    $tahfizhMengikuti
                        ? $ujianTahfizh
                        ->predikat
                        : null,

                    'tanggal_ujian_tahfizh' =>
                    $tahfizhMengikuti
                        ? $ujianTahfizh
                        ->tanggal_ujian
                        : null,

                    'tanggal_validasi_tahfizh' =>
                    $ujianTahfizh
                        ? $ujianTahfizh
                        ->tanggal_validasi
                        : null,

                    'catatan_muhafizh_tahfizh' =>
                    $ujianTahfizh
                        ? $ujianTahfizh
                        ->catatan_muhafizh
                        : null,

                    'catatan_waka_tahfizh' =>
                    $ujianTahfizh
                        ? $ujianTahfizh
                        ->catatan_waka
                        : null,

                    'sumber_nilai_tahfizh' =>
                    $menggunakanSnapshot
                        ? 'Snapshot Semester'
                        : 'Data Ujian Saat Ini',

                    /*
                    |--------------------------------------------------------------------------
                    | Rekap Kedisiplinan
                    |--------------------------------------------------------------------------
                    */
                    'poin_awal' => $poinAwal,
                    'total_negatif' => $totalNegatif,
                    'total_positif' => $totalPositif,
                    'sisa_poin' => $sisaPoin,

                    // sementara tetap dikirim agar view lama tidak error
                    'poin_akhir' => $poinAkhir,
                    'total_perizinan' => $totalIzin,
                    'total_izin' => $totalIzin,
                    'total_hari_izin' => $totalHariIzin,
                    'total_sakit' => $totalSakit,
                    'total_alpa' => $totalAlpa,
                    'status_akhir' => $statusAkhir,
                ];
            }
        );

        if ($statusAkhirFilter) {
            $laporan = $laporan->where('status_akhir', $statusAkhirFilter)->values();
        }

        /*
|--------------------------------------------------------------------------
| Pilihan Filter Kelas dan Asrama
|--------------------------------------------------------------------------
|
| Pilihan kelas selalu diambil dari master Kelas agar seluruh cakupan
| jenjang SMP dan SMA tetap tersedia pada filter.
|
| Data laporan tetap mengikuti Snapshot Semester ketika Snapshot tersedia.
| Jika kelas yang dipilih tidak memiliki santri pada Snapshot, hasil laporan
| akan kosong.
|
*/

        $kelas = Kelas::query()
            ->orderByRaw("
        CASE
            WHEN nama_kelas LIKE '7%' THEN 1
            WHEN nama_kelas LIKE '8%' THEN 2
            WHEN nama_kelas LIKE '9%' THEN 3
            WHEN nama_kelas LIKE '10%' THEN 4
            WHEN nama_kelas LIKE '11%' THEN 5
            WHEN nama_kelas LIKE '12%' THEN 6
            ELSE 7
        END
    ")
            ->orderBy('nama_kelas')
            ->get();

        if ($menggunakanSnapshot) {
            $asrama =
                SnapshotSantriSemester::query()
                ->where(
                    'snapshot_periode_id',
                    $snapshotPeriode->id_snapshot_periode
                )
                ->whereNotNull('asrama_id')
                ->whereNotNull('nama_asrama')
                ->select([
                    'asrama_id',
                    'nama_asrama',
                ])
                ->distinct()
                ->orderBy('nama_asrama')
                ->get()
                ->map(
                    function ($item) {
                        return (object) [
                            'id_asrama' =>
                            $item->asrama_id,

                            'nama_asrama' =>
                            $item->nama_asrama,

                            'kelas' => null,
                        ];
                    }
                )
                ->values();
        } else {
            $asrama = Asrama::with('kelas')
                ->where('status', 'Aktif')
                ->orderByRaw(
                    "CASE WHEN kelas_id IS NULL THEN 1 ELSE 0 END"
                )
                ->orderBy('kelas_id')
                ->orderBy('nama_asrama')
                ->get();
        }

        return view(
            'laporan-akhir-semester.index',
            compact(
                'periodeAktif',
                'periodeAkademik',
                'periodeDipilih',
                'periodeId',

                'laporan',
                'kelas',
                'asrama',

                'keyword',
                'kelasId',
                'asramaId',

                'semester',
                'tahunPelajaran',
                'statusAkhirFilter',
                'filterUtamaDipilih',

                /*
                    |--------------------------------------------------------------------------
                    | Informasi Snapshot
                    |--------------------------------------------------------------------------
                    */
                'snapshotPeriode',
                'statusSnapshot',
                'jumlahSantriSnapshot',
                'bolehSinkronkanSnapshot',
                'bolehFinalkanSnapshot',
                'menggunakanSnapshot',
            )
        );
    }

    /*
|--------------------------------------------------------------------------
| Sinkronkan Snapshot Semester
|--------------------------------------------------------------------------
*/
    public function sinkronkanSnapshot(
        Request $request,
        PeriodeAkademik $periode,
        SnapshotSemesterService $snapshotService
    ) {
        $this->pastikanBolehSinkronkanSnapshot();

        $snapshot =
            $snapshotService->sinkronkanDraft(
                $periode,
                (int) Auth::id()
            );

        $parameterKembali = array_filter(
            [
                'periode_id' =>
                $periode->id_periode,

                'keyword' =>
                $request->input('keyword'),

                'kelas_id' =>
                $request->input('kelas_id'),

                'asrama_id' =>
                $request->input('asrama_id'),

                'status_akhir' =>
                $request->input('status_akhir'),
            ],
            function ($nilai) {
                return
                    $nilai !== null
                    &&
                    $nilai !== '';
            }
        );

        return redirect()
            ->route(
                'laporan-akhir-semester.index',
                $parameterKembali
            )
            ->with(
                'success',
                'Snapshot Semester berhasil disinkronkan. '
                    . $snapshot->detailSantri()->count()
                    . ' data santri tersimpan.'
            );
    }

    /*
|--------------------------------------------------------------------------
| Finalkan Snapshot Semester
|--------------------------------------------------------------------------
*/
    public function finalkanSnapshot(
        Request $request,
        PeriodeAkademik $periode,
        SnapshotSemesterService $snapshotService
    ) {
        $this->pastikanBolehFinalkanSnapshot();

        /*
    |--------------------------------------------------------------------------
    | Periode Aktif Belum Boleh Difinalkan
    |--------------------------------------------------------------------------
    */
        if ($periode->status === 'Aktif') {
            throw ValidationException::withMessages([
                'snapshot' =>
                'Snapshot periode aktif belum dapat difinalkan. Nonaktifkan periode setelah semester selesai.',
            ]);
        }

        /*
    |--------------------------------------------------------------------------
    | Pastikan Tanggal Akhir Periode Sudah Lewat
    |--------------------------------------------------------------------------
    */
        if (!$periode->tanggal_selesai) {
            throw ValidationException::withMessages([
                'snapshot' =>
                'Tanggal selesai periode belum tersedia sehingga Snapshot belum dapat difinalkan.',
            ]);
        }

        $tanggalSelesai =
            Carbon::parse(
                $periode->tanggal_selesai
            )->endOfDay();

        if ($tanggalSelesai->gt(now())) {
            throw ValidationException::withMessages([
                'snapshot' =>
                'Snapshot belum dapat difinalkan sebelum tanggal akhir periode.',
            ]);
        }

        $snapshot =
            $snapshotService->finalkan(
                $periode,
                (int) Auth::id()
            );

        $parameterKembali = array_filter(
            [
                'periode_id' =>
                $periode->id_periode,

                'keyword' =>
                $request->input('keyword'),

                'kelas_id' =>
                $request->input('kelas_id'),

                'asrama_id' =>
                $request->input('asrama_id'),

                'status_akhir' =>
                $request->input('status_akhir'),
            ],
            function ($nilai) {
                return
                    $nilai !== null
                    &&
                    $nilai !== '';
            }
        );

        return redirect()
            ->route(
                'laporan-akhir-semester.index',
                $parameterKembali
            )
            ->with(
                'success',
                'Snapshot Semester berhasil difinalkan dan telah dikunci dengan '
                    . $snapshot->detailSantri()->count()
                    . ' data santri.'
            );
    }

    /*
|--------------------------------------------------------------------------
| Detail Laporan Akhir Semester
|--------------------------------------------------------------------------
*/
    public function show(
        Request $request,
        $santri
    ) {
        $this->pastikanAksesLaporan();

        /*
    |--------------------------------------------------------------------------
    | ID Santri dari Route
    |--------------------------------------------------------------------------
    */
        $santriIdRute = (int) $santri;

        /*
    |--------------------------------------------------------------------------
    | Periode Akademik
    |--------------------------------------------------------------------------
    */
        $periodeAktif =
            PeriodeAkademik::query()
            ->where('status', 'Aktif')
            ->first();

        $periodeId =
            $request->filled('periode_id')
            ? (int) $request->periode_id
            : null;

        $periodeDipilih =
            $periodeId !== null
            ? PeriodeAkademik::query()
            ->where(
                'id_periode',
                $periodeId
            )
            ->first()
            : $periodeAktif;

        if (!$periodeDipilih) {
            return redirect()
                ->route(
                    'laporan-akhir-semester.index'
                )
                ->with(
                    'error',
                    'Periode akademik untuk laporan belum tersedia.'
                );
        }

        $semester =
            $periodeDipilih->semester;

        $tahunPelajaran =
            $periodeDipilih->tahun_pelajaran;

        $periodeId =
            $periodeDipilih->id_periode;

        $tanggalMulaiPeriode =
            $periodeDipilih->tanggal_mulai;

        $tanggalSelesaiPeriode =
            $periodeDipilih->tanggal_selesai;

        /*
    |--------------------------------------------------------------------------
    | Parameter Kembali ke Halaman Daftar
    |--------------------------------------------------------------------------
    */
        $keyword =
            $request->keyword;

        $kelasId =
            $request->kelas_id;

        $asramaId =
            $request->asrama_id;

        $statusAkhirFilter =
            $request->status_akhir;

        /*
    |--------------------------------------------------------------------------
    | Header Snapshot Periode
    |--------------------------------------------------------------------------
    */
        $snapshotPeriode =
            SnapshotPeriodeSemester::query()
            ->where(
                'periode_id',
                $periodeDipilih->id_periode
            )
            ->first();

        $snapshotMemilikiData =
            $snapshotPeriode !== null
            &&
            $snapshotPeriode
            ->detailSantri()
            ->exists();

        /*
    |--------------------------------------------------------------------------
    | Identitas Santri dari Snapshot
    |--------------------------------------------------------------------------
    */
        $snapshotSantri = null;

        if ($snapshotMemilikiData) {
            $snapshotSantri =
                SnapshotSantriSemester::query()
                ->where(
                    'snapshot_periode_id',
                    $snapshotPeriode
                        ->id_snapshot_periode
                )
                ->where(
                    'santri_id',
                    $santriIdRute
                )
                ->first();

            /*
         * Jika periode sudah memakai Snapshot, detail santri
         * juga harus tercatat di Snapshot tersebut.
         */
            if (!$snapshotSantri) {
                abort(
                    404,
                    'Santri tidak tercatat dalam Snapshot Semester yang dipilih.'
                );
            }
        }

        /*
    |--------------------------------------------------------------------------
    | Data Santri Saat Ini sebagai Fallback
    |--------------------------------------------------------------------------
    */
        $santriSaatIni =
            Santri::with([
                'kelas',
                'halaqah',
                'asrama',
                'muhafizh',
                'musyrif',
            ])
            ->find($santriIdRute);

        if (
            !$snapshotSantri
            &&
            !$santriSaatIni
        ) {
            abort(
                404,
                'Data santri tidak ditemukan.'
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Tentukan Sumber Identitas
    |--------------------------------------------------------------------------
    */
        $menggunakanSnapshot =
            $snapshotSantri !== null;

        $santriId = (int) (
            $menggunakanSnapshot
            ? $snapshotSantri->santri_id
            : $santriSaatIni->id_santri
        );

        $sumberIdentitas =
            $menggunakanSnapshot
            ? 'Snapshot Semester'
            : 'Data Santri Saat Ini';

        $statusSnapshot =
            $snapshotPeriode
            ? $snapshotPeriode->status_snapshot
            : 'Belum Dibuat';

        /*
    |--------------------------------------------------------------------------
    | Normalisasi Identitas Santri
    |--------------------------------------------------------------------------
    */
        $identitas = (object) [
            'id_santri' =>
            $santriId,

            'nis' =>
            (string) (
                $menggunakanSnapshot
                ? $snapshotSantri->nis
                : $santriSaatIni->nis
            ),

            'nama_santri' =>
            $menggunakanSnapshot
                ? $snapshotSantri->nama_santri
                : $santriSaatIni->nama_santri,

            'kelas_id' =>
            $menggunakanSnapshot
                ? $snapshotSantri->kelas_id
                : $santriSaatIni->kelas_id,

            'nama_kelas' =>
            $menggunakanSnapshot
                ? $snapshotSantri->nama_kelas
                : (
                    $santriSaatIni->kelas
                    ->nama_kelas
                    ?? null
                ),

            'halaqah_id' =>
            $menggunakanSnapshot
                ? $snapshotSantri->halaqah_id
                : $santriSaatIni->halaqah_id,

            'nama_halaqah' =>
            $menggunakanSnapshot
                ? $snapshotSantri->nama_halaqah
                : (
                    $santriSaatIni->halaqah
                    ->nama_halaqah
                    ?? null
                ),

            'grade_halaqah' =>
            $menggunakanSnapshot
                ? $snapshotSantri->grade_halaqah
                : (
                    $santriSaatIni->halaqah
                    ->grade_halaqah
                    ?? null
                ),

            'asrama_id' =>
            $menggunakanSnapshot
                ? $snapshotSantri->asrama_id
                : $santriSaatIni->asrama_id,

            'nama_asrama' =>
            $menggunakanSnapshot
                ? $snapshotSantri->nama_asrama
                : (
                    $santriSaatIni->asrama
                    ->nama_asrama
                    ?? null
                ),

            'muhafizh_id' =>
            $menggunakanSnapshot
                ? $snapshotSantri->muhafizh_id
                : $santriSaatIni->muhafizh_id,

            'nama_muhafizh' =>
            $menggunakanSnapshot
                ? $snapshotSantri->nama_muhafizh
                : (
                    $santriSaatIni->muhafizh
                    ->nama_muhafizh
                    ?? null
                ),

            'musyrif_id' =>
            $menggunakanSnapshot
                ? $snapshotSantri->musyrif_id
                : $santriSaatIni->musyrif_id,

            'nama_musyrif' =>
            $menggunakanSnapshot
                ? $snapshotSantri->nama_musyrif
                : (
                    $santriSaatIni->musyrif
                    ->nama_musyrif
                    ?? null
                ),

            'status_santri' =>
            $menggunakanSnapshot
                ? $snapshotSantri->status_santri
                : $santriSaatIni->status,
        ];

        /*
    |--------------------------------------------------------------------------
    | Nilai Resmi Ujian Tahfizh Semester
    |--------------------------------------------------------------------------
    */
        $ujianTahfizh =
            $menggunakanSnapshot
            ? $this
            ->bentukUjianTahfizhDariSnapshot(
                $snapshotSantri
            )
            : UjianTahfizhSemester::query()
            ->where(
                'santri_id',
                $santriId
            )
            ->where(
                'semester',
                $semester
            )
            ->where(
                'tahun_pelajaran',
                $tahunPelajaran
            )
            ->where(
                'status_validasi',
                'Disetujui'
            )
            ->first();

        $statusNilaiTahfizh =
            $this
            ->tentukanStatusNilaiTahfizh(
                $ujianTahfizh
            );

        /*
    |--------------------------------------------------------------------------
    | Variabel Kompatibilitas
    |--------------------------------------------------------------------------
    */
        $setoran =
            collect();

        $totalSetoran =
            0;

        $juzTerakhir =
            $statusNilaiTahfizh
            === 'Disetujui'
            ? (int) $ujianTahfizh
                ->jumlah_juz_hafalan
            : '-';

        /*
    |--------------------------------------------------------------------------
    | Riwayat Pelanggaran
    |--------------------------------------------------------------------------
    */
        $pelanggaran =
            PelanggaranSantri::with(
                'jenisPelanggaran'
            )
            ->where(
                'santri_id',
                $santriId
            )
            ->where(
                'tahun_pelajaran',
                $tahunPelajaran
            )
            ->when(
                $tanggalMulaiPeriode
                    &&
                    $tanggalSelesaiPeriode,
                function ($query) use (
                    $tanggalMulaiPeriode,
                    $tanggalSelesaiPeriode
                ) {
                    $query->whereBetween(
                        'tanggal',
                        [
                            $tanggalMulaiPeriode,
                            $tanggalSelesaiPeriode,
                        ]
                    );
                }
            )
            ->orderByDesc('tanggal')
            ->get();

        /*
    |--------------------------------------------------------------------------
    | Riwayat Prestasi
    |--------------------------------------------------------------------------
    */
        $prestasi =
            PrestasiSantri::with(
                'jenisPrestasi'
            )
            ->where(
                'santri_id',
                $santriId
            )
            ->where(
                'tahun_pelajaran',
                $tahunPelajaran
            )
            ->when(
                $tanggalMulaiPeriode
                    &&
                    $tanggalSelesaiPeriode,
                function ($query) use (
                    $tanggalMulaiPeriode,
                    $tanggalSelesaiPeriode
                ) {
                    $query->whereBetween(
                        'tanggal',
                        [
                            $tanggalMulaiPeriode,
                            $tanggalSelesaiPeriode,
                        ]
                    );
                }
            )
            ->orderByDesc('tanggal')
            ->get();

        $totalNegatif =
            $pelanggaran->sum(
                'poin_negatif'
            );

        $totalPositif =
            $prestasi->sum(
                'poin_positif'
            );

        $poinAwal =
            100;

        $sisaPoin =
            $this->hitungSisaPoin(
                $totalNegatif,
                $totalPositif
            );

        $poinAkhir =
            $sisaPoin;

        /*
    |--------------------------------------------------------------------------
    | Riwayat Perizinan
    |--------------------------------------------------------------------------
    */
        $perizinan =
            PerizinanSantri::query()
            ->where(
                'santri_id',
                $santriId
            )
            ->when(
                $tanggalMulaiPeriode
                    &&
                    $tanggalSelesaiPeriode,
                function ($query) use (
                    $tanggalMulaiPeriode,
                    $tanggalSelesaiPeriode
                ) {
                    $query->whereBetween(
                        'tanggal_mulai',
                        [
                            $tanggalMulaiPeriode,
                            $tanggalSelesaiPeriode,
                        ]
                    );
                }
            )
            ->orderByDesc(
                'tanggal_mulai'
            )
            ->get();

        $totalIzin =
            $perizinan->count();

        $totalHariIzin =
            $perizinan->sum(
                function ($izin) {
                    $mulai =
                        Carbon::parse(
                            $izin->tanggal_mulai
                        );

                    $selesai =
                        $izin->tanggal_selesai
                        ? Carbon::parse(
                            $izin->tanggal_selesai
                        )
                        : $mulai;

                    return
                        $mulai->diffInDays(
                            $selesai
                        )
                        + 1;
                }
            );

        /*
    |--------------------------------------------------------------------------
    | Absensi Sakit
    |--------------------------------------------------------------------------
    */
        $absensiSakit =
            AbsensiTahfizh::query()
            ->where(
                'santri_id',
                $santriId
            )
            ->where(
                'status_absensi',
                'Sakit'
            )
            ->when(
                $tanggalMulaiPeriode
                    &&
                    $tanggalSelesaiPeriode,
                function ($query) use (
                    $tanggalMulaiPeriode,
                    $tanggalSelesaiPeriode
                ) {
                    $query->whereBetween(
                        'tanggal',
                        [
                            $tanggalMulaiPeriode,
                            $tanggalSelesaiPeriode,
                        ]
                    );
                }
            )
            ->orderByDesc('tanggal')
            ->get();

        /*
    |--------------------------------------------------------------------------
    | Absensi Alpa
    |--------------------------------------------------------------------------
    */
        $absensiAlpa =
            AbsensiTahfizh::query()
            ->where(
                'santri_id',
                $santriId
            )
            ->where(
                'status_absensi',
                'Alpa'
            )
            ->when(
                $tanggalMulaiPeriode
                    &&
                    $tanggalSelesaiPeriode,
                function ($query) use (
                    $tanggalMulaiPeriode,
                    $tanggalSelesaiPeriode
                ) {
                    $query->whereBetween(
                        'tanggal',
                        [
                            $tanggalMulaiPeriode,
                            $tanggalSelesaiPeriode,
                        ]
                    );
                }
            )
            ->orderByDesc('tanggal')
            ->get();

        $totalSakit =
            $absensiSakit->count();

        $totalAlpa =
            $absensiAlpa->count();

        $statusAkhir =
            $this->getStatusAkhir(
                $poinAkhir,
                $totalHariIzin
            );

        return view(
            'laporan-akhir-semester.show',
            compact(
                /*
            |--------------------------------------------------------------------------
            | Identitas
            |--------------------------------------------------------------------------
            */
                'identitas',
                'santriId',
                'santriSaatIni',
                'menggunakanSnapshot',
                'sumberIdentitas',
                'statusSnapshot',
                'snapshotPeriode',
                'snapshotSantri',

                /*
            |--------------------------------------------------------------------------
            | Periode
            |--------------------------------------------------------------------------
            */
                'semester',
                'tahunPelajaran',
                'periodeId',
                'periodeDipilih',

                /*
            |--------------------------------------------------------------------------
            | Tahfizh
            |--------------------------------------------------------------------------
            */
                'ujianTahfizh',
                'statusNilaiTahfizh',
                'setoran',
                'totalSetoran',
                'juzTerakhir',

                /*
            |--------------------------------------------------------------------------
            | Kedisiplinan
            |--------------------------------------------------------------------------
            */
                'pelanggaran',
                'prestasi',
                'totalNegatif',
                'totalPositif',
                'poinAwal',
                'sisaPoin',
                'poinAkhir',

                /*
            |--------------------------------------------------------------------------
            | Perizinan dan Absensi
            |--------------------------------------------------------------------------
            */
                'perizinan',
                'totalIzin',
                'totalHariIzin',
                'absensiSakit',
                'absensiAlpa',
                'totalSakit',
                'totalAlpa',

                /*
            |--------------------------------------------------------------------------
            | Kesimpulan
            |--------------------------------------------------------------------------
            */
                'statusAkhir',

                /*
            |--------------------------------------------------------------------------
            | Filter Kembali
            |--------------------------------------------------------------------------
            */
                'keyword',
                'kelasId',
                'asramaId',
                'statusAkhirFilter',
            )
        );
    }

    /*
|--------------------------------------------------------------------------
| Export Rekapitulasi Laporan Akhir Semester
|--------------------------------------------------------------------------
*/
    public function export(Request $request)
    {
        $this->pastikanAksesLaporan();

        /*
    |--------------------------------------------------------------------------
    | Filter Laporan
    |--------------------------------------------------------------------------
    */
        $keyword = trim(
            (string) $request->keyword
        );

        $kelasId =
            $request->kelas_id;

        $asramaId =
            $request->asrama_id;

        $statusAkhirFilter =
            $request->status_akhir;

        $filterUtamaDipilih =
            $request->filled('kelas_id')
            ||
            $request->filled('asrama_id')
            ||
            $request->filled('status_akhir');

        if (!$filterUtamaDipilih) {
            return redirect()
                ->route(
                    'laporan-akhir-semester.index'
                )
                ->with(
                    'error',
                    'Pilih minimal satu filter Kelas, Asrama, atau Status Akhir sebelum mengekspor laporan.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Periode Akademik
        |--------------------------------------------------------------------------
        */
        $periodeAktif =
            PeriodeAkademik::query()
            ->where(
                'status',
                'Aktif'
            )
            ->first();

        $periodeId =
            $request->filled('periode_id')
            ? (int) $request->periode_id
            : null;

        $periodeDipilih =
            $periodeId !== null
            ? PeriodeAkademik::query()
            ->where(
                'id_periode',
                $periodeId
            )
            ->first()
            : $periodeAktif;

        /*
    |--------------------------------------------------------------------------
    | Periode Tidak Ditemukan
    |--------------------------------------------------------------------------
    */
        if (!$periodeDipilih) {
            return redirect()
                ->route(
                    'laporan-akhir-semester.index'
                )
                ->with(
                    'error',
                    'Periode akademik untuk laporan belum tersedia.'
                );
        }

        $semester =
            $periodeDipilih->semester;

        $tahunPelajaran =
            $periodeDipilih->tahun_pelajaran;

        $tanggalMulaiPeriode =
            $periodeDipilih->tanggal_mulai;

        $tanggalSelesaiPeriode =
            $periodeDipilih->tanggal_selesai;

        /*
    |--------------------------------------------------------------------------
    | Snapshot Periode
    |--------------------------------------------------------------------------
    */
        $snapshotPeriode =
            SnapshotPeriodeSemester::query()
            ->where(
                'periode_id',
                $periodeDipilih->id_periode
            )
            ->first();

        $menggunakanSnapshot =
            $snapshotPeriode !== null
            &&
            $snapshotPeriode
            ->detailSantri()
            ->exists();

        /*
    |--------------------------------------------------------------------------
    | Daftar Identitas Santri
    |--------------------------------------------------------------------------
    |
    | Jika Snapshot tersedia, data identitas dalam export diambil dari
    | Snapshot. Jika belum tersedia, dipakai data santri saat ini.
    |
    */
        if ($menggunakanSnapshot) {
            $dataSantri =
                SnapshotSantriSemester::query()
                ->where(
                    'snapshot_periode_id',
                    $snapshotPeriode
                        ->id_snapshot_periode
                )
                ->when(
                    $keyword !== '',
                    function ($query) use (
                        $keyword
                    ) {
                        $query->where(
                            function ($subQuery) use (
                                $keyword
                            ) {
                                $subQuery
                                    ->where(
                                        'nis',
                                        'like',
                                        "%{$keyword}%"
                                    )
                                    ->orWhere(
                                        'nama_santri',
                                        'like',
                                        "%{$keyword}%"
                                    )
                                    ->orWhere(
                                        'nama_kelas',
                                        'like',
                                        "%{$keyword}%"
                                    );
                            }
                        );
                    }
                )
                ->when(
                    $kelasId,
                    function ($query) use (
                        $kelasId
                    ) {
                        $query->where(
                            'kelas_id',
                            $kelasId
                        );
                    }
                )
                ->when(
                    $asramaId,
                    function ($query) use (
                        $asramaId
                    ) {
                        $query->where(
                            'asrama_id',
                            $asramaId
                        );
                    }
                )
                ->orderBy(
                    'nama_santri'
                )
                ->get();
        } else {
            $dataSantri =
                Santri::with([
                    'kelas',
                    'halaqah',
                    'asrama',
                    'muhafizh',
                ])
                ->where(
                    'status',
                    'Aktif'
                )
                ->when(
                    $keyword !== '',
                    function ($query) use (
                        $keyword
                    ) {
                        $query->where(
                            function ($subQuery) use (
                                $keyword
                            ) {
                                $subQuery
                                    ->where(
                                        'nis',
                                        'like',
                                        "%{$keyword}%"
                                    )
                                    ->orWhere(
                                        'nama_santri',
                                        'like',
                                        "%{$keyword}%"
                                    )
                                    ->orWhereHas(
                                        'kelas',
                                        function (
                                            $kelasQuery
                                        ) use (
                                            $keyword
                                        ) {
                                            $kelasQuery
                                                ->where(
                                                    'nama_kelas',
                                                    'like',
                                                    "%{$keyword}%"
                                                );
                                        }
                                    );
                            }
                        );
                    }
                )
                ->when(
                    $kelasId,
                    function ($query) use (
                        $kelasId
                    ) {
                        $query->where(
                            'kelas_id',
                            $kelasId
                        );
                    }
                )
                ->when(
                    $asramaId,
                    function ($query) use (
                        $asramaId
                    ) {
                        $query->where(
                            'asrama_id',
                            $asramaId
                        );
                    }
                )
                ->orderBy(
                    'nama_santri'
                )
                ->get();
        }

        /*
    |--------------------------------------------------------------------------
    | Daftar ID Santri
    |--------------------------------------------------------------------------
    */
        $santriIds =
            $dataSantri
            ->map(
                function ($item) use (
                    $menggunakanSnapshot
                ) {
                    return (int) (
                        $menggunakanSnapshot
                        ? $item->santri_id
                        : $item->id_santri
                    );
                }
            )
            ->filter()
            ->values();

        /*
    |--------------------------------------------------------------------------
    | Nilai Ujian Tahfizh Resmi
    |--------------------------------------------------------------------------
    */
        $ujianTahfizhBySantri =
            collect();

        if (
            !$menggunakanSnapshot
            &&
            $santriIds->isNotEmpty()
        ) {
            $ujianTahfizhBySantri =
                UjianTahfizhSemester::query()
                ->whereIn(
                    'santri_id',
                    $santriIds
                )
                ->where(
                    'semester',
                    $semester
                )
                ->where(
                    'tahun_pelajaran',
                    $tahunPelajaran
                )
                ->where(
                    'status_validasi',
                    'Disetujui'
                )
                ->get()
                ->keyBy(
                    'santri_id'
                );
        }

        /*
    |--------------------------------------------------------------------------
    | Nama File Export
    |--------------------------------------------------------------------------
    */
        $filename =
            'rekapitulasi-penilaian-kepesantrenan'
            . '-semester-'
            . strtolower($semester)
            . '-'
            . str_replace(
                '/',
                '-',
                $tahunPelajaran
            )
            . '.csv';

        $headers = [
            'Content-Type' =>
            'text/csv; charset=UTF-8',

            'Content-Disposition' =>
            "attachment; filename=\"{$filename}\"",

            'Cache-Control' =>
            'no-store, no-cache, must-revalidate',

            'Pragma' =>
            'no-cache',
        ];

        /*
    |--------------------------------------------------------------------------
    | Streaming File CSV
    |--------------------------------------------------------------------------
    */
        return response()->stream(
            function () use (
                $dataSantri,
                $menggunakanSnapshot,
                $ujianTahfizhBySantri,
                $tahunPelajaran,
                $tanggalMulaiPeriode,
                $tanggalSelesaiPeriode,
                $statusAkhirFilter
            ) {
                $file =
                    fopen(
                        'php://output',
                        'w'
                    );

                /*
             * UTF-8 BOM agar karakter terbaca
             * dengan benar ketika dibuka di Excel.
             */
                fwrite(
                    $file,
                    "\xEF\xBB\xBF"
                );

                /*
            |--------------------------------------------------------------------------
            | Header CSV
            |--------------------------------------------------------------------------
            */
                fputcsv(
                    $file,
                    [
                        'NIS',
                        'Nama Santri',
                        'Kelas',
                        'Grade',
                        'Asrama',
                        'Muhafizh',

                        'Status Nilai Tahfizh',
                        'Status Keikutsertaan Ujian',
                        'Jenis Pelaksanaan Ujian',
                        'Alasan Tidak Hadir',
                        'Tindak Lanjut',
                        'Keterangan Ketidakhadiran',
                        'Tanggal Ujian',
                        'Total Hafalan Juz',
                        'Materi Ujian',
                        'Nilai Hafalan',
                        'Nilai Tahsin',
                        'Nilai Akhir Tahfizh',
                        'Predikat Tahfizh',
                        'Catatan Muhafizh',
                        'Catatan Waka Tahfizh',
                        'Tanggal Disetujui',

                        'Poin Awal',
                        'Total Poin Pelanggaran',
                        'Total Poin Prestasi',
                        'Sisa Poin',

                        'Total Perizinan',
                        'Total Hari Izin',
                        'Total Sakit',
                        'Total Alpa',

                        'Status Kedisiplinan',
                    ]
                );

                /*
            |--------------------------------------------------------------------------
            | Isi CSV per Santri
            |--------------------------------------------------------------------------
            */
                foreach ($dataSantri as $item) {
                    /*
                |--------------------------------------------------------------------------
                | Normalisasi ID dan Identitas
                |--------------------------------------------------------------------------
                */
                    $santriId = (int) (
                        $menggunakanSnapshot
                        ? $item->santri_id
                        : $item->id_santri
                    );

                    $nis =
                        (string) $item->nis;

                    $namaSantri =
                        $item->nama_santri;

                    $namaKelas =
                        $menggunakanSnapshot
                        ? $item->nama_kelas
                        : (
                            $item->kelas
                            ->nama_kelas
                            ?? null
                        );

                    $gradeHalaqah =
                        $menggunakanSnapshot
                        ? $item->grade_halaqah
                        : (
                            $item->halaqah
                            ->grade_halaqah
                            ?? null
                        );

                    $namaAsrama =
                        $menggunakanSnapshot
                        ? $item->nama_asrama
                        : (
                            $item->asrama
                            ->nama_asrama
                            ?? null
                        );

                    $namaMuhafizh =
                        $menggunakanSnapshot
                        ? $item->nama_muhafizh
                        : (
                            $item->muhafizh
                            ->nama_muhafizh
                            ?? null
                        );

                    /*
                |--------------------------------------------------------------------------
                | Nilai Tahfizh
                |--------------------------------------------------------------------------
                */
                    $ujianTahfizh =
                        $menggunakanSnapshot
                        ? $this
                        ->bentukUjianTahfizhDariSnapshot(
                            $item
                        )
                        : $ujianTahfizhBySantri
                        ->get(
                            $santriId
                        );

                    $statusNilaiTahfizh =
                        $this
                        ->tentukanStatusNilaiTahfizh(
                            $ujianTahfizh
                        );

                    $tahfizhMengikuti =
                        $statusNilaiTahfizh
                        === 'Disetujui';

                    $tahfizhTidakMengikuti =
                        $statusNilaiTahfizh
                        === 'Tidak Mengikuti Ujian';

                    $tanggalUjian = (
                        $ujianTahfizh
                        &&
                        $ujianTahfizh
                        ->tanggal_ujian
                    )
                        ? Carbon::parse(
                            $ujianTahfizh
                                ->tanggal_ujian
                        )->format(
                            'd/m/Y'
                        )
                        : '';

                    $tanggalValidasi = (
                        $ujianTahfizh
                        &&
                        $ujianTahfizh
                        ->tanggal_validasi
                    )
                        ? Carbon::parse(
                            $ujianTahfizh
                                ->tanggal_validasi
                        )->format(
                            'd/m/Y H:i'
                        )
                        : '';

                    /*
                |--------------------------------------------------------------------------
                | Poin Pelanggaran
                |--------------------------------------------------------------------------
                */
                    $totalNegatif =
                        PelanggaranSantri::query()
                        ->where(
                            'santri_id',
                            $santriId
                        )
                        ->where(
                            'tahun_pelajaran',
                            $tahunPelajaran
                        )
                        ->when(
                            $tanggalMulaiPeriode
                                &&
                                $tanggalSelesaiPeriode,
                            function ($query) use (
                                $tanggalMulaiPeriode,
                                $tanggalSelesaiPeriode
                            ) {
                                $query->whereBetween(
                                    'tanggal',
                                    [
                                        $tanggalMulaiPeriode,
                                        $tanggalSelesaiPeriode,
                                    ]
                                );
                            }
                        )
                        ->sum(
                            'poin_negatif'
                        );

                    /*
                |--------------------------------------------------------------------------
                | Poin Prestasi
                |--------------------------------------------------------------------------
                */
                    $totalPositif =
                        PrestasiSantri::query()
                        ->where(
                            'santri_id',
                            $santriId
                        )
                        ->where(
                            'tahun_pelajaran',
                            $tahunPelajaran
                        )
                        ->when(
                            $tanggalMulaiPeriode
                                &&
                                $tanggalSelesaiPeriode,
                            function ($query) use (
                                $tanggalMulaiPeriode,
                                $tanggalSelesaiPeriode
                            ) {
                                $query->whereBetween(
                                    'tanggal',
                                    [
                                        $tanggalMulaiPeriode,
                                        $tanggalSelesaiPeriode,
                                    ]
                                );
                            }
                        )
                        ->sum(
                            'poin_positif'
                        );

                    $poinAwal =
                        100;

                    $sisaPoin =
                        $this->hitungSisaPoin(
                            $totalNegatif,
                            $totalPositif
                        );

                    /*
                |--------------------------------------------------------------------------
                | Perizinan
                |--------------------------------------------------------------------------
                */
                    $perizinan =
                        PerizinanSantri::query()
                        ->where(
                            'santri_id',
                            $santriId
                        )
                        ->when(
                            $tanggalMulaiPeriode
                                &&
                                $tanggalSelesaiPeriode,
                            function ($query) use (
                                $tanggalMulaiPeriode,
                                $tanggalSelesaiPeriode
                            ) {
                                $query->whereBetween(
                                    'tanggal_mulai',
                                    [
                                        $tanggalMulaiPeriode,
                                        $tanggalSelesaiPeriode,
                                    ]
                                );
                            }
                        )
                        ->get();

                    $totalIzin =
                        $perizinan->count();

                    $totalHariIzin =
                        $perizinan->sum(
                            function ($izin) {
                                $mulai =
                                    Carbon::parse(
                                        $izin
                                            ->tanggal_mulai
                                    );

                                $selesai =
                                    $izin
                                    ->tanggal_selesai
                                    ? Carbon::parse(
                                        $izin
                                            ->tanggal_selesai
                                    )
                                    : $mulai;

                                return
                                    $mulai
                                    ->diffInDays(
                                        $selesai
                                    )
                                    + 1;
                            }
                        );

                    /*
                |--------------------------------------------------------------------------
                | Absensi Sakit
                |--------------------------------------------------------------------------
                */
                    $totalSakit =
                        AbsensiTahfizh::query()
                        ->where(
                            'santri_id',
                            $santriId
                        )
                        ->where(
                            'status_absensi',
                            'Sakit'
                        )
                        ->when(
                            $tanggalMulaiPeriode
                                &&
                                $tanggalSelesaiPeriode,
                            function ($query) use (
                                $tanggalMulaiPeriode,
                                $tanggalSelesaiPeriode
                            ) {
                                $query->whereBetween(
                                    'tanggal',
                                    [
                                        $tanggalMulaiPeriode,
                                        $tanggalSelesaiPeriode,
                                    ]
                                );
                            }
                        )
                        ->count();

                    /*
                |--------------------------------------------------------------------------
                | Absensi Alpa
                |--------------------------------------------------------------------------
                */
                    $totalAlpa =
                        AbsensiTahfizh::query()
                        ->where(
                            'santri_id',
                            $santriId
                        )
                        ->where(
                            'status_absensi',
                            'Alpa'
                        )
                        ->when(
                            $tanggalMulaiPeriode
                                &&
                                $tanggalSelesaiPeriode,
                            function ($query) use (
                                $tanggalMulaiPeriode,
                                $tanggalSelesaiPeriode
                            ) {
                                $query->whereBetween(
                                    'tanggal',
                                    [
                                        $tanggalMulaiPeriode,
                                        $tanggalSelesaiPeriode,
                                    ]
                                );
                            }
                        )
                        ->count();

                    /*
                |--------------------------------------------------------------------------
                | Status Kedisiplinan
                |--------------------------------------------------------------------------
                */
                    $statusAkhir =
                        $this->getStatusAkhir(
                            $sisaPoin,
                            $totalHariIzin
                        );

                    if (
                        $statusAkhirFilter
                        &&
                        $statusAkhir
                        !==
                        $statusAkhirFilter
                    ) {
                        continue;
                    }

                    /*
                |--------------------------------------------------------------------------
                | Tulis Baris CSV
                |--------------------------------------------------------------------------
                */
                    fputcsv(
                        $file,
                        [
                            str_pad(
                                $nis,
                                7,
                                '0',
                                STR_PAD_LEFT
                            ),

                            $namaSantri,

                            $namaKelas
                                ?: '-',

                            $gradeHalaqah
                                ?: '-',

                            $namaAsrama
                                ?: '-',

                            $namaMuhafizh
                                ?: '-',

                            /*
                         * Nilai Ujian Tahfizh
                         */
                            $statusNilaiTahfizh,

                            $ujianTahfizh
                                ->status_keikutsertaan
                                ?? '',

                            $tahfizhMengikuti
                                ? (
                                    $ujianTahfizh
                                    ->jenis_pelaksanaan
                                    ?? ''
                                )
                                : '',

                            $tahfizhTidakMengikuti
                                ? (
                                    $ujianTahfizh
                                    ->alasan_tidak_hadir
                                    ?? ''
                                )
                                : '',

                            $tahfizhTidakMengikuti
                                ? (
                                    $ujianTahfizh
                                    ->tindak_lanjut
                                    ?? ''
                                )
                                : '',

                            $tahfizhTidakMengikuti
                                ? (
                                    $ujianTahfizh
                                    ->keterangan_tidak_hadir
                                    ?? ''
                                )
                                : '',

                            $tanggalUjian,

                            $tahfizhMengikuti
                                ? (int) $ujianTahfizh
                                    ->jumlah_juz_hafalan
                                : '',

                            $tahfizhMengikuti
                                ? (
                                    $ujianTahfizh
                                    ->materi_ujian
                                    ?? ''
                                )
                                : '',

                            $tahfizhMengikuti
                                ? number_format(
                                    (float) $ujianTahfizh
                                        ->nilai_hafalan,
                                    2,
                                    '.',
                                    ''
                                )
                                : '',

                            $tahfizhMengikuti
                                ? number_format(
                                    (float) $ujianTahfizh
                                        ->nilai_tahsin,
                                    2,
                                    '.',
                                    ''
                                )
                                : '',

                            $tahfizhMengikuti
                                ? number_format(
                                    (float) $ujianTahfizh
                                        ->nilai_akhir,
                                    2,
                                    '.',
                                    ''
                                )
                                : '',

                            $tahfizhMengikuti
                                ? (
                                    $ujianTahfizh
                                    ->predikat
                                    ?? ''
                                )
                                : '',

                            $ujianTahfizh
                                ? (
                                    $ujianTahfizh
                                    ->catatan_muhafizh
                                    ?? ''
                                )
                                : '',

                            $ujianTahfizh
                                ? (
                                    $ujianTahfizh
                                    ->catatan_waka
                                    ?? ''
                                )
                                : '',

                            $tanggalValidasi,

                            /*
                         * Kedisiplinan
                         */
                            $poinAwal,
                            $totalNegatif,
                            $totalPositif,
                            $sisaPoin,

                            /*
                         * Perizinan dan Absensi
                         */
                            $totalIzin,
                            $totalHariIzin,
                            $totalSakit,
                            $totalAlpa,

                            $statusAkhir,
                        ]
                    );
                }

                fclose($file);
            },
            200,
            $headers
        );
    }

    private function getStatusAkhir($sisaPoin, $totalHariIzin)
    {
        if ($sisaPoin <= 59) {
            return 'Perlu Pembinaan Khusus';
        }

        if ($sisaPoin <= 79) {
            return 'Perlu Perhatian';
        }

        if ($totalHariIzin >= 14) {
            return 'Sering Izin';
        }

        return 'Baik';
    }
}
