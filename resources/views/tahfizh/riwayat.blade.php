@extends('layouts.app')
@section('title', 'Riwayat Tahfizh')
@section('content')

<style>
    .riwayat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .detail-summary-section {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
        align-items: start;
    }

    .detail-table-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
        align-self: start;
    }

    .detail-table-card h3 {
        margin: 0;
        padding: 14px 16px;
        font-size: 16px;
        font-weight: 700;
        color: #1F6F5F;
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
    }

    .detail-mini-table {
        width: 100%;
        border-collapse: collapse;
    }

    .detail-mini-table th,
    .detail-mini-table td {
        padding: 10px 14px;
        font-size: 14px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: top;
    }

    .detail-mini-table tr:last-child th,
    .detail-mini-table tr:last-child td {
        border-bottom: none;
    }

    .detail-mini-table th {
        width: 36%;
        background: #fcfcfc;
        color: #374151;
        text-align: left;
        font-weight: 600;
        white-space: nowrap;
    }

    .detail-mini-table td {
        color: #111827;
        font-weight: 500;
    }

    @media (max-width: 900px) {
        .detail-summary-section {
            grid-template-columns: 1fr;
        }
    }

    .table-riwayat-tahfizh {
        font-size: 13px;
    }

    .table-riwayat-tahfizh th,
    .table-riwayat-tahfizh td {
        padding: 8px 10px;
        vertical-align: middle;
    }

    .table-riwayat-tahfizh th {
        white-space: nowrap;
    }

    .table-riwayat-tahfizh td:nth-child(1),
    .table-riwayat-tahfizh td:nth-child(3),
    .table-riwayat-tahfizh td:nth-child(5),
    .table-riwayat-tahfizh td:nth-child(6),
    .table-riwayat-tahfizh td:nth-child(7) {
        text-align: center;
    }

    .table-riwayat-tahfizh th:nth-child(1) {
        width: 55px;
    }

    .table-riwayat-tahfizh th:nth-child(3) {
        width: 90px;
    }

    .table-riwayat-tahfizh th:nth-child(5) {
        width: 110px;
    }

    .table-riwayat-tahfizh th:nth-child(6) {
        width: 110px;
    }

    .table-riwayat-tahfizh th:nth-child(7) {
        width: 80px;
    }

    .text-center {
        text-align: center;
        vertical-align: middle;
    }

    .modal-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px 22px;
        width: 100%;
    }

    .modal-form-grid .form-group {
        margin-bottom: 0;
    }

    .modal-form-grid .form-group-full {
        grid-column: 1 / -1;
    }

    .modal-form-grid select,
    .modal-form-grid input,
    .modal-form-grid textarea {
        width: 100%;
        max-width: 100%;
    }

    .badge-hasil {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-tuntas {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .badge-murajaah {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .page-title-block {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .page-title-block h1 {
        margin: 0;
    }

    .periode-panel {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #374151;
        font-size: 13px;
        font-weight: 600;
    }

    .periode-panel .periode-label {
        color: #6b7280;
        font-weight: 600;
    }

    .periode-panel strong {
        color: #1F6F5F;
        font-weight: 700;
    }

    .periode-panel small {
        color: #374151;
        font-size: 13px;
        font-weight: 600;
    }

    .periode-dot {
        width: 5px;
        height: 5px;
        border-radius: 999px;
        background: #9ca3af;
        display: inline-block;
    }

    .modal-edit-error,
    .modal-js-error {
        margin-bottom: 16px;
        padding: 12px 14px;
        border-radius: 10px;
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.45;
    }

    .modal-edit-error ul,
    .modal-js-error ul {
        margin: 0;
        padding-left: 18px;
    }

    .modal-edit-error li,
    .modal-js-error li {
        margin: 0;
    }

    .field-hidden {
        display: none !important;
    }

    .form-help-text {
        display: block;
        margin-top: 5px;
        color: #6b7280;
        font-size: 12px;
        line-height: 1.4;
    }

    .badge-belum-tuntas {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .badge-murajaah-tercatat {
        background: #dbeafe;
        color: #1e40af;
        border: 1px solid #bfdbfe;
    }

    .section-history {
        margin-top: 22px;
    }

    .section-history-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
    }

    .section-history-header h2 {
        margin: 0;
        font-size: 18px;
        color: #1F6F5F;
    }

    .section-history-header small {
        color: #64748b;
        font-size: 13px;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .table-riwayat-ujian {
        width: 100%;
        min-width: 1120px;
        border-collapse: collapse;
        font-size: 13px;
    }

    .table-riwayat-ujian th,
    .table-riwayat-ujian td {
        padding: 9px 10px;
        border: 1px solid #e5e7eb;
        vertical-align: middle;
    }

    .table-riwayat-ujian th {
        background: #f3f4f6;
        color: #374151;
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }

    .table-riwayat-ujian td {
        color: #111827;
    }

    .badge-ujian-lulus {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .badge-ujian-tidak-lulus {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .badge-predikat {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 999px;
        background: #eef2ff;
        color: #3730a3;
        border: 1px solid #c7d2fe;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .progress-juz-card {
        margin-bottom: 22px;
        padding: 16px 18px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .progress-juz-card-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        padding-bottom: 13px;
        margin-bottom: 13px;
        border-bottom: 1px solid #e5e7eb;
    }

    .progress-juz-card-title {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .progress-juz-card-title i {
        margin-top: 2px;
        color: #1F6F5F;
        font-size: 20px;
    }

    .progress-juz-card-title h3 {
        margin: 0 0 3px;
        color: #111827;
        font-size: 17px;
    }

    .progress-juz-card-title small {
        color: #64748b;
        font-size: 12px;
    }

    .progress-juz-number {
        color: #1F6F5F;
        font-size: 15px;
        font-weight: 800;
        white-space: nowrap;
    }

    .progress-juz-detail-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .progress-juz-detail {
        padding: 11px 12px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 9px;
    }

    .progress-juz-detail strong {
        display: block;
        margin-bottom: 5px;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .progress-juz-detail span {
        color: #111827;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.4;
    }

    .progress-juz-rekomendasi {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-top: 12px;
        padding: 11px 13px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        border-radius: 9px;
        color: #166534;
        font-size: 13px;
        line-height: 1.45;
    }

    .progress-juz-rekomendasi i {
        flex: 0 0 auto;
        margin-top: 1px;
    }

    .badge-progress-riwayat {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .progress-riwayat-belum-mulai {
        background: #f3f4f6;
        color: #4b5563;
        border: 1px solid #d1d5db;
    }

    .progress-riwayat-dalam-proses {
        background: #dbeafe;
        color: #1e40af;
        border: 1px solid #bfdbfe;
    }

    .progress-riwayat-belum-tuntas {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .progress-riwayat-siap-ujian {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .progress-riwayat-siap-ujian-ulang {
        background: #ffedd5;
        color: #9a3412;
        border: 1px solid #fdba74;
    }

    .progress-riwayat-juz-selesai {
        background: #ede9fe;
        color: #5b21b6;
        border: 1px solid #c4b5fd;
    }

    .progress-riwayat-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    @media (max-width: 900px) {
        .progress-juz-detail-grid {
            grid-template-columns: 1fr;
        }

        .progress-juz-card-header {
            flex-direction: column;
        }
    }

    .summary-inline-item {
        white-space: nowrap;
    }

    .summary-separator {
        display: inline-block;
        margin: 0 5px;
        color: #94a3b8;
    }

    .summary-subtext {
        margin-top: 5px;
        color: #64748b;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.4;
    }
</style>

<div class="riwayat-header">
    <div class="page-title-block">
        <h1>Riwayat Tahfizh</h1>

        <div class="periode-panel">
            <span class="periode-label">Periode Aktif</span>
            <span class="periode-dot"></span>
            <strong>Semester {{ $semester ?? '-' }}</strong>
            <span class="periode-dot"></span>
            <small>Tahun Pelajaran {{ $tahunPelajaran ?? '-' }}</small>
        </div>
    </div>

    <a href="{{ route('setoran-tahfizh.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="detail-summary-section">
    <div class="detail-table-card">
        <h3>Informasi Santri</h3>

        <table class="detail-mini-table">
            <tr>
                <th>Nama Santri</th>
                <td>{{ $santri->nama_santri }}</td>
            </tr>
            <tr>
                <th>NIS</th>
                <td>{{ str_pad($santri->nis, 7, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
                <th>Kelas</th>
                <td>{{ $santri->kelas->nama_kelas ?? '-' }}</td>
            </tr>
            <tr>
                <th>Grade</th>
                <td>{{ $santri->halaqah->grade_halaqah ?? '-' }}</td>
            </tr>
            <tr>
                <th>Halaqah</th>
                <td>{{ $santri->halaqah->nama_halaqah ?? '-' }}</td>
            </tr>
            <tr>
                <th>Muhafizh</th>
                <td>{{ $santri->muhafizh->nama_muhafizh ?? '-' }}</td>
            </tr>
            <tr>
                <th>Juz Aktif</th>
                <td>
                    <strong>
                        Juz {{ $progressJuz['nomor_juz'] }}
                    </strong>
                </td>
            </tr>
        </table>
    </div>

    <div class="detail-table-card">
        <h3>Ringkasan Tahfizh</h3>

        <table class="detail-mini-table">
            <tr>
                <th>Total Aktivitas</th>

                <td>
                    <strong>{{ $totalSetoran }}</strong>
                    setoran
                </td>
            </tr>

            <tr>
                <th>Rincian Setoran</th>

                <td>
                    <span class="summary-inline-item">
                        {{ $totalZiyadah }} Ziyadah
                    </span>

                    <span class="summary-separator">•</span>

                    <span class="summary-inline-item">
                        {{ $totalMurajaah }} Muraja'ah
                    </span>

                    <span class="summary-separator">•</span>

                    <span class="summary-inline-item">
                        {{ $totalHalamanMurajaah }} turus
                    </span>
                </td>
            </tr>

            <tr>
                <th>Setoran Terakhir</th>

                <td>
                    @if (!$setoranTerakhir)
                    -
                    @else
                    <strong>
                        {{ \Carbon\Carbon::parse(
                        $setoranTerakhir->tanggal_setoran
                    )->format('d/m/Y') }}
                    </strong>

                    <div class="summary-subtext">
                        {{ $setoranTerakhir->jenis_setoran }}

                        @if (
                        $setoranTerakhir->jenis_setoran
                        === 'Ziyadah'
                        )
                        <span class="summary-separator">
                            •
                        </span>

                        Juz {{ $setoranTerakhir->juz }}

                        <span class="summary-separator">
                            •
                        </span>

                        {{ $setoranTerakhir
                            ->status_setoran ?? '-' }}
                        @else
                        <span class="summary-separator">
                            •
                        </span>

                        Juz {{ $setoranTerakhir->juz }}

                        <span class="summary-separator">
                            •
                        </span>

                        {{ $setoranTerakhir
                            ->jumlah_halaman_murajaah ?? 0 }}
                        turus
                        @endif
                    </div>
                    @endif
                </td>
            </tr>

            <tr>
                <th>Ujian Juz Terakhir</th>

                <td>
                    @if (!$ujianJuzTerakhir)
                    -
                    @else
                    @if (
                    $ujianJuzTerakhir->status_ujian
                    === 'Lulus'
                    )
                    <span
                        class="
                            badge-hasil
                            badge-ujian-lulus
                        ">
                        Lulus
                    </span>
                    @else
                    <span
                        class="
                            badge-hasil
                            badge-ujian-tidak-lulus
                        ">
                        Tidak Lulus
                    </span>
                    @endif

                    <div class="summary-subtext">
                        Juz {{ $ujianJuzTerakhir->juz_diuji }}

                        <span class="summary-separator">
                            •
                        </span>

                        Nilai
                        {{ $ujianJuzTerakhir->nilai_ujian }}

                        <span class="summary-separator">
                            •
                        </span>

                        {{ $ujianJuzTerakhir->predikat }}
                    </div>
                    @endif
                </td>
            </tr>
        </table>
    </div>
</div>

@php
$kelasProgressRiwayat = match (
$progressJuz['status_kode']
) {
'belum_mulai' =>
'progress-riwayat-belum-mulai',

'dalam_proses' =>
'progress-riwayat-dalam-proses',

'belum_tuntas' =>
'progress-riwayat-belum-tuntas',

'siap_ujian' =>
'progress-riwayat-siap-ujian',

'siap_ujian_ulang' =>
'progress-riwayat-siap-ujian-ulang',

'juz_30_selesai' =>
'progress-riwayat-juz-selesai',

default =>
'progress-riwayat-error',
};

$masterJuzAktif =
$progressJuz['master_juz'] ?? null;

$ziyadahAktifTerakhir =
$progressJuz['ziyadah_terakhir'] ?? null;

$ujianAktifTerakhir =
$progressJuz['ujian_terakhir'] ?? null;
@endphp

<div class="progress-juz-card">
    <div class="progress-juz-card-header">
        <div class="progress-juz-card-title">
            <i class="bi bi-book-half"></i>

            <div>
                <h3>Progres Juz Aktif</h3>

                <small>
                    Posisi hafalan baru santri saat ini.
                </small>
            </div>
        </div>

        <div class="progress-juz-number">
            Juz {{ $progressJuz['nomor_juz'] }}
        </div>
    </div>

    <div class="progress-juz-detail-grid">
        <div class="progress-juz-detail">
            <strong>Status Progres</strong>

            <span
                class="
                    badge-progress-riwayat
                    {{ $kelasProgressRiwayat }}
                ">
                {{ $progressJuz['status_label'] }}
            </span>
        </div>

        <div class="progress-juz-detail">
            <strong>Batas Juz</strong>

            <span>
                @if ($masterJuzAktif)
                {{ $masterJuzAktif->surahAwal
                        ->nama_surah ?? '-' }}

                ayat
                {{ $masterJuzAktif->ayat_awal }}

                -

                {{ $masterJuzAktif->surahAkhir
                        ->nama_surah ?? '-' }}

                ayat
                {{ $masterJuzAktif->ayat_akhir }}
                @else
                -
                @endif
            </span>
        </div>

        <div class="progress-juz-detail">
            <strong>Ziyadah Terakhir Juz Aktif</strong>

            <span>
                @if ($ziyadahAktifTerakhir)
                {{ $ziyadahAktifTerakhir->surah
                        ->nama_surah ?? '-' }}

                ayat
                {{ $ziyadahAktifTerakhir->ayat_awal }}
                –
                {{ $ziyadahAktifTerakhir->ayat_akhir }}

                <br>

                Nilai
                {{ $ziyadahAktifTerakhir->nilai ?? '-' }}
                —
                {{ $ziyadahAktifTerakhir
                        ->status_setoran ?? '-' }}
                @else
                Belum ada Ziyadah.
                @endif
            </span>
        </div>

        @if ($ujianAktifTerakhir)
        <div class="progress-juz-detail">
            <strong>Ujian Terakhir Juz Aktif</strong>

            <span>
                Nilai
                {{ $ujianAktifTerakhir->nilai_ujian }}

                —
                {{ $ujianAktifTerakhir->predikat }}

                <br>

                {{ $ujianAktifTerakhir->status_ujian }}
            </span>
        </div>
        @endif

        <div class="progress-juz-detail">
            <strong>Siap Mengikuti Ujian</strong>

            <span>
                {{ $progressJuz['siap_ujian']
                    ? 'Ya'
                    : 'Belum' }}
            </span>
        </div>
    </div>

    <div class="progress-juz-rekomendasi">
        <i class="bi bi-info-circle"></i>

        <span>
            {{ $progressJuz['rekomendasi'] }}
        </span>
    </div>
</div>

<div class="section-history-header">
    <div>
        <h2>Riwayat Setoran Tahfizh</h2>
        <small>
            Catatan Ziyadah dan Muraja'ah santri.
        </small>
    </div>
</div>

<table class="table-riwayat-tahfizh">
    <thead>
        <tr>
            <th class="text-center" style="width: 60px;">
                No
            </th>

            <th>Tanggal</th>

            <th class="text-center">
                Jenis
            </th>

            <th class="text-center">
                Juz
            </th>

            <th>Surah</th>

            <th class="text-center">
                Ayat
            </th>

            <th class="text-center">
                Nilai
            </th>

            <th class="text-center">
                Hasil/Turus
            </th>

            <th>Catatan</th>

            @if (auth()->user()->role === 'muhafizh')
            <th class="text-center">
                Aksi
            </th>
            @endif
        </tr>
    </thead>

    <tbody>
        @forelse ($setoran as $item)
        <tr>
            <td class="text-center">
                {{ $loop->iteration }}
            </td>

            <td>
                {{ $item->tanggal_setoran }}

                <div class="summary-subtext">
                    @if ($item->sesi_halaqah)
                    Sesi {{ $item->sesi_halaqah }}
                    @else
                    Sesi lama belum tercatat
                    @endif
                </div>
            </td>

            <td class="text-center">
                {{ $item->jenis_setoran ?? '-' }}
            </td>

            <td class="text-center">
                {{ $item->juz ? 'Juz ' . $item->juz : '-' }}
            </td>

            <td>
                @if ($item->jenis_setoran === 'Ziyadah')
                {{ $item->surah->nama_surah ?? '-' }}
                @else
                -
                @endif
            </td>

            <td class="text-center">
                @if ($item->jenis_setoran === 'Ziyadah')
                {{ $item->ayat_awal }}
                –
                {{ $item->ayat_akhir }}
                @else
                -
                @endif
            </td>

            <td class="text-center">
                @if ($item->jenis_setoran === 'Ziyadah')
                {{ $item->nilai ?? '-' }}
                @else
                -
                @endif
            </td>

            <td class="text-center">
                @if ($item->jenis_setoran === 'Ziyadah')
                @if ($item->status_setoran === 'Tuntas')
                <span class="badge-hasil badge-tuntas">
                    Tuntas
                </span>
                @else
                <span class="badge-hasil badge-belum-tuntas">
                    Belum Tuntas
                </span>
                @endif
                @else
                <span class="badge-hasil badge-murajaah-tercatat">
                    {{ $item->jumlah_halaman_murajaah ?? 0 }}
                    Turus
                </span>
                @endif
            </td>

            <td>
                {{ $item->catatan ?? '-' }}
            </td>

            @if (auth()->user()->role === 'muhafizh')
            <td class="text-center">
                <button
                    type="button"
                    class="btn btn-sm"
                    onclick="openModal(
                            'modalEditSetoran{{ $item->id_setoran }}'
                        )">
                    Edit
                </button>
            </td>
            @endif
        </tr>
        @empty
        <tr>
            <td
                colspan="{{ auth()->user()->role === 'muhafizh' ? 10 : 9 }}"
                style="text-align: center;">
                Belum ada riwayat setoran.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="section-history">
    <div class="section-history-header">
        <div>
            <h2>Riwayat Ujian Kenaikan Juz</h2>

            <small>
                Riwayat hasil ujian dari Juz aktif menuju
                Juz berikutnya.
            </small>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-riwayat-ujian">
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>Tanggal</th>
                    <th>Juz Diuji</th>
                    <th>Juz Tujuan</th>
                    <th>Halaman</th>
                    <th>Pertanyaan</th>
                    <th>Nilai</th>
                    <th>Predikat</th>
                    <th>Status</th>
                    <th>Penguji</th>
                    <th>Catatan</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($ujianJuz as $ujian)
                <tr>
                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td class="text-center">
                        {{ $ujian->tanggal_ujian
                                ? \Carbon\Carbon::parse(
                                    $ujian->tanggal_ujian
                                )->format('d/m/Y')
                                : '-' }}
                    </td>

                    <td class="text-center">
                        Juz {{ $ujian->juz_diuji }}
                    </td>

                    <td class="text-center">
                        Juz {{ $ujian->juz_tujuan }}
                    </td>

                    <td class="text-center">
                        {{ $ujian->total_halaman_diuji }}
                        halaman
                    </td>

                    <td class="text-center">
                        {{ $ujian->jumlah_pertanyaan }}
                    </td>

                    <td class="text-center">
                        <strong>
                            {{ $ujian->nilai_ujian }}
                        </strong>
                    </td>

                    <td class="text-center">
                        <span class="badge-predikat">
                            {{ $ujian->predikat }}
                        </span>
                    </td>

                    <td class="text-center">
                        @if ($ujian->status_ujian === 'Lulus')
                        <span
                            class="badge-hasil
                                        badge-ujian-lulus">
                            Lulus
                        </span>
                        @else
                        <span
                            class="badge-hasil
                                        badge-ujian-tidak-lulus">
                            Tidak Lulus
                        </span>
                        @endif
                    </td>

                    <td>
                        {{ $ujian->muhafizh
                                ->nama_muhafizh ?? '-' }}
                    </td>

                    <td>
                        {{ $ujian->catatan ?: '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td
                        colspan="11"
                        class="text-center">
                        Belum ada riwayat Ujian Kenaikan Juz.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if (auth()->user()->role === 'muhafizh')
@foreach ($setoran as $item)
@php
$isOldEditSetoran =
(string) old('setoran_id')
===
(string) $item->id_setoran;

$sesiSetoranEdit =
$isOldEditSetoran
? old(
'sesi_halaqah',
$item->sesi_halaqah
)
: $item->sesi_halaqah;
@endphp

<div id="modalEditSetoran{{ $item->id_setoran }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Edit Setoran Tahfizh</h2>
        </div>

        <form
            action="{{ route('setoran-tahfizh.update', $item->id_setoran) }}"
            method="POST"
            class="modal-form form-edit-setoran-tahfizh"
            novalidate>
            @csrf
            @method('PUT')

            <input type="hidden" name="setoran_id" value="{{ $item->id_setoran }}">

            @if ($errors->any() && old('setoran_id') == $item->id_setoran)
            <div class="alert-error modal-edit-error">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="alert-error modal-js-error" style="display:none;">
                <ul>
                    <li class="modal-js-error-text"></li>
                </ul>
            </div>

            <div class="modal-form-grid">
                <div class="form-group form-group-full">
                    <label>Jenis Setoran</label>
                    <select
                        name="jenis_setoran"
                        class="js-jenis-setoran-edit"
                        data-original="{{ $item->jenis_setoran }}"
                        required>

                        <option
                            value="Ziyadah"
                            {{ $item->jenis_setoran === 'Ziyadah'
            ? 'selected'
            : '' }}>
                            Ziyadah
                        </option>

                        <option
                            value="Muraja'ah"
                            {{ $item->jenis_setoran === "Muraja'ah"
            ? 'selected'
            : '' }}>
                            Muraja'ah
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Juz</label>
                    <select name="juz" data-original="{{ $item->juz }}" required>
                        <option value="">Pilih Juz</option>
                        @for ($i = 1; $i <= 30; $i++)
                            <option value="{{ $i }}" {{ $item->juz == $i ? 'selected' : '' }}>
                            Juz {{ $i }}
                            </option>
                            @endfor
                    </select>
                </div>

                <div class="form-group js-field-detail-ziyadah-edit">
                    <label>Surah</label>

                    <select
                        name="surah_id"
                        data-original="{{ $item->surah_id }}">

                        <option value="">
                            Pilih Surah
                        </option>

                        @foreach ($surah as $s)
                        <option
                            value="{{ $s->id_surah }}"
                            data-nama-surah="{{ $s->nama_surah }}"
                            data-jumlah-ayat="{{ $s->jumlah_ayat }}"
                            {{ (string) $item->surah_id ===
                    (string) $s->id_surah
                    ? 'selected'
                    : '' }}>
                            {{ $s->nomor_surah }}.
                            {{ $s->nama_surah }}
                            ({{ $s->jumlah_ayat }} ayat)
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group js-field-detail-ziyadah-edit">
                    <label>Ayat Awal</label>

                    <input
                        type="number"
                        name="ayat_awal"
                        value="{{ $item->ayat_awal }}"
                        data-original="{{ $item->ayat_awal }}"
                        min="1">
                </div>

                <div class="form-group js-field-detail-ziyadah-edit">
                    <label>Ayat Akhir</label>

                    <input
                        type="number"
                        name="ayat_akhir"
                        value="{{ $item->ayat_akhir }}"
                        data-original="{{ $item->ayat_akhir }}"
                        min="1">
                </div>

                <div class="form-group">
                    <label>Tanggal Setoran</label>
                    <input type="date" name="tanggal_setoran" value="{{ $item->tanggal_setoran }}" data-original="{{ $item->tanggal_setoran }}" required>
                </div>

                <div class="form-group">
                    <label>
                        Sesi Halaqah
                    </label>

                    <select
                        name="sesi_halaqah"
                        data-original="{{ $item->sesi_halaqah }}"
                        required>

                        <option value="">
                            Pilih Sesi
                        </option>

                        <option
                            value="Subuh"
                            {{ $sesiSetoranEdit === 'Subuh'
                ? 'selected'
                : '' }}>

                            Subuh
                        </option>

                        <option
                            value="Ashar"
                            {{ $sesiSetoranEdit === 'Ashar'
                ? 'selected'
                : '' }}>

                            Ashar
                        </option>

                        <option
                            value="Isya"
                            {{ $sesiSetoranEdit === 'Isya'
                ? 'selected'
                : '' }}>

                            Isya
                        </option>
                    </select>

                    @if (!$item->sesi_halaqah)
                    <small class="form-help-text">
                        Data setoran lama belum mempunyai sesi.
                        Pilih sesi sebelum menyimpan perubahan.
                    </small>
                    @else
                    <small class="form-help-text">
                        Perubahan sesi akan memperbarui
                        absensi otomatis santri.
                    </small>
                    @endif
                </div>

                <div class="form-group form-group-full js-field-nilai-edit">
                    <label>Nilai Ziyadah</label>

                    <select
                        name="nilai"
                        class="js-input-nilai-edit"
                        data-original="{{ $item->nilai }}">

                        <option value="">
                            Pilih Nilai
                        </option>

                        <option value="100" {{ $item->nilai == 100 ? 'selected' : '' }}>
                            100 - Sempurna, minimal 1 halaman
                        </option>

                        <option value="90" {{ $item->nilai == 90 ? 'selected' : '' }}>
                            90 - Sempurna, kurang dari 1 halaman
                        </option>

                        <option value="80" {{ $item->nilai == 80 ? 'selected' : '' }}>
                            80 - Kesalahan 1–3 kali
                        </option>

                        <option value="70" {{ $item->nilai == 70 ? 'selected' : '' }}>
                            70 - Kesalahan 4–5 kali
                        </option>

                        <option value="60" {{ $item->nilai == 60 ? 'selected' : '' }}>
                            60 - Kesalahan 6–10 kali
                        </option>

                        <option value="50" {{ $item->nilai == 50 ? 'selected' : '' }}>
                            50 - Kesalahan lebih dari 10 kali
                        </option>
                    </select>

                    <small class="form-help-text">
                        Nilai hanya digunakan untuk Ziyadah.
                    </small>
                </div>

                <div
                    class="form-group form-group-full
        js-field-halaman-murajaah-edit">

                    <label>
                        Jumlah Halaman Muraja'ah
                    </label>

                    <input
                        type="number"
                        name="jumlah_halaman_murajaah"
                        class="js-input-halaman-murajaah-edit"
                        value="{{ $item->jumlah_halaman_murajaah }}"
                        data-original="{{ $item->jumlah_halaman_murajaah }}"
                        min="1"
                        placeholder="Contoh: 3">

                    <small class="form-help-text">
                        Satu halaman dihitung sebagai satu turus.
                    </small>
                </div>

                <div class="form-group form-group-full">
                    <label>Catatan</label>
                    <textarea name="catatan" rows="3" data-original="{{ $item->catatan }}">{{ $item->catatan }}</textarea>
                </div>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn">Update</button>
                <button
                    type="button"
                    class="btn btn-secondary btn-cancel-edit"
                    data-modal-id="modalEditSetoran{{ $item->id_setoran }}">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endif
<div
    id="modalErrorData"
    data-modal-id="{{ $errors->any() && old('setoran_id') ? 'modalEditSetoran' . old('setoran_id') : '' }}"
    style="display: none;">
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        function tampilkanError(form, pesan) {
            const errorBox = form.querySelector(
                '.modal-js-error'
            );

            const errorText = form.querySelector(
                '.modal-js-error-text'
            );

            if (errorBox && errorText) {
                errorText.textContent = pesan;
                errorBox.style.display = 'block';
            }
        }

        function sembunyikanError(form) {
            const errorBox = form.querySelector(
                '.modal-js-error'
            );

            const errorText = form.querySelector(
                '.modal-js-error-text'
            );

            if (errorBox && errorText) {
                errorText.textContent = '';
                errorBox.style.display = 'none';
            }

            const backendError = form.querySelector(
                '.modal-edit-error'
            );

            if (backendError) {
                backendError.style.display = 'none';
            }
        }

        function sinkronkanJenisSetoran(form) {
            const jenisSelect = form.querySelector(
                '.js-jenis-setoran-edit'
            );

            const detailZiyadah = form.querySelectorAll(
                '.js-field-detail-ziyadah-edit'
            );

            const fieldNilai = form.querySelector(
                '.js-field-nilai-edit'
            );

            const inputNilai = form.querySelector(
                '.js-input-nilai-edit'
            );

            const fieldHalaman = form.querySelector(
                '.js-field-halaman-murajaah-edit'
            );

            const inputHalaman = form.querySelector(
                '.js-input-halaman-murajaah-edit'
            );

            if (
                !jenisSelect ||
                !fieldNilai ||
                !inputNilai ||
                !fieldHalaman ||
                !inputHalaman
            ) {
                return;
            }

            const murajaah =
                jenisSelect.value === "Muraja'ah";

            detailZiyadah.forEach(function(field) {
                const inputs = field.querySelectorAll(
                    'input, select'
                );

                if (murajaah) {
                    field.classList.add('field-hidden');

                    inputs.forEach(function(input) {
                        input.required = false;
                        input.disabled = true;
                    });
                } else {
                    field.classList.remove('field-hidden');

                    inputs.forEach(function(input) {
                        input.disabled = false;
                        input.required = true;
                    });
                }
            });

            if (murajaah) {
                fieldNilai.classList.add('field-hidden');
                inputNilai.required = false;
                inputNilai.disabled = true;

                fieldHalaman.classList.remove('field-hidden');
                inputHalaman.disabled = false;
                inputHalaman.required = true;
            } else {
                fieldNilai.classList.remove('field-hidden');
                inputNilai.disabled = false;
                inputNilai.required = true;

                fieldHalaman.classList.add('field-hidden');
                inputHalaman.required = false;
                inputHalaman.disabled = true;
            }
        }

        function resetFormKeDataAsli(modal) {
            if (!modal) {
                return;
            }

            const form = modal.querySelector(
                '.form-edit-setoran-tahfizh'
            );

            if (!form) {
                return;
            }

            form.querySelectorAll('[data-original]')
                .forEach(function(input) {
                    input.value =
                        input.dataset.original ?? '';
                });

            sembunyikanError(form);
            sinkronkanJenisSetoran(form);
        }

        document
            .querySelectorAll('.form-edit-setoran-tahfizh')
            .forEach(function(form) {
                const jenisSelect = form.querySelector(
                    '.js-jenis-setoran-edit'
                );

                sinkronkanJenisSetoran(form);

                if (jenisSelect) {
                    jenisSelect.addEventListener(
                        'change',
                        function() {
                            sembunyikanError(form);
                            sinkronkanJenisSetoran(form);
                        }
                    );
                }

                form.querySelectorAll(
                    'input, select, textarea'
                ).forEach(function(input) {
                    input.addEventListener(
                        'input',
                        function() {
                            sembunyikanError(form);
                        }
                    );

                    input.addEventListener(
                        'change',
                        function() {
                            sembunyikanError(form);
                        }
                    );
                });

                form.addEventListener(
                    'submit',
                    function(event) {
                        sembunyikanError(form);

                        if (
                            jenisSelect.value === "Muraja'ah"
                        ) {
                            return;
                        }

                        const surahSelect = form.querySelector(
                            'select[name="surah_id"]'
                        );

                        const ayatAwalInput = form.querySelector(
                            'input[name="ayat_awal"]'
                        );

                        const ayatAkhirInput = form.querySelector(
                            'input[name="ayat_akhir"]'
                        );

                        const ayatAwal = parseInt(
                            ayatAwalInput.value || 0,
                            10
                        );

                        const ayatAkhir = parseInt(
                            ayatAkhirInput.value || 0,
                            10
                        );

                        if (ayatAkhir < ayatAwal) {
                            event.preventDefault();

                            tampilkanError(
                                form,
                                'Ayat akhir tidak boleh lebih kecil dari ayat awal.'
                            );

                            ayatAkhirInput.focus();
                            return;
                        }

                        const selectedOption =
                            surahSelect.options[
                                surahSelect.selectedIndex
                            ];

                        const namaSurah =
                            selectedOption.dataset.namaSurah;

                        const jumlahAyat = parseInt(
                            selectedOption.dataset.jumlahAyat || 0,
                            10
                        );

                        if (
                            jumlahAyat > 0 &&
                            ayatAkhir > jumlahAyat
                        ) {
                            event.preventDefault();

                            tampilkanError(
                                form,
                                'Ayat akhir tidak boleh melebihi jumlah ayat Surah ' +
                                namaSurah +
                                ' (' +
                                jumlahAyat +
                                ' ayat).'
                            );

                            ayatAkhirInput.focus();
                        }
                    }
                );
            });

        document
            .querySelectorAll('.btn-cancel-edit')
            .forEach(function(button) {
                button.addEventListener(
                    'click',
                    function() {
                        const modalId =
                            button.dataset.modalId;

                        const modal =
                            document.getElementById(modalId);

                        resetFormKeDataAsli(modal);
                        closeModal(modalId);
                    }
                );
            });

        const modalErrorData =
            document.getElementById('modalErrorData');

        const modalErrorId =
            modalErrorData ?
            modalErrorData.dataset.modalId :
            '';

        if (modalErrorId) {
            openModal(modalErrorId);
        }
    });
</script>
@endsection