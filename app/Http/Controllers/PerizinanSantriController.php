<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\PerizinanSantri;
use App\Models\PeriodeAkademik;
use App\Models\Santri;
use App\Models\Kelas;
use Illuminate\Http\Request;

class PerizinanSantriController extends Controller
{
    public function index(Request $request)
    {
        $periodeId = $request->periode_id;

        $periodeAktif = PeriodeAkademik::where('status', 'Aktif')->first();

        $periodeDipilih = $periodeId
            ? PeriodeAkademik::where('id_periode', $periodeId)->first()
            : $periodeAktif;

        $periodeId = $periodeDipilih->id_periode ?? null;

        $tanggalMulaiPeriode = $periodeDipilih->tanggal_mulai ?? null;
        $tanggalSelesaiPeriode = $periodeDipilih->tanggal_selesai ?? null;

        $keyword = $request->keyword;
        $statusIzin = $request->status_izin;
        $jenisIzin = $request->jenis_izin;
        $kelasId = $request->kelas_id;

        $user = Auth::user();

        $role = strtolower($user->role ?? '');

        if (!in_array($role, ['pengasuhan', 'musyrif', 'ketua_rayon'])) {
            abort(403, 'Anda tidak memiliki akses ke modul perizinan.');
        }

        $asramaIdMusyrif = null;

        if ($user && $user->role === 'musyrif' && $user->musyrif) {
            $asramaIdMusyrif = $user->musyrif->asrama_id;
        }

        $perizinan = PerizinanSantri::with([
            'santri.kelas',
            'santri.asrama.kelas',
            'pengaju',
            'pengubah',
            'validatorKetuaRayon',
            'penyetujuPengasuhan',
            'penolak',
            'penyelesai',
        ])
            ->when($asramaIdMusyrif, function ($query) use ($asramaIdMusyrif) {
                $query->whereHas('santri', function ($q) use ($asramaIdMusyrif) {
                    $q->where('asrama_id', $asramaIdMusyrif);
                });
            })
            ->when($keyword, function ($query) use ($keyword) {
                $query->whereHas('santri', function ($q) use ($keyword) {
                    $q->where('nis', 'like', "%{$keyword}%")
                        ->orWhere('nama_santri', 'like', "%{$keyword}%");
                });
            })
            ->when($statusIzin, function ($query) use ($statusIzin) {
                $query->where('status_izin', $statusIzin);
            })
            ->when($jenisIzin, function ($query) use ($jenisIzin) {
                $query->where('jenis_izin', $jenisIzin);
            })
            ->when($kelasId, function ($query) use ($kelasId) {
                $query->whereHas('santri', function ($q) use ($kelasId) {
                    $q->where('kelas_id', $kelasId);
                });
            })
            ->when($tanggalMulaiPeriode && $tanggalSelesaiPeriode, function ($query) use ($tanggalMulaiPeriode, $tanggalSelesaiPeriode) {
                $query->whereBetween('tanggal_mulai', [$tanggalMulaiPeriode, $tanggalSelesaiPeriode]);
            })
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id_perizinan')
            ->get();

        $totalPerizinan = $perizinan->count();
        $totalDiajukan = $perizinan->where('status_izin', 'Diajukan')->count();
        $totalDisetujui = $perizinan->where('status_izin', 'Disetujui')->count();
        $totalDitolak = $perizinan->where('status_izin', 'Ditolak')->count();
        $totalSelesai = $perizinan->where('status_izin', 'Selesai')->count();

        $santri = Santri::with(['kelas', 'asrama.kelas'])
            ->where('status', 'Aktif')
            ->when($asramaIdMusyrif, function ($query) use ($asramaIdMusyrif) {
                $query->where('asrama_id', $asramaIdMusyrif);
            })
            ->orderBy('nama_santri', 'asc')
            ->get();

        $kelas = Kelas::urutNatural()->get();
        $periodeAkademik = PeriodeAkademik::orderBy('tahun_pelajaran', 'desc')
            ->orderByRaw("FIELD(semester, 'Ganjil', 'Genap')")
            ->get();

        return view('perizinan.index', compact(
            'perizinan',
            'santri',
            'kelas',
            'keyword',
            'statusIzin',
            'jenisIzin',
            'kelasId',
            'periodeAkademik',
            'periodeId',
            'periodeDipilih',
            'totalPerizinan',
            'totalDiajukan',
            'totalDisetujui',
            'totalDitolak',
            'totalSelesai'
        ));
    }

    private function redirectToIndexWithFilter(Request $request)
    {
        return redirect()->route('perizinan.index', [
            'keyword' => $request->keyword_filter,
            'kelas_id' => $request->kelas_id_filter,
            'jenis_izin' => $request->jenis_izin_filter,
            'status_izin' => $request->status_izin_filter,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santri,id_santri',
            'jenis_izin' => 'required|string|max:255',
            'klasifikasi_izin' => 'required|in:Jarak Dekat,Jarak Jauh',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'alasan' => 'nullable',
            'status_izin' => 'required',
            'disetujui_oleh' => 'nullable',
            'catatan' => 'nullable',
        ]);

        $user = Auth::user();
        $santri = Santri::findOrFail($request->santri_id);

        if (!$user || $user->role !== 'musyrif') {
            abort(403, 'Hanya Musyrif yang dapat mengajukan perizinan santri.');
        }

        if (!$user->musyrif || (int) $santri->asrama_id !== (int) $user->musyrif->asrama_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengajukan izin santri ini.');
        }

        $request->merge([
            'status_izin' => 'Diajukan',
            'disetujui_oleh' => null,
        ]);

        PerizinanSantri::create([
            'santri_id' => $request->santri_id,
            'jenis_izin' => $request->jenis_izin,
            'klasifikasi_izin' => $request->klasifikasi_izin,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status_izin' => $request->status_izin,
            'disetujui_oleh' => $request->disetujui_oleh,
            'diajukan_oleh' => $user->name,
            'diajukan_by' => $user->id,
            'catatan' => $request->catatan,
        ]);

        return $this->redirectToIndexWithFilter($request)
            ->with('success', 'Data perizinan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $perizinan = PerizinanSantri::with('santri')->findOrFail($id);

        $request->validate([
            'santri_id' => 'required|exists:santri,id_santri',
            'jenis_izin' => 'required|string|max:255',
            'klasifikasi_izin' => 'required|in:Jarak Dekat,Jarak Jauh',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'alasan' => 'nullable',
            'catatan' => 'nullable',
        ]);

        $user = Auth::user();

        if (!$user || $user->role !== 'musyrif') {
            abort(403, 'Hanya Musyrif yang dapat mengedit data perizinan.');
        }

        if (!$user->musyrif || (int) $perizinan->santri->asrama_id !== (int) $user->musyrif->asrama_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit izin santri ini.');
        }

        if ($perizinan->status_izin !== 'Diajukan') {
            abort(403, 'Perizinan hanya dapat diedit saat masih berstatus Diajukan.');
        }

        $santriBaru = Santri::findOrFail($request->santri_id);

        if ((int) $santriBaru->asrama_id !== (int) $user->musyrif->asrama_id) {
            abort(403, 'Anda tidak memiliki akses untuk memilih santri ini.');
        }

        $perizinan->update([
            'santri_id' => $request->santri_id,
            'jenis_izin' => $request->jenis_izin,
            'klasifikasi_izin' => $request->klasifikasi_izin,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'catatan' => $request->catatan,
            'diubah_by' => $user->id,
        ]);

        return $this->redirectToIndexWithFilter($request)
            ->with('success', 'Data perizinan berhasil diperbarui.');
    }

    public function validasi($id)
    {
        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        if ($role !== 'ketua_rayon') {
            abort(403, 'Anda tidak memiliki akses untuk memvalidasi perizinan.');
        }

        $perizinan = PerizinanSantri::findOrFail($id);

        if ($perizinan->status_izin !== 'Diajukan') {
            return redirect()
                ->route('perizinan.index')
                ->with('error', 'Perizinan ini tidak bisa divalidasi karena statusnya bukan Diajukan.');
        }

        $perizinan->update([
            'status_izin' => 'Divalidasi Ketua Rayon',
            'divalidasi_oleh_ketua_rayon' => $user->name,
            'tanggal_validasi_ketua_rayon' => now(),
            'divalidasi_ketua_rayon_by' => $user->id,
        ]);

        return redirect()
            ->route('perizinan.index')
            ->with('success', 'Perizinan berhasil diterima oleh Ketua Rayon.');
    }

    public function setujui($id)
    {
        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        if ($role !== 'pengasuhan') {
            abort(403, 'Anda tidak memiliki akses untuk menyetujui perizinan.');
        }

        $perizinan = PerizinanSantri::findOrFail($id);

        if ($perizinan->status_izin !== 'Divalidasi Ketua Rayon') {
            return redirect()
                ->route('perizinan.index')
                ->with('error', 'Perizinan ini belum divalidasi oleh Ketua Rayon.');
        }

        $perizinan->update([
            'status_izin' => 'Disetujui',
            'disetujui_oleh' => $user->name,
            'disetujui_oleh_pengasuhan' => $user->name,
            'tanggal_approval_pengasuhan' => now(),
            'disetujui_pengasuhan_by' => $user->id,
        ]);

        return redirect()
            ->route('perizinan.index')
            ->with('success', 'Perizinan berhasil disetujui oleh Bagian Pengasuhan.');
    }

    public function tolak(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string',
        ], [
            'alasan_penolakan.required' => 'Kolom alasan penolakan harus diisi.',
        ]);

        $perizinan = PerizinanSantri::findOrFail($id);

        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        if (!in_array($role, ['ketua_rayon', 'pengasuhan'])) {
            abort(403, 'Anda tidak memiliki akses untuk menolak perizinan.');
        }

        if ($role === 'ketua_rayon' && $perizinan->status_izin !== 'Diajukan') {
            return redirect()
                ->route('perizinan.index')
                ->with('error', 'Ketua Rayon hanya dapat menolak perizinan yang masih berstatus Diajukan.');
        }

        if ($role === 'pengasuhan' && $perizinan->status_izin !== 'Divalidasi Ketua Rayon') {
            return redirect()
                ->route('perizinan.index')
                ->with('error', 'Pengasuhan hanya dapat menolak perizinan yang sudah divalidasi Ketua Rayon.');
        }

        $diprosesOleh = $user->name;

        $dataUpdate = [
            'status_izin' => 'Ditolak',
            'disetujui_oleh' => $diprosesOleh,
            'alasan_penolakan' => $request->alasan_penolakan,
            'ditolak_by' => $user->id,
        ];

        if ($role === 'ketua_rayon') {
            $dataUpdate['divalidasi_oleh_ketua_rayon'] = $user->name;
            $dataUpdate['divalidasi_ketua_rayon_by'] = $user->id;
            $dataUpdate['tanggal_validasi_ketua_rayon'] = now();
        }

        if ($role === 'pengasuhan') {
            $dataUpdate['disetujui_oleh_pengasuhan'] = $user->name;
            $dataUpdate['disetujui_pengasuhan_by'] = $user->id;
            $dataUpdate['tanggal_approval_pengasuhan'] = now();
        }

        $perizinan->update($dataUpdate);

        return redirect()
            ->route('perizinan.index')
            ->with('success', 'Perizinan berhasil ditolak.');
    }

    public function selesai(Request $request, $id)
    {
        $request->validate([
            'tanggal_kembali' => 'required|date',
            'catatan_kembali' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        if ($role !== 'musyrif') {
            abort(403, 'Anda tidak memiliki akses untuk menyelesaikan perizinan.');
        }

        $perizinan = PerizinanSantri::with('santri')->findOrFail($id);

        if (!$user->musyrif || (int) $perizinan->santri->asrama_id !== (int) $user->musyrif->asrama_id) {
            abort(403, 'Anda tidak memiliki akses untuk menyelesaikan izin santri ini.');
        }

        if ($perizinan->status_izin !== 'Disetujui') {
            return redirect()
                ->route('perizinan.index')
                ->with('error', 'Perizinan hanya bisa diselesaikan setelah disetujui.');
        }

        if ($request->tanggal_kembali < $perizinan->tanggal_mulai) {
            return back()
                ->withInput()
                ->with('error', 'Tanggal kembali tidak boleh lebih awal dari tanggal mulai izin.');
        }

        $tanggalBatas = \Carbon\Carbon::parse($perizinan->tanggal_selesai ?? $perizinan->tanggal_mulai)->startOfDay();
        $tanggalKembali = \Carbon\Carbon::parse($request->tanggal_kembali)->startOfDay();

        $hariTerlambat = 0;
        $statusKembali = 'Tepat Waktu';

        if ($tanggalKembali->greaterThan($tanggalBatas)) {
            $hariTerlambat = $tanggalBatas->diffInDays($tanggalKembali);
            $statusKembali = 'Terlambat';
        }

        $perizinan->update([
            'status_izin' => 'Selesai',
            'diselesaikan_oleh' => $user->name,
            'tanggal_selesai_izin' => now(),
            'tanggal_kembali' => $request->tanggal_kembali,
            'status_kembali' => $statusKembali,
            'hari_terlambat' => $hariTerlambat,
            'catatan_kembali' => $request->catatan_kembali,
            'diselesaikan_by' => $user->id,
        ]);

        return redirect()
            ->route('perizinan.index')
            ->with('success', 'Perizinan berhasil ditandai selesai.');
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        $perizinan = PerizinanSantri::with('santri')->findOrFail($id);

        if ($role === 'musyrif') {
            if ($perizinan->status_izin !== 'Diajukan') {
                abort(403, 'Perizinan hanya dapat dihapus saat masih berstatus Diajukan.');
            }

            if (!$user->musyrif || (int) $perizinan->santri->asrama_id !== (int) $user->musyrif->asrama_id) {
                abort(403, 'Anda tidak memiliki akses untuk menghapus izin santri ini.');
            }
        } elseif ($role !== 'pengasuhan') {
            abort(403, 'Anda tidak memiliki akses untuk menghapus data perizinan.');
        }

        $perizinan->delete();

        return $this->redirectToIndexWithFilter(request())
            ->with('success', 'Data perizinan berhasil dihapus.');
    }
}
