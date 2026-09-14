<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Santri;
use App\Models\PelanggaranSantri;
use App\Models\PrestasiSantri;
use App\Models\TindakLanjutKedisiplinan;
use App\Models\Kelas;
use App\Models\PeriodeAkademik;

class RekapKedisiplinanController extends Controller
{
    private function pastikanAksesRekapKedisiplinan()
    {
        $role = strtolower(Auth::user()->role ?? '');

        if (!in_array($role, ['pengasuhan', 'musyrif'])) {
            abort(403, 'Anda tidak memiliki akses ke rekap kedisiplinan.');
        }
    }

    private function hitungSisaPoin($totalNegatif, $totalPositif)
    {
        $poinAwal = 100;

        $sisaPoin = $poinAwal - $totalNegatif + $totalPositif;

        return max(min($sisaPoin, 100), 0);
    }

    public function index(Request $request)
    {
        $this->pastikanAksesRekapKedisiplinan();

        $keyword = $request->keyword;
        $kelasId = $request->kelas_id;
        $statusTindakLanjut = $request->status_tindak_lanjut;

        $periodeAktif = PeriodeAkademik::where('status', 'Aktif')->first();

        $periodeId = $request->periode_id;

        $periodeDipilih = $periodeId
            ? PeriodeAkademik::where('id_periode', $periodeId)->first()
            : $periodeAktif;

        $semester = $periodeDipilih->semester ?? 'Ganjil';
        $tahunPelajaran = $periodeDipilih->tahun_pelajaran ?? '2026/2027';
        $periodeId = $periodeDipilih->id_periode ?? null;

        $tanggalMulaiPeriode = $periodeDipilih->tanggal_mulai ?? null;
        $tanggalSelesaiPeriode = $periodeDipilih->tanggal_selesai ?? null;

        $isPeriodeAktifDipilih =
            $periodeAktif &&
            $periodeDipilih &&
            (int) $periodeAktif->id_periode === (int) $periodeDipilih->id_periode;

        $periodeAkademik = PeriodeAkademik::orderBy('tahun_pelajaran', 'desc')
            ->orderByRaw("FIELD(semester, 'Ganjil', 'Genap')")
            ->get();

        $kelas = Kelas::urutNatural()->get();
        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        $santri = $santri = Santri::with(['kelas', 'asrama.kelas'])
            ->where('status', 'Aktif')
            ->when($role === 'musyrif', function ($query) use ($user) {
                if ($user->musyrif && $user->musyrif->asrama_id) {
                    $query->where('asrama_id', $user->musyrif->asrama_id);
                } else {
                    $query->whereRaw('1 = 0');
                }
            })
            ->when($kelasId, function ($query) use ($kelasId) {
                $query->where('kelas_id', $kelasId);
            })
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_santri', 'like', "%{$keyword}%")
                        ->orWhere('nis', 'like', "%{$keyword}%")
                        ->orWhereHas('kelas', function ($kelasQuery) use ($keyword) {
                            $kelasQuery->where('nama_kelas', 'like', "%{$keyword}%");
                        })
                        ->orWhereHas('asrama', function ($asramaQuery) use ($keyword) {
                            $asramaQuery->where('nama_asrama', 'like', "%{$keyword}%");
                        });
                });
            })
            ->orderBy('nama_santri', 'asc')
            ->get();

        $rekap = $santri->map(function ($item) use (
            $tahunPelajaran,
            $tanggalMulaiPeriode,
            $tanggalSelesaiPeriode
        ) {

            /*
                |--------------------------------------------------------------------------
                | Rekap Pelanggaran
                |--------------------------------------------------------------------------
                |
                | Selain menghitung total poin negatif, ambil juga waktu perubahan
                | terakhir. updated_at digunakan agar penambahan maupun edit data
                | dapat memengaruhi urutan Rekap Kedisiplinan.
                |
                */
            $rekapPelanggaran = PelanggaranSantri::where(
                'santri_id',
                $item->id_santri
            )
                ->where(
                    'tahun_pelajaran',
                    $tahunPelajaran
                )
                ->when(
                    $tanggalMulaiPeriode && $tanggalSelesaiPeriode,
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
                ->selectRaw('
                        COALESCE(SUM(poin_negatif), 0) as total_negatif,
                        MAX(updated_at) as aktivitas_terakhir
                    ')
                ->first();

            $totalNegatif = (int) (
                $rekapPelanggaran->total_negatif ?? 0
            );

            $aktivitasPelanggaran =
                $rekapPelanggaran->aktivitas_terakhir ?? null;


            /*
                |--------------------------------------------------------------------------
                | Rekap Prestasi
                |--------------------------------------------------------------------------
                */
            $rekapPrestasi = PrestasiSantri::where(
                'santri_id',
                $item->id_santri
            )
                ->where(
                    'tahun_pelajaran',
                    $tahunPelajaran
                )
                ->when(
                    $tanggalMulaiPeriode && $tanggalSelesaiPeriode,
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
                ->selectRaw('
                        COALESCE(SUM(poin_positif), 0) as total_positif,
                        MAX(updated_at) as aktivitas_terakhir
                    ')
                ->first();

            $totalPositif = (int) (
                $rekapPrestasi->total_positif ?? 0
            );

            $aktivitasPrestasi =
                $rekapPrestasi->aktivitas_terakhir ?? null;


            /*
                |--------------------------------------------------------------------------
                | Perhitungan Sisa Poin
                |--------------------------------------------------------------------------
                */
            $poinAwal = 100;

            $sisaPoin = $this->hitungSisaPoin(
                $totalNegatif,
                $totalPositif
            );


            /*
                |--------------------------------------------------------------------------
                | Data Tindak Lanjut
                |--------------------------------------------------------------------------
                |
                | Diambil sekali, kemudian digunakan untuk menentukan:
                | - tindak lanjut terakhir
                | - tindak lanjut yang masih dalam proses
                | - aktivitas tindak lanjut terbaru
                |
                */
            $dataTindakLanjut = TindakLanjutKedisiplinan::where(
                'santri_id',
                $item->id_santri
            )
                ->where(
                    'tahun_pelajaran',
                    $tahunPelajaran
                )
                ->when(
                    $tanggalMulaiPeriode && $tanggalSelesaiPeriode,
                    function ($query) use (
                        $tanggalMulaiPeriode,
                        $tanggalSelesaiPeriode
                    ) {
                        $query->whereBetween(
                            'tanggal_tindak_lanjut',
                            [
                                $tanggalMulaiPeriode,
                                $tanggalSelesaiPeriode,
                            ]
                        );
                    }
                )
                ->orderByDesc('tanggal_tindak_lanjut')
                ->orderByDesc('id_tindak_lanjut')
                ->get();

            $tindakLanjutTerakhir =
                $dataTindakLanjut->first();

            $tindakLanjutDalamProses =
                $dataTindakLanjut
                ->firstWhere('status', 'Dalam Proses');

            $aktivitasTindakLanjut =
                $dataTindakLanjut->max('updated_at');


            /*
                |--------------------------------------------------------------------------
                | Status Pelaksanaan
                |--------------------------------------------------------------------------
                */
            if ($sisaPoin >= 80) {
                $statusPelaksanaan = 'Tidak Diperlukan';
            } elseif ($tindakLanjutDalamProses) {
                $statusPelaksanaan = 'Dalam Proses';
            } else {
                $statusPelaksanaan = 'Perlu Tindak Lanjut';
            }


            /*
                |--------------------------------------------------------------------------
                | Aktivitas Kedisiplinan Terakhir
                |--------------------------------------------------------------------------
                |
                | Dibandingkan antara:
                | 1. Pelanggaran terakhir ditambah/diubah
                | 2. Prestasi terakhir ditambah/diubah
                | 3. Tindak lanjut terakhir ditambah/diubah
                |
                */
            $aktivitasTerakhir = collect([
                $aktivitasPelanggaran,
                $aktivitasPrestasi,
                $aktivitasTindakLanjut,
            ])
                ->filter()
                ->map(function ($waktu) {
                    return strtotime((string) $waktu);
                })
                ->max();


            return [
                'santri' => $item,
                'poin_awal' => $poinAwal,
                'total_negatif' => $totalNegatif,
                'total_positif' => $totalPositif,
                'sisa_poin' => $sisaPoin,
                'poin_akhir' => $sisaPoin,

                'status' =>
                $this->getStatusTindakLanjut($sisaPoin),

                'tindak_lanjut_terakhir' =>
                $tindakLanjutTerakhir,

                'status_pelaksanaan' =>
                $statusPelaksanaan,

                'ada_data_periode' =>
                $totalNegatif > 0
                    || $totalPositif > 0
                    || $tindakLanjutTerakhir !== null,

                /*
                     * Digunakan khusus untuk sorting halaman rekap.
                     */
                'aktivitas_terakhir' =>
                $aktivitasTerakhir,
            ];
        });

        if (!$isPeriodeAktifDipilih) {
            $rekap = $rekap->filter(function ($item) {
                return $item['ada_data_periode'];
            })->values();
        }

        if ($statusTindakLanjut) {
            $rekap = $rekap->filter(function ($item) use ($statusTindakLanjut) {
                if ($statusTindakLanjut === 'Perlu Tindak Lanjut') {
                    return $item['sisa_poin'] < 80;
                }

                return $item['status'] === $statusTindakLanjut;
            })->values();
        }

        /*
|--------------------------------------------------------------------------
| Urutkan Berdasarkan Aktivitas Terbaru
|--------------------------------------------------------------------------
|
| Santri dengan perubahan data kedisiplinan terbaru ditempatkan
| paling atas. Santri yang belum memiliki aktivitas kedisiplinan
| ditempatkan di bawah dan diurutkan berdasarkan nama.
|
*/
        $rekap = $rekap
            ->sort(function ($a, $b) {

                $waktuA =
                    $a['aktivitas_terakhir'] ?? 0;

                $waktuB =
                    $b['aktivitas_terakhir'] ?? 0;

                if ($waktuA === $waktuB) {
                    return strcasecmp(
                        $a['santri']->nama_santri,
                        $b['santri']->nama_santri
                    );
                }

                return $waktuB <=> $waktuA;
            })
            ->values();

        $totalSantri = $rekap->count();
        $totalPoinNegatif = $rekap->sum('total_negatif');
        $totalPoinPositif = $rekap->sum('total_positif');
        $totalPerluTindakLanjut = $rekap->filter(function ($item) {
            return $item['sisa_poin'] < 80;
        })->count();

        return view('rekap-kedisiplinan.index', compact(
            'rekap',
            'keyword',
            'kelas',
            'kelasId',
            'periodeAkademik',
            'periodeDipilih',
            'periodeId',
            'semester',
            'tahunPelajaran',
            'statusTindakLanjut',
            'totalSantri',
            'totalPoinNegatif',
            'totalPoinPositif',
            'totalPerluTindakLanjut',
            'role',
        ));
    }

    private function getStatusTindakLanjut($sisaPoin)
    {
        if ($sisaPoin <= 0) {
            return 'Drop Out';
        }

        if ($sisaPoin <= 19) {
            return 'SP 3';
        }

        if ($sisaPoin <= 39) {
            return 'SP 2';
        }

        if ($sisaPoin <= 59) {
            return 'SP 1';
        }

        if ($sisaPoin <= 79) {
            return 'Peringatan ke-1';
        }

        return 'Aman';
    }

    public function show(Request $request, $santri)
    {
        $this->pastikanAksesRekapKedisiplinan();

        $periodeAktif = PeriodeAkademik::where('status', 'Aktif')->first();

        $periodeId = $request->periode_id;

        $periodeDipilih = $periodeId
            ? PeriodeAkademik::where('id_periode', $periodeId)->first()
            : $periodeAktif;

        $semester = $periodeDipilih->semester ?? 'Ganjil';
        $tahunPelajaran = $periodeDipilih->tahun_pelajaran ?? '2026/2027';
        $periodeId = $periodeDipilih->id_periode ?? null;

        $tanggalMulaiPeriode = $periodeDipilih->tanggal_mulai ?? null;
        $tanggalSelesaiPeriode = $periodeDipilih->tanggal_selesai ?? null;

        $santri = Santri::with(['kelas', 'halaqah', 'asrama'])->findOrFail($santri);
        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        if ($role === 'musyrif') {
            if (!$user->musyrif || !$user->musyrif->asrama_id) {
                abort(403, 'Akun Musyrif belum terhubung dengan asrama.');
            }

            if ((int) $santri->asrama_id !== (int) $user->musyrif->asrama_id) {
                abort(403, 'Anda tidak memiliki akses untuk melihat rekap santri ini.');
            }
        }

        $pelanggaran = PelanggaranSantri::with('jenisPelanggaran')
            ->where('santri_id', $santri->id_santri)
            ->where('tahun_pelajaran', $tahunPelajaran)
            ->when($tanggalMulaiPeriode && $tanggalSelesaiPeriode, function ($query) use ($tanggalMulaiPeriode, $tanggalSelesaiPeriode) {
                $query->whereBetween('tanggal', [$tanggalMulaiPeriode, $tanggalSelesaiPeriode]);
            })
            ->orderBy('tanggal', 'desc')
            ->get();

        $prestasi = PrestasiSantri::with('jenisPrestasi')
            ->where('santri_id', $santri->id_santri)
            ->where('tahun_pelajaran', $tahunPelajaran)
            ->when($tanggalMulaiPeriode && $tanggalSelesaiPeriode, function ($query) use ($tanggalMulaiPeriode, $tanggalSelesaiPeriode) {
                $query->whereBetween('tanggal', [$tanggalMulaiPeriode, $tanggalSelesaiPeriode]);
            })
            ->orderBy('tanggal', 'desc')
            ->get();

        $totalNegatif = $pelanggaran->sum('poin_negatif');
        $totalPositif = $prestasi->sum('poin_positif');
        $poinAwal = 100;
        $sisaPoin = $this->hitungSisaPoin($totalNegatif, $totalPositif);
        $poinAkhir = $sisaPoin;

        $tindakLanjut = TindakLanjutKedisiplinan::with(['pengaju', 'penindakLanjut'])
            ->where('santri_id', $santri->id_santri)
            ->where('tahun_pelajaran', $tahunPelajaran)
            ->when($tanggalMulaiPeriode && $tanggalSelesaiPeriode, function ($query) use ($tanggalMulaiPeriode, $tanggalSelesaiPeriode) {
                $query->whereBetween('tanggal_tindak_lanjut', [$tanggalMulaiPeriode, $tanggalSelesaiPeriode]);
            })
            ->orderByDesc('tanggal_tindak_lanjut')
            ->orderByDesc('id_tindak_lanjut')
            ->get();

        $tindakLanjutDalamProses = $tindakLanjut
            ->where('status', 'Dalam Proses')
            ->first();

        $tindakLanjutTerakhir = $tindakLanjut->first();

        $tindakLanjutSelesai = $tindakLanjut
            ->where('status', 'Selesai')
            ->first();

        $bolehTindakLanjut = $sisaPoin < 80;

        $status = $this->getStatusTindakLanjut($poinAkhir);

        return view('rekap-kedisiplinan.show', [
            'santri' => $santri,
            'pelanggaran' => $pelanggaran,
            'prestasi' => $prestasi,
            'poinAwal' => $poinAwal,
            'totalNegatif' => $totalNegatif,
            'totalPositif' => $totalPositif,
            'sisaPoin' => $sisaPoin,
            'poinAkhir' => $poinAkhir,
            'status' => $status,
            'statusTindakLanjut' => $status,
            'tahunPelajaran' => $tahunPelajaran,
            'semester' => $semester,
            'periodeId' => $periodeId,
            'periodeDipilih' => $periodeDipilih,
            'tindakLanjut' => $tindakLanjut,
            'role' => $role,
            'tindakLanjutDalamProses' => $tindakLanjutDalamProses,
            'tindakLanjutTerakhir' => $tindakLanjutTerakhir,
            'tindakLanjutSelesai' => $tindakLanjutSelesai,
            'bolehTindakLanjut' => $bolehTindakLanjut,
        ]);
    }
}
