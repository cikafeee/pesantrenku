@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    .dashboard-main-section {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 24px 24px 26px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }

    .dashboard-main-section .dashboard-header {
        margin-bottom: 18px;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 9px;
        margin-bottom: 14px;
    }

    .dashboard-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 10px 12px;
        min-height: 62px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }

    .dashboard-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .dashboard-welcome-section {
        width: 100%;
    }

    .dashboard-card-info {
        min-width: 0;
    }

    .dashboard-card strong {
        display: block;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 4px;
        line-height: 1.25;
    }

    .dashboard-card span {
        display: block;
        color: #111827;
        font-size: 20px;
        line-height: 1.1;
        font-weight: 800;
    }

    .dashboard-card-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: #ecfdf5;
        color: #1F6F5F;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 16px;
    }

    .dashboard-note {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-left: 4px solid #2FA084;
        border-radius: 8px;
        padding: 10px 12px;
        color: #475569;
        font-size: 13px;
        line-height: 1.45;
        margin-bottom: 14px;
    }

    .dashboard-shortcut-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-top: 16px;
    }

    .dashboard-shortcut {
        background: white;
        border: 1px solid #d1fae5;
        border-radius: 8px;
        padding: 11px 12px;
        text-decoration: none;
        color: #111827;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .dashboard-shortcut i {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: #f0fdfa;
        color: #1F6F5F;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .dashboard-shortcut strong {
        display: block;
        font-size: 14px;
        color: #111827;
    }

    .dashboard-shortcut span {
        display: block;
        margin-top: 2px;
        font-size: 12px;
        color: #6b7280;
    }

    .dashboard-shortcut:hover {
        border-color: #2FA084;
        background: #f0fdfa;
    }

    .dashboard-activity-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 12px;
        margin-top: 18px;
    }

    .dashboard-panel {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 9px;
        padding: 13px 14px;
        min-width: 0;
    }

    .dashboard-panel h2 {
        margin: 0 0 14px 0;
        padding-bottom: 10px;
        font-size: 16px;
        line-height: 1.3;
        color: #1F6F5F;
        border-bottom: 1px solid #e5e7eb;
    }

    .dashboard-list {
        display: grid;
        gap: 10px;
    }

    .dashboard-list-item {
        border-bottom: 1px solid #f3f4f6;
        padding: 10px 0;
    }

    .dashboard-list-item:last-child {
        border-bottom: none;
    }

    .dashboard-list-item strong {
        display: block;
        font-size: 14px;
        color: #111827;
    }

    .dashboard-list-item span {
        display: block;
        margin-top: 3px;
        font-size: 12px;
        color: #6b7280;
        line-height: 1.4;
    }

    .dashboard-header {
        margin-bottom: 16px;
    }

    .dashboard-header h1 {
        margin: 0 0 6px 0;
    }

    .welcome-section {
        margin-bottom: 0;
    }

    .welcome-dashboard-card {
        background: linear-gradient(135deg, #ecfdf5 0%, #ffffff 100%);
        border: 1px solid #99f6e4;
        border-left: 6px solid #0f766e;
        border-radius: 14px;
        padding: 18px 22px;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
    }

    .welcome-dashboard-content {
        min-width: 0;
    }

    .welcome-label {
        display: block;
        color: #0f766e;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .welcome-dashboard-card h2 {
        margin: 0 0 6px;
        color: #111827;
        font-size: 24px;
        line-height: 1.22;
        font-weight: 800;
    }

    .welcome-dashboard-card p {
        margin: 0;
        color: #475569;
        font-size: 14px;
        line-height: 1.5;
        font-weight: 500;
    }

    @media (max-width: 700px) {
        .welcome-dashboard-card {
            padding: 18px;
        }

        .welcome-dashboard-card h2 {
            font-size: 21px;
        }

        .welcome-dashboard-card p {
            font-size: 13px;
        }

        .dashboard-main-section {
            padding: 16px;
        }
    }

    .periode-info {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: transparent;
        border: none;
        padding: 0;
        margin: 0;
        color: #374151;
        font-size: 13px;
        font-weight: 600;
    }

    .periode-info .periode-label {
        color: #6b7280;
        font-weight: 600;
    }

    .periode-info strong {
        color: #1F6F5F;
        font-weight: 700;
    }

    .periode-dot {
        width: 5px;
        height: 5px;
        border-radius: 999px;
        background: #9ca3af;
        display: inline-block;
    }

    .dashboard-scope-card {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        border-left: 4px solid #1F6F5F;
        border-radius: 10px;
        padding: 12px 14px;
        margin-bottom: 14px;
        color: #064e3b;
    }

    .dashboard-scope-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #ffffff;
        color: #1F6F5F;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 18px;
        border: 1px solid #bbf7d0;
    }

    .dashboard-scope-content strong {
        display: block;
        font-size: 13px;
        margin-bottom: 3px;
        color: #065f46;
    }

    .dashboard-scope-content span {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: #111827;
    }

    .dashboard-grid>a {
        text-decoration: none;
        color: inherit;
    }

    .dashboard-grid>a .dashboard-card {
        height: 100%;
        transition: all 0.18s ease;
    }

    .dashboard-grid>a:hover .dashboard-card {
        border-color: #2FA084;
        background: #f0fdfa;
        transform: translateY(-1px);
    }

    .dashboard-list-link {
        display: block;
        color: inherit;
        text-decoration: none;
        border-radius: 10px;
    }

    .dashboard-list-link .dashboard-list-item {
        padding: 10px 12px;
        border-radius: 10px;
        transition:
            background-color 0.22s ease,
            transform 0.18s ease,
            box-shadow 0.22s ease;
    }

    .dashboard-list-link:hover .dashboard-list-item {
        background: #f0fdfa;
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.08);
    }

    .dashboard-card span.card-label-small {
        font-size: 14px;
        font-weight: 700;
        color: #475569;
        line-height: 1.2;
    }
</style>



@php
$dashboardWelcomeMessage = match ($role) {
'pengasuhan' => 'Selamat datang di dashboard Bagian Pengasuhan. Berikut ringkasan master data, rekap kedisiplinan, perizinan, dan laporan akhir semester.',
'kepala' => 'Selamat datang di dashboard Kepala Kepesantrenan. Berikut ringkasan informasi utama untuk memantau data santri dan laporan pesantren.',
'musyrif' => 'Selamat datang di dashboard Musyrif. Berikut ringkasan santri asrama, kedisiplinan, dan perizinan yang menjadi tanggung jawab Anda.',
'muhafizh' => 'Selamat datang di dashboard Muhafizh. Berikut ringkasan santri halaqah, setoran tahfizh, absensi, dan mutasi grade masuk.',
'waka_tahfizh' => 'Selamat datang di dashboard Waka Tahfizh. Berikut ringkasan monitoring setoran, absensi tahfizh, dan mutasi grade santri.',
'ketua_rayon' => 'Selamat datang di dashboard Ketua Rayon. Berikut ringkasan data perizinan santri yang perlu dipantau.',
default => 'Selamat datang di halaman dashboard. Berikut ringkasan informasi sesuai hak akses Anda.',
};
@endphp

<div class="dashboard-page">
    <div class="dashboard-welcome-section">
        <div class="welcome-dashboard-card">
            <div class="welcome-dashboard-content">
                <span class="welcome-label">Assalamualaikum, Selamat Datang</span>
                <h2>{{ auth()->user()->name }}</h2>
                <p>{{ $dashboardWelcomeMessage }}</p>
            </div>
        </div>
    </div>

    <div class="dashboard-main-section">
        <div class="dashboard-header">
            <h1>Dashboard</h1>

            <div class="periode-info">
                <span class="periode-label">Periode Aktif</span>
                <span class="periode-dot"></span>
                <strong>Semester {{ $semesterAktif }}</strong>
                <span class="periode-dot"></span>
                <span>Tahun Pelajaran {{ $tahunPelajaranAktif }}</span>
            </div>
        </div>

        @if ($role === 'muhafizh' && !empty($scopeMuhafizhText))
        <div class="dashboard-scope-card">
            <div class="dashboard-scope-icon">
                <i class="bi bi-bookmark-check"></i>
            </div>

            <div class="dashboard-scope-content">
                <strong>Scope Halaqah Anda</strong>
                <span>Anda memegang {{ $scopeMuhafizhText }}</span>
            </div>
        </div>
        @endif

        <div class="dashboard-grid">
            @if ($role === 'pengasuhan')
            <a href="{{ route('santri.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Total Santri Aktif</strong>
                        <span>{{ $totalSantri }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </a>

            <!-- <a href="{{ route('santri.index', ['status_muhafizh' => 'belum']) }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Belum Punya Muhafizh</strong>
                        <span>{{ $totalSantriBelumPunyaMuhafizh }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-person-exclamation"></i>
                    </div>
                </div>
            </a> -->

            <a href="{{ route('rekap-kedisiplinan.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Perlu Tindak Lanjut</strong>
                        <span>{{ $totalPerluTindakLanjut }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-clipboard-data"></i>
                    </div>
                </div>
            </a>

            <a href="{{ route('perizinan.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Izin Aktif</strong>
                        <span>{{ $totalIzinAktif }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                </div>
            </a>

            <a href="{{ route('perizinan.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Izin Diajukan</strong>
                        <span>{{ $totalIzinDiajukan }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </a>

            <a href="{{ route('laporan-akhir-semester.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Laporan Akhir Semester</strong>
                        <span class="card-label-small">Pantau</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                </div>
            </a>

            @elseif ($role === 'kepala')
            <a href="{{ route('santri.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Total Santri Aktif</strong>
                        <span>{{ $totalSantri }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </a>

            <a href="{{ route('muhafizh.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Data Muhafizh</strong>
                        <span class="card-label-small">Pantau</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>
                </div>
            </a>

            <a href="{{ route('musyrif.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Data Musyrif</strong>
                        <span class="card-label-small">Pantau</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-person-workspace"></i>
                    </div>
                </div>
            </a>

            <a href="{{ route('laporan-akhir-semester.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Laporan Akhir Semester</strong>
                        <span class="card-label-small">Pantau</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                </div>
            </a>

            @elseif ($role === 'musyrif')
            <a href="{{ route('santri.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Santri Asrama Saya</strong>
                        <span>{{ $totalSantri }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </a>

            <a href="{{ route('rekap-kedisiplinan.index', ['status_tindak_lanjut' => 'Perlu Tindak Lanjut']) }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Perlu Tindak Lanjut</strong>
                        <span>{{ $totalPerluTindakLanjut }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-clipboard-data"></i>
                    </div>
                </div>
            </a>

            <a href="{{ route('perizinan.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Izin Aktif</strong>
                        <span>{{ $totalIzinAktif }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                </div>
            </a>

            <a href="{{ route('perizinan.index', ['status_izin' => 'Diajukan']) }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Izin Diajukan</strong>
                        <span>{{ $totalIzinDiajukan }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </a>

            @elseif ($role === 'muhafizh')
            <a href="{{ route('santri.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Santri Halaqah Saya</strong>
                        <span>{{ $totalSantri }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </a>

            <a href="{{ route('setoran-tahfizh.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Total Setoran Tahfizh</strong>
                        <span>{{ $totalSetoranTahfizh }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-journal-check"></i>
                    </div>
                </div>
            </a>

            <a href="{{ route('setoran-tahfizh.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Setoran Terbaru</strong>
                        <span>{{ $setoranTerbaru->count() }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
            </a>

            <a href="{{ route('setoran-tahfizh.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Mutasi Grade Masuk</strong>
                        <span>{{ $mutasiGradeMasuk->count() }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                </div>
            </a>

            @elseif ($role === 'waka_tahfizh')
            <a href="{{ route('setoran-tahfizh.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Total Setoran Tahfizh</strong>
                        <span>{{ $totalSetoranTahfizh }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-journal-check"></i>
                    </div>
                </div>
            </a>

            <a href="{{ route('setoran-tahfizh.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Setoran Terbaru</strong>
                        <span>{{ $setoranTerbaru->count() }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
            </a>

            <a href="{{ route('pindah-grade.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Total Mutasi Grade</strong>
                        <span>{{ $totalMutasiGrade }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                </div>
            </a>

            @elseif ($role === 'ketua_rayon')
            <a href="{{ route('perizinan.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Total Perizinan</strong>
                        <span>{{ $totalPerizinan }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-envelope-paper"></i>
                    </div>
                </div>
            </a>

            <a href="{{ route('perizinan.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Izin Aktif</strong>
                        <span>{{ $totalIzinAktif }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                </div>
            </a>

            <a href="{{ route('perizinan.index') }}">
                <div class="dashboard-card">
                    <div class="dashboard-card-info">
                        <strong>Izin Diajukan</strong>
                        <span>{{ $totalIzinDiajukan }}</span>
                    </div>
                    <div class="dashboard-card-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </a>
            @endif
        </div>

        <div class="dashboard-note">
            @if ($role === 'pengasuhan')
            Ringkasan dashboard untuk memantau master data, rekap kedisiplinan, perizinan, dan laporan akhir semester.
            @elseif ($role === 'kepala')
            Ringkasan dashboard untuk memantau data santri, muhafizh, musyrif, dan laporan akhir semester.
            @elseif ($role === 'musyrif')
            Ringkasan dashboard untuk memantau santri asrama, kedisiplinan, dan perizinan.
            @elseif ($role === 'muhafizh')
            Ringkasan dashboard untuk memantau santri halaqah, setoran, absensi, dan mutasi grade masuk.
            @elseif ($role === 'waka_tahfizh')
            Ringkasan dashboard untuk memantau setoran, absensi tahfizh, dan mutasi grade santri.
            @elseif ($role === 'ketua_rayon')
            Ringkasan dashboard untuk memantau data perizinan santri.
            @endif
        </div>

        <div class="dashboard-activity-grid">
            @if ($role === 'pengasuhan')
            <div class="dashboard-panel">
                <h2>Rekap Kedisiplinan</h2>

                <div class="dashboard-list">
                    @forelse ($pelanggaranTerbaru as $item)
                    <a href="{{ route('rekap-kedisiplinan.show', $item->santri_id) }}" class="dashboard-list-link">
                        <div class="dashboard-list-item">
                            <strong>{{ $item->santri->nama_santri ?? '-' }}</strong>
                            <span>
                                {{ $item->jenisPelanggaran->nama_pelanggaran ?? '-' }}
                                |
                                {{ $item->poin_negatif }} poin
                                |
                                {{ $item->tanggal }}
                            </span>
                        </div>
                    </a>
                    @empty
                    <div class="dashboard-list-item">
                        <span>Belum ada pelanggaran.</span>
                    </div>
                    @endforelse
                </div>
            </div>
            <div class="dashboard-panel">
                <h2>Perizinan Terbaru</h2>

                <div class="dashboard-list">
                    @forelse ($perizinanTerbaru as $item)
                    <a href="{{ route('perizinan.index', [
    'keyword' => $item->santri->nis ?? $item->santri->nama_santri ?? '',
    'status_izin' => $item->status_izin,
]) }}" class="dashboard-list-link">
                        <div class="dashboard-list-item">
                            <strong>{{ $item->santri->nama_santri ?? '-' }}</strong>
                            <span>
                                {{ $item->jenis_izin }}
                                |
                                {{ $item->santri->kelas->nama_kelas ?? '-' }}
                                |
                                {{ $item->status_izin }}
                                |
                                {{ $item->tanggal_mulai }}
                            </span>
                        </div>
                    </a>
                    @empty
                    <div class="dashboard-list-item">
                        <span>Belum ada data perizinan.</span>
                    </div>
                    @endforelse
                </div>
            </div>

            @elseif ($role === 'musyrif')
            <div class="dashboard-panel">
                <h2>Pelanggaran Terbaru</h2>

                <div class="dashboard-list">
                    @forelse ($pelanggaranTerbaru as $item)
                    <a href="{{ route('rekap-kedisiplinan.show', $item->santri_id) }}" class="dashboard-list-link">
                        <div class="dashboard-list-item">
                            <strong>{{ $item->santri->nama_santri ?? '-' }}</strong>
                            <span>
                                {{ $item->jenisPelanggaran->nama_pelanggaran ?? '-' }}
                                |
                                {{ $item->poin_negatif }} poin
                                |
                                {{ $item->tanggal }}
                            </span>
                        </div>
                    </a>
                    @empty
                    <div class="dashboard-list-item">
                        <span>Belum ada pelanggaran santri asrama Anda.</span>
                    </div>
                    @endforelse
                </div>
            </div>
            <div class="dashboard-panel">
                <h2>Perizinan Terbaru</h2>

                <div class="dashboard-list">
                    @forelse ($perizinanTerbaru as $item)
                    <a href="{{ route('perizinan.index') }}" class="dashboard-list-link">
                        <div class="dashboard-list-item">
                            <strong>{{ $item->santri->nama_santri ?? '-' }}</strong>
                            <span>
                                {{ $item->jenis_izin }}
                                |
                                {{ $item->santri->kelas->nama_kelas ?? '-' }}
                                |
                                {{ $item->status_izin }}
                                |
                                {{ $item->tanggal_mulai }}
                            </span>
                        </div>
                    </a>
                    @empty
                    <div class="dashboard-list-item">
                        <span>Belum ada perizinan santri asrama Anda.</span>
                    </div>
                    @endforelse
                </div>
            </div>
            @elseif ($role === 'muhafizh')
            <div class="dashboard-panel">
                <h2>Mutasi Grade Masuk</h2>

                <div class="dashboard-list">
                    @forelse ($mutasiGradeMasuk as $item)
                    <a href="{{ route('setoran-tahfizh.index', ['keyword' => $item->santri->nis ?? $item->santri->nama_santri ?? '']) }}"
                        class="dashboard-list-link">
                        <div class="dashboard-list-item">
                            <strong>{{ $item->santri->nama_santri ?? '-' }}</strong>
                            <span>
                                {{ $item->santri->kelas->nama_kelas ?? '-' }}
                                |
                                {{ $item->halaqahLama->nama_halaqah ?? '-' }}
                                Grade {{ $item->halaqahLama->grade_halaqah ?? '-' }}
                                →
                                {{ $item->halaqahBaru->nama_halaqah ?? '-' }}
                                Grade {{ $item->halaqahBaru->grade_halaqah ?? '-' }}
                                |
                                {{ \Carbon\Carbon::parse($item->tanggal_pindah)->format('d/m/Y') }}
                            </span>

                            @if (!empty($item->alasan))
                            <span>
                                Alasan: {{ $item->alasan }}
                            </span>
                            @endif
                        </div>
                    </a>
                    @empty
                    <div class="dashboard-list-item">
                        <span>Belum ada mutasi grade masuk ke pegangan Anda pada periode aktif.</span>
                    </div>
                    @endforelse
                </div>
            </div>

            <div class="dashboard-panel">
                <h2>Setoran Tahfizh Terbaru</h2>

                <div class="dashboard-list">
                    @forelse ($setoranTerbaru as $item)
                    <a href="{{ route('setoran-tahfizh.riwayat', $item->santri_id) }}" class="dashboard-list-link">
                        <div class="dashboard-list-item">
                            <strong>{{ $item->santri->nama_santri ?? '-' }}</strong>
                            <span>
                                {{ $item->surah->nama_surah ?? '-' }}
                                Ayat {{ $item->ayat_awal }} - {{ $item->ayat_akhir }}
                                |
                                {{ $item->tanggal_setoran }}
                            </span>
                        </div>
                    </a>
                    @empty
                    <div class="dashboard-list-item">
                        <span>Belum ada setoran tahfizh santri halaqah Anda.</span>
                    </div>
                    @endforelse
                </div>
            </div>

            @elseif ($role === 'waka_tahfizh')
            <div class="dashboard-panel">
                <h2>Setoran Tahfizh Terbaru</h2>

                <div class="dashboard-list">
                    @forelse ($setoranTerbaru as $item)
                    <a href="{{ route('setoran-tahfizh.riwayat', $item->santri_id) }}" class="dashboard-list-link">
                        <div class="dashboard-list-item">
                            <strong>{{ $item->santri->nama_santri ?? '-' }}</strong>
                            <span>
                                {{ $item->surah->nama_surah ?? '-' }}
                                Ayat {{ $item->ayat_awal }} - {{ $item->ayat_akhir }}
                                |
                                {{ $item->tanggal_setoran }}
                            </span>
                        </div>
                    </a>
                    @empty
                    <div class="dashboard-list-item">
                        <span>Belum ada setoran tahfizh.</span>
                    </div>
                    @endforelse
                </div>
            </div>

            @elseif ($role === 'ketua_rayon')
            <div class="dashboard-panel">
                <h2>Perizinan Terbaru</h2>

                <div class="dashboard-list">
                    @forelse ($perizinanTerbaru as $item)
                    <a href="{{ route('perizinan.index', [
    'keyword' => $item->santri->nis ?? $item->santri->nama_santri ?? '',
    'status_izin' => $item->status_izin,
]) }}" class="dashboard-list-link">
                        <div class="dashboard-list-item">
                            <strong>{{ $item->santri->nama_santri ?? '-' }}</strong>
                            <span>
                                {{ $item->jenis_izin }}
                                |
                                {{ $item->santri->kelas->nama_kelas ?? '-' }}
                                |
                                {{ $item->status_izin }}
                                |
                                {{ $item->tanggal_mulai }}
                            </span>
                        </div>
                    </a>
                    @empty
                    <div class="dashboard-list-item">
                        <span>Belum ada data perizinan.</span>
                    </div>
                    @endforelse
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection