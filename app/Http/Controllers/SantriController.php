<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Kelas;
use App\Models\Halaqah;
use App\Models\Asrama;
use App\Models\Muhafizh;
use App\Models\Musyrif;
use App\Models\PindahGrade;
use App\Models\PeriodeAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SantriController extends Controller
{
    private function pastikanPengasuhan()
    {
        $role = strtolower(Auth::user()->role ?? '');

        if ($role !== 'pengasuhan') {
            abort(403, 'Hanya Bagian Pengasuhan yang dapat mengelola data santri.');
        }
    }

    public function index(Request $request)
    {
        $keyword = $request->keyword;
        $kelas_id = $request->kelas_id;
        $halaqah_id = $request->halaqah_id;
        $asramaId = $request->asrama_id;
        $grade_halaqah = $request->grade_halaqah;
        $muhafizh_id = $request->muhafizh_id;
        $status = $request->status ?? 'Aktif';
        $status_muhafizh = $request->status_muhafizh;

        $query = Santri::with(['kelas', 'halaqah', 'muhafizh', 'musyrif', 'asrama']);

        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        $periodeAktif = PeriodeAkademik::where('status', 'Aktif')->first();

        $tanggalMulaiPeriode = $periodeAktif->tanggal_mulai ?? null;
        $tanggalSelesaiPeriode = $periodeAktif->tanggal_selesai ?? null;

        if ($role === 'musyrif') {
            if ($user->musyrif && $user->musyrif->asrama_id) {
                $query->where('asrama_id', $user->musyrif->asrama_id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($role === 'muhafizh') {
            if ($user->muhafizh) {
                $query->where('muhafizh_id', $user->muhafizh->id_muhafizh)
                    ->whereHas('kelas', function ($kelasQuery) use ($user) {
                        $kelasQuery->where('nama_kelas', 'like', $user->muhafizh->tingkat_kelas . '%');
                    })
                    ->whereHas('halaqah', function ($halaqahQuery) use ($user) {
                        $halaqahQuery->where('grade_halaqah', $user->muhafizh->grade_halaqah);
                    });
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $santri = $query
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nis', 'like', "%{$keyword}%")
                        ->orWhere('nama_santri', 'like', "%{$keyword}%")
                        ->orWhere('jenis_kelamin', 'like', "%{$keyword}%")
                        ->orWhere('alamat', 'like', "%{$keyword}%")
                        ->orWhere('no_hp_wali', 'like', "%{$keyword}%")
                        ->orWhere('status', 'like', "%{$keyword}%")
                        ->orWhereHas('kelas', function ($kelasQuery) use ($keyword) {
                            $kelasQuery->where('nama_kelas', 'like', "%{$keyword}%");
                        })
                        ->orWhereHas('halaqah', function ($halaqahQuery) use ($keyword) {
                            $halaqahQuery->where('nama_halaqah', 'like', "%{$keyword}%")
                                ->orWhere('grade_halaqah', 'like', "%{$keyword}%");
                        });
                });
            })
            ->when($kelas_id, function ($query) use ($kelas_id) {
                $query->where('kelas_id', $kelas_id);
            })
            ->when($halaqah_id, function ($query) use ($halaqah_id) {
                $query->where('halaqah_id', $halaqah_id);
            })
            ->when($asramaId, function ($query) use ($asramaId) {
                $query->where('asrama_id', $asramaId);
            })
            ->when($grade_halaqah, function ($query) use ($grade_halaqah) {
                $query->whereHas('halaqah', function ($q) use ($grade_halaqah) {
                    $q->where('grade_halaqah', $grade_halaqah);
                });
            })
            ->when($muhafizh_id, function ($query) use ($muhafizh_id) {
                $query->where('muhafizh_id', $muhafizh_id);
            })
            ->when($status_muhafizh, function ($query) use ($status_muhafizh) {
                if ($status_muhafizh === 'belum') {
                    $query->whereNull('muhafizh_id');
                }

                if ($status_muhafizh === 'sudah') {
                    $query->whereNotNull('muhafizh_id');
                }
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('nis', 'asc')
            ->get();

        $mutasiMasukBySantri = collect();

        if ($role === 'muhafizh' && $user->muhafizh) {
            $mutasiMasukBySantri = PindahGrade::with([
                'santri',
                'halaqahLama',
                'halaqahBaru',
                'muhafizhLama',
                'muhafizhBaru',
            ])
                ->where('muhafizh_baru_id', $user->muhafizh->id_muhafizh)
                ->when($tanggalMulaiPeriode && $tanggalSelesaiPeriode, function ($query) use ($tanggalMulaiPeriode, $tanggalSelesaiPeriode) {
                    $query->whereBetween('tanggal_pindah', [$tanggalMulaiPeriode, $tanggalSelesaiPeriode]);
                })
                ->whereDoesntHave('santri.setoranTahfizh', function ($query) {
                    $query->whereColumn('tanggal_setoran', '>=', 'pindah_grade.tanggal_pindah');
                })
                ->orderByDesc('tanggal_pindah')
                ->orderByDesc('id_pindah_grade')
                ->get()
                ->keyBy('santri_id');
        }

        $kelas = Kelas::with('kelasBerikutnya')
            ->urutNatural()
            ->get();
        $halaqah = Halaqah::orderBy('grade_halaqah', 'asc')->get();
        $asrama = Asrama::with('kelas')
            ->where('status', 'Aktif')
            ->orderByRaw("CASE WHEN kelas_id IS NULL THEN 1 ELSE 0 END")
            ->orderBy('kelas_id', 'asc')
            ->orderBy('nama_asrama', 'asc')
            ->get();

        $muhafizh = Muhafizh::withCount([
            'santri as jumlah_santri_aktif' => function ($query) {
                $query->where('status', 'Aktif');
            }
        ])
            ->where('status', 'Aktif')
            ->orderByRaw("CAST(tingkat_kelas AS UNSIGNED) ASC")
            ->orderBy('grade_halaqah', 'asc')
            ->orderBy('kelompok_halaqah', 'asc')
            ->orderBy('nama_muhafizh', 'asc')
            ->get();

        $musyrif = Musyrif::where('status', 'Aktif')
            ->orderBy('nama_musyrif', 'asc')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Preview Kenaikan Kelas Otomatis
        |--------------------------------------------------------------------------
        */

        $jumlahSantriAktifPerKelas = Santri::query()
            ->select(
                'kelas_id',
                DB::raw('COUNT(*) as total')
            )
            ->where('status', 'Aktif')
            ->whereNotNull('kelas_id')
            ->groupBy('kelas_id')
            ->pluck(
                'total',
                'kelas_id'
            );

        $previewKenaikanKelas = $kelas
            ->filter(function ($item) use (
                $jumlahSantriAktifPerKelas
            ) {
                return
                    $item->kelas_berikutnya_id
                    &&
                    (int) (
                        $jumlahSantriAktifPerKelas[$item->id_kelas] ?? 0
                    ) > 0;
            })
            ->map(function ($item) use (
                $jumlahSantriAktifPerKelas
            ) {
                $kelasTujuan =
                    $item->kelasBerikutnya;

                $asramaTujuan = Asrama::query()
                    ->where(
                        'kelas_id',
                        $kelasTujuan->id_kelas
                    )
                    ->where(
                        'status',
                        'Aktif'
                    )
                    ->first();

                return [
                    'kelas_asal' =>
                    $item->nama_kelas,

                    'kelas_tujuan' =>
                    $kelasTujuan->nama_kelas,

                    'jumlah_santri' =>
                    (int) (
                        $jumlahSantriAktifPerKelas[$item->id_kelas] ?? 0
                    ),

                    'asrama_tujuan' =>
                    $asramaTujuan
                        ->nama_asrama
                        ?? '-',
                ];
            })
            ->values();

        $totalSantriKenaikan =
            $previewKenaikanKelas
            ->sum('jumlah_santri');

        /*
        |--------------------------------------------------------------------------
        | Preview Kelulusan Kelas 12
        |--------------------------------------------------------------------------
        */

        $previewKelulusanKelas = $kelas
            ->filter(function ($item) use (
                $jumlahSantriAktifPerKelas
            ) {
                return in_array(
                    $item->nama_kelas,
                    ['12(1)', '12(2)'],
                    true
                )
                    &&
                    (int) (
                        $jumlahSantriAktifPerKelas[$item->id_kelas] ?? 0
                    ) > 0;
            })
            ->map(function ($item) use (
                $jumlahSantriAktifPerKelas
            ) {
                return [
                    'kelas_asal' =>
                    $item->nama_kelas,

                    'jumlah_santri' =>
                    (int) (
                        $jumlahSantriAktifPerKelas[$item->id_kelas] ?? 0
                    ),
                ];
            })
            ->values();

        $totalSantriLulus =
            $previewKelulusanKelas
            ->sum('jumlah_santri');

        $totalSantriDiproses =
            $totalSantriKenaikan
            +
            $totalSantriLulus;

        /*
        |--------------------------------------------------------------------------
        | Status Proses Kenaikan Kelas
        |--------------------------------------------------------------------------
        */

        $periodeAktif = PeriodeAkademik::query()
            ->where('status', 'Aktif')
            ->first();

        $kenaikanKelasSudahDiproses = false;

        if ($periodeAktif) {
            $kenaikanKelasSudahDiproses =
                PeriodeAkademik::query()
                ->where(
                    'tahun_pelajaran',
                    $periodeAktif->tahun_pelajaran
                )
                ->whereNotNull(
                    'kenaikan_kelas_diproses_at'
                )
                ->exists();
        }

        return view('santri.index', compact(
            'santri',
            'keyword',
            'kelas',
            'halaqah',
            'asrama',
            'asramaId',
            'muhafizh',
            'musyrif',
            'kelas_id',
            'halaqah_id',
            'grade_halaqah',
            'muhafizh_id',
            'status_muhafizh',
            'status',
            'mutasiMasukBySantri',
            'previewKenaikanKelas',
            'totalSantriKenaikan',
            'previewKelulusanKelas',
            'totalSantriLulus',
            'totalSantriDiproses',
            'kenaikanKelasSudahDiproses',
            'periodeAktif',
        ));
    }

    public function create()
    {
        $this->pastikanPengasuhan();

        $kelas = Kelas::urutNatural()->get();
        $halaqah = Halaqah::orderBy('grade_halaqah', 'asc')->get();

        $muhafizh = Muhafizh::withCount([
            'santri as jumlah_santri_aktif' => function ($query) {
                $query->where('status', 'Aktif');
            }
        ])
            ->where('status', 'Aktif')
            ->orderByRaw("CAST(tingkat_kelas AS UNSIGNED) ASC")
            ->orderBy('grade_halaqah', 'asc')
            ->orderBy('kelompok_halaqah', 'asc')
            ->orderBy('nama_muhafizh', 'asc')
            ->get();

        $musyrif = Musyrif::where('status', 'Aktif')
            ->orderBy('nama_musyrif', 'asc')
            ->get();

        return view('santri.create', compact(
            'kelas',
            'halaqah',
            'muhafizh',
            'musyrif'
        ));
    }

    private function ambilTingkatKelas($kelasId)
    {
        if (!$kelasId) {
            return null;
        }

        $kelas = Kelas::find($kelasId);

        if (!$kelas) {
            return null;
        }

        preg_match('/\d+/', $kelas->nama_kelas, $matches);

        return $matches[0] ?? $kelas->nama_kelas;
    }

    private function generateNis(string $angkatan): string
    {
        $nisTerakhir = Santri::where(
            'nis',
            'like',
            $angkatan . '%'
        )
            ->orderByDesc('nis')
            ->value('nis');

        $nomorUrut = 1;

        if ($nisTerakhir) {
            $nomorUrut =
                (int) substr(
                    (string) $nisTerakhir,
                    4,
                    3
                ) + 1;
        }

        if ($nomorUrut > 999) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'angkatan' =>
                'Nomor registrasi untuk angkatan '
                    . $angkatan .
                    ' telah mencapai batas 999 santri.',
            ]);
        }

        return $angkatan
            . str_pad(
                $nomorUrut,
                3,
                '0',
                STR_PAD_LEFT
            );
    }

    private function validasiMuhafizhSesuaiSantri(Request $request)
    {
        if (!$request->filled('muhafizh_id')) {
            return null;
        }

        if (!$request->filled('kelas_id') || !$request->filled('halaqah_id')) {
            return [
                'muhafizh_id' => 'Pilih kelas dan halaqah terlebih dahulu sebelum memilih muhafizh.'
            ];
        }

        $muhafizh = Muhafizh::where('status', 'Aktif')
            ->find($request->muhafizh_id);

        if (!$muhafizh) {
            return [
                'muhafizh_id' => 'Muhafizh yang dipilih tidak aktif atau tidak ditemukan.'
            ];
        }

        $tingkatKelas = $this->ambilTingkatKelas($request->kelas_id);
        $halaqah = Halaqah::find($request->halaqah_id);

        if (!$halaqah) {
            return [
                'halaqah_id' => 'Halaqah yang dipilih tidak ditemukan.'
            ];
        }

        if ((string) $muhafizh->tingkat_kelas !== (string) $tingkatKelas) {
            return [
                'muhafizh_id' => 'Muhafizh yang dipilih tidak sesuai dengan jenjang kelas santri.'
            ];
        }

        if ((string) $muhafizh->grade_halaqah !== (string) $halaqah->grade_halaqah) {
            return [
                'muhafizh_id' => 'Muhafizh yang dipilih tidak sesuai dengan grade halaqah santri.'
            ];
        }

        return null;
    }

    public function store(Request $request)
    {
        $this->pastikanPengasuhan();

        $request->validate([
            'nama_santri' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'jenis_kelamin' => 'nullable',
            'tanggal_lahir' => 'nullable|date',
            'angkatan' => 'required|digits:4',
            'alamat' => 'nullable',
            'no_hp_wali' => 'nullable',
            'kelas_id' => 'nullable|exists:kelas,id_kelas',
            'halaqah_id' => 'nullable|exists:halaqah,id_halaqah',
            'asrama_id' => 'nullable|exists:asrama,id_asrama',
            'muhafizh_id' => 'nullable|exists:muhafizh,id_muhafizh',
            'status' => 'required|in:Aktif,Lulus,Pindah,Dikeluarkan',
        ]);

        if ($request->filled('kelas_id') && $request->filled('asrama_id')) {
            $asramaDipilih = Asrama::find($request->asrama_id);

            if ($asramaDipilih && (int) $asramaDipilih->kelas_id !== (int) $request->kelas_id) {
                return back()
                    ->withErrors([
                        'asrama_id' => 'Asrama yang dipilih tidak sesuai dengan kelas santri.'
                    ])
                    ->withInput();
            }
        }

        $errorMuhafizh = $this->validasiMuhafizhSesuaiSantri($request);

        if ($errorMuhafizh) {
            return back()
                ->withErrors($errorMuhafizh)
                ->withInput();
        }

        $muhafizhOtomatis = null;
        $musyrifOtomatis = null;

        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('foto-santri', 'public');
        }

        if ($request->asrama_id) {
            $musyrifOtomatis = Musyrif::where(
                'asrama_id',
                $request->asrama_id
            )
                ->where('status', 'Aktif')
                ->first();
        }

        $nisBaru = $this->generateNis(
            (string) $request->angkatan
        );

        Santri::create([
            'nis' => $nisBaru,
            'nama_santri' => $request->nama_santri,
            'foto' => $fotoPath,
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => $request->tanggal_lahir,
            'angkatan' => $request->angkatan,
            'alamat' => $request->alamat,
            'no_hp_wali' => $request->no_hp_wali,
            'kelas_id' => $request->kelas_id,
            'halaqah_id' => $request->halaqah_id,
            'asrama_id' => $request->asrama_id,
            'muhafizh_id' => $request->muhafizh_id,
            'musyrif_id' => $musyrifOtomatis->id_musyrif ?? null,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('santri.index')
            ->with('success', 'Data santri berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $this->pastikanPengasuhan();

        $santri = Santri::findOrFail($id);

        $kelas = Kelas::urutNatural()->get();
        $halaqah = Halaqah::orderBy('grade_halaqah', 'asc')->get();

        $muhafizh = Muhafizh::withCount([
            'santri as jumlah_santri_aktif' => function ($query) {
                $query->where('status', 'Aktif');
            }
        ])
            ->where('status', 'Aktif')
            ->orderByRaw("CAST(tingkat_kelas AS UNSIGNED) ASC")
            ->orderBy('grade_halaqah', 'asc')
            ->orderBy('kelompok_halaqah', 'asc')
            ->orderBy('nama_muhafizh', 'asc')
            ->get();

        $musyrif = Musyrif::where('status', 'Aktif')
            ->orderBy('nama_musyrif', 'asc')
            ->get();

        return view('santri.edit', compact(
            'santri',
            'kelas',
            'halaqah',
            'muhafizh',
            'musyrif'
        ));
    }

    public function update(Request $request, $id)
    {
        $this->pastikanPengasuhan();

        $santri = Santri::findOrFail($id);

        $request->validate([
            'nama_santri' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'jenis_kelamin' => 'nullable',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable',
            'no_hp_wali' => 'nullable',
            'kelas_id' => 'nullable|exists:kelas,id_kelas',
            'halaqah_id' => 'nullable|exists:halaqah,id_halaqah',
            'asrama_id' => 'nullable|exists:asrama,id_asrama',
            'muhafizh_id' => 'nullable|exists:muhafizh,id_muhafizh',
            'status' => 'required|in:Aktif,Lulus,Pindah,Dikeluarkan',
        ]);

        if ($request->filled('kelas_id') && $request->filled('asrama_id')) {
            $asramaDipilih = Asrama::find($request->asrama_id);

            if ($asramaDipilih && (int) $asramaDipilih->kelas_id !== (int) $request->kelas_id) {
                return back()
                    ->withErrors([
                        'asrama_id' => 'Asrama yang dipilih tidak sesuai dengan kelas santri.'
                    ])
                    ->withInput();
            }
        }

        $errorMuhafizh = $this->validasiMuhafizhSesuaiSantri($request);

        if ($errorMuhafizh) {
            return back()
                ->withErrors($errorMuhafizh)
                ->withInput();
        }

        $muhafizhOtomatis = null;
        $musyrifOtomatis = null;

        $fotoPath = $santri->foto;

        if ($request->hasFile('foto')) {
            if ($santri->foto && Storage::disk('public')->exists($santri->foto)) {
                Storage::disk('public')->delete($santri->foto);
            }

            $fotoPath = $request->file('foto')->store('foto-santri', 'public');
        }

        if ($request->asrama_id) {
            $musyrifOtomatis = Musyrif::where('asrama_id', $request->asrama_id)
                ->where('status', 'Aktif')
                ->first();
        }

        $santri->update([
            'nama_santri' => $request->nama_santri,
            'foto' => $fotoPath,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'no_hp_wali' => $request->no_hp_wali,
            'kelas_id' => $request->kelas_id,
            'halaqah_id' => $request->halaqah_id,
            'asrama_id' => $request->asrama_id,
            'muhafizh_id' => $request->muhafizh_id,
            'musyrif_id' => $musyrifOtomatis->id_musyrif ?? null,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('santri.index')
            ->with('success', 'Data santri berhasil diperbarui.');
    }

    public function getSantriByKelas($kelasId)
    {
        $this->pastikanPengasuhan();

        $kelas = Kelas::findOrFail($kelasId);

        $santri = Santri::with([
            'halaqah',
            'asrama',
            'muhafizh',
        ])
            ->where('kelas_id', $kelas->id_kelas)
            ->where('status', 'Aktif')
            ->orderBy('nis', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'id_santri' => $item->id_santri,
                    'nis' => $item->nis,
                    'nama_santri' => $item->nama_santri,

                    'grade_halaqah' =>
                    $item->halaqah->grade_halaqah ?? null,

                    'nama_halaqah' =>
                    $item->halaqah->nama_halaqah ?? null,

                    'nama_asrama' =>
                    $item->asrama->nama_asrama ?? null,

                    'nama_muhafizh' =>
                    $item->muhafizh->nama_muhafizh ?? null,
                ];
            });

        return response()->json([
            'kelas' => [
                'id_kelas' => $kelas->id_kelas,
                'nama_kelas' => $kelas->nama_kelas,
            ],
            'jumlah_santri' => $santri->count(),
            'santri' => $santri,
        ]);
    }

    public function kenaikanKelas(Request $request)
    {
        $this->pastikanPengasuhan();

        /*
        |--------------------------------------------------------------------------
        | Pengaman konfirmasi
        |--------------------------------------------------------------------------
        |
        | Modal baru nanti akan mengirim nilai konfirmasi = 1.
        | Ini juga mencegah modal lama langsung menjalankan proses massal.
        |
        */
        if ($request->input('konfirmasi') !== '1') {
            return back()->withErrors([
                'kenaikan_kelas' =>
                'Konfirmasi kenaikan kelas belum diberikan.',
            ]);
        }

        $jumlahDiproses = 0;
        $jumlahLulus = 0;

        DB::transaction(function () use (
            &$jumlahDiproses,
            &$jumlahLulus
        ) {

            /*
|--------------------------------------------------------------------------
| Pengaman Kenaikan Kelas per Tahun Pelajaran
|--------------------------------------------------------------------------
*/

            $periodeAktif = PeriodeAkademik::query()
                ->where('status', 'Aktif')
                ->lockForUpdate()
                ->first();

            if (!$periodeAktif) {
                throw ValidationException::withMessages([
                    'kenaikan_kelas' =>
                    'Tidak ada periode semester aktif.',
                ]);
            }

            /*
|--------------------------------------------------------------------------
| Cek seluruh semester pada tahun pelajaran yang sama
|--------------------------------------------------------------------------
|
| Contoh:
| Ganjil 2026/2027
| Genap  2026/2027
|
| Kenaikan kelas hanya boleh dilakukan sekali
| pada tahun pelajaran 2026/2027.
|
*/

            $sudahDiproses =
                PeriodeAkademik::query()
                ->where(
                    'tahun_pelajaran',
                    $periodeAktif->tahun_pelajaran
                )
                ->whereNotNull(
                    'kenaikan_kelas_diproses_at'
                )
                ->exists();

            if ($sudahDiproses) {
                throw ValidationException::withMessages([
                    'kenaikan_kelas' =>
                    'Kenaikan kelas untuk tahun pelajaran '
                        . $periodeAktif->tahun_pelajaran
                        . ' sudah pernah diproses.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Ambil seluruh kelas yang mempunyai kelas berikutnya
            |--------------------------------------------------------------------------
            */

            $kelasPromosi = Kelas::query()
                ->with('kelasBerikutnya')
                ->whereNotNull('kelas_berikutnya_id')
                ->get()
                ->keyBy('id_kelas');

            /*
            |--------------------------------------------------------------------------
            | Kelas akhir / kelas 12
            |--------------------------------------------------------------------------
            |
            | Kelas 12 tidak mempunyai kelas berikutnya.
            | Santri aktif pada jenjang ini akan menjadi Lulus.
            |
            */

            $kelasAkhirIds = Kelas::query()
                ->where(function ($query) {
                    $query
                        ->where('nama_kelas', '12(1)')
                        ->orWhere('nama_kelas', '12(2)');
                })
                ->pluck('id_kelas');

            if ($kelasPromosi->isEmpty()) {
                throw ValidationException::withMessages([
                    'kenaikan_kelas' =>
                    'Mapping kelas berikutnya belum tersedia.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Snapshot santri sebelum proses
            |--------------------------------------------------------------------------
            |
            | Sangat penting:
            | daftar santri diambil SEKALI sebelum update.
            |
            | Jadi santri 7A yang dipindahkan ke 8A tidak akan ikut
            | dipindahkan lagi menjadi 9A pada proses yang sama.
            |
            */

            $santriDiproses = Santri::query()
                ->with([
                    'kelas',
                    'halaqah',
                ])
                ->where('status', 'Aktif')
                ->whereIn(
                    'kelas_id',
                    $kelasPromosi->keys()
                )
                ->lockForUpdate()
                ->get();

            // if ($santriDiproses->isEmpty()) {
            //     throw ValidationException::withMessages([
            //         'kenaikan_kelas' =>
            //         'Tidak ada santri aktif yang dapat dinaikkan kelas.',
            //     ]);
            // }

            $santriKelasAkhir = Santri::query()
                ->where('status', 'Aktif')
                ->whereIn(
                    'kelas_id',
                    $kelasAkhirIds
                )
                ->lockForUpdate()
                ->get();

            if (
                $santriDiproses->isEmpty()
                &&
                $santriKelasAkhir->isEmpty()
            ) {
                throw ValidationException::withMessages([
                    'kenaikan_kelas' =>
                    'Tidak ada santri aktif yang dapat diproses.',
                ]);
            }

            foreach ($santriDiproses as $santri) {

                /*
                |--------------------------------------------------------------------------
                | Simpan kelas asal sebelum santri di-update
                |--------------------------------------------------------------------------
                */

                $kelasAsalId = $santri->kelas_id;

                $kelasAsal =
                    $kelasPromosi->get($kelasAsalId);

                if (
                    !$kelasAsal ||
                    !$kelasAsal->kelasBerikutnya
                ) {
                    continue;
                }

                $kelasTujuan =
                    $kelasAsal->kelasBerikutnya;

                /*
                |--------------------------------------------------------------------------
                | Pertahankan Grade Tahfizh
                |--------------------------------------------------------------------------
                */

                $gradeSekarang =
                    strtoupper(
                        trim(
                            $santri->halaqah
                                ->grade_halaqah
                                ?? ''
                        )
                    );

                if (
                    !in_array(
                        $gradeSekarang,
                        ['A', 'B', 'C'],
                        true
                    )
                ) {
                    throw ValidationException::withMessages([
                        'kenaikan_kelas' =>
                        'Grade Tahfizh santri '
                            . $santri->nama_santri
                            . ' tidak valid.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Cari Halaqah tujuan dengan Grade yang sama
                |--------------------------------------------------------------------------
                */

                $halaqahTujuan = Halaqah::query()
                    ->where(
                        'kelas_id',
                        $kelasTujuan->id_kelas
                    )
                    ->where(
                        'grade_halaqah',
                        $gradeSekarang
                    )
                    ->first();

                if (!$halaqahTujuan) {
                    throw ValidationException::withMessages([
                        'kenaikan_kelas' =>
                        'Halaqah Grade '
                            . $gradeSekarang
                            . ' untuk kelas '
                            . $kelasTujuan->nama_kelas
                            . ' belum tersedia.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Cari Asrama tujuan
                |--------------------------------------------------------------------------
                */

                $asramaTujuan = Asrama::query()
                    ->where(
                        'kelas_id',
                        $kelasTujuan->id_kelas
                    )
                    ->where(
                        'status',
                        'Aktif'
                    )
                    ->first();

                if (!$asramaTujuan) {
                    throw ValidationException::withMessages([
                        'kenaikan_kelas' =>
                        'Asrama aktif untuk kelas '
                            . $kelasTujuan->nama_kelas
                            . ' belum tersedia.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Musyrif otomatis berdasarkan Asrama tujuan
                |--------------------------------------------------------------------------
                */

                $musyrifTujuan = Musyrif::query()
                    ->where(
                        'asrama_id',
                        $asramaTujuan->id_asrama
                    )
                    ->where(
                        'status',
                        'Aktif'
                    )
                    ->first();

                /*
                |--------------------------------------------------------------------------
                | Ambil tingkat kelas tujuan
                |--------------------------------------------------------------------------
                |
                | 8A     -> 8
                | 9B     -> 9
                | 10(1)  -> 10
                |
                */

                preg_match(
                    '/\d+/',
                    $kelasTujuan->nama_kelas,
                    $matches
                );

                $tingkatKelasTujuan =
                    $matches[0] ?? null;

                /*
                |--------------------------------------------------------------------------
                | Muhafizh otomatis
                |--------------------------------------------------------------------------
                |
                | Harus sesuai:
                | - tingkat kelas tujuan
                | - Grade Tahfizh santri
                |
                */

                $muhafizhTujuan = null;

                if ($tingkatKelasTujuan) {
                    $muhafizhTujuan = Muhafizh::query()
                        ->where(
                            'tingkat_kelas',
                            $tingkatKelasTujuan
                        )
                        ->where(
                            'grade_halaqah',
                            $gradeSekarang
                        )
                        ->where(
                            'status',
                            'Aktif'
                        )
                        ->orderBy('id_muhafizh')
                        ->first();
                }

                /*
                |--------------------------------------------------------------------------
                | Update santri
                |--------------------------------------------------------------------------
                |
                | Yang berubah:
                | - kelas
                | - halaqah
                | - asrama
                | - muhafizh
                | - musyrif
                |
                | Yang TIDAK berubah:
                | - Grade
                | - Juz aktif
                | - NIS
                | - Angkatan
                |
                */

                $santri->update([
                    'kelas_id' =>
                    $kelasTujuan->id_kelas,

                    'halaqah_id' =>
                    $halaqahTujuan->id_halaqah,

                    'asrama_id' =>
                    $asramaTujuan->id_asrama,

                    'muhafizh_id' =>
                    $muhafizhTujuan
                        ->id_muhafizh
                        ?? null,

                    'musyrif_id' =>
                    $musyrifTujuan
                        ->id_musyrif
                        ?? null,
                ]);

                $jumlahDiproses++;
            }

            /*
            |--------------------------------------------------------------------------
            | Kelulusan Santri Kelas 12
            |--------------------------------------------------------------------------
            */

            foreach ($santriKelasAkhir as $santriKelas12) {
                $santriKelas12->update([
                    'status' => 'Lulus',
                ]);

                $jumlahLulus++;
            }

            /*
            |--------------------------------------------------------------------------
            | Tandai kenaikan kelas sudah selesai diproses
            |--------------------------------------------------------------------------
            */

            $periodeAktif->update([
                'kenaikan_kelas_diproses_at' =>
                now(),
            ]);
        });

        $pesan = $jumlahDiproses
            . ' santri berhasil dinaikkan ke kelas berikutnya.';

        if ($jumlahLulus > 0) {
            $pesan .= ' '
                . $jumlahLulus
                . ' santri kelas 12 berhasil dinyatakan lulus.';
        }

        return redirect()
            ->route('santri.index')
            ->with(
                'success',
                $pesan
            );
    }

    public function getAsramaByKelas($kelasId)
    {
        $asrama = Asrama::where('kelas_id', $kelasId)
            ->where('status', 'Aktif')
            ->orderBy('nama_asrama', 'asc')
            ->get(['id_asrama', 'nama_asrama']);

        return response()->json($asrama);
    }

    public function destroy($id)
    {
        $this->pastikanPengasuhan();

        $santri = Santri::findOrFail($id);

        if ($santri->foto && Storage::disk('public')->exists($santri->foto)) {
            Storage::disk('public')->delete($santri->foto);
        }

        $santri->delete();

        return redirect()
            ->route('santri.index')
            ->with('success', 'Data santri berhasil dihapus.');
    }
}
