<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Models\SetoranTahfizh;
use App\Models\Santri;
use App\Models\MasterSurah;
use App\Models\AbsensiTahfizh;
use App\Models\Kelas;
use App\Models\Halaqah;
use App\Models\PeriodeAkademik;
use App\Models\PindahGrade;
use App\Models\EvaluasiGrade;
use App\Models\UjianKenaikanJuz;
use App\Models\MasterJuz;
use App\Services\ProgressJuzService;


class TahfizhController extends Controller
{
    private ProgressJuzService $progressJuzService;

    public function __construct(
        ProgressJuzService $progressJuzService
    ) {
        $this->progressJuzService =
            $progressJuzService;
    }

    private function pastikanAksesTahfizh()
    {
        $role = strtolower(Auth::user()->role ?? '');

        if (!in_array($role, ['muhafizh', 'waka_tahfizh'])) {
            abort(403, 'Anda tidak memiliki akses ke modul tahfizh.');
        }
    }

    private function ambilTingkatKelasDariNama($namaKelas)
    {
        preg_match('/\d+/', $namaKelas ?? '', $matches);

        return $matches[0] ?? $namaKelas;
    }

    private function terapkanScopeMuhafizh($query, $muhafizh)
    {
        return $query
            ->where('muhafizh_id', $muhafizh->id_muhafizh)
            ->whereHas('kelas', function ($kelasQuery) use ($muhafizh) {
                $kelasQuery->where('nama_kelas', 'like', $muhafizh->tingkat_kelas . '%');
            })
            ->whereHas('halaqah', function ($halaqahQuery) use ($muhafizh) {
                $halaqahQuery->where('grade_halaqah', $muhafizh->grade_halaqah);
            });
    }

    /*
|--------------------------------------------------------------------------
| Sinkronkan Absensi dari Setoran Tahfizh
|--------------------------------------------------------------------------
|
| Setiap Ziyadah atau Muraja'ah menjadi bukti kehadiran pada sesi
| halaqah yang dipilih.
|
*/
    private function sinkronkanAbsensiTahfizh(
        int $santriId,
        string $tanggal,
        ?string $sesiHalaqah
    ): void {
        /*
     * Setoran lama mungkin belum mempunyai sesi.
     * Data lama tidak dipaksakan menjadi sesi tertentu.
     */
        if (!$sesiHalaqah) {
            return;
        }

        $santri =
            Santri::with([
                'kelas',
                'halaqah',
            ])->findOrFail($santriId);

        $setoranPadaSesi =
            SetoranTahfizh::query()
            ->where(
                'santri_id',
                $santriId
            )
            ->whereDate(
                'tanggal_setoran',
                $tanggal
            )
            ->where(
                'sesi_halaqah',
                $sesiHalaqah
            )
            ->get([
                'jenis_setoran',
            ]);

        $absensi =
            AbsensiTahfizh::query()
            ->where(
                'santri_id',
                $santriId
            )
            ->whereDate(
                'tanggal',
                $tanggal
            )
            ->where(
                'sesi_halaqah',
                $sesiHalaqah
            )
            ->first();

        if ($setoranPadaSesi->isNotEmpty()) {
            $jumlahZiyadah =
                $setoranPadaSesi
                ->where(
                    'jenis_setoran',
                    'Ziyadah'
                )
                ->count();

            $jumlahMurajaah =
                $setoranPadaSesi
                ->where(
                    'jenis_setoran',
                    "Muraja'ah"
                )
                ->count();

            AbsensiTahfizh::updateOrCreate(
                [
                    'santri_id' =>
                    $santriId,

                    'tanggal' =>
                    $tanggal,

                    'sesi_halaqah' =>
                    $sesiHalaqah,
                ],
                [
                    'kelas_id' =>
                    $santri->kelas_id,

                    'halaqah_id' =>
                    $santri->halaqah_id,

                    'status_absensi' =>
                    'Hadir',

                    'sumber_absensi' =>
                    'Otomatis Setoran',

                    /*
                 * Satu record menunjukkan kehadiran
                 * pada satu sesi, bukan jumlah setoran.
                 */
                    'total_kehadiran' =>
                    1,

                    'keterangan' =>
                    'Hadir otomatis berdasarkan setoran Tahfizh sesi '
                        . $sesiHalaqah
                        . '. Ziyadah: '
                        . $jumlahZiyadah
                        . ', Muraja\'ah: '
                        . $jumlahMurajaah
                        . '.',
                ]
            );

            return;
        }

        if (
            $absensi
            &&
            $absensi->sumber_absensi
            === 'Otomatis Setoran'
        ) {
            $absensi->delete();
        }
    }

    private function validasiDataSetoran(
        Request $request,
        bool $sertakanSantri = true
    ): array {
        $rules = [
            'jenis_setoran' => 'required|in:Ziyadah,Muraja\'ah',
            'juz' => 'required|integer|min:1|max:30',
            'tanggal_setoran' =>
            'required|date',

            'sesi_halaqah' =>
            'required|in:Subuh,Ashar,Isya',

            'catatan' =>
            'nullable|string',
        ];

        if ($sertakanSantri) {
            $rules['santri_id'] =
                'required|exists:santri,id_santri';
        }

        if ($request->jenis_setoran === 'Ziyadah') {
            $rules['surah_id'] =
                'required|exists:master_surah,id_surah';

            $rules['ayat_awal'] =
                'required|integer|min:1';

            $rules['ayat_akhir'] =
                'required|integer|min:1|gte:ayat_awal';

            $rules['nilai'] =
                'required|integer|in:50,60,70,80,90,100';

            $rules['jumlah_halaman_murajaah'] =
                'nullable';
        } else {
            /*
             * Muraja'ah hanya mencatat juz dan jumlah halaman.
             */
            $rules['surah_id'] = 'nullable';
            $rules['ayat_awal'] = 'nullable';
            $rules['ayat_akhir'] = 'nullable';
            $rules['nilai'] = 'nullable';

            $rules['jumlah_halaman_murajaah'] =
                'required|integer|min:1';
        }

        return $request->validate(
            $rules,
            [
                'santri_id.required' =>
                'Data santri wajib dipilih.',

                'santri_id.exists' =>
                'Data santri tidak ditemukan.',

                'jenis_setoran.required' =>
                'Jenis setoran wajib dipilih.',

                'jenis_setoran.in' =>
                'Jenis setoran tidak valid.',

                'surah_id.required' =>
                'Surah Ziyadah wajib dipilih.',

                'surah_id.exists' =>
                'Data surah tidak ditemukan.',

                'juz.required' =>
                'Juz wajib dipilih.',

                'juz.integer' =>
                'Juz harus berupa angka.',

                'juz.min' =>
                'Juz minimal 1.',

                'juz.max' =>
                'Juz maksimal 30.',

                'ayat_awal.required' =>
                'Ayat awal Ziyadah wajib diisi.',

                'ayat_awal.integer' =>
                'Ayat awal harus berupa angka.',

                'ayat_awal.min' =>
                'Ayat awal minimal 1.',

                'ayat_akhir.required' =>
                'Ayat akhir Ziyadah wajib diisi.',

                'ayat_akhir.integer' =>
                'Ayat akhir harus berupa angka.',

                'ayat_akhir.min' =>
                'Ayat akhir minimal 1.',

                'ayat_akhir.gte' =>
                'Ayat akhir tidak boleh lebih kecil dari ayat awal.',

                'tanggal_setoran.required' =>
                'Tanggal setoran wajib diisi.',

                'tanggal_setoran.date' =>
                'Format tanggal setoran tidak valid.',

                'sesi_halaqah.required' =>
                'Sesi halaqah wajib dipilih.',

                'sesi_halaqah.in' =>
                'Sesi halaqah tidak valid.',

                'nilai.required' =>
                'Nilai Ziyadah wajib dipilih.',

                'nilai.integer' =>
                'Nilai Ziyadah harus berupa angka.',

                'nilai.in' =>
                'Nilai Ziyadah tidak valid.',

                'jumlah_halaman_murajaah.required' =>
                'Jumlah halaman Muraja\'ah wajib diisi.',

                'jumlah_halaman_murajaah.integer' =>
                'Jumlah halaman Muraja\'ah harus berupa angka.',

                'jumlah_halaman_murajaah.min' =>
                'Jumlah halaman Muraja\'ah minimal 1.',
            ]
        );
    }

    private function normalisasiDataSetoran(array $data): array
    {
        if ($data['jenis_setoran'] === 'Ziyadah') {
            $data['nilai'] = (int) $data['nilai'];

            $data['status_setoran'] =
                $data['nilai'] >= 80
                ? 'Tuntas'
                : 'Belum Tuntas';

            $data['jumlah_halaman_murajaah'] = null;
        } else {
            /*
         * Muraja'ah tidak menggunakan surah, rentang ayat,
         * nilai, maupun status kelulusan.
         */
            $data['surah_id'] = null;
            $data['ayat_awal'] = null;
            $data['ayat_akhir'] = null;
            $data['nilai'] = null;
            $data['status_setoran'] = null;

            $data['jumlah_halaman_murajaah'] =
                (int) $data['jumlah_halaman_murajaah'];
        }

        return $data;
    }

    private function validasiJuzSetoran(
        array $data,
        Santri $santri,
        ?SetoranTahfizh $setoranLama = null
    ): void {
        $juzAktif = (int) ($santri->juz_aktif ?: 1);
        $juzInput = (int) $data['juz'];

        if ($data['jenis_setoran'] === 'Ziyadah') {
            /*
             * Nomor Juz pada riwayat Ziyadah lama
             * tidak boleh diubah.
             */
            if (
                $setoranLama &&
                $setoranLama->jenis_setoran === 'Ziyadah' &&
                (int) $setoranLama->juz !== $juzInput
            ) {
                throw ValidationException::withMessages([
                    'juz' =>
                    'Nomor Juz pada riwayat Ziyadah lama tidak boleh diubah.',
                ]);
            }

            /*
             * Ziyadah baru wajib berada pada Juz aktif.
             *
             * Riwayat lama tetap dapat diedit selama nomor Juznya
             * tidak diubah, meskipun santri sekarang sudah naik Juz.
             */
            $sedangEditRiwayatLama =
                $setoranLama &&
                $setoranLama->jenis_setoran === 'Ziyadah' &&
                (int) $setoranLama->juz === $juzInput;

            if (
                !$sedangEditRiwayatLama &&
                $juzInput !== $juzAktif
            ) {
                throw ValidationException::withMessages([
                    'juz' =>
                    'Ziyadah hanya dapat dicatat pada Juz Aktif santri, yaitu Juz '
                        . $juzAktif
                        . '. Kenaikan ke Juz berikutnya harus melalui Ujian Kenaikan Juz.',
                ]);
            }

            return;
        }

        /*
         * Muraja'ah boleh dilakukan pada Juz aktif
         * maupun Juz sebelumnya.
         */
        if ($juzInput > $juzAktif) {
            throw ValidationException::withMessages([
                'juz' =>
                'Muraja\'ah tidak dapat dicatat pada Juz '
                    . $juzInput
                    . ' karena Juz Aktif santri masih Juz '
                    . $juzAktif
                    . '.',
            ]);
        }
    }

    private function validasiBatasZiyadah(
        array $setoran,
        MasterJuz $masterJuz,
        $surahById
    ): void {
        $surahSetoran = $surahById->get(
            (int) $setoran['surah_id']
        );

        if (!$surahSetoran) {
            throw ValidationException::withMessages([
                'surah_id' =>
                'Data Surah pada setoran tidak ditemukan.',
            ]);
        }

        $surahAwalJuz = $masterJuz->surahAwal;
        $surahAkhirJuz = $masterJuz->surahAkhir;

        if (!$surahAwalJuz || !$surahAkhirJuz) {
            throw ValidationException::withMessages([
                'juz' =>
                'Batas awal atau batas akhir Master Juz belum lengkap.',
            ]);
        }

        $nomorSurahSetoran =
            (int) $surahSetoran->nomor_surah;

        $nomorSurahAwal =
            (int) $surahAwalJuz->nomor_surah;

        $nomorSurahAkhir =
            (int) $surahAkhirJuz->nomor_surah;

        /*
         * Surah harus berada di antara Surah awal
         * dan Surah akhir Juz tersebut.
         */
        if (
            $nomorSurahSetoran < $nomorSurahAwal ||
            $nomorSurahSetoran > $nomorSurahAkhir
        ) {
            throw ValidationException::withMessages([
                'surah_id' =>
                'Surah '
                    . $surahSetoran->nama_surah
                    . ' tidak termasuk dalam Juz '
                    . $masterJuz->nomor_juz
                    . '.',
            ]);
        }

        /*
         * Tidak boleh dimulai sebelum batas awal Juz.
         */
        if (
            $nomorSurahSetoran === $nomorSurahAwal &&
            (int) $setoran['ayat_awal'] <
            (int) $masterJuz->ayat_awal
        ) {
            throw ValidationException::withMessages([
                'ayat_awal' =>
                'Ayat awal tidak boleh berada sebelum batas awal Juz '
                    . $masterJuz->nomor_juz
                    . ', yaitu '
                    . $surahAwalJuz->nama_surah
                    . ' ayat '
                    . $masterJuz->ayat_awal
                    . '.',
            ]);
        }

        /*
         * Tidak boleh melewati batas akhir Juz.
         */
        if (
            $nomorSurahSetoran === $nomorSurahAkhir &&
            (int) $setoran['ayat_akhir'] >
            (int) $masterJuz->ayat_akhir
        ) {
            throw ValidationException::withMessages([
                'ayat_akhir' =>
                'Ayat akhir tidak boleh melewati batas akhir Juz '
                    . $masterJuz->nomor_juz
                    . ', yaitu '
                    . $surahAkhirJuz->nama_surah
                    . ' ayat '
                    . $masterJuz->ayat_akhir
                    . '.',
            ]);
        }

        /*
         * Tidak boleh melebihi jumlah ayat Surah.
         */
        if (
            (int) $setoran['ayat_akhir'] >
            (int) $surahSetoran->jumlah_ayat
        ) {
            throw ValidationException::withMessages([
                'ayat_akhir' =>
                'Ayat akhir tidak boleh melebihi jumlah ayat Surah '
                    . $surahSetoran->nama_surah
                    . ' ('
                    . $surahSetoran->jumlah_ayat
                    . ' ayat).',
            ]);
        }
    }

    private function posisiZiyadahBerikutnya(
        array $setoranSebelumnya,
        MasterJuz $masterJuz,
        $surahById,
        $surahByNomor
    ): ?array {
        $surahSebelumnya = $surahById->get(
            (int) $setoranSebelumnya['surah_id']
        );

        if (!$surahSebelumnya) {
            throw ValidationException::withMessages([
                'surah_id' =>
                'Data Surah pada Ziyadah sebelumnya tidak ditemukan.',
            ]);
        }

        /*
             * Setoran sebelumnya sudah mencapai batas akhir Juz.
             * Tidak ada posisi Ziyadah berikutnya.
             */
        if (
            (int) $setoranSebelumnya['surah_id'] ===
            (int) $masterJuz->surah_akhir_id &&
            (int) $setoranSebelumnya['ayat_akhir'] >=
            (int) $masterJuz->ayat_akhir
        ) {
            return null;
        }

        /*
             * Surah yang sama masih mempunyai ayat berikutnya.
             */
        if (
            (int) $setoranSebelumnya['ayat_akhir'] <
            (int) $surahSebelumnya->jumlah_ayat
        ) {
            return [
                'surah_id' =>
                (int) $surahSebelumnya->id_surah,

                'nama_surah' =>
                $surahSebelumnya->nama_surah,

                'ayat' =>
                (int) $setoranSebelumnya['ayat_akhir'] + 1,
            ];
        }

        /*
             * Surah sebelumnya telah selesai.
             * Lanjut ke ayat 1 Surah berikutnya.
             */
        $nomorSurahBerikutnya =
            (int) $surahSebelumnya->nomor_surah + 1;

        $surahBerikutnya = $surahByNomor->get(
            $nomorSurahBerikutnya
        );

        if (!$surahBerikutnya) {
            throw ValidationException::withMessages([
                'surah_id' =>
                'Surah berikutnya tidak ditemukan pada Master Surah.',
            ]);
        }

        return [
            'surah_id' =>
            (int) $surahBerikutnya->id_surah,

            'nama_surah' =>
            $surahBerikutnya->nama_surah,

            'ayat' => 1,
        ];
    }

    private function validasiUrutanZiyadah(
        array $data,
        int $santriId,
        ?SetoranTahfizh $setoranLama = null
    ): void {
        if ($data['jenis_setoran'] !== 'Ziyadah') {
            return;
        }

        $nomorJuz = (int) $data['juz'];

        $masterJuz = MasterJuz::with([
            'surahAwal',
            'surahAkhir',
        ])
            ->where('nomor_juz', $nomorJuz)
            ->first();

        if (!$masterJuz) {
            throw ValidationException::withMessages([
                'juz' =>
                'Master Juz '
                    . $nomorJuz
                    . ' belum tersedia.',
            ]);
        }

        $semuaSurah = MasterSurah::query()
            ->orderBy('nomor_surah')
            ->get();

        $surahById = $semuaSurah->keyBy(
            'id_surah'
        );

        $surahByNomor = $semuaSurah->keyBy(
            'nomor_surah'
        );

        /*
         * Ambil seluruh Ziyadah pada Juz yang sama,
         * kecuali record yang sedang diedit.
         */
        $ziyadah = SetoranTahfizh::query()
            ->where('santri_id', $santriId)
            ->where('jenis_setoran', 'Ziyadah')
            ->where('juz', $nomorJuz)
            ->when(
                $setoranLama,
                function ($query) use ($setoranLama) {
                    $query->where(
                        'id_setoran',
                        '!=',
                        $setoranLama->id_setoran
                    );
                }
            )
            ->get()
            ->map(function ($item) {
                return [
                    'id_setoran' =>
                    (int) $item->id_setoran,

                    'tanggal_setoran' =>
                    \Carbon\Carbon::parse(
                        $item->tanggal_setoran
                    )->toDateString(),

                    'surah_id' =>
                    (int) $item->surah_id,

                    'ayat_awal' =>
                    (int) $item->ayat_awal,

                    'ayat_akhir' =>
                    (int) $item->ayat_akhir,

                    'status_setoran' =>
                    $item->status_setoran,
                ];
            });

        /*
         * Tambahkan data baru atau data hasil edit
         * ke daftar yang akan diperiksa.
         */
        $ziyadah->push([
            'id_setoran' =>
            $setoranLama
                ? (int) $setoranLama->id_setoran
                : PHP_INT_MAX,

            'tanggal_setoran' =>
            \Carbon\Carbon::parse(
                $data['tanggal_setoran']
            )->toDateString(),

            'surah_id' =>
            (int) $data['surah_id'],

            'ayat_awal' =>
            (int) $data['ayat_awal'],

            'ayat_akhir' =>
            (int) $data['ayat_akhir'],

            'status_setoran' =>
            $data['status_setoran'],
        ]);

        /*
         * Urutan penyimpanan mengikuti tanggal,
         * kemudian id_setoran.
         */
        $ziyadah = $ziyadah
            ->sortBy(function ($item) {
                return $item['tanggal_setoran']
                    . '-'
                    . str_pad(
                        (string) $item['id_setoran'],
                        20,
                        '0',
                        STR_PAD_LEFT
                    );
            })
            ->values();

        foreach ($ziyadah as $index => $setoran) {
            $this->validasiBatasZiyadah(
                $setoran,
                $masterJuz,
                $surahById
            );

            /*
             * Setoran pertama pada Juz wajib dimulai
             * dari batas awal Master Juz.
             */
            if ($index === 0) {
                $mulaiDariBatasAwal =
                    (int) $setoran['surah_id'] ===
                    (int) $masterJuz->surah_awal_id
                    &&
                    (int) $setoran['ayat_awal'] ===
                    (int) $masterJuz->ayat_awal;

                if (!$mulaiDariBatasAwal) {
                    throw ValidationException::withMessages([
                        'ayat_awal' =>
                        'Ziyadah pertama pada Juz '
                            . $nomorJuz
                            . ' harus dimulai dari '
                            . ($masterJuz->surahAwal
                                ->nama_surah ?? 'Surah awal')
                            . ' ayat '
                            . $masterJuz->ayat_awal
                            . '.',
                    ]);
                }

                continue;
            }

            $setoranSebelumnya =
                $ziyadah[$index - 1];

            /*
             * Apabila setoran sebelumnya belum tuntas,
             * bagian berikutnya harus sama persis.
             */
            if (
                $setoranSebelumnya['status_setoran']
                !== 'Tuntas'
            ) {
                $bagianSama =
                    (int) $setoran['surah_id'] ===
                    (int) $setoranSebelumnya['surah_id']
                    &&
                    (int) $setoran['ayat_awal'] ===
                    (int) $setoranSebelumnya['ayat_awal']
                    &&
                    (int) $setoran['ayat_akhir'] ===
                    (int) $setoranSebelumnya['ayat_akhir'];

                if (!$bagianSama) {
                    throw ValidationException::withMessages([
                        'ayat_awal' =>
                        'Ziyadah sebelumnya belum tuntas. '
                            . 'Ulangi Surah dan rentang ayat yang sama, yaitu ayat '
                            . $setoranSebelumnya['ayat_awal']
                            . '–'
                            . $setoranSebelumnya['ayat_akhir']
                            . '.',
                    ]);
                }

                continue;
            }

            $posisiBerikutnya =
                $this->posisiZiyadahBerikutnya(
                    $setoranSebelumnya,
                    $masterJuz,
                    $surahById,
                    $surahByNomor
                );

            /*
             * Setoran sebelumnya telah mencapai batas akhir Juz.
             */
            if ($posisiBerikutnya === null) {
                throw ValidationException::withMessages([
                    'juz' =>
                    'Juz '
                        . $nomorJuz
                        . ' sudah selesai. '
                        . 'Silakan lakukan Muraja\'ah atau Ujian Kenaikan Juz.',
                ]);
            }

            /*
             * Setoran harus tepat dimulai dari posisi berikutnya.
             */
            $urutanBenar =
                (int) $setoran['surah_id'] ===
                (int) $posisiBerikutnya['surah_id']
                &&
                (int) $setoran['ayat_awal'] ===
                (int) $posisiBerikutnya['ayat'];

            if (!$urutanBenar) {
                throw ValidationException::withMessages([
                    'ayat_awal' =>
                    'Ziyadah harus dilanjutkan dari '
                        . $posisiBerikutnya['nama_surah']
                        . ' ayat '
                        . $posisiBerikutnya['ayat']
                        . '. Tidak diperbolehkan melewati ayat atau Surah.',
                ]);
            }
        }
    }

    public function index(Request $request)
    {
        $this->pastikanAksesTahfizh();

        $keyword = $request->keyword;
        $kelas_id = $request->kelas_id;
        $halaqah_id = $request->halaqah_id;
        $grade_halaqah = $request->grade_halaqah;
        $periodeAktif = PeriodeAkademik::where('status', 'Aktif')->first();

        $semester = $periodeAktif->semester ?? '-';
        $tahunPelajaran = $periodeAktif->tahun_pelajaran ?? '-';
        $tanggalMulaiPeriode = $periodeAktif->tanggal_mulai ?? null;
        $tanggalSelesaiPeriode = $periodeAktif->tanggal_selesai ?? null;

        $user = Auth::user();
        $role = strtolower($user->role ?? '');
        $canInputSetoran = $role === 'muhafizh';

        if ($user && $user->role === 'muhafizh' && $user->muhafizh) {
            $santriPeganganQuery = Santri::with(['kelas', 'halaqah'])
                ->where('status', 'Aktif');

            $santriPegangan = $this->terapkanScopeMuhafizh(
                $santriPeganganQuery,
                $user->muhafizh
            )->get();

            $kelasIds = $santriPegangan->pluck('kelas_id')->filter()->unique()->values();

            $kelas = Kelas::whereIn('id_kelas', $kelasIds)
                ->orderBy('nama_kelas', 'asc')
                ->get();

            $halaqahIds = $santriPegangan->pluck('halaqah_id')->filter()->unique()->values();

            $halaqah = Halaqah::whereIn('id_halaqah', $halaqahIds)
                ->orderBy('grade_halaqah', 'asc')
                ->orderBy('nama_halaqah', 'asc')
                ->get();

            $gradeList = collect();
        } else {
            $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();

            $halaqah = collect();

            $gradeList = Halaqah::select('grade_halaqah')
                ->whereNotNull('grade_halaqah')
                ->when($kelas_id, function ($query) use ($kelas_id) {
                    $query->where('kelas_id', $kelas_id);
                })
                ->distinct()
                ->orderBy('grade_halaqah', 'asc')
                ->get();
        }

        $santriQuery = Santri::with(['kelas', 'halaqah', 'muhafizh', 'setoranTahfizh.surah'])
            ->where('status', 'Aktif');

        if ($user && $user->role === 'muhafizh') {
            if ($user->muhafizh) {
                $this->terapkanScopeMuhafizh($santriQuery, $user->muhafizh);
            } else {
                $santriQuery->whereRaw('1 = 0');
            }
        }

        $santri = $santriQuery
            ->when($kelas_id, function ($query) use ($kelas_id) {
                $query->where('kelas_id', $kelas_id);
            })
            ->when($halaqah_id, function ($query) use ($halaqah_id) {
                $query->where('halaqah_id', $halaqah_id);
            })
            ->when($grade_halaqah, function ($query) use ($grade_halaqah) {
                $query->whereHas('halaqah', function ($q) use ($grade_halaqah) {
                    $q->where('grade_halaqah', $grade_halaqah);
                });
            })
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nis', 'like', "%{$keyword}%")
                        ->orWhere('nama_santri', 'like', "%{$keyword}%")
                        ->orWhereHas('kelas', function ($kelasQuery) use ($keyword) {
                            $kelasQuery->where('nama_kelas', 'like', "%{$keyword}%");
                        })
                        ->orWhereHas('halaqah', function ($halaqahQuery) use ($keyword) {
                            $halaqahQuery->where('nama_halaqah', 'like', "%{$keyword}%")
                                ->orWhere('grade_halaqah', 'like', "%{$keyword}%");
                        });
                });
            })
            ->orderBy('nama_santri', 'asc')
            ->get();

        /*
|--------------------------------------------------------------------------
| Progres Juz Aktif Setiap Santri
|--------------------------------------------------------------------------
*/
        $progressJuzBySantri = $santri->mapWithKeys(
            function (Santri $item) {
                return [
                    $item->id_santri =>
                    $this->progressJuzService->hitung($item),
                ];
            }
        );

        /*
|--------------------------------------------------------------------------
| Ringkasan Evaluasi Grade Semester
|--------------------------------------------------------------------------
*/
        $evaluasiAktifBySantri = collect();
        $ringkasanEvaluasiBySantri = collect();

        if (
            $periodeAktif &&
            $tanggalMulaiPeriode &&
            $tanggalSelesaiPeriode
        ) {
            $santriIds = $santri
                ->pluck('id_santri')
                ->filter()
                ->values();

            /*
     * Pengajuan evaluasi yang sudah dibuat pada periode aktif.
     */
            $evaluasiAktifBySantri = EvaluasiGrade::query()
                ->whereIn('santri_id', $santriIds)
                ->where('semester', $semester)
                ->where('tahun_pelajaran', $tahunPelajaran)
                ->get()
                ->keyBy('santri_id');

            $tanggalMulaiEvaluasi =
                \Carbon\Carbon::parse($tanggalMulaiPeriode)
                ->toDateString();

            $tanggalSelesaiEvaluasi =
                \Carbon\Carbon::parse($tanggalSelesaiPeriode)
                ->toDateString();

            /*
     * Menghitung Ziyadah setiap santri pada semester aktif.
     */
            $ringkasanEvaluasiBySantri = $santri
                ->mapWithKeys(function ($item) use (
                    $tanggalMulaiEvaluasi,
                    $tanggalSelesaiEvaluasi
                ) {
                    $ziyadahSemester = $item->setoranTahfizh
                        ->filter(function ($setoran) use (
                            $tanggalMulaiEvaluasi,
                            $tanggalSelesaiEvaluasi
                        ) {
                            if (
                                $setoran->jenis_setoran !== 'Ziyadah' ||
                                $setoran->nilai === null
                            ) {
                                return false;
                            }

                            $tanggalSetoran =
                                \Carbon\Carbon::parse(
                                    $setoran->tanggal_setoran
                                )->toDateString();

                            return
                                $tanggalSetoran >=
                                $tanggalMulaiEvaluasi &&
                                $tanggalSetoran <=
                                $tanggalSelesaiEvaluasi;
                        })
                        ->sortByDesc(function ($setoran) {
                            return $setoran->tanggal_setoran
                                . '-'
                                . str_pad(
                                    $setoran->id_setoran,
                                    10,
                                    '0',
                                    STR_PAD_LEFT
                                );
                        });

                    $jumlahZiyadah =
                        $ziyadahSemester->count();

                    $rataRataZiyadah =
                        $jumlahZiyadah > 0
                        ? round(
                            (float) $ziyadahSemester
                                ->avg('nilai'),
                            2
                        )
                        : null;

                    $ziyadahTerakhir =
                        $ziyadahSemester->first();

                    $statusZiyadahTerakhir =
                        $ziyadahTerakhir
                        ->status_setoran
                        ?? null;

                    $gradeSaatIni = strtoupper(
                        trim(
                            $item->halaqah
                                ->grade_halaqah
                                ?? ''
                        )
                    );

                    $gradeTujuan = match ($gradeSaatIni) {
                        'C' => 'B',
                        'B' => 'A',
                        default => null,
                    };

                    $alasanTidakLayak = [];

                    if (!$gradeTujuan) {
                        $alasanTidakLayak[] =
                            'Santri sudah berada pada Grade A sebagai grade tertinggi.';
                    }

                    if ($jumlahZiyadah < 10) {
                        $alasanTidakLayak[] =
                            'Jumlah Ziyadah belum mencapai minimal 10 setoran.';
                    }

                    if (
                        $rataRataZiyadah === null ||
                        $rataRataZiyadah < 85
                    ) {
                        $alasanTidakLayak[] =
                            'Rata-rata nilai Ziyadah belum mencapai 85.';
                    }

                    if (
                        $statusZiyadahTerakhir ===
                        'Belum Tuntas'
                    ) {
                        $alasanTidakLayak[] =
                            'Ziyadah terakhir masih berstatus Belum Tuntas.';
                    }

                    return [
                        $item->id_santri => [
                            'grade_saat_ini' =>
                            $gradeSaatIni ?: '-',

                            'grade_tujuan' =>
                            $gradeTujuan,

                            'jumlah_ziyadah' =>
                            $jumlahZiyadah,

                            'rata_rata_ziyadah' =>
                            $rataRataZiyadah,

                            'status_ziyadah_terakhir' =>
                            $statusZiyadahTerakhir,

                            'layak_naik' =>
                            count($alasanTidakLayak) === 0,

                            'alasan_tidak_layak' =>
                            $alasanTidakLayak,
                        ],
                    ];
                });
        }

        $mutasiMasukBySantri = collect();

        if ($role === 'muhafizh' && $user->muhafizh) {
            $mutasiMasukBySantri = PindahGrade::with([
                'santri',
                'halaqahLama',
                'halaqahBaru',
                'muhafizhLama',
                'muhafizhBaru',
            ])
                ->where('muhafizh_baru_id', $user->muhafizh->id_muhafizh)
                ->when($tanggalMulaiPeriode && $tanggalSelesaiPeriode, function ($query) use ($tanggalMulaiPeriode, $tanggalSelesaiPeriode) {
                    $query->whereBetween('tanggal_pindah', [$tanggalMulaiPeriode, $tanggalSelesaiPeriode]);
                })
                ->whereDoesntHave('santri.setoranTahfizh', function ($query) {
                    $query->whereColumn('tanggal_setoran', '>=', 'pindah_grade.tanggal_pindah');
                })
                ->orderByDesc('tanggal_pindah')
                ->orderByDesc('id_pindah_grade')
                ->get()
                ->keyBy('santri_id');
        }

        $surah = MasterSurah::orderBy('nomor_surah', 'asc')->get();

        $masterJuzByNomor = MasterJuz::with([
            'surahAwal',
            'surahAkhir',
        ])
            ->orderBy('nomor_juz')
            ->get()
            ->keyBy('nomor_juz');

        return view('tahfizh.index', compact(
            'santri',
            'surah',
            'keyword',
            'kelas',
            'halaqah',
            'gradeList',
            'kelas_id',
            'halaqah_id',
            'grade_halaqah',
            'role',
            'canInputSetoran',
            'periodeAktif',
            'semester',
            'tahunPelajaran',
            'mutasiMasukBySantri',
            'evaluasiAktifBySantri',
            'ringkasanEvaluasiBySantri',
            'masterJuzByNomor',
            'progressJuzBySantri',
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validasiDataSetoran($request, true);

        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        if ($role !== 'muhafizh') {
            abort(
                403,
                'Hanya Muhafizh yang dapat menambahkan setoran tahfizh.'
            );
        }

        if (!$user->muhafizh) {
            abort(
                403,
                'Akun Muhafizh belum terhubung dengan data muhafizh.'
            );
        }

        $santri = Santri::with([
            'kelas',
            'halaqah',
        ])->findOrFail($data['santri_id']);

        if (
            (int) $santri->muhafizh_id !==
            (int) $user->muhafizh->id_muhafizh
        ) {
            abort(
                403,
                'Anda tidak memiliki akses untuk menambahkan setoran santri ini.'
            );
        }

        $tingkatKelasSantri = $this->ambilTingkatKelasDariNama(
            $santri->kelas->nama_kelas ?? null
        );

        $gradeSantri =
            $santri->halaqah->grade_halaqah ?? null;

        if (
            (string) $tingkatKelasSantri !==
            (string) $user->muhafizh->tingkat_kelas
        ) {
            abort(
                403,
                'Jenjang kelas santri tidak sesuai dengan scope muhafizh.'
            );
        }

        if (
            (string) $gradeSantri !==
            (string) $user->muhafizh->grade_halaqah
        ) {
            abort(
                403,
                'Grade halaqah santri tidak sesuai dengan scope muhafizh.'
            );
        }

        $this->validasiJuzSetoran(
            $data,
            $santri
        );

        if ($data['jenis_setoran'] === 'Ziyadah') {
            /*
             * Setelah Juz selesai, Ziyadah baru ditutup.
             */
            $this->progressJuzService
                ->pastikanBolehTambahZiyadah($santri);
        }

        if ($data['jenis_setoran'] === 'Ziyadah') {
            $surah = MasterSurah::findOrFail(
                $data['surah_id']
            );

            if (
                (int) $data['ayat_akhir'] >
                (int) $surah->jumlah_ayat
            ) {
                throw ValidationException::withMessages([
                    'ayat_akhir' =>
                    'Ayat akhir tidak boleh melebihi jumlah ayat Surah '
                        . $surah->nama_surah
                        . ' ('
                        . $surah->jumlah_ayat
                        . ' ayat).',
                ]);
            }
        }

        /*
     * Nilai/status dibentuk berdasarkan jenis setoran.
     */
        $data = $this->normalisasiDataSetoran($data);

        /*
     * Hanya memeriksa progres Ziyadah.
     * Muraja'ah tidak mengunci atau menentukan Ziyadah berikutnya.
     */
        $this->validasiUrutanZiyadah(
            $data,
            $santri->id_santri
        );

        /*
        |--------------------------------------------------------------------------
        | Simpan Setoran dan Absensi dalam Satu Transaksi
        |--------------------------------------------------------------------------
        */
        DB::transaction(
            function () use ($data) {
                SetoranTahfizh::create(
                    $data
                );

                $this->sinkronkanAbsensiTahfizh(
                    (int) $data['santri_id'],
                    $data['tanggal_setoran'],
                    $data['sesi_halaqah']
                );
            }
        );

        return redirect()
            ->route('setoran-tahfizh.index', [
                'keyword' => $request->keyword,
                'kelas_id' => $request->kelas_id_filter,
                'halaqah_id' => $request->halaqah_id_filter,
                'grade_halaqah' => $request->grade_halaqah_filter,
            ])
            ->with(
                'success',
                $data['jenis_setoran'] === 'Ziyadah'
                    ? 'Setoran Ziyadah berhasil ditambahkan.'
                    : 'Muraja\'ah berhasil dicatat.'
            );
    }

    public function update(Request $request, $id)
    {
        $data = $this->validasiDataSetoran($request, false);

        $user = Auth::user();
        $role = strtolower($user->role ?? '');

        if ($role !== 'muhafizh') {
            abort(
                403,
                'Hanya Muhafizh yang dapat mengedit setoran tahfizh.'
            );
        }

        $setoran = SetoranTahfizh::with([
            'santri.kelas',
            'santri.halaqah',
        ])->findOrFail($id);

        /*
        * Jenis setoran lama tidak boleh diubah karena dapat
        * merusak rangkaian progres Ziyadah.
        */
        if (
            $setoran->jenis_setoran !==
            $data['jenis_setoran']
        ) {
            throw ValidationException::withMessages([
                'jenis_setoran' =>
                'Jenis setoran tidak boleh diubah. '
                    . 'Silakan perbaiki data sesuai jenis setoran awal.',
            ]);
        }

        if (!$user->muhafizh) {
            abort(
                403,
                'Akun Muhafizh belum terhubung dengan data muhafizh.'
            );
        }

        if (
            (int) $setoran->santri->muhafizh_id !==
            (int) $user->muhafizh->id_muhafizh
        ) {
            abort(
                403,
                'Anda tidak memiliki akses untuk mengedit setoran santri ini.'
            );
        }

        $tingkatKelasSantri = $this->ambilTingkatKelasDariNama(
            $setoran->santri->kelas->nama_kelas ?? null
        );

        $gradeSantri =
            $setoran->santri->halaqah->grade_halaqah ?? null;

        if (
            (string) $tingkatKelasSantri !==
            (string) $user->muhafizh->tingkat_kelas
        ) {
            abort(
                403,
                'Jenjang kelas santri tidak sesuai dengan scope muhafizh.'
            );
        }

        if (
            (string) $gradeSantri !==
            (string) $user->muhafizh->grade_halaqah
        ) {
            abort(
                403,
                'Grade halaqah santri tidak sesuai dengan scope muhafizh.'
            );
        }

        $this->validasiJuzSetoran(
            $data,
            $setoran->santri,
            $setoran
        );

        if ($data['jenis_setoran'] === 'Ziyadah') {
            $surah = MasterSurah::findOrFail(
                $data['surah_id']
            );

            if (
                (int) $data['ayat_akhir'] >
                (int) $surah->jumlah_ayat
            ) {
                throw ValidationException::withMessages([
                    'ayat_akhir' =>
                    'Ayat akhir tidak boleh melebihi jumlah ayat Surah '
                        . $surah->nama_surah
                        . ' ('
                        . $surah->jumlah_ayat
                        . ' ayat).',
                ]);
            }
        }

        $data = $this->normalisasiDataSetoran($data);

        $this->validasiUrutanZiyadah(
            $data,
            $setoran->santri_id,
            $setoran
        );

        /*
|--------------------------------------------------------------------------
| Identitas Setoran Sebelum Diperbarui
|--------------------------------------------------------------------------
*/
        $tanggalSetoranLama =
            \Carbon\Carbon::parse(
                $setoran->tanggal_setoran
            )->toDateString();

        $sesiSetoranLama =
            $setoran->sesi_halaqah;

        $santriId =
            (int) $setoran->santri_id;

        /*
|--------------------------------------------------------------------------
| Update Setoran dan Sinkronisasi Absensi
|--------------------------------------------------------------------------
*/
        DB::transaction(
            function () use (
                $setoran,
                $data,
                $santriId,
                $tanggalSetoranLama,
                $sesiSetoranLama
            ) {
                $setoran->update(
                    $data
                );

                $tanggalSetoranBaru =
                    \Carbon\Carbon::parse(
                        $data['tanggal_setoran']
                    )->toDateString();

                $sesiSetoranBaru =
                    $data['sesi_halaqah'];

                /*
         * Sinkronkan tujuan tanggal dan sesi baru.
         */
                $this->sinkronkanAbsensiTahfizh(
                    $santriId,
                    $tanggalSetoranBaru,
                    $sesiSetoranBaru
                );

                /*
         * Jika tanggal atau sesi berubah, lokasi lama
         * juga harus diperiksa ulang.
         */
                $tanggalBerubah =
                    $tanggalSetoranLama
                    !==
                    $tanggalSetoranBaru;

                $sesiBerubah =
                    $sesiSetoranLama
                    !==
                    $sesiSetoranBaru;

                if (
                    $tanggalBerubah
                    ||
                    $sesiBerubah
                ) {
                    $this->sinkronkanAbsensiTahfizh(
                        $santriId,
                        $tanggalSetoranLama,
                        $sesiSetoranLama
                    );
                }
            }
        );

        return redirect()
            ->route(
                'setoran-tahfizh.riwayat',
                $setoran->santri_id
            )
            ->with(
                'success',
                'Setoran Tahfizh berhasil diperbarui.'
            );
    }

    public function riwayat($id)
    {
        $this->pastikanAksesTahfizh();

        $periodeAktif = PeriodeAkademik::where('status', 'Aktif')->first();

        $semester = $periodeAktif->semester ?? '-';
        $tahunPelajaran = $periodeAktif->tahun_pelajaran ?? '-';

        $user = Auth::user();

        $santriQuery = Santri::with(['kelas', 'halaqah', 'muhafizh'])
            ->where('id_santri', $id);

        if ($user && $user->role === 'muhafizh' && $user->muhafizh) {
            $this->terapkanScopeMuhafizh($santriQuery, $user->muhafizh);
        }

        $santri = $santriQuery->firstOrFail();

        /*
|--------------------------------------------------------------------------
| Progres Juz Aktif
|--------------------------------------------------------------------------
*/
        $progressJuz =
            $this->progressJuzService->hitung($santri);

        $setoran = SetoranTahfizh::with('surah')
            ->where('santri_id', $santri->id_santri)
            ->orderBy('tanggal_setoran', 'desc')
            ->orderBy('id_setoran', 'desc')
            ->get();

        $ujianJuz = UjianKenaikanJuz::with([
            'muhafizh',
            'pembuat',
        ])
            ->where('santri_id', $santri->id_santri)
            ->orderByDesc('tanggal_ujian')
            ->orderByDesc('id_ujian_juz')
            ->get();

        $setoranTerakhir = $setoran->first();

        $ziyadahTerakhir = $setoran->first(
            fn($item) =>
            $item->jenis_setoran === 'Ziyadah'
        );

        $murajaahTerakhir = $setoran->first(
            fn($item) =>
            $item->jenis_setoran === "Muraja'ah"
        );

        $totalSetoran = $setoran->count();

        $totalZiyadah = $setoran
            ->where('jenis_setoran', 'Ziyadah')
            ->count();

        $totalMurajaah = $setoran
            ->where('jenis_setoran', "Muraja'ah")
            ->count();

        $totalHalamanMurajaah = $setoran
            ->where('jenis_setoran', "Muraja'ah")
            ->sum('jumlah_halaman_murajaah');

        $juzTerakhir = $ziyadahTerakhir->juz ?? '-';

        $tanggalSetoranTerakhir =
            $setoranTerakhir->tanggal_setoran ?? '-';

        $statusTerakhir =
            $ziyadahTerakhir->status_setoran ?? '-';

        $juzAktif = (int) ($santri->juz_aktif ?? 1);

        $totalUjianJuz = $ujianJuz->count();

        $totalUjianLulus = $ujianJuz
            ->where('status_ujian', 'Lulus')
            ->count();

        $totalUjianTidakLulus = $ujianJuz
            ->where('status_ujian', 'Tidak Lulus')
            ->count();

        $ujianJuzTerakhir = $ujianJuz->first();

        $statusUjianTerakhir =
            $ujianJuzTerakhir->status_ujian ?? '-';

        $predikatUjianTerakhir =
            $ujianJuzTerakhir->predikat ?? '-';

        $nilaiUjianTerakhir =
            $ujianJuzTerakhir->nilai_ujian ?? '-';

        $surah = MasterSurah::orderBy('nomor_surah', 'asc')->get();

        return view('tahfizh.riwayat', compact(
            'santri',
            'setoran',
            'setoranTerakhir',
            'ziyadahTerakhir',
            'murajaahTerakhir',
            'totalSetoran',
            'totalZiyadah',
            'totalMurajaah',
            'totalHalamanMurajaah',
            'juzTerakhir',
            'tanggalSetoranTerakhir',
            'statusTerakhir',
            'surah',
            'periodeAktif',
            'semester',
            'tahunPelajaran',

            'ujianJuz',
            'juzAktif',
            'totalUjianJuz',
            'totalUjianLulus',
            'totalUjianTidakLulus',
            'ujianJuzTerakhir',
            'statusUjianTerakhir',
            'predikatUjianTerakhir',
            'nilaiUjianTerakhir',
            'progressJuz',
        ));
    }
}
