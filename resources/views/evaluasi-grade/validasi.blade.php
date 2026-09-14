@extends('layouts.app')

@section('title', 'Penempatan Grade Tahfizh')

@section('content')

<style>
    .validasi-page-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
    }

    .validasi-page-header h1 {
        margin: 0 0 7px;
    }

    .periode-panel {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
    }

    .periode-panel strong {
        color: #1F6F5F;
    }

    .periode-dot {
        width: 5px;
        height: 5px;
        border-radius: 999px;
        background: #94a3b8;
    }

    .validasi-stat-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
        margin-bottom: 20px;
    }

    .validasi-stat-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 16px 18px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        text-decoration: none;
        transition:
            transform 0.15s ease,
            box-shadow 0.15s ease,
            border-color 0.15s ease;
    }

    .validasi-stat-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 7px 18px rgba(15, 23, 42, 0.07);
    }

    .validasi-stat-card.active {
        border-color: #1F6F5F;
        box-shadow: 0 0 0 1px #1F6F5F;
    }

    .validasi-stat-copy small {
        display: block;
        margin-bottom: 5px;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
    }

    .validasi-stat-copy strong {
        color: #111827;
        font-size: 25px;
        line-height: 1;
    }

    .validasi-stat-icon {
        width: 43px;
        height: 43px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 20px;
    }

    .stat-menunggu .validasi-stat-icon {
        background: #fef3c7;
        color: #92400e;
    }

    .stat-disetujui .validasi-stat-icon {
        background: #dcfce7;
        color: #166534;
    }

    .stat-ditolak .validasi-stat-icon {
        background: #fee2e2;
        color: #991b1b;
    }

    .validasi-toolbar {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .validasi-toolbar input {
        height: 42px;
        padding: 8px 12px;
        font-size: 14px;
    }

    .validasi-toolbar input[name="keyword"] {
        width: 280px;
    }

    .validasi-table-wrap {
        width: 100%;
        overflow-x: auto;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .table-validasi-grade {
        width: 100%;
        min-width: 1380px;
        border-collapse: collapse;
        font-size: 13px;
    }

    /* Kolom Santri */
    .table-validasi-grade th:nth-child(3),
    .table-validasi-grade td:nth-child(3) {
        width: 210px;
        min-width: 210px;
    }

    /* Kolom Muhafizh */
    .table-validasi-grade th:nth-child(6),
    .table-validasi-grade td:nth-child(6) {
        width: 220px;
        min-width: 220px;
    }

    .santri-cell strong,
    .muhafizh-cell {
        white-space: nowrap;
    }

    .table-validasi-grade th,
    .table-validasi-grade td {
        padding: 11px 10px;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
    }

    .table-validasi-grade th {
        background: #f8fafc;
        color: #334155;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }

    .table-validasi-grade tbody tr:last-child td {
        border-bottom: none;
    }

    .table-validasi-grade tbody tr:hover {
        background: #fafafa;
    }

    .text-center {
        text-align: center !important;
    }

    .santri-cell strong {
        display: block;
        margin-bottom: 3px;
        color: #111827;
        font-size: 13px;
    }

    .santri-cell small {
        color: #64748b;
        font-size: 11px;
    }

    .nilai-evaluasi {
        font-size: 14px;
        font-weight: 800;
        color: #111827;
    }

    .nilai-evaluasi small {
        display: block;
        margin-top: 3px;
        color: #64748b;
        font-size: 10.5px;
        font-weight: 600;
    }

    .badge-validasi,
    .badge-rekomendasi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .badge-menunggu {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .badge-disetujui {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .badge-ditolak {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .badge-naik-grade {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .badge-tetap-grade {
        background: #e0f2fe;
        color: #075985;
        border: 1px solid #bae6fd;
    }

    .grade-flow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 700;
        white-space: nowrap;
    }

    .grade-flow i {
        color: #94a3b8;
        font-size: 11px;
    }

    .modal-header-full {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    .modal-header-full h2 {
        margin: 0;
    }

    .validasi-detail-box {
        width: calc(100% - 60px);
        margin: 0 auto 14px;
        padding: 12px 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }

    .validasi-detail-box strong {
        display: block;
        margin-bottom: 5px;
        color: #64748b;
        font-size: 12px;
    }

    .validasi-detail-box span {
        color: #111827;
        font-size: 14px;
        font-weight: 700;
    }

    .validasi-detail-grid {
        width: calc(100% - 60px);
        margin: 0 auto 14px;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 11px 14px;
    }

    .validasi-detail-item {
        padding: 11px 12px;
        border: 1px solid #e5e7eb;
        border-radius: 9px;
        background: #ffffff;
    }

    .validasi-detail-item strong {
        display: block;
        margin-bottom: 5px;
        color: #64748b;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .validasi-detail-item span {
        color: #111827;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.4;
    }

    .validasi-catatan {
        width: calc(100% - 60px);
        margin: 0 auto 14px;
        padding: 12px 14px;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 9px;
    }

    .validasi-catatan strong {
        display: block;
        margin-bottom: 6px;
        color: #92400e;
        font-size: 12px;
    }

    .validasi-catatan p {
        margin: 0;
        color: #78350f;
        font-size: 13px;
        line-height: 1.5;
    }

    .validasi-next-step {
        width: 100%;
        margin: 0;
        padding: 11px 13px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        border-radius: 9px;
        color: #166534;
        font-size: 12px;
        line-height: 1.5;
        box-sizing: border-box;
    }

    .modal-actions {
        border-top: none !important;
        box-shadow: none !important;
    }

    @media (max-width: 850px) {
        .validasi-stat-grid {
            grid-template-columns: 1fr;
        }

        .validasi-detail-grid {
            grid-template-columns: 1fr;
        }

        .validasi-toolbar input[name="keyword"] {
            width: 100%;
        }
    }

    .form-validasi-grade {
        width: 100%;
        max-width: none;
        margin: 0;
    }

    .modal-form-grid {
        width: calc(100% - 60px);
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px 18px;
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
    }

    .field-hidden {
        display: none !important;
    }

    @media (max-width: 760px) {
        .modal-form-grid {
            grid-template-columns: 1fr;
        }

        .modal-form-grid .form-group-full {
            grid-column: auto;
        }
    }

    .capacity-warning {
        margin-top: 7px;
        padding: 8px 10px;
        background: #fff7ed;
        color: #9a3412;
        border: 1px solid #fed7aa;
        border-radius: 8px;
        font-size: 12px;
        line-height: 1.4;
    }

    .form-validasi-grade .modal-actions {
        width: calc(100% - 60px);
        margin: 18px auto 0;
        padding: 0 0 20px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        position: static;
        background: transparent;
    }

    .form-validasi-grade .modal-actions .btn {
        width: auto;
        min-width: 120px;
    }

    .form-help-text {
        display: block;
        width: 100%;
        margin-top: 6px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.4;
    }
</style>

<div class="validasi-page-header">
    <div>
        <h1>Penempatan Evaluasi Grade Tahfizh</h1>

        <div class="periode-panel">
            <span>Periode Aktif</span>
            <span class="periode-dot"></span>

            <strong>
                Semester {{ $semester }}
            </strong>

            <span class="periode-dot"></span>

            <span>
                Tahun Pelajaran {{ $tahunPelajaran }}
            </span>
        </div>
    </div>
</div>

@if (session('success'))
<div class="alert-success" style="margin-bottom: 16px;">
    {{ session('success') }}
</div>
@endif

@if ($errors->any())
<div class="alert-error" style="margin-bottom: 16px;">
    <ul style="margin: 0; padding-left: 18px;">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="validasi-stat-grid">
    <a
        href="{{ route(
            'validasi-evaluasi-grade.index',
            [
                'keyword' => $keyword,
                'status' => 'Menunggu',
            ]
        ) }}"
        class="
            validasi-stat-card
            stat-menunggu
            {{ $status === 'Menunggu' ? 'active' : '' }}
        ">

        <div class="validasi-stat-copy">
            <small>Menunggu Penempatan</small>
            <strong>{{ $totalMenunggu }}</strong>
        </div>

        <span class="validasi-stat-icon">
            <i class="bi bi-hourglass-split"></i>
        </span>
    </a>

    <a
        href="{{ route(
            'validasi-evaluasi-grade.index',
            [
                'keyword' => $keyword,
                'status' => 'Disetujui',
            ]
        ) }}"
        class="
            validasi-stat-card
            stat-disetujui
            {{ $status === 'Disetujui' ? 'active' : '' }}
        ">

        <div class="validasi-stat-copy">
            <small>Selesai</small>
            <strong>{{ $totalDisetujui }}</strong>
        </div>

        <span class="validasi-stat-icon">
            <i class="bi bi-check-circle"></i>
        </span>
    </a>


</div>

<form
    action="{{ route('validasi-evaluasi-grade.index') }}"
    method="GET"
    class="validasi-toolbar">

    <input
        type="hidden"
        name="status"
        value="{{ $status }}">

    <input
        type="text"
        name="keyword"
        value="{{ $keyword }}"
        placeholder="Cari NIS atau nama santri">

    @if ($keyword !== '')
    <a
        href="{{ route(
            'validasi-evaluasi-grade.index',
            [
                'status' => $status,
            ]
        ) }}"
        class="btn btn-secondary">

        Reset
    </a>
    @endif
</form>

<div class="validasi-table-wrap">
    <table class="table-validasi-grade">
        <thead>
            <tr>
                <th class="text-center" style="width: 55px;">
                    No
                </th>

                <th class="text-center" style="width: 120px;">
                    Tanggal
                </th>

                <th>Santri</th>

                <th class="text-center">
                    Kelas
                </th>

                <th class="text-center">
                    Grade
                </th>

                <th>Muhafizh</th>

                <th class="text-center">
                    Nilai Rata-rata
                </th>

                <th class="text-center">
                    Hasil Rekomendasi
                </th>

                <th class="text-center" style="width: 130px;">
                    Aksi
                </th>
            </tr>
        </thead>

        <tbody>
            @forelse ($evaluasi as $item)
            @php
            $gradeSaatIni = strtoupper(
            trim($item->grade_saat_ini ?? '-')
            );

            $gradeTujuan = match ($gradeSaatIni) {
            'C' => 'B',
            'B' => 'A',
            default => null,
            };
            @endphp

            <tr>
                <td class="text-center">
                    {{ $loop->iteration }}
                </td>

                <td class="text-center">
                    {{ $item->tanggal_pengajuan
                ? \Carbon\Carbon::parse(
                    $item->tanggal_pengajuan
                )->format('d/m/Y')
                : '-' }}
                </td>

                <td class="santri-cell">
                    <strong>
                        {{ $item->santri
                                ->nama_santri ?? '-' }}
                    </strong>

                    <small>
                        NIS:
                        {{ $item->santri
                                ? str_pad(
                                    $item->santri->nis,
                                    7,
                                    '0',
                                    STR_PAD_LEFT
                                )
                                : '-' }}
                    </small>
                </td>

                <td class="text-center">
                    {{ $item->santri
            ->kelas
            ->nama_kelas ?? '-' }}
                </td>

                <td>
                    @if (
                    $item->rekomendasi_muhafizh
                    === 'Naik Grade' &&
                    $gradeTujuan
                    )
                    <span class="grade-flow">
                        Grade {{ $gradeSaatIni }}

                        <i class="bi bi-arrow-right"></i>

                        Grade {{ $gradeTujuan }}
                    </span>
                    @else
                    Grade {{ $gradeSaatIni }}
                    @endif
                </td>

                <td class="muhafizh-cell">
                    {{ $item->muhafizh
            ->nama_muhafizh
            ?? $item->santri
                ->muhafizh
                ->nama_muhafizh
            ?? '-' }}
                </td>

                <!-- <td class="text-center">
                    {{ $item->jumlah_setoran_ziyadah }} setoran
                </td> -->

                <td class="text-center">
                    <span class="nilai-evaluasi">
                        {{ $item->nilai_rata_rata_ziyadah
                                !== null
                                ? number_format(
                                    (float) $item
                                        ->nilai_rata_rata_ziyadah,
                                    2,
                                    ',',
                                    '.'
                                )
                                : '-' }}
                    </span>
                </td>

                <td class="text-center">
                    <span
                        class="
                                badge-rekomendasi
                                {{ $item->rekomendasi_muhafizh
                                    === 'Naik Grade'
                                    ? 'badge-naik-grade'
                                    : 'badge-tetap-grade' }}
                            ">
                        {{ $item->rekomendasi_muhafizh }}
                    </span>
                </td>

                <td class="text-center">
                    <button
                        type="button"
                        class="btn btn-sm"
                        onclick="openModal(
                                'modalValidasiGrade{{ $item->id_evaluasi_grade }}'
                            )">

                        {{ $item->status_validasi === 'Menunggu'
                                ? 'Atur Penempatan'
                                : 'Detail' }}
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td
                    colspan="9"
                    class="text-center"
                    style="padding: 24px;">
                    Tidak ada pengajuan Evaluasi Grade
                    pada filter ini.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@foreach ($evaluasi as $item)
@php
$gradeSaatIniModal = strtoupper(
trim($item->grade_saat_ini ?? '-')
);

$gradeTujuanModal = match ($gradeSaatIniModal) {
'C' => 'B',
'B' => 'A',
default => null,
};

$kelasStatusModal = match (
$item->status_validasi
) {
'Menunggu' => 'badge-menunggu',
'Disetujui' => 'badge-disetujui',
'Ditolak' => 'badge-ditolak',
default => 'badge-menunggu',
};
@endphp

<div
    id="modalValidasiGrade{{ $item->id_evaluasi_grade }}"
    class="modal-overlay">

    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>
                {{ $item->status_validasi === 'Menunggu'
                        ? 'Penempatan Grade Baru'
                        : 'Detail Evaluasi Grade' }}
            </h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal(
                        'modalValidasiGrade{{ $item->id_evaluasi_grade }}'
                    )">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="validasi-detail-box">
            <strong>Santri</strong>

            <span>
                {{ $item->santri->nama_santri ?? '-' }}
                |
                {{ $item->santri
                        ->kelas
                        ->nama_kelas ?? '-' }}
                |
                Grade {{ $gradeSaatIniModal }}
            </span>
        </div>

        <div class="validasi-detail-grid">
            <div class="validasi-detail-item">
                <strong>Periode Evaluasi</strong>

                <span>
                    Semester {{ $item->semester }}
                    —
                    {{ $item->tahun_pelajaran }}
                </span>
            </div>

            <div class="validasi-detail-item">
                <strong>Muhafizh Pengaju</strong>

                <span>
                    {{ $item->muhafizh
                            ->nama_muhafizh ?? '-' }}
                </span>
            </div>

            <div class="validasi-detail-item">
                <strong>Jumlah Ziyadah</strong>

                <span>
                    {{ $item->jumlah_setoran_ziyadah }}
                    setoran
                </span>
            </div>

            <div class="validasi-detail-item">
                <strong>Rata-rata Nilai</strong>

                <span>
                    {{ $item->nilai_rata_rata_ziyadah
                            !== null
                            ? number_format(
                                (float) $item
                                    ->nilai_rata_rata_ziyadah,
                                2,
                                ',',
                                '.'
                            )
                            : '-' }}
                </span>
            </div>

            <div class="validasi-detail-item">
                <strong>Rekomendasi</strong>

                <span>
                    {{ $item->rekomendasi_muhafizh }}
                </span>
            </div>

            <div class="validasi-detail-item">
                <strong>Arah Grade</strong>

                <span>
                    @if (
                    $item->rekomendasi_muhafizh
                    === 'Naik Grade' &&
                    $gradeTujuanModal
                    )
                    Grade {{ $gradeSaatIniModal }}
                    →
                    Grade {{ $gradeTujuanModal }}
                    @else
                    Tetap Grade
                    {{ $gradeSaatIniModal }}
                    @endif
                </span>
            </div>
        </div>

        <div class="validasi-catatan">
            <strong>Catatan Muhafizh</strong>

            <p>
                {{ $item->catatan_muhafizh
                        ?: 'Tidak ada catatan tambahan.' }}
            </p>
        </div>

        @if ($item->status_validasi === 'Menunggu')
        @php
        $isOldValidasi =
        old('form_source') ===
        'validasi_evaluasi_grade'
        &&
        (string) old('evaluasi_id') ===
        (string) $item->id_evaluasi_grade;

        preg_match(
        '/\d+/',
        $item->santri
        ->kelas
        ->nama_kelas ?? '',
        $tingkatKelasMatch
        );

        $tingkatKelasModal =
        $tingkatKelasMatch[0] ?? null;

        $halaqahTujuanModal = $halaqah
        ->filter(function ($halaqahItem) use (
        $item,
        $gradeTujuanModal
        ) {
        return
        (int) $halaqahItem->kelas_id ===
        (int) (
        $item->santri->kelas_id
        ?? 0
        )
        &&
        strtoupper(
        trim(
        $halaqahItem
        ->grade_halaqah
        ?? ''
        )
        ) === $gradeTujuanModal;
        });

        /*
        |--------------------------------------------------------------------------
        | Kandidat Muhafizh Tujuan
        |--------------------------------------------------------------------------
        |
        | Kandidat dasar tetap diambil berdasarkan jenjang dan Grade.
        | Status kapasitas diperiksa saat option ditampilkan.
        |
        */
        $muhafizhTujuanModal = $muhafizh
        ->filter(function ($muhafizhItem) use (
        $tingkatKelasModal,
        $gradeTujuanModal
        ) {
        return
        $muhafizhItem->status === 'Aktif'
        &&
        (string) $muhafizhItem
        ->tingkat_kelas ===
        (string) $tingkatKelasModal
        &&
        strtoupper(
        trim(
        $muhafizhItem
        ->grade_halaqah
        ?? ''
        )
        ) === $gradeTujuanModal;
        })
        ->values();

        /*
        * Hanya kandidat yang kapasitasnya masih tersedia.
        */
        $muhafizhTersediaModal =
        $muhafizhTujuanModal->filter(
        function ($muhafizhItem) {
        $jumlahAktif = (int) (
        $muhafizhItem
        ->jumlah_santri_aktif
        ?? 0
        );

        $kapasitas = (int) (
        $muhafizhItem
        ->kapasitas_santri
        ?? 0
        );

        return
        $kapasitas > 0
        &&
        $jumlahAktif < $kapasitas;
            }
            );
            @endphp

            <form
            action="{{ route(
            'validasi-evaluasi-grade.proses',
            $item->id_evaluasi_grade
        ) }}"
            method="POST"
            class="modal-form form-validasi-grade"
            data-rekomendasi="{{ $item->rekomendasi_muhafizh }}">

            @csrf
            @method('PUT')

            <input
                type="hidden"
                name="form_source"
                value="validasi_evaluasi_grade">

            <input
                type="hidden"
                name="evaluasi_id"
                value="{{ $item->id_evaluasi_grade }}">

            @if ($errors->any() && $isOldValidasi)
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="modal-form-grid">
                <div class="form-group form-group-full">
                    <label>Penempatan Grade Baru</label>

                    <div class="validasi-next-step">
                        Rekomendasi:
                        <strong>Naik Grade {{ $gradeTujuanModal ?? '-' }}</strong>
                        <br>
                        Tentukan Halaqah dan Muhafizh tujuan
                        yang sesuai dengan Grade
                        {{ $gradeTujuanModal ?? '-' }}.
                    </div>
                </div>

                <div class="form-group">
                    <label>Tanggal Penempatan</label>

                    <input
                        type="date"
                        name="tanggal_validasi"
                        value="{{ $isOldValidasi
                ? old('tanggal_validasi')
                : date('Y-m-d') }}"
                        max="{{ date('Y-m-d') }}"
                        required>
                </div>

                {{-- Halaqah Tujuan --}}
                <div
                    class="form-group">

                    <label>Halaqah Tujuan</label>

                    <select name="halaqah_baru_id" required>
                        <option value="">
                            Pilih Halaqah Grade
                            {{ $gradeTujuanModal ?? '-' }}
                        </option>

                        @foreach ($halaqahTujuanModal as $halaqahItem)
                        <option
                            value="{{ $halaqahItem->id_halaqah }}"
                            {{ $isOldValidasi &&
                        (string) old('halaqah_baru_id')
                            ===
                        (string) $halaqahItem->id_halaqah
                            ? 'selected'
                            : '' }}>

                            {{ $halaqahItem->nama_halaqah }}
                            —
                            Grade {{ $halaqahItem->grade_halaqah }}
                            —
                            {{ $halaqahItem->kelas->nama_kelas ?? '-' }}
                        </option>
                        @endforeach
                    </select>

                    @if ($halaqahTujuanModal->isEmpty())
                    <div class="capacity-warning">
                        Belum tersedia Halaqah Grade
                        {{ $gradeTujuanModal ?? '-' }}
                        pada kelas santri ini.
                    </div>
                    @endif
                </div>

                {{-- Muhafizh Tujuan --}}
                <div class="form-group form-group-full">

                    <label>Muhafizh Tujuan</label>
                    <select name="muhafizh_baru_id" required>
                        <option value="">
                            Pilih Muhafizh yang tersedia
                        </option>

                        @foreach (
                        $muhafizhTujuanModal
                        as $muhafizhItem
                        )
                        @php
                        $jumlahAktifMuhafizh = (int) (
                        $muhafizhItem
                        ->jumlah_santri_aktif
                        ?? 0
                        );

                        $kapasitasMuhafizh = (int) (
                        $muhafizhItem
                        ->kapasitas_santri
                        ?? 0
                        );

                        $kapasitasBelumDiatur =
                        $kapasitasMuhafizh <= 0;

                            $muhafizhPenuh=!$kapasitasBelumDiatur
                            &&
                            $jumlahAktifMuhafizh>=
                            $kapasitasMuhafizh;

                            $muhafizhTidakTersedia =
                            $kapasitasBelumDiatur
                            ||
                            $muhafizhPenuh;

                            $sisaKapasitas = max(
                            $kapasitasMuhafizh
                            - $jumlahAktifMuhafizh,
                            0
                            );
                            @endphp

                            <option
                                value="{{ $muhafizhItem->id_muhafizh }}"
                                {{ $muhafizhTidakTersedia
                        ? 'disabled'
                        : '' }}
                                {{ $isOldValidasi &&
                        (string) old('muhafizh_baru_id')
                            ===
                        (string) $muhafizhItem
                            ->id_muhafizh
                        ? 'selected'
                        : '' }}>

                                {{ $muhafizhItem->nama_muhafizh }}
                                —

                                @if ($kapasitasBelumDiatur)
                                Kapasitas belum diatur
                                @elseif (
                                $jumlahAktifMuhafizh >
                                $kapasitasMuhafizh
                                )
                                Overload
                                {{ $jumlahAktifMuhafizh }}
                                /
                                {{ $kapasitasMuhafizh }}
                                @elseif ($muhafizhPenuh)
                                Penuh
                                {{ $jumlahAktifMuhafizh }}
                                /
                                {{ $kapasitasMuhafizh }}
                                @else
                                {{ $jumlahAktifMuhafizh }}
                                /
                                {{ $kapasitasMuhafizh }}
                                — Sisa {{ $sisaKapasitas }}
                                @endif
                            </option>
                            @endforeach
                    </select>

                    <small class="form-help-text">
                        Hanya Muhafizh aktif dengan jenjang, Grade, dan kapasitas yang sesuai yang dapat dipilih.
                    </small>

                    @if ($muhafizhTujuanModal->isEmpty())
                    <div class="capacity-warning">
                        Belum ada Muhafizh aktif yang sesuai
                        dengan jenjang dan Grade tujuan.
                    </div>
                    @elseif ($muhafizhTersediaModal->isEmpty())
                    <div class="capacity-warning">
                        Semua Muhafizh yang sesuai sedang
                        penuh, overload, atau kapasitasnya
                        belum diatur.
                    </div>
                    @endif
                </div>

                {{-- Catatan masih berada di dalam grid --}}
                <div
                    class="
            form-group
            form-group-full
        ">

                    <label>Catatan (Opsional)</label>

                    <textarea
                        name="catatan_waka"
                        rows="4">{{ $isOldValidasi
                ? old('catatan_waka')
                : '' }}</textarea>
                </div>
            </div>

            {{-- Tombol masih berada di dalam form dan modal --}}
            <div class="modal-actions">
                <button type="submit" class="btn">
                    Simpan Penempatan
                </button>

                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeModal(
            'modalValidasiGrade{{ $item->id_evaluasi_grade }}'
        )">
                    Batal
                </button>
            </div>
            </form>

            @else
            <div class="validasi-detail-grid">
                <div class="validasi-detail-item">
                    <strong>Hasil Evaluasi Final</strong>

                    <span>
                        {{ $item->hasil_evaluasi_final
                                ?? '-' }}
                    </span>
                </div>

                <div class="validasi-detail-item">
                    <strong>
                        {{ $item->rekomendasi_muhafizh === 'Tetap Grade'
                            && !$item->validated_by
                                ? 'Tanggal Finalisasi Otomatis'
                                : 'Tanggal Penempatan' }}
                    </strong>

                    <span>
                        {{ $item->tanggal_validasi
                                ? \Carbon\Carbon::parse(
                                    $item->tanggal_validasi
                                )->format('d/m/Y')
                                : '-' }}
                    </span>
                </div>

                <div class="validasi-detail-item">
                    <strong>Halaqah Baru</strong>

                    <span>
                        {{ $item->halaqahBaru
                                ->nama_halaqah ?? '-' }}
                    </span>
                </div>

                <div class="validasi-detail-item">
                    <strong>Muhafizh Baru</strong>

                    <span>
                        {{ $item->muhafizhBaru
                                ->nama_muhafizh ?? '-' }}
                    </span>
                </div>
            </div>

            <div class="validasi-catatan">
                <strong>Catatan Penempatan Waka Tahfizh</strong>

                <p>
                    {{ $item->catatan_waka
                            ?: 'Tidak ada catatan tambahan.' }}
                </p>
            </div>
            @endif

            @if ($item->status_validasi !== 'Menunggu')
            <div class="modal-actions">
                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeModal(
                'modalValidasiGrade{{ $item->id_evaluasi_grade }}'
            )">
                    Tutup
                </button>
            </div>
            @endif
    </div>
</div>
@endforeach

<script>
    document.addEventListener(
        'DOMContentLoaded',
        function() {
            const oldFormSource =
                "{{ old('form_source') }}";

            const oldEvaluasiId =
                "{{ old('evaluasi_id') }}";

            if (
                oldFormSource ===
                'validasi_evaluasi_grade' &&
                oldEvaluasiId
            ) {
                openModal(
                    'modalValidasiGrade' +
                    oldEvaluasiId
                );
            }
        }
    );
</script>

@endsection