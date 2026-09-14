<?php

namespace App\Http\Controllers;

use App\Models\PeriodeAkademik;
use App\Models\Santri;
use App\Models\UjianKenaikanJuz;
use App\Models\UjianTahfizhSemester;
use App\Services\HafalanTahfizhSemesterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;


class UjianTahfizhSemesterController extends Controller
{
    private HafalanTahfizhSemesterService
        $hafalanTahfizhSemesterService;

    public function __construct(
        HafalanTahfizhSemesterService
        $hafalanTahfizhSemesterService
    ) {
        $this->hafalanTahfizhSemesterService =
            $hafalanTahfizhSemesterService;
    }

    /*
    |--------------------------------------------------------------------------
    | Akses Khusus Muhafizh
    |--------------------------------------------------------------------------
    */
    private function pastikanMuhafizh(): void
    {
        $user = Auth::user();

        $role = strtolower(
            $user->role ?? ''
        );

        if ($role !== 'muhafizh') {
            abort(
                403,
                'Hanya Muhafizh yang dapat mengakses Ujian Tahfizh Semester.'
            );
        }

        if (!$user->muhafizh) {
            abort(
                403,
                'Akun ini belum terhubung dengan data Muhafizh.'
            );
        }
    }

    /*
|--------------------------------------------------------------------------
| Pemeriksaan Kelengkapan Data Ujian
|--------------------------------------------------------------------------
*/
    private function dataUjianLengkap(
        UjianTahfizhSemester $ujian
    ): bool {
        /*
    |--------------------------------------------------------------------------
    | Santri Mengikuti Ujian
    |--------------------------------------------------------------------------
    */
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
                trim(
                    (string) $ujian->materi_ujian
                ) !== ''
                &&
                $ujian->nilai_hafalan !== null
                &&
                $ujian->nilai_tahsin !== null
                &&
                $ujian->nilai_akhir !== null
                &&
                trim(
                    (string) $ujian->predikat
                ) !== '';
        }

        /*
    |--------------------------------------------------------------------------
    | Santri Tidak Hadir
    |--------------------------------------------------------------------------
    */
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
     * Dijadwalkan susulan harus mempunyai
     * tanggal rencana ujian susulan.
     */
        if ($ujian->menungguUjianSusulan()) {
            return
                $ujian->tanggal_ujian_susulan
                !== null;
        }

        /*
     * Tidak mendapatkan susulan merupakan
     * keputusan akhir tanpa nilai.
     */
        return
            $ujian->tidakMendapatkanSusulan();
    }

    /*
    |--------------------------------------------------------------------------
    | Pemeriksaan Proses Ujian Susulan
    |--------------------------------------------------------------------------
    |
    | Record dianggap sedang menjalani ujian susulan apabila sebelumnya
    | berstatus Tidak Hadir, dijadwalkan susulan, dan Draft kolektif sudah
    | dikunci oleh Muhafizh.
    |
    | Pada tahap ini Muhafizh tetap harus memilih apakah santri mengikuti
    | ujian susulan atau kembali tidak hadir.
    |
    */
    private function sedangMemprosesUjianSusulan(
        ?UjianTahfizhSemester $ujian
    ): bool {
        if (!$ujian) {
            return false;
        }

        return
            $ujian->status_validasi
            === 'Draft Terkunci'
            &&
            $ujian->menungguUjianSusulan();
    }

    private function mengikutiUjianSusulan(
        ?UjianTahfizhSemester $ujian,
        array $data
    ): bool {
        return
            $this->sedangMemprosesUjianSusulan(
                $ujian
            )
            &&
            (
                $data['status_keikutsertaan']
                ?? null
            )
            ===
            UjianTahfizhSemester::STATUS_MENGIKUTI;
    }

    private function tidakHadirPadaUjianSusulan(
        ?UjianTahfizhSemester $ujian,
        array $data
    ): bool {
        return
            $this->sedangMemprosesUjianSusulan(
                $ujian
            )
            &&
            (
                $data['status_keikutsertaan']
                ?? null
            )
            ===
            UjianTahfizhSemester::STATUS_TIDAK_HADIR;
    }

    /*
|--------------------------------------------------------------------------
| Halaman Daftar Ujian Tahfizh Semester
|--------------------------------------------------------------------------
*/
    public function index(Request $request)
    {
        $this->pastikanMuhafizh();

        $user =
            Auth::user();

        $muhafizh =
            $user->muhafizh;

        $keyword =
            trim(
                (string) $request->get(
                    'keyword',
                    ''
                )
            );

        /*
    |--------------------------------------------------------------------------
    | Periode Akademik Aktif
    |--------------------------------------------------------------------------
    */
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

        /*
    |--------------------------------------------------------------------------
    | Seluruh Santri Aktif Binaan
    |--------------------------------------------------------------------------
    |
    | Tidak dipengaruhi pencarian karena digunakan
    | untuk menghitung kesiapan pengajuan kolektif.
    |
    */
        $semuaSantriAktif =
            Santri::query()
            ->where(
                'muhafizh_id',
                $muhafizh->id_muhafizh
            )
            ->where(
                'status',
                'Aktif'
            )
            ->orderBy(
                'id_santri'
            )
            ->get();

        $semuaSantriIds =
            $semuaSantriAktif
            ->pluck(
                'id_santri'
            );

        /*
    |--------------------------------------------------------------------------
    | Daftar Santri untuk Tabel
    |--------------------------------------------------------------------------
    */
        $santri =
            Santri::with([
                'kelas',
                'halaqah',
            ])
            ->where(
                'muhafizh_id',
                $muhafizh->id_muhafizh
            )
            ->where(
                'status',
                'Aktif'
            )
            ->when(
                $keyword !== '',
                function (
                    $query
                ) use (
                    $keyword
                ) {
                    $query->where(
                        function (
                            $subQuery
                        ) use (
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
                                );
                        }
                    );
                }
            )
            ->orderBy(
                'nama_santri'
            )
            ->get();

        /*
    |--------------------------------------------------------------------------
    | Total Hafalan dan Materi Ujian Otomatis
    |--------------------------------------------------------------------------
    |
    | Perhitungan seluruh santri digunakan untuk menentukan kelayakan
    | mengikuti Ujian Tahfizh Semester dan kesiapan proses kolektif.
    |
    */
        $juzLulusTertinggiBySantri =
            collect();

        if ($semuaSantriIds->isNotEmpty()) {
            $juzLulusTertinggiBySantri =
                UjianKenaikanJuz::query()
                ->whereIn(
                    'santri_id',
                    $semuaSantriIds
                )
                ->where(
                    'status_ujian',
                    'Lulus'
                )
                ->selectRaw(
                    'santri_id, MAX(juz_diuji) AS juz_lulus_tertinggi'
                )
                ->groupBy(
                    'santri_id'
                )
                ->pluck(
                    'juz_lulus_tertinggi',
                    'santri_id'
                );
        }

        $hafalanOtomatisSemuaBySantri =
            $semuaSantriAktif
            ->mapWithKeys(
                function (Santri $item) use (
                    $juzLulusTertinggiBySantri
                ) {
                    $juzLulusTertinggi =
                        $juzLulusTertinggiBySantri
                        ->has(
                            $item->id_santri
                        )
                        ? (int) $juzLulusTertinggiBySantri
                            ->get(
                                $item->id_santri
                            )
                        : null;

                    return [
                        $item->id_santri =>
                        $this
                            ->hafalanTahfizhSemesterService
                            ->hitung(
                                $item,
                                $juzLulusTertinggi
                            ),
                    ];
                }
            );

        $hafalanOtomatisBySantri =
            $santri
            ->mapWithKeys(
                function (Santri $item) use (
                    $hafalanOtomatisSemuaBySantri
                ) {
                    return [
                        $item->id_santri =>
                        $hafalanOtomatisSemuaBySantri
                            ->get(
                                $item->id_santri
                            ),
                    ];
                }
            );

        $santriBelumLayakIds =
            $hafalanOtomatisSemuaBySantri
            ->filter(
                fn($ringkasan) =>
                (int) (
                    $ringkasan['total_juz']
                    ?? 0
                ) <= 0
            )
            ->keys()
            ->map(
                fn($id) =>
                (int) $id
            )
            ->values();

        $santriLayakIds =
            $semuaSantriIds
            ->map(
                fn($id) =>
                (int) $id
            )
            ->reject(
                fn($id) =>
                $santriBelumLayakIds
                    ->contains($id)
            )
            ->values();

        /*
    |--------------------------------------------------------------------------
    | Semua Data Ujian Semester Aktif
    |--------------------------------------------------------------------------
    */
        $ujianSemester =
            collect();

        if (
            $periodeAktif
            &&
            $semuaSantriIds->isNotEmpty()
        ) {
            $ujianSemester =
                UjianTahfizhSemester::query()
                ->where(
                    'muhafizh_id',
                    $muhafizh->id_muhafizh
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
                    $semuaSantriIds
                )
                ->get();
        }

        $ujianBySantri =
            $ujianSemester
            ->keyBy(
                'santri_id'
            );

        /*
    |--------------------------------------------------------------------------
    | Ringkasan Status Validasi
    |--------------------------------------------------------------------------
    */
        $totalSantri =
            $semuaSantriIds->count();

        $totalSantriLayak =
            $santriLayakIds->count();

        $totalBelumLayak =
            $santriBelumLayakIds->count();

        $ujianSantriLayak =
            $ujianSemester
            ->filter(
                fn($item) =>
                $santriLayakIds
                    ->contains(
                        (int) $item->santri_id
                    )
            );

        $totalBelumDibuat =
            max(
                $totalSantriLayak
                    -
                    $ujianSantriLayak->count(),
                0
            );

        $totalDraft =
            $ujianSemester
            ->where(
                'status_validasi',
                'Draft'
            )
            ->count();

        $totalDraftLayak =
            $ujianSantriLayak
            ->where(
                'status_validasi',
                'Draft'
            )
            ->count();

        $totalDraftTerkunci =
            $ujianSemester
            ->where(
                'status_validasi',
                'Draft Terkunci'
            )
            ->count();

        $totalMenunggu =
            $ujianSemester
            ->where(
                'status_validasi',
                'Menunggu Validasi'
            )
            ->count();

        $totalDisetujui =
            $ujianSemester
            ->where(
                'status_validasi',
                'Disetujui'
            )
            ->count();

        /*
    |--------------------------------------------------------------------------
    | Ringkasan Pelaksanaan Ujian
    |--------------------------------------------------------------------------
    */
        $totalMengikuti =
            $ujianSemester
            ->where(
                'status_keikutsertaan',
                UjianTahfizhSemester::STATUS_MENGIKUTI
            )
            ->count();

        $totalMenungguSusulan =
            $ujianSemester
            ->filter(
                fn($item) =>
                $item
                    ->menungguUjianSusulan()
            )
            ->count();

        $totalTanpaSusulan =
            $ujianSemester
            ->filter(
                fn($item) =>
                $item
                    ->tidakMendapatkanSusulan()
                    &&
                    !$item
                        ->belumLayakUjian()
            )
            ->count();

        /*
    |--------------------------------------------------------------------------
    | Data Belum Lengkap
    |--------------------------------------------------------------------------
    |
    | Santri tanpa Juz tuntas tidak memerlukan input manual. Sistem akan
    | membentuk status Belum Layak Ujian ketika Draft diselesaikan.
    |
    */
        $totalDataTidakLengkap =
            $totalBelumDibuat
            +
            $ujianSantriLayak
            ->filter(
                fn($item) =>
                !$this
                    ->dataUjianLengkap(
                        $item
                    )
            )
            ->count();

        /*
    |--------------------------------------------------------------------------
    | Tahapan Kolektif Hasil Ujian
    |--------------------------------------------------------------------------
    */
        $siapSelesaikanDraft =
            $periodeAktif !== null
            &&
            $totalSantri > 0
            &&
            $ujianSantriLayak->count()
            === $totalSantriLayak
            &&
            $totalDraftLayak
            === $totalSantriLayak
            &&
            $totalDraftTerkunci === 0
            &&
            $totalMenunggu === 0
            &&
            $totalDisetujui === 0
            &&
            $totalDataTidakLengkap === 0;

        $draftSudahDiselesaikan =
            $totalSantri > 0
            &&
            $ujianSemester->count()
            === $totalSantri
            &&
            $totalDraftTerkunci
            === $totalSantri;

        $siapKirimWaka =
            $periodeAktif !== null
            &&
            $draftSudahDiselesaikan
            &&
            $totalMenungguSusulan === 0
            &&
            $totalDataTidakLengkap === 0;

        $semuaMenunggu =
            $totalSantri > 0
            &&
            $totalMenunggu
            === $totalSantri;

        $semuaDisetujui =
            $totalSantri > 0
            &&
            $totalDisetujui
            === $totalSantri;

        return view(
            'ujian-tahfizh-semester.index',
            compact(
                'santri',
                'ujianBySantri',
                'hafalanOtomatisBySantri',

                'muhafizh',
                'keyword',

                'periodeAktif',
                'semester',
                'tahunPelajaran',

                'totalSantri',
                'totalSantriLayak',
                'totalBelumLayak',
                'totalBelumDibuat',
                'totalDraft',
                'totalDraftTerkunci',
                'totalMenunggu',
                'totalDisetujui',

                'totalMengikuti',
                'totalMenungguSusulan',
                'totalTanpaSusulan',
                'totalDataTidakLengkap',

                'siapSelesaikanDraft',
                'draftSudahDiselesaikan',
                'siapKirimWaka',
                'semuaMenunggu',
                'semuaDisetujui',
            )
        );
    }

    /*
|--------------------------------------------------------------------------
| Simpan atau Perbarui Draft Ujian Tahfizh Semester
|--------------------------------------------------------------------------
*/
    public function simpanDraft(Request $request)
    {
        $this->pastikanMuhafizh();

        $user =
            Auth::user();

        $muhafizh =
            $user->muhafizh;

        /*
    |--------------------------------------------------------------------------
    | Pastikan Periode Akademik Aktif
    |--------------------------------------------------------------------------
    */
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

        /*
    |--------------------------------------------------------------------------
    | Periksa Apakah Santri Sedang Menjalani Ujian Susulan
    |--------------------------------------------------------------------------
    |
    | Pemeriksaan awal ini hanya digunakan untuk membentuk validasi form.
    | Pemeriksaan yang mengunci data tetap dilakukan kembali di transaksi.
    |
    */
        $santriIdRequest =
            (int) $request->input(
                'santri_id',
                0
            );

        $ujianSebelumnya =
            null;

        if ($santriIdRequest > 0) {
            $ujianSebelumnya =
                UjianTahfizhSemester::query()
                ->where(
                    'santri_id',
                    $santriIdRequest
                )
                ->where(
                    'muhafizh_id',
                    $muhafizh->id_muhafizh
                )
                ->where(
                    'semester',
                    $periodeAktif->semester
                )
                ->where(
                    'tahun_pelajaran',
                    $periodeAktif->tahun_pelajaran
                )
                ->first();
        }

        $sedangMemprosesSusulan =
            $this->sedangMemprosesUjianSusulan(
                $ujianSebelumnya
            );

        /*
    |--------------------------------------------------------------------------
    | Nilai Kondisional Form
    |--------------------------------------------------------------------------
    */
        $statusKeikutsertaan =
            $request->input(
                'status_keikutsertaan'
            );

        $mengikutiUjian =
            $statusKeikutsertaan ===
            UjianTahfizhSemester::STATUS_MENGIKUTI;

        $tidakHadir =
            $statusKeikutsertaan ===
            UjianTahfizhSemester::STATUS_TIDAK_HADIR;

        /*
         * Ketika santri kembali tidak hadir pada jadwal susulan,
         * sistem otomatis menutup kesempatan susulan berikutnya.
         * Nilai dari browser tidak dipercaya.
         */
        if (
            $sedangMemprosesSusulan
            &&
            $tidakHadir
        ) {
            $request->merge([
                'tindak_lanjut' =>
                UjianTahfizhSemester::TINDAK_LANJUT_TANPA_SUSULAN,
            ]);
        }

        $dijadwalkanSusulan =
            !$sedangMemprosesSusulan
            &&
            $tidakHadir
            &&
            $request->input(
                'tindak_lanjut'
            ) ===
            UjianTahfizhSemester::TINDAK_LANJUT_SUSULAN;

        $alasanLainnya =
            $tidakHadir
            &&
            $request->input(
                'alasan_tidak_hadir'
            ) === 'Lainnya';

        /*
    |--------------------------------------------------------------------------
    | Validasi Form
    |--------------------------------------------------------------------------
    */
        $data =
            $request->validate(
                [
                    'santri_id' => [
                        'required',
                        'integer',
                        'exists:santri,id_santri',
                    ],

                    'status_keikutsertaan' => [
                        'required',
                        Rule::in([
                            UjianTahfizhSemester::STATUS_MENGIKUTI,
                            UjianTahfizhSemester::STATUS_TIDAK_HADIR,
                        ]),
                    ],

                    /*
                |--------------------------------------------------------------------------
                | Data Ujian
                |--------------------------------------------------------------------------
                |
                | Seluruh bagian ini hanya wajib ketika statusnya
                | Mengikuti Ujian.
                |
                */
                    'tanggal_ujian' => [
                        Rule::requiredIf(
                            $mengikutiUjian
                        ),
                        'nullable',
                        'date',
                        'before_or_equal:today',
                    ],

                    'nilai_hafalan' => [
                        Rule::requiredIf(
                            $mengikutiUjian
                        ),
                        'nullable',
                        'integer',
                        'between:0,100',
                    ],

                    'nilai_tahsin' => [
                        Rule::requiredIf(
                            $mengikutiUjian
                        ),
                        'nullable',
                        'integer',
                        'between:0,100',
                    ],

                    /*
                |--------------------------------------------------------------------------
                | Data Ketidakhadiran
                |--------------------------------------------------------------------------
                |
                | Alasan dan tindak lanjut wajib ketika santri tidak hadir.
                |
                */
                    'alasan_tidak_hadir' => [
                        Rule::requiredIf(
                            $tidakHadir
                        ),
                        'nullable',
                        Rule::in(
                            UjianTahfizhSemester::ALASAN_TIDAK_HADIR
                        ),
                    ],

                    'tindak_lanjut' => [
                        Rule::requiredIf(
                            $tidakHadir
                        ),
                        'nullable',
                        Rule::in([
                            UjianTahfizhSemester::TINDAK_LANJUT_SUSULAN,
                            UjianTahfizhSemester::TINDAK_LANJUT_TANPA_SUSULAN,
                        ]),
                    ],

                    /*
                 * Tanggal susulan hanya wajib apabila tindak lanjutnya
                 * Dijadwalkan Ujian Susulan.
                 */
                    'tanggal_ujian_susulan' => [
                        Rule::requiredIf(
                            $dijadwalkanSusulan
                        ),
                        'nullable',
                        'date',
                        'after_or_equal:today',
                    ],

                    /*
                 * Keterangan wajib ketika alasan yang dipilih adalah Lainnya.
                 */
                    'keterangan_tidak_hadir' => [
                        Rule::requiredIf(
                            $alasanLainnya
                        ),
                        'nullable',
                        'string',
                        'max:1000',
                    ],

                    'catatan_muhafizh' => [
                        'nullable',
                        'string',
                        'max:1000',
                    ],
                ],
                [
                    /*
                |--------------------------------------------------------------------------
                | Santri
                |--------------------------------------------------------------------------
                */
                    'santri_id.required' =>
                    'Santri wajib dipilih.',

                    'santri_id.exists' =>
                    'Data santri tidak ditemukan.',

                    /*
                |--------------------------------------------------------------------------
                | Keikutsertaan
                |--------------------------------------------------------------------------
                */
                    'status_keikutsertaan.required' =>
                    'Status keikutsertaan ujian wajib dipilih.',

                    'status_keikutsertaan.in' =>
                    'Status keikutsertaan ujian tidak valid.',

                    /*
                |--------------------------------------------------------------------------
                | Data Ujian
                |--------------------------------------------------------------------------
                */
                    'tanggal_ujian.required' =>
                    'Tanggal ujian wajib diisi untuk santri yang mengikuti ujian.',

                    'tanggal_ujian.date' =>
                    'Format tanggal ujian tidak valid.',

                    'tanggal_ujian.before_or_equal' =>
                    'Tanggal ujian tidak boleh melewati hari ini.',

                    'nilai_hafalan.required' =>
                    'Nilai hafalan wajib diisi untuk santri yang mengikuti ujian.',

                    'nilai_hafalan.integer' =>
                    'Nilai hafalan harus berupa bilangan bulat.',

                    'nilai_hafalan.between' =>
                    'Nilai hafalan harus berada antara 0 sampai 100.',

                    'nilai_tahsin.required' =>
                    'Nilai tahsin wajib diisi untuk santri yang mengikuti ujian.',

                    'nilai_tahsin.integer' =>
                    'Nilai tahsin harus berupa bilangan bulat.',

                    'nilai_tahsin.between' =>
                    'Nilai tahsin harus berada antara 0 sampai 100.',

                    /*
                |--------------------------------------------------------------------------
                | Ketidakhadiran
                |--------------------------------------------------------------------------
                */
                    'alasan_tidak_hadir.required' =>
                    'Alasan tidak hadir wajib dipilih.',

                    'alasan_tidak_hadir.in' =>
                    'Alasan tidak hadir tidak valid.',

                    'tindak_lanjut.required' =>
                    'Tindak lanjut ketidakhadiran wajib dipilih.',

                    'tindak_lanjut.in' =>
                    'Tindak lanjut ketidakhadiran tidak valid.',

                    'tanggal_ujian_susulan.required' =>
                    'Tanggal ujian susulan wajib diisi.',

                    'tanggal_ujian_susulan.date' =>
                    'Format tanggal ujian susulan tidak valid.',

                    'tanggal_ujian_susulan.after_or_equal' =>
                    'Tanggal ujian susulan tidak boleh sebelum hari ini.',

                    'keterangan_tidak_hadir.required' =>
                    'Keterangan wajib diisi ketika alasan tidak hadir adalah Lainnya.',

                    'keterangan_tidak_hadir.max' =>
                    'Keterangan tidak hadir maksimal 1000 karakter.',

                    'catatan_muhafizh.max' =>
                    'Catatan Muhafizh maksimal 1000 karakter.',
                ]
            );

        /*
    |--------------------------------------------------------------------------
    | Pastikan Santri Merupakan Binaan Muhafizh Login
    |--------------------------------------------------------------------------
    */
        $santri =
            Santri::with([
                'kelas',
                'halaqah',
            ])
            ->where(
                'id_santri',
                $data['santri_id']
            )
            ->where(
                'muhafizh_id',
                $muhafizh->id_muhafizh
            )
            ->where(
                'status',
                'Aktif'
            )
            ->first();

        if (!$santri) {
            throw ValidationException::withMessages([
                'santri_id' =>
                'Santri tidak ditemukan atau bukan binaan Muhafizh yang sedang login.',
            ]);
        }

        /*
    |--------------------------------------------------------------------------
    | Total Hafalan dan Materi Ujian dari Sistem
    |--------------------------------------------------------------------------
    |
    | Nilai dari browser tidak digunakan. Sistem menghitung ulang berdasarkan
    | Juz yang sudah dituntaskan santri dan batas yang tersedia di Master Juz.
    |
    */
        $ringkasanHafalanOtomatis =
            $this
            ->hafalanTahfizhSemesterService
            ->hitung($santri);

        if (
            (int) (
                $ringkasanHafalanOtomatis['total_juz']
                ?? 0
            ) <= 0
        ) {
            throw ValidationException::withMessages([
                'santri_id' =>
                'Santri belum layak mengikuti Ujian Tahfizh Semester karena belum memiliki Juz hafalan yang tuntas.',
            ]);
        }

        if (
            $mengikutiUjian
            &&
            !$ringkasanHafalanOtomatis['materi_tersedia']
        ) {
            throw ValidationException::withMessages([
                'materi_ujian_otomatis' =>
                $ringkasanHafalanOtomatis['pesan']
                    ?? 'Materi ujian otomatis belum tersedia karena Master Juz belum lengkap.',
            ]);
        }

        /*
    |--------------------------------------------------------------------------
    | Bentuk Data Berdasarkan Keikutsertaan
    |--------------------------------------------------------------------------
    */
        $statusKeikutsertaan =
            $data['status_keikutsertaan'];

        $mengikutiUjian =
            $statusKeikutsertaan ===
            UjianTahfizhSemester::STATUS_MENGIKUTI;

        $nilaiAkhir = null;
        $predikat = null;

        if ($mengikutiUjian) {
            $nilaiAkhir =
                UjianTahfizhSemester::hitungNilaiAkhir(
                    (int) $data['nilai_hafalan'],
                    (int) $data['nilai_tahsin']
                );

            $predikat =
                UjianTahfizhSemester::tentukanPredikat(
                    $nilaiAkhir
                );
        }

        /*
    |--------------------------------------------------------------------------
    | Penanda Hasil Proses Susulan
    |--------------------------------------------------------------------------
    */
        $mengikutiSusulanBerhasil =
            false;

        $tidakHadirSusulanTersimpan =
            false;

        $jenisPelaksanaanTersimpan =
            null;

        /*
    |--------------------------------------------------------------------------
    | Simpan dalam Transaksi
    |--------------------------------------------------------------------------
    */
        DB::transaction(
            function () use (
                $data,
                $santri,
                $muhafizh,
                $periodeAktif,
                $nilaiAkhir,
                $predikat,
                $mengikutiUjian,
                $ringkasanHafalanOtomatis,
                $user,
                &$mengikutiSusulanBerhasil,
                &$tidakHadirSusulanTersimpan,
                &$jenisPelaksanaanTersimpan
            ) {
                /*
                 * Cari hasil ujian milik santri pada semester aktif.
                 */
                $ujian =
                    UjianTahfizhSemester::query()
                    ->where(
                        'santri_id',
                        $santri->id_santri
                    )
                    ->where(
                        'semester',
                        $periodeAktif->semester
                    )
                    ->where(
                        'tahun_pelajaran',
                        $periodeAktif->tahun_pelajaran
                    )
                    ->lockForUpdate()
                    ->first();

                /*
                |--------------------------------------------------------------------------
                | Periksa Proses Ujian Susulan
                |--------------------------------------------------------------------------
                */
                $sedangMemprosesSusulan =
                    $this->sedangMemprosesUjianSusulan(
                        $ujian
                    );

                $mengikutiUjianSusulan =
                    $this->mengikutiUjianSusulan(
                        $ujian,
                        $data
                    );

                $tidakHadirPadaUjianSusulan =
                    $this->tidakHadirPadaUjianSusulan(
                        $ujian,
                        $data
                    );

                if (
                    $ujian
                    &&
                    !in_array(
                        $ujian->status_validasi,
                        [
                            'Draft',
                            'Draft Terkunci',
                        ],
                        true
                    )
                    &&
                    !$sedangMemprosesSusulan
                ) {
                    throw ValidationException::withMessages([
                        'santri_id' =>
                        'Data yang sudah dikirim kepada Waka Tahfizh tidak dapat diubah kembali.',
                    ]);
                }

                if ($mengikutiUjianSusulan) {
                    $mengikutiSusulanBerhasil =
                        true;
                }

                if ($tidakHadirPadaUjianSusulan) {
                    $tidakHadirSusulanTersimpan =
                        true;
                }

                /*
                 * Semua proses yang berasal dari jadwal susulan dicatat
                 * sebagai jenis Susulan, baik santri hadir maupun kembali
                 * tidak hadir.
                 */
                $jenisPelaksanaanTersimpan =
                    $sedangMemprosesSusulan
                    ? UjianTahfizhSemester::JENIS_SUSULAN
                    : UjianTahfizhSemester::JENIS_REGULER;

                /*
                |--------------------------------------------------------------------------
                | Payload Dasar
                |--------------------------------------------------------------------------
                */
                $payload = [
                    'santri_id' =>
                    $santri->id_santri,

                    'muhafizh_id' =>
                    $muhafizh->id_muhafizh,

                    'semester' =>
                    $periodeAktif->semester,

                    'tahun_pelajaran' =>
                    $periodeAktif->tahun_pelajaran,

                    'status_keikutsertaan' =>
                    $data['status_keikutsertaan'],

                    'jenis_pelaksanaan' =>
                    $jenisPelaksanaanTersimpan,

                    'catatan_muhafizh' =>
                    $data['catatan_muhafizh']
                        ?? null,

                    /*
                     * Hasil susulan disimpan pada Draft Terkunci.
                     * Data baru atau edit awal tetap berstatus Draft.
                     */
                    'status_validasi' =>
                    $sedangMemprosesSusulan
                        ? 'Draft Terkunci'
                        : 'Draft',

                    'tanggal_pengajuan' =>
                    null,

                    'tanggal_validasi' =>
                    null,

                    'catatan_waka' =>
                    null,

                    'validated_by' =>
                    null,
                ];

                /*
                |--------------------------------------------------------------------------
                | Santri Mengikuti Ujian
                |--------------------------------------------------------------------------
                */
                if ($mengikutiUjian) {
                    $payload =
                        array_merge(
                            $payload,
                            [
                                'tanggal_ujian' =>
                                $data['tanggal_ujian'],

                                'jumlah_juz_hafalan' =>
                                (int) $ringkasanHafalanOtomatis['total_juz'],

                                'materi_ujian' =>
                                $ringkasanHafalanOtomatis['materi_ujian'],

                                'nilai_hafalan' =>
                                (int) $data['nilai_hafalan'],

                                'nilai_tahsin' =>
                                (int) $data['nilai_tahsin'],

                                'nilai_akhir' =>
                                $nilaiAkhir,

                                'predikat' =>
                                $predikat,

                                /*
                                 * Data ketidakhadiran dibersihkan ketika
                                 * santri sudah mengikuti ujian.
                                 */
                                'alasan_tidak_hadir' =>
                                null,

                                'tindak_lanjut' =>
                                null,

                                'tanggal_ujian_susulan' =>
                                null,

                                'keterangan_tidak_hadir' =>
                                null,
                            ]
                        );
                } else {
                    /*
                    |--------------------------------------------------------------------------
                    | Santri Tidak Hadir
                    |--------------------------------------------------------------------------
                    */
                    /*
                     * Ketidakhadiran kedua pada jadwal susulan langsung
                     * ditetapkan Tidak Mendapatkan Ujian Susulan.
                     */
                    $tindakLanjut =
                        $tidakHadirPadaUjianSusulan
                        ? UjianTahfizhSemester::TINDAK_LANJUT_TANPA_SUSULAN
                        : $data['tindak_lanjut'];

                    /*
                     * Tanggal jadwal susulan lama tetap disimpan sebagai
                     * riwayat tanggal ketika santri kembali tidak hadir.
                     */
                    $tanggalUjianSusulan =
                        $tidakHadirPadaUjianSusulan
                        ? $ujian->tanggal_ujian_susulan
                        : (
                            $tindakLanjut ===
                            UjianTahfizhSemester::TINDAK_LANJUT_SUSULAN
                            ? $data['tanggal_ujian_susulan']
                            : null
                        );

                    $payload =
                        array_merge(
                            $payload,
                            [
                                'alasan_tidak_hadir' =>
                                $data['alasan_tidak_hadir'],

                                'tindak_lanjut' =>
                                $tindakLanjut,

                                'tanggal_ujian_susulan' =>
                                $tanggalUjianSusulan,

                                'keterangan_tidak_hadir' =>
                                $data['keterangan_tidak_hadir']
                                    ?? null,

                                'tanggal_ujian' =>
                                null,

                                'jumlah_juz_hafalan' =>
                                null,

                                'materi_ujian' =>
                                null,

                                'nilai_hafalan' =>
                                null,

                                'nilai_tahsin' =>
                                null,

                                'nilai_akhir' =>
                                null,

                                'predikat' =>
                                null,
                            ]
                        );
                }

                /*
                |--------------------------------------------------------------------------
                | Simpan atau Perbarui
                |--------------------------------------------------------------------------
                */
                if ($ujian) {
                    $ujian->update(
                        $payload
                    );
                } else {
                    UjianTahfizhSemester::create(
                        array_merge(
                            $payload,
                            [
                                'created_by' =>
                                $user->id,
                            ]
                        )
                    );
                }
            }
        );

        /*
    |--------------------------------------------------------------------------
    | Pesan Berhasil
    |--------------------------------------------------------------------------
    */
        if ($tidakHadirSusulanTersimpan) {
            $pesan =
                'Ketidakhadiran pada Ujian Tahfizh Semester susulan berhasil disimpan. Santri ditetapkan Tidak Mendapatkan Ujian Susulan dan tidak memperoleh nilai.';
        } elseif ($mengikutiSusulanBerhasil) {
            $pesan =
                'Hasil Ujian Tahfizh Semester susulan berhasil disimpan. Setelah seluruh susulan selesai, kirim hasil kepada Waka Tahfizh.';
        } elseif ($mengikutiUjian) {
            $pesan =
                $jenisPelaksanaanTersimpan ===
                UjianTahfizhSemester::JENIS_SUSULAN
                ? 'Draft hasil Ujian Tahfizh Semester susulan berhasil disimpan.'
                : 'Draft hasil Ujian Tahfizh Semester reguler berhasil disimpan.';
        } elseif (
            $data['tindak_lanjut'] ===
            UjianTahfizhSemester::TINDAK_LANJUT_SUSULAN
        ) {
            $pesan =
                'Ketidakhadiran dan jadwal Ujian Tahfizh Semester susulan berhasil disimpan sebagai Draft.';
        } else {
            $pesan =
                'Ketidakhadiran tanpa ujian susulan berhasil disimpan sebagai Draft.';
        }

        return redirect()
            ->route(
                'ujian-tahfizh-semester.index'
            )
            ->with(
                'success',
                $pesan
            );
    }

    /*
|--------------------------------------------------------------------------
| Proses Kolektif Draft dan Pengiriman kepada Waka
|--------------------------------------------------------------------------
|
| 1. Selesaikan Draft: mengunci data awal dan membentuk status otomatis
|    untuk santri yang belum memiliki Juz tuntas.
| 2. Kirim ke Waka: hanya aktif setelah seluruh susulan selesai.
|
*/
    public function ajukanSemua(Request $request)
    {
        $this->pastikanMuhafizh();

        $dataAksi =
            $request->validate(
                [
                    'aksi_batch' => [
                        'required',
                        Rule::in([
                            'selesaikan_draft',
                            'kirim_waka',
                        ]),
                    ],
                ],
                [
                    'aksi_batch.required' =>
                    'Aksi hasil ujian wajib dipilih.',

                    'aksi_batch.in' =>
                    'Aksi hasil ujian tidak valid.',
                ]
            );

        $aksiBatch =
            $dataAksi['aksi_batch'];

        $user =
            Auth::user();

        $muhafizh =
            $user->muhafizh;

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

        DB::transaction(
            function () use (
                $user,
                $muhafizh,
                $periodeAktif,
                $aksiBatch
            ) {
                /*
                |--------------------------------------------------------------------------
                | Seluruh Santri Aktif Binaan
                |--------------------------------------------------------------------------
                */
                $santriAktif =
                    Santri::query()
                    ->where(
                        'muhafizh_id',
                        $muhafizh
                            ->id_muhafizh
                    )
                    ->where(
                        'status',
                        'Aktif'
                    )
                    ->orderBy(
                        'id_santri'
                    )
                    ->get();

                $santriIds =
                    $santriAktif
                    ->pluck(
                        'id_santri'
                    );

                if ($santriIds->isEmpty()) {
                    throw ValidationException::withMessages([
                        'pengajuan' =>
                        'Muhafizh belum memiliki santri binaan aktif.',
                    ]);
                }

                $juzLulusTertinggiBySantri =
                    UjianKenaikanJuz::query()
                    ->whereIn(
                        'santri_id',
                        $santriIds
                    )
                    ->where(
                        'status_ujian',
                        'Lulus'
                    )
                    ->selectRaw(
                        'santri_id, MAX(juz_diuji) AS juz_lulus_tertinggi'
                    )
                    ->groupBy(
                        'santri_id'
                    )
                    ->pluck(
                        'juz_lulus_tertinggi',
                        'santri_id'
                    );

                $ringkasanBySantri =
                    $santriAktif
                    ->mapWithKeys(
                        function (Santri $santri) use (
                            $juzLulusTertinggiBySantri
                        ) {
                            $juzLulusTertinggi =
                                $juzLulusTertinggiBySantri
                                ->has(
                                    $santri->id_santri
                                )
                                ? (int) $juzLulusTertinggiBySantri
                                    ->get(
                                        $santri->id_santri
                                    )
                                : null;

                            return [
                                $santri->id_santri =>
                                $this
                                    ->hafalanTahfizhSemesterService
                                    ->hitung(
                                        $santri,
                                        $juzLulusTertinggi
                                    ),
                            ];
                        }
                    );

                $santriBelumLayakIds =
                    $ringkasanBySantri
                    ->filter(
                        fn($ringkasan) =>
                        (int) (
                            $ringkasan['total_juz']
                            ?? 0
                        ) <= 0
                    )
                    ->keys()
                    ->map(
                        fn($id) =>
                        (int) $id
                    )
                    ->values();

                $santriLayakIds =
                    $santriIds
                    ->map(
                        fn($id) =>
                        (int) $id
                    )
                    ->reject(
                        fn($id) =>
                        $santriBelumLayakIds
                            ->contains($id)
                    )
                    ->values();

                /*
                |--------------------------------------------------------------------------
                | Data Ujian yang Sudah Tersimpan
                |--------------------------------------------------------------------------
                */
                $ujian =
                    UjianTahfizhSemester::query()
                    ->with('santri')
                    ->where(
                        'muhafizh_id',
                        $muhafizh
                            ->id_muhafizh
                    )
                    ->where(
                        'semester',
                        $periodeAktif
                            ->semester
                    )
                    ->where(
                        'tahun_pelajaran',
                        $periodeAktif
                            ->tahun_pelajaran
                    )
                    ->whereIn(
                        'santri_id',
                        $santriIds
                    )
                    ->lockForUpdate()
                    ->get();

                /*
                |--------------------------------------------------------------------------
                | Aksi 1: Selesaikan Draft
                |--------------------------------------------------------------------------
                */
                if (
                    $aksiBatch
                    === 'selesaikan_draft'
                ) {
                    $ujianSantriLayak =
                        $ujian
                        ->filter(
                            fn($item) =>
                            $santriLayakIds
                                ->contains(
                                    (int) $item->santri_id
                                )
                        );

                    if (
                        $ujianSantriLayak->count()
                        !==
                        $santriLayakIds->count()
                    ) {
                        throw ValidationException::withMessages([
                            'pengajuan' =>
                            'Belum semua santri yang layak mengikuti ujian memiliki data hasil ujian.',
                        ]);
                    }

                    $adaDataLayakBukanDraft =
                        $ujianSantriLayak
                        ->contains(
                            fn($item) =>
                            $item->status_validasi
                                !== 'Draft'
                        );

                    if ($adaDataLayakBukanDraft) {
                        throw ValidationException::withMessages([
                            'pengajuan' =>
                            'Selesaikan Draft hanya dapat dilakukan ketika seluruh data peserta masih berstatus Draft.',
                        ]);
                    }

                    $dataTidakLengkap =
                        $ujianSantriLayak
                        ->filter(
                            fn($item) =>
                            !$this
                                ->dataUjianLengkap(
                                    $item
                                )
                        );

                    if ($dataTidakLengkap->isNotEmpty()) {
                        $namaSantri =
                            $dataTidakLengkap
                            ->map(
                                fn($item) =>
                                $item->santri
                                    ->nama_santri
                                    ?? (
                                        'Santri ID '
                                        . $item->santri_id
                                    )
                            )
                            ->take(3)
                            ->implode(', ');

                        throw ValidationException::withMessages([
                            'pengajuan' =>
                            'Draft belum dapat diselesaikan karena data berikut belum lengkap: '
                                . $namaSantri
                                . '.',
                        ]);
                    }

                    /*
                     * Kunci hasil santri yang layak mengikuti ujian.
                     */
                    foreach ($ujianSantriLayak as $item) {
                        $payload = [
                            'status_validasi' =>
                            'Draft Terkunci',

                            'tanggal_pengajuan' =>
                            null,

                            'tanggal_validasi' =>
                            null,

                            'validated_by' =>
                            null,

                            'catatan_waka' =>
                            null,
                        ];

                        if ($item->mengikutiUjian()) {
                            $ringkasanHafalan =
                                $ringkasanBySantri
                                ->get(
                                    $item->santri_id
                                );

                            if (
                                !$ringkasanHafalan['materi_tersedia']
                            ) {
                                throw ValidationException::withMessages([
                                    'pengajuan' =>
                                    'Materi ujian otomatis untuk '
                                        . (
                                            $item->santri
                                            ->nama_santri
                                            ?? (
                                                'Santri ID '
                                                . $item->santri_id
                                            )
                                        )
                                        . ' belum tersedia. '
                                        . (
                                            $ringkasanHafalan['pesan']
                                            ?? ''
                                        ),
                                ]);
                            }

                            $nilaiAkhir =
                                UjianTahfizhSemester
                                ::hitungNilaiAkhir(
                                    (int) $item
                                        ->nilai_hafalan,

                                    (int) $item
                                        ->nilai_tahsin
                                );

                            $payload['jumlah_juz_hafalan'] =
                                (int) $ringkasanHafalan['total_juz'];

                            $payload['materi_ujian'] =
                                $ringkasanHafalan['materi_ujian'];

                            $payload['nilai_akhir'] =
                                $nilaiAkhir;

                            $payload['predikat'] =
                                UjianTahfizhSemester
                                ::tentukanPredikat(
                                    $nilaiAkhir
                                );
                        } else {
                            $payload['nilai_hafalan'] = null;

                            $payload['nilai_tahsin'] = null;

                            $payload['nilai_akhir'] = null;

                            $payload['predikat'] = null;
                        }

                        $item->update(
                            $payload
                        );
                    }

                    /*
                     * Santri dengan 0 Juz tuntas tidak memerlukan input form.
                     * Sistem membuat keputusan final tanpa nilai secara otomatis.
                     */
                    foreach (
                        $santriAktif
                            ->whereIn(
                                'id_santri',
                                $santriBelumLayakIds
                            )
                        as $santriBelumLayak
                    ) {
                        UjianTahfizhSemester::query()
                            ->updateOrCreate(
                                [
                                    'santri_id' =>
                                    $santriBelumLayak
                                        ->id_santri,

                                    'semester' =>
                                    $periodeAktif
                                        ->semester,

                                    'tahun_pelajaran' =>
                                    $periodeAktif
                                        ->tahun_pelajaran,
                                ],
                                [
                                    'muhafizh_id' =>
                                    $muhafizh
                                        ->id_muhafizh,

                                    'status_keikutsertaan' =>
                                    UjianTahfizhSemester
                                    ::STATUS_TIDAK_HADIR,

                                    'jenis_pelaksanaan' =>
                                    UjianTahfizhSemester
                                    ::JENIS_REGULER,

                                    'alasan_tidak_hadir' =>
                                    'Lainnya',

                                    'tindak_lanjut' =>
                                    UjianTahfizhSemester
                                    ::TINDAK_LANJUT_TANPA_SUSULAN,

                                    'tanggal_ujian_susulan' =>
                                    null,

                                    'keterangan_tidak_hadir' =>
                                    UjianTahfizhSemester
                                    ::KETERANGAN_BELUM_LAYAK_UJIAN,

                                    'tanggal_ujian' =>
                                    null,

                                    'jumlah_juz_hafalan' =>
                                    null,

                                    'materi_ujian' =>
                                    null,

                                    'nilai_hafalan' =>
                                    null,

                                    'nilai_tahsin' =>
                                    null,

                                    'nilai_akhir' =>
                                    null,

                                    'predikat' =>
                                    null,

                                    'catatan_muhafizh' =>
                                    null,

                                    'status_validasi' =>
                                    'Draft Terkunci',

                                    'tanggal_pengajuan' =>
                                    null,

                                    'tanggal_validasi' =>
                                    null,

                                    'catatan_waka' =>
                                    null,

                                    'validated_by' =>
                                    null,

                                    'created_by' =>
                                    $user->id,
                                ]
                            );
                    }

                    return;
                }

                /*
                |--------------------------------------------------------------------------
                | Aksi 2: Kirim Hasil Final kepada Waka
                |--------------------------------------------------------------------------
                */
                if (
                    $ujian->count()
                    !==
                    $santriIds->count()
                ) {
                    throw ValidationException::withMessages([
                        'pengajuan' =>
                        'Draft kolektif belum lengkap. Selesaikan Draft terlebih dahulu.',
                    ]);
                }

                $adaBukanDraftTerkunci =
                    $ujian->contains(
                        fn($item) =>
                        $item->status_validasi
                            !== 'Draft Terkunci'
                    );

                if ($adaBukanDraftTerkunci) {
                    throw ValidationException::withMessages([
                        'pengajuan' =>
                        'Hasil hanya dapat dikirim setelah Draft diselesaikan.',
                    ]);
                }

                $jumlahMenungguSusulan =
                    $ujian
                    ->filter(
                        fn($item) =>
                        $item
                            ->menungguUjianSusulan()
                    )
                    ->count();

                if ($jumlahMenungguSusulan > 0) {
                    throw ValidationException::withMessages([
                        'pengajuan' =>
                        'Hasil belum dapat dikirim karena masih ada '
                            . $jumlahMenungguSusulan
                            . ' santri yang belum menyelesaikan ujian susulan.',
                    ]);
                }

                $dataTidakLengkap =
                    $ujian
                    ->filter(
                        fn($item) =>
                        !$this
                            ->dataUjianLengkap(
                                $item
                            )
                    );

                if ($dataTidakLengkap->isNotEmpty()) {
                    throw ValidationException::withMessages([
                        'pengajuan' =>
                        'Hasil belum dapat dikirim karena masih terdapat data ujian yang belum final.',
                    ]);
                }

                $tanggalPengajuan =
                    now();

                foreach ($ujian as $item) {
                    $payload = [
                        'status_validasi' =>
                        'Menunggu Validasi',

                        'tanggal_pengajuan' =>
                        $tanggalPengajuan,

                        'tanggal_validasi' =>
                        null,

                        'validated_by' =>
                        null,

                        'catatan_waka' =>
                        null,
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

        $pesan =
            $aksiBatch === 'selesaikan_draft'
            ? 'Draft hasil ujian berhasil diselesaikan. Santri yang belum memiliki Juz tuntas ditandai Belum Layak Ujian secara otomatis.'
            : 'Seluruh hasil Ujian Tahfizh Semester berhasil dikirim kepada Waka Tahfizh.';

        return redirect()
            ->route(
                'ujian-tahfizh-semester.index'
            )
            ->with(
                'success',
                $pesan
            );
    }
}
