<?php

namespace App\Http\Controllers;

use App\Models\PeriodeAkademik;
use App\Models\Santri;
use App\Models\SetoranTahfizh;
use App\Models\PelanggaranSantri;
use App\Models\PrestasiSantri;
use App\Models\PerizinanSantri;
use App\Models\PindahGrade;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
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

    private function hitungSisaPoin($totalNegatif, $totalPositif)
    {
        $poinAwal = 100;

        $sisaPoin = $poinAwal - $totalNegatif + $totalPositif;

        return max(min($sisaPoin, 100), 0);
    }

    public function index()
    {
        $periodeAktif = PeriodeAkademik::where('status', 'Aktif')->first();

        $tahunPelajaranAktif = $periodeAktif->tahun_pelajaran ?? date('Y') . '/' . (date('Y') + 1);
        $semesterAktif = $periodeAktif->semester ?? 'Ganjil';

        $tanggalMulaiPeriode = $periodeAktif->tanggal_mulai ?? null;
        $tanggalSelesaiPeriode = $periodeAktif->tanggal_selesai ?? null;

        $user = Auth::user();
        $role = $user->role ?? null;

        $asramaIdMusyrif = null;
        $muhafizhAktif = null;
        $scopeMuhafizhText = null;

        if ($user && $role === 'musyrif' && $user->musyrif) {
            $asramaIdMusyrif = $user->musyrif->asrama_id;
        }

        if ($user && $role === 'muhafizh' && $user->muhafizh) {
            $muhafizhAktif = $user->muhafizh;

            $scopeMuhafizhText = 'Kelas ' . ($muhafizhAktif->tingkat_kelas ?? '-')
                . ' - Grade ' . ($muhafizhAktif->grade_halaqah ?? '-')
                . ' - Kelompok ' . ($muhafizhAktif->kelompok_halaqah ?? '-');
        }

        $santriQuery = Santri::with(['kelas', 'halaqah', 'pelanggaranSantri', 'prestasiSantri'])
            ->where('status', 'Aktif');

        if ($role === 'musyrif') {
            if ($asramaIdMusyrif) {
                $santriQuery->where('asrama_id', $asramaIdMusyrif);
            } else {
                $santriQuery->whereRaw('1 = 0');
            }
        }

        if ($role === 'muhafizh') {
            if ($muhafizhAktif) {
                $this->terapkanScopeMuhafizh($santriQuery, $muhafizhAktif);
            } else {
                $santriQuery->whereRaw('1 = 0');
            }
        }

        $santri = $santriQuery->get();
        $santriIds = $santri->pluck('id_santri')->toArray();

        $totalSantri = $santri->count();
        $totalSantriBelumPunyaMuhafizh = 0;

        if ($role === 'pengasuhan') {
            $totalSantriBelumPunyaMuhafizh = Santri::where('status', 'Aktif')
                ->whereNull('muhafizh_id')
                ->count();
        }

        $totalSetoranTahfizh = SetoranTahfizh::when(in_array($role, ['musyrif', 'muhafizh']), function ($query) use ($santriIds) {
            $query->whereIn('santri_id', $santriIds);
        })
            ->count();

        $totalPelanggaran = PelanggaranSantri::where('tahun_pelajaran', $tahunPelajaranAktif)
            ->when($tanggalMulaiPeriode && $tanggalSelesaiPeriode, function ($query) use ($tanggalMulaiPeriode, $tanggalSelesaiPeriode) {
                $query->whereBetween('tanggal', [$tanggalMulaiPeriode, $tanggalSelesaiPeriode]);
            })
            ->when(in_array($role, ['musyrif', 'muhafizh']), function ($query) use ($santriIds) {
                $query->whereIn('santri_id', $santriIds);
            })
            ->count();

        $totalPrestasi = PrestasiSantri::where('tahun_pelajaran', $tahunPelajaranAktif)
            ->when($tanggalMulaiPeriode && $tanggalSelesaiPeriode, function ($query) use ($tanggalMulaiPeriode, $tanggalSelesaiPeriode) {
                $query->whereBetween('tanggal', [$tanggalMulaiPeriode, $tanggalSelesaiPeriode]);
            })
            ->when(in_array($role, ['musyrif', 'muhafizh']), function ($query) use ($santriIds) {
                $query->whereIn('santri_id', $santriIds);
            })
            ->count();

        $totalPerluTindakLanjut = $santri->filter(function ($item) use ($tahunPelajaranAktif, $tanggalMulaiPeriode, $tanggalSelesaiPeriode) {
            $totalNegatif = PelanggaranSantri::where('santri_id', $item->id_santri)
                ->where('tahun_pelajaran', $tahunPelajaranAktif)
                ->when($tanggalMulaiPeriode && $tanggalSelesaiPeriode, function ($query) use ($tanggalMulaiPeriode, $tanggalSelesaiPeriode) {
                    $query->whereBetween('tanggal', [$tanggalMulaiPeriode, $tanggalSelesaiPeriode]);
                })
                ->sum('poin_negatif');

            $totalPositif = PrestasiSantri::where('santri_id', $item->id_santri)
                ->where('tahun_pelajaran', $tahunPelajaranAktif)
                ->when($tanggalMulaiPeriode && $tanggalSelesaiPeriode, function ($query) use ($tanggalMulaiPeriode, $tanggalSelesaiPeriode) {
                    $query->whereBetween('tanggal', [$tanggalMulaiPeriode, $tanggalSelesaiPeriode]);
                })
                ->sum('poin_positif');

            $sisaPoin = $this->hitungSisaPoin($totalNegatif, $totalPositif);

            return $sisaPoin < 80;
        })->count();

        $setoranTerbaru = SetoranTahfizh::with(['santri', 'surah'])
            ->when(in_array($role, ['musyrif', 'muhafizh']), function ($query) use ($santriIds) {
                $query->whereIn('santri_id', $santriIds);
            })
            ->orderByDesc('tanggal_setoran')
            ->orderByDesc('id_setoran')
            ->limit(5)
            ->get();

        $pelanggaranTerbaru = collect();

        if (in_array($role, ['pengasuhan', 'musyrif'])) {
            $pelanggaranTerbaru = PelanggaranSantri::with(['santri', 'jenisPelanggaran'])
                ->where('tahun_pelajaran', $tahunPelajaranAktif)
                ->when($tanggalMulaiPeriode && $tanggalSelesaiPeriode, function ($query) use ($tanggalMulaiPeriode, $tanggalSelesaiPeriode) {
                    $query->whereBetween('tanggal', [$tanggalMulaiPeriode, $tanggalSelesaiPeriode]);
                })
                ->when($role === 'musyrif', function ($query) use ($santriIds) {
                    $query->whereIn('santri_id', $santriIds);
                })
                ->orderByDesc('tanggal')
                ->orderByDesc('id_pelanggaran')
                ->limit(5)
                ->get();
        }

        $totalPerizinan = 0;

        if (in_array($role, ['musyrif', 'ketua_rayon'])) {
            $totalPerizinan = PerizinanSantri::when($role === 'musyrif', function ($query) use ($santriIds) {
                $query->whereIn('santri_id', $santriIds);
            })
                ->count();
        }

        $totalIzinDiajukan = 0;

        if (in_array($role, ['pengasuhan', 'musyrif', 'ketua_rayon'])) {
            $totalIzinDiajukan = PerizinanSantri::where('status_izin', 'Diajukan')
                ->when($role === 'musyrif', function ($query) use ($santriIds) {
                    $query->whereIn('santri_id', $santriIds);
                })
                ->count();
        }

        $totalIzinAktif = 0;

        if (in_array($role, ['pengasuhan', 'musyrif', 'ketua_rayon'])) {
            $totalIzinAktif = PerizinanSantri::whereIn(
                'status_izin',
                ['Diajukan', 'Divalidasi Ketua Rayon', 'Disetujui']
            )
                ->when($role === 'musyrif', function ($query) use ($santriIds) {
                    $query->whereIn('santri_id', $santriIds);
                })
                ->count();
        }

        $perizinanTerbaru = collect();

        if (in_array($role, ['pengasuhan', 'musyrif', 'ketua_rayon'])) {
            $perizinanTerbaru = PerizinanSantri::with(['santri.kelas'])
                ->when($role === 'musyrif', function ($query) use ($santriIds) {
                    $query->whereIn('santri_id', $santriIds);
                })
                ->orderByDesc('tanggal_mulai')
                ->orderByDesc('id_perizinan')
                ->limit(5)
                ->get();
        }

        $totalMutasiGrade = PindahGrade::count();

        $mutasiGradeMasuk = collect();

        if ($role === 'muhafizh' && $muhafizhAktif) {
            $mutasiGradeMasuk = PindahGrade::with([
                'santri.kelas',
                'santri.setoranTahfizh',
                'halaqahLama',
                'halaqahBaru',
                'muhafizhLama',
                'muhafizhBaru',
                'pembuat',
            ])
                ->where('muhafizh_baru_id', $muhafizhAktif->id_muhafizh)
                ->when($tanggalMulaiPeriode && $tanggalSelesaiPeriode, function ($query) use ($tanggalMulaiPeriode, $tanggalSelesaiPeriode) {
                    $query->whereBetween('tanggal_pindah', [$tanggalMulaiPeriode, $tanggalSelesaiPeriode]);
                })
                ->whereDoesntHave('santri.setoranTahfizh', function ($query) {
                    $query->whereColumn('tanggal_setoran', '>=', 'pindah_grade.tanggal_pindah');
                })
                ->orderByDesc('tanggal_pindah')
                ->orderByDesc('id_pindah_grade')
                ->get();
        }

        return view('dashboard', compact(
            'periodeAktif',
            'tahunPelajaranAktif',
            'semesterAktif',
            'role',
            'scopeMuhafizhText',
            'totalSantri',
            'totalSetoranTahfizh',
            'totalPelanggaran',
            'totalPrestasi',
            'totalPerluTindakLanjut',
            'setoranTerbaru',
            'pelanggaranTerbaru',
            'totalPerizinan',
            'totalIzinDiajukan',
            'totalIzinAktif',
            'perizinanTerbaru',
            'totalSantriBelumPunyaMuhafizh',
            'totalMutasiGrade',
            'mutasiGradeMasuk',
        ));
    }
}
