<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\UjianKenaikanJuz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Services\ProgressJuzService;

class UjianKenaikanJuzController extends Controller
{
    private ProgressJuzService $progressJuzService;

    public function __construct(
        ProgressJuzService $progressJuzService
    ) {
        $this->progressJuzService =
            $progressJuzService;
    }

    /**
     * Menentukan predikat dan status berdasarkan nilai ujian.
     */
    private function tentukanHasilUjian(int $nilai): array
    {
        if ($nilai >= 90) {
            return [
                'predikat' => 'Mumtaz',
                'status' => 'Lulus',
            ];
        }

        if ($nilai >= 85) {
            return [
                'predikat' => 'Jayyid Jiddan',
                'status' => 'Lulus',
            ];
        }

        if ($nilai >= 80) {
            return [
                'predikat' => 'Jayyid',
                'status' => 'Lulus',
            ];
        }

        if ($nilai >= 75) {
            return [
                'predikat' => 'Maqbul',
                'status' => 'Lulus',
            ];
        }

        return [
            'predikat' => 'Belum Lulus',
            'status' => 'Tidak Lulus',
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
                'total_halaman_diuji' => [
                    'required',
                    'integer',
                    'min:10',
                ],
                'nilai_ujian' => [
                    'required',
                    'integer',
                    'min:0',
                    'max:95',
                ],
                'tanggal_ujian' => [
                    'required',
                    'date',
                    'before_or_equal:today',
                ],
                'catatan' => [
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

                'total_halaman_diuji.required' =>
                'Total halaman yang diuji wajib diisi.',

                'total_halaman_diuji.integer' =>
                'Total halaman yang diuji harus berupa angka.',

                'total_halaman_diuji.min' =>
                'Santri harus memiliki minimal 10 halaman hafalan untuk mengikuti ujian kenaikan juz.',

                'nilai_ujian.required' =>
                'Nilai ujian wajib diisi.',

                'nilai_ujian.integer' =>
                'Nilai ujian harus berupa angka.',

                'nilai_ujian.min' =>
                'Nilai ujian minimal 0.',

                'nilai_ujian.max' =>
                'Nilai ujian maksimal 95 sesuai kriteria penilaian pesantren.',

                'tanggal_ujian.required' =>
                'Tanggal ujian wajib diisi.',

                'tanggal_ujian.date' =>
                'Format tanggal ujian tidak valid.',

                'tanggal_ujian.before_or_equal' =>
                'Tanggal ujian tidak boleh melewati tanggal hari ini.',

                'catatan.max' =>
                'Catatan maksimal 1000 karakter.',
            ]
        );

        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        if ($role !== 'muhafizh') {
            abort(
                403,
                'Hanya Muhafizh yang dapat mencatat ujian kenaikan juz.'
            );
        }

        if (!$user->muhafizh) {
            abort(
                403,
                'Akun Muhafizh belum terhubung dengan data Muhafizh.'
            );
        }

        $hasil = DB::transaction(function () use ($data, $user) {
            /*
             * Lock agar Juz Aktif tidak berubah bersamaan
             * ketika terdapat dua proses penyimpanan.
             */
            $santri = Santri::query()
                ->lockForUpdate()
                ->findOrFail($data['santri_id']);

            if ($santri->status !== 'Aktif') {
                throw ValidationException::withMessages([
                    'santri_id' =>
                    'Ujian hanya dapat diproses untuk santri berstatus Aktif.',
                ]);
            }

            if (
                (int) $santri->muhafizh_id !==
                (int) $user->muhafizh->id_muhafizh
            ) {
                abort(
                    403,
                    'Anda tidak memiliki akses untuk menguji santri ini.'
                );
            }

            /*
            * Ujian hanya boleh dilakukan setelah Juz aktif selesai.
            */
            $progressJuz = $this->progressJuzService
                ->pastikanSiapUjian($santri);

            $juzDiuji =
                (int) $progressJuz['nomor_juz'];

            if ($juzDiuji >= 30) {
                throw ValidationException::withMessages([
                    'santri_id' =>
                    'Santri sudah berada pada Juz 30 dan tidak memiliki kenaikan juz berikutnya.',
                ]);
            }

            $juzTujuan = $juzDiuji + 1;

            /*
             * Mencegah data kelulusan ganda untuk juz yang sama.
             */
            $sudahLulus = UjianKenaikanJuz::where(
                'santri_id',
                $santri->id_santri
            )
                ->where('juz_diuji', $juzDiuji)
                ->where('status_ujian', 'Lulus')
                ->exists();

            if ($sudahLulus) {
                throw ValidationException::withMessages([
                    'santri_id' =>
                    'Santri sudah dinyatakan lulus pada Juz '
                        . $juzDiuji
                        . '.',
                ]);
            }

            $hasilUjian = $this->tentukanHasilUjian(
                (int) $data['nilai_ujian']
            );

            $ujian = UjianKenaikanJuz::create([
                'santri_id' => $santri->id_santri,
                'muhafizh_id' =>
                $user->muhafizh->id_muhafizh,

                'juz_diuji' => $juzDiuji,
                'juz_tujuan' => $juzTujuan,

                'total_halaman_diuji' =>
                $data['total_halaman_diuji'],

                /*
                 * Jumlah pertanyaan ditetapkan tiga
                 * sesuai proses ujian pesantren.
                 */
                'jumlah_pertanyaan' => 3,

                'nilai_ujian' => $data['nilai_ujian'],
                'predikat' => $hasilUjian['predikat'],
                'status_ujian' => $hasilUjian['status'],

                'tanggal_ujian' => $data['tanggal_ujian'],
                'catatan' => $data['catatan'] ?? null,

                'created_by' => $user->id,
            ]);

            /*
             * Juz Aktif hanya berubah ketika dinyatakan Lulus.
             */
            if ($hasilUjian['status'] === 'Lulus') {
                $santri->update([
                    'juz_aktif' => $juzTujuan,
                ]);
            }

            return [
                'ujian' => $ujian,
                'nama_santri' => $santri->nama_santri,
                'juz_diuji' => $juzDiuji,
                'juz_tujuan' => $juzTujuan,
                'predikat' => $hasilUjian['predikat'],
                'status' => $hasilUjian['status'],
            ];
        });

        if ($hasil['status'] === 'Lulus') {
            $pesan =
                $hasil['nama_santri']
                . ' dinyatakan lulus Ujian Juz '
                . $hasil['juz_diuji']
                . ' dengan predikat '
                . $hasil['predikat']
                . '. Juz aktif telah diperbarui menjadi Juz '
                . $hasil['juz_tujuan']
                . '.';
        } else {
            $pesan =
                'Hasil ujian '
                . $hasil['nama_santri']
                . ' berhasil disimpan dengan status Tidak Lulus. '
                . 'Santri tetap berada pada Juz '
                . $hasil['juz_diuji']
                . '.';
        }

        return back()->with('success', $pesan);
    }
}
