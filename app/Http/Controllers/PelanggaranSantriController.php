<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\PelanggaranSantri;
use App\Models\JenisPelanggaran;
use App\Models\PeriodeAkademik;
use App\Models\Santri;
use App\Models\Kelas;

class PelanggaranSantriController extends Controller
{
    private function pastikanAksesKedisiplinan()
    {
        $role = strtolower(Auth::user()->role ?? '');

        if ($role !== 'musyrif') {
            abort(403, 'Hanya Musyrif yang dapat mengelola data pelanggaran santri.');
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
        $statusPenyelesaian = $request->status_penyelesaian;

        $pelanggaran = PelanggaranSantri::with(['santri.kelas', 'jenisPelanggaran'])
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
                        ->orWhereHas('jenisPelanggaran', function ($jenisQuery) use ($keyword) {
                            $jenisQuery->where('nama_pelanggaran', 'like', "%{$keyword}%")
                                ->orWhere('nama_kategori', 'like', "%{$keyword}%");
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
            ->when($statusPenyelesaian, function ($query) use ($statusPenyelesaian) {
                $query->where('status_penyelesaian', $statusPenyelesaian);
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

        $jenisPelanggaran = JenisPelanggaran::where('status', 'Aktif')
            ->orderBy('kode_kategori', 'asc')
            ->orderBy('poin', 'asc')
            ->get();

        $kategoriPelanggaran = JenisPelanggaran::where('status', 'Aktif')
            ->select('kode_kategori', 'nama_kategori')
            ->whereNotNull('kode_kategori')
            ->whereNotNull('nama_kategori')
            ->groupBy('kode_kategori', 'nama_kategori')
            ->orderBy('kode_kategori', 'asc')
            ->get();

        $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();

        $periodeAkademik = PeriodeAkademik::orderBy('tahun_pelajaran', 'desc')
            ->orderByRaw("FIELD(semester, 'Ganjil', 'Genap')")
            ->get();

        return view('pelanggaran-santri.index', compact(
            'pelanggaran',
            'santri',
            'jenisPelanggaran',
            'kategoriPelanggaran',
            'kelas',
            'keyword',
            'tahunPelajaran',
            'kelasId',
            'periodeAkademik',
            'periodeId',
            'periodeDipilih',
            'statusPenyelesaian',
            'selectedSantriId',
            'openModal'
        ));
    }

    public function store(Request $request)
    {
        $this->pastikanAksesKedisiplinan();

        $request->validate([
            'santri_id' => 'required|exists:santri,id_santri',
            'jenis_pelanggaran_id' => 'required|exists:jenis_pelanggaran,id_jenis_pelanggaran',
            'tanggal' => 'required|date',
            'periode_id' => 'required|exists:periode_akademik,id_periode',
            'tahun_pelajaran' => 'required',
            'status_penyelesaian' => 'required',
        ], [
            'santri_id.required' => 'Santri wajib dipilih dari daftar rekomendasi.',
            'santri_id.exists' => 'Santri yang dipilih tidak valid.',
            'jenis_pelanggaran_id.required' => 'Jenis pelanggaran wajib dipilih.',
            'tanggal.required' => 'Tanggal pelanggaran wajib diisi.',
            'tahun_pelajaran.required' => 'Tahun pelajaran wajib diisi.',
            'status_penyelesaian.required' => 'Status penyelesaian wajib dipilih.',
        ]);

        $santri = Santri::findOrFail($request->santri_id);
        $this->pastikanSantriDalamScopeMusyrif($santri);
        $jenisPelanggaran = JenisPelanggaran::findOrFail($request->jenis_pelanggaran_id);

        $buktiPath = null;

        if ($request->hasFile('bukti')) {
            $buktiPath = $request->file('bukti')->store('bukti-pelanggaran', 'public');
        }

        PelanggaranSantri::create([
            'santri_id' => $request->santri_id,
            'jenis_pelanggaran_id' => $request->jenis_pelanggaran_id,
            'kelas_id' => $santri->kelas_id,
            'tanggal' => $request->tanggal,
            'tahun_pelajaran' => $request->tahun_pelajaran,
            'periode_id' => $request->periode_id,
            'poin_negatif' => $jenisPelanggaran->poin,
            'catatan' => $request->catatan,
            'bukti' => $buktiPath,
            'status_penyelesaian' => $request->status_penyelesaian,
            'tindak_lanjut' => $request->tindak_lanjut,
            'ditangani_oleh' => 'Musyrif',
        ]);

        if ($request->redirect_to === 'rekap_detail') {
            return redirect()->route('rekap-kedisiplinan.show', [
                'santri' => $request->santri_id,
                'tahun_pelajaran' => $request->tahun_pelajaran,
            ])->with('success', 'Pelanggaran santri berhasil ditambahkan.');
        }

        return redirect()->route('pelanggaran-santri.index')
            ->with('success', 'Pelanggaran santri berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $this->pastikanAksesKedisiplinan();

        $pelanggaran = PelanggaranSantri::with('santri')->findOrFail($id);

        if ($pelanggaran->santri) {
            $this->pastikanSantriDalamScopeMusyrif($pelanggaran->santri);
        }

        $request->validate([
            'jenis_pelanggaran_id' => 'required|exists:jenis_pelanggaran,id_jenis_pelanggaran',
            'tanggal' => 'required|date',
            'periode_id' => 'required|exists:periode_akademik,id_periode',
            'tahun_pelajaran' => 'required',
            'status_penyelesaian' => 'required',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'jenis_pelanggaran_id.required' => 'Jenis pelanggaran wajib dipilih.',
            'tanggal.required' => 'Tanggal pelanggaran wajib diisi.',
            'tahun_pelajaran.required' => 'Tahun pelajaran wajib diisi.',
            'status_penyelesaian.required' => 'Status penyelesaian wajib dipilih.',
            'bukti.mimes' => 'Bukti pelanggaran harus berupa JPG, JPEG, PNG, atau PDF.',
            'bukti.max' => 'Ukuran bukti pelanggaran maksimal 2MB.',
        ]);

        $jenisPelanggaran = JenisPelanggaran::findOrFail($request->jenis_pelanggaran_id);
        $buktiPath = $pelanggaran->bukti;

        if ($request->hasFile('bukti')) {
            if ($pelanggaran->bukti && Storage::disk('public')->exists($pelanggaran->bukti)) {
                Storage::disk('public')->delete($pelanggaran->bukti);
            }

            $buktiPath = $request->file('bukti')->store('bukti-pelanggaran', 'public');
        }

        $pelanggaran->update([
            'tanggal' => $request->tanggal,
            'jenis_pelanggaran_id' => $request->jenis_pelanggaran_id,
            'poin_negatif' => $jenisPelanggaran->poin,
            'status_penyelesaian' => $request->status_penyelesaian,
            'ditangani_oleh' => $request->ditangani_oleh,
            'tindak_lanjut' => $request->tindak_lanjut,
            'bukti' => $buktiPath,
        ]);

        return redirect()
            ->route('pelanggaran-santri.index', [
                'keyword' => $request->keyword,
                'periode_id' => $request->periode_id,
                'kelas_id' => $request->kelas_id,
                'status_penyelesaian' => $request->status_penyelesaian_filter,
            ])
            ->with('success', 'Data pelanggaran santri berhasil diperbarui.');
    }

    public function destroy(PelanggaranSantri $pelanggaranSantri)
    {
        $this->pastikanAksesKedisiplinan();

        $pelanggaranSantri->load('santri');

        if ($pelanggaranSantri->santri) {
            $this->pastikanSantriDalamScopeMusyrif($pelanggaranSantri->santri);
        }

        if ($pelanggaranSantri->bukti && Storage::disk('public')->exists($pelanggaranSantri->bukti)) {
            Storage::disk('public')->delete($pelanggaranSantri->bukti);
        }

        $pelanggaranSantri->delete();

        return redirect()->route('pelanggaran-santri.index')
            ->with('success', 'Data pelanggaran santri berhasil dihapus.');
    }
}
