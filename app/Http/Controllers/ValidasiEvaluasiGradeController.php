<?php

namespace App\Http\Controllers;

use App\Models\EvaluasiGrade;
use App\Models\Halaqah;
use App\Models\Muhafizh;
use App\Models\PeriodeAkademik;
use App\Models\PindahGrade;
use App\Models\Santri;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ValidasiEvaluasiGradeController extends Controller
{
    private function pastikanWakaTahfizh(): void
    {
        $role = strtolower(
            Auth::user()->role ?? ''
        );

        if ($role !== 'waka_tahfizh') {
            abort(
                403,
                'Hanya Waka Tahfizh yang dapat mengakses Penempatan Grade Tahfizh.'
            );
        }
    }

    private function ambilTingkatKelas(
        ?string $namaKelas
    ): ?string {
        preg_match(
            '/\d+/',
            $namaKelas ?? '',
            $matches
        );

        return $matches[0]
            ?? $namaKelas;
    }

    public function index(Request $request)
    {
        $this->pastikanWakaTahfizh();

        $keyword = trim(
            (string) $request->get('keyword', '')
        );

        $status = $request->get(
            'status',
            'Menunggu'
        );

        $statusTersedia = [
            'Semua',
            'Menunggu',
            'Disetujui',
        ];

        if (!in_array($status, $statusTersedia, true)) {
            $status = 'Menunggu';
        }

        $periodeAktif = PeriodeAkademik::query()
            ->where('status', 'Aktif')
            ->first();

        $semester =
            $periodeAktif->semester ?? '-';

        $tahunPelajaran =
            $periodeAktif->tahun_pelajaran ?? '-';

        /*
        |--------------------------------------------------------------------------
        | Query periode aktif untuk perhitungan jumlah status
        |--------------------------------------------------------------------------
        */
        $queryPeriode = EvaluasiGrade::query();

        if ($periodeAktif) {
            $queryPeriode
                ->where(
                    'semester',
                    $periodeAktif->semester
                )
                ->where(
                    'tahun_pelajaran',
                    $periodeAktif->tahun_pelajaran
                );
        }

        $totalMenunggu = (clone $queryPeriode)
            ->where('status_validasi', 'Menunggu')
            ->where('rekomendasi_muhafizh', 'Naik Grade')
            ->count();

        $totalDisetujui = (clone $queryPeriode)
            ->where('status_validasi', 'Disetujui')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Daftar pengajuan Evaluasi Grade
        |--------------------------------------------------------------------------
        */
        $evaluasi = EvaluasiGrade::with([
            'santri.kelas',
            'santri.halaqah',
            'santri.muhafizh',

            'muhafizh',

            'halaqahBaru',
            'muhafizhBaru',

            'pembuat',
            'validator',
        ])
            ->when(
                $periodeAktif,
                function ($query) use ($periodeAktif) {
                    $query
                        ->where(
                            'semester',
                            $periodeAktif->semester
                        )
                        ->where(
                            'tahun_pelajaran',
                            $periodeAktif
                                ->tahun_pelajaran
                        );
                }
            )
            ->when(
                $status !== 'Semua',
                function ($query) use ($status) {
                    $query->where(
                        'status_validasi',
                        $status
                    );

                    /*
                     * Antrean Waka hanya berisi rekomendasi
                     * Naik Grade. Tetap Grade selesai otomatis.
                     */
                    if ($status === 'Menunggu') {
                        $query->where(
                            'rekomendasi_muhafizh',
                            'Naik Grade'
                        );
                    }
                }
            )
            ->when(
                $keyword !== '',
                function ($query) use ($keyword) {
                    $query->whereHas(
                        'santri',
                        function ($santriQuery) use (
                            $keyword
                        ) {
                            $santriQuery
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
            ->orderByRaw("
                CASE status_validasi
                    WHEN 'Menunggu' THEN 1
                    WHEN 'Disetujui' THEN 2
                    WHEN 'Ditolak' THEN 3
                    ELSE 4
                END
            ")
            ->orderByDesc('tanggal_pengajuan')
            ->orderByDesc('id_evaluasi_grade')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Data tujuan perpindahan
        |--------------------------------------------------------------------------
        |
        | Nantinya hanya dipakai ketika rekomendasi yang disetujui
        | adalah Naik Grade.
        |
        */
        $halaqah = Halaqah::with('kelas')
            ->orderBy('kelas_id')
            ->orderBy('grade_halaqah')
            ->orderBy('nama_halaqah')
            ->get();

        $muhafizh = Muhafizh::withCount([
            'santri as jumlah_santri_aktif' =>
            function ($query) {
                $query->where(
                    'status',
                    'Aktif'
                );
            },
        ])
            ->where('status', 'Aktif')
            ->orderByRaw(
                'CAST(tingkat_kelas AS UNSIGNED) ASC'
            )
            ->orderBy('grade_halaqah')
            ->orderBy('kelompok_halaqah')
            ->orderBy('nama_muhafizh')
            ->get();

        return view(
            'evaluasi-grade.validasi',
            compact(
                'evaluasi',
                'halaqah',
                'muhafizh',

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

    public function proses(
        Request $request,
        $id
    ) {
        $this->pastikanWakaTahfizh();

        $data = $request->validate(
            [
                'halaqah_baru_id' => [
                    'required',
                    'exists:halaqah,id_halaqah',
                ],
                'muhafizh_baru_id' => [
                    'required',
                    'exists:muhafizh,id_muhafizh',
                ],
                'tanggal_validasi' => [
                    'required',
                    'date',
                    'before_or_equal:today',
                ],
                'catatan_waka' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],
            ],
            [
                'halaqah_baru_id.required' =>
                'Halaqah tujuan wajib dipilih.',
                'halaqah_baru_id.exists' =>
                'Halaqah tujuan tidak ditemukan.',
                'muhafizh_baru_id.required' =>
                'Muhafizh tujuan wajib dipilih.',
                'muhafizh_baru_id.exists' =>
                'Muhafizh tujuan tidak ditemukan.',
                'tanggal_validasi.required' =>
                'Tanggal penempatan wajib diisi.',
                'tanggal_validasi.date' =>
                'Format tanggal penempatan tidak valid.',
                'tanggal_validasi.before_or_equal' =>
                'Tanggal penempatan tidak boleh melebihi hari ini.',
                'catatan_waka.max' =>
                'Catatan Waka maksimal 1000 karakter.',
            ]
        );

        DB::transaction(function () use ($data, $id) {
            $evaluasi = EvaluasiGrade::with([
                'santri.kelas',
                'santri.halaqah',
                'santri.muhafizh',
            ])
                ->lockForUpdate()
                ->findOrFail($id);

            if ($evaluasi->status_validasi !== 'Menunggu') {
                throw ValidationException::withMessages([
                    'penempatan' =>
                    'Evaluasi Grade ini sudah selesai diproses.',
                ]);
            }

            /*
             * Tetap Grade merupakan hasil final otomatis.
             * Hanya rekomendasi Naik Grade yang masuk
             * ke proses penempatan Waka Tahfizh.
             */
            if ($evaluasi->rekomendasi_muhafizh !== 'Naik Grade') {
                throw ValidationException::withMessages([
                    'penempatan' =>
                    'Evaluasi Tetap Grade tidak memerlukan proses penempatan Waka Tahfizh.',
                ]);
            }

            if (
                $evaluasi->tanggal_pengajuan &&
                \Carbon\Carbon::parse($data['tanggal_validasi'])
                ->startOfDay()
                ->lt(
                    \Carbon\Carbon::parse(
                        $evaluasi->tanggal_pengajuan
                    )->startOfDay()
                )
            ) {
                throw ValidationException::withMessages([
                    'tanggal_validasi' =>
                    'Tanggal penempatan tidak boleh lebih awal dari tanggal pengajuan.',
                ]);
            }

            $santri = Santri::with([
                'kelas',
                'halaqah',
                'muhafizh',
            ])
                ->lockForUpdate()
                ->findOrFail($evaluasi->santri_id);

            if ($santri->status !== 'Aktif') {
                throw ValidationException::withMessages([
                    'penempatan' =>
                    'Penempatan tidak dapat diproses karena santri sudah tidak aktif.',
                ]);
            }

            $gradeAktual = strtoupper(
                trim($santri->halaqah->grade_halaqah ?? '')
            );

            $gradeSnapshot = strtoupper(
                trim($evaluasi->grade_saat_ini ?? '')
            );

            if (
                $gradeSnapshot !== '' &&
                $gradeAktual !== $gradeSnapshot
            ) {
                throw ValidationException::withMessages([
                    'penempatan' =>
                    'Grade santri telah berubah sejak evaluasi diajukan. Data perlu diperiksa kembali.',
                ]);
            }

            /*
             * Pengajuan yang masuk ke Waka selalu merupakan rekomendasi
             * Naik Grade. Waka langsung menentukan Halaqah dan Muhafizh
             * tujuan, kemudian sistem menyimpan penempatan tersebut.
             */
            if (blank($data['halaqah_baru_id'] ?? null)) {
                throw ValidationException::withMessages([
                    'halaqah_baru_id' =>
                    'Halaqah tujuan wajib dipilih untuk penempatan Grade baru.',
                ]);
            }

            if (blank($data['muhafizh_baru_id'] ?? null)) {
                throw ValidationException::withMessages([
                    'muhafizh_baru_id' =>
                    'Muhafizh tujuan wajib dipilih untuk penempatan Grade baru.',
                ]);
            }

            $gradeTujuan = match ($gradeAktual) {
                'C' => 'B',
                'B' => 'A',
                default => null,
            };

            if (!$gradeTujuan) {
                throw ValidationException::withMessages([
                    'penempatan' =>
                    'Santri tidak dapat naik Grade karena sudah berada pada Grade A.',
                ]);
            }

            $halaqahBaru = Halaqah::with('kelas')
                ->findOrFail($data['halaqah_baru_id']);

            /*
             * Kunci Muhafizh tujuan agar kursi terakhir tidak
             * diisi dua proses mutasi secara bersamaan.
             */
            $muhafizhBaru = Muhafizh::query()
                ->lockForUpdate()
                ->findOrFail($data['muhafizh_baru_id']);

            if (
                (int) $halaqahBaru->kelas_id !==
                (int) $santri->kelas_id
            ) {
                throw ValidationException::withMessages([
                    'halaqah_baru_id' =>
                    'Halaqah tujuan harus berada pada kelas yang sama dengan santri.',
                ]);
            }

            if (
                strtoupper(trim($halaqahBaru->grade_halaqah ?? '')) !==
                $gradeTujuan
            ) {
                throw ValidationException::withMessages([
                    'halaqah_baru_id' =>
                    'Halaqah tujuan harus berada pada Grade '
                        . $gradeTujuan . '.',
                ]);
            }

            if (
                (int) $santri->halaqah_id ===
                (int) $halaqahBaru->id_halaqah
            ) {
                throw ValidationException::withMessages([
                    'halaqah_baru_id' =>
                    'Halaqah tujuan tidak boleh sama dengan Halaqah saat ini.',
                ]);
            }

            if ($muhafizhBaru->status !== 'Aktif') {
                throw ValidationException::withMessages([
                    'muhafizh_baru_id' =>
                    'Muhafizh tujuan sudah tidak aktif.',
                ]);
            }

            $tingkatKelasSantri = $this->ambilTingkatKelas(
                $santri->kelas->nama_kelas ?? null
            );

            if (
                (string) $muhafizhBaru->tingkat_kelas !==
                (string) $tingkatKelasSantri
            ) {
                throw ValidationException::withMessages([
                    'muhafizh_baru_id' =>
                    'Muhafizh tujuan tidak sesuai dengan jenjang kelas santri.',
                ]);
            }

            if (
                strtoupper(trim($muhafizhBaru->grade_halaqah ?? '')) !==
                $gradeTujuan
            ) {
                throw ValidationException::withMessages([
                    'muhafizh_baru_id' =>
                    'Muhafizh tujuan harus membimbing Grade '
                        . $gradeTujuan . '.',
                ]);
            }

            $kapasitasMuhafizh = (int) (
                $muhafizhBaru->kapasitas_santri ?? 0
            );

            if ($kapasitasMuhafizh <= 0) {
                throw ValidationException::withMessages([
                    'muhafizh_baru_id' =>
                    'Kapasitas Muhafizh tujuan belum diatur.',
                ]);
            }

            $jumlahSantriAktifTarget = Santri::query()
                ->where(
                    'muhafizh_id',
                    $muhafizhBaru->id_muhafizh
                )
                ->where('status', 'Aktif')
                ->count();

            $penambahanSantri =
                (int) $santri->muhafizh_id ===
                (int) $muhafizhBaru->id_muhafizh
                ? 0
                : 1;

            if (
                $jumlahSantriAktifTarget + $penambahanSantri >
                $kapasitasMuhafizh
            ) {
                throw ValidationException::withMessages([
                    'muhafizh_baru_id' =>
                    'Muhafizh tujuan sudah mencapai kapasitas. '
                        . 'Kapasitas saat ini '
                        . $jumlahSantriAktifTarget
                        . '/'
                        . $kapasitasMuhafizh
                        . ' santri. Silakan pilih Muhafizh lain.',
                ]);
            }

            if (
                PindahGrade::query()
                ->where(
                    'evaluasi_grade_id',
                    $evaluasi->id_evaluasi_grade
                )
                ->exists()
            ) {
                throw ValidationException::withMessages([
                    'penempatan' =>
                    'Penempatan dari Evaluasi Grade ini sudah pernah dibuat.',
                ]);
            }

            $dataMutasi = [
                'evaluasi_grade_id' =>
                $evaluasi->id_evaluasi_grade,
                'santri_id' => $santri->id_santri,
                'kelas_id' => $santri->kelas_id,
                'halaqah_lama_id' => $santri->halaqah_id,
                'muhafizh_lama_id' => $santri->muhafizh_id,
                'halaqah_baru_id' =>
                $halaqahBaru->id_halaqah,
                'muhafizh_baru_id' =>
                $muhafizhBaru->id_muhafizh,
                'tanggal_pindah' =>
                $data['tanggal_validasi'],
                'alasan' =>
                $data['catatan_waka']
                    ?: 'Kenaikan Grade berdasarkan Evaluasi Grade Semester.',
                'created_by' => Auth::id(),
            ];

            if (Schema::hasColumn('pindah_grade', 'semester')) {
                $dataMutasi['semester'] = $evaluasi->semester;
            }

            if (Schema::hasColumn('pindah_grade', 'nilai_evaluasi')) {
                $dataMutasi['nilai_evaluasi'] =
                    $evaluasi->nilai_rata_rata_ziyadah !== null
                    ? (int) round(
                        (float) $evaluasi
                            ->nilai_rata_rata_ziyadah
                    )
                    : null;
            }

            if (
                Schema::hasColumn(
                    'pindah_grade',
                    'hasil_evaluasi_grade'
                )
            ) {
                $dataMutasi['hasil_evaluasi_grade'] =
                    'Naik Grade';
            }

            if (
                Schema::hasColumn(
                    'pindah_grade',
                    'catatan_evaluasi'
                )
            ) {
                $dataMutasi['catatan_evaluasi'] =
                    $data['catatan_waka']
                    ?? $evaluasi->catatan_muhafizh;
            }

            PindahGrade::create($dataMutasi);

            $santri->update([
                'halaqah_id' => $halaqahBaru->id_halaqah,
                'muhafizh_id' => $muhafizhBaru->id_muhafizh,
            ]);

            $evaluasi->update([
                'status_validasi' => 'Disetujui',
                'hasil_evaluasi_final' => 'Naik Grade',
                'halaqah_baru_id' =>
                $halaqahBaru->id_halaqah,
                'muhafizh_baru_id' =>
                $muhafizhBaru->id_muhafizh,
                'catatan_waka' =>
                $data['catatan_waka'] ?? null,
                'tanggal_validasi' =>
                $data['tanggal_validasi'],
                'validated_by' => Auth::id(),
            ]);
        });

        return redirect()
            ->route(
                'validasi-evaluasi-grade.index',
                ['status' => 'Menunggu']
            )
            ->with(
                'success',
                'Penempatan Grade, Halaqah, dan Muhafizh santri berhasil disimpan.'
            );
    }
}
