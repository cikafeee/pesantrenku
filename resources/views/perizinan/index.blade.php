@extends('layouts.app')

@section('title', 'Perizinan Santri')

@section('content')
@php
$role = strtolower(Auth::user()->role ?? '');

$roleLabels = [
'pengasuhan' => 'Bag. Pengasuhan',
'kepala' => 'Kepala Kepesantrenan',
'musyrif' => 'Musyrif',
'muhafizh' => 'Muhafizh',
'waka_tahfizh' => 'Waka Tahfizh',
'ketua_rayon' => 'Ketua Rayon',
];
@endphp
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

    .page-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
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
        width: 210px;
        max-width: 210px;
        height: 38px;
        padding: 7px 10px;
        font-size: 14px;
    }

    .badge-izin {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .badge-diajukan {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .badge-divalidasi {
        background: #eef2ff;
        color: #4338ca;
        border: 1px solid #c7d2fe;
    }

    .badge-disetujui {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .badge-aktif {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }

    .badge-selesai {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }

    .badge-ditolak {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .badge-kembali {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .badge-belum-kembali {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .badge-tepat-waktu {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .badge-terlambat {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .kembali-info {
        display: block;
        margin-top: 3px;
        font-size: 12px;
        color: #6b7280;
    }

    .table-perizinan th,
    .table-perizinan td {
        font-size: 13px;
        vertical-align: middle;
    }

    .table-perizinan .text-center {
        text-align: center;
    }

    .table-perizinan .text-left {
        text-align: left;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 12px;
        margin-bottom: 18px;
    }

    .summary-card {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        padding: 12px 14px;
    }

    .summary-card strong {
        display: block;
        color: #1F6F5F;
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 6px;
    }

    .summary-card span {
        color: #111827;
        font-size: 20px;
        font-weight: 600;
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

    .izin-date-range {
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        white-space: nowrap;
    }

    .izin-duration {
        display: block;
        margin-top: 3px;
        color: #6b7280;
        font-size: 12px;
    }

    .readonly-field {
        min-height: 40px;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        background: #f9fafb;
        color: #374151;
        font-size: 14px;
        display: flex;
        align-items: center;
    }

    .alert {
        padding: 12px 14px;
        border-radius: 8px;
        margin-bottom: 16px;
        font-size: 14px;
    }

    .alert-success {
        background: #ecfdf5;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .alert-danger {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .badge-klasifikasi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .badge-jarak-dekat {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .badge-jarak-jauh {
        background: #f3e8ff;
        color: #6b21a8;
        border: 1px solid #d8b4fe;
    }

    .badge-klasifikasi-default {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }

    .modal-actions .btn-primary {
        background: #1F6F5F;
        color: #ffffff;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
    }

    .modal-actions .btn-primary:hover {
        background: rgb(12, 107, 88);
    }

    .modal-actions .btn-secondary {
        background: #6b7280;
        color: #ffffff;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
    }

    .modal-actions .btn-secondary:hover {
        background: #4b5563;
    }

    .btn-danger {
        background: #dc2626 !important;
        color: #ffffff !important;
        border: 1px solid #dc2626 !important;
    }

    .btn-danger:hover {
        background: #b91c1c !important;
        border-color: #b91c1c !important;
    }

    .modal-tolak-perizinan label {
        font-weight: 700;
        color: #374151;
    }

    /* TABLE PERIZINAN SCROLL */
    .perizinan-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #ffffff;
    }

    .perizinan-table-wrapper::-webkit-scrollbar {
        height: 8px;
    }

    .perizinan-table-wrapper::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 999px;
    }

    .perizinan-table-wrapper::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }

    .perizinan-table-wrapper::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .table-perizinan {
        width: 100%;
        min-width: 1350px;
        table-layout: fixed;
        border-collapse: collapse;
        font-size: 13px;
    }

    .table-perizinan th,
    .table-perizinan td {
        border: 1px solid #e5e7eb;
        padding: 10px 12px;
        vertical-align: middle;
    }

    .table-perizinan th {
        background: #f3f4f6;
        color: #111827;
        font-weight: 700;
        white-space: nowrap;
    }

    .table-perizinan .col-no {
        width: 50px;
        text-align: center;
    }

    .table-perizinan .col-nis {
        width: 95px;
        text-align: center;
    }

    .table-perizinan .col-santri {
        width: 180px;
        text-align: left;
    }

    .table-perizinan .col-kelas {
        width: 75px;
        text-align: center;
    }

    .table-perizinan .col-asrama {
        width: 100px;
        text-align: center;
    }

    .table-perizinan .col-durasi {
        width: 210px;
        text-align: left;
    }

    .table-perizinan .col-klasifikasi {
        width: 130px;
        text-align: center;
    }

    .table-perizinan .col-status {
        width: 150px;
        text-align: center;
    }

    .table-perizinan .col-status .badge-izin {
        max-width: 100%;
        padding: 5px 8px;
        font-size: 12px;
        white-space: nowrap;
    }

    .table-perizinan .col-kepulangan {
        width: 150px;
        text-align: center;
    }

    .table-perizinan .col-diproses {
        width: 150px;
        text-align: center;
    }

    .table-perizinan .col-aksi {
        width: 70px;
        text-align: center;
    }

    .perizinan-santri-name {
        display: block;
        font-weight: 700;
        color: #111827;
        line-height: 1.25;
    }

    .table-perizinan .action-dropdown {
        display: inline-flex;
        justify-content: center;
        align-items: center;
    }

    .table-perizinan .btn-action-menu {
        margin: 0 auto;
    }

    .izin-date-range {
        white-space: nowrap;
    }

    .process-user-name {
        display: block;
        font-weight: 700;
        color: #111827;
        line-height: 1.25;
    }

    .process-user-role {
        display: block;
        margin-top: 3px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.2;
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
</style>

@if ($errors->any() && old('form_type') != 'tambah_perizinan')
<div class="alert alert-danger">
    <strong>Terjadi kesalahan:</strong>
    <ul style="margin: 8px 0 0 18px;">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="page-header-action">
    <div class="page-title-block">
        <h1>Perizinan Santri</h1>

        <div class="periode-panel">
            <span class="periode-label">Periode Aktif</span>
            <span class="periode-dot"></span>
            <strong>Semester {{ $periodeDipilih->semester ?? '-' }}</strong>
            <span class="periode-dot"></span>
            <small>Tahun Pelajaran {{ $periodeDipilih->tahun_pelajaran ?? '-' }}</small>
        </div>
    </div>

    @if (auth()->user()->role === 'musyrif')
    <button type="button" class="btn" onclick="openModal('modalTambahPerizinan')">
        Tambah Perizinan
    </button>
    @endif
</div>

@if ($statusIzin)
<div class="filter-active-info">
    <div>
        <strong>Filter Status Izin Aktif</strong>
        <span>Halaman ini sedang menampilkan perizinan dengan status {{ $statusIzin }}.</span>
    </div>

    <a href="{{ route('perizinan.index') }}" class="btn btn-secondary btn-sm">
        Tampilkan Semua Perizinan
    </a>
</div>
@endif

@if ($role === 'ketua_rayon')
<div style="background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; padding:10px 12px; border-radius:8px; margin-bottom:14px;">
    Catatan: perizinan yang diajukan dapat diterima atau ditolak sebelum diproses oleh Bagian Pengasuhan.
</div>
@endif

<form action="{{ route('perizinan.index') }}" method="GET" id="filterPerizinanForm" class="filter-row">
    <input
        type="text"
        name="keyword"
        value="{{ $keyword }}"
        placeholder="Cari NIS / Nama">

    <select name="kelas_id" id="filter_kelas_id">
        <option value="">Semua Kelas</option>
        @foreach ($kelas as $k)
        <option value="{{ $k->id_kelas }}" {{ $kelasId == $k->id_kelas ? 'selected' : '' }}>
            {{ $k->nama_kelas }}
        </option>
        @endforeach
    </select>

    <select name="status_izin" id="filter_status_izin">
        <option value="">Semua Status</option>
        @foreach (['Diajukan', 'Divalidasi Ketua Rayon', 'Disetujui', 'Ditolak', 'Selesai'] as $status)
        <option value="{{ $status }}" {{ $statusIzin == $status ? 'selected' : '' }}>
            {{ $status === 'Divalidasi Ketua Rayon' ? 'Diterima' : $status }}
        </option>
        @endforeach
    </select>

    <!-- <button type="submit" class="btn">Filter</button> -->

    @if ($keyword || $kelasId || $jenisIzin || $statusIzin)
    <a href="{{ route('perizinan.index') }}" class="btn btn-secondary">Reset</a>
    @endif
</form>

<div class="perizinan-table-wrapper">
    <table class="table-perizinan">
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-nis">NIS</th>
                <th class="col-santri">Nama Santri</th>
                <th class="col-kelas">Kelas</th>
                <th class="col-asrama">Asrama</th>
                <th class="col-durasi">Durasi Izin</th>
                <th class="col-klasifikasi">Klasifikasi</th>
                <th class="col-status">Status</th>
                <th class="col-kepulangan">Kepulangan</th>
                <th class="col-diproses">Diproses Oleh</th>
                <th class="col-aksi">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($perizinan as $item)
            @php
            $statusTampil = $item->status_izin;

            if (
            $item->tanggal_selesai &&
            $item->status_izin === 'Disetujui' &&
            $item->tanggal_selesai < date('Y-m-d')
                ) {
                $statusTampil='Selesai' ;
                }

                $statusLabel=$statusTampil;

                if ($statusLabel==='Divalidasi Ketua Rayon' ) {
                $statusLabel='Diterima' ;
                }

                if ($statusLabel==='Divalidasi Pengasuhan' ) {
                $statusLabel='Divalidasi' ;
                }

                $badgeClass=match ($statusTampil) { 'Diajukan'=> 'badge-diajukan',
                'Divalidasi Ketua Rayon' => 'badge-divalidasi',
                'Disetujui' => 'badge-disetujui',
                'Ditolak' => 'badge-ditolak',
                'Selesai' => 'badge-selesai',
                default => 'badge-diajukan',
                };
                @endphp

                <tr>
                    <td class="col-no">{{ $loop->iteration }}</td>

                    <td class="col-nis">
                        {{ isset($item->santri) ? str_pad($item->santri->nis, 7, '0', STR_PAD_LEFT) : '-' }}
                    </td>

                    <td class="col-santri">
                        <span class="perizinan-santri-name">
                            {{ $item->santri->nama_santri ?? '-' }}
                        </span>
                    </td>

                    <td class="col-kelas">
                        {{ $item->santri->kelas->nama_kelas ?? '-' }}
                    </td>

                    <td class="col-asrama">
                        @if ($item->santri && $item->santri->asrama)
                        {{ $item->santri->asrama->nama_asrama }}
                        @if ($item->santri->asrama->kelas)
                        - {{ $item->santri->asrama->kelas->nama_kelas }}
                        @endif
                        @else
                        -
                        @endif
                    </td>

                    @php
                    $tanggalMulai = \Carbon\Carbon::parse($item->tanggal_mulai);
                    $tanggalSelesai = $item->tanggal_selesai
                    ? \Carbon\Carbon::parse($item->tanggal_selesai)
                    : $tanggalMulai;

                    $durasiIzin = $tanggalMulai->diffInDays($tanggalSelesai) + 1;
                    @endphp

                    <td class="col-durasi">
                        <div class="izin-date-range">
                            {{ $tanggalMulai->format('d/m/Y') }}
                            s/d
                            {{ $tanggalSelesai->format('d/m/Y') }}
                        </div>

                        <small class="izin-duration">
                            {{ $durasiIzin }} hari
                        </small>
                    </td>
                    <td class="col-klasifikasi">
                        @if ($item->klasifikasi_izin === 'Jarak Dekat')
                        <span class="badge-klasifikasi badge-jarak-dekat">Jarak Dekat</span>
                        @elseif ($item->klasifikasi_izin === 'Jarak Jauh')
                        <span class="badge-klasifikasi badge-jarak-jauh">Jarak Jauh</span>
                        @else
                        <span class="badge-klasifikasi badge-klasifikasi-default">-</span>
                        @endif
                    </td>
                    <td class="col-status">
                        <span class="badge-izin {{ $badgeClass }}">
                            {{ $statusLabel }}
                        </span>
                    </td>
                    <td class="col-kepulangan">
                        @if ($item->status_izin === 'Selesai')
                        @if ($item->status_kembali === 'Terlambat')
                        <span class="badge-kembali badge-terlambat">Terlambat</span>
                        <span class="kembali-info">
                            {{ $item->hari_terlambat }} hari
                        </span>
                        @elseif ($item->status_kembali === 'Tepat Waktu')
                        <span class="badge-kembali badge-tepat-waktu">Tepat Waktu</span>
                        <span class="kembali-info">
                            {{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') : '-' }}
                        </span>
                        @else
                        <span class="badge-kembali badge-belum-kembali">Belum Dicek</span>
                        @endif
                        @elseif ($item->status_izin === 'Disetujui')
                        <span class="badge-kembali badge-belum-kembali">Belum Kembali</span>
                        @else
                        -
                        @endif
                    </td>
                    @php
                    $processorUser = null;
                    $processorFallback = '-';

                    if ($item->status_izin === 'Diajukan') {
                    $processorUser = $item->pengaju;
                    $processorFallback = $item->diajukan_oleh ?? 'Musyrif';
                    }

                    if ($item->status_izin === 'Divalidasi Ketua Rayon') {
                    $processorUser = $item->validatorKetuaRayon;
                    $processorFallback = $item->divalidasi_oleh_ketua_rayon ?? 'Ketua Rayon';
                    }

                    if ($item->status_izin === 'Disetujui') {
                    $processorUser = $item->penyetujuPengasuhan;
                    $processorFallback = $item->disetujui_oleh_pengasuhan ?? $item->disetujui_oleh ?? 'Bagian Pengasuhan';
                    }

                    if ($item->status_izin === 'Ditolak') {
                    $processorUser = $item->penolak;
                    $processorFallback = $item->disetujui_oleh ?? $item->divalidasi_oleh_ketua_rayon ?? $item->disetujui_oleh_pengasuhan ?? '-';
                    }

                    if ($item->status_izin === 'Selesai') {
                    $processorUser = $item->penyelesai;
                    $processorFallback = $item->diselesaikan_oleh ?? $item->disetujui_oleh_pengasuhan ?? $item->disetujui_oleh ?? '-';
                    }
                    @endphp

                    <td class="col-diproses">
                        @if ($processorUser)
                        <span class="process-user-name">{{ $processorUser->name }}</span>
                        <span class="process-user-role">
                            {{ $roleLabels[$processorUser->role] ?? ucfirst(str_replace('_', ' ', $processorUser->role)) }}
                        </span>
                        @else
                        <span class="process-user-name">{{ $processorFallback }}</span>
                        @endif
                    </td>

                    <td class="col-aksi">
                        <div class="action-dropdown">
                            <button
                                type="button"
                                class="btn-action-menu"
                                onclick="toggleActionMenu('menuPerizinan{{ $item->id_perizinan }}')">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>

                            <div id="menuPerizinan{{ $item->id_perizinan }}" class="action-menu">

                                {{-- DETAIL: semua role boleh lihat --}}
                                <button type="button" onclick="openModal('modalDetailPerizinan{{ $item->id_perizinan }}')">
                                    <i class="bi bi-eye"></i>
                                    Detail
                                </button>

                                {{-- MUSYRIF: Edit dan Hapus hanya saat status masih Diajukan --}}
                                @if ($role === 'musyrif' && $item->status_izin === 'Diajukan')
                                <button type="button" onclick="openModal('modalEditPerizinan{{ $item->id_perizinan }}')">
                                    <i class="bi bi-pencil-square"></i>
                                    Edit
                                </button>

                                <button
                                    type="button"
                                    class="text-danger"
                                    onclick="openModal('modalHapusPerizinan{{ $item->id_perizinan }}')">
                                    <i class="bi bi-trash"></i>
                                    Hapus
                                </button>
                                @endif

                                {{-- MUSYRIF: Tandai selesai jika sudah disetujui --}}
                                @if ($role === 'musyrif' && $item->status_izin === 'Disetujui')
                                <button
                                    type="button"
                                    onclick="openModal('modalSelesaiPerizinan{{ $item->id_perizinan }}')">
                                    <i class="bi bi-check-circle"></i>
                                    Tandai Selesai
                                </button>
                                @endif

                                {{-- KETUA RAYON: Validasi saat status Diajukan --}}
                                {{-- KETUA RAYON: Validasi / Tolak saat status Diajukan --}}
                                @if ($role === 'ketua_rayon' && $item->status_izin === 'Diajukan')
                                <button
                                    type="button"
                                    onclick="openModal('modalValidasiPerizinan{{ $item->id_perizinan }}')">
                                    <i class="bi bi-check2-circle"></i>
                                    Terima
                                </button>

                                <button
                                    type="button"
                                    class="text-danger"
                                    onclick="openModal('modalTolakPerizinan{{ $item->id_perizinan }}')">
                                    <i class="bi bi-x-circle"></i>
                                    Tolak
                                </button>
                                @endif

                                {{-- PENGASUHAN: Setujui / Tolak setelah divalidasi Ketua Rayon --}}
                                @if ($role === 'pengasuhan' && $item->status_izin === 'Divalidasi Ketua Rayon')
                                <button
                                    type="button"
                                    onclick="openModal('modalSetujuiPerizinan{{ $item->id_perizinan }}')">
                                    <i class="bi bi-check2-circle"></i>
                                    Setujui
                                </button>

                                <button
                                    type="button"
                                    class="text-danger"
                                    onclick="openModal('modalTolakPerizinan{{ $item->id_perizinan }}')">
                                    <i class="bi bi-x-circle"></i>
                                    Tolak
                                </button>
                                @endif
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="text-center" style="padding:18px;">
                        @if ($statusIzin)
                        Tidak ada data perizinan dengan status {{ $statusIzin }}.
                        @else
                        Belum ada data perizinan.
                        @endif
                    </td>
                </tr>
                @endforelse
        </tbody>
    </table>
</div>

@foreach ($perizinan as $item)
@php
$role = strtolower(auth()->user()->role ?? '');

$bolehAksiPerizinan = false;

if ($role === 'musyrif' && $item->status_izin === 'Disetujui') {
$bolehAksiPerizinan = true;
}

if ($role === 'ketua_rayon' && $item->status_izin === 'Diajukan') {
$bolehAksiPerizinan = true;
}

if ($role === 'pengasuhan' && $item->status_izin === 'Divalidasi Ketua Rayon') {
$bolehAksiPerizinan = true;
}
@endphp
<div id="modalDetailPerizinan{{ $item->id_perizinan }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Detail Perizinan</h2>
            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalDetailPerizinan{{ $item->id_perizinan }}')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <strong>Nama Santri</strong>
                <span>{{ $item->santri->nama_santri ?? '-' }}</span>
            </div>
            <div class="detail-item">
                <strong>NIS</strong>
                <span>{{ isset($item->santri) ? str_pad($item->santri->nis, 7, '0', STR_PAD_LEFT) : '-' }}</span>
            </div>
            <div class="detail-item">
                <strong>Kelas</strong>
                <span>{{ $item->santri->kelas->nama_kelas ?? '-' }}</span>
            </div>
            <div class="detail-item">
                <strong>Asrama</strong>
                <span>
                    @if ($item->santri && $item->santri->asrama)
                    {{ $item->santri->asrama->nama_asrama }}
                    @if ($item->santri->asrama->kelas)
                    - {{ $item->santri->asrama->kelas->nama_kelas }}
                    @endif
                    @else
                    -
                    @endif
                </span>
            </div>
            <div class="detail-item">
                <strong>Jenis Izin</strong>
                <span>{{ $item->jenis_izin }}</span>
            </div>
            <div class="detail-item">
                <strong>Tanggal Mulai</strong>
                <span>{{ $item->tanggal_mulai }}</span>
            </div>
            <div class="detail-item">
                <strong>Tanggal Selesai</strong>
                <span>{{ $item->tanggal_selesai ?? '-' }}</span>
            </div>

            @php
            $tanggalMulaiDetail = \Carbon\Carbon::parse($item->tanggal_mulai);
            $tanggalSelesaiDetail = $item->tanggal_selesai
            ? \Carbon\Carbon::parse($item->tanggal_selesai)
            : $tanggalMulaiDetail;

            $durasiDetail = $tanggalMulaiDetail->diffInDays($tanggalSelesaiDetail) + 1;
            @endphp

            <div class="detail-item">
                <strong>Durasi Izin</strong>
                <span>{{ $durasiDetail }} hari</span>
            </div>
            <div class="detail-item">
                <strong>Tanggal Kembali</strong>
                <span>
                    {{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') : '-' }}
                </span>
            </div>

            <div class="detail-item">
                <strong>Status Kepulangan</strong>
                <span>
                    @if ($item->status_kembali === 'Terlambat')
                    Terlambat {{ $item->hari_terlambat }} hari
                    @elseif ($item->status_kembali === 'Tepat Waktu')
                    Tepat Waktu
                    @else
                    -
                    @endif
                </span>
            </div>
            <div class="detail-item">
                <strong>Status Izin</strong>
                <span>{{ $item->status_izin }}</span>
            </div>
            @if ($item->status_izin === 'Ditolak')
            <div class="detail-item">
                <strong>Alasan Penolakan</strong>
                <span>{{ $item->alasan_penolakan ?? '-' }}</span>
            </div>
            @endif
            <div class="detail-item">
                <strong>Diajukan Oleh</strong>
                <span>
                    @if ($item->pengaju)
                    {{ $item->pengaju->name }}
                    <small style="display:block; color:#64748b; margin-top:3px;">
                        {{ $roleLabels[$item->pengaju->role] ?? ucfirst(str_replace('_', ' ', $item->pengaju->role)) }}
                    </small>
                    @else
                    {{ $item->diajukan_oleh ?? '-' }}
                    @endif
                </span>
            </div>

            @if ($item->pengubah)
            <div class="detail-item">
                <strong>Terakhir Diubah Oleh</strong>
                <span>
                    {{ $item->pengubah->name }}
                    <small style="display:block; color:#64748b; margin-top:3px;">
                        {{ $roleLabels[$item->pengubah->role] ?? ucfirst(str_replace('_', ' ', $item->pengubah->role)) }}
                    </small>
                </span>
            </div>
            @endif

            @if ($item->validatorKetuaRayon || $item->divalidasi_oleh_ketua_rayon)
            <div class="detail-item">
                <strong>Divalidasi Ketua Rayon</strong>
                <span>
                    @if ($item->validatorKetuaRayon)
                    {{ $item->validatorKetuaRayon->name }}
                    <small style="display:block; color:#64748b; margin-top:3px;">
                        {{ $roleLabels[$item->validatorKetuaRayon->role] ?? ucfirst(str_replace('_', ' ', $item->validatorKetuaRayon->role)) }}
                    </small>
                    @else
                    {{ $item->divalidasi_oleh_ketua_rayon ?? '-' }}
                    @endif
                </span>
            </div>
            @endif

            @if ($item->penyetujuPengasuhan || $item->disetujui_oleh_pengasuhan)
            <div class="detail-item">
                <strong>Disetujui Pengasuhan</strong>
                <span>
                    @if ($item->penyetujuPengasuhan)
                    {{ $item->penyetujuPengasuhan->name }}
                    <small style="display:block; color:#64748b; margin-top:3px;">
                        {{ $roleLabels[$item->penyetujuPengasuhan->role] ?? ucfirst(str_replace('_', ' ', $item->penyetujuPengasuhan->role)) }}
                    </small>
                    @else
                    {{ $item->disetujui_oleh_pengasuhan ?? '-' }}
                    @endif
                </span>
            </div>
            @endif

            @if ($item->penolak || $item->ditolak_by)
            <div class="detail-item">
                <strong>Ditolak Oleh</strong>
                <span>
                    @if ($item->penolak)
                    {{ $item->penolak->name }}
                    <small style="display:block; color:#64748b; margin-top:3px;">
                        {{ $roleLabels[$item->penolak->role] ?? ucfirst(str_replace('_', ' ', $item->penolak->role)) }}
                    </small>
                    @else
                    {{ $item->disetujui_oleh ?? '-' }}
                    @endif
                </span>
            </div>
            @endif

            @if ($item->penyelesai || $item->diselesaikan_oleh)
            <div class="detail-item">
                <strong>Diselesaikan Oleh</strong>
                <span>
                    @if ($item->penyelesai)
                    {{ $item->penyelesai->name }}
                    <small style="display:block; color:#64748b; margin-top:3px;">
                        {{ $roleLabels[$item->penyelesai->role] ?? ucfirst(str_replace('_', ' ', $item->penyelesai->role)) }}
                    </small>
                    @else
                    {{ $item->diselesaikan_oleh ?? '-' }}
                    @endif
                </span>
            </div>
            @endif
        </div>
        <div class="detail-item" style="margin-top: 12px;">
            <strong>Catatan</strong>
            <span>{{ $item->catatan ?? '-' }}</span>
        </div>
        @if ($item->status_izin === 'Selesai')
        <div class="detail-item" style="margin-top: 12px;">
            <strong>Catatan Kepulangan</strong>
            <span>{{ $item->catatan_kembali ?? '-' }}</span>
        </div>
        @endif
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" onclick="closeModal('modalDetailPerizinan{{ $item->id_perizinan }}')">
                Tutup
            </button>
        </div>
    </div>
</div>
<div id="modalSelesaiPerizinan{{ $item->id_perizinan }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Selesaikan Perizinan</h2>
            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalSelesaiPerizinan{{ $item->id_perizinan }}')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form
            action="{{ route('perizinan.selesai', $item->id_perizinan) }}"
            method="POST"
            class="modal-form"
            data-validation-title="Data kepulangan belum lengkap">
            @csrf
            @method('PATCH')

            <div class="detail-item" style="margin-bottom: 16px;">
                <strong>Santri</strong>
                <span>
                    {{ $item->santri->nama_santri ?? '-' }}
                    |
                    {{ isset($item->santri) ? str_pad($item->santri->nis, 7, '0', STR_PAD_LEFT) : '-' }}
                </span>
            </div>

            <div class="detail-item" style="margin-bottom: 16px;">
                <strong>Batas Izin</strong>
                <span>
                    {{ $item->tanggal_mulai ? \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y') : '-' }}
                    s/d
                    {{ $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d/m/Y') : \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y') }}
                </span>
            </div>

            <div class="form-group">
                <label>Tanggal Kembali Santri</label>
                <input
                    type="date"
                    name="tanggal_kembali"
                    value="{{ old('tanggal_kembali', date('Y-m-d')) }}"
                    required>
            </div>

            <div class="form-group">
                <label>Catatan Kepulangan</label>
                <textarea
                    name="catatan_kembali"
                    rows="3">{{ old('catatan_kembali') }}</textarea>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalSelesaiPerizinan{{ $item->id_perizinan }}')">
                    Batal
                </button>

                <button type="submit" class="btn">
                    Simpan Kepulangan
                </button>
            </div>
        </form>
    </div>
</div>
@endforeach

@foreach ($perizinan as $item)
<div id="modalEditPerizinan{{ $item->id_perizinan }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Edit Data Perizinan</h2>
            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalEditPerizinan{{ $item->id_perizinan }}')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form
            action="{{ route('perizinan.update', $item->id_perizinan) }}"
            method="POST"
            class="modal-form"
            data-validation-title="Perubahan belum lengkap">
            @csrf
            @method('PUT')

            <input type="hidden" name="form_type" value="edit_perizinan">
            <input type="hidden" name="id_perizinan" value="{{ $item->id_perizinan }}">

            <input type="hidden" name="keyword_filter" value="{{ $keyword }}">
            <input type="hidden" name="kelas_id_filter" value="{{ $kelasId }}">
            <input type="hidden" name="status_izin_filter" value="{{ $statusIzin }}">

            @if ($errors->any() && old('form_type') == 'edit_perizinan' && old('id_perizinan') == $item->id_perizinan)
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="form-group">
                <label>Santri</label>
                <select name="santri_id" required>
                    <option value="">Pilih Santri</option>
                    @foreach ($santri as $s)
                    <option value="{{ $s->id_santri }}" {{ $item->santri_id == $s->id_santri ? 'selected' : '' }}>
                        {{ $s->nama_santri }} - {{ str_pad($s->nis, 7, '0', STR_PAD_LEFT) }} - {{ $s->kelas->nama_kelas ?? '-' }} - {{ $s->asrama->nama_asrama ?? '-' }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jenis Izin</label>
                <input
                    type="text"
                    name="jenis_izin"
                    value="{{ old('jenis_izin', $item->jenis_izin) }}"
                    required>
            </div>

            <div class="form-group">
                <label>Klasifikasi Izin</label>
                <select name="klasifikasi_izin" required>
                    <option value="">Pilih Klasifikasi</option>
                    <option value="Jarak Dekat" {{ old('klasifikasi_izin', $item->klasifikasi_izin) === 'Jarak Dekat' ? 'selected' : '' }}>
                        Jarak Dekat
                    </option>
                    <option value="Jarak Jauh" {{ old('klasifikasi_izin', $item->klasifikasi_izin) === 'Jarak Jauh' ? 'selected' : '' }}>
                        Jarak Jauh
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ $item->tanggal_mulai }}" required>
            </div>

            <div class="form-group">
                <label>Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ $item->tanggal_selesai }}">
            </div>

            <div class="form-group">
                <label>Status Izin</label>
                <div class="readonly-field">
                    {{ $item->status_izin }}
                </div>
            </div>

            <div class="form-group">
                <label>Catatan</label>
                <textarea name="catatan" rows="3">{{ $item->catatan }}</textarea>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalEditPerizinan{{ $item->id_perizinan }}')">
                    Batal
                </button>

                @if (auth()->user()->role === 'musyrif' && $item->status_izin === 'Diajukan')
                <button type="submit" class="btn-primary">
                    Update
                </button>
                @endif
            </div>
        </form>
    </div>
</div>
@if ($role === 'musyrif' && $item->status_izin === 'Diajukan')
<div id="modalHapusPerizinan{{ $item->id_perizinan }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Hapus Perizinan</h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalHapusPerizinan{{ $item->id_perizinan }}')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('perizinan.destroy', $item->id_perizinan) }}" method="POST" class="modal-form">
            @csrf
            @method('DELETE')

            <input type="hidden" name="keyword_filter" value="{{ $keyword }}">
            <input type="hidden" name="kelas_id_filter" value="{{ $kelasId }}">
            <input type="hidden" name="status_izin_filter" value="{{ $statusIzin }}">

            <div class="detail-item" style="margin-bottom: 16px;">
                <strong>Santri</strong>
                <span>
                    {{ $item->santri->nama_santri ?? '-' }}
                    |
                    {{ isset($item->santri) ? str_pad($item->santri->nis, 7, '0', STR_PAD_LEFT) : '-' }}
                </span>
            </div>

            <div class="detail-item" style="margin-bottom: 16px;">
                <strong>Jenis Izin</strong>
                <span>{{ $item->jenis_izin ?? '-' }}</span>
            </div>

            <div class="alert" style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b;">
                Data perizinan ini akan dihapus dari sistem. Tindakan ini tidak dapat dibatalkan.
            </div>

            <div class="modal-actions">
                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeModal('modalHapusPerizinan{{ $item->id_perizinan }}')">
                    Batal
                </button>

                <button type="submit" class="btn btn-danger">
                    Ya, Hapus
                </button>
            </div>
        </form>
    </div>
</div>
@endif
@if ($role === 'pengasuhan' && $item->status_izin === 'Divalidasi Ketua Rayon')
<div id="modalSetujuiPerizinan{{ $item->id_perizinan }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Setujui Perizinan</h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalSetujuiPerizinan{{ $item->id_perizinan }}')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('perizinan.setujui', $item->id_perizinan) }}" method="POST" class="modal-form">
            @csrf
            @method('PATCH')

            <div class="detail-item" style="margin-bottom: 16px;">
                <strong>Santri</strong>
                <span>
                    {{ $item->santri->nama_santri ?? '-' }}
                    |
                    {{ isset($item->santri) ? str_pad($item->santri->nis, 7, '0', STR_PAD_LEFT) : '-' }}
                </span>
            </div>

            <div class="detail-item" style="margin-bottom: 16px;">
                <strong>Jenis Izin</strong>
                <span>{{ $item->jenis_izin ?? '-' }}</span>
            </div>

            <div class="detail-item" style="margin-bottom: 16px;">
                <strong>Klasifikasi</strong>
                <span>{{ $item->klasifikasi_izin ?? '-' }}</span>
            </div>

            <div class="modal-actions">
                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeModal('modalSetujuiPerizinan{{ $item->id_perizinan }}')">
                    Batal
                </button>

                <button type="submit" class="btn">
                    Setujui
                </button>
            </div>
        </form>
    </div>
</div>
@endif
@if ($role === 'ketua_rayon' && $item->status_izin === 'Diajukan')
<div id="modalValidasiPerizinan{{ $item->id_perizinan }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Terima Perizinan</h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalValidasiPerizinan{{ $item->id_perizinan }}')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('perizinan.validasi', $item->id_perizinan) }}" method="POST" class="modal-form">
            @csrf
            @method('PATCH')

            <div class="detail-item" style="margin-bottom: 16px;">
                <strong>Santri</strong>
                <span>
                    {{ $item->santri->nama_santri ?? '-' }}
                    |
                    {{ isset($item->santri) ? str_pad($item->santri->nis, 7, '0', STR_PAD_LEFT) : '-' }}
                </span>
            </div>

            <div class="detail-item" style="margin-bottom: 16px;">
                <strong>Jenis Izin</strong>
                <span>{{ $item->jenis_izin ?? '-' }}</span>
            </div>

            <div class="detail-item" style="margin-bottom: 16px;">
                <strong>Durasi Izin</strong>
                <span>
                    {{ $item->tanggal_mulai ? \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y') : '-' }}
                    s/d
                    {{ $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d/m/Y') : \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y') }}
                </span>
            </div>

            <div class="modal-actions">
                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeModal('modalValidasiPerizinan{{ $item->id_perizinan }}')">
                    Batal
                </button>

                <button type="submit" class="btn">
                    Terima
                </button>
            </div>
        </form>
    </div>
</div>
@endif

@if (
($role === 'ketua_rayon' && $item->status_izin === 'Diajukan') ||
($role === 'pengasuhan' && $item->status_izin === 'Divalidasi Ketua Rayon')
)
<div id="modalTolakPerizinan{{ $item->id_perizinan }}" class="modal-overlay">
    <div class="modal-box modal-tolak-perizinan">
        <div class="modal-header modal-header-full">
            <h2>
                @if ($role === 'ketua_rayon')
                Tolak Perizinan oleh Ketua Rayon
                @elseif ($role === 'pengasuhan')
                Tolak Perizinan oleh Pengasuhan
                @else
                Tolak Perizinan
                @endif
            </h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalTolakPerizinan{{ $item->id_perizinan }}')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form
            action="{{ route('perizinan.tolak', $item->id_perizinan) }}"
            method="POST"
            class="modal-form"
            data-validation-title="Alasan penolakan harus diisi"
            data-validation-message="Alasan penolakan wajib diisi sebelum menolak perizinan.">
            @csrf
            @method('PATCH')

            <div class="detail-item" style="margin-bottom: 16px;">
                <strong>Santri</strong>
                <span>
                    {{ $item->santri->nama_santri ?? '-' }}
                    |
                    {{ $item->santri->nis ?? '-' }}
                </span>
            </div>

            <div class="detail-item" style="margin-bottom: 16px;">
                <strong>Jenis Izin</strong>
                <span>
                    {{ $item->jenis_izin ?? $item->kategori_izin ?? '-' }}
                </span>
            </div>

            <div class="form-group">
                <label class="label-bold">Alasan Penolakan</label>
                <textarea
                    name="alasan_penolakan"
                    rows="4"
                    required
                    placeholder="Tulis alasan penolakan izin">{{ old('alasan_penolakan') }}</textarea>
            </div>

            <div class="modal-actions">
                <button type="button"
                    class="btn btn-secondary"
                    onclick="closeModal('modalTolakPerizinan{{ $item->id_perizinan }}')">
                    Batal
                </button>

                <button type="submit" class="btn btn-danger">
                    Tolak Perizinan
                </button>
            </div>
        </form>
    </div>
</div>
@endif
@endforeach

<datalist id="listSantriPerizinan">
    @foreach ($santri as $s)
    <option
        value="{{ $s->nama_santri }} - {{ str_pad($s->nis, 7, '0', STR_PAD_LEFT) }} - {{ $s->kelas->nama_kelas ?? '-' }} - {{ $s->asrama ? $s->asrama->nama_asrama : '-' }}"
        data-id="{{ $s->id_santri }}">
    </option>
    @endforeach
</datalist>

@php
$oldSantriPerizinan = $santri->firstWhere('id_santri', old('santri_id'));
@endphp

@if (auth()->user()->role === 'musyrif')
<div id="modalTambahPerizinan" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Tambah Perizinan</h2>
            <button
                type="button"
                class="modal-close"
                onclick="closeAndResetTambahPerizinan()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form
            id="formTambahPerizinan"
            action="{{ route('perizinan.store') }}"
            method="POST"
            class="modal-form"
            data-validation-title="Data perizinan belum lengkap">
            @csrf

            <input type="hidden" name="form_type" value="tambah_perizinan">

            <input type="hidden" name="keyword_filter" value="{{ $keyword }}">
            <input type="hidden" name="kelas_id_filter" value="{{ $kelasId }}">
            <input type="hidden" name="jenis_izin_filter" value="{{ $jenisIzin }}">
            <input type="hidden" name="status_izin_filter" value="{{ $statusIzin }}">

            @if (session('error') && old('form_type') == 'tambah_perizinan')
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
            @endif

            @if ($errors->any() && old('form_type') == 'tambah_perizinan')
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin: 8px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="form-group">
                <label>Santri</label>

                <input
                    type="text"
                    id="santri_perizinan_input"
                    list="listSantriPerizinan"
                    value="{{ $oldSantriPerizinan ? $oldSantriPerizinan->nama_santri . ' - ' . str_pad($oldSantriPerizinan->nis, 7, '0', STR_PAD_LEFT) . ' - ' . ($oldSantriPerizinan->kelas->nama_kelas ?? '-') . ' - ' . ($oldSantriPerizinan->asrama->nama_asrama ?? '-') : '' }}"
                    placeholder="Ketik nama / NIS santri"
                    autocomplete="off"
                    required>

                <input
                    type="hidden"
                    name="santri_id"
                    id="santri_perizinan_id"
                    value="{{ old('santri_id') }}">
            </div>

            <div class="form-group">
                <label>Jenis Izin</label>
                <input
                    type="text"
                    name="jenis_izin"
                    value="{{ old('jenis_izin') }}"
                    required>
            </div>

            <div class="form-group">
                <label>Klasifikasi Izin</label>
                <select name="klasifikasi_izin" required>
                    <option value="">Pilih Klasifikasi</option>
                    <option value="Jarak Dekat" {{ old('klasifikasi_izin') === 'Jarak Dekat' ? 'selected' : '' }}>
                        Jarak Dekat
                    </option>
                    <option value="Jarak Jauh" {{ old('klasifikasi_izin') === 'Jarak Jauh' ? 'selected' : '' }}>
                        Jarak Jauh
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', date('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label>Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}">
            </div>

            @if (auth()->user()->role === 'musyrif')
            <input type="hidden" name="status_izin" value="Diajukan">

            <div class="form-group">
                <label>Status Izin</label>
                <div class="readonly-field">
                    Diajukan
                </div>
            </div>
            @else
            <div class="form-group">
                <label>Status Izin</label>
                <select name="status_izin" required>
                    <option value="Diajukan" {{ old('status_izin') === 'Diajukan' ? 'selected' : '' }}>Diajukan</option>
                    <option value="Disetujui" {{ old('status_izin') === 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="Ditolak" {{ old('status_izin') === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                    <option value="Selesai" {{ old('status_izin') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            @endif

            <div class="form-group">
                <label>Catatan</label>
                <textarea name="catatan" rows="3" placeholder="Catatan tambahan">{{ old('catatan') }}</textarea>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeAndResetTambahPerizinan()">
                    Batal
                </button>
                <button type="submit" class="btn">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    function toggleActionMenu(menuId) {
        document.querySelectorAll('.action-menu').forEach(function(menu) {
            if (menu.id !== menuId) {
                menu.classList.remove('show');
            }
        });

        const menu = document.getElementById(menuId);

        if (menu) {
            menu.classList.toggle('show');
        }
    }

    document.addEventListener('click', function(event) {
        if (!event.target.closest('.action-dropdown')) {
            document.querySelectorAll('.action-menu').forEach(function(menu) {
                menu.classList.remove('show');
            });
        }
    });

    function closeAndResetTambahPerizinan() {
        const form = document.getElementById('formTambahPerizinan');

        if (form) {
            // Bersihkan pilihan santri
            const santriInput = document.getElementById('santri_perizinan_input');
            const santriId = document.getElementById('santri_perizinan_id');

            if (santriInput) {
                santriInput.value = '';
            }

            if (santriId) {
                santriId.value = '';
            }

            // Bersihkan jenis izin
            const jenisIzin = form.querySelector('[name="jenis_izin"]');
            if (jenisIzin) {
                jenisIzin.value = '';
            }

            // Kembalikan klasifikasi ke pilihan awal
            const klasifikasiIzin = form.querySelector('[name="klasifikasi_izin"]');
            if (klasifikasiIzin) {
                klasifikasiIzin.value = '';
            }

            // Kembalikan tanggal mulai ke tanggal hari ini
            const tanggalMulai = form.querySelector('[name="tanggal_mulai"]');
            if (tanggalMulai) {
                tanggalMulai.value = "{{ date('Y-m-d') }}";
            }

            // Bersihkan tanggal selesai
            const tanggalSelesai = form.querySelector('[name="tanggal_selesai"]');
            if (tanggalSelesai) {
                tanggalSelesai.value = '';
            }

            // Bersihkan catatan
            const catatan = form.querySelector('[name="catatan"]');
            if (catatan) {
                catatan.value = '';
            }

            // Hilangkan pesan error lama di dalam modal
            form.querySelectorAll('.alert-danger').forEach(function(alert) {
                alert.remove();
            });
        }

        closeModal('modalTambahPerizinan');
    }

    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterPerizinanForm');
        const kelasFilter = document.getElementById('filter_kelas_id');
        const statusIzinFilter = document.getElementById('filter_status_izin');

        if (filterForm) {
            if (kelasFilter) {
                kelasFilter.addEventListener('change', function() {
                    filterForm.submit();
                });
            }

            if (statusIzinFilter) {
                statusIzinFilter.addEventListener('change', function() {
                    filterForm.submit();
                });
            }
        }

        const santriPerizinanInput = document.getElementById('santri_perizinan_input');
        const santriPerizinanId = document.getElementById('santri_perizinan_id');
        const santriOptions = document.querySelectorAll('#listSantriPerizinan option');

        if (santriPerizinanInput && santriPerizinanId) {
            santriPerizinanInput.addEventListener('input', function() {
                santriPerizinanId.value = '';

                santriOptions.forEach(function(option) {
                    if (option.value === santriPerizinanInput.value) {
                        santriPerizinanId.value = option.dataset.id;
                    }
                });
            });
        }

        const oldFormType = "{{ old('form_type') }}";
        const oldPerizinanId = "{{ old('id_perizinan') }}";

        let errorModalId = null;

        if (oldFormType === 'tambah_perizinan') {
            errorModalId = 'modalTambahPerizinan';
        }

        if (oldFormType === 'edit_perizinan' && oldPerizinanId !== '') {
            errorModalId = 'modalEditPerizinan' + oldPerizinanId;
        }

        if (errorModalId) {
            openModal(errorModalId);

            setTimeout(function() {
                const modal = document.getElementById(errorModalId);
                const error = modal ? modal.querySelector('.alert-error') : null;

                if (error) {
                    error.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            }, 100);
        }
    });
</script>
@endpush