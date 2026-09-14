<?php

namespace App\Http\Controllers;

use App\Models\PeriodeAkademik;
use App\Models\PindahGrade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PindahGradeController extends Controller
{
    private function pastikanAksesRiwayat(): void
    {
        $role = strtolower(
            Auth::user()->role ?? ''
        );

        if ($role !== 'waka_tahfizh') {
            abort(
                403,
                'Hanya Waka Tahfizh yang dapat melihat Riwayat Mutasi Grade.'
            );
        }
    }

    public function index(Request $request)
    {
        $this->pastikanAksesRiwayat();

        $keyword = trim(
            (string) $request->get('keyword', '')
        );

        $periodeAktif = PeriodeAkademik::query()
            ->where('status', 'Aktif')
            ->first();

        $semester =
            $periodeAktif->semester ?? '-';

        $tahunPelajaran =
            $periodeAktif->tahun_pelajaran ?? '-';

        $riwayat = PindahGrade::with([
            'santri',
            'kelas',

            'halaqahLama',
            'halaqahBaru',

            'muhafizhLama',
            'muhafizhBaru',

            'evaluasiGrade',
            'pembuat',
        ])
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
            ->orderByDesc('tanggal_pindah')
            ->orderByDesc('id_pindah_grade')
            ->paginate(15)
            ->withQueryString();

        return view(
            'pindah-grade.index',
            compact(
                'riwayat',
                'keyword',
                'periodeAktif',
                'semester',
                'tahunPelajaran',
            )
        );
    }
}
