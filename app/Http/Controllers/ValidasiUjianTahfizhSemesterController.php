<?php

namespace App\Http\Controllers;

use App\Models\PeriodeAkademik;
use App\Models\Santri;
use App\Models\UjianTahfizhSemester;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ValidasiUjianTahfizhSemesterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Akses Khusus Waka Tahfizh
    |--------------------------------------------------------------------------
    */
    private function pastikanWakaTahfizh(): void
    {
        $role = strtolower(
            Auth::user()->role ?? ''
        );

        if ($role !== 'waka_tahfizh') {
            abort(
                403,
                'Hanya Waka Tahfizh yang dapat mengakses Pengesahan Hasil Ujian Tahfizh Semester.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Pemeriksaan Kelengkapan Data untuk Persetujuan
    |--------------------------------------------------------------------------
    */
    private function dataSiapDisetujui(
        UjianTahfizhSemester $ujian
    ): bool {
        if ($ujian->mengikutiUjian()) {
            return
                in_array(
                    $ujian->jenis_pelaksanaan,
                    [
                        UjianTahfizhSemester::JENIS_REGULER,
                        UjianTahfizhSemester::JENIS_SUSULAN,
                    ],
                    true
                )
                &&
                $ujian->tanggal_ujian !== null
                &&
                $ujian->jumlah_juz_hafalan !== null
                &&
                (float) $ujian->jumlah_juz_hafalan >= 0
                &&
                (float) $ujian->jumlah_juz_hafalan <= 30
                &&
                trim(
                    (string) $ujian->materi_ujian
                ) !== ''
                &&
                $ujian->nilai_hafalan !== null
                &&
                (int) $ujian->nilai_hafalan >= 0
                &&
                (int) $ujian->nilai_hafalan <= 100
                &&
                $ujian->nilai_tahsin !== null
                &&
                (int) $ujian->nilai_tahsin >= 0
                &&
                (int) $ujian->nilai_tahsin <= 100
                &&
                $ujian->nilai_akhir !== null
                &&
                trim(
                    (string) $ujian->predikat
                ) !== '';
        }

        if (!$ujian->tidakHadir()) {
            return false;
        }

        if (
            !in_array(
                $ujian->alasan_tidak_hadir,
                UjianTahfizhSemester::ALASAN_TIDAK_HADIR,
                true
            )
        ) {
            return false;
        }

        /*
         * Santri yang masih dijadwalkan ujian susulan
         * belum boleh masuk persetujuan final.
         */
        if ($ujian->menungguUjianSusulan()) {
            return false;
        }

        return
            $ujian->tidakMendapatkanSusulan();
    }

    /*
    |--------------------------------------------------------------------------
    | Bentuk Ringkasan Satu Pengajuan Muhafizh
    |--------------------------------------------------------------------------
    */
    private function bentukRingkasanPengajuan(
        Collection $items
    ): object {
        $itemPertama =
            $items->first();

        $pesertaDenganNilai =
            $items
            ->filter(
                function ($item) {
                    return
                        $item->mengikutiUjian()
                        &&
                        $item->nilai_akhir !== null;
                }
            );

        $jumlahMengikuti =
            $items
            ->filter(
                fn($item) =>
                $item->mengikutiUjian()
            )
            ->count();

        $jumlahMenungguSusulan =
            $items
            ->filter(
                fn($item) =>
                $item->menungguUjianSusulan()
            )
            ->count();

        $jumlahBelumLayak =
            $items
            ->filter(
                fn($item) =>
                $item->belumLayakUjian()
            )
            ->count();

        $jumlahTanpaSusulan =
            $items
            ->filter(
                fn($item) =>
                $item->tidakMendapatkanSusulan()
                    &&
                    !$item->belumLayakUjian()
            )
            ->count();

        $jumlahTidakHadirSusulan =
            $items
            ->filter(
                fn($item) =>
                $item->tidakHadir()
                    &&
                    $item->jenis_pelaksanaan
                    === UjianTahfizhSemester::JENIS_SUSULAN
                    &&
                    $item->tidakMendapatkanSusulan()
            )
            ->count();

        $jumlahDataTidakLengkap =
            $items
            ->filter(
                fn($item) =>
                !$this->dataSiapDisetujui(
                    $item
                )
                    &&
                    !$item->menungguUjianSusulan()
            )
            ->count();

        $semuaDisetujui =
            $items->every(
                fn($item) =>
                $item->status_validasi
                    === 'Disetujui'
            );

        $semuaMenunggu =
            $items->every(
                fn($item) =>
                $item->status_validasi
                    === 'Menunggu Validasi'
            );

        $statusKelompok =
            $semuaDisetujui
            ? 'Disetujui'
            : (
                $semuaMenunggu
                ? 'Menunggu Validasi'
                : 'Status Campuran'
            );

        $siapDisetujui =
            $statusKelompok === 'Menunggu Validasi'
            &&
            $jumlahMenungguSusulan === 0
            &&
            $jumlahDataTidakLengkap === 0
            &&
            $items->isNotEmpty();

        return (object) [
            'muhafizh_id' =>
            $itemPertama->muhafizh_id,

            'muhafizh' =>
            $itemPertama->muhafizh,

            'jumlah_santri' =>
            $items->count(),

            'jumlah_mengikuti' =>
            $jumlahMengikuti,

            'jumlah_menunggu_susulan' =>
            $jumlahMenungguSusulan,

            'jumlah_tanpa_susulan' =>
            $jumlahTanpaSusulan,

            'jumlah_belum_layak' =>
            $jumlahBelumLayak,

            'jumlah_tidak_hadir_susulan' =>
            $jumlahTidakHadirSusulan,

            'jumlah_data_tidak_lengkap' =>
            $jumlahDataTidakLengkap,

            'nilai_rata_rata' =>
            $pesertaDenganNilai->isNotEmpty()
                ? $pesertaDenganNilai
                ->avg('nilai_akhir')
                : null,

            'tanggal_pengajuan' =>
            $items->max(
                'tanggal_pengajuan'
            ),

            'tanggal_validasi' =>
            $items->max(
                'tanggal_validasi'
            ),

            'status_validasi' =>
            $statusKelompok,

            'siap_disetujui' =>
            $siapDisetujui,

            'hasil_ujian' =>
            $items
                ->sortBy(
                    function ($item) {
                        $namaKelas =
                            $item->santri
                            ->kelas
                            ->nama_kelas
                            ?? '';

                        $namaSantri =
                            $item->santri
                            ->nama_santri
                            ?? '';

                        return
                            $namaKelas
                            . '|'
                            . $namaSantri;
                    }
                )
                ->values(),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Daftar Pengajuan per Muhafizh
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $this->pastikanWakaTahfizh();

        $keyword = trim(
            (string) $request->get(
                'keyword',
                ''
            )
        );

        $status =
            (string) $request->get(
                'status',
                'Menunggu Validasi'
            );

        $statusTersedia = [
            'Semua',
            'Menunggu Validasi',
            'Disetujui',
        ];

        if (
            !in_array(
                $status,
                $statusTersedia,
                true
            )
        ) {
            $status =
                'Menunggu Validasi';
        }

        $periodeAktif =
            PeriodeAkademik::query()
            ->where(
                'status',
                'Aktif'
            )
            ->first();

        $semester =
            $periodeAktif->semester
            ?? '-';

        $tahunPelajaran =
            $periodeAktif
            ->tahun_pelajaran
            ?? '-';

        if (!$periodeAktif) {
            return view(
                'ujian-tahfizh-semester.validasi',
                [
                    'pengajuan' =>
                    collect(),

                    'keyword' =>
                    $keyword,

                    'status' =>
                    $status,

                    'periodeAktif' =>
                    null,

                    'semester' =>
                    '-',

                    'tahunPelajaran' =>
                    '-',

                    'totalMenunggu' =>
                    0,

                    'totalDisetujui' =>
                    0,
                ]
            );
        }

        /*
         * Ambil seluruh pengajuan periode aktif terlebih dahulu.
         * Filter status diterapkan setelah data dikelompokkan agar satu
         * pengajuan Muhafizh tidak terpotong apabila terjadi status campuran.
         */
        $hasilUjian =
            UjianTahfizhSemester::query()
            ->with([
                'muhafizh',
                'santri.kelas',
                'santri.halaqah',
            ])
            ->where(
                'semester',
                $periodeAktif->semester
            )
            ->where(
                'tahun_pelajaran',
                $periodeAktif
                    ->tahun_pelajaran
            )
            ->whereIn(
                'status_validasi',
                [
                    'Menunggu Validasi',
                    'Disetujui',
                ]
            )
            ->when(
                $keyword !== '',
                function ($query) use (
                    $keyword
                ) {
                    $query->whereHas(
                        'muhafizh',
                        function (
                            $muhafizhQuery
                        ) use (
                            $keyword
                        ) {
                            $muhafizhQuery
                                ->where(
                                    'nama_muhafizh',
                                    'like',
                                    "%{$keyword}%"
                                );
                        }
                    );
                }
            )
            ->orderByDesc(
                'tanggal_pengajuan'
            )
            ->orderBy(
                'muhafizh_id'
            )
            ->get();

        $seluruhPengajuan =
            $hasilUjian
            ->groupBy(
                'muhafizh_id'
            )
            ->map(
                fn($items) =>
                $this
                    ->bentukRingkasanPengajuan(
                        $items
                    )
            )
            ->sortByDesc(
                'tanggal_pengajuan'
            )
            ->values();

        $totalMenunggu =
            $seluruhPengajuan
            ->where(
                'status_validasi',
                'Menunggu Validasi'
            )
            ->count();

        $totalDisetujui =
            $seluruhPengajuan
            ->where(
                'status_validasi',
                'Disetujui'
            )
            ->count();

        $pengajuan =
            $status === 'Semua'
            ? $seluruhPengajuan
            : $seluruhPengajuan
            ->where(
                'status_validasi',
                $status
            )
            ->values();

        return view(
            'ujian-tahfizh-semester.validasi',
            compact(
                'pengajuan',
                'keyword',
                'status',
                'periodeAktif',
                'semester',
                'tahunPelajaran',
                'totalMenunggu',
                'totalDisetujui',
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Setujui Seluruh Hasil dari Satu Muhafizh
    |--------------------------------------------------------------------------
    */
    public function setujuiSemua(
        Request $request,
        int $muhafizhId
    ) {
        $this->pastikanWakaTahfizh();

        $user =
            Auth::user();

        $periodeAktif =
            PeriodeAkademik::query()
            ->where(
                'status',
                'Aktif'
            )
            ->first();

        if (!$periodeAktif) {
            throw ValidationException::withMessages([
                'periode' =>
                'Periode akademik aktif belum tersedia.',
            ]);
        }

        $data =
            $request->validate(
                [
                    'catatan_waka' => [
                        'nullable',
                        'string',
                        'max:1000',
                    ],
                ],
                [
                    'catatan_waka.string' =>
                    'Catatan Waka harus berupa teks.',

                    'catatan_waka.max' =>
                    'Catatan Waka maksimal 1000 karakter.',
                ]
            );

        DB::transaction(
            function () use (
                $muhafizhId,
                $periodeAktif,
                $data,
                $user
            ) {
                $santriAktifIds =
                    Santri::query()
                    ->where(
                        'muhafizh_id',
                        $muhafizhId
                    )
                    ->where(
                        'status',
                        'Aktif'
                    )
                    ->pluck(
                        'id_santri'
                    )
                    ->map(
                        fn($id) =>
                        (int) $id
                    )
                    ->sort()
                    ->values();

                if ($santriAktifIds->isEmpty()) {
                    throw ValidationException::withMessages([
                        'pengajuan' =>
                        'Muhafizh tidak memiliki santri binaan aktif.',
                    ]);
                }

                $hasilUjian =
                    UjianTahfizhSemester::query()
                    ->where(
                        'muhafizh_id',
                        $muhafizhId
                    )
                    ->where(
                        'semester',
                        $periodeAktif->semester
                    )
                    ->where(
                        'tahun_pelajaran',
                        $periodeAktif
                            ->tahun_pelajaran
                    )
                    ->whereIn(
                        'santri_id',
                        $santriAktifIds
                    )
                    ->lockForUpdate()
                    ->get();

                if ($hasilUjian->isEmpty()) {
                    throw ValidationException::withMessages([
                        'pengajuan' =>
                        'Pengajuan Ujian Tahfizh Semester tidak ditemukan.',
                    ]);
                }

                if (
                    $hasilUjian->count()
                    !==
                    $santriAktifIds->count()
                ) {
                    throw ValidationException::withMessages([
                        'pengajuan' =>
                        'Jumlah data ujian tidak sesuai dengan jumlah santri binaan aktif. Persetujuan dibatalkan.',
                    ]);
                }

                $hasilSantriIds =
                    $hasilUjian
                    ->pluck(
                        'santri_id'
                    )
                    ->map(
                        fn($id) =>
                        (int) $id
                    )
                    ->sort()
                    ->values();

                if (
                    $hasilSantriIds->all()
                    !==
                    $santriAktifIds->all()
                ) {
                    throw ValidationException::withMessages([
                        'pengajuan' =>
                        'Daftar santri pada pengajuan tidak sesuai dengan daftar santri binaan aktif.',
                    ]);
                }

                $adaStatusTidakSesuai =
                    $hasilUjian
                    ->contains(
                        fn($item) =>
                        $item->status_validasi
                            !== 'Menunggu Validasi'
                    );

                if ($adaStatusTidakSesuai) {
                    throw ValidationException::withMessages([
                        'pengajuan' =>
                        'Seluruh data harus berada pada tahap Menunggu Pengesahan sebelum dapat disahkan.',
                    ]);
                }

                $jumlahMenungguSusulan =
                    $hasilUjian
                    ->filter(
                        fn($item) =>
                        $item
                            ->menungguUjianSusulan()
                    )
                    ->count();

                if ($jumlahMenungguSusulan > 0) {
                    throw ValidationException::withMessages([
                        'pengajuan' =>
                        'Hasil belum dapat disahkan karena masih ada '
                            . $jumlahMenungguSusulan
                            . ' santri yang menunggu Ujian Tahfizh Semester susulan.',
                    ]);
                }

                $dataTidakLengkap =
                    $hasilUjian
                    ->filter(
                        fn($item) =>
                        !$this
                            ->dataSiapDisetujui(
                                $item
                            )
                    );

                if ($dataTidakLengkap->isNotEmpty()) {
                    throw ValidationException::withMessages([
                        'pengajuan' =>
                        'Terdapat data ujian atau keterangan ketidakhadiran yang belum lengkap sehingga hasil belum dapat disahkan.',
                    ]);
                }

                $adaTanggalPengajuanKosong =
                    $hasilUjian
                    ->contains(
                        fn($item) =>
                        $item
                            ->tanggal_pengajuan
                            === null
                    );

                if ($adaTanggalPengajuanKosong) {
                    throw ValidationException::withMessages([
                        'pengajuan' =>
                        'Terdapat data yang belum memiliki tanggal pengajuan.',
                    ]);
                }

                $jumlahWaktuPengajuan =
                    $hasilUjian
                    ->pluck(
                        'tanggal_pengajuan'
                    )
                    ->map(
                        fn($tanggal) =>
                        (string) $tanggal
                    )
                    ->unique()
                    ->count();

                if ($jumlahWaktuPengajuan !== 1) {
                    throw ValidationException::withMessages([
                        'pengajuan' =>
                        'Data tidak berasal dari satu pengajuan kolektif yang sama.',
                    ]);
                }

                $tanggalValidasi =
                    now();

                foreach ($hasilUjian as $item) {
                    $payload = [
                        'status_validasi' =>
                        'Disetujui',

                        'tanggal_validasi' =>
                        $tanggalValidasi,

                        'validated_by' =>
                        $user->id,

                        'catatan_waka' =>
                        $data['catatan_waka']
                            ?? null,
                    ];

                    if ($item->mengikutiUjian()) {
                        $nilaiAkhir =
                            UjianTahfizhSemester
                            ::hitungNilaiAkhir(
                                (int) $item
                                    ->nilai_hafalan,

                                (int) $item
                                    ->nilai_tahsin
                            );

                        $payload['nilai_akhir'] =
                            $nilaiAkhir;

                        $payload['predikat'] =
                            UjianTahfizhSemester
                            ::tentukanPredikat(
                                $nilaiAkhir
                            );
                    } else {
                        $payload['nilai_hafalan'] =
                            null;

                        $payload['nilai_tahsin'] =
                            null;

                        $payload['nilai_akhir'] =
                            null;

                        $payload['predikat'] =
                            null;
                    }

                    $item->update(
                        $payload
                    );
                }
            }
        );

        return redirect()
            ->route(
                'validasi-ujian-tahfizh-semester.index',
                [
                    'status' =>
                    'Disetujui',
                ]
            )
            ->with(
                'success',
                'Seluruh hasil Ujian Tahfizh Semester berhasil disahkan.'
            );
    }
}
