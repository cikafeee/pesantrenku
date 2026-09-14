<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\PeriodeAkademik;
use App\Models\PrestasiSantri;
use App\Models\JenisPrestasi;
use App\Models\Santri;
use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;

class PrestasiSantriController extends Controller
{
    private function pastikanAksesKedisiplinan()
    {
        $role = strtolower(Auth::user()->role ?? '');

        if ($role !== 'musyrif') {
            abort(403, 'Hanya Musyrif yang dapat mengelola data prestasi santri.');
        }
    }

    private function ambilAsramaIdMusyrif()
    {
        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        if ($role !== 'musyrif') {
            return null;
        }

        return $user->musyrif->asrama_id ?? null;
    }

    private function pastikanSantriDalamScopeMusyrif(Santri $santri)
    {
        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        if ($role !== 'musyrif') {
            return;
        }

        if (!$user->musyrif || (int) $santri->asrama_id !== (int) $user->musyrif->asrama_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengelola data santri ini.');
        }
    }

    public function index(Request $request)
    {
        $this->pastikanAksesKedisiplinan();

        $user = Auth::user();
        $role = strtolower($user->role ?? '');
        $asramaIdMusyrif = $this->ambilAsramaIdMusyrif();

        $keyword = $request->keyword;
        $periodeId = $request->periode_id;

        $periodeAktif = PeriodeAkademik::where('status', 'Aktif')->first();

        $periodeDipilih = $periodeId
            ? PeriodeAkademik::where('id_periode', $periodeId)->first()
            : $periodeAktif;

        if (!$periodeDipilih) {
            $periodeDipilih = $periodeAktif;
        }

        $periodeId = $periodeDipilih->id_periode ?? null;
        $tahunPelajaran = $periodeDipilih->tahun_pelajaran ?? null;
        $tanggalMulaiPeriode = $periodeDipilih->tanggal_mulai ?? null;
        $tanggalSelesaiPeriode = $periodeDipilih->tanggal_selesai ?? null;
        $kelasId = $request->kelas_id;
        $selectedSantriId = $request->santri_id;
        $openModal = $request->open_modal;

        $prestasi = PrestasiSantri::with(['santri.kelas', 'jenisPrestasi'])
            ->when($role === 'musyrif', function ($query) use ($asramaIdMusyrif) {
                if ($asramaIdMusyrif) {
                    $query->whereHas('santri', function ($q) use ($asramaIdMusyrif) {
                        $q->where('asrama_id', $asramaIdMusyrif);
                    });
                } else {
                    $query->whereRaw('1 = 0');
                }
            })
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->whereHas('santri', function ($santriQuery) use ($keyword) {
                        $santriQuery->where('nama_santri', 'like', "%{$keyword}%")
                            ->orWhere('nis', 'like', "%{$keyword}%");
                    })
                        ->orWhereHas('jenisPrestasi', function ($jenisQuery) use ($keyword) {
                            $jenisQuery->where('nama_prestasi', 'like', "%{$keyword}%")
                                ->orWhere('tingkat', 'like', "%{$keyword}%");
                        });
                });
            })
            ->when($tahunPelajaran, function ($query) use ($tahunPelajaran) {
                $query->where('tahun_pelajaran', $tahunPelajaran);
            })
            ->when($tanggalMulaiPeriode && $tanggalSelesaiPeriode, function ($query) use ($tanggalMulaiPeriode, $tanggalSelesaiPeriode) {
                $query->whereBetween('tanggal', [$tanggalMulaiPeriode, $tanggalSelesaiPeriode]);
            })
            ->when($kelasId, function ($query) use ($kelasId) {
                $query->where('kelas_id', $kelasId);
            })
            ->orderBy('tanggal', 'desc')
            ->get();

        $santri = Santri::with('kelas')
            ->where('status', 'Aktif')
            ->when($role === 'musyrif', function ($query) use ($asramaIdMusyrif) {
                if ($asramaIdMusyrif) {
                    $query->where('asrama_id', $asramaIdMusyrif);
                } else {
                    $query->whereRaw('1 = 0');
                }
            })
            ->orderBy('nama_santri', 'asc')
            ->get();

        $jenisPrestasi = JenisPrestasi::where('status', 'Aktif')
            ->orderBy('poin', 'desc')
            ->get();

        $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();

        $periodeAkademik = PeriodeAkademik::orderBy('tahun_pelajaran', 'desc')
            ->orderByRaw("FIELD(semester, 'Ganjil', 'Genap')")
            ->get();

        return view('prestasi-santri.index', compact(
            'prestasi',
            'santri',
            'jenisPrestasi',
            'kelas',
            'periodeAkademik',
            'periodeId',
            'periodeDipilih',
            'keyword',
            'tahunPelajaran',
            'kelasId',
            'selectedSantriId',
            'openModal'
        ));
    }
    public function store(Request $request)
    {
        $this->pastikanAksesKedisiplinan();

        $request->validate([
            'santri_id' => 'required|exists:santri,id_santri',
            'jenis_prestasi_id' => 'required|exists:jenis_prestasi,id_jenis_prestasi',
            'tanggal' => 'required|date',
            'tahun_pelajaran' => 'required|max:20',
            'periode_id' => 'required|exists:periode_akademik,id_periode',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'catatan' => 'nullable',
        ], [
            'santri_id.required' => 'Santri wajib dipilih dari daftar rekomendasi.',
            'santri_id.exists' => 'Santri yang dipilih tidak valid.',
            'jenis_prestasi_id.required' => 'Jenis prestasi wajib dipilih.',
            'tanggal.required' => 'Tanggal prestasi wajib diisi.',
            'tahun_pelajaran.required' => 'Tahun pelajaran wajib diisi.',
            'periode_id.required' => 'Periode akademik wajib diisi.',
            'bukti.mimes' => 'Bukti prestasi harus berupa JPG, JPEG, PNG, atau PDF.',
            'bukti.max' => 'Ukuran bukti prestasi maksimal 2MB.',
        ]);

        $santri = Santri::findOrFail($request->santri_id);
        $this->pastikanSantriDalamScopeMusyrif($santri);
        $jenisPrestasi = JenisPrestasi::findOrFail($request->jenis_prestasi_id);

        $buktiPath = null;

        if ($request->hasFile('bukti')) {
            $buktiPath = $request->file('bukti')->store('bukti-prestasi', 'public');
        }

        PrestasiSantri::create([
            'santri_id' => $request->santri_id,
            'jenis_prestasi_id' => $request->jenis_prestasi_id,
            'kelas_id' => $santri->kelas_id,
            'tanggal' => $request->tanggal,
            'periode_id' => $request->periode_id,
            'tahun_pelajaran' => $request->tahun_pelajaran,
            'poin_positif' => $jenisPrestasi->poin,
            'bukti' => $buktiPath,
            'diverifikasi_oleh' => 'Musyrif',
            'catatan' => $request->catatan,
        ]);

        if ($request->redirect_to === 'rekap_detail') {
            return redirect()->route('rekap-kedisiplinan.show', [
                'santri' => $request->santri_id,
                'tahun_pelajaran' => $request->tahun_pelajaran,
            ])->with('success', 'Prestasi santri berhasil ditambahkan.');
        }

        return redirect()->route('prestasi-santri.index')
            ->with('success', 'Prestasi santri berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $this->pastikanAksesKedisiplinan();

        $prestasi = PrestasiSantri::with('santri')->findOrFail($id);

        if ($prestasi->santri) {
            $this->pastikanSantriDalamScopeMusyrif($prestasi->santri);
        }

        $request->validate([
            'tanggal' => 'required|date',
            'jenis_prestasi_id' => 'required|exists:jenis_prestasi,id_jenis_prestasi',
            'poin_positif' => 'required|integer|min:0|max:100',
            'tahun_pelajaran' => 'required',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'catatan' => 'nullable',
        ], [
            'tanggal.required' => 'Tanggal prestasi wajib diisi.',
            'jenis_prestasi_id.required' => 'Jenis prestasi wajib dipilih.',
            'poin_positif.required' => 'Poin prestasi wajib diisi.',
            'tahun_pelajaran.required' => 'Tahun pelajaran wajib diisi.',
        ]);

        $jenisPrestasi = JenisPrestasi::findOrFail($request->jenis_prestasi_id);

        $buktiPath = $prestasi->bukti;

        if ($request->hasFile('bukti')) {
            if ($prestasi->bukti && Storage::disk('public')->exists($prestasi->bukti)) {
                Storage::disk('public')->delete($prestasi->bukti);
            }

            $buktiPath = $request->file('bukti')->store('bukti-prestasi', 'public');
        }

        $prestasi->update([
            'tanggal' => $request->tanggal,
            'jenis_prestasi_id' => $request->jenis_prestasi_id,
            'poin_positif' => $jenisPrestasi->poin,
            'tahun_pelajaran' => $request->tahun_pelajaran,
            'bukti' => $buktiPath,
            'diverifikasi_oleh' => 'Musyrif',
            'catatan' => $request->catatan,
        ]);

        return redirect()
            ->route('prestasi-santri.index', [
                'keyword' => $request->keyword,
                'tahun_pelajaran' => $request->tahun_pelajaran,
                'kelas_id' => $request->kelas_id,
            ])
            ->with('success', 'Data prestasi santri berhasil diperbarui.');
    }

    public function destroy(PrestasiSantri $prestasiSantri)
    {
        $this->pastikanAksesKedisiplinan();

        $prestasiSantri->load('santri');

        if ($prestasiSantri->santri) {
            $this->pastikanSantriDalamScopeMusyrif($prestasiSantri->santri);
        }

        if ($prestasiSantri->bukti && Storage::disk('public')->exists($prestasiSantri->bukti)) {
            Storage::disk('public')->delete($prestasiSantri->bukti);
        }

        $prestasiSantri->delete();

        return redirect()->route('prestasi-santri.index')
            ->with('success', 'Data prestasi santri berhasil dihapus.');
    }
}
