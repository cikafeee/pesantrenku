<?php

namespace App\Http\Controllers;

use App\Models\Musyrif;
use App\Models\Asrama;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MusyrifController extends Controller
{
    private function bolehLihatMusyrif()
    {
        $role = strtolower(Auth::user()->role ?? '');

        return in_array($role, [
            'pengasuhan',
            'kepala',
            'ketua_rayon',
        ]);
    }

    private function pastikanPengasuhan()
    {
        $role = strtolower(Auth::user()->role ?? '');

        if ($role !== 'pengasuhan') {
            abort(403, 'Hanya Bagian Pengasuhan yang dapat mengelola data musyrif.');
        }
    }

    private function pastikanPengelolaMusyrif()
    {
        $role = strtolower(Auth::user()->role ?? '');

        if (!in_array($role, ['pengasuhan', 'ketua_rayon'])) {
            abort(
                403,
                'Hanya Bagian Pengasuhan dan Ketua Rayon yang dapat menambah atau mengubah data musyrif.'
            );
        }
    }

    public function index(Request $request)
    {
        if (!$this->bolehLihatMusyrif()) {
            abort(403, 'Anda tidak memiliki akses ke data musyrif.');
        }

        $keyword = $request->keyword;

        $musyrif = Musyrif::query()
            ->with([
                'asrama.kelas'
            ])
            ->when(
                $keyword !== '',
                function ($query) use ($keyword) {
                    $query->where(
                        function ($subQuery) use ($keyword) {
                            $subQuery
                                ->where(
                                    'nama_musyrif',
                                    'like',
                                    "%{$keyword}%"
                                )
                                ->orWhereHas(
                                    'asrama',
                                    function ($asramaQuery) use ($keyword) {
                                        $asramaQuery->where(
                                            'nama_asrama',
                                            'like',
                                            "%{$keyword}%"
                                        );
                                    }
                                );
                        }
                    );
                }
            )
            ->leftJoin(
                'asrama',
                'musyrif.asrama_id',
                '=',
                'asrama.id_asrama'
            )
            ->select('musyrif.*')
            ->orderByRaw(
                "CAST(asrama.nama_asrama AS UNSIGNED) ASC"
            )
            ->orderBy(
                'musyrif.nama_musyrif',
                'asc'
            )
            ->get();

        $asrama = Asrama::with('kelas')
            ->where('status', 'Aktif')
            ->orderByRaw("CASE WHEN kelas_id IS NULL THEN 1 ELSE 0 END")
            ->orderBy('kelas_id', 'asc')
            ->orderBy('nama_asrama', 'asc')
            ->get();

        return view('musyrif.index', compact(
            'musyrif',
            'keyword',
            'asrama'
        ));
    }

    public function store(Request $request)
    {
        $this->pastikanPengelolaMusyrif();

        $request->validate([
            'nama_musyrif' => 'required|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'status' => 'required|in:Aktif,Nonaktif',
            'asrama_id' => 'nullable|exists:asrama,id_asrama',
        ]);

        if ($request->status === 'Aktif' && $request->filled('asrama_id')) {
            $asramaSudahDipakai = Musyrif::where('asrama_id', $request->asrama_id)
                ->where('status', 'Aktif')
                ->exists();

            if ($asramaSudahDipakai) {
                return back()
                    ->withErrors([
                        'asrama_id' => 'Asrama ini sudah memiliki musyrif aktif. Nonaktifkan musyrif lama terlebih dahulu jika ingin mengganti.'
                    ])
                    ->withInput();
            }
        }

        Musyrif::create([
            'nama_musyrif' => $request->nama_musyrif,
            'no_hp' => $request->no_hp,
            'status' => $request->status,
            'asrama_id' => $request->asrama_id,
        ]);

        return redirect()
            ->route('musyrif.index')
            ->with('success', 'Data musyrif berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $this->pastikanPengelolaMusyrif();

        $musyrif = Musyrif::findOrFail($id);

        $request->validate([
            'nama_musyrif' => 'required|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'status' => 'required|in:Aktif,Nonaktif',
            'asrama_id' => 'nullable|exists:asrama,id_asrama',
        ]);

        if ($request->status === 'Aktif' && $request->filled('asrama_id')) {
            $asramaSudahDipakai = Musyrif::where('asrama_id', $request->asrama_id)
                ->where('status', 'Aktif')
                ->where('id_musyrif', '!=', $id)
                ->exists();

            if ($asramaSudahDipakai) {
                return back()
                    ->withErrors([
                        'asrama_id' => 'Asrama ini sudah memiliki musyrif aktif. Nonaktifkan musyrif lama terlebih dahulu jika ingin mengganti.'
                    ])
                    ->withInput();
            }
        }

        $musyrif->update([
            'nama_musyrif' => $request->nama_musyrif,
            'no_hp' => $request->no_hp,
            'status' => $request->status,
            'asrama_id' => $request->asrama_id,
        ]);

        return redirect()
            ->route('musyrif.index')
            ->with('success', 'Data musyrif berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->pastikanPengasuhan();

        $musyrif = Musyrif::findOrFail($id);
        $musyrif->delete();

        return redirect()
            ->route('musyrif.index')
            ->with('success', 'Data musyrif berhasil dihapus.');
    }
}
