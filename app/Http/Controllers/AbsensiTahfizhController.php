<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\AbsensiTahfizh;
use App\Models\SetoranTahfizh;
use App\Models\Santri;
use App\Models\Kelas;
use App\Models\Halaqah;
use App\Models\Muhafizh;
use App\Models\PeriodeAkademik;

class AbsensiTahfizhController extends Controller
{
    private function terapkanScopeMuhafizh($query, $muhafizh)
    {
        return $query
            ->where('muhafizh_id', $muhafizh->id_muhafizh)
            ->whereHas('kelas', function ($kelasQuery) use ($muhafizh) {
                $kelasQuery->where('nama_kelas', 'like', $muhafizh->tingkat_kelas . '%');
            })
            ->whereHas('halaqah', function ($halaqahQuery) use ($muhafizh) {
                $halaqahQuery->where('grade_halaqah', $muhafizh->grade_halaqah);
            });
    }

    public function index(Request $request)
    {
        $periodeAktif = PeriodeAkademik::where('status', 'Aktif')->first();

        $semester = $periodeAktif->semester ?? '-';
        $tahunPelajaran = $periodeAktif->tahun_pelajaran ?? '-';

        $tanggal = $request->tanggal ?? date('Y-m-d');
        $sesiHalaqahList = ['Subuh', 'Ashar', 'Isya'];
        $sesi_halaqah = $request->sesi_halaqah ?? 'Subuh';
        $santriSudahSetoranIds =
            SetoranTahfizh::query()
            ->whereDate(
                'tanggal_setoran',
                $tanggal
            )
            ->where(
                'sesi_halaqah',
                $sesi_halaqah
            )
            ->pluck('santri_id')
            ->unique()
            ->values()
            ->toArray();
        $kelas_id = $request->kelas_id;
        $halaqah_id = $request->halaqah_id;

        $user = Auth::user();

        $role = strtolower($user->role ?? '');

        if (!in_array($role, ['muhafizh', 'waka_tahfizh'])) {
            abort(403, 'Anda tidak memiliki akses ke absensi tahfizh.');
        }

        if ($user && $user->role === 'muhafizh' && $user->muhafizh) {
            $santriPeganganQuery = Santri::with(['kelas', 'halaqah'])
                ->where('status', 'Aktif');

            $santriPegangan = $this->terapkanScopeMuhafizh(
                $santriPeganganQuery,
                $user->muhafizh
            )->get();

            $kelasIdsPegangan = $santriPegangan->pluck('kelas_id')->filter()->unique()->values();
            $halaqahIdsPegangan = $santriPegangan->pluck('halaqah_id')->filter()->unique()->values();
        }

        if ($user && $user->role === 'muhafizh' && $user->muhafizh) {
            $kelas = Kelas::whereIn('id_kelas', $kelasIdsPegangan ?? collect())
                ->orderBy('nama_kelas', 'asc')
                ->get();

            $halaqah = Halaqah::whereIn('id_halaqah', $halaqahIdsPegangan ?? collect())
                ->orderBy('grade_halaqah', 'asc')
                ->orderBy('nama_halaqah', 'asc')
                ->get();
        } else {
            $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();

            $halaqah = collect();

            if ($kelas_id) {
                $halaqah = Halaqah::where('kelas_id', $kelas_id)
                    ->orderBy('grade_halaqah', 'asc')
                    ->orderBy('nama_halaqah', 'asc')
                    ->get();
            }
        }

        $santriQuery = Santri::with(['kelas', 'halaqah', 'muhafizh'])
            ->where('status', 'Aktif');

        if ($user && $user->role === 'muhafizh') {
            if ($user->muhafizh) {
                $this->terapkanScopeMuhafizh($santriQuery, $user->muhafizh);
            } else {
                $santriQuery->whereRaw('1 = 0');
            }
        }

        $santri = $santriQuery
            ->when($kelas_id, function ($query) use ($kelas_id) {
                $query->where('kelas_id', $kelas_id);
            })
            ->when($halaqah_id, function ($query) use ($halaqah_id) {
                $query->where('halaqah_id', $halaqah_id);
            })
            ->orderBy('nama_santri', 'asc')
            ->get();

        $absensiHariIni = AbsensiTahfizh::where('tanggal', $tanggal)
            ->where('sesi_halaqah', $sesi_halaqah)
            ->get()
            ->keyBy('santri_id');

        $setoranHariIni =
            SetoranTahfizh::query()
            ->whereDate(
                'tanggal_setoran',
                $tanggal
            )
            ->where(
                'sesi_halaqah',
                $sesi_halaqah
            )
            ->get()
            ->groupBy('santri_id');

        /*
|--------------------------------------------------------------------------
| Ringkasan Absensi Sesi Terpilih
|--------------------------------------------------------------------------
*/
        $totalSantri =
            $santri->count();

        /*
 * Hadir hanya dihitung dari record absensi.
 * Setoran sudah membuat record Hadir otomatis.
 */
        $totalHadir =
            $santri
            ->filter(
                function ($item) use (
                    $absensiHariIni
                ) {
                    $absen =
                        $absensiHariIni->get(
                            $item->id_santri
                        );

                    return ($absen->status_absensi ?? null)
                        === 'Hadir';
                }
            )
            ->count();

        $totalIzin =
            $santri
            ->filter(
                function ($item) use (
                    $absensiHariIni
                ) {
                    $absen =
                        $absensiHariIni->get(
                            $item->id_santri
                        );

                    return ($absen->status_absensi ?? null)
                        === 'Izin';
                }
            )
            ->count();

        $totalSakit =
            $santri
            ->filter(
                function ($item) use (
                    $absensiHariIni
                ) {
                    $absen =
                        $absensiHariIni->get(
                            $item->id_santri
                        );

                    return ($absen->status_absensi ?? null)
                        === 'Sakit';
                }
            )
            ->count();

        $totalAlfa =
            $santri
            ->filter(
                function ($item) use (
                    $absensiHariIni
                ) {
                    $absen =
                        $absensiHariIni->get(
                            $item->id_santri
                        );

                    return ($absen->status_absensi ?? null)
                        === 'Alpa';
                }
            )
            ->count();

        /*
 * Tidak ada record absensi berarti belum diisi,
 * bukan otomatis Alpa.
 */
        $totalBelumDiisi =
            $santri
            ->filter(
                function ($item) use (
                    $absensiHariIni
                ) {
                    return
                        !$absensiHariIni->has(
                            $item->id_santri
                        );
                }
            )
            ->count();

        /*
|--------------------------------------------------------------------------
| Ringkasan Aktivitas Setoran
|--------------------------------------------------------------------------
*/
        $totalSudahSetoran =
            $santri
            ->filter(
                function ($item) use (
                    $setoranHariIni
                ) {
                    return (
                        $setoranHariIni
                        ->get(
                            $item->id_santri
                        )
                        ?->count()
                        ?? 0
                    ) > 0;
                }
            )
            ->count();

        $totalBelumSetoran =
            max(
                $totalSantri -
                    $totalSudahSetoran,
                0
            );

        $totalSantriZiyadah =
            $santri
            ->filter(
                function ($item) use (
                    $setoranHariIni
                ) {
                    $setoranSantri =
                        $setoranHariIni->get(
                            $item->id_santri,
                            collect()
                        );

                    return
                        $setoranSantri
                        ->where(
                            'jenis_setoran',
                            'Ziyadah'
                        )
                        ->isNotEmpty();
                }
            )
            ->count();

        $totalSantriMurajaah =
            $santri
            ->filter(
                function ($item) use (
                    $setoranHariIni
                ) {
                    $setoranSantri =
                        $setoranHariIni->get(
                            $item->id_santri,
                            collect()
                        );

                    return
                        $setoranSantri
                        ->where(
                            'jenis_setoran',
                            "Muraja'ah"
                        )
                        ->isNotEmpty();
                }
            )
            ->count();

        $totalKehadiranTahfizh =
            $totalHadir;

        return view('absensi-tahfizh.index', compact(
            'tanggal',
            'kelas_id',
            'halaqah_id',
            'kelas',
            'halaqah',
            'santriSudahSetoranIds',
            'santri',
            'absensiHariIni',
            'setoranHariIni',
            'totalSantri',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlfa',
            'totalBelumDiisi',
            'totalSantriZiyadah',
            'totalSantriMurajaah',
            'totalSudahSetoran',
            'totalBelumSetoran',
            'totalKehadiranTahfizh',
            'sesiHalaqahList',
            'sesi_halaqah',
            'periodeAktif',
            'semester',
            'tahunPelajaran',
        ));
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'tanggal' => 'required|date',
                'sesi_halaqah' => 'required|in:Subuh,Ashar,Isya',
                'kelas_id' => 'nullable|exists:kelas,id_kelas',
                'halaqah_id' => 'nullable|exists:halaqah,id_halaqah',
                'santri_id' => 'required|array',
                'status_absensi' =>
                'nullable|array',

                'status_absensi.*' =>
                'required|in:Hadir,Izin,Sakit,Alpa',

                'keterangan' =>
                'nullable|array',

                'keterangan.*' =>
                'nullable|string|max:1000',
            ],
            [
                'tanggal.required' => 'Tanggal absensi wajib diisi.',
                'tanggal.date' => 'Format tanggal absensi tidak valid.',

                'sesi_halaqah.required' => 'Sesi halaqah wajib dipilih.',
                'sesi_halaqah.in' => 'Sesi halaqah tidak valid.',

                'kelas_id.exists' => 'Data kelas tidak ditemukan.',
                'halaqah_id.exists' => 'Data halaqah tidak ditemukan.',

                'santri_id.required' => 'Data santri absensi tidak ditemukan.',
                'santri_id.array' => 'Format data santri tidak valid.',

                'status_absensi.array' =>
                'Format status absensi tidak valid.',

                'status_absensi.*.required' =>
                'Status absensi setiap santri wajib dipilih.',

                'status_absensi.*.in' =>
                'Status absensi santri tidak valid.',
                'status_absensi.array' => 'Format status absensi tidak valid.',
            ]
        );

        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        if ($role !== 'muhafizh') {
            abort(403, 'Hanya Muhafizh yang dapat menyimpan absensi tahfizh.');
        }

        if ($user && $user->role === 'muhafizh' && $user->muhafizh) {
            $santriPeganganQuery = Santri::where('status', 'Aktif');

            $santriPeganganIds = $this->terapkanScopeMuhafizh(
                $santriPeganganQuery,
                $user->muhafizh
            )
                ->pluck('id_santri')
                ->toArray();

            foreach ($request->santri_id as $santriId) {
                if (!in_array((int) $santriId, array_map('intval', $santriPeganganIds), true)) {
                    abort(403, 'Anda tidak memiliki akses untuk menyimpan absensi santri ini.');
                }
            }

            $santriPeganganIdsInteger =
                array_map(
                    'intval',
                    $santriPeganganIds
                );

            foreach (
                array_keys(
                    $request->input(
                        'status_absensi',
                        []
                    )
                )
                as $santriId
            ) {
                if (
                    !in_array(
                        (int) $santriId,
                        $santriPeganganIdsInteger,
                        true
                    )
                ) {
                    abort(
                        403,
                        'Anda tidak memiliki akses untuk menyimpan absensi santri ini.'
                    );
                }
            }
        }

        /*
|--------------------------------------------------------------------------
| ID Santri yang Ditampilkan pada Form
|--------------------------------------------------------------------------
*/
        $santriIdsForm =
            collect(
                $request->input(
                    'santri_id',
                    []
                )
            )
            ->map(
                fn($id) => (int) $id
            )
            ->unique()
            ->values();

        $statusAbsensiInput =
            $request->input(
                'status_absensi',
                []
            );

        /*
|--------------------------------------------------------------------------
| Pastikan Status Hanya untuk Santri dalam Form
|--------------------------------------------------------------------------
*/
        foreach (
            array_keys($statusAbsensiInput)
            as $santriIdInput
        ) {
            if (
                !$santriIdsForm->contains(
                    (int) $santriIdInput
                )
            ) {
                abort(
                    403,
                    'Data absensi santri tidak valid.'
                );
            }
        }

        /*
|--------------------------------------------------------------------------
| Simpan Absensi Manual
|--------------------------------------------------------------------------
*/
        DB::transaction(
            function () use (
                $request,
                $statusAbsensiInput
            ) {
                foreach (
                    $statusAbsensiInput
                    as $santriId => $status
                ) {
                    $santriId =
                        (int) $santriId;

                    $santri =
                        Santri::query()
                        ->findOrFail(
                            $santriId
                        );

                    /*
        |--------------------------------------------------------------------------
        | Lindungi Hadir Otomatis dari Setoran
        |--------------------------------------------------------------------------
        |
        | Pemeriksaan dilakukan kembali di server agar status otomatis
        | tidak dapat ditimpa melalui manipulasi browser.
        |
        */
                    $adaSetoranPadaSesi =
                        SetoranTahfizh::query()
                        ->where(
                            'santri_id',
                            $santriId
                        )
                        ->whereDate(
                            'tanggal_setoran',
                            $request->tanggal
                        )
                        ->where(
                            'sesi_halaqah',
                            $request->sesi_halaqah
                        )
                        ->exists();

                    if ($adaSetoranPadaSesi) {
                        continue;
                    }

                    /*
         * Bersihkan record otomatis lama apabila
         * sudah tidak ada setoran pada sesi tersebut.
         */
                    AbsensiTahfizh::query()
                        ->where(
                            'santri_id',
                            $santriId
                        )
                        ->whereDate(
                            'tanggal',
                            $request->tanggal
                        )
                        ->where(
                            'sesi_halaqah',
                            $request->sesi_halaqah
                        )
                        ->where(
                            'sumber_absensi',
                            'Otomatis Setoran'
                        )
                        ->delete();

                    AbsensiTahfizh::updateOrCreate(
                        [
                            'santri_id' =>
                            $santriId,

                            'tanggal' =>
                            $request->tanggal,

                            'sesi_halaqah' =>
                            $request->sesi_halaqah,
                        ],
                        [
                            'kelas_id' =>
                            $santri->kelas_id,

                            'halaqah_id' =>
                            $santri->halaqah_id,

                            'status_absensi' =>
                            $status,

                            'sumber_absensi' =>
                            'Manual',

                            'total_kehadiran' =>
                            $status === 'Hadir'
                                ? 1
                                : 0,

                            'keterangan' =>
                            $request
                                ->input(
                                    "keterangan.{$santriId}"
                                ),
                        ]
                    );
                }
            }
        );

        return redirect()
            ->route('absensi-tahfizh.index', [
                'tanggal' => $request->tanggal,
                'sesi_halaqah' => $request->sesi_halaqah,
                'kelas_id' => $request->kelas_id,
                'halaqah_id' => $request->halaqah_id,
            ])
            ->with(
                'success',
                'Absensi manual Tahfizh sesi '
                    . $request->sesi_halaqah
                    . ' berhasil disimpan. Kehadiran otomatis dari setoran tetap dipertahankan.'
            );
    }

    public function riwayat(Request $request)
    {
        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        $periodeAktif = PeriodeAkademik::where('status', 'Aktif')->first();

        $semester = $periodeAktif->semester ?? '-';
        $tahunPelajaran = $periodeAktif->tahun_pelajaran ?? '-';

        if (!in_array($role, ['muhafizh', 'waka_tahfizh'])) {
            abort(403, 'Anda tidak memiliki akses ke riwayat absensi tahfizh.');
        }

        $tanggalAwal = $request->tanggal_awal
            ?? $periodeAktif->tanggal_mulai
            ?? date('Y-m-01');

        $tanggalAkhir = $request->tanggal_akhir
            ?? $periodeAktif->tanggal_selesai
            ?? date('Y-m-d');
        $kelas_id = $request->kelas_id;
        $halaqah_id = $request->halaqah_id;
        $muhafizh_id = $request->muhafizh_id;
        $grade_halaqah = $request->grade_halaqah;

        $muhafizhList = collect();
        $gradeList = collect();

        $totalSantriPegangan = 0;

        if ($role === 'waka_tahfizh') {
            $muhafizhIdsTerpakai = Santri::where('status', 'Aktif')
                ->whereNotNull('muhafizh_id')
                ->pluck('muhafizh_id')
                ->unique()
                ->values();

            $muhafizhList = Muhafizh::whereIn('id_muhafizh', $muhafizhIdsTerpakai)
                ->orderBy('nama_muhafizh', 'asc')
                ->get();

            $gradeList = Halaqah::select('grade_halaqah')
                ->whereNotNull('grade_halaqah')
                ->distinct()
                ->orderBy('grade_halaqah', 'asc')
                ->get();
        }

        if ($role === 'muhafizh') {
            if (!$user->muhafizh) {
                abort(403, 'Akun Muhafizh belum terhubung dengan data muhafizh.');
            }

            $santriPeganganQuery = Santri::with(['kelas', 'halaqah'])
                ->where('status', 'Aktif');

            $santriPegangan = $this->terapkanScopeMuhafizh(
                $santriPeganganQuery,
                $user->muhafizh
            )->get();

            $totalSantriPegangan =
                $santriPegangan->count();

            $kelasIdsPegangan = $santriPegangan->pluck('kelas_id')->filter()->unique()->values();
            $halaqahIdsPegangan = $santriPegangan->pluck('halaqah_id')->filter()->unique()->values();
        }

        if ($role === 'muhafizh') {
            $kelas = Kelas::whereIn('id_kelas', $kelasIdsPegangan ?? collect())
                ->orderBy('nama_kelas', 'asc')
                ->get();

            $halaqah = Halaqah::whereIn('id_halaqah', $halaqahIdsPegangan ?? collect())
                ->orderBy('grade_halaqah', 'asc')
                ->orderBy('nama_halaqah', 'asc')
                ->get();
        } else {
            $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();

            $halaqah = $kelas_id
                ? Halaqah::where('kelas_id', $kelas_id)
                ->orderBy('grade_halaqah', 'asc')
                ->orderBy('nama_halaqah', 'asc')
                ->get()
                : collect();
        }

        $absensi = AbsensiTahfizh::with(['santri.kelas', 'santri.halaqah', 'santri.muhafizh'])
            ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
            ->when($role === 'muhafizh', function ($query) use ($user) {
                $query->whereHas('santri', function ($santriQuery) use ($user) {
                    $this->terapkanScopeMuhafizh($santriQuery, $user->muhafizh);
                });
            })
            ->when($kelas_id, function ($query) use ($kelas_id) {
                $query->whereHas('santri', function ($santriQuery) use ($kelas_id) {
                    $santriQuery->where('kelas_id', $kelas_id);
                });
            })
            ->when($halaqah_id, function ($query) use ($halaqah_id) {
                $query->whereHas('santri', function ($santriQuery) use ($halaqah_id) {
                    $santriQuery->where('halaqah_id', $halaqah_id);
                });
            })
            ->when($muhafizh_id, function ($query) use ($muhafizh_id) {
                $query->whereHas('santri', function ($santriQuery) use ($muhafizh_id) {
                    $santriQuery->where('muhafizh_id', $muhafizh_id);
                });
            })
            ->when($grade_halaqah, function ($query) use ($grade_halaqah) {
                $query->whereHas('santri.halaqah', function ($halaqahQuery) use ($grade_halaqah) {
                    $halaqahQuery->where('grade_halaqah', $grade_halaqah);
                });
            })
            ->get();

        if ($role === 'waka_tahfizh') {
            $riwayat = $absensi
                ->filter(function ($item) {
                    return $item->santri !== null;
                })
                ->groupBy(function ($item) {
                    $tanggal = $item->tanggal;
                    $muhafizhId = $item->santri->muhafizh_id ?? 'tanpa-muhafizh';
                    $grade = $item->santri->halaqah->grade_halaqah ?? 'tanpa-grade';

                    return $tanggal . '-' . $muhafizhId . '-' . $grade;
                })
                ->map(function ($items) {
                    $first = $items->first();

                    $perSantri = $items->groupBy('santri_id');

                    $muhafizhId = $first->santri->muhafizh_id ?? null;
                    $gradeHalaqah = $first->santri->halaqah->grade_halaqah ?? null;

                    $totalSantri = Santri::where('status', 'Aktif')
                        ->when($muhafizhId, function ($query) use ($muhafizhId) {
                            $query->where('muhafizh_id', $muhafizhId);
                        })
                        ->when($gradeHalaqah, function ($query) use ($gradeHalaqah) {
                            $query->whereHas('halaqah', function ($halaqahQuery) use ($gradeHalaqah) {
                                $halaqahQuery->where('grade_halaqah', $gradeHalaqah);
                            });
                        })
                        ->count();

                    $jumlahSesiSeharusnya = $totalSantri * 3;
                    $jumlahSesiHadir = $items->where('status_absensi', 'Hadir')->count();

                    $hadirPenuh = $perSantri->filter(function ($sesiSantri) {
                        return $sesiSantri->where('status_absensi', 'Hadir')->count() === 3;
                    })->count();

                    $hadirSebagian = $perSantri->filter(function ($sesiSantri) {
                        $jumlahHadir = $sesiSantri->where('status_absensi', 'Hadir')->count();

                        return $jumlahHadir > 0 && $jumlahHadir < 3;
                    })->count();

                    $tidakHadir = $totalSantri - $hadirPenuh - $hadirSebagian;

                    $persentaseKehadiran = $jumlahSesiSeharusnya > 0
                        ? round(($jumlahSesiHadir / $jumlahSesiSeharusnya) * 100, 1)
                        : 0;

                    return [
                        'tanggal' => $first->tanggal,
                        'muhafizh_id' => $muhafizhId,
                        'muhafizh' => $first->santri->muhafizh->nama_muhafizh ?? '-',
                        'grade_halaqah' => $gradeHalaqah ?? '-',
                        'total_santri' => $totalSantri,
                        'hadir_penuh' => $hadirPenuh,
                        'hadir_sebagian' => $hadirSebagian,
                        'tidak_hadir' => $tidakHadir,
                        'persentase_kehadiran' => $persentaseKehadiran,
                    ];
                })
                ->sortByDesc('tanggal')
                ->values();
        } else {
            $riwayat = $absensi
                ->filter(function ($item) {
                    return $item->santri !== null;
                })
                ->groupBy('tanggal')
                ->map(
                    function (
                        $items,
                        $tanggal
                    ) use (
                        $totalSantriPegangan
                    ) {
                        $totalSantri =
                            $totalSantriPegangan;

                        $jumlahSantriHadir = $items
                            ->where('status_absensi', 'Hadir')
                            ->pluck('santri_id')
                            ->unique()
                            ->count();

                        return [
                            'tanggal' => $tanggal,
                            'jumlah_santri_hadir' => $jumlahSantriHadir,
                            'total_santri' => $totalSantri,
                        ];
                    }
                )
                ->sortByDesc('tanggal')
                ->values();
        }

        return view('absensi-tahfizh.riwayat', compact(
            'riwayat',
            'tanggalAwal',
            'tanggalAkhir',
            'kelas_id',
            'halaqah_id',
            'muhafizh_id',
            'grade_halaqah',
            'muhafizhList',
            'gradeList',
            'role',
            'periodeAktif',
            'semester',
            'tahunPelajaran',
        ));
    }

    /*
|--------------------------------------------------------------------------
| Detail Riwayat Absensi Tahfizh
|--------------------------------------------------------------------------
*/
    public function showRiwayat(
        Request $request
    ) {
        $user =
            Auth::user();

        $role =
            strtolower(
                $user->role ?? ''
            );

        /*
    |--------------------------------------------------------------------------
    | Periode Aktif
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
    | Hak Akses
    |--------------------------------------------------------------------------
    */
        if (
            !in_array(
                $role,
                [
                    'muhafizh',
                    'waka_tahfizh',
                ],
                true
            )
        ) {
            abort(
                403,
                'Anda tidak memiliki akses ke detail riwayat absensi tahfizh.'
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Parameter Detail
    |--------------------------------------------------------------------------
    */
        $tanggal =
            $request->tanggal;

        $kelas_id =
            $request->kelas_id;

        $halaqah_id =
            $request->halaqah_id;

        $muhafizh_id =
            $request->muhafizh_id;

        $grade_halaqah =
            $request->grade_halaqah;

        if (!$tanggal) {
            abort(
                404,
                'Tanggal riwayat absensi tidak ditemukan.'
            );
        }

        if (
            $role === 'muhafizh'
            &&
            !$user->muhafizh
        ) {
            abort(
                403,
                'Akun Muhafizh belum terhubung dengan data muhafizh.'
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Daftar Sesi Halaqah
    |--------------------------------------------------------------------------
    */
        $sesiHalaqahList = [
            'Subuh',
            'Ashar',
            'Isya',
        ];

        /*
    |--------------------------------------------------------------------------
    | Santri yang Seharusnya Tampil
    |--------------------------------------------------------------------------
    |
    | Detail dibuat dari daftar santri aktif, bukan hanya dari record
    | absensi. Dengan demikian, santri yang belum diabsen tetap tampil.
    |
    */
        $santriQuery =
            Santri::with([
                'kelas',
                'halaqah',
                'muhafizh',
            ])
            ->where(
                'status',
                'Aktif'
            );

        if ($role === 'muhafizh') {
            $this->terapkanScopeMuhafizh(
                $santriQuery,
                $user->muhafizh
            );
        }

        $santri =
            $santriQuery
            ->when(
                $kelas_id,
                function ($query) use (
                    $kelas_id
                ) {
                    $query->where(
                        'kelas_id',
                        $kelas_id
                    );
                }
            )
            ->when(
                $halaqah_id,
                function ($query) use (
                    $halaqah_id
                ) {
                    $query->where(
                        'halaqah_id',
                        $halaqah_id
                    );
                }
            )
            ->when(
                $muhafizh_id,
                function ($query) use (
                    $muhafizh_id
                ) {
                    $query->where(
                        'muhafizh_id',
                        $muhafizh_id
                    );
                }
            )
            ->when(
                $grade_halaqah,
                function ($query) use (
                    $grade_halaqah
                ) {
                    $query->whereHas(
                        'halaqah',
                        function (
                            $halaqahQuery
                        ) use (
                            $grade_halaqah
                        ) {
                            $halaqahQuery
                                ->where(
                                    'grade_halaqah',
                                    $grade_halaqah
                                );
                        }
                    );
                }
            )
            ->orderBy(
                'nama_santri'
            )
            ->get();

        $santriIds =
            $santri
            ->pluck('id_santri')
            ->filter()
            ->values();

        /*
    |--------------------------------------------------------------------------
    | Absensi pada Tanggal Terpilih
    |--------------------------------------------------------------------------
    */
        $absensi =
            AbsensiTahfizh::query()
            ->whereDate(
                'tanggal',
                $tanggal
            )
            ->whereIn(
                'santri_id',
                $santriIds
            )
            ->orderBy(
                'id_absensi'
            )
            ->get();

        $absensiBySantri =
            $absensi
            ->groupBy(
                'santri_id'
            );

        /*
    |--------------------------------------------------------------------------
    | Bentuk Detail per Santri dan per Sesi
    |--------------------------------------------------------------------------
    */
        $detailAbsensi =
            $santri
            ->map(
                function (
                    $item
                ) use (
                    $absensiBySantri,
                    $sesiHalaqahList
                ) {
                    $absensiSantri =
                        $absensiBySantri
                        ->get(
                            $item->id_santri,
                            collect()
                        )
                        ->keyBy(
                            'sesi_halaqah'
                        );

                    $jumlahHadir =
                        collect(
                            $sesiHalaqahList
                        )
                        ->filter(
                            function (
                                $sesi
                            ) use (
                                $absensiSantri
                            ) {
                                return
                                    $absensiSantri
                                    ->get($sesi)
                                    ?->status_absensi
                                    === 'Hadir';
                            }
                        )
                        ->count();

                    $jumlahTerisi =
                        collect(
                            $sesiHalaqahList
                        )
                        ->filter(
                            function (
                                $sesi
                            ) use (
                                $absensiSantri
                            ) {
                                return
                                    $absensiSantri
                                    ->has($sesi);
                            }
                        )
                        ->count();

                    /*
                    |--------------------------------------------------------------------------
                    | Status Harian
                    |--------------------------------------------------------------------------
                    */
                    if ($jumlahHadir === 3) {
                        $statusHarian =
                            'Hadir Penuh';
                    } elseif ($jumlahHadir > 0) {
                        $statusHarian =
                            'Hadir Sebagian';
                    } elseif ($jumlahTerisi < 3) {
                        $statusHarian =
                            'Belum Lengkap';
                    } else {
                        /*
                         * Seluruh sesi sudah diisi tetapi
                         * tidak ada sesi Hadir.
                         */
                        $jumlahStatus =
                            $absensiSantri
                            ->pluck(
                                'status_absensi'
                            )
                            ->countBy();

                        $urutanStatus = [
                            'Alpa',
                            'Sakit',
                            'Izin',
                        ];

                        $statusHarian =
                            collect(
                                $urutanStatus
                            )
                            ->sortByDesc(
                                function (
                                    $status
                                ) use (
                                    $jumlahStatus
                                ) {
                                    return
                                        $jumlahStatus
                                        ->get(
                                            $status,
                                            0
                                        );
                                }
                            )
                            ->first();

                        if (
                            !$statusHarian
                            ||
                            $jumlahStatus
                            ->get(
                                $statusHarian,
                                0
                            ) === 0
                        ) {
                            $statusHarian =
                                'Tidak Hadir';
                        }
                    }

                    return [
                        'santri' =>
                        $item,

                        'status_harian' =>
                        $statusHarian,

                        'jumlah_hadir' =>
                        $jumlahHadir,

                        'jumlah_terisi' =>
                        $jumlahTerisi,

                        'jumlah_sesi' =>
                        count(
                            $sesiHalaqahList
                        ),

                        'sesi' =>
                        $absensiSantri,
                    ];
                }
            )
            ->values();

        /*
    |--------------------------------------------------------------------------
    | Ringkasan Harian
    |--------------------------------------------------------------------------
    */
        $totalSantri =
            $detailAbsensi->count();

        $totalHadirPenuh =
            $detailAbsensi
            ->where(
                'status_harian',
                'Hadir Penuh'
            )
            ->count();

        $totalHadirSebagian =
            $detailAbsensi
            ->where(
                'status_harian',
                'Hadir Sebagian'
            )
            ->count();

        $totalBelumLengkap =
            $detailAbsensi
            ->where(
                'status_harian',
                'Belum Lengkap'
            )
            ->count();

        $totalTidakHadir =
            $detailAbsensi
            ->whereIn(
                'status_harian',
                [
                    'Izin',
                    'Sakit',
                    'Alpa',
                    'Tidak Hadir',
                ]
            )
            ->count();

        $totalHadir =
            $totalHadirPenuh
            +
            $totalHadirSebagian;

        $totalIzin =
            $detailAbsensi
            ->where(
                'status_harian',
                'Izin'
            )
            ->count();

        $totalSakit =
            $detailAbsensi
            ->where(
                'status_harian',
                'Sakit'
            )
            ->count();

        $totalAlpa =
            $detailAbsensi
            ->where(
                'status_harian',
                'Alpa'
            )
            ->count();

        /*
     * Menunjukkan jumlah sesi Hadir,
     * bukan jumlah setoran.
     */
        $totalKehadiranTahfizh =
            $detailAbsensi
            ->sum(
                'jumlah_hadir'
            );

        /*
    |--------------------------------------------------------------------------
    | Informasi Filter
    |--------------------------------------------------------------------------
    */
        $kelasDipilih =
            $kelas_id
            ? Kelas::query()
            ->where(
                'id_kelas',
                $kelas_id
            )
            ->first()
            : null;

        $halaqahDipilih =
            $halaqah_id
            ? Halaqah::query()
            ->where(
                'id_halaqah',
                $halaqah_id
            )
            ->first()
            : null;

        $muhafizhDipilih =
            $santri
            ->pluck(
                'muhafizh.nama_muhafizh'
            )
            ->filter()
            ->unique()
            ->values();

        $halaqahDipilihDariData =
            $santri
            ->map(
                function ($item) {
                    if (!$item->halaqah) {
                        return null;
                    }

                    return [
                        'nama_halaqah' =>
                        $item
                            ->halaqah
                            ->nama_halaqah,

                        'grade_halaqah' =>
                        $item
                            ->halaqah
                            ->grade_halaqah,
                    ];
                }
            )
            ->filter()
            ->unique(
                function ($item) {
                    return
                        $item['nama_halaqah']
                        . '-'
                        . $item['grade_halaqah'];
                }
            )
            ->values();

        return view(
            'absensi-tahfizh.show-riwayat',
            compact(
                'tanggal',
                'kelas_id',
                'halaqah_id',
                'muhafizh_id',
                'grade_halaqah',

                'absensi',
                'detailAbsensi',
                'sesiHalaqahList',

                'kelasDipilih',
                'halaqahDipilih',
                'muhafizhDipilih',
                'halaqahDipilihDariData',

                'totalSantri',
                'totalHadir',
                'totalHadirPenuh',
                'totalHadirSebagian',
                'totalBelumLengkap',
                'totalTidakHadir',

                'totalIzin',
                'totalSakit',
                'totalAlpa',
                'totalKehadiranTahfizh',

                'periodeAktif',
                'semester',
                'tahunPelajaran',
                'role',
            )
        );
    }
}
