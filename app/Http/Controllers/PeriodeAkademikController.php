<?php

namespace App\Http\Controllers;

use App\Models\PeriodeAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeriodeAkademikController extends Controller
{
    private function pastikanPengelolaPeriode()
    {
        $role = strtolower(Auth::user()->role ?? '');

        if (!in_array($role, ['pengasuhan', 'kepala'])) {
            abort(403, 'Anda tidak memiliki akses untuk mengelola periode semester.');
        }
    }

    public function index(Request $request)
    {
        $this->pastikanPengelolaPeriode();

        $keyword = $request->keyword;

        $periodeAkademik = PeriodeAkademik::when($keyword, function ($query, $keyword) {
            $query->where('tahun_pelajaran', 'like', "%{$keyword}%")
                ->orWhere('semester', 'like', "%{$keyword}%")
                ->orWhere('status', 'like', "%{$keyword}%");
        })
            ->orderBy('tahun_pelajaran', 'desc')
            ->orderByRaw("FIELD(semester, 'Ganjil', 'Genap')")
            ->get();

        return view('periode-akademik.index', compact(
            'periodeAkademik',
            'keyword'
        ));
    }

    public function store(Request $request)
    {
        $this->pastikanPengelolaPeriode();

        $request->validate([
            'tahun_pelajaran' => 'required|max:20',
            'semester' => 'required|in:Ganjil,Genap',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        if ($request->status === 'Aktif') {
            PeriodeAkademik::where('status', 'Aktif')->update([
                'status' => 'Tidak Aktif',
            ]);
        }

        PeriodeAkademik::create($request->only([
            'tahun_pelajaran',
            'semester',
            'tanggal_mulai',
            'tanggal_selesai',
            'status',
        ]));

        return redirect()->route('periode-akademik.index')
            ->with('success', 'Periode semester berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $this->pastikanPengelolaPeriode();

        $periode = PeriodeAkademik::findOrFail($id);

        $request->validate([
            'tahun_pelajaran' => 'required|max:20',
            'semester' => 'required|in:Ganjil,Genap',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        if ($request->status === 'Aktif') {
            PeriodeAkademik::where('id_periode', '!=', $periode->id_periode)
                ->where('status', 'Aktif')
                ->update([
                    'status' => 'Tidak Aktif',
                ]);
        }

        $periode->update($request->only([
            'tahun_pelajaran',
            'semester',
            'tanggal_mulai',
            'tanggal_selesai',
            'status',
        ]));

        return redirect()->route('periode-akademik.index')
            ->with('success', 'Periode semester berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->pastikanPengelolaPeriode();

        $periode = PeriodeAkademik::findOrFail($id);
        $periode->delete();

        return redirect()->route('periode-akademik.index')
            ->with('success', 'Periode semester berhasil dihapus.');
    }
}
