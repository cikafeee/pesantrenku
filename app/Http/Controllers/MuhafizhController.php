<?php

namespace App\Http\Controllers;

use App\Models\Muhafizh;
use App\Models\Halaqah;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MuhafizhController extends Controller
{
    private function bolehLihatMuhafizh(): bool
    {
        $role = strtolower(Auth::user()->role ?? '');

        return in_array(
            $role,
            [
                'pengasuhan',
                'kepala',
                'waka_tahfizh',
            ],
            true
        );
    }

    private function pastikanPengelolaMuhafizh(): void
    {
        $role = strtolower(Auth::user()->role ?? '');

        if (
            ! in_array(
                $role,
                [
                    'pengasuhan',
                    'waka_tahfizh',
                ],
                true
            )
        ) {
            abort(
                403,
                'Hanya Bagian Pengasuhan dan Waka Tahfizh yang dapat mengelola data muhafizh.'
            );
        }
    }

    public function index(Request $request)
    {
        if (!$this->bolehLihatMuhafizh()) {
            abort(403, 'Anda tidak memiliki akses ke data muhafizh.');
        }

        $keyword = $request->keyword;

        $muhafizh = Muhafizh::withCount([
            'santri as jumlah_santri_aktif' => function ($query) {
                $query->where('status', 'Aktif');
            }
        ])
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_muhafizh', 'like', '%' . $keyword . '%')
                        ->orWhere('tingkat_kelas', 'like', '%' . $keyword . '%')
                        ->orWhere('grade_halaqah', 'like', '%' . $keyword . '%')
                        ->orWhere('kelompok_halaqah', 'like', '%' . $keyword . '%')
                        ->orWhere('no_hp', 'like', '%' . $keyword . '%')
                        ->orWhere('status', 'like', '%' . $keyword . '%');
                });
            })
            ->orderByRaw("CAST(tingkat_kelas AS UNSIGNED) ASC")
            ->orderBy('grade_halaqah', 'asc')
            ->orderBy('kelompok_halaqah', 'asc')
            ->orderBy('nama_muhafizh', 'asc')
            ->get();

        $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();

        $tingkatKelas = Kelas::selectRaw("
        CASE
            WHEN nama_kelas LIKE '10%' THEN '10'
            WHEN nama_kelas LIKE '11%' THEN '11'
            WHEN nama_kelas LIKE '12%' THEN '12'
            WHEN nama_kelas LIKE '7%' THEN '7'
            WHEN nama_kelas LIKE '8%' THEN '8'
            WHEN nama_kelas LIKE '9%' THEN '9'
            ELSE nama_kelas
        END as tingkat_kelas
    ")
            ->groupBy('tingkat_kelas')
            ->orderByRaw("CAST(tingkat_kelas AS UNSIGNED) ASC")
            ->get();

        $halaqah = Halaqah::with('kelas')
            ->orderBy('kelas_id', 'asc')
            ->orderBy('grade_halaqah', 'asc')
            ->orderBy('nama_halaqah', 'asc')
            ->get();

        return view('muhafizh.index', compact(
            'muhafizh',
            'keyword',
            'kelas',
            'halaqah',
            'tingkatKelas'
        ));
    }

    public function store(Request $request)
    {
        $this->pastikanPengelolaMuhafizh();

        $request->validate([
            'nama_muhafizh' => 'required|string|max:100',
            'tingkat_kelas' => 'required|string|max:10',
            'grade_halaqah' => 'required|in:A,B,C',
            'kelompok_halaqah' => 'required|string|max:100',
            'kapasitas_santri' => 'nullable|integer|min:1|max:100',
            'no_hp' => 'nullable|string|max:20',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        $duplikatMuhafizh = Muhafizh::where('tingkat_kelas', $request->tingkat_kelas)
            ->where('grade_halaqah', $request->grade_halaqah)
            ->where('kelompok_halaqah', $request->kelompok_halaqah)
            ->where('status', 'Aktif')
            ->exists();

        if ($request->status === 'Aktif' && $duplikatMuhafizh) {
            return back()
                ->withErrors([
                    'kelompok_halaqah' => 'Kelompok halaqah untuk jenjang dan grade ini sudah memiliki muhafizh aktif.'
                ])
                ->withInput();
        }

        Muhafizh::create([
            'nama_muhafizh' => $request->nama_muhafizh,
            'tingkat_kelas' => $request->tingkat_kelas,
            'grade_halaqah' => $request->grade_halaqah,
            'kelompok_halaqah' => $request->kelompok_halaqah,
            'kapasitas_santri' => $request->kapasitas_santri,
            'kelas_id' => null,
            'halaqah_id' => null,
            'no_hp' => $request->no_hp,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('muhafizh.index')
            ->with('success', 'Data muhafizh berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $this->pastikanPengelolaMuhafizh();

        $muhafizh = Muhafizh::findOrFail($id);

        $request->validate([
            'nama_muhafizh' => 'required|string|max:100',
            'tingkat_kelas' => 'required|string|max:10',
            'grade_halaqah' => 'required|in:A,B,C',
            'kelompok_halaqah' => 'required|string|max:100',
            'kapasitas_santri' => 'nullable|integer|min:1|max:100',
            'no_hp' => 'nullable|string|max:20',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        $duplikatMuhafizh = Muhafizh::where('tingkat_kelas', $request->tingkat_kelas)
            ->where('grade_halaqah', $request->grade_halaqah)
            ->where('kelompok_halaqah', $request->kelompok_halaqah)
            ->where('status', 'Aktif')
            ->where('id_muhafizh', '!=', $id)
            ->exists();

        if ($request->status === 'Aktif' && $duplikatMuhafizh) {
            return back()
                ->withErrors([
                    'kelompok_halaqah' => 'Kelompok halaqah untuk jenjang dan grade ini sudah memiliki muhafizh aktif.'
                ])
                ->withInput();
        }

        $muhafizh->update([
            'nama_muhafizh' => $request->nama_muhafizh,
            'tingkat_kelas' => $request->tingkat_kelas,
            'grade_halaqah' => $request->grade_halaqah,
            'kelompok_halaqah' => $request->kelompok_halaqah,
            'kapasitas_santri' => $request->kapasitas_santri,
            'kelas_id' => null,
            'halaqah_id' => null,
            'no_hp' => $request->no_hp,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('muhafizh.index')
            ->with('success', 'Data muhafizh berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->pastikanPengelolaMuhafizh();

        $muhafizh = Muhafizh::findOrFail($id);
        $muhafizh->delete();

        return redirect()
            ->route('muhafizh.index')
            ->with('success', 'Data muhafizh berhasil dihapus.');
    }
}
