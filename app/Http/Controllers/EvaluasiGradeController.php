<?php

namespace App\Http\Controllers;

use App\Models\EvaluasiGrade;
use App\Models\PeriodeAkademik;
use App\Models\Santri;
use App\Models\SetoranTahfizh;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EvaluasiGradeController extends Controller
{
    /**
     * Urutan kenaikan grade: C → B → A.
     * Grade A adalah grade tertinggi.
     */
    private function gradeBerikutnya(?string $grade): ?string
    {
        return match (strtoupper(trim($grade ?? ''))) {
            'C' => 'B',
            'B' => 'A',
            default => null,
        };
    }

    /**
     * Mengambil ringkasan Ziyadah santri pada periode aktif.
     */
    private function ambilRingkasanZiyadah(
        int $santriId,
        PeriodeAkademik $periode
    ): array {
        if (!$periode->tanggal_mulai || !$periode->tanggal_selesai) {
            throw ValidationException::withMessages([
                'periode' =>
                'Periode akademik aktif belum memiliki tanggal mulai dan tanggal selesai.',
            ]);
        }

        $ziyadah = SetoranTahfizh::query()
            ->where('santri_id', $santriId)
            ->where('jenis_setoran', 'Ziyadah')
            ->whereBetween('tanggal_setoran', [
                $periode->tanggal_mulai,
                $periode->tanggal_selesai,
            ])
            ->whereNotNull('nilai')
            ->orderByDesc('tanggal_setoran')
            ->orderByDesc('id_setoran')
            ->get();

        $jumlahSetoran = $ziyadah->count();

        return [
            'jumlah_setoran' => $jumlahSetoran,
            'nilai_rata_rata' => $jumlahSetoran > 0
                ? round((float) $ziyadah->avg('nilai'), 2)
                : null,
            'ziyadah_terakhir' => $ziyadah->first(),
        ];
    }

    /**
     * Menentukan rekomendasi otomatis dari sistem.
     */
    private function tentukanKelayakan(
        Santri $santri,
        array $ringkasan
    ): array {
        $gradeSaatIni = strtoupper(
            trim($santri->halaqah->grade_halaqah ?? '')
        );

        $gradeTujuan = $this->gradeBerikutnya($gradeSaatIni);
        $alasanTidakLayak = [];

        if (!$gradeTujuan) {
            $alasanTidakLayak[] =
                'Santri sudah berada pada Grade A sebagai grade tertinggi.';
        }

        if ($ringkasan['jumlah_setoran'] < 10) {
            $alasanTidakLayak[] =
                'Jumlah Ziyadah semester belum mencapai minimal 10 setoran.';
        }

        if (
            $ringkasan['nilai_rata_rata'] === null ||
            $ringkasan['nilai_rata_rata'] < 85
        ) {
            $alasanTidakLayak[] =
                'Rata-rata nilai Ziyadah belum mencapai minimal 85.';
        }

        $ziyadahTerakhir = $ringkasan['ziyadah_terakhir'];

        if (
            !$ziyadahTerakhir ||
            $ziyadahTerakhir->status_setoran !== 'Tuntas'
        ) {
            $alasanTidakLayak[] =
                'Ziyadah terakhir belum berstatus Tuntas.';
        }

        $layakNaik = count($alasanTidakLayak) === 0;

        return [
            'layak_naik' => $layakNaik,
            'grade_tujuan' => $gradeTujuan,
            'alasan' => $alasanTidakLayak,
            'rekomendasi' => $layakNaik
                ? 'Naik Grade'
                : 'Tetap Grade',
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            [
                'santri_id' => [
                    'required',
                    'exists:santri,id_santri',
                ],
                'catatan_muhafizh' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],
            ],
            [
                'santri_id.required' =>
                'Santri wajib dipilih.',
                'santri_id.exists' =>
                'Data santri tidak ditemukan.',
                'catatan_muhafizh.max' =>
                'Catatan Muhafizh maksimal 1000 karakter.',
            ]
        );

        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        if ($role !== 'muhafizh') {
            abort(
                403,
                'Hanya Muhafizh yang dapat melakukan Evaluasi Grade.'
            );
        }

        if (!$user->muhafizh) {
            abort(
                403,
                'Akun belum terhubung dengan data Muhafizh.'
            );
        }

        $periodeAktif = PeriodeAkademik::query()
            ->where('status', 'Aktif')
            ->first();

        if (!$periodeAktif) {
            throw ValidationException::withMessages([
                'periode' =>
                'Belum ada periode akademik aktif.',
            ]);
        }

        $hasil = DB::transaction(function () use (
            $data,
            $user,
            $periodeAktif
        ) {
            $santri = Santri::with([
                'kelas',
                'halaqah',
                'muhafizh',
            ])
                ->lockForUpdate()
                ->findOrFail($data['santri_id']);

            if ($santri->status !== 'Aktif') {
                throw ValidationException::withMessages([
                    'santri_id' =>
                    'Evaluasi hanya dapat dilakukan untuk santri berstatus Aktif.',
                ]);
            }

            if (
                (int) $santri->muhafizh_id !==
                (int) $user->muhafizh->id_muhafizh
            ) {
                abort(
                    403,
                    'Anda tidak memiliki akses untuk mengevaluasi santri ini.'
                );
            }

            if (!$santri->halaqah) {
                throw ValidationException::withMessages([
                    'santri_id' =>
                    'Data Halaqah santri belum tersedia.',
                ]);
            }

            $sudahDiajukan = EvaluasiGrade::query()
                ->where('santri_id', $santri->id_santri)
                ->where('semester', $periodeAktif->semester)
                ->where(
                    'tahun_pelajaran',
                    $periodeAktif->tahun_pelajaran
                )
                ->exists();

            if ($sudahDiajukan) {
                throw ValidationException::withMessages([
                    'santri_id' =>
                    'Evaluasi grade santri ini sudah disimpan pada periode aktif.',
                ]);
            }

            $ringkasan = $this->ambilRingkasanZiyadah(
                $santri->id_santri,
                $periodeAktif
            );

            $kelayakan = $this->tentukanKelayakan(
                $santri,
                $ringkasan
            );

            $naikGrade =
                $kelayakan['rekomendasi'] === 'Naik Grade';

            $evaluasi = EvaluasiGrade::create([
                'santri_id' => $santri->id_santri,
                'muhafizh_id' =>
                $user->muhafizh->id_muhafizh,
                'semester' => $periodeAktif->semester,
                'tahun_pelajaran' =>
                $periodeAktif->tahun_pelajaran,
                'grade_saat_ini' =>
                $santri->halaqah->grade_halaqah,
                'nilai_rata_rata_ziyadah' =>
                $ringkasan['nilai_rata_rata'],
                'jumlah_setoran_ziyadah' =>
                $ringkasan['jumlah_setoran'],

                // Tetap memakai nama kolom lama untuk kompatibilitas.
                // Nilainya sekarang ditentukan otomatis oleh sistem.
                'rekomendasi_muhafizh' =>
                $kelayakan['rekomendasi'],

                'catatan_muhafizh' =>
                $data['catatan_muhafizh'] ?? null,

                // Hanya rekomendasi Naik Grade yang menunggu proses penempatan Waka.
                // Tetap Grade langsung menjadi hasil final otomatis.
                'status_validasi' => $naikGrade
                    ? 'Menunggu'
                    : 'Disetujui',
                'hasil_evaluasi_final' => $naikGrade
                    ? null
                    : 'Tetap Grade',
                'halaqah_baru_id' => null,
                'muhafizh_baru_id' => null,
                'catatan_waka' => null,
                'tanggal_pengajuan' =>
                now()->toDateString(),
                'tanggal_validasi' => $naikGrade
                    ? null
                    : now()->toDateString(),
                'created_by' => Auth::id(),

                // NULL menandakan Tetap Grade difinalkan otomatis,
                // bukan disetujui oleh Waka Tahfizh.
                'validated_by' => null,
            ]);

            return [
                'evaluasi' => $evaluasi,
                'naik_grade' => $naikGrade,
            ];
        });

        if ($hasil['naik_grade']) {
            return back()->with(
                'success',
                'Pengajuan kenaikan Grade berhasil dikirim kepada Waka Tahfizh untuk proses penempatan Halaqah dan Muhafizh baru.'
            );
        }

        return back()->with(
            'success',
            'Hasil Evaluasi Grade berhasil disimpan sebagai Tetap Grade dan tidak memerlukan proses penempatan Waka Tahfizh.'
        );
    }
}
