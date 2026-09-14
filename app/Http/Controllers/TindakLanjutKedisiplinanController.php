<?php

namespace App\Http\Controllers;

use App\Models\PelanggaranSantri;
use App\Models\PrestasiSantri;
use App\Models\Santri;
use App\Models\TindakLanjutKedisiplinan;
use App\Models\PeriodeAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TindakLanjutKedisiplinanController extends Controller
{
    private function hitungPoinTindakan(
        $santriId,
        $tahunPelajaran,
        $tanggalMulai,
        $tanggalSelesai
    ) {
        $poinNegatif = PelanggaranSantri::where(
            'santri_id',
            $santriId
        )
            ->where(
                'tahun_pelajaran',
                $tahunPelajaran
            )
            ->when(
                $tanggalMulai && $tanggalSelesai,
                function ($query) use (
                    $tanggalMulai,
                    $tanggalSelesai
                ) {
                    $query->whereBetween(
                        'tanggal',
                        [
                            $tanggalMulai,
                            $tanggalSelesai,
                        ]
                    );
                }
            )
            ->sum('poin_negatif');

        $poinPositif = PrestasiSantri::where(
            'santri_id',
            $santriId
        )
            ->where(
                'tahun_pelajaran',
                $tahunPelajaran
            )
            ->when(
                $tanggalMulai && $tanggalSelesai,
                function ($query) use (
                    $tanggalMulai,
                    $tanggalSelesai
                ) {
                    $query->whereBetween(
                        'tanggal',
                        [
                            $tanggalMulai,
                            $tanggalSelesai,
                        ]
                    );
                }
            )
            ->sum('poin_positif');

        $poinAwal = 100;

        $sisaPoin =
            $poinAwal
            - $poinNegatif
            + $poinPositif;

        return max(
            min($sisaPoin, 100),
            0
        );
    }

    private function tentukanJenisTindakLanjut(int $sisaPoin): string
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

    public function store(Request $request)
    {
        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        if ($role !== 'musyrif') {
            abort(403, 'Hanya Musyrif yang dapat mengirim tindak lanjut ke Bagian Pengasuhan.');
        }

        $data = $request->validate([
            'santri_id' => 'required|exists:santri,id_santri',
            'tahun_pelajaran' => [
                'required',
                'regex:/^\d{4}\/\d{4}$/',
            ],
            'catatan' => 'required|string',
        ]);

        $santri = Santri::findOrFail($data['santri_id']);

        if (!$user->musyrif || !$user->musyrif->asrama_id) {
            abort(403, 'Akun Musyrif belum terhubung dengan asrama.');
        }

        if ((int) $santri->asrama_id !== (int) $user->musyrif->asrama_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengirim tindak lanjut santri ini.');
        }

        $periodeAktif = PeriodeAkademik::where(
            'status',
            'Aktif'
        )->first();


        if (!$periodeAktif) {
            return back()
                ->withErrors([
                    'periode' =>
                    'Periode akademik aktif belum tersedia.',
                ])
                ->withInput();
        }


        if (
            $data['tahun_pelajaran']
            !== $periodeAktif->tahun_pelajaran
        ) {
            return back()
                ->withErrors([
                    'tahun_pelajaran' =>
                    'Tahun pelajaran tidak sesuai dengan periode aktif.',
                ])
                ->withInput();
        }


        $poinSaatTindakan = $this->hitungPoinTindakan(
            $data['santri_id'],
            $data['tahun_pelajaran'],
            $periodeAktif->tanggal_mulai,
            $periodeAktif->tanggal_selesai
        );


        if ($poinSaatTindakan >= 80) {
            return back()
                ->withErrors([
                    'poin_akhir' =>
                    'Sisa poin santri masih dalam kategori Aman. Tindak lanjut hanya dapat diajukan apabila sisa poin kurang dari 80.',
                ])
                ->withInput();
        }

        $jenisTindakLanjut =
            $this->tentukanJenisTindakLanjut(
                $poinSaatTindakan
            );

        $tindakLanjutAktif = TindakLanjutKedisiplinan::where('santri_id', $data['santri_id'])
            ->where('tahun_pelajaran', $data['tahun_pelajaran'])
            ->where('status', 'Dalam Proses')
            ->first();

        if ($tindakLanjutAktif) {
            return back()
                ->withErrors([
                    'tindak_lanjut' => 'Santri ini masih memiliki tindak lanjut yang sedang dalam proses.'
                ])
                ->withInput();
        }

        TindakLanjutKedisiplinan::create([
            'santri_id' => $data['santri_id'],
            'tahun_pelajaran' => $data['tahun_pelajaran'],
            'poin_saat_tindakan' => $poinSaatTindakan,
            'jenis_tindak_lanjut' => $jenisTindakLanjut,
            'tanggal_tindak_lanjut' => now()->toDateString(),
            'status' => 'Dalam Proses',
            'ditangani_oleh' => null,
            'nomor_surat' => null,
            'hasil_penanganan' => null,
            'catatan' => $data['catatan'],
            'diajukan_oleh' => $user->id,
            'ditindaklanjuti_oleh' => null,
            'tanggal_diajukan' => now()->toDateString(),
            'tanggal_selesai' => null,
        ]);

        return back()->with(
            'success',
            'Tindak lanjut berhasil dikirim ke Bagian Pengasuhan.'
        );
    }

    public function update(Request $request, TindakLanjutKedisiplinan $tindakLanjut)
    {
        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        if ($role !== 'pengasuhan') {
            abort(403, 'Hanya Bagian Pengasuhan yang dapat mencatat hasil tindak lanjut.');
        }

        if ($tindakLanjut->status === 'Selesai') {
            return back()->withErrors([
                'status' => 'Tindak lanjut ini sudah selesai dan tidak dapat diproses ulang.'
            ]);
        }

        $data = $request->validate([
            'tanggal_tindak_lanjut' => 'required|date',
            'ditangani_oleh' => 'required|string|max:100',
            'nomor_surat' => 'nullable|string|max:100',
            'hasil_penanganan' => 'required|string',
        ]);

        $tindakLanjut->update([
            'tanggal_tindak_lanjut' => $data['tanggal_tindak_lanjut'],
            'status' => 'Selesai',
            'ditangani_oleh' => $data['ditangani_oleh'],
            'nomor_surat' => $data['nomor_surat'] ?? null,
            'hasil_penanganan' => $data['hasil_penanganan'],
            'ditindaklanjuti_oleh' => $user->id,
            'tanggal_selesai' => now()->toDateString(),
        ]);

        return back()->with(
            'success',
            'Hasil tindak lanjut berhasil dicatat.'
        );
    }

    public function destroy(TindakLanjutKedisiplinan $tindakLanjut)
    {
        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        if ($role !== 'pengasuhan') {
            abort(403, 'Hanya Bagian Pengasuhan yang dapat menghapus tindak lanjut.');
        }

        $tindakLanjut->delete();

        return back()->with(
            'success',
            'Tindak lanjut berhasil dihapus.'
        );
    }
}
