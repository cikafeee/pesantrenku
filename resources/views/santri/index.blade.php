@extends('layouts.app')
@section('title', 'Data Santri')
@section('content')

<style>
    .page-header-action {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        margin-bottom: 20px;
    }

    .page-header-action h1 {
        margin: 0;
    }

    .page-header-action .btn {
        flex: 0 0 auto;
    }

    .santri-toolbar {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 18px;
    }

    .santri-filter {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        width: 100%;
        margin: 6px 0 18px;
    }

    .santri-filter input,
    .santri-filter select {
        height: 34px;
        padding: 6px 9px;
        font-size: 13px;
        border-radius: 7px;
        flex: 0 0 auto;
        max-width: none;
    }

    .santri-filter input[name="keyword"] {
        width: 190px;
    }

    .santri-filter select[name="kelas_id"] {
        width: 135px;
    }

    .santri-filter select[name="asrama_id"] {
        width: 165px;
    }

    .santri-filter select[name="grade_halaqah"] {
        width: 135px;
    }

    .santri-filter select[name="status"] {
        width: 165px;
    }

    .santri-filter .btn,
    .santri-filter .btn-secondary {
        height: 34px;
        padding: 6px 14px;
        font-size: 13px;
        line-height: 20px;
    }

    @media (max-width: 900px) {

        .santri-filter input[name="keyword"],
        .santri-filter select[name="kelas_id"],
        .santri-filter select[name="asrama_id"],
        .santri-filter select[name="grade_halaqah"],
        .santri-filter select[name="status"],

        .santri-filter .btn,
        .santri-filter .btn-secondary {
            width: 100%;
            justify-content: center;
        }
    }

    .table-santri {
        margin-top: 0;
    }

    .table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: visible;
    }

    .table-responsive {
        overflow-x: visible;
        overflow-y: visible;
    }

    .table-santri {
        width: 100%;
        table-layout: fixed;
        margin-top: 0;
        font-size: 13px;
    }

    .table-santri th,
    .table-santri td {
        padding: 8px 10px;
        vertical-align: middle;
    }

    .table-santri .col-no {
        width: 4%;
        text-align: center;
    }

    .table-santri .col-nis {
        width: 7%;
        text-align: center;
    }

    .table-santri .col-nama {
        width: 18%;
        text-align: left;
    }

    .table-santri .col-kelas {
        width: 6%;
        text-align: center;
    }

    .table-santri .col-asrama {
        width: 6%;
        text-align: center;
    }

    .table-santri .col-grade {
        width: 6%;
        text-align: center;
    }

    .table-santri .col-juz {
        width: 5%;
        text-align: center;
    }

    .table-santri .col-muhafizh {
        width: 16%;
        text-align: left;
    }

    .table-santri .col-musyrif {
        width: 16%;
        text-align: left;
    }

    .table-santri .col-aksi {
        width: 8%;
        text-align: center;
        position: relative;
        overflow: visible;
    }

    .table-santri th:nth-child(10),
    .table-santri td:nth-child(10) {
        width: 8%;
        text-align: center;
    }

    .table-santri {
        width: 100%;
        min-width: 1505px;
        table-layout: fixed;
    }

    .table-santri .col-no {
        width: 55px;
    }

    .table-santri .col-nis {
        width: 105px;
    }

    .table-santri .col-nama {
        width: 250px;
    }

    .table-santri .col-kelas {
        width: 60px;
    }

    .table-santri .col-asrama {
        width: 80px;
    }

    .table-santri .col-grade {
        width: 70px;
    }

    .table-santri .col-juz {
        width: 95px;
    }

    .table-santri .col-muhafizh {
        width: 230px;
    }

    .table-santri .col-musyrif {
        width: 260px;
    }

    .table-santri th:nth-child(10),
    .table-santri td:nth-child(10) {
        width: 100px;
        text-align: center;
    }

    .table-santri .col-aksi {
        width: 70px;
    }

    .table-santri .santri-name-text {
        flex: 1;
        min-width: 0;
    }

    .table-santri .santri-name-text strong {
        white-space: nowrap;
    }

    .table-santri td {
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .table-santri .col-nama,
    .table-santri .col-muhafizh,
    .table-santri .col-musyrif {
        white-space: normal;
    }

    .col-aksi {
        position: relative;
        overflow: visible;
    }

    .action-dropdown {
        position: relative;
        display: inline-block;
    }

    .action-menu {
        position: absolute;
        top: 42px;
        right: 0;
        z-index: 9999;
    }

    .action-menu.dropup {
        top: auto;
        bottom: 42px;
    }

    .badge-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-aktif {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .badge-nonaktif {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .page-title-block {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .page-title-block h1 {
        margin: 0;
    }

    .page-meta {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        color: #64748b;
        font-size: 13px;
        font-weight: 500;
    }

    .page-meta span {
        color: #0f766e;
        font-weight: 600;
    }

    .santri-photo-thumb {
        width: 34px;
        height: 34px;
        border-radius: 999px;
        object-fit: cover;
        border: 1px solid #e5e7eb;
        background: #f8fafc;
    }

    .santri-photo-placeholder {
        width: 34px;
        height: 34px;
        border-radius: 999px;
        background: #ecfdf5;
        color: #0f766e;
        border: 1px solid #99f6e4;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
    }

    .santri-name-cell {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
    }

    .santri-name-text {
        min-width: 0;
    }

    .santri-name-text strong {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #111827;
        line-height: 1.25;
    }

    .santri-name-text small {
        display: block;
        margin-top: 2px;
        font-size: 11px;
        color: #64748b;
    }

    .badge-lulus {
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }

    .badge-pindah {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .badge-dikeluarkan {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .current-photo-preview {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
    }

    .current-photo-preview img {
        width: 54px;
        height: 54px;
        border-radius: 999px;
        object-fit: cover;
        border: 1px solid #e5e7eb;
    }

    .current-photo-preview span {
        font-size: 13px;
        color: #64748b;
    }

    .row-baru-mutasi {
        background: #f0fdf4;
    }

    .row-baru-mutasi td {
        border-top: 1px solid #bbf7d0;
        border-bottom: 1px solid #bbf7d0;
    }

    .santri-mutasi-line {
        display: flex;
        align-items: center;
        gap: 5px;
        flex-wrap: wrap;
        margin-top: 4px;
    }

    .badge-baru-mutasi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 3px 7px;
        border-radius: 999px;
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #6ee7b7;
        font-size: 10.5px;
        font-weight: 800;
        white-space: nowrap;
        line-height: 1.2;
    }

    .mutasi-date-note {
        color: #047857;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .filter-active-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        background: #ecfdf5;
        border: 1px solid #99f6e4;
        border-left: 5px solid #0f766e;
        border-radius: 10px;
        padding: 12px 14px;
        margin-bottom: 16px;
    }

    .filter-active-info strong {
        display: block;
        color: #065f46;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 3px;
    }

    .filter-active-info span {
        display: block;
        color: #334155;
        font-size: 13px;
        line-height: 1.45;
    }

    .filter-active-info .btn-sm {
        white-space: nowrap;
    }

    @media (max-width: 700px) {
        .filter-active-info {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-active-info .btn-sm {
            width: 100%;
        }
    }

    .header-santri-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .modal-kenaikan-kelas {
        max-width: 680px;
    }

    .kenaikan-santri-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 8px;
    }

    .kenaikan-santri-header>label:first-child {
        margin-bottom: 0;
    }

    .check-semua-wrapper {
        display: inline-flex !important;
        align-items: center;
        gap: 6px;
        margin: 0 !important;
        font-size: 12px !important;
        color: #475569 !important;
        cursor: pointer;
    }

    .check-semua-wrapper input {
        width: auto;
        min-height: auto;
        margin: 0;
    }

    .daftar-santri-kenaikan {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        max-height: 290px;
        overflow-y: auto;
        background: #ffffff;
    }

    .kenaikan-santri-item {
        display: grid;
        grid-template-columns: 28px 95px 1fr 75px;
        align-items: center;
        gap: 8px;
        padding: 10px 12px;
        border-bottom: 1px solid #eef2f7;
    }

    .kenaikan-santri-item:last-child {
        border-bottom: none;
    }

    .kenaikan-santri-item:hover {
        background: #f8fafc;
    }

    .kenaikan-santri-item input {
        width: auto;
        min-height: auto;
        margin: 0;
    }

    .kenaikan-santri-nis {
        color: #64748b;
        font-size: 12px;
    }

    .kenaikan-santri-nama {
        color: #111827;
        font-size: 13px;
        font-weight: 600;
    }

    .kenaikan-santri-grade {
        color: #475569;
        font-size: 12px;
        text-align: center;
    }

    .kenaikan-empty-state {
        padding: 18px;
        text-align: center;
        color: #64748b;
        font-size: 13px;
    }

    .jumlah-santri-kenaikan {
        margin-top: 7px;
        color: #64748b;
        font-size: 12px;
    }

    .kenaikan-warning {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 11px 12px;
        margin-top: 4px;
        border: 1px solid #bae6fd;
        border-radius: 9px;
        background: #f0f9ff;
        color: #0c4a6e;
        font-size: 12px;
        line-height: 1.5;
    }

    .kenaikan-warning i {
        margin-top: 2px;
    }

    .modal-box-kenaikan-kelas {
        width: min(760px, 94vw);
    }

    .kenaikan-info-box {
        margin-bottom: 18px;
        padding: 16px 18px;
        border: 1px solid #dbe3ea;
        border-radius: 12px;
        background: #f8fafc;
    }

    .kenaikan-info-box strong {
        display: block;
        margin-bottom: 8px;
        color: #0f172a;
        font-size: 15px;
    }

    .kenaikan-info-box p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
        line-height: 1.7;
    }

    .kenaikan-route-list {
        width: 100%;
        margin-bottom: 18px;
        border: 1px solid #dbe3ea;
        border-radius: 12px;
        overflow: hidden;
        background: #ffffff;
    }

    .kenaikan-route-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 16px 18px;
        border-bottom: 1px solid #e5e7eb;
    }

    .kenaikan-route-item:last-child {
        border-bottom: none;
    }

    .kenaikan-route-main {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 190px;
    }

    .kelas-route {
        min-width: 48px;
        color: #334155;
        font-size: 13px;
        font-weight: 400;
        text-align: center;
    }

    .kelas-route-target {
        color: #334155;
        font-weight: 400;
    }

    .kenaikan-route-arrow {
        color: #94a3b8;
        font-size: 13px;
    }

    .kenaikan-route-detail {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 24px;
        flex: 1;
        color: #475569;
        font-size: 13px;
    }

    .kenaikan-route-detail span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        white-space: nowrap;
    }

    .kenaikan-route-detail i {
        color: #64748b;
        font-size: 14px;
    }

    @media (max-width: 650px) {
        .kenaikan-route-item {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }

        .kenaikan-route-detail {
            justify-content: flex-start;
            flex-wrap: wrap;
            gap: 10px 18px;
        }
    }

    .kenaikan-summary {
        margin-top: 4px;
        padding: 18px;
        border: 1px solid #dbe3ea;
        border-radius: 12px;
        background: #ffffff;
    }

    .kenaikan-summary>strong {
        display: block;
        margin-bottom: 14px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 600;
    }

    .kenaikan-summary-list {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px 18px;
    }

    .kenaikan-summary-list span {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        color: #334155;
        font-size: 14px;
        line-height: 1.5;
    }

    .kenaikan-summary-list i {
        margin-top: 2px;
        color: #16a34a;
        flex: 0 0 auto;
    }

    .kenaikan-processed-note {
        margin-top: 18px;
        padding: 14px 16px;
        border: 1px solid #dbe3ea;
        border-radius: 12px;
        background: #f8fafc;
    }

    .kenaikan-processed-note strong {
        display: block;
        margin-bottom: 6px;
        color: #0f172a;
        font-size: 14px;
    }

    .kenaikan-processed-note p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
    }

    .modal-actions-kenaikan {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-disabled-soft {
        opacity: 0.65;
        cursor: not-allowed;
    }

    @media (max-width: 650px) {
        .kenaikan-summary-list {
            grid-template-columns: 1fr;
        }

        .modal-actions-kenaikan {
            justify-content: stretch;
        }

        .modal-actions-kenaikan .btn,
        .modal-actions-kenaikan .btn-secondary {
            width: 100%;
        }
    }

    .modal-konfirmasi-kenaikan {
        width: min(440px, 92vw);
    }

    .konfirmasi-kenaikan-content {
        padding: 10px 8px 5px;
        text-align: center;
    }

    .konfirmasi-kenaikan-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        margin: 5px auto 16px;
        border-radius: 50%;
        background: #ecfdf5;
        color: #0f766e;
        font-size: 28px;
    }

    .konfirmasi-kenaikan-content h3 {
        margin: 0 0 10px;
        color: #0f172a;
        font-size: 18px;
    }

    .konfirmasi-kenaikan-content p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
        line-height: 1.6;
    }

    .konfirmasi-kenaikan-warning {
        margin-top: 16px;
        padding: 12px 14px;
        border: 1px solid #bae6fd;
        border-radius: 9px;
        background: #f0f9ff;
        color: #075985;
        font-size: 13px;
        line-height: 1.5;
        text-align: left;
    }
</style>

@if ($errors->any())
<div class="alert-error">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@php
$role = strtolower(auth()->user()->role ?? '');

$hanyaKelulusan =
($totalSantriKenaikan ?? 0) === 0
&& ($totalSantriLulus ?? 0) > 0;

$judulFilterAktif = null;
$deskripsiFilterAktif = null;

if (($status_muhafizh ?? '') === 'belum') {
$judulFilterAktif = 'Santri Belum Memiliki Muhafizh';
$deskripsiFilterAktif = 'Halaman ini sedang menampilkan santri aktif yang belum memiliki muhafizh.';
}

if (($status_muhafizh ?? '') === 'sudah') {
$judulFilterAktif = 'Santri Sudah Memiliki Muhafizh';
$deskripsiFilterAktif = 'Halaman ini sedang menampilkan santri aktif yang sudah memiliki muhafizh.';
}
@endphp

<div class="page-header-action">
    <div class="page-title-block">
        <h1>{{ $judulFilterAktif ?? 'Data Santri' }}</h1>

        <div class="page-meta">
            Total Santri: <span>{{ $santri->count() }}</span>
        </div>
    </div>

    @if ($role === 'pengasuhan')
    <div class="header-santri-actions">
        <button
            type="button"
            class="btn btn-secondary"
            onclick="openModal('modalKenaikanKelas')">

            <i class="bi bi-arrow-up-circle"></i>
            Kenaikan Kelas
        </button>

        <button
            type="button"
            class="btn"
            onclick="openModal('modalTambahSantri')">

            Tambah Santri
        </button>
    </div>
    @endif
</div>

@if ($judulFilterAktif)
<div class="filter-active-info">
    <div>
        <strong>{{ $judulFilterAktif }}</strong>
        <span>{{ $deskripsiFilterAktif }}</span>
    </div>

    <a href="{{ route('santri.index') }}" class="btn btn-secondary btn-sm">
        Tampilkan Semua Santri
    </a>
</div>
@endif

<form id="filterSantriForm" action="{{ route('santri.index') }}" method="GET" class="santri-filter">
    <input
        type="text"
        name="keyword"
        value="{{ $keyword }}"
        placeholder="Cari santri...">

    @if (in_array($role, ['pengasuhan', 'kepala']))
    <select name="kelas_id" id="filter_kelas_id">
        <option value="">Semua Kelas</option>
        @foreach ($kelas as $k)
        <option value="{{ $k->id_kelas }}" {{ $kelas_id == $k->id_kelas ? 'selected' : '' }}>
            {{ $k->nama_kelas }}
        </option>
        @endforeach
    </select>

    <select name="asrama_id" id="filter_asrama_id">
        <option value="">Semua Asrama</option>
        @foreach ($asrama as $a)
        <option value="{{ $a->id_asrama }}" {{ request('asrama_id') == $a->id_asrama ? 'selected' : '' }}>
            {{ $a->nama_asrama }}{{ $a->kelas ? ' - ' . $a->kelas->nama_kelas : '' }}
        </option>
        @endforeach
    </select>
    @endif

    @if (in_array($role, ['pengasuhan', 'kepala']))
    <select name="grade_halaqah" id="filter_grade_halaqah">
        <option value="">Semua Grade</option>
        <option value="A" {{ $grade_halaqah == 'A' ? 'selected' : '' }}>Grade A</option>
        <option value="B" {{ $grade_halaqah == 'B' ? 'selected' : '' }}>Grade B</option>
        <option value="C" {{ $grade_halaqah == 'C' ? 'selected' : '' }}>Grade C</option>
        <option value="C" {{ $grade_halaqah == 'E' ? 'selected' : '' }}>Grade E</option>
    </select>

    @elseif ($role === 'muhafizh')
    <input type="hidden" name="grade_halaqah" value="{{ auth()->user()->muhafizh->grade_halaqah ?? '' }}">

    <div style="height:34px; display:flex; align-items:center; padding:0 12px; border:1px solid #d1d5db; border-radius:7px; font-size:13px; background:#f9fafb; color:#334155;">
        Grade {{ auth()->user()->muhafizh->grade_halaqah ?? '-' }}
    </div>
    @endif
    <select name="status" id="filter_status">
        <option value="Aktif" {{ $status == 'Aktif' ? 'selected' : '' }}>Santri Aktif</option>
        <option value="Lulus" {{ $status == 'Lulus' ? 'selected' : '' }}>Lulus</option>
        <option value="Pindah" {{ $status == 'Pindah' ? 'selected' : '' }}>Pindah</option>
        <option value="Dikeluarkan" {{ $status == 'Dikeluarkan' ? 'selected' : '' }}>Dikeluarkan</option>
    </select>

    <button type="submit" class="btn">Filter</button>

    @if (
    $keyword ||
    $grade_halaqah ||
    $status !== 'Aktif' ||
    (in_array($role, ['pengasuhan', 'kepala']) && ($kelas_id || request('asrama_id') || ($status_muhafizh ?? '')))
    )

    <a href="{{ route('santri.index') }}" class="btn btn-secondary">Reset</a>
    @endif
</form>

@if (!empty($status_muhafizh))
<input type="hidden" name="status_muhafizh" value="{{ $status_muhafizh }}">
@endif

<div class="table-wrapper">
    <table class="table-santri">
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-nis">NIS</th>
                <th class="col-nama">Nama Santri</th>
                <th class="col-kelas">Kelas</th>
                <th class="col-asrama">Asrama</th>
                <th class="col-grade">Grade</th>
                <th class="col-juz">Juz Aktif</th>
                <th class="col-muhafizh">Muhafizh</th>
                <th class="col-musyrif">Musyrif</th>
                <th class="text-center">Status</th>
                <th class="col-aksi">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($santri as $item)
            @php
            $mutasiMasuk = $mutasiMasukBySantri->get($item->id_santri) ?? null;
            @endphp

            <tr class="{{ $mutasiMasuk ? 'row-baru-mutasi' : '' }}">
                <td class="col-no">{{ $loop->iteration }}</td>
                <td class="col-nis">{{ $item->nis }}</td>
                <td class="col-nama">
                    <div class="santri-name-cell">
                        @if ($item->foto)
                        <img
                            src="{{ asset('storage/' . $item->foto) }}"
                            alt="Foto {{ $item->nama_santri }}"
                            class="santri-photo-thumb">
                        @else
                        <span class="santri-photo-placeholder">
                            {{ strtoupper(substr($item->nama_santri, 0, 1)) }}
                        </span>
                        @endif

                        <div class="santri-name-text">
                            <strong>{{ $item->nama_santri }}</strong>

                            <small>Angkatan {{ $item->angkatan ?? '-' }}</small>

                            @if ($mutasiMasuk)
                            <div class="santri-mutasi-line">
                                <span class="badge-baru-mutasi">Baru Mutasi</span>
                                <span class="mutasi-date-note">
                                    · Masuk {{ \Carbon\Carbon::parse($mutasiMasuk->tanggal_pindah)->format('d/m/Y') }}
                                </span>
                            </div>
                            @endif
                        </div>
                    </div>
                </td>
                <td class="col-kelas">{{ $item->kelas->nama_kelas ?? '-' }}</td>
                <td class="col-asrama">{{ $item->asrama->nama_asrama ?? '-' }}</td>
                <td class="col-grade">{{ $item->halaqah->grade_halaqah ?? '-' }}</td>

                <td class="col-juz">
                    {{ $item->juz_aktif !== null ? 'Juz ' . $item->juz_aktif : '-' }}
                </td>

                <td class="col-muhafizh">{{ $item->muhafizh->nama_muhafizh ?? '-' }}</td>
                <td class="col-musyrif">{{ $item->musyrif->nama_musyrif ?? '-' }}</td>
                <td class="text-center">
                    @php
                    $statusClass = match ($item->status) {
                    'Aktif' => 'badge-aktif',
                    'Lulus' => 'badge-lulus',
                    'Pindah' => 'badge-pindah',
                    'Dikeluarkan' => 'badge-dikeluarkan',
                    default => 'badge-nonaktif',
                    };
                    @endphp

                    <span class="badge-status {{ $statusClass }}">
                        {{ $item->status }}
                    </span>
                </td>
                <td class="col-aksi">
                    @php
                    $menuId = 'menuSantri' . $item->id_santri;
                    @endphp

                    <div class="action-dropdown">
                        <button
                            type="button"
                            class="btn-action-menu btn-toggle-action"
                            data-menu-id="{{ $menuId }}">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>

                        <div id="{{ $menuId }}" class="action-menu">
                            <button type="button" onclick="openModal('modalDetailSantri{{ $item->id_santri }}')">
                                <i class="bi bi-eye"></i>
                                Detail
                            </button>

                            @if ($role === 'pengasuhan')
                            <button type="button" onclick="openModal('modalEditSantri{{ $item->id_santri }}')">
                                <i class="bi bi-pencil-square"></i>
                                Edit
                            </button>

                            <form action="{{ route('santri.destroy', $item->id_santri) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="text-danger" onclick="return confirm('Hapus data santri ini?')">
                                    <i class="bi bi-trash"></i>
                                    Hapus
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="11" style="text-align:center; padding:18px;">
                    @if (($status_muhafizh ?? '') === 'belum')
                    Tidak ada santri aktif yang belum memiliki muhafizh.
                    @elseif (($status_muhafizh ?? '') === 'sudah')
                    Tidak ada santri aktif yang sudah memiliki muhafizh.
                    @else
                    Data santri tidak ditemukan.
                    @endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if (strtolower(auth()->user()->role ?? '') === 'pengasuhan')
<div
    id="modalKenaikanKelas"
    class="modal-overlay">

    <div class="modal-box modal-box-kenaikan-kelas">

        <div class="modal-header modal-header-full">
            <h2>
                {{ $hanyaKelulusan ? 'Kelulusan Santri' : 'Kenaikan Kelas' }}
            </h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalKenaikanKelas')">

                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form
            id="formKenaikanKelas"
            action="{{ route('santri.kenaikan-kelas') }}"
            method="POST">

            @csrf

            <input
                type="hidden"
                name="konfirmasi"
                value="1">

            @if ($errors->has('kenaikan_kelas'))
            <div class="alert-error">
                {{ $errors->first('kenaikan_kelas') }}
            </div>
            @endif

            @if ($totalSantriDiproses > 0)

            <div class="kenaikan-route-list">

                {{-- KENAIKAN KELAS --}}
                @foreach ($previewKenaikanKelas as $item)
                <div class="kenaikan-route-item">

                    <div class="kenaikan-route-main">
                        <span class="kelas-route">
                            {{ $item['kelas_asal'] }}
                        </span>

                        <i class="bi bi-arrow-right kenaikan-route-arrow"></i>

                        <span class="kelas-route kelas-route-target">
                            {{ $item['kelas_tujuan'] }}
                        </span>
                    </div>

                    <div class="kenaikan-route-detail">
                        <span>
                            <i class="bi bi-people"></i>
                            {{ $item['jumlah_santri'] }} santri
                        </span>

                        <span>
                            <i class="bi bi-house"></i>
                            Asrama {{ $item['asrama_tujuan'] }}
                        </span>
                    </div>

                </div>
                @endforeach


                {{-- KELULUSAN KELAS 12 --}}
                @foreach ($previewKelulusanKelas as $item)
                <div class="kenaikan-route-item">

                    <div class="kenaikan-route-main">
                        <span class="kelas-route">
                            {{ $item['kelas_asal'] }}
                        </span>

                        <i class="bi bi-arrow-right kenaikan-route-arrow"></i>

                        <span class="kelas-route kelas-route-target">
                            Lulus
                        </span>
                    </div>

                    <div class="kenaikan-route-detail">
                        <span>
                            <i class="bi bi-people"></i>
                            {{ $item['jumlah_santri'] }} santri
                        </span>

                        <span>
                            <i class="bi bi-mortarboard"></i>
                            Status menjadi Lulus
                        </span>
                    </div>

                </div>
                @endforeach

            </div>

            <div class="kenaikan-summary">
                <strong>
                    @if ($hanyaKelulusan)
                    Total {{ $totalSantriLulus }} santri akan dinyatakan lulus.
                    @else
                    Total {{ $totalSantriDiproses }} santri akan dinaikkan ke kelas berikutnya.
                    @endif
                </strong>

                <div class="kenaikan-summary-list">
                    <span>
                        <i class="bi bi-check-circle"></i>
                        <span>Grade Tahfizh tetap</span>
                    </span>

                    <span>
                        <i class="bi bi-check-circle"></i>
                        <span>Juz aktif tetap</span>
                    </span>

                    <span>
                        <i class="bi bi-check-circle"></i>
                        <span>Halaqah disesuaikan otomatis</span>
                    </span>

                    <span>
                        <i class="bi bi-check-circle"></i>
                        <span>Asrama disesuaikan otomatis</span>
                    </span>

                    <span>
                        <i class="bi bi-check-circle"></i>
                        <span>Muhafizh dan Musyrif disesuaikan otomatis</span>
                    </span>
                </div>
            </div>

            @else

            <div class="kenaikan-info-box">
                <strong>
                    Tidak ada data yang dapat diproses.
                </strong>

                <p>
                    Tidak ditemukan santri aktif yang dapat
                    dinaikkan kelas atau dinyatakan lulus.
                </p>
            </div>

            @endif


            @if ($kenaikanKelasSudahDiproses)
            <div class="kenaikan-processed-note">
                <strong>
                    Kenaikan kelas tahun pelajaran
                    {{ $periodeAktif->tahun_pelajaran }}
                    sudah selesai diproses.
                </strong>
                <p>
                    Proses ini hanya dapat dilakukan satu kali pada tahun pelajaran aktif.
                </p>
            </div>
            @endif

            <div class="modal-actions modal-actions-kenaikan">
                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeModal('modalKenaikanKelas')">
                    Batal
                </button>

                @if ($kenaikanKelasSudahDiproses)
                <button
                    type="button"
                    class="btn btn-disabled-soft"
                    disabled>
                    <i class="bi bi-check-circle"></i>
                    Sudah Diproses
                </button>
                @else
                <button
                    type="button"
                    class="btn"
                    onclick="openModal('modalKonfirmasiKenaikanKelas')">

                    @if ($hanyaKelulusan)
                    <i class="bi bi-mortarboard"></i>
                    Proses Kelulusan
                    @else
                    <i class="bi bi-arrow-up-circle"></i>
                    Proses Kenaikan Kelas
                    @endif
                </button>
                @endif
            </div>

        </form>
    </div>
</div>
@endif

@if (
strtolower(auth()->user()->role ?? '') === 'pengasuhan'
&& $totalSantriDiproses > 0
)
<div
    id="modalKonfirmasiKenaikanKelas"
    class="modal-overlay">

    <div class="modal-box modal-konfirmasi-kenaikan">

        <div class="modal-header modal-header-full">
            <h2>
                {{ $hanyaKelulusan
                    ? 'Konfirmasi Kelulusan'
                    : 'Konfirmasi Kenaikan Kelas'
                }}
            </h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalKonfirmasiKenaikanKelas')">

                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="konfirmasi-kenaikan-content">

            <div class="konfirmasi-kenaikan-icon">
                <i class="bi {{ $hanyaKelulusan
                                ? 'bi-mortarboard'
                                : 'bi-arrow-up-circle'
                            }}"></i>
            </div>

            <!-- <h3>
                {{ $hanyaKelulusan
                    ? 'Yakin ingin memproses kelulusan santri?'
                    : 'Yakin ingin memproses kenaikan kelas?'
                }}
            </h3> -->

            @if ($hanyaKelulusan)
            <p>
                Sebanyak
                <strong>
                    {{ $totalSantriLulus }} santri kelas 12
                </strong>
                akan diubah statusnya menjadi
                <strong>Lulus</strong>.
            </p>
            @else
            <p>
                Sebanyak
                <strong>
                    {{ $totalSantriKenaikan }} santri
                </strong>
                akan dipindahkan ke kelas berikutnya.

                @if ($totalSantriLulus > 0)
                Selain itu,
                <strong>
                    {{ $totalSantriLulus }} santri kelas 12
                </strong>
                akan dinyatakan lulus.
                @endif
            </p>
            @endif

            <div class="konfirmasi-kenaikan-warning">
                @if ($hanyaKelulusan)
                Setelah diproses, status santri kelas 12
                akan berubah dari Aktif menjadi Lulus.
                Data kelas terakhir, halaqah, grade,
                dan juz aktif tetap tersimpan.
                @else
                Setelah diproses, kelas, halaqah, asrama,
                muhafizh, dan musyrif santri akan
                disesuaikan secara otomatis.
                @endif
            </div>

        </div>

        <div class="modal-actions">
            <button
                type="button"
                class="btn btn-secondary"
                onclick="closeModal('modalKonfirmasiKenaikanKelas')">

                Batal
            </button>

            <button
                type="button"
                id="btnKonfirmasiKenaikan"
                class="btn"
                onclick="prosesKenaikanKelas()">

                <i class="bi bi-check-circle"></i>

                {{ $hanyaKelulusan
                    ? 'Proses Kelulusan'
                    : 'Proses Kenaikan'
                }}
            </button>
        </div>

    </div>
</div>
@endif

@if ($role === 'pengasuhan')
<div id="modalTambahSantri" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h2>Tambah Santri</h2>
            <button type="button" class="modal-close" onclick="resetTambahSantriModal()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form
            action="{{ route('santri.store') }}"
            method="POST"
            class="modal-form"
            enctype="multipart/form-data"
            data-validation-title="Data santri belum lengkap">
            @csrf

            <div class="form-group">
                <label>NIS</label>

                <input
                    type="text"
                    value="Dibuat otomatis setelah data disimpan"
                    readonly>

                <!-- <small>
                    Format NIS: tahun angkatan + 3 digit nomor urut registrasi.
                </small> -->
            </div>

            <div class="form-group">
                <label>Nama Santri</label>
                <input type="text" name="nama_santri" value="{{ old('nama_santri') }}">
            </div>

            <div class="form-group">
                <label>Foto Santri</label>
                <input type="file" name="foto" accept=".jpg,.jpeg,.png">
                <small>Format JPG/PNG, maksimal 2MB.</small>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <input type="text" value="Laki-laki" readonly>
                <input type="hidden" name="jenis_kelamin" value="Laki-laki">
            </div>

            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}">
            </div>

            <div class="form-group">
                <label>Angkatan</label>

                <input
                    type="text"
                    name="angkatan"
                    value="{{ old('angkatan') }}"
                    maxlength="4"
                    pattern="[0-9]{4}"
                    inputmode="numeric"
                    placeholder="Contoh: 2026"
                    required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat">{{ old('alamat') }}</textarea>
            </div>

            <div class="form-group">
                <label>No HP Wali</label>
                <input type="text" name="no_hp_wali" value="{{ old('no_hp_wali') }}">
            </div>

            <div class="form-group">
                <label>Kelas</label>
                <select name="kelas_id" id="kelas_id_tambah">
                    <option value="">Pilih Kelas</option>
                    @foreach ($kelas as $itemKelas)
                    <option value="{{ $itemKelas->id_kelas }}" {{ old('kelas_id') == $itemKelas->id_kelas ? 'selected' : '' }}>
                        {{ $itemKelas->nama_kelas }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Halaqah</label>
                <select name="halaqah_id" id="halaqah_id_tambah" disabled>
                    <option value="">Pilih kelas terlebih dahulu</option>
                </select>
            </div>

            <div class="form-group">
                <label>Asrama</label>
                <select name="asrama_id" id="asrama_id_tambah" disabled>
                    <option value="">Pilih kelas terlebih dahulu</option>
                </select>
            </div>

            <div class="form-group">
                <label>Muhafizh</label>
                <select name="muhafizh_id" id="muhafizh_id_tambah" disabled>
                    <option value="">Pilih kelas dan halaqah terlebih dahulu</option>
                </select>
                <small>Pilihan muhafizh akan tampil sesuai jenjang kelas dan grade halaqah.</small>
            </div>

            <div class="form-group">
                <label>Musyrif</label>
                <input
                    type="text"
                    id="musyrif_otomatis_tambah"
                    value="Pilih asrama terlebih dahulu"
                    readonly>
            </div>

            <div class="form-group">
                <label>Status Santri</label>
                <select name="status" required>
                    <option value="Aktif" {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Lulus" {{ old('status') == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                    <option value="Pindah" {{ old('status') == 'Pindah' ? 'selected' : '' }}>Pindah</option>
                    <option value="Dikeluarkan" {{ old('status') == 'Dikeluarkan' ? 'selected' : '' }}>Dikeluarkan</option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn">Simpan</button>
                <button type="button" class="btn btn-secondary" onclick="resetTambahSantriModal()">Batal</button>
            </div>
        </form>
    </div>
</div>
@endif

@foreach ($santri as $item)
@php
$mutasiMasuk = $mutasiMasukBySantri->get($item->id_santri) ?? null;
@endphp

<div id="modalDetailSantri{{ $item->id_santri }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Detail Santri</h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeCurrentModal(this)">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <strong>Foto Santri</strong>
                <span>
                    @if ($item->foto)
                    <img
                        src="{{ asset('storage/' . $item->foto) }}"
                        alt="Foto {{ $item->nama_santri }}"
                        style="width:70px;height:70px;border-radius:999px;object-fit:cover;border:1px solid #e5e7eb;">
                    @else
                    Belum ada foto
                    @endif
                </span>
            </div>
            <div class="detail-item">
                <strong>NIS</strong>
                <span>{{ $item->nis }}</span>
            </div>

            <div class="detail-item">
                <strong>Nama Santri</strong>
                <span>{{ $item->nama_santri }}</span>
            </div>

            <div class="detail-item">
                <strong>Jenis Kelamin</strong>
                <span>{{ $item->jenis_kelamin }}</span>
            </div>

            <div class="detail-item">
                <strong>Tanggal Lahir</strong>
                <span>{{ $item->tanggal_lahir ?? '-' }}</span>
            </div>

            <div class="detail-item">
                <strong>Angkatan</strong>
                <span>{{ $item->angkatan ?? '-' }}</span>
            </div>

            <div class="detail-item">
                <strong>Alamat</strong>
                <span>{{ $item->alamat ?? '-' }}</span>
            </div>

            <div class="detail-item">
                <strong>No HP Wali</strong>
                <span>{{ $item->no_hp_wali ?? '-' }}</span>
            </div>

            <div class="detail-item">
                <strong>Kelas</strong>
                <span>{{ $item->kelas->nama_kelas ?? '-' }}</span>
            </div>

            <div class="detail-item">
                <strong>Halaqah</strong>
                <span>{{ $item->halaqah->nama_halaqah ?? '-' }}</span>
            </div>

            <div class="detail-item">
                <strong>Asrama</strong>
                <span>{{ $item->asrama->nama_asrama ?? '-' }}</span>
            </div>

            <div class="detail-item">
                <strong>Grade Halaqah</strong>
                <span>{{ $item->halaqah->grade_halaqah ?? '-' }}</span>
            </div>

            <div class="detail-item">
                <strong>Juz Aktif</strong>
                <span>
                    {{ $item->juz_aktif !== null ? 'Juz ' . $item->juz_aktif : '-' }}
                </span>
            </div>

            <div class="detail-item">
                <strong>Muhafizh</strong>
                <span>{{ $item->muhafizh->nama_muhafizh ?? '-' }}</span>
            </div>

            @if ($mutasiMasuk)
            <div class="detail-item">
                <strong>Status Mutasi</strong>
                <span>
                    Baru Mutasi ke pegangan Anda pada
                    {{ \Carbon\Carbon::parse($mutasiMasuk->tanggal_pindah)->format('d/m/Y') }}
                </span>
            </div>
            @endif

            <div class="detail-item">
                <strong>Musyrif</strong>
                <span>{{ $item->musyrif->nama_musyrif ?? '-' }}</span>
            </div>

            <div class="detail-item">
                <strong>Status</strong>
                <span>{{ $item->status }}</span>
            </div>
        </div>

        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" onclick="closeModal('modalDetailSantri{{ $item->id_santri }}')">
                Tutup
            </button>
        </div>
    </div>
</div>
@endforeach

@if ($role === 'pengasuhan')
@foreach ($santri as $item)
<div id="modalEditSantri{{ $item->id_santri }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h2>Edit Santri</h2>
            <button
                type="button"
                class="modal-close"
                onclick="closeCurrentModal(this)">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form
            action="{{ route('santri.update', $item->id_santri) }}"
            method="POST"
            class="modal-form"
            enctype="multipart/form-data"
            data-validation-title="Perubahan belum lengkap">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>NIS</label>

                <input
                    type="text"
                    value="{{ $item->nis }}"
                    readonly>

                <!-- <small>
                    NIS dibuat otomatis saat registrasi dan tidak dapat diubah.
                </small> -->
            </div>
            <div class="form-group">
                <label>Nama Santri</label>
                <input type="text" name="nama_santri" value="{{ $item->nama_santri }}">
            </div>
            <div class="form-group">
                <label>Foto Santri</label>

                @if ($item->foto)
                <div class="current-photo-preview">
                    <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto {{ $item->nama_santri }}">
                    <span>Foto saat ini</span>
                </div>
                @endif

                <input type="file" name="foto" accept=".jpg,.jpeg,.png">
                <small>Kosongkan jika tidak ingin mengganti foto.</small>
            </div>
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <input type="text" value="Laki-laki" readonly>
                <input type="hidden" name="jenis_kelamin" value="Laki-laki">
            </div>
            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ $item->tanggal_lahir }}">
            </div>
            <div class="form-group">
                <label>Angkatan</label>

                <input
                    type="text"
                    value="{{ $item->angkatan }}"
                    readonly>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat">{{ $item->alamat }}</textarea>
            </div>
            <div class="form-group">
                <label>No HP Wali</label>
                <input type="text" name="no_hp_wali" value="{{ $item->no_hp_wali }}">
            </div>
            <div class="form-group">
                <label>Kelas</label>
                <select
                    name="kelas_id"
                    id="kelas_id_edit_{{ $item->id_santri }}"
                    class="kelas-edit-select"
                    data-santri-id="{{ $item->id_santri }}">

                    <option value="">Pilih Kelas</option>
                    @foreach ($kelas as $itemKelas)
                    <option value="{{ $itemKelas->id_kelas }}" {{ $item->kelas_id == $itemKelas->id_kelas ? 'selected' : '' }}>
                        {{ $itemKelas->nama_kelas }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Halaqah</label>
                <select name="halaqah_id" id="halaqah_id_edit_{{ $item->id_santri }}">
                    <option value="">Pilih Halaqah</option>
                    @foreach ($halaqah->where('kelas_id', $item->kelas_id) as $h)
                    <option value="{{ $h->id_halaqah }}" {{ $item->halaqah_id == $h->id_halaqah ? 'selected' : '' }}>
                        {{ $h->nama_halaqah }} - Grade {{ $h->grade_halaqah }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Asrama</label>
                <select
                    name="asrama_id"
                    id="asrama_id_edit_{{ $item->id_santri }}"
                    class="asrama-edit-select"
                    data-selected="{{ old('asrama_id', $item->asrama_id) }}"
                    disabled>
                    <option value="">Memuat asrama...</option>
                </select>
            </div>
            <div class="form-group">
                <label>Muhafizh</label>
                <select
                    name="muhafizh_id"
                    id="muhafizh_id_edit_{{ $item->id_santri }}"
                    class="muhafizh-edit-select"
                    data-selected="{{ old('muhafizh_id', $item->muhafizh_id) }}"
                    disabled>
                    <option value="">Pilih kelas dan halaqah terlebih dahulu</option>
                </select>
                <small>Pilihan muhafizh akan tampil sesuai jenjang kelas dan grade halaqah.</small>
            </div>
            <div class="form-group">
                <label>Musyrif</label>
                <input
                    type="text"
                    id="musyrif_otomatis_edit_{{ $item->id_santri }}"
                    value="{{ $item->musyrif->nama_musyrif ?? 'Belum ada musyrif untuk asrama ini' }}"
                    readonly>
            </div>
            <div class="form-group">
                <label>Status Santri</label>
                <select name="status" required>
                    <option value="Aktif" {{ old('status', $item->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Lulus" {{ old('status', $item->status) == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                    <option value="Pindah" {{ old('status', $item->status) == 'Pindah' ? 'selected' : '' }}>Pindah</option>
                    <option value="Dikeluarkan" {{ old('status', $item->status) == 'Dikeluarkan' ? 'selected' : '' }}>Dikeluarkan</option>
                </select>
            </div>
            <div class="modal-actions">
                <button type="submit" class="btn">Update</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalEditSantri{{ $item->id_santri }}')">Batal</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endif

@php
$muhafizhOptions = $muhafizh->map(function ($item) {
return [
'id' => $item->id_muhafizh,
'nama' => $item->nama_muhafizh,
'tingkat_kelas' => $item->tingkat_kelas,
'grade_halaqah' => $item->grade_halaqah,
'kelompok_halaqah' => $item->kelompok_halaqah,
'kapasitas_santri' => $item->kapasitas_santri,
'jumlah_santri_aktif' => $item->jumlah_santri_aktif ?? 0,
];
});

$kelasTingkatMap = $kelas->mapWithKeys(function ($item) {
preg_match('/\d+/', $item->nama_kelas, $matches);

return [
(string) $item->id_kelas => $matches[0] ?? $item->nama_kelas,
];
});

$halaqahGradeMap = $halaqah->mapWithKeys(function ($item) {
return [
(string) $item->id_halaqah => $item->grade_halaqah,
];
});

$musyrifAutoMap = $musyrif
->whereNotNull('asrama_id')
->mapWithKeys(function ($item) {
return [
(string) $item->asrama_id => [
'id' => $item->id_musyrif,
'nama' => $item->nama_musyrif,
]
];
});

$kelasKenaikanOptions = $kelas->map(function ($item) {
preg_match('/\d+/', $item->nama_kelas, $matches);

return [
'id' => $item->id_kelas,
'nama' => $item->nama_kelas,
'tingkat' => $matches[0] ?? null,
];
})->values();
@endphp

<div
    id="santriAutoData"
    data-muhafizh='@json($muhafizhOptions)'
    data-kelas-tingkat='@json($kelasTingkatMap)'
    data-halaqah-grade='@json($halaqahGradeMap)'
    data-musyrif='@json($musyrifAutoMap)'
    data-kelas-kenaikan='@json($kelasKenaikanOptions)'>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        /*
        |--------------------------------------------------------------------------
        | DATA OTOMATIS SANTRI
        |--------------------------------------------------------------------------
        */
        const autoDataElement =
            document.getElementById('santriAutoData');

        const muhafizhOptions = autoDataElement ?
            JSON.parse(
                autoDataElement.dataset.muhafizh || '[]'
            ) : [];

        const kelasTingkatMap = autoDataElement ?
            JSON.parse(
                autoDataElement.dataset.kelasTingkat || '{}'
            ) : {};

        const halaqahGradeMap = autoDataElement ?
            JSON.parse(
                autoDataElement.dataset.halaqahGrade || '{}'
            ) : {};

        const musyrifByAsrama = autoDataElement ?
            JSON.parse(
                autoDataElement.dataset.musyrif || '{}'
            ) : {};


        /*
        |--------------------------------------------------------------------------
        | FUNGSI MUHAFIZH
        |--------------------------------------------------------------------------
        */
        function renderMuhafizhOptions(
            kelasId,
            halaqahId,
            targetSelectId,
            selectedMuhafizhId = ''
        ) {
            const targetSelect =
                document.getElementById(targetSelectId);

            if (!targetSelect) {
                return;
            }

            targetSelect.innerHTML = '';

            const defaultOption =
                document.createElement('option');

            if (!kelasId || !halaqahId) {
                defaultOption.value = '';

                defaultOption.textContent =
                    'Pilih kelas dan halaqah terlebih dahulu';

                targetSelect.appendChild(
                    defaultOption
                );

                targetSelect.disabled = true;

                return;
            }

            const tingkatKelas =
                kelasTingkatMap[
                    String(kelasId)
                ];

            const gradeHalaqah =
                halaqahGradeMap[
                    String(halaqahId)
                ];

            const filteredMuhafizh =
                muhafizhOptions.filter(
                    function(item) {
                        return (
                            String(
                                item.tingkat_kelas
                            ) ===
                            String(
                                tingkatKelas
                            ) &&
                            String(
                                item.grade_halaqah
                            ) ===
                            String(
                                gradeHalaqah
                            )
                        );
                    }
                );

            if (
                filteredMuhafizh.length === 0
            ) {
                defaultOption.value = '';

                defaultOption.textContent =
                    'Belum ada muhafizh untuk jenjang dan grade ini';

                targetSelect.appendChild(
                    defaultOption
                );

                targetSelect.disabled = true;

                return;
            }

            defaultOption.value = '';

            defaultOption.textContent =
                'Pilih muhafizh';

            targetSelect.appendChild(
                defaultOption
            );

            filteredMuhafizh.forEach(
                function(item) {
                    const option =
                        document.createElement(
                            'option'
                        );

                    let kapasitasText = '';

                    if (
                        item.kapasitas_santri
                    ) {
                        kapasitasText =
                            ' - ' +
                            item.jumlah_santri_aktif +
                            '/' +
                            item.kapasitas_santri +
                            ' santri';
                    }

                    option.value =
                        item.id;

                    option.textContent =
                        item.nama +
                        ' - ' +
                        item.kelompok_halaqah +
                        kapasitasText;

                    if (
                        String(
                            selectedMuhafizhId
                        ) ===
                        String(item.id)
                    ) {
                        option.selected = true;
                    }

                    targetSelect.appendChild(
                        option
                    );
                }
            );

            targetSelect.disabled = false;
        }


        /*
        |--------------------------------------------------------------------------
        | FUNGSI MUSYRIF
        |--------------------------------------------------------------------------
        */
        function tampilkanMusyrif(
            asramaId,
            targetInputId
        ) {
            const targetInput =
                document.getElementById(
                    targetInputId
                );

            if (!targetInput) {
                return;
            }

            if (!asramaId) {
                targetInput.value =
                    'Pilih asrama terlebih dahulu';

                return;
            }

            if (
                musyrifByAsrama[
                    asramaId
                ]
            ) {
                targetInput.value =
                    musyrifByAsrama[
                        asramaId
                    ].nama;
            } else {
                targetInput.value =
                    'Belum ada musyrif untuk asrama ini';
            }
        }


        /*
        |--------------------------------------------------------------------------
        | FUNGSI LOAD ASRAMA BERDASARKAN KELAS
        |--------------------------------------------------------------------------
        */
        function loadAsramaByKelas(
            kelasId,
            targetSelectId,
            selectedAsramaId = '',
            targetMusyrifInputId = ''
        ) {
            const targetSelect =
                document.getElementById(
                    targetSelectId
                );

            if (!targetSelect) {
                return;
            }

            targetSelect.innerHTML = '';

            if (!kelasId) {
                targetSelect.innerHTML =
                    '<option value="">' +
                    'Pilih kelas terlebih dahulu' +
                    '</option>';

                targetSelect.disabled = true;

                if (
                    targetMusyrifInputId
                ) {
                    tampilkanMusyrif(
                        '',
                        targetMusyrifInputId
                    );
                }

                return;
            }

            targetSelect.disabled = true;

            targetSelect.innerHTML =
                '<option value="">' +
                'Memuat asrama...' +
                '</option>';

            fetch(
                    '{{ url("/get-asrama-by-kelas") }}/' +
                    kelasId
                )
                .then(
                    function(response) {
                        return response.json();
                    }
                )
                .then(function(data) {
                    targetSelect.innerHTML =
                        '';

                    if (
                        data.length === 0
                    ) {
                        targetSelect.innerHTML =
                            '<option value="">' +
                            'Belum ada asrama untuk kelas ini' +
                            '</option>';

                        targetSelect.disabled =
                            true;

                        if (
                            targetMusyrifInputId
                        ) {
                            tampilkanMusyrif(
                                '',
                                targetMusyrifInputId
                            );
                        }

                        return;
                    }

                    const defaultOption =
                        document.createElement(
                            'option'
                        );

                    defaultOption.value = '';

                    defaultOption.textContent =
                        'Pilih Asrama';

                    targetSelect.appendChild(
                        defaultOption
                    );

                    data.forEach(
                        function(item) {
                            const option =
                                document.createElement(
                                    'option'
                                );

                            option.value =
                                item.id_asrama;

                            option.textContent =
                                item.nama_asrama;

                            if (
                                String(
                                    selectedAsramaId
                                ) ===
                                String(
                                    item.id_asrama
                                )
                            ) {
                                option.selected =
                                    true;
                            }

                            targetSelect
                                .appendChild(
                                    option
                                );
                        }
                    );

                    targetSelect.disabled =
                        false;

                    if (
                        targetMusyrifInputId
                    ) {
                        tampilkanMusyrif(
                            targetSelect.value,
                            targetMusyrifInputId
                        );
                    }
                })
                .catch(function() {
                    targetSelect.innerHTML =
                        '<option value="">' +
                        'Gagal memuat asrama' +
                        '</option>';

                    targetSelect.disabled =
                        true;

                    if (
                        targetMusyrifInputId
                    ) {
                        tampilkanMusyrif(
                            '',
                            targetMusyrifInputId
                        );
                    }
                });
        }


        /*
        |--------------------------------------------------------------------------
        | FILTER DATA SANTRI
        |--------------------------------------------------------------------------
        */
        const filterForm =
            document.getElementById(
                'filterSantriForm'
            );

        const asramaFilter =
            document.getElementById(
                'filter_asrama_id'
            );

        const kelasFilter =
            document.getElementById(
                'filter_kelas_id'
            );

        const gradeFilter =
            document.getElementById(
                'filter_grade_halaqah'
            );

        const statusFilter =
            document.getElementById(
                'filter_status'
            );

        [
            asramaFilter,
            kelasFilter,
            gradeFilter,
            statusFilter
        ].forEach(function(filter) {
            if (
                filter &&
                filterForm
            ) {
                filter.addEventListener(
                    'change',
                    function() {
                        filterForm.submit();
                    }
                );
            }
        });


        /*
        |--------------------------------------------------------------------------
        | TAMBAH SANTRI
        |--------------------------------------------------------------------------
        */
        const kelasTambah =
            document.getElementById(
                'kelas_id_tambah'
            );

        const halaqahTambah =
            document.getElementById(
                'halaqah_id_tambah'
            );

        const asramaTambah =
            document.getElementById(
                'asrama_id_tambah'
            );

        if (kelasTambah) {
            kelasTambah.addEventListener(
                'change',
                function() {
                    const kelasId =
                        this.value;

                    loadAsramaByKelas(
                        kelasId,
                        'asrama_id_tambah',
                        '',
                        'musyrif_otomatis_tambah'
                    );

                    if (
                        !halaqahTambah
                    ) {
                        return;
                    }

                    halaqahTambah.disabled =
                        true;

                    if (!kelasId) {
                        halaqahTambah.innerHTML =
                            '<option value="">' +
                            'Pilih kelas terlebih dahulu' +
                            '</option>';

                        return;
                    }

                    halaqahTambah.innerHTML =
                        '<option value="">' +
                        'Memuat halaqah...' +
                        '</option>';

                    fetch(
                            '{{ url("/get-halaqah-by-kelas") }}/' +
                            kelasId
                        )
                        .then(
                            function(response) {
                                return response
                                    .json();
                            }
                        )
                        .then(function(data) {
                            halaqahTambah.innerHTML =
                                '';

                            if (
                                data.length === 0
                            ) {
                                halaqahTambah.innerHTML =
                                    '<option value="">' +
                                    'Halaqah belum tersedia untuk kelas ini' +
                                    '</option>';

                                halaqahTambah.disabled =
                                    true;

                                return;
                            }

                            halaqahTambah.innerHTML =
                                '<option value="">' +
                                'Pilih halaqah/grade' +
                                '</option>';

                            data.forEach(
                                function(item) {
                                    const grade =
                                        item.grade_halaqah ?
                                        item.grade_halaqah :
                                        '-';

                                    const option =
                                        document
                                        .createElement(
                                            'option'
                                        );

                                    option.value =
                                        item.id_halaqah;

                                    option.textContent =
                                        item.nama_halaqah +
                                        ' - Grade ' +
                                        grade;

                                    halaqahTambah
                                        .appendChild(
                                            option
                                        );
                                }
                            );

                            halaqahTambah.disabled =
                                false;

                            renderMuhafizhOptions(
                                kelasId,
                                halaqahTambah.value,
                                'muhafizh_id_tambah'
                            );
                        })
                        .catch(function() {
                            halaqahTambah.innerHTML =
                                '<option value="">' +
                                'Gagal memuat halaqah' +
                                '</option>';

                            halaqahTambah.disabled =
                                true;
                        });
                }
            );
        }

        if (halaqahTambah) {
            halaqahTambah.addEventListener(
                'change',
                function() {
                    renderMuhafizhOptions(
                        kelasTambah ?
                        kelasTambah.value :
                        '',
                        this.value,
                        'muhafizh_id_tambah'
                    );
                }
            );
        }

        if (asramaTambah) {
            asramaTambah.addEventListener(
                'change',
                function() {
                    tampilkanMusyrif(
                        this.value,
                        'musyrif_otomatis_tambah'
                    );
                }
            );
        }


        /*
        |--------------------------------------------------------------------------
        | EDIT SANTRI - PERUBAHAN KELAS
        |--------------------------------------------------------------------------
        */
        document
            .querySelectorAll(
                '.kelas-edit-select'
            )
            .forEach(
                function(kelasSelect) {
                    kelasSelect.addEventListener(
                        'change',
                        function() {
                            const santriId =
                                this.dataset
                                .santriId;

                            const kelasId =
                                this.value;

                            const halaqahSelect =
                                document
                                .getElementById(
                                    'halaqah_id_edit_' +
                                    santriId
                                );

                            loadAsramaByKelas(
                                kelasId,
                                'asrama_id_edit_' +
                                santriId,
                                '',
                                'musyrif_otomatis_edit_' +
                                santriId
                            );

                            renderMuhafizhOptions(
                                kelasId,
                                '',
                                'muhafizh_id_edit_' +
                                santriId
                            );

                            if (
                                !halaqahSelect
                            ) {
                                return;
                            }

                            halaqahSelect.innerHTML =
                                '<option value="">' +
                                'Memuat halaqah...' +
                                '</option>';

                            if (!kelasId) {
                                halaqahSelect.innerHTML =
                                    '<option value="">' +
                                    'Pilih Kelas Terlebih Dahulu' +
                                    '</option>';

                                return;
                            }

                            fetch(
                                    '{{ url("/get-halaqah-by-kelas") }}/' +
                                    kelasId
                                )
                                .then(
                                    function(
                                        response
                                    ) {
                                        return response
                                            .json();
                                    }
                                )
                                .then(
                                    function(data) {
                                        halaqahSelect
                                            .innerHTML =
                                            '<option value="">' +
                                            'Pilih Halaqah' +
                                            '</option>';

                                        if (
                                            data.length ===
                                            0
                                        ) {
                                            halaqahSelect
                                                .innerHTML =
                                                '<option value="">' +
                                                'Halaqah belum tersedia untuk kelas ini' +
                                                '</option>';

                                            return;
                                        }

                                        data.forEach(
                                            function(
                                                item
                                            ) {
                                                const grade =
                                                    item
                                                    .grade_halaqah ?
                                                    item
                                                    .grade_halaqah :
                                                    '-';

                                                const option =
                                                    document
                                                    .createElement(
                                                        'option'
                                                    );

                                                option.value =
                                                    item
                                                    .id_halaqah;

                                                option
                                                    .textContent =
                                                    item
                                                    .nama_halaqah +
                                                    ' - Grade ' +
                                                    grade;

                                                halaqahSelect
                                                    .appendChild(
                                                        option
                                                    );
                                            }
                                        );

                                        renderMuhafizhOptions(
                                            kelasId,
                                            halaqahSelect
                                            .value,
                                            'muhafizh_id_edit_' +
                                            santriId
                                        );
                                    }
                                );
                        }
                    );
                }
            );


        /*
        |--------------------------------------------------------------------------
        | EDIT SANTRI - LOAD ASRAMA
        |--------------------------------------------------------------------------
        */
        document
            .querySelectorAll(
                '.asrama-edit-select'
            )
            .forEach(function(select) {
                const santriId =
                    select.id.replace(
                        'asrama_id_edit_',
                        ''
                    );

                const kelasSelect =
                    document.getElementById(
                        'kelas_id_edit_' +
                        santriId
                    );

                const selectedAsramaId =
                    select.dataset.selected ||
                    '';

                loadAsramaByKelas(
                    kelasSelect ?
                    kelasSelect.value :
                    '',
                    select.id,
                    selectedAsramaId,
                    'musyrif_otomatis_edit_' +
                    santriId
                );
            });


        document
            .querySelectorAll(
                '.asrama-edit-select'
            )
            .forEach(function(select) {
                select.addEventListener(
                    'change',
                    function() {
                        const santriId =
                            this.id.replace(
                                'asrama_id_edit_',
                                ''
                            );

                        tampilkanMusyrif(
                            this.value,
                            'musyrif_otomatis_edit_' +
                            santriId
                        );
                    }
                );
            });


        /*
        |--------------------------------------------------------------------------
        | EDIT SANTRI - PERUBAHAN HALAQAH
        |--------------------------------------------------------------------------
        */
        document
            .querySelectorAll(
                '[id^="halaqah_id_edit_"]'
            )
            .forEach(
                function(halaqahSelect) {
                    halaqahSelect
                        .addEventListener(
                            'change',
                            function() {
                                const santriId =
                                    this.id.replace(
                                        'halaqah_id_edit_',
                                        ''
                                    );

                                const kelasSelect =
                                    document
                                    .getElementById(
                                        'kelas_id_edit_' +
                                        santriId
                                    );

                                renderMuhafizhOptions(
                                    kelasSelect ?
                                    kelasSelect
                                    .value :
                                    '',
                                    this.value,
                                    'muhafizh_id_edit_' +
                                    santriId
                                );
                            }
                        );
                }
            );


        /*
        |--------------------------------------------------------------------------
        | EDIT SANTRI - LOAD MUHAFIZH
        |--------------------------------------------------------------------------
        */
        document
            .querySelectorAll(
                '.muhafizh-edit-select'
            )
            .forEach(function(select) {
                const santriId =
                    select.id.replace(
                        'muhafizh_id_edit_',
                        ''
                    );

                const kelasSelect =
                    document.getElementById(
                        'kelas_id_edit_' +
                        santriId
                    );

                const halaqahSelect =
                    document.getElementById(
                        'halaqah_id_edit_' +
                        santriId
                    );

                const selectedMuhafizhId =
                    select.dataset.selected ||
                    '';

                renderMuhafizhOptions(
                    kelasSelect ?
                    kelasSelect.value :
                    '',
                    halaqahSelect ?
                    halaqahSelect.value :
                    '',
                    select.id,
                    selectedMuhafizhId
                );
            });


        /*
        |--------------------------------------------------------------------------
        | ACTION DROPDOWN
        |--------------------------------------------------------------------------
        */
        document
            .querySelectorAll(
                '.btn-toggle-action'
            )
            .forEach(function(button) {
                button.addEventListener(
                    'click',
                    function(event) {
                        event.stopPropagation();

                        const menuId =
                            this.dataset.menuId;

                        toggleActionMenu(
                            menuId
                        );
                    }
                );
            });


        document
            .querySelectorAll(
                '.action-menu button, .action-menu a'
            )
            .forEach(function(item) {
                item.addEventListener(
                    'click',
                    function() {
                        document
                            .querySelectorAll(
                                '.action-menu.show'
                            )
                            .forEach(
                                function(menu) {
                                    menu.classList
                                        .remove(
                                            'show'
                                        );

                                    menu.classList
                                        .remove(
                                            'dropup'
                                        );
                                }
                            );
                    }
                );
            });


        document.addEventListener(
            'click',
            function(event) {
                if (
                    !event.target.closest(
                        '.action-dropdown'
                    )
                ) {
                    document
                        .querySelectorAll(
                            '.action-menu.show'
                        )
                        .forEach(
                            function(menu) {
                                menu.classList
                                    .remove(
                                        'show'
                                    );

                                menu.classList
                                    .remove(
                                        'dropup'
                                    );
                            }
                        );
                }
            }
        );
    });


    /*
    |--------------------------------------------------------------------------
    | ACTION MENU
    |--------------------------------------------------------------------------
    */
    function toggleActionMenu(menuId) {
        document
            .querySelectorAll(
                '.action-menu.show'
            )
            .forEach(function(menu) {
                if (
                    menu.id !== menuId
                ) {
                    menu.classList.remove(
                        'show'
                    );

                    menu.classList.remove(
                        'dropup'
                    );
                }
            });

        const menu =
            document.getElementById(
                menuId
            );

        if (!menu) {
            return;
        }

        menu.classList.remove(
            'dropup'
        );

        const willOpen = !menu.classList.contains(
            'show'
        );

        menu.classList.toggle(
            'show'
        );

        if (willOpen) {
            const menuRect =
                menu.getBoundingClientRect();

            const spaceBelow =
                window.innerHeight -
                menuRect.top;

            if (
                spaceBelow <
                menuRect.height + 20
            ) {
                menu.classList.add(
                    'dropup'
                );
            }
        }
    }


    /*
    |--------------------------------------------------------------------------
    | RESET MODAL TAMBAH SANTRI
    |--------------------------------------------------------------------------
    */
    function resetTambahSantriModal() {
        const form =
            document.getElementById(
                'formTambahSantri'
            );

        if (form) {
            form.reset();
        }

        const halaqahTambah =
            document.getElementById(
                'halaqah_id_tambah'
            );

        const asramaTambah =
            document.getElementById(
                'asrama_id_tambah'
            );

        const muhafizhTambah =
            document.getElementById(
                'muhafizh_id_tambah'
            );

        const musyrifOtomatis =
            document.getElementById(
                'musyrif_otomatis_tambah'
            );

        if (halaqahTambah) {
            halaqahTambah.innerHTML =
                '<option value="">' +
                'Pilih kelas terlebih dahulu' +
                '</option>';

            halaqahTambah.disabled = true;
        }

        if (asramaTambah) {
            asramaTambah.innerHTML =
                '<option value="">' +
                'Pilih kelas terlebih dahulu' +
                '</option>';

            asramaTambah.disabled = true;
        }

        if (muhafizhTambah) {
            muhafizhTambah.innerHTML =
                '<option value="">' +
                'Pilih kelas dan halaqah terlebih dahulu' +
                '</option>';

            muhafizhTambah.disabled =
                true;
        }

        if (musyrifOtomatis) {
            musyrifOtomatis.value =
                'Pilih asrama terlebih dahulu';
        }

        closeModal(
            'modalTambahSantri'
        );
    }

    function prosesKenaikanKelas() {
        const form =
            document.getElementById(
                'formKenaikanKelas'
            );

        const tombol =
            document.getElementById(
                'btnKonfirmasiKenaikan'
            );

        if (!form) {
            return;
        }

        if (tombol) {
            tombol.disabled = true;

            tombol.innerHTML =
                '<i class="bi bi-hourglass-split"></i> Memproses...';
        }

        form.submit();
    }
</script>
@endpush