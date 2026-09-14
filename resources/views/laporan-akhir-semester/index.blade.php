@extends('layouts.app')

@section(
'title',
'Rekapitulasi Penilaian Kegiatan Kepesantrenan Santri'
)

@section('content')
<style>
    .report-toolbar {
        display: flex;
        gap: 8px;
        align-items: center;
        margin-bottom: 16px;
    }

    .filter-row {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .filter-row input,
    .filter-row select {
        height: 38px;
        padding: 7px 10px;
        font-size: 13px;
    }

    .filter-row input[name="keyword"] {
        width: 230px;
        max-width: 230px;
    }

    .filter-row select[name="kelas_id"] {
        width: 130px;
        max-width: 130px;
    }

    .filter-row select[name="semester"] {
        width: 150px;
        max-width: 150px;
    }

    .filter-row select[name="tahun_pelajaran"] {
        width: 145px;
        max-width: 145px;
    }

    .filter-row select[name="status_akhir"] {
        width: 175px;
        max-width: 175px;
    }

    .filter-row .btn {
        height: 38px;
        padding: 7px 14px;
        display: inline-flex;
        align-items: center;
    }

    .summary-grid {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .summary-card {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        padding: 8px 12px;
        min-width: 170px;
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .summary-card strong {
        color: #1F6F5F;
        font-size: 12px;
        font-weight: 600;
        margin: 0;
        white-space: nowrap;
    }

    .summary-card span {
        color: #111827;
        font-size: 14px;
        font-weight: 700;
    }

    .summary-link:hover {
        background: #dbeafe;
        border-color: #60a5fa;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.12);
    }

    .badge-status-akhir {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        max-width: 100%;
        padding: 6px 8px;
        border-radius: 8px;
        font-size: 11.5px;
        font-weight: 700;
        line-height: 1.25;
        white-space: normal;
        text-align: center;
        word-break: normal;
    }

    .badge-baik {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .badge-perhatian {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .badge-pembinaan {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .badge-izin {
        background: #dbeafe;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .table-laporan th,
    .table-laporan td {
        font-size: 13px;
        vertical-align: middle;
    }

    .table-laporan .text-center {
        text-align: center;
    }

    .table-laporan .text-left {
        text-align: left;
    }

    @media print {
        @page {
            size: A4 landscape;
            margin: 8mm;
        }

        * {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .navbar,
        .sidebar,
        .filter-row,
        .report-toolbar {
            display: none !important;
        }

        .wrapper {
            display: block;
            min-height: auto;
        }

        .content {
            padding: 0;
            margin-left: 0
        }

        .card {
            box-shadow: none;
            border-radius: 0;
            padding: 0;
        }

        h1 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .summary-grid {
            grid-template-columns: repeat(4, 1fr);
            gap: 6px;
            margin-bottom: 10px;
        }

        .summary-card {
            padding: 6px 8px;
            border-radius: 6px;
            background: white;
            border: 1px solid #d1d5db;
        }

        .summary-card strong {
            font-size: 9px;
            margin-bottom: 2px;
        }

        .summary-card span {
            font-size: 14px;
        }

        .table-laporan th,
        .table-laporan td {
            font-size: 8.5px;
            padding: 4px;
            border: 1px solid #d1d5db;
        }

        .table-laporan th {
            background: #f3f4f6;
        }

        .badge-status-akhir {
            font-size: 8px;
            padding: 3px 5px;
        }
    }

    .table-laporan {
        overflow: visible;
    }

    .action-dropdown {
        position: relative;
        display: inline-block;
    }

    .btn-action-menu {
        width: 34px;
        height: 34px;
        border: none;
        border-radius: 8px;
        background: #f3f4f6;
        color: #374151;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .action-menu {
        display: none;
        position: absolute;
        right: 0;
        top: 40px;
        min-width: 130px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
        z-index: 50;
        overflow: hidden;
    }

    .action-menu.show {
        display: block;
    }

    .action-menu a {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 9px 12px;
        color: #374151;
        text-decoration: none;
        font-size: 13px;
    }

    .action-menu a:hover {
        background: #f3f4f6;
    }

    .table-wrapper {
        overflow: visible;
    }

    .summary-link {
        text-decoration: none;
        color: inherit;
        display: block;
    }

    .summary-link:hover {
        border-color: #2FA084;
        background: #ecfdf5;
    }

    .laporan-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 12px 0 16px;
        flex-wrap: wrap;
    }

    .periode-info {
        display: inline-flex;
        align-items: center;
        background: #ecfdf5;
        color: #1F6F5F;
        border: 1px solid #99f6e4;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 13px;
        font-weight: 600;
        margin: 0;
    }

    .laporan-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .filter-form {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin: 0 0 22px;
    }

    .filter-form input,
    .filter-form select {
        height: 36px;
        padding: 6px 10px;
        font-size: 13px;
        border-radius: 7px;
        flex: 0 0 auto;
        max-width: none;
    }

    .filter-form input[name="keyword"] {
        width: 190px;
    }

    .filter-form select[name="kelas_id"] {
        width: 145px;
    }

    .filter-form select[name="asrama_id"] {
        width: 170px;
    }

    .filter-form select[name="status_akhir"] {
        width: 165px;
    }

    .filter-form .btn,
    .filter-form .btn-secondary {
        height: 36px;
        padding: 6px 14px;
        font-size: 13px;
        line-height: 20px;
    }

    @media print {

        .laporan-actions,
        .filter-form,
        .filter-row,
        .col-aksi,
        th.col-aksi,
        td.col-aksi,
        .action-dropdown {
            display: none !important;
        }

        body {
            background: #ffffff !important;
        }

        .container,
        .content,
        .card,
        .main-content {
            box-shadow: none !important;
            border: none !important;
        }

        h1 {
            font-size: 22px !important;
            margin-bottom: 12px !important;
        }

        .periode-info {
            margin-bottom: 14px !important;
        }

        .summary-grid {
            grid-template-columns: repeat(4, 1fr) !important;
            gap: 8px !important;
            margin-bottom: 14px !important;
        }

        .summary-card {
            padding: 8px 10px !important;
        }

        .summary-card strong {
            font-size: 11px !important;
        }

        .summary-card span {
            font-size: 18px !important;
        }

        .table-laporan th,
        .table-laporan td {
            font-size: 10px !important;
            padding: 6px !important;
        }
    }

    .laporan-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 20px;
    }

    .laporan-title-block h1 {
        margin: 0 0 8px 0;
        font-size: 32px;
        line-height: 1.2;
        font-weight: 800;
        color: #111827;
    }

    .periode-panel {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: transparent;
        border: none;
        padding: 0;
        min-width: 0;
        color: #374151;
    }

    .periode-panel .periode-label {
        font-size: 13px;
        font-weight: 600;
        color: #6b7280;
    }

    .periode-panel strong {
        font-size: 14px;
        font-weight: 700;
        color: #1F6F5F;
    }

    .periode-panel small {
        font-size: 14px;
        font-weight: 600;
        color: #374151;
    }

    .periode-dot {
        width: 5px;
        height: 5px;
        border-radius: 999px;
        background: #9ca3af;
        display: inline-block;
    }

    .filter-form select[name="periode_id"] {
        width: 265px;
    }

    .table-laporan {
        width: 100%;
        table-layout: fixed;
        font-size: 13px;
    }

    .table-laporan th,
    .table-laporan td {
        padding: 8px 10px;
        vertical-align: middle;
    }

    .table-laporan th {
        white-space: nowrap;
    }

    .table-laporan .col-no {
        width: 4%;
        text-align: center;
    }

    .table-laporan .col-nis {
        width: 9%;
        text-align: center;
    }

    .table-laporan .col-nama {
        width: 27%;
        text-align: left;
    }

    .table-laporan .col-kelas {
        width: 8%;
        text-align: center;
    }

    .table-laporan .col-grade {
        width: 8%;
        text-align: center;
    }

    .table-laporan .col-asrama {
        width: 9%;
        text-align: center;
    }

    .table-laporan .col-poin {
        width: 8%;
        text-align: center;
    }

    .table-laporan .col-status {
        width: 17%;
        text-align: center;
    }

    .table-laporan .col-aksi {
        width: 10%;
        text-align: center;
    }

    .table-laporan td.col-status {
        text-align: center !important;
    }

    .table-laporan .badge-status-akhir {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        max-width: 145px;
        margin: 0 auto;
    }

    .btn-print-report {
        background: #ecfdf5;
        color: #0f766e;
        border: 1px solid #99f6e4;
        font-weight: 700;
    }

    .btn-print-report:hover {
        background: #ccfbf1;
        border-color: #5eead4;
    }

    .laporan-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #ffffff;
    }

    .laporan-table-wrapper::-webkit-scrollbar {
        height: 8px;
    }

    .laporan-table-wrapper::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 999px;
    }

    .laporan-table-wrapper::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }

    .laporan-table-wrapper::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .table-laporan {
        min-width: 1120px;
    }

    @media print {
        .laporan-table-wrapper {
            overflow: visible !important;
            border: none !important;
        }

        .table-laporan {
            min-width: 0 !important;
        }
    }

    /*
|--------------------------------------------------------------------------
| Tabel Rekap Tahfizh dan Kedisiplinan
|--------------------------------------------------------------------------
*/
    .table-laporan {
        width: 100%;
        min-width: 1380px;
        table-layout: fixed;
    }

    .table-laporan .col-no {
        width: 48px;
        text-align: center;
    }

    .table-laporan .col-nis {
        width: 90px;
        text-align: center;
    }

    .table-laporan .col-nama {
        width: 220px;
        text-align: left;
    }

    .table-laporan .col-kelas {
        width: 75px;
        text-align: center;
    }

    .table-laporan .col-grade {
        width: 75px;
        text-align: center;
    }

    .table-laporan .col-asrama {
        width: 135px;
        text-align: center;
    }

    .table-laporan .col-hafalan {
        width: 100px;
        text-align: center;
    }

    .table-laporan .col-nilai-tahfizh {
        width: 105px;
        text-align: center;
    }

    .table-laporan .col-predikat-tahfizh {
        width: 145px;
        text-align: center;
    }

    .table-laporan .col-poin {
        width: 85px;
        text-align: center;
    }

    .table-laporan .col-status {
        width: 155px;
        text-align: center;
    }

    .table-laporan .col-aksi {
        width: 70px;
        text-align: center;
    }

    .nilai-tahfizh-akhir {
        color: #111827;
        font-size: 13px;
        font-weight: 700;
    }

    .badge-predikat-tahfizh {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        max-width: 130px;
        padding: 5px 8px;
        border-radius: 8px;
        font-size: 10.5px;
        font-weight: 700;
        line-height: 1.3;
        text-align: center;
        white-space: normal;
    }

    .badge-tahfizh-disetujui {
        background: #ecfdf5;
        color: #166534;
        border: 1px solid #a7f3d0;
    }

    .badge-tahfizh-belum {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .badge-tahfizh-tidak-mengikuti {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }

    .tahfizh-status-note {
        display: block;
        margin-top: 5px;
        color: #64748b;
        font-size: 10px;
        line-height: 1.35;
        text-align: center;
    }

    .hafalan-juz-value {
        color: #1f2937;
        font-weight: 700;
    }

    @media print {
        .table-laporan {
            min-width: 0 !important;
            table-layout: fixed !important;
        }

        .badge-predikat-tahfizh {
            font-size: 7px !important;
            padding: 2px 4px !important;
        }

        .nilai-tahfizh-akhir {
            font-size: 8px !important;
        }
    }

    /*
|--------------------------------------------------------------------------
| Panel Snapshot Semester
|--------------------------------------------------------------------------
*/
    .snapshot-panel {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 18px;
        padding: 16px 18px;
        background: #ffffff;
        border: 1px solid #dbe5ef;
        border-radius: 12px;
    }

    .snapshot-panel-info {
        min-width: 0;
    }

    .snapshot-panel-title {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 7px;
    }

    .snapshot-panel-title strong {
        color: #1f2937;
        font-size: 15px;
    }

    .snapshot-panel-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.5;
    }

    .snapshot-meta-dot {
        width: 4px;
        height: 4px;
        display: inline-block;
        background: #94a3b8;
        border-radius: 999px;
    }

    .snapshot-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 9px;
        flex-wrap: wrap;
    }

    .badge-snapshot {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
    }

    .badge-snapshot-belum {
        color: #475569;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
    }

    .badge-snapshot-draft {
        color: #92400e;
        background: #fef3c7;
        border: 1px solid #fde68a;
    }

    .badge-snapshot-final {
        color: #166534;
        background: #dcfce7;
        border: 1px solid #86efac;
    }

    .btn-snapshot-sync {
        color: #0f766e;
        background: #ecfdf5;
        border: 1px solid #99f6e4;
    }

    .btn-snapshot-sync:hover {
        background: #ccfbf1;
    }

    .btn-snapshot-final {
        color: #ffffff;
        background: #1F6F5F;
        border: 1px solid #1F6F5F;
    }

    .snapshot-warning {
        margin-top: 7px;
        color: #92400e;
        font-size: 11px;
        line-height: 1.45;
    }

    .modal-snapshot {
        width: min(620px, 92vw);
        max-width: 620px;
    }

    .snapshot-modal-content {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .snapshot-modal-icon {
        width: 72px;
        height: 72px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border-radius: 999px;
        font-size: 30px;
    }

    .snapshot-modal-icon.sync {
        color: #0f766e;
        background: #ccfbf1;
    }

    .snapshot-modal-icon.final {
        color: #b91c1c;
        background: #fee2e2;
    }

    .snapshot-modal-text {
        color: #334155;
        font-size: 14px;
        line-height: 1.65;
        text-align: center;
    }

    .snapshot-modal-alert {
        padding: 13px 15px;
        color: #92400e;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 10px;
        font-size: 12px;
        line-height: 1.55;
    }

    .snapshot-modal-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    @media (max-width: 760px) {
        .snapshot-panel {
            align-items: stretch;
            flex-direction: column;
        }

        .snapshot-actions {
            justify-content: flex-start;
        }
    }

    @media print {
        .snapshot-panel {
            display: none !important;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Kondisi Awal Laporan Sebelum Filter
    |--------------------------------------------------------------------------
    */
    .laporan-filter-empty {
        min-height: 190px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 30px 20px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        color: #64748b;
        text-align: center;
    }

    .laporan-filter-empty i {
        color: #1F6F5F;
        font-size: 30px;
    }

    .laporan-filter-empty strong {
        color: #1f2937;
        font-size: 15px;
    }

    .laporan-filter-empty span {
        max-width: 520px;
        font-size: 13px;
        line-height: 1.5;
    }
</style>

<div class="laporan-header">
    <div class="laporan-title-block">
        <h1>
            Rekapitulasi Nilai Semester
            Kepesantrenan
        </h1>

        <div class="periode-panel">
            <span class="periode-label">Periode Laporan</span>
            <span class="periode-dot"></span>
            <strong>Semester {{ $semester }}</strong>
            <span class="periode-dot"></span>
            <small>Tahun Pelajaran {{ $tahunPelajaran }}</small>
        </div>
    </div>

    <div class="laporan-actions">
        @if ($filterUtamaDipilih)
        <a
            href="{{ route(
            'laporan-akhir-semester.export',
            request()->query()
        ) }}"
            class="btn">

            Export Excel (CSV)
        </a>

        <button
            type="button"
            class="btn btn-print-report"
            onclick="window.print()">

            Cetak Rekap
        </button>
        @else
        <button
            type="button"
            class="btn"
            disabled
            style="
            opacity: 0.55;
            cursor: not-allowed;
        ">

            Export Excel (CSV)
        </button>

        <button
            type="button"
            class="btn btn-print-report"
            disabled
            style="
            opacity: 0.55;
            cursor: not-allowed;
        ">

            Cetak Rekap
        </button>
        @endif
    </div>
</div>

@php
$kelasBadgeSnapshot = match ($statusSnapshot) {
'Final' =>
'badge-snapshot-final',

'Draft' =>
'badge-snapshot-draft',

default =>
'badge-snapshot-belum',
};
@endphp

<div class="snapshot-panel">
    <div class="snapshot-panel-info">
        <div class="snapshot-panel-title">
            <strong>
                Snapshot Identitas Semester
            </strong>

            <span
                class="
                    badge-snapshot
                    {{ $kelasBadgeSnapshot }}
                ">

                {{ $statusSnapshot }}
            </span>
        </div>

        <div class="snapshot-panel-meta">
            <span>
                {{ $jumlahSantriSnapshot }}
                data santri
            </span>

            <span class="snapshot-meta-dot"></span>

            <span>
                Terakhir disinkronkan:
                {{ $snapshotPeriode
                    &&
                    $snapshotPeriode->generated_at
                        ? $snapshotPeriode
                            ->generated_at
                            ->format('d/m/Y H:i')
                        : '-' }}
            </span>

            @if (
            $snapshotPeriode
            &&
            $snapshotPeriode->isFinal()
            )
            <span class="snapshot-meta-dot"></span>

            <span>
                Dikunci:
                {{ $snapshotPeriode->locked_at
                        ? $snapshotPeriode
                            ->locked_at
                            ->format('d/m/Y H:i')
                        : '-' }}
            </span>
            @endif
        </div>

        @if ($statusSnapshot === 'Draft')
        <div class="snapshot-warning">
            Snapshot masih Draft dan dapat berubah
            ketika dilakukan sinkronisasi ulang.
        </div>
        @elseif ($statusSnapshot === 'Final')
        <div class="snapshot-warning">
            Snapshot telah dikunci dan tidak dapat
            diubah kembali.
        </div>
        @else
        <div class="snapshot-warning">
            Snapshot belum dibuat untuk periode ini.
        </div>
        @endif
    </div>

    <div class="snapshot-actions">
        @if ($bolehSinkronkanSnapshot)
        <button
            type="button"
            class="
                    btn
                    btn-snapshot-sync
                "
            onclick="openModal(
                    'modalSinkronkanSnapshot'
                )">

            <i class="bi bi-arrow-repeat"></i>
            Sinkronkan Snapshot
        </button>
        @endif

        @if ($bolehFinalkanSnapshot)
        <button
            type="button"
            class="
                    btn
                    btn-snapshot-final
                "
            onclick="openModal(
                    'modalFinalkanSnapshot'
                )">

            <i class="bi bi-lock"></i>
            Finalkan Snapshot
        </button>
        @endif
    </div>
</div>

<form action="{{ route('laporan-akhir-semester.index') }}" method="GET" class="filter-form" id="filterLaporanForm">
    <input
        type="text"
        name="keyword"
        id="filter_keyword"
        value="{{ $keyword }}"
        placeholder="Cari NIS / Nama / Kelas">

    <select
        name="periode_id"
        id="filter_periode_id">

        @forelse (
        $periodeAkademik
        as $itemPeriode
        )
        <option
            value="{{ $itemPeriode
                ->id_periode }}"
            {{ (string) $periodeId ===
                (string) $itemPeriode
                    ->id_periode
                ? 'selected'
                : '' }}>

            Semester
            {{ $itemPeriode->semester }}
            —
            {{ $itemPeriode
                ->tahun_pelajaran }}

            @if (
            $periodeAktif
            &&
            (string) $itemPeriode
            ->id_periode
            ===
            (string) $periodeAktif
            ->id_periode
            )
            (Aktif)
            @endif
        </option>
        @empty
        <option value="">
            Belum ada periode akademik
        </option>
        @endforelse
    </select>

    <select name="kelas_id" id="filter_kelas_id">
        <option value="">Semua Kelas</option>
        @foreach ($kelas as $k)
        <option value="{{ $k->id_kelas }}" {{ $kelasId == $k->id_kelas ? 'selected' : '' }}>
            {{ $k->nama_kelas }}
        </option>
        @endforeach
    </select>
    <select name="asrama_id" id="filter_asrama_id">
        <option value="">Semua Asrama</option>
        @foreach ($asrama as $a)
        <option value="{{ $a->id_asrama }}" {{ $asramaId == $a->id_asrama ? 'selected' : '' }}>
            {{ $a->nama_asrama }}{{ $a->kelas ? ' - ' . $a->kelas->nama_kelas : '' }}
        </option>
        @endforeach
    </select>
    <select name="status_akhir" id="filter_status_akhir">
        <option value="">Semua Status Akhir</option>

        <option value="Baik" {{ $statusAkhirFilter == 'Baik' ? 'selected' : '' }}>
            Baik
        </option>

        <option value="Perlu Perhatian" {{ $statusAkhirFilter == 'Perlu Perhatian' ? 'selected' : '' }}>
            Perlu Perhatian
        </option>

        <option value="Perlu Pembinaan Khusus" {{ $statusAkhirFilter == 'Perlu Pembinaan Khusus' ? 'selected' : '' }}>
            Perlu Pembinaan Khusus
        </option>

        <option value="Sering Izin" {{ $statusAkhirFilter == 'Sering Izin' ? 'selected' : '' }}>
            Sering Izin
        </option>
    </select>

    @php
    $periodeDefaultId = $periodeAktif->id_periode ?? null;
    $periodeSedangFilter = request()->filled('periode_id') && (string) $periodeId !== (string) $periodeDefaultId;
    @endphp

    @if (
    $keyword
    ||
    $kelasId
    ||
    $asramaId
    ||
    $periodeSedangFilter
    ||
    $statusAkhirFilter
    )
    <a
        href="{{ route(
            'laporan-akhir-semester.index'
        ) }}"
        class="btn btn-secondary">

        Reset
    </a>
    @endif
</form>

@if ($filterUtamaDipilih)

@php
$totalSantri = $laporan->count();

$totalBaik = $laporan
->where(
'status_akhir',
'Baik'
)
->count();

$totalPerhatian = $laporan
->where(
'status_akhir',
'Perlu Perhatian'
)
->count();

$totalPembinaan = $laporan
->where(
'status_akhir',
'Perlu Pembinaan Khusus'
)
->count();
@endphp

<div class="summary-grid">
    <a
        href="{{ route('laporan-akhir-semester.index', [
            'keyword' => $keyword,
            'kelas_id' => $kelasId,
            'periode_id' => $periodeId,
        ]) }}"
        class="summary-card summary-link">
        <strong>Total Santri</strong>
        <span>{{ $totalSantri }}</span>
    </a>

    <a
        href="{{ route('laporan-akhir-semester.index', [
            'keyword' => $keyword,
            'kelas_id' => $kelasId,
            'periode_id' => $periodeId,
            'status_akhir' => 'Baik',
        ]) }}"
        class="summary-card summary-link">
        <strong>Status Baik</strong>
        <span>{{ $totalBaik }}</span>
    </a>

    <a
        href="{{ route('laporan-akhir-semester.index', [
            'keyword' => $keyword,
            'kelas_id' => $kelasId,
            'periode_id' => $periodeId,
            'status_akhir' => 'Perlu Perhatian',
        ]) }}"
        class="summary-card summary-link">
        <strong>Perlu Perhatian</strong>
        <span>{{ $totalPerhatian }}</span>
    </a>

    <a
        href="{{ route('laporan-akhir-semester.index', [
            'keyword' => $keyword,
            'kelas_id' => $kelasId,
            'periode_id' => $periodeId,
            'status_akhir' => 'Perlu Pembinaan Khusus',
        ]) }}"
        class="summary-card summary-link">
        <strong>Pembinaan Khusus</strong>
        <span>{{ $totalPembinaan }}</span>
    </a>
</div>

<div class="laporan-table-wrapper">
    <table class="table-laporan">
        <thead>
            <tr>
                <th class="col-no">
                    No
                </th>

                <th class="col-nis">
                    NIS
                </th>

                <th class="col-nama">
                    Nama Santri
                </th>

                <th class="col-kelas">
                    Kelas
                </th>

                <th class="col-grade">
                    Grade
                </th>

                <th class="col-asrama">
                    Asrama
                </th>

                <th class="col-hafalan">
                    Total Hafalan
                </th>

                <th class="col-nilai-tahfizh">
                    Nilai Tahfizh
                </th>

                <th class="col-predikat-tahfizh">
                    Predikat Tahfizh
                </th>

                <th class="col-poin">
                    Sisa Poin
                </th>

                <th class="col-status">
                    Status Kedisiplinan
                </th>

                <th class="col-aksi">
                    Aksi
                </th>
            </tr>
        </thead>

        <tbody>
            @forelse ($laporan as $item)
            @php
            $statusClass = match (
            $item['status_akhir']
            ) {
            'Perlu Pembinaan Khusus' =>
            'badge-pembinaan',

            'Perlu Perhatian' =>
            'badge-perhatian',

            'Sering Izin' =>
            'badge-izin',

            default =>
            'badge-baik',
            };

            $nilaiTahfizhDisetujui =
            $item[
            'status_nilai_tahfizh'
            ] === 'Disetujui';

            $tahfizhTidakMengikuti =
            $item[
            'status_nilai_tahfizh'
            ] === 'Tidak Mengikuti Ujian';

            $kelasPredikatTahfizh =
            $nilaiTahfizhDisetujui
            ? 'badge-tahfizh-disetujui'
            : (
            $tahfizhTidakMengikuti
            ? 'badge-tahfizh-tidak-mengikuti'
            : 'badge-tahfizh-belum'
            );

            $labelPredikatTahfizh =
            $nilaiTahfizhDisetujui
            ? (
            $item[
            'predikat_tahfizh'
            ] ?? '-'
            )
            : (
            $tahfizhTidakMengikuti
            ? 'Tidak Mengikuti Ujian'
            : 'Belum Disetujui'
            );

            $menuId =
            'menuLaporan'
            . $item['identitas']
            ->id_santri;
            @endphp

            <tr>
                <td class="col-no">
                    {{ $loop->iteration }}
                </td>

                <td class="col-nis">
                    {{ str_pad(
                        $item['identitas']->nis,
                        7,
                        '0',
                        STR_PAD_LEFT
                    ) }}
                </td>

                <td class="col-nama">
                    {{ $item['identitas']
                    ->nama_santri }}
                </td>

                <td class="col-kelas">
                    {{ $item['identitas']
                    ->nama_kelas ?? '-' }}
                </td>

                <td class="col-grade">
                    {{ $item['identitas']
                    ->grade_halaqah ?? '-' }}
                </td>

                <td class="col-asrama">
                    {{ $item['identitas']
                    ->nama_asrama
                    ?: '-' }}
                </td>

                <td class="col-hafalan">
                    @if (
                    $nilaiTahfizhDisetujui
                    )
                    <span
                        class="
                                    hafalan-juz-value
                                ">

                        {{ $item[
                                    'total_hafalan_juz'
                                ] }}
                        Juz
                    </span>
                    @else
                    -
                    @endif
                </td>

                <td
                    class="
                            col-nilai-tahfizh
                        ">

                    @if (
                    $nilaiTahfizhDisetujui
                    )
                    <span
                        class="
                                    nilai-tahfizh-akhir
                                ">

                        {{ number_format(
                                    (float) $item[
                                        'nilai_akhir_tahfizh'
                                    ],
                                    2,
                                    ',',
                                    '.'
                                ) }}
                    </span>
                    @else
                    -
                    @endif
                </td>

                <td
                    class="
                            col-predikat-tahfizh
                        ">

                    <span
                        class="
                                badge-predikat-tahfizh
                                {{ $kelasPredikatTahfizh }}
                            ">

                        {{ $labelPredikatTahfizh }}
                    </span>

                    @if (
                    $nilaiTahfizhDisetujui
                    &&
                    $item[
                    'jenis_pelaksanaan_tahfizh'
                    ]
                    )
                    <small class="tahfizh-status-note">
                        Ujian
                        {{ $item[
                            'jenis_pelaksanaan_tahfizh'
                        ] }}
                    </small>
                    @elseif ($tahfizhTidakMengikuti)
                    <small class="tahfizh-status-note">
                        {{ $item[
                            'alasan_tidak_hadir_tahfizh'
                        ] ?? '-' }}
                        •
                        {{ $item[
                            'tindak_lanjut_tahfizh'
                        ] ?? '-' }}
                    </small>
                    @endif
                </td>

                <td class="col-poin">
                    <strong>
                        {{ $item['sisa_poin']
                                ??
                                $item['poin_akhir'] }}
                    </strong>
                </td>

                <td class="col-status">
                    <span
                        class="
                                badge-status-akhir
                                {{ $statusClass }}
                            ">

                        {{ $item[
                                'status_akhir'
                            ] }}
                    </span>
                </td>

                <td class="col-aksi">
                    <div class="action-dropdown">
                        <button
                            type="button"
                            class="
                                    btn-action-menu
                                    btn-toggle-action
                                "
                            data-menu-id="{{ $menuId }}">

                            <i
                                class="
                                        bi
                                        bi-three-dots-vertical
                                    ">
                            </i>
                        </button>

                        <div
                            id="{{ $menuId }}"
                            class="action-menu">

                            <a
                                href="{{ route(
                                        'laporan-akhir-semester.show',
                                        [
                                            'santri' =>
                                                $item['identitas']
                                                    ->id_santri,

                                            'periode_id' =>
                                                $periodeId,

                                            'keyword' =>
                                                $keyword,

                                            'kelas_id' =>
                                                $kelasId,

                                            'asrama_id' =>
                                                $asramaId,

                                            'status_akhir' =>
                                                $statusAkhirFilter,
                                        ]
                                    ) }}">

                                <i class="bi bi-eye"></i>
                                Detail
                            </a>
                        </div>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td
                    colspan="12"
                    class="text-center">

                    Belum ada data laporan pada
                    periode atau filter yang dipilih.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@else

<div class="laporan-filter-empty">
    <i class="bi bi-funnel"></i>

    <strong>
        Pilih Filter Laporan
    </strong>

    <span>
        Pilih filter untuk menampilkan
        rekapitulasi nilai kepesantrenan santri.
    </span>
</div>

@endif

@if (
$periodeDipilih
&&
$bolehSinkronkanSnapshot
)
<div
    id="modalSinkronkanSnapshot"
    class="modal-overlay">

    <div
        class="
            modal-box
            modal-snapshot
        ">

        <div class="modal-header">
            <h2>
                Sinkronkan Snapshot?
            </h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal(
                    'modalSinkronkanSnapshot'
                )">

                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form
            action="{{ route(
                'laporan-akhir-semester.snapshot.sinkronkan',
                $periodeDipilih->id_periode
            ) }}"
            method="POST">

            @csrf

            <input
                type="hidden"
                name="keyword"
                value="{{ $keyword }}">

            <input
                type="hidden"
                name="kelas_id"
                value="{{ $kelasId }}">

            <input
                type="hidden"
                name="asrama_id"
                value="{{ $asramaId }}">

            <input
                type="hidden"
                name="status_akhir"
                value="{{ $statusAkhirFilter }}">

            <div class="snapshot-modal-content">
                <div
                    class="
                        snapshot-modal-icon
                        sync
                    ">

                    <i class="bi bi-arrow-repeat"></i>
                </div>

                <div class="snapshot-modal-text">
                    Identitas santri pada
                    <strong>
                        Semester {{ $semester }}
                        Tahun Pelajaran
                        {{ $tahunPelajaran }}
                    </strong>
                    akan disalin atau diperbarui
                    berdasarkan data santri saat ini.
                </div>

                <div class="snapshot-modal-alert">
                    Snapshot yang masih Draft dapat
                    disinkronkan ulang. Data yang sudah
                    berstatus Final tidak dapat diubah.
                </div>

                <div class="snapshot-modal-actions">
                    <button
                        type="submit"
                        class="btn">

                        Ya, Sinkronkan Snapshot
                    </button>

                    <button
                        type="button"
                        class="btn btn-secondary"
                        onclick="closeModal(
                            'modalSinkronkanSnapshot'
                        )">

                        Batal
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

@if (
$periodeDipilih
&&
$bolehFinalkanSnapshot
)
<div
    id="modalFinalkanSnapshot"
    class="modal-overlay">

    <div
        class="
            modal-box
            modal-snapshot
        ">

        <div class="modal-header">
            <h2>
                Finalkan Snapshot?
            </h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal(
                    'modalFinalkanSnapshot'
                )">

                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form
            action="{{ route(
                'laporan-akhir-semester.snapshot.finalkan',
                $periodeDipilih->id_periode
            ) }}"
            method="POST">

            @csrf

            <input
                type="hidden"
                name="keyword"
                value="{{ $keyword }}">

            <input
                type="hidden"
                name="kelas_id"
                value="{{ $kelasId }}">

            <input
                type="hidden"
                name="asrama_id"
                value="{{ $asramaId }}">

            <input
                type="hidden"
                name="status_akhir"
                value="{{ $statusAkhirFilter }}">

            <div class="snapshot-modal-content">
                <div
                    class="
                        snapshot-modal-icon
                        final
                    ">

                    <i class="bi bi-lock-fill"></i>
                </div>

                <div class="snapshot-modal-text">
                    Snapshot identitas santri untuk
                    <strong>
                        Semester {{ $semester }}
                        Tahun Pelajaran
                        {{ $tahunPelajaran }}
                    </strong>
                    akan disinkronkan terakhir kali,
                    kemudian dikunci.
                </div>

                <div class="snapshot-modal-alert">
                    Proses ini tidak dapat dibatalkan.
                    Setelah Final, perubahan kelas,
                    grade, asrama, Muhafizh, Musyrif,
                    nama, dan status santri tidak akan
                    mengubah laporan semester ini.
                </div>

                <div class="snapshot-modal-actions">
                    <button
                        type="submit"
                        class="
                            btn
                            btn-snapshot-final
                        ">

                        Ya, Finalkan Snapshot
                    </button>

                    <button
                        type="button"
                        class="btn btn-secondary"
                        onclick="closeModal(
                            'modalFinalkanSnapshot'
                        )">

                        Batal
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterLaporanForm');
        const keywordInput = document.getElementById('filter_keyword');
        const periodeFilter =
            document.getElementById(
                'filter_periode_id'
            );
        const kelasFilter = document.getElementById('filter_kelas_id');
        const asramaFilter = document.getElementById('filter_asrama_id');
        const statusAkhirFilter = document.getElementById('filter_status_akhir');

        if (filterForm) {
            if (periodeFilter) {
                periodeFilter.addEventListener(
                    'change',
                    function() {
                        filterForm.submit();
                    }
                );
            }

            if (kelasFilter) {
                kelasFilter.addEventListener('change', function() {
                    filterForm.submit();
                });
            }

            if (asramaFilter) {
                asramaFilter.addEventListener('change', function() {
                    filterForm.submit();
                });
            }

            if (statusAkhirFilter) {
                statusAkhirFilter.addEventListener('change', function() {
                    filterForm.submit();
                });
            }

            if (keywordInput) {
                let keywordTimer = null;

                keywordInput.addEventListener('input', function() {
                    clearTimeout(keywordTimer);

                    keywordTimer = setTimeout(function() {
                        filterForm.submit();
                    }, 600);
                });
            }
        }

        document.querySelectorAll('.btn-toggle-action').forEach(function(button) {
            button.addEventListener('click', function(event) {
                event.stopPropagation();

                const menuId = this.dataset.menuId;
                toggleActionMenu(menuId);
            });
        });

        document.addEventListener('click', function(event) {
            if (!event.target.closest('.action-dropdown')) {
                document.querySelectorAll('.action-menu.show').forEach(function(menu) {
                    menu.classList.remove('show');
                });
            }
        });
    });

    function toggleActionMenu(menuId) {
        document.querySelectorAll('.action-menu.show').forEach(function(menu) {
            if (menu.id !== menuId) {
                menu.classList.remove('show');
            }
        });

        const menu = document.getElementById(menuId);

        if (menu) {
            menu.classList.toggle('show');
        }
    }
</script>
@endpush