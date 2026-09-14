@extends('layouts.app')
@section('title', 'Setoran Tahfizh')
@section('content')

<style>
    .filter-row {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .filter-row input,
    .filter-row select {
        height: 42px;
        padding: 8px 12px;
        font-size: 14px;
    }

    .filter-row input[name="keyword"] {
        width: 260px;
        max-width: 260px;
    }

    .filter-row select[name="kelas_id"] {
        width: 160px;
        max-width: 160px;
    }

    .filter-row select[name="grade_halaqah"] {
        width: 160px;
        max-width: 160px;
    }

    .filter-row select[name="halaqah_id"] {
        width: 220px;
        max-width: 220px;
    }

    .filter-row .btn,
    .filter-row .btn-secondary {
        height: 41px;
        min-width: auto;
        padding: 8px 14px;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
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
        font-size: 24px;
        line-height: 1.2;
    }

    .santri-info-box,
    .last-setoran-box {
        width: calc(100% - 60px);
        margin-left: auto;
        margin-right: auto;
    }

    .santri-info-box {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 10px 12px;
        margin-bottom: 12px;
    }

    .santri-info-box strong {
        display: block;
        color: #6b7280;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .santri-info-box span {
        color: #111827;
        font-size: 15px;
        font-weight: 600;
    }

    .last-setoran-box {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        border-radius: 8px;
        padding: 10px 12px;
        margin-bottom: 14px;
    }

    .last-setoran-box strong {
        display: block;
        color: #166534;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .last-setoran-box span {
        display: block;
        color: #111827;
        font-weight: 600;
        font-size: 14px;
    }

    .last-setoran-box small {
        display: block;
        color: #4b5563;
        font-size: 12px;
        margin-top: 4px;
    }

    .alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        border-radius: 8px;
        padding: 10px 12px;
        margin-bottom: 12px;
        font-size: 13px;
    }

    .alert-error ul {
        margin: 0;
        padding-left: 18px;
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
    }

    .modal-box {
        box-shadow: none !important;
        border: none !important;
    }

    .modal-header-full {
        border-bottom: none !important;
        box-shadow: none !important;
    }

    .modal-actions {
        border-top: none !important;
        box-shadow: none !important;
    }

    .modal-box::-webkit-scrollbar {
        width: 0;
        height: 0;
    }

    .modal-box {
        scrollbar-width: none;
    }

    .col-jenis-setoran {
        width: 100px;
        text-align: center;
    }

    .col-hasil {
        width: 130px;
        text-align: center;
    }

    .col-aksi {
        width: 70px;
        text-align: center;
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

    .table-santri th.col-jenis-setoran,
    .table-santri td.col-jenis-setoran,
    .table-santri th.col-juz,
    .table-santri td.col-juz,
    .table-santri th.col-hasil,
    .table-santri td.col-hasil {
        text-align: center;
        vertical-align: middle;
    }

    .page-title-block {
        margin-bottom: 16px;
    }

    .page-title-block h1 {
        margin: 0 0 8px 0;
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

    .row-baru-mutasi {
        background: #ecfdf5;
    }

    .row-baru-mutasi td {
        border-top: 1px solid #a7f3d0;
        border-bottom: 1px solid #a7f3d0;
    }

    .santri-name-wrap {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
    }

    .santri-name-wrap strong {
        line-height: 1.25;
    }

    .santri-mutasi-info {
        display: flex;
        align-items: center;
        gap: 5px;
        flex-wrap: wrap;
    }

    .santri-name-wrap strong {
        line-height: 1.25;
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

    .row-baru-mutasi {
        background: #f0fdf4;
    }

    .row-baru-mutasi td {
        border-top: 1px solid #bbf7d0;
        border-bottom: 1px solid #bbf7d0;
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

    .setoran-info-panel {
        display: flex;
        flex-direction: column;
        gap: 7px;
        padding: 10px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
    }

    .setoran-info-line {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        color: #475569;
        font-size: 12px;
        line-height: 1.45;
    }

    .setoran-info-line i {
        flex: 0 0 auto;
        margin-top: 1px;
        color: #1F6F5F;
        font-size: 14px;
    }

    .setoran-info-line strong {
        color: #334155;
        font-weight: 700;
    }

    .setoran-info-line+.setoran-info-line {
        padding-top: 7px;
        border-top: 1px dashed #cbd5e1;
    }

    .js-info-batas-ayat:empty {
        display: none;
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

    .progress-setoran-item+.progress-setoran-item {
        margin-top: 9px;
        padding-top: 9px;
        border-top: 1px solid #a7f3d0;
    }

    .progress-setoran-item span {
        display: block;
    }

    .progress-setoran-item small {
        display: block;
        margin-top: 3px;
    }

    .evaluasi-summary-grid {
        width: calc(100% - 60px);
        margin: 0 auto 14px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px 14px;
    }

    .evaluasi-summary-item {
        padding: 10px 12px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
    }

    .evaluasi-summary-item strong {
        display: block;
        margin-bottom: 4px;
        color: #64748b;
        font-size: 12px;
    }

    .evaluasi-summary-item span {
        color: #111827;
        font-size: 14px;
        font-weight: 700;
    }

    .evaluasi-kelayakan-box {
        width: calc(100% - 60px);
        margin: 0 auto 14px;
        padding: 11px 13px;
        border-radius: 9px;
        font-size: 13px;
        line-height: 1.5;
    }

    .evaluasi-layak {
        background: #ecfdf5;
        color: #166534;
        border: 1px solid #a7f3d0;
    }

    .evaluasi-tidak-layak {
        background: #fff7ed;
        color: #9a3412;
        border: 1px solid #fed7aa;
    }

    .evaluasi-kelayakan-box strong {
        display: block;
        margin-bottom: 5px;
    }

    .evaluasi-kelayakan-box ul {
        margin: 5px 0 0;
        padding-left: 18px;
    }

    .badge-evaluasi-menunggu {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .badge-evaluasi-disetujui {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .badge-evaluasi-ditolak {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    @media (max-width: 768px) {
        .evaluasi-summary-grid {
            grid-template-columns: 1fr;
        }
    }

    .table-santri {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
    }

    .table-santri th,
    .table-santri td {
        padding: 10px 8px;
        vertical-align: middle;
        line-height: 1.25;
    }

    .table-santri th {
        white-space: nowrap;
    }

    .table-santri .col-no {
        width: 45px;
        text-align: center;
    }

    .table-santri .col-nis {
        width: 90px;
    }

    .table-santri .col-nama {
        width: 205px;
    }

    .table-santri .col-kelas {
        width: 70px;
        text-align: center;
    }

    .table-santri .col-grade {
        width: 65px;
        text-align: center;
    }

    .table-santri .col-muhafizh {
        width: 190px;
    }

    .table-santri .col-jenis-setoran {
        width: 100px;
        text-align: center;
    }

    .table-santri .col-juz {
        width: 145px;
        text-align: center;
    }

    .table-santri .col-hasil {
        width: 110px;
        text-align: center;
    }

    .table-santri .col-aksi {
        width: 60px;
        text-align: center;
    }

    .progress-juz-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        min-height: 46px;
        cursor: help;
    }

    .progress-juz-wrap strong {
        color: #111827;
        font-size: 13px;
        line-height: 1;
    }

    .badge-progress-juz {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 86px;
        padding: 4px 8px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .progress-belum-mulai {
        background: #f3f4f6;
        color: #4b5563;
        border: 1px solid #d1d5db;
    }

    .progress-dalam-proses {
        background: #dbeafe;
        color: #1e40af;
        border: 1px solid #bfdbfe;
    }

    .progress-belum-tuntas {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .progress-siap-ujian {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .progress-siap-ujian-ulang {
        background: #ffedd5;
        color: #9a3412;
        border: 1px solid #fdba74;
    }

    .progress-juz-selesai {
        background: #ede9fe;
        color: #5b21b6;
        border: 1px solid #c4b5fd;
    }

    .progress-master-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .action-menu {
        width: 250px;
        min-width: 250px;
    }

    .action-menu .action-menu-item {
        width: 100%;
        display: grid;
        grid-template-columns: 24px minmax(0, 1fr);
        align-items: start;
        gap: 10px;
        padding: 11px 14px;
        text-align: left;
    }

    .action-menu .action-menu-item>i {
        width: 24px;
        margin-top: 2px;
        font-size: 18px;
        text-align: center;
    }

    .action-menu-copy {
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 3px;
    }

    .action-menu-label {
        color: inherit;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.3;
    }

    .action-menu-item-disabled {
        cursor: not-allowed;
        opacity: 0.58;
        align-items: flex-start !important;
    }

    .action-menu-item-disabled>i {
        margin-top: 2px;
    }

    .action-menu-item-disabled:hover {
        background: transparent !important;
    }

    .action-disabled-note {
        display: inline-flex;
        align-items: center;
        padding: 2px 7px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 10px;
        font-weight: 600;
        line-height: 1.3;
        white-space: nowrap;
    }
</style>

<div class="page-title-block">
    <h1>Setoran Tahfizh</h1>

    <div class="periode-panel">
        <span class="periode-label">Periode Aktif</span>
        <span class="periode-dot"></span>
        <strong>Semester {{ $semester ?? '-' }}</strong>
        <span class="periode-dot"></span>
        <small>Tahun Pelajaran {{ $tahunPelajaran ?? '-' }}</small>
    </div>
</div>

<!-- <form id="filterSetoranForm" action="{{ route('setoran-tahfizh.index') }}" method="GET" class="form-inline" style="margin-bottom: 20px;"> -->
<form id="filterSetoranForm" action="{{ route('setoran-tahfizh.index') }}" method="GET" class="filter-row">
    <input
        type="text"
        name="keyword"
        value="{{ $keyword }}"
        placeholder="{{ in_array($role, ['pengasuhan', 'waka_tahfizh']) ? 'Cari NIS / Nama' : 'Cari NIS / Nama / Halaqah' }}">

    @if (in_array($role, ['pengasuhan', 'waka_tahfizh']))
    <select name="kelas_id" id="filter_kelas_id">
        <option value="">Semua Kelas</option>
        @foreach ($kelas as $k)
        <option value="{{ $k->id_kelas }}" {{ (string) $kelas_id === (string) $k->id_kelas ? 'selected' : '' }}>
            {{ $k->nama_kelas }}
        </option>
        @endforeach
    </select>

    <select name="grade_halaqah" id="filter_grade_halaqah">
        <option value="">Semua Grade</option>
        @foreach ($gradeList as $grade)
        <option value="{{ $grade->grade_halaqah }}" {{ (string) $grade_halaqah === (string) $grade->grade_halaqah ? 'selected' : '' }}>
            Grade {{ $grade->grade_halaqah }}
        </option>
        @endforeach
    </select>
    @elseif ($role === 'muhafizh')
    <select name="kelas_id" id="filter_kelas_id">
        <option value="">Filter Kelas</option>
        @foreach ($kelas as $k)
        <option value="{{ $k->id_kelas }}" {{ (string) $kelas_id === (string) $k->id_kelas ? 'selected' : '' }}>
            {{ $k->nama_kelas }}
        </option>
        @endforeach
    </select>
    @endif

    <button type="submit" class="btn">Filter</button>

    @if ($keyword || $kelas_id || (in_array($role, ['pengasuhan', 'waka_tahfizh']) && ($halaqah_id || $grade_halaqah)))
    <a href="{{ route('setoran-tahfizh.index') }}" class="btn btn-secondary">
        Reset
    </a>
    @endif
</form>

<table class="table-santri">
    <thead>
        <tr>
            <th class="col-no">No</th>
            <th class="col-nis">NIS</th>
            <th class="col-nama">Nama Santri</th>
            <th class="col-kelas">Kelas</th>
            <th class="col-grade">Grade</th>
            <th class="col-muhafizh">Muhafizh</th>
            <th class="col-jenis-setoran">Jenis</th>
            <th class="col-juz">Progres Juz</th>
            <th class="col-hasil">Hasil</th>
            <th class="col-aksi">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($santri as $item)
        @php
        $setoranUrut = $item->setoranTahfizh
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

        $setoranTerakhir = $setoranUrut->first();

        $ziyadahTerakhir = $setoranUrut->firstWhere(
        'jenis_setoran',
        'Ziyadah'
        );

        $murajaahTerakhir = $setoranUrut->firstWhere(
        'jenis_setoran',
        "Muraja'ah"
        );

        /*
        * Pada tabel utama gunakan Juz aktif dari Santri.
        */
        $juzAktif = (int) ($item->juz_aktif ?? 1);

        $mutasiMasuk =
        $mutasiMasukBySantri->get(
        $item->id_santri
        ) ?? null;

        /*
        * Pada tabel utama gunakan $progressJuz,
        * bukan $progressJuzModal.
        */
        $progressJuz = $progressJuzBySantri->get(
        $item->id_santri,
        [
        'nomor_juz' => $juzAktif,
        'status_kode' =>
        'master_tidak_ditemukan',
        'status_label' =>
        'Progres Tidak Tersedia',
        'siap_ujian' => false,
        'juz_selesai' => false,
        'rekomendasi' =>
        'Data progres Juz belum tersedia.',
        ]
        );

        $kelasProgressJuz = match (
        $progressJuz['status_kode']
        ) {
        'belum_mulai' =>
        'progress-belum-mulai',

        'dalam_proses' =>
        'progress-dalam-proses',

        'belum_tuntas' =>
        'progress-belum-tuntas',

        'siap_ujian' =>
        'progress-siap-ujian',

        'siap_ujian_ulang' =>
        'progress-siap-ujian-ulang',

        'juz_30_selesai' =>
        'progress-juz-selesai',

        default =>
        'progress-master-error',
        };
        @endphp
        <tr class="{{ $mutasiMasuk ? 'row-baru-mutasi' : '' }}">
            <td class="col-no">{{ $loop->iteration }}</td>
            <td class="col-nis">{{ str_pad($item->nis, 7, '0', STR_PAD_LEFT) }}</td>
            <td class="col-nama">
                <div class="santri-name-wrap">
                    {{ $item->nama_santri }}

                    @if ($mutasiMasuk)
                    <div class="santri-mutasi-info">
                        <span class="badge-baru-mutasi">
                            Baru Mutasi
                        </span>

                        <span class="mutasi-date-note">
                            Masuk
                            {{ \Carbon\Carbon::parse(
                    $mutasiMasuk->tanggal_pindah
                )->format('d/m/Y') }}
                        </span>
                    </div>
                    @endif
                </div>
            </td>
            <td class="col-kelas">{{ $item->kelas->nama_kelas ?? '-' }}</td>
            <td class="col-grade">{{ $item->halaqah->grade_halaqah ?? '-' }}</td>
            <td
                class="col-muhafizh"
                title="{{ $item->muhafizh->nama_muhafizh ?? '-' }}">

                {{ \Illuminate\Support\Str::limit(
        $item->muhafizh->nama_muhafizh ?? '-',
        24
    ) }}
            </td>
            <td class="col-jenis-setoran">
                {{ $setoranTerakhir->jenis_setoran ?? '-' }}
            </td>
            <td class="col-juz">
                <div
                    class="progress-juz-wrap"
                    title="{{ $progressJuz['rekomendasi'] }}">

                    <strong>
                        Juz {{ $progressJuz['nomor_juz'] }}
                    </strong>

                    <span
                        class="
        badge-progress-juz
        {{ $kelasProgressJuz }}
    ">
                        {{ $progressJuz['status_kode'] === 'siap_ujian'
        ? 'Siap Naik Juz'
        : $progressJuz['status_label'] }}
                    </span>
                </div>
            </td>
            <td class="col-hasil">
                @if (!$setoranTerakhir)
                -
                @elseif ($setoranTerakhir->jenis_setoran === 'Ziyadah')
                @if ($setoranTerakhir->status_setoran === 'Tuntas')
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
                    {{ $setoranTerakhir->jumlah_halaman_murajaah ?? 0 }}
                    Turus
                </span>
                @endif
            </td>
            <td class="col-aksi">
                <div class="action-dropdown">
                    <button
                        type="button"
                        class="btn-action-menu"
                        onclick="toggleActionMenu('actionSetoranMenu{{ $item->id_santri }}')">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>

                    <div id="actionSetoranMenu{{ $item->id_santri }}" class="action-menu">
                        @if (auth()->user()->role === 'muhafizh')
                        <button
                            type="button"
                            onclick="openModal('modalTambahHafalan{{ $item->id_santri }}')">
                            <i class="bi bi-plus-circle"></i>
                            Tambah Setoran
                        </button>
                        @endif

                        @if (auth()->user()->role === 'muhafizh')
                        @if (
                        $progressJuz['siap_ujian'] &&
                        (int) $progressJuz['nomor_juz'] < 30
                            )
                            <button
                            type="button"
                            onclick="openModal(
        'modalUjianJuz{{ $item->id_santri }}'
    )">

                            <i class="bi bi-clipboard-check"></i>

                            {{ $progressJuz['status_kode'] === 'siap_ujian_ulang'
        ? 'Ujian Ulang Juz'
        : 'Ujian Kenaikan Juz' }}
                            </button>
                            @else
                            <button
                                type="button"
                                class="action-menu-item-disabled"
                                disabled
                                title="{{ $progressJuz['rekomendasi'] }}">

                                <i class="bi bi-clipboard-check"></i>

                                <span class="action-menu-copy">
                                    <span class="action-menu-label">
                                        Ujian Kenaikan Juz
                                    </span>

                                    <small class="action-disabled-note">
                                        {{ $progressJuz['status_label'] }}
                                    </small>
                                </span>
                            </button>
                            @endif
                            @endif

                            @if (auth()->user()->role === 'muhafizh')
                            <button
                                type="button"
                                onclick="openModal(
                                    'modalEvaluasiGrade{{ $item->id_santri }}'
                                )">
                                <i class="bi bi-graph-up-arrow"></i>
                                Evaluasi Grade
                            </button>
                            @endif

                            <a href="{{ route('setoran-tahfizh.riwayat', $item->id_santri) }}">
                                <i class="bi bi-clock-history"></i>
                                Riwayat
                            </a>
                    </div>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="10">Data santri tidak ditemukan.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<!-- FORM MODAL TAMBAH HAFALAN -->

@foreach ($santri as $item)
@if (auth()->user()->role === 'muhafizh')
@php
/*
* Variabel khusus seluruh modal santri ini.
*/
$progressJuzModal = $progressJuzBySantri->get(
$item->id_santri,
[
'nomor_juz' =>
(int) ($item->juz_aktif ?? 1),

'status_kode' =>
'master_tidak_ditemukan',

'status_label' =>
'Progres Tidak Tersedia',

'siap_ujian' => false,
'juz_selesai' => false,

'rekomendasi' =>
'Data progres Juz belum tersedia.',
]
);

$juzAktif =
(int) $progressJuzModal['nomor_juz'];
@endphp
<div id="modalTambahHafalan{{ $item->id_santri }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Tambah Setoran Tahfizh</h2>
        </div>
        <div class="santri-info-box">
            <strong>Santri</strong>
            <span>{{ $item->nama_santri }} | {{ $item->kelas->nama_kelas ?? '-' }} | {{ $item->halaqah->nama_halaqah ?? '-' }} Grade {{ $item->halaqah->grade_halaqah ?? '-' }}</span>
        </div>

        @php
        $setoranTerakhir = $item->setoranTahfizh
        ->sortByDesc(function ($setoran) {
        return $setoran->tanggal_setoran . '-' . str_pad($setoran->id_setoran, 10, '0', STR_PAD_LEFT);
        })
        ->first();
        @endphp

        @php

        $setoranUrutModal = $item->setoranTahfizh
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

        /*
        * Progres Ziyadah hanya diambil dari Juz aktif.
        *
        * Ini penting setelah santri lulus ujian dan berpindah Juz.
        * Ziyadah pada Juz lama tidak boleh menjadi default
        * untuk Juz yang baru.
        */
        $ziyadahTerakhirModal =
        $setoranUrutModal->first(function ($setoran) use (
        $juzAktif
        ) {
        return
        $setoran->jenis_setoran === 'Ziyadah'
        &&
        (int) $setoran->juz === $juzAktif;
        });

        $murajaahTerakhirModal =
        $setoranUrutModal->firstWhere(
        'jenis_setoran',
        "Muraja'ah"
        );

        /*
        * Batas Master Juz aktif.
        */
        $masterJuzAktif =
        $masterJuzByNomor->get($juzAktif);

        $nomorSurahAwalJuz =
        $masterJuzAktif?->surahAwal?->nomor_surah;

        $nomorSurahAkhirJuz =
        $masterJuzAktif?->surahAkhir?->nomor_surah;

        /*
        * Hanya Surah yang menjadi bagian dari Juz aktif.
        */
        $surahUntukJuz = $surah->filter(
        function ($surahItem) use (
        $nomorSurahAwalJuz,
        $nomorSurahAkhirJuz
        ) {
        if (
        $nomorSurahAwalJuz === null ||
        $nomorSurahAkhirJuz === null
        ) {
        return false;
        }

        $nomorSurah =
        (int) $surahItem->nomor_surah;

        return
        $nomorSurah >=
        (int) $nomorSurahAwalJuz
        &&
        $nomorSurah <=
            (int) $nomorSurahAkhirJuz;
            }
            )->values();
            @endphp

            <div class="last-setoran-box">
                <strong>Progres Tahfizh Terakhir</strong>

                <div class="progress-setoran-item">
                    <span>
                        Ziyadah:
                        @if ($ziyadahTerakhirModal)
                        {{ $ziyadahTerakhirModal->surah->nama_surah ?? '-' }}
                        Ayat {{ $ziyadahTerakhirModal->ayat_awal }}
                        –
                        {{ $ziyadahTerakhirModal->ayat_akhir }}
                        @else
                        Belum ada
                        @endif
                    </span>

                    @if ($ziyadahTerakhirModal)
                    <small>
                        Juz {{ $ziyadahTerakhirModal->juz ?? '-' }},
                        nilai {{ $ziyadahTerakhirModal->nilai ?? '-' }},
                        status
                        {{ $ziyadahTerakhirModal->status_setoran ?? '-' }}.
                    </small>
                    @else
                    <small>
                        Santri belum mempunyai riwayat Ziyadah.
                    </small>
                    @endif
                </div>

                <div class="progress-setoran-item">
                    <span>
                        Muraja'ah:
                        @if ($murajaahTerakhirModal)
                        Juz {{ $murajaahTerakhirModal->juz ?? '-' }}
                        @else
                        Belum ada
                        @endif
                    </span>

                    @if ($murajaahTerakhirModal)
                    <small>
                        {{ $murajaahTerakhirModal->jumlah_halaman_murajaah ?? 0 }}
                        halaman atau turus.
                    </small>
                    @else
                    <small>
                        Santri belum mempunyai riwayat Muraja'ah.
                    </small>
                    @endif
                </div>
            </div>

            @php
            /*
            |--------------------------------------------------------------------------
            | Memastikan old input hanya berasal dari form Setoran
            |--------------------------------------------------------------------------
            |
            | Halaman ini memiliki dua form:
            | 1. Tambah Setoran
            | 2. Ujian Kenaikan Juz
            |
            | Jadi old input Ujian Juz tidak boleh masuk ke form Setoran.
            |
            */
            $isOldSetoran =
            old('form_source') === 'setoran' &&
            (string) old('santri_id') ===
            (string) $item->id_santri;

            /*
            |--------------------------------------------------------------------------
            | Juz aktif resmi santri
            |--------------------------------------------------------------------------
            */
            $juzAktif =
            (int) $progressJuzModal['nomor_juz'];

            /*
            |--------------------------------------------------------------------------
            | Nilai awal form
            |--------------------------------------------------------------------------
            */
            $juzAktifSudahSelesai =
            (bool) (
            $progressJuzModal['juz_selesai']
            ?? false
            );

            $defaultJenisSetoran =
            $juzAktifSudahSelesai
            ? "Muraja'ah"
            : (
            $isOldSetoran
            ? old(
            'jenis_setoran',
            'Ziyadah'
            )
            : 'Ziyadah'
            );

            $defaultJuzInput = $isOldSetoran
            ? (int) old('juz', $juzAktif)
            : $juzAktif;

            /*
            * Juz yang dipulihkan dari old input tidak boleh
            * lebih besar dari Juz aktif santri.
            */
            if (
            $defaultJuzInput < 1 ||
                $defaultJuzInput> $juzAktif
                ) {
                $defaultJuzInput = $juzAktif;
                }

                $defaultSurahId = $isOldSetoran
                ? old('surah_id')
                : '';

                $defaultAyatAwal = $isOldSetoran
                ? old('ayat_awal')
                : '';

                $defaultAyatAkhir = $isOldSetoran
                ? old('ayat_akhir')
                : '';

                $defaultNilai = $isOldSetoran
                ? old('nilai')
                : '';

                $defaultJumlahHalaman = $isOldSetoran
                ? old('jumlah_halaman_murajaah')
                : '';

                $defaultTanggalSetoran = $isOldSetoran
                ? old('tanggal_setoran', date('Y-m-d'))
                : date('Y-m-d');

                $defaultSesiHalaqah = $isOldSetoran
                ? old(
                'sesi_halaqah',
                'Subuh'
                )
                : 'Subuh';

                $defaultCatatan = $isOldSetoran
                ? old('catatan')
                : '';

                /*
                |--------------------------------------------------------------------------
                | Default progres Ziyadah
                |--------------------------------------------------------------------------
                |
                | Bagian ini hanya digunakan ketika form tidak sedang dikembalikan
                | karena validation error.
                |
                */
                if (!$isOldSetoran && $ziyadahTerakhirModal) {
                $defaultSurahId =
                $ziyadahTerakhirModal->surah_id;

                if (
                $ziyadahTerakhirModal->status_setoran
                === 'Belum Tuntas'
                ) {
                /*
                * Bagian belum Tuntas:
                * ulangi Surah dan ayat yang sama.
                */
                $defaultAyatAwal =
                $ziyadahTerakhirModal->ayat_awal;

                $defaultAyatAkhir =
                $ziyadahTerakhirModal->ayat_akhir;
                } else {
                $surahTerakhir =
                $ziyadahTerakhirModal->surah;

                $ayatMaksimumSurahPadaJuz =
                (int) $ziyadahTerakhirModal->surah_id ===
                (int) $masterJuzAktif->surah_akhir_id
                ? (int) $masterJuzAktif->ayat_akhir
                : (int) (
                $surahTerakhir->jumlah_ayat ?? 0
                );

                /*
                * Surah yang sama masih dapat dilanjutkan.
                */
                if (
                (int) $ziyadahTerakhirModal->ayat_akhir
                <
                    $ayatMaksimumSurahPadaJuz
                    ) {
                    $defaultAyatAwal=(int) $ziyadahTerakhirModal
                    ->ayat_akhir + 1;

                    $defaultAyatAkhir = '';
                    } elseif (
                    (int) $ziyadahTerakhirModal->surah_id !==
                    (int) $masterJuzAktif->surah_akhir_id
                    ) {
                    /*
                    * Surah sudah selesai, tetapi Juz belum selesai.
                    * Pindah ke Surah berikutnya.
                    */
                    $surahBerikutnya =
                    $surahUntukJuz->first(
                    function ($surahItem) use (
                    $surahTerakhir
                    ) {
                    return
                    (int) $surahItem->nomor_surah
                    >
                    (int) (
                    $surahTerakhir
                    ->nomor_surah ?? 0
                    );
                    }
                    );

                    if ($surahBerikutnya) {
                    $defaultSurahId =
                    $surahBerikutnya->id_surah;

                    $defaultAyatAwal = 1;
                    $defaultAyatAkhir = '';
                    }
                    }
                    }
                    }
                    /*
                    * Belum ada Ziyadah pada Juz aktif:
                    * mulai otomatis dari batas awal Master Juz.
                    */
                    if (
                    !$isOldSetoran &&
                    !$ziyadahTerakhirModal &&
                    $masterJuzAktif
                    ) {
                    $defaultSurahId =
                    $masterJuzAktif->surah_awal_id;

                    $defaultAyatAwal =
                    $masterJuzAktif->ayat_awal;

                    $defaultAyatAkhir = '';
                    }

                    @endphp

                    <form
                        action="{{ route('setoran-tahfizh.store') }}"
                        method="POST"
                        class="modal-form form-setoran-tahfizh"
                        data-juz-aktif="{{ $juzAktif }}"
                        data-validation-title="Data setoran belum lengkap">
                        @csrf
                        <input
                            type="hidden"
                            name="form_source"
                            value="setoran">

                        <div class="alert-error js-error-ayat" style="display: none; margin-bottom: 15px;"></div>

                        @if (
                        $errors->any() &&
                        old('form_source') === 'setoran' &&
                        (string) old('santri_id') ===
                        (string) $item->id_santri
                        )
                        <div class="alert-error" style="margin-bottom: 15px;">
                            <ul>
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <input type="hidden" name="santri_id" value="{{ $item->id_santri }}">
                        <input type="hidden" name="keyword" value="{{ $keyword }}">
                        <input type="hidden" name="kelas_id_filter" value="{{ $kelas_id }}">
                        <input type="hidden" name="halaqah_id_filter" value="{{ in_array($role, ['pengasuhan', 'waka_tahfizh']) ? $halaqah_id : '' }}">
                        <input type="hidden" name="grade_halaqah_filter" value="{{ in_array($role, ['pengasuhan', 'waka_tahfizh']) ? $grade_halaqah : '' }}">

                        <div class="modal-form-grid">
                            <div class="form-group form-group-full">
                                <label>Jenis Setoran</label>

                                <select
                                    name="jenis_setoran"
                                    class="js-jenis-setoran"
                                    required>

                                    <option
                                        value="Ziyadah"
                                        {{ $juzAktifSudahSelesai
        ? 'disabled'
        : '' }}
                                        {{ $defaultJenisSetoran === 'Ziyadah'
        ? 'selected'
        : '' }}>
                                        Ziyadah

                                        @if ($juzAktifSudahSelesai)
                                        — Juz Sudah Selesai
                                        @endif
                                    </option>

                                    <option
                                        value="Muraja'ah"
                                        {{ $defaultJenisSetoran === "Muraja'ah"
                ? 'selected'
                : '' }}>
                                        Muraja'ah
                                    </option>
                                </select>
                            </div>
                            <input
                                type="hidden"
                                name="juz"
                                class="js-input-juz-value"
                                value="{{ $defaultJuzInput }}">

                            <div class="form-group js-juz-ziyadah-wrapper">
                                <label>Juz Ziyadah</label>

                                <input
                                    type="text"
                                    value="Juz {{ $juzAktif }}"
                                    disabled>
                            </div>

                            <div class="form-group js-juz-murajaah-wrapper">
                                <label>Juz Muraja'ah</label>

                                <select class="js-select-juz-murajaah">
                                    @for ($juz = 1; $juz <= $juzAktif; $juz++)
                                        <option
                                        value="{{ $juz }}"
                                        {{ $defaultJuzInput === $juz
                    ? 'selected'
                    : '' }}>
                                        Juz {{ $juz }}
                                        </option>
                                        @endfor
                                </select>

                                <small class="form-help-text">
                                    Muraja'ah dapat dilakukan pada Juz aktif
                                    atau Juz sebelumnya.
                                </small>
                            </div>
                            <div class="form-group js-field-detail-ziyadah">
                                <label>Surah Juz {{ $juzAktif }}</label>

                                <select name="surah_id" required>
                                    @if ($surahUntukJuz->isEmpty())
                                    <option value="">
                                        Master Juz belum lengkap
                                    </option>
                                    @else
                                    <option value="">
                                        Pilih Surah Juz {{ $juzAktif }}
                                    </option>
                                    @foreach ($surahUntukJuz as $s)
                                    @php
                                    /*
                                    * Batas ayat Surah yang diperbolehkan
                                    * khusus pada Juz aktif.
                                    */
                                    $ayatMinimumJuz =
                                    (int) $s->id_surah ===
                                    (int) $masterJuzAktif->surah_awal_id
                                    ? (int) $masterJuzAktif->ayat_awal
                                    : 1;

                                    $ayatMaksimumJuz =
                                    (int) $s->id_surah ===
                                    (int) $masterJuzAktif->surah_akhir_id
                                    ? (int) $masterJuzAktif->ayat_akhir
                                    : (int) $s->jumlah_ayat;
                                    @endphp

                                    <option
                                        value="{{ $s->id_surah }}"
                                        data-nama-surah="{{ $s->nama_surah }}"
                                        data-jumlah-ayat="{{ $s->jumlah_ayat }}"
                                        data-ayat-min-juz="{{ $ayatMinimumJuz }}"
                                        data-ayat-max-juz="{{ $ayatMaksimumJuz }}"
                                        {{ (string) $defaultSurahId ===
                                            (string) $s->id_surah
                                            ? 'selected'
                                            : '' }}>

                                        {{ $s->nomor_surah }}.
                                        {{ $s->nama_surah }}
                                        — ayat {{ $ayatMinimumJuz }}–{{ $ayatMaksimumJuz }}
                                        dalam Juz {{ $juzAktif }}
                                    </option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="form-group js-field-detail-ziyadah">
                                <label>Ayat Awal</label>

                                <input
                                    type="number"
                                    name="ayat_awal"
                                    class="js-input-ayat-awal"
                                    value="{{ $defaultAyatAwal }}"
                                    min="1"
                                    required>
                            </div>
                            <div class="form-group js-field-detail-ziyadah">
                                <label>Ayat Akhir</label>

                                <input
                                    type="number"
                                    name="ayat_akhir"
                                    class="js-input-ayat-akhir"
                                    value="{{ $defaultAyatAkhir }}"
                                    min="1"
                                    required>
                            </div>
                            <div
                                class="
        form-group
        form-group-full
        js-field-detail-ziyadah
        setoran-info-panel
    ">

                                @if ($masterJuzAktif)
                                <div class="setoran-info-line">
                                    <i class="bi bi-book"></i>

                                    <span>
                                        <strong>
                                            Batas Juz {{ $juzAktif }}:
                                        </strong>

                                        {{ $masterJuzAktif->surahAwal
                    ->nama_surah ?? '-' }}
                                        ayat {{ $masterJuzAktif->ayat_awal }}

                                        sampai

                                        {{ $masterJuzAktif->surahAkhir
                    ->nama_surah ?? '-' }}
                                        ayat {{ $masterJuzAktif->ayat_akhir }}.

                                        Kenaikan Juz dilakukan melalui
                                        Ujian Kenaikan Juz.
                                    </span>
                                </div>
                                @endif

                                <div class="setoran-info-line">
                                    <i class="bi bi-info-circle"></i>

                                    <span class="js-info-batas-ayat"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Setoran</label>
                                <input
                                    type="date"
                                    name="tanggal_setoran"
                                    value="{{ $defaultTanggalSetoran }}"
                                    required>
                            </div>
                            <div class="form-group">
                                <label>
                                    Sesi Halaqah
                                </label>

                                <select
                                    name="sesi_halaqah"
                                    required>

                                    <option
                                        value="Subuh"
                                        {{ $defaultSesiHalaqah === 'Subuh'
                ? 'selected'
                : '' }}>

                                        Subuh
                                    </option>

                                    <option
                                        value="Ashar"
                                        {{ $defaultSesiHalaqah === 'Ashar'
                ? 'selected'
                : '' }}>

                                        Ashar
                                    </option>

                                    <option
                                        value="Isya"
                                        {{ $defaultSesiHalaqah === 'Isya'
                ? 'selected'
                : '' }}>

                                        Isya
                                    </option>
                                </select>

                                <small class="form-help-text">
                                    Setoran akan otomatis mencatat santri
                                    Hadir pada sesi yang dipilih.
                                </small>
                            </div>
                            <div class="form-group form-group-full js-field-nilai">
                                <label>Nilai Ziyadah</label>

                                <select name="nilai" class="js-input-nilai">
                                    <option value="">Pilih Nilai</option>

                                    <option value="100"
                                        {{ (string) $defaultNilai === '100'
                ? 'selected'
                : '' }}>
                                        100 - Sempurna, minimal 1 halaman
                                    </option>

                                    <option value="90"
                                        {{ (string) $defaultNilai === '90'
                ? 'selected'
                : '' }}>
                                        90 - Sempurna, kurang dari 1 halaman
                                    </option>

                                    <option value="80"
                                        {{ (string) $defaultNilai === '80'
                ? 'selected'
                : '' }}>
                                        80 - Kesalahan 1–3 kali
                                    </option>

                                    <option value="70"
                                        {{ (string) $defaultNilai === '70'
                ? 'selected'
                : '' }}>
                                        70 - Kesalahan 4–5 kali
                                    </option>

                                    <option value="60"
                                        {{ (string) $defaultNilai === '60'
                ? 'selected'
                : '' }}>
                                        60 - Kesalahan 6–10 kali
                                    </option>

                                    <option value="50"
                                        {{ (string) $defaultNilai === '50'
                ? 'selected'
                : '' }}>
                                        50 - Kesalahan lebih dari 10 kali
                                    </option>
                                </select>

                                <small class="form-help-text">
                                    Nilai minimal 80 menghasilkan status Tuntas.
                                    Nilai di bawah 80 menghasilkan status Belum Tuntas.
                                </small>
                            </div>
                            <div
                                class="form-group form-group-full
        js-field-halaman-murajaah">

                                <label>Jumlah Halaman Muraja'ah</label>

                                <input
                                    type="number"
                                    name="jumlah_halaman_murajaah"
                                    class="js-input-halaman-murajaah"
                                    value="{{ $defaultJumlahHalaman }}"
                                    min="1"
                                    placeholder="Contoh: 3">

                                <small class="form-help-text">
                                    Satu halaman dihitung sebagai satu turus.
                                </small>
                            </div>
                            <div class="form-group form-group-full">
                                <label>Catatan</label>
                                <textarea
                                    name="catatan"
                                    rows="3">{{ $defaultCatatan }}</textarea>
                            </div>
                        </div>
                        <div class="modal-actions">
                            <button type="submit" class="btn">Simpan</button>
                            <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambahHafalan{{ $item->id_santri }}')">
                                Batal
                            </button>
                        </div>
                    </form>
    </div>
</div>

@if (
$progressJuzModal['siap_ujian'] &&
(int) $progressJuzModal['nomor_juz'] < 30
    )
    @php
    /*
    * Variabel khusus modal Ujian.
    */
    $juzAktifUjian=(int) $progressJuzModal['nomor_juz'];

    $juzTujuanUjian=$juzAktifUjian + 1;

    $isOldUjian=old('form_source')==='ujian_juz' &&
    (string) old('santri_id')===(string) $item->id_santri;
    @endphp

    <div
        id="modalUjianJuz{{ $item->id_santri }}"
        class="modal-overlay">

        <div class="modal-box">
            <div class="modal-header modal-header-full">
                <h2>Ujian Kenaikan Juz</h2>

                <button
                    type="button"
                    class="modal-close"
                    onclick="closeModal(
                    'modalUjianJuz{{ $item->id_santri }}'
                )">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="santri-info-box">
                <strong>Santri</strong>

                <span>
                    {{ $item->nama_santri }}
                    |
                    {{ $item->kelas->nama_kelas ?? '-' }}
                    |
                    Grade
                    {{ $item->halaqah->grade_halaqah ?? '-' }}
                </span>
            </div>

            <div class="last-setoran-box">
                <strong>Informasi Ujian</strong>

                <span>
                    Ujian Juz {{ $juzAktifUjian }}
                    menuju Juz {{ $juzTujuanUjian }}
                </span>

                <small>
                    Status kesiapan:
                    {{ $progressJuzModal['status_label'] }}
                </small>

                <small>
                    {{ $progressJuzModal['rekomendasi'] }}
                </small>

                <small>
                    Materi ujian berfokus pada Juz
                    {{ $juzAktifUjian }}.
                    Muhafizh memberikan 3 pertanyaan.
                </small>
            </div>

            <form
                action="{{ route('ujian-juz.store') }}"
                method="POST"
                class="modal-form">

                @csrf

                <input
                    type="hidden"
                    name="form_source"
                    value="ujian_juz">

                <input
                    type="hidden"
                    name="santri_id"
                    value="{{ $item->id_santri }}">

                @if (
                $errors->any() &&
                $isOldUjian
                )
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="modal-form-grid">
                    <div class="form-group">
                        <label>Juz yang Diuji</label>

                        <input
                            type="text"
                            value="Juz {{ $juzAktifUjian }}"
                            disabled>
                    </div>

                    <div class="form-group">
                        <label>Juz Tujuan</label>

                        <input
                            type="text"
                            value="Juz {{ $juzTujuanUjian }}"
                            disabled>
                    </div>

                    <div class="form-group">
                        <label>Total Halaman yang Diuji</label>

                        <input
                            type="number"
                            name="total_halaman_diuji"
                            value="{{ $isOldUjian
                            ? old('total_halaman_diuji')
                            : '' }}"
                            min="10"
                            required>

                        <small class="form-help-text">
                            Minimal 10 halaman atau setengah Juz.
                        </small>
                    </div>

                    <div class="form-group">
                        <label>Jumlah Pertanyaan</label>

                        <input
                            type="text"
                            value="3 pertanyaan"
                            disabled>
                    </div>

                    <div class="form-group">
                        <label>Nilai Ujian</label>

                        <input
                            type="number"
                            name="nilai_ujian"
                            value="{{ $isOldUjian
                            ? old('nilai_ujian')
                            : '' }}"
                            min="0"
                            max="95"
                            required>

                        <small class="form-help-text">
                            Nilai minimal kelulusan adalah 75.
                        </small>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Ujian</label>

                        <input
                            type="date"
                            name="tanggal_ujian"
                            value="{{ $isOldUjian
                            ? old('tanggal_ujian')
                            : date('Y-m-d') }}"
                            max="{{ date('Y-m-d') }}"
                            required>
                    </div>

                    <div class="form-group form-group-full">
                        <label>Kriteria Penilaian</label>

                        <div
                            style="
                            padding: 10px 12px;
                            border: 1px solid #e5e7eb;
                            border-radius: 8px;
                            background: #f8fafc;
                            font-size: 13px;
                            line-height: 1.6;
                        ">
                            90–95: Mumtaz<br>
                            85–89: Jayyid Jiddan<br>
                            80–84: Jayyid<br>
                            75–79: Maqbul<br>
                            Di bawah 75: Tidak Lulus
                        </div>
                    </div>

                    <div class="form-group form-group-full">
                        <label>Catatan</label>

                        <textarea
                            name="catatan"
                            rows="3">{{ $isOldUjian
                            ? old('catatan')
                            : '' }}</textarea>
                    </div>
                </div>

                <div class="modal-actions">
                    <button type="submit" class="btn">
                        Simpan Hasil Ujian
                    </button>

                    <button
                        type="button"
                        class="btn btn-secondary"
                        onclick="closeModal(
                        'modalUjianJuz{{ $item->id_santri }}'
                    )">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    @php
    $ringkasanEvaluasi =
    $ringkasanEvaluasiBySantri
    ->get(
    $item->id_santri,
    [
    'grade_saat_ini' =>
    $item->halaqah
    ->grade_halaqah
    ?? '-',

    'grade_tujuan' => null,
    'jumlah_ziyadah' => 0,
    'rata_rata_ziyadah' => null,
    'status_ziyadah_terakhir' => null,
    'layak_naik' => false,

    'alasan_tidak_layak' => [
    'Periode akademik aktif belum lengkap.',
    ],
    ]
    );

    $pengajuanEvaluasi =
    $evaluasiAktifBySantri
    ->get($item->id_santri);

    $isOldEvaluasi =
    old('form_source') === 'evaluasi_grade' &&
    (string) old('santri_id') ===
    (string) $item->id_santri;
    @endphp

    <div
        id="modalEvaluasiGrade{{ $item->id_santri }}"
        class="modal-overlay">

        <div class="modal-box">
            <div class="modal-header modal-header-full">
                <h2>Evaluasi Grade Semester</h2>

                <button
                    type="button"
                    class="modal-close"
                    onclick="closeModal(
                    'modalEvaluasiGrade{{ $item->id_santri }}'
                )">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="santri-info-box">
                <strong>Santri</strong>

                <span>
                    {{ $item->nama_santri }}
                    |
                    {{ $item->kelas->nama_kelas ?? '-' }}
                    |
                    Grade
                    {{ $item->halaqah->grade_halaqah ?? '-' }}
                </span>
            </div>

            <div class="last-setoran-box">
                <strong>Periode Evaluasi</strong>

                <span>
                    Semester {{ $semester ?? '-' }}
                    —
                    {{ $tahunPelajaran ?? '-' }}
                </span>

                <small>
                    Penilaian dihitung dari seluruh Ziyadah
                    pada periode akademik aktif.
                </small>
            </div>

            <div class="evaluasi-summary-grid">
                <div class="evaluasi-summary-item">
                    <strong>Grade Saat Ini</strong>

                    <span>
                        Grade
                        {{ $ringkasanEvaluasi[
                        'grade_saat_ini'
                    ] }}
                    </span>
                </div>

                <div class="evaluasi-summary-item">
                    <strong>Grade Tujuan</strong>

                    <span>
                        @if (
                        $ringkasanEvaluasi[
                        'grade_tujuan'
                        ]
                        )
                        Grade
                        {{ $ringkasanEvaluasi[
                            'grade_tujuan'
                        ] }}
                        @else
                        Tidak ada
                        @endif
                    </span>
                </div>

                <div class="evaluasi-summary-item">
                    <strong>Jumlah Ziyadah</strong>

                    <span>
                        {{ $ringkasanEvaluasi[
                        'jumlah_ziyadah'
                    ] }}
                        setoran
                    </span>
                </div>

                <div class="evaluasi-summary-item">
                    <strong>Rata-rata Nilai</strong>

                    <span>
                        {{ $ringkasanEvaluasi[
                        'rata_rata_ziyadah'
                    ] !== null
                        ? number_format(
                            $ringkasanEvaluasi[
                                'rata_rata_ziyadah'
                            ],
                            2,
                            ',',
                            '.'
                        )
                        : '-' }}
                    </span>
                </div>

                <div class="evaluasi-summary-item">
                    <strong>Status Ziyadah Terakhir</strong>

                    <span>
                        {{ $ringkasanEvaluasi[
                        'status_ziyadah_terakhir'
                    ] ?? '-' }}
                    </span>
                </div>

                <div class="evaluasi-summary-item">
                    <strong>Status Kelayakan</strong>

                    <span>
                        {{ $ringkasanEvaluasi[
                        'layak_naik'
                    ]
                        ? 'Layak Naik Grade'
                        : 'Belum Layak Naik Grade' }}
                    </span>
                </div>
            </div>

            @if ($ringkasanEvaluasi['layak_naik'])
            <div
                class="
                    evaluasi-kelayakan-box
                    evaluasi-layak
                ">

                <strong>
                    Santri memenuhi syarat Naik Grade.
                </strong>

                Rata-rata nilai minimal 85, jumlah
                Ziyadah minimal 10 setoran, dan
                Ziyadah terakhir sudah Tuntas.
            </div>
            @else
            <div
                class="
                    evaluasi-kelayakan-box
                    evaluasi-tidak-layak
                ">

                <strong>
                    Santri belum memenuhi seluruh
                    syarat Naik Grade.
                </strong>

                <ul>
                    @foreach (
                    $ringkasanEvaluasi[
                    'alasan_tidak_layak'
                    ] as $alasan
                    )
                    <li>{{ $alasan }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @if ($pengajuanEvaluasi)
            <div class="last-setoran-box">
                <strong>
                    {{ $pengajuanEvaluasi->rekomendasi_muhafizh === 'Naik Grade'
                        ? 'Pengajuan Kenaikan Grade Sudah Dibuat'
                        : 'Hasil Evaluasi Grade Sudah Disimpan' }}
                </strong>

                <span>
                    Hasil Rekomendasi:
                    {{ $pengajuanEvaluasi
                        ->rekomendasi_muhafizh }}
                </span>

                <small>
                    Status:
                    @if (
                    $pengajuanEvaluasi->rekomendasi_muhafizh === 'Tetap Grade' &&
                    $pengajuanEvaluasi->hasil_evaluasi_final === 'Tetap Grade' &&
                    !$pengajuanEvaluasi->validated_by
                    )
                    Final Otomatis — Tidak Memerlukan Penempatan Waka Tahfizh
                    @else
                    @if ($pengajuanEvaluasi->status_validasi === 'Menunggu')
                    Menunggu Penempatan Waka Tahfizh
                    @elseif ($pengajuanEvaluasi->status_validasi === 'Disetujui')
                    Selesai
                    @else
                    {{ $pengajuanEvaluasi->status_validasi }}
                    @endif
                    @endif
                </small>

                <small>
                    Diajukan pada:
                    {{ $pengajuanEvaluasi
                        ->tanggal_pengajuan
                        ? \Carbon\Carbon::parse(
                            $pengajuanEvaluasi
                                ->tanggal_pengajuan
                        )->format('d/m/Y')
                        : '-' }}
                </small>

                @if (
                $pengajuanEvaluasi
                ->catatan_muhafizh
                )
                <small>
                    Catatan:
                    {{ $pengajuanEvaluasi
                            ->catatan_muhafizh }}
                </small>
                @endif
            </div>

            <div class="modal-actions">
                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeModal(
                        'modalEvaluasiGrade{{ $item->id_santri }}'
                    )">
                    Tutup
                </button>
            </div>
            @else
            <form
                action="{{ route('evaluasi-grade.store') }}"
                method="POST"
                class="modal-form">

                @csrf

                <input
                    type="hidden"
                    name="form_source"
                    value="evaluasi_grade">

                <input
                    type="hidden"
                    name="santri_id"
                    value="{{ $item->id_santri }}">

                @if (
                $errors->any() &&
                $isOldEvaluasi
                )
                <div class="alert-error">
                    <ul>
                        @foreach (
                        $errors->all() as $error
                        )
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="modal-form-grid">
                    <div
                        class="
                            form-group
                            form-group-full
                        ">

                        <label>
                            Hasil Rekomendasi
                        </label>

                        <div
                            class="evaluasi-summary-item"
                            style="margin-top: 6px;">

                            <span>
                                {{ $ringkasanEvaluasi['layak_naik']
                                    ? 'Naik Grade'
                                    : 'Tetap Grade' }}
                            </span>

                            <small class="form-help-text">
                                @if ($ringkasanEvaluasi['layak_naik'])
                                Pengajuan kenaikan Grade akan dikirim
                                kepada Waka Tahfizh untuk proses penempatan
                                Grade Halaqah dan Muhafizh baru.
                                @else
                                Hasil Tetap Grade akan disimpan langsung
                                dan tidak memerlukan proses penempatan oleh Waka Tahfizh.
                                @endif
                            </small>
                        </div>
                    </div>

                    <div
                        class="
                            form-group
                            form-group-full
                        ">

                        <label>
                            Catatan Muhafizh
                        </label>

                        <textarea
                            name="catatan_muhafizh"
                            rows="4"
                            placeholder="Tuliskan pertimbangan evaluasi santri...">{{ $isOldEvaluasi
                                ? old(
                                    'catatan_muhafizh'
                                )
                                : '' }}</textarea>
                    </div>
                </div>

                <div class="modal-actions">
                    <button
                        type="submit"
                        class="btn">
                        {{ $ringkasanEvaluasi['layak_naik']
                            ? 'Ajukan Kenaikan Grade'
                            : 'Simpan Hasil Evaluasi' }}
                    </button>

                    <button
                        type="button"
                        class="btn btn-secondary"
                        onclick="closeModal(
                            'modalEvaluasiGrade{{ $item->id_santri }}'
                        )">
                        Batal
                    </button>
                </div>
            </form>
            @endif
        </div>
    </div>

    @endif

    <div id="modalRiwayatHafalan{{ $item->id_santri }}" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header modal-header-full">
                <h2>Riwayat Hafalan</h2>
            </div>
            <div class="detail-item" style="margin-bottom: 15px;">
                <strong>Santri</strong>
                <span>{{ $item->nama_santri }}</span>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Surah</th>
                        <th>Ayat</th>
                        <th>Nilai</th>
                        <th>Hasil</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($item->setoranTahfizh->sortByDesc(function ($setoran) {
                    return $setoran->tanggal_setoran . '-' . str_pad($setoran->id_setoran, 10, '0', STR_PAD_LEFT);
                    }) as $setoran)
                    <tr>
                        <td>{{ $setoran->tanggal_setoran }}</td>
                        <td>{{ $setoran->jenis_setoran ?? '-' }}</td>
                        <td>{{ $setoran->surah->nama_surah ?? '-' }}</td>
                        <td>{{ $setoran->ayat_awal }} - {{ $setoran->ayat_akhir }}</td>
                        <td>
                            @if ($setoran->jenis_setoran === 'Ziyadah')
                            {{ $setoran->nilai ?? '-' }}
                            @else
                            -
                            @endif
                        </td>

                        <td class="text-center">
                            @if ($setoran->jenis_setoran === 'Ziyadah')
                            @if ($setoran->status_setoran === 'Tuntas')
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
                                {{ $setoran->jumlah_halaman_murajaah ?? 0 }}
                                Turus
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">Belum ada riwayat setoran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalRiwayatHafalan{{ $item->id_santri }}')">
                    Tutup
                </button>
            </div>
        </div>
    </div>
    @endforeach

    @if ($errors->any() && old('santri_id'))
    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function() {
                const santriId =
                    "{{ old('santri_id') }}";

                const formSource =
                    "{{ old('form_source') }}";

                let modalId = '';

                if (formSource === 'ujian_juz') {
                    modalId =
                        'modalUjianJuz' + santriId;
                } else if (formSource === 'setoran') {
                    modalId =
                        'modalTambahHafalan' + santriId;
                } else if (formSource === 'evaluasi_grade') {
                    modalId =
                        'modalEvaluasiGrade' + santriId;
                }

                if (!modalId) {
                    return;
                }

                const modal =
                    document.getElementById(modalId);

                if (!modal) {
                    return;
                }

                openModal(modalId);

                setTimeout(function() {
                    const alertError =
                        modal.querySelector('.alert-error');

                    if (alertError) {
                        alertError.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                }, 100);
            }
        );
    </script>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll(
                '.form-setoran-tahfizh'
            );

            function tampilkanError(form, pesan) {
                const errorBox = form.querySelector(
                    '.js-error-ayat'
                );

                if (!errorBox) {
                    return;
                }

                errorBox.textContent = pesan;
                errorBox.style.display = 'block';

                errorBox.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }

            function sembunyikanError(form) {
                const errorBox = form.querySelector(
                    '.js-error-ayat'
                );

                if (!errorBox) {
                    return;
                }

                errorBox.textContent = '';
                errorBox.style.display = 'none';
            }

            function sinkronkanBatasAyat(
                form,
                resetNilai = false
            ) {
                const surahSelect = form.querySelector(
                    'select[name="surah_id"]'
                );

                const ayatAwalInput = form.querySelector(
                    '.js-input-ayat-awal'
                );

                const ayatAkhirInput = form.querySelector(
                    '.js-input-ayat-akhir'
                );

                const infoBatas = form.querySelector(
                    '.js-info-batas-ayat'
                );

                if (
                    !surahSelect ||
                    !ayatAwalInput ||
                    !ayatAkhirInput
                ) {
                    return;
                }

                const selectedOption =
                    surahSelect.options[
                        surahSelect.selectedIndex
                    ];

                const namaSurah =
                    selectedOption.dataset.namaSurah || '';

                const jumlahAyatSurah = parseInt(
                    selectedOption.dataset.jumlahAyat || '0',
                    10
                );

                const ayatMinimumJuz = parseInt(
                    selectedOption.dataset.ayatMinJuz || '0',
                    10
                );

                const ayatMaksimumJuz = parseInt(
                    selectedOption.dataset.ayatMaxJuz || '0',
                    10
                );

                if (
                    ayatMinimumJuz <= 0 ||
                    ayatMaksimumJuz <= 0
                ) {
                    if (infoBatas) {
                        infoBatas.textContent = '';
                    }

                    return;
                }

                ayatAwalInput.min = ayatMinimumJuz;
                ayatAwalInput.max = ayatMaksimumJuz;

                ayatAkhirInput.min = ayatMinimumJuz;
                ayatAkhirInput.max = ayatMaksimumJuz;

                /*
                 * Ketika Muhafizh mengganti Surah,
                 * otomatis mulai dari batas awal Surah
                 * pada Juz tersebut.
                 */
                if (resetNilai) {
                    ayatAwalInput.value =
                        ayatMinimumJuz;

                    ayatAkhirInput.value = '';
                } else if (!ayatAwalInput.value) {
                    ayatAwalInput.value =
                        ayatMinimumJuz;
                }

                if (infoBatas) {
                    infoBatas.textContent =
                        'Surah terpilih: ' +
                        namaSurah +
                        ', ayat ' +
                        ayatMinimumJuz +
                        '–' +
                        ayatMaksimumJuz +
                        ' dari total ' +
                        jumlahAyatSurah +
                        ' ayat.';
                }
            }

            forms.forEach(function(form) {
                const jenisSetoran = form.querySelector(
                    'select[name="jenis_setoran"]'
                );

                const surahSelect = form.querySelector(
                    'select[name="surah_id"]'
                );

                const ayatAwalInput = form.querySelector(
                    '.js-input-ayat-awal'
                );

                const ayatAkhirInput = form.querySelector(
                    '.js-input-ayat-akhir'
                );

                /*
                 * Inisialisasi batas ketika halaman dibuka.
                 */
                sinkronkanBatasAyat(form, false);

                if (surahSelect) {
                    surahSelect.addEventListener(
                        'change',
                        function() {
                            sembunyikanError(form);

                            sinkronkanBatasAyat(
                                form,
                                true
                            );
                        }
                    );
                }

                form.addEventListener(
                    'submit',
                    function(event) {
                        sembunyikanError(form);

                        if (
                            jenisSetoran &&
                            jenisSetoran.value === "Muraja'ah"
                        ) {
                            return;
                        }

                        if (
                            !surahSelect ||
                            !ayatAwalInput ||
                            !ayatAkhirInput
                        ) {
                            return;
                        }

                        const selectedOption =
                            surahSelect.options[
                                surahSelect.selectedIndex
                            ];

                        const namaSurah =
                            selectedOption.dataset.namaSurah ||
                            'Surah';

                        const ayatMinimumJuz = parseInt(
                            selectedOption.dataset.ayatMinJuz ||
                            '0',
                            10
                        );

                        const ayatMaksimumJuz = parseInt(
                            selectedOption.dataset.ayatMaxJuz ||
                            '0',
                            10
                        );

                        const ayatAwal = parseInt(
                            ayatAwalInput.value || '0',
                            10
                        );

                        const ayatAkhir = parseInt(
                            ayatAkhirInput.value || '0',
                            10
                        );

                        if (
                            ayatAwal < ayatMinimumJuz ||
                            ayatAwal > ayatMaksimumJuz
                        ) {
                            event.preventDefault();

                            tampilkanError(
                                form,
                                'Ayat awal ' +
                                namaSurah +
                                ' pada Juz ini harus berada antara ayat ' +
                                ayatMinimumJuz +
                                ' dan ' +
                                ayatMaksimumJuz +
                                '.'
                            );

                            ayatAwalInput.focus();
                            return;
                        }

                        if (
                            ayatAkhir < ayatMinimumJuz ||
                            ayatAkhir > ayatMaksimumJuz
                        ) {
                            event.preventDefault();

                            tampilkanError(
                                form,
                                'Ayat akhir ' +
                                namaSurah +
                                ' pada Juz ini tidak boleh melewati ayat ' +
                                ayatMaksimumJuz +
                                '.'
                            );

                            ayatAkhirInput.focus();
                            return;
                        }

                        if (ayatAkhir < ayatAwal) {
                            event.preventDefault();

                            tampilkanError(
                                form,
                                'Ayat akhir tidak boleh lebih kecil dari ayat awal.'
                            );

                            ayatAkhirInput.focus();
                        }
                    }
                );
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll(
                '.form-setoran-tahfizh'
            );

            function sinkronkanJenisSetoran(form) {
                const jenisSelect = form.querySelector(
                    '.js-jenis-setoran'
                );

                const fieldNilai = form.querySelector(
                    '.js-field-nilai'
                );

                const inputNilai = form.querySelector(
                    '.js-input-nilai'
                );

                const fieldHalaman = form.querySelector(
                    '.js-field-halaman-murajaah'
                );

                const inputHalaman = form.querySelector(
                    '.js-input-halaman-murajaah'
                );

                const detailZiyadahFields =
                    form.querySelectorAll(
                        '.js-field-detail-ziyadah'
                    );

                /*
                 * Elemen pengaturan Juz.
                 */
                const inputJuzValue = form.querySelector(
                    '.js-input-juz-value'
                );

                const juzZiyadahWrapper = form.querySelector(
                    '.js-juz-ziyadah-wrapper'
                );

                const juzMurajaahWrapper = form.querySelector(
                    '.js-juz-murajaah-wrapper'
                );

                const juzMurajaahSelect = form.querySelector(
                    '.js-select-juz-murajaah'
                );

                const juzAktif = parseInt(
                    form.dataset.juzAktif || '1',
                    10
                );

                /*
                 * Hentikan apabila ada elemen form yang tidak ditemukan.
                 */
                if (
                    !jenisSelect ||
                    !fieldNilai ||
                    !inputNilai ||
                    !fieldHalaman ||
                    !inputHalaman ||
                    !inputJuzValue ||
                    !juzZiyadahWrapper ||
                    !juzMurajaahWrapper ||
                    !juzMurajaahSelect
                ) {
                    return;
                }

                const murajaah =
                    jenisSelect.value === "Muraja'ah";

                /*
                 * Surah dan rentang ayat hanya digunakan
                 * pada Ziyadah.
                 */
                detailZiyadahFields.forEach(function(field) {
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
                    /*
                     * Muraja'ah:
                     * - Nilai disembunyikan
                     * - Jumlah halaman ditampilkan
                     */
                    fieldNilai.classList.add('field-hidden');

                    inputNilai.required = false;
                    inputNilai.disabled = true;

                    fieldHalaman.classList.remove(
                        'field-hidden'
                    );

                    inputHalaman.disabled = false;
                    inputHalaman.required = true;

                    /*
                     * Juz Muraja'ah dapat dipilih dari
                     * Juz 1 sampai Juz aktif.
                     */
                    juzZiyadahWrapper.classList.add(
                        'field-hidden'
                    );

                    juzMurajaahWrapper.classList.remove(
                        'field-hidden'
                    );

                    juzMurajaahSelect.disabled = false;

                    inputJuzValue.value =
                        juzMurajaahSelect.value || juzAktif;
                } else {
                    /*
                     * Ziyadah:
                     * - Nilai ditampilkan
                     * - Jumlah halaman disembunyikan
                     */
                    fieldNilai.classList.remove(
                        'field-hidden'
                    );

                    inputNilai.disabled = false;
                    inputNilai.required = true;

                    fieldHalaman.classList.add(
                        'field-hidden'
                    );

                    inputHalaman.required = false;
                    inputHalaman.disabled = true;

                    /*
                     * Ziyadah selalu memakai Juz aktif.
                     */
                    juzZiyadahWrapper.classList.remove(
                        'field-hidden'
                    );

                    juzMurajaahWrapper.classList.add(
                        'field-hidden'
                    );

                    juzMurajaahSelect.disabled = true;

                    inputJuzValue.value = juzAktif;
                }
            }

            forms.forEach(function(form) {
                const jenisSelect = form.querySelector(
                    '.js-jenis-setoran'
                );

                const juzMurajaahSelect = form.querySelector(
                    '.js-select-juz-murajaah'
                );

                /*
                 * Atur tampilan ketika modal pertama kali dibuka.
                 */
                sinkronkanJenisSetoran(form);

                /*
                 * Atur ulang ketika jenis setoran berubah.
                 */
                if (jenisSelect) {
                    jenisSelect.addEventListener(
                        'change',
                        function() {
                            sinkronkanJenisSetoran(form);
                        }
                    );
                }

                /*
                 * Salin pilihan Juz Muraja'ah ke hidden input
                 * bernama "juz" yang dikirim ke controller.
                 */
                if (juzMurajaahSelect) {
                    juzMurajaahSelect.addEventListener(
                        'change',
                        function() {
                            const inputJuzValue =
                                form.querySelector(
                                    '.js-input-juz-value'
                                );

                            if (inputJuzValue) {
                                inputJuzValue.value =
                                    juzMurajaahSelect.value;
                            }
                        }
                    );
                }
            });
        });
    </script>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const scrollKey = 'setoran_tahfizh_scroll_position';

            /*
             * Simpan posisi scroll hanya ketika
             * form di dalam modal disubmit.
             *
             * Form filter tidak ikut disimpan.
             */
            document.querySelectorAll('.modal-overlay form')
                .forEach(function(form) {
                    form.addEventListener('submit', function() {
                        sessionStorage.setItem(
                            scrollKey,
                            String(window.scrollY)
                        );
                    });
                });

            /*
             * Jika terdapat validation error,
             * biarkan script lama membuka kembali modal
             * dan mengarahkan pengguna ke pesan error.
             */
            const adaValidationError =
                "{{ old('form_source', '') }}" !== '';

            if (adaValidationError) {
                sessionStorage.removeItem(scrollKey);
                return;
            }

            /*
             * Kembalikan posisi halaman setelah
             * proses simpan berhasil dan halaman reload.
             */
            const posisiTersimpan =
                sessionStorage.getItem(scrollKey);

            if (posisiTersimpan !== null) {
                sessionStorage.removeItem(scrollKey);

                setTimeout(function() {
                    window.scrollTo({
                        top: parseInt(posisiTersimpan, 10),
                        behavior: 'auto'
                    });
                }, 100);
            }
        });
    </script>
    @endsection