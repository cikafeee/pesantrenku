<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\HalaqahController;
use App\Http\Controllers\AsramaController;
use App\Http\Controllers\TahfizhController;
use App\Http\Controllers\PerizinanSantriController;
use App\Models\Halaqah;
use App\Http\Controllers\AbsensiTahfizhController;
use App\Http\Controllers\JenisPelanggaranController;
use App\Http\Controllers\JenisPrestasiController;
use App\Http\Controllers\PelanggaranSantriController;
use App\Http\Controllers\PrestasiSantriController;
use App\Http\Controllers\RekapKedisiplinanController;
use App\Http\Controllers\TindakLanjutKedisiplinanController;
use App\Http\Controllers\MuhafizhController;
use App\Http\Controllers\MusyrifController;
use App\Http\Controllers\LaporanAkhirSemesterController;
use App\Http\Controllers\PeriodeAkademikController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PindahGradeController;
use App\Http\Controllers\UjianKenaikanJuzController;
use App\Http\Controllers\EvaluasiGradeController;
use App\Http\Controllers\ValidasiEvaluasiGradeController;
use App\Http\Controllers\UjianTahfizhSemesterController;
use App\Http\Controllers\ValidasiUjianTahfizhSemesterController;
use App\Http\Controllers\LatihannnController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('guest')->group(function () {
    Route::get(
        '/forgot-password',
        [
            PasswordResetController::class,
            'showForgotPassword',
        ]
    )->name('password.request');

    Route::post(
        '/forgot-password',
        [
            PasswordResetController::class,
            'sendResetLink',
        ]
    )->name('password.email');

    Route::get(
        '/reset-password/{token}',
        [
            PasswordResetController::class,
            'showResetPassword',
        ]
    )->name('password.reset');

    Route::post(
        '/reset-password',
        [
            PasswordResetController::class,
            'resetPassword',
        ]
    )->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::post(
        '/laporan-akhir-semester/{periode}/snapshot/sinkronkan',
        [
            LaporanAkhirSemesterController::class,
            'sinkronkanSnapshot',
        ]
    )->name(
        'laporan-akhir-semester.snapshot.sinkronkan'
    );

    Route::post(
        '/laporan-akhir-semester/{periode}/snapshot/finalkan',
        [
            LaporanAkhirSemesterController::class,
            'finalkanSnapshot',
        ]
    )->name(
        'laporan-akhir-semester.snapshot.finalkan'
    );

    Route::get('/santri', [SantriController::class, 'index'])->name('santri.index');
    Route::get('/santri/create', [SantriController::class, 'create'])->name('santri.create');
    Route::post('/santri', [SantriController::class, 'store'])->name('santri.store');

    Route::get(
        '/santri-kelas/{kelasId}',
        [SantriController::class, 'getSantriByKelas']
    )->name('santri.by-kelas');

    Route::post(
        '/santri/kenaikan-kelas',
        [SantriController::class, 'kenaikanKelas']
    )->name('santri.kenaikan-kelas');
    
    Route::get('/santri/{id}/edit', [SantriController::class, 'edit'])->name('santri.edit');
    Route::put('/santri/{id}', [SantriController::class, 'update'])->name('santri.update');
    Route::delete('/santri/{id}', [SantriController::class, 'destroy'])->name('santri.destroy');

    Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
    Route::get('/kelas/create', [KelasController::class, 'create'])->name('kelas.create');
    Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
    Route::get('/kelas/{id}/edit', [KelasController::class, 'edit'])->name('kelas.edit');
    Route::put('/kelas/{id}', [KelasController::class, 'update'])->name('kelas.update');
    Route::delete('/kelas/{id}', [KelasController::class, 'destroy'])->name('kelas.destroy');

    Route::get('/halaqah', [HalaqahController::class, 'index'])->name('halaqah.index');
    Route::get('/halaqah/create', [HalaqahController::class, 'create'])->name('halaqah.create');
    Route::post('/halaqah', [HalaqahController::class, 'store'])->name('halaqah.store');
    Route::get('/halaqah/{id}/edit', [HalaqahController::class, 'edit'])->name('halaqah.edit');
    Route::put('/halaqah/{id}', [HalaqahController::class, 'update'])->name('halaqah.update');
    Route::delete('/halaqah/{id}', [HalaqahController::class, 'destroy'])->name('halaqah.destroy');

    Route::get('/get-halaqah-by-kelas/{kelas_id}', function ($kelas_id) {
        $halaqah = Halaqah::where('kelas_id', $kelas_id)
            ->orderBy('grade_halaqah', 'asc')
            ->orderBy('nama_halaqah', 'asc')
            ->get();

        return response()->json($halaqah);
    })->name('get-halaqah-by-kelas');

    Route::get('/get-asrama-by-kelas/{kelasId}', [SantriController::class, 'getAsramaByKelas']);

    Route::resource('asrama', AsramaController::class)->except(['create', 'show', 'edit']);

    Route::get('/setoran-tahfizh', [TahfizhController::class, 'index'])->name('setoran-tahfizh.index');
    Route::post('/setoran-tahfizh', [TahfizhController::class, 'store'])->name('setoran-tahfizh.store');
    Route::put('/setoran-tahfizh/{santri}', [TahfizhController::class, 'update'])->name('setoran-tahfizh.update');
    Route::get('/setoran-tahfizh/{santri}/riwayat', [TahfizhController::class, 'riwayat'])
        ->name('setoran-tahfizh.riwayat');

    Route::get('/absensi-tahfizh', [AbsensiTahfizhController::class, 'index'])->name('absensi-tahfizh.index');
    Route::post('/absensi-tahfizh', [AbsensiTahfizhController::class, 'store'])->name('absensi-tahfizh.store');

    Route::get('/absensi-tahfizh-riwayat', [AbsensiTahfizhController::class, 'riwayat'])
        ->name('absensi-tahfizh.riwayat');

    Route::get('/absensi-tahfizh-riwayat/detail', [AbsensiTahfizhController::class, 'showRiwayat'])
        ->name('absensi-tahfizh.riwayat-detail');

    Route::resource('/jenis-pelanggaran', JenisPelanggaranController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameters([
            'jenis-pelanggaran' => 'jenisPelanggaran'
        ]);

    Route::resource('/jenis-prestasi', JenisPrestasiController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameters([
            'jenis-prestasi' => 'jenisPrestasi'
        ]);

    Route::resource('/pelanggaran-santri', PelanggaranSantriController::class)
        ->only(['index', 'store', 'destroy'])
        ->parameters([
            'pelanggaran-santri' => 'pelanggaranSantri'
        ]);
    Route::put('/pelanggaran-santri/{id}', [PelanggaranSantriController::class, 'update'])->name('pelanggaran-santri.update');

    Route::resource('/prestasi-santri', PrestasiSantriController::class)
        ->only(['index', 'store', 'destroy'])
        ->parameters([
            'prestasi-santri' => 'prestasiSantri'
        ]);
    Route::put('/prestasi-santri/{id}', [PrestasiSantriController::class, 'update'])->name('prestasi-santri.update');

    Route::get('/rekap-kedisiplinan', [RekapKedisiplinanController::class, 'index'])
        ->name('rekap-kedisiplinan.index');

    Route::get('/rekap-kedisiplinan/{santri}', [RekapKedisiplinanController::class, 'show'])
        ->name('rekap-kedisiplinan.show');

    Route::post(
        '/tindak-lanjut-kedisiplinan',
        [TindakLanjutKedisiplinanController::class, 'store']
    )->name('tindak-lanjut-kedisiplinan.store');

    Route::put(
        '/tindak-lanjut-kedisiplinan/{tindakLanjut}',
        [TindakLanjutKedisiplinanController::class, 'update']
    )->name('tindak-lanjut-kedisiplinan.update');

    Route::delete(
        '/tindak-lanjut-kedisiplinan/{tindakLanjut}',
        [TindakLanjutKedisiplinanController::class, 'destroy']
    )->name('tindak-lanjut-kedisiplinan.destroy');

    Route::get('/muhafizh', [MuhafizhController::class, 'index'])->name('muhafizh.index');
    Route::post('/muhafizh', [MuhafizhController::class, 'store'])->name('muhafizh.store');
    Route::put('/muhafizh/{id}', [MuhafizhController::class, 'update'])->name('muhafizh.update');
    Route::delete('/muhafizh/{id}', [MuhafizhController::class, 'destroy'])->name('muhafizh.destroy');

    Route::get('/musyrif', [MusyrifController::class, 'index'])->name('musyrif.index');
    Route::post('/musyrif', [MusyrifController::class, 'store'])->name('musyrif.store');
    Route::put('/musyrif/{id}', [MusyrifController::class, 'update'])->name('musyrif.update');
    Route::delete('/musyrif/{id}', [MusyrifController::class, 'destroy'])->name('musyrif.destroy');

    Route::get('/perizinan', [PerizinanSantriController::class, 'index'])->name('perizinan.index');
    Route::post('/perizinan', [PerizinanSantriController::class, 'store'])->name('perizinan.store');
    Route::put('/perizinan/{id}', [PerizinanSantriController::class, 'update'])->name('perizinan.update');
    Route::delete('/perizinan/{id}', [PerizinanSantriController::class, 'destroy'])->name('perizinan.destroy');
    Route::patch('/perizinan/{id}/validasi', [PerizinanSantriController::class, 'validasi'])
        ->name('perizinan.validasi');

    Route::patch('/perizinan/{id}/setujui', [PerizinanSantriController::class, 'setujui'])
        ->name('perizinan.setujui');

    Route::patch('/perizinan/{id}/tolak', [PerizinanSantriController::class, 'tolak'])
        ->name('perizinan.tolak');

    Route::patch('/perizinan/{id}/selesai', [PerizinanSantriController::class, 'selesai'])
        ->name('perizinan.selesai');

    Route::get('/laporan-akhir-semester', [LaporanAkhirSemesterController::class, 'index'])->name('laporan-akhir-semester.index');
    Route::get('/laporan-akhir-semester-export', [LaporanAkhirSemesterController::class, 'export'])->name('laporan-akhir-semester.export');
    Route::get('/laporan-akhir-semester/{santri}', [LaporanAkhirSemesterController::class, 'show'])->name('laporan-akhir-semester.show');

    Route::resource('periode-semester', PeriodeAkademikController::class)
        ->except(['create', 'show', 'edit'])
        ->names([
            'index' => 'periode-akademik.index',
            'store' => 'periode-akademik.store',
            'update' => 'periode-akademik.update',
            'destroy' => 'periode-akademik.destroy',
        ]);

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{id}/status', [UserController::class, 'updateStatus'])->name('users.update-status');

    Route::get('/pindah-grade', [PindahGradeController::class, 'index'])
        ->name('pindah-grade.index');

    Route::post(
        '/ujian-kenaikan-juz',
        [UjianKenaikanJuzController::class, 'store']
    )->name('ujian-juz.store');

    Route::post(
        '/evaluasi-grade',
        [EvaluasiGradeController::class, 'store']
    )->name('evaluasi-grade.store');

    Route::get(
        '/validasi-evaluasi-grade',
        [
            ValidasiEvaluasiGradeController::class,
            'index',
        ]
    )->name('validasi-evaluasi-grade.index');

    Route::put(
        '/validasi-evaluasi-grade/{id}',
        [
            ValidasiEvaluasiGradeController::class,
            'proses',
        ]
    )->name('validasi-evaluasi-grade.proses');

    Route::get(
        '/ujian-tahfizh-semester',
        [
            UjianTahfizhSemesterController::class,
            'index',
        ]
    )->name('ujian-tahfizh-semester.index');

    Route::post(
        '/ujian-tahfizh-semester/simpan-draft',
        [
            UjianTahfizhSemesterController::class,
            'simpanDraft',
        ]
    )->name(
        'ujian-tahfizh-semester.simpan-draft'
    );

    Route::put(
        '/ujian-tahfizh-semester/ajukan-semua',
        [
            UjianTahfizhSemesterController::class,
            'ajukanSemua',
        ]
    )->name(
        'ujian-tahfizh-semester.ajukan-semua'
    );

    Route::get(
        '/validasi-ujian-tahfizh-semester',
        [
            ValidasiUjianTahfizhSemesterController::class,
            'index',
        ]
    )->name(
        'validasi-ujian-tahfizh-semester.index'
    );

    Route::put(
        '/validasi-ujian-tahfizh-semester/{muhafizhId}/setujui-semua',
        [
            ValidasiUjianTahfizhSemesterController::class,
            'setujuiSemua',
        ]
    )->name(
        'validasi-ujian-tahfizh-semester.setujui-semua'
    );
});
