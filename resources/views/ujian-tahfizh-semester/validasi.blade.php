@extends('layouts.app')

@section('title', 'Pengesahan Hasil Ujian Tahfizh Semester')

@section('content')

<style>
    .validasi-ujian-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .validasi-ujian-header h1 {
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
        display: inline-block;
        background: #94a3b8;
        border-radius: 999px;
    }

    .validasi-stat-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
        margin-bottom: 18px;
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

    .validasi-toolbar {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }

    .validasi-toolbar input {
        height: 42px;
        padding: 8px 12px;
    }

    .validasi-toolbar input {
        width: 300px;
        max-width: 100%;
    }

    .validasi-table-card {
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .validasi-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .table-validasi-ujian {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
        font-size: 13px;
    }

    .table-validasi-ujian th,
    .table-validasi-ujian td {
        padding: 12px 11px;
        border-right: 1px solid #e5e7eb;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
    }

    .table-validasi-ujian th:last-child,
    .table-validasi-ujian td:last-child {
        border-right: none;
    }

    .table-validasi-ujian th {
        background: #f8fafc;
        color: #334155;
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }

    .table-validasi-ujian tbody tr:last-child td {
        border-bottom: none;
    }

    .table-validasi-ujian tbody tr:hover {
        background: #fafafa;
    }

    .text-center {
        text-align: center;
    }

    .muhafizh-info strong {
        display: block;
        margin-bottom: 4px;
        color: #111827;
        font-size: 13px;
    }

    .muhafizh-info small {
        color: #64748b;
        font-size: 11px;
    }

    .nilai-rata-rata {
        color: #111827;
        font-size: 15px;
        font-weight: 800;
    }

    .badge-validasi-ujian,
    .badge-pelaksanaan {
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

    .badge-disetujui,
    .badge-siap,
    .badge-reguler {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .badge-terkunci,
    .badge-tidak-hadir {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    .badge-tidak-hadir-susulan {
        background: #b91c1c;
        color: #ffffff;
        border: 1px solid #991b1b;
    }

    .detail-status-merah {
        color: #b91c1c;
        font-weight: 800;
    }

    .badge-susulan {
        background: #dbeafe;
        color: #1d4ed8;
        border: 1px solid #93c5fd;
    }

    .badge-tanpa-susulan {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }

    .badge-belum-layak {
        background: #fff7ed;
        color: #9a3412;
        border: 1px solid #fdba74;
    }

    .status-note {
        display: block;
        margin-top: 5px;
        color: #64748b;
        font-size: 10.5px;
        line-height: 1.35;
    }

    .modal-hasil-ujian {
        width: min(1180px, 95vw);
        max-width: 1180px;
        max-height: 92vh;
        padding: 26px 28px;
        overflow: hidden;
    }

    .hasil-ujian-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 18px;
    }

    .hasil-ujian-summary-item {
        padding: 13px 14px;
        background: #f8fafc;
        border: 1px solid #dbe5ef;
        border-radius: 12px;
        text-align: center;
    }

    .hasil-ujian-summary-item small {
        display: block;
        margin-bottom: 6px;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
    }

    .hasil-ujian-summary-item strong {
        color: #111827;
        font-size: 17px;
        font-weight: 800;
    }

    .hasil-ujian-detail-wrap {
        max-height: 53vh;
        overflow: auto;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        margin-bottom: 18px;
    }

    .table-detail-hasil-ujian {
        width: 100%;
        min-width: 1180px;
        border-collapse: collapse;
        font-size: 12px;
    }

    .table-detail-hasil-ujian th,
    .table-detail-hasil-ujian td {
        padding: 10px 9px;
        border-right: 1px solid #e5e7eb;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
    }

    .table-detail-hasil-ujian th:last-child,
    .table-detail-hasil-ujian td:last-child {
        border-right: none;
    }

    .table-detail-hasil-ujian th {
        position: sticky;
        top: 0;
        z-index: 2;
        background: #f8fafc;
        color: #334155;
        text-align: center;
        white-space: nowrap;
    }

    .detail-santri strong {
        display: block;
        margin-bottom: 3px;
        color: #111827;
        font-size: 12px;
    }

    .detail-santri small,
    .detail-subtext {
        display: block;
        margin-top: 4px;
        color: #64748b;
        font-size: 10.5px;
        line-height: 1.4;
    }

    .detail-text {
        max-width: 240px;
        color: #475569;
        font-size: 11px;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .detail-nilai {
        color: #111827;
        font-size: 13px;
        font-weight: 800;
    }

    .pengajuan-warning {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 12px 14px;
        margin-bottom: 16px;
        background: #fff7ed;
        color: #9a3412;
        border: 1px solid #fdba74;
        border-radius: 12px;
        font-size: 13px;
        line-height: 1.5;
    }

    .pengajuan-ready {
        background: #ecfdf5;
        color: #166534;
        border-color: #86efac;
    }

    .modal-hasil-ujian>.modal-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        margin-top: 4px;
        position: static;
        background: transparent;
        border: none;
        box-shadow: none;
    }

    .modal-setujui-ujian {
        width: min(700px, 92vw);
        max-width: 700px;
        padding: 28px 28px 24px;
        box-sizing: border-box;
    }

    .setujui-ujian-content {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .setujui-ujian-icon {
        width: 82px;
        height: 82px;
        border-radius: 999px;
        background: #dcfce7;
        color: #15803d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 34px;
        margin: 0 auto;
    }

    .setujui-ujian-text {
        text-align: center;
    }

    .setujui-ujian-text p {
        margin: 0;
        font-size: 15px;
        line-height: 1.7;
        color: #334155;
    }

    .setujui-ujian-warning {
        background: #fff7ed;
        border: 1px solid #fdba74;
        color: #c2410c;
        border-radius: 14px;
        padding: 14px 16px;
        font-size: 14px;
        line-height: 1.6;
        text-align: center;
    }

    .form-setujui-ujian {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 18px;
        margin: 22px 0 0;
    }

    .form-setujui-ujian .modal-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px;
        margin: 0;
        position: static;
        background: transparent;
        border: none;
        box-shadow: none;
    }

    @media (max-width: 900px) {
        .hasil-ujian-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 760px) {

        .validasi-stat-grid,
        .hasil-ujian-summary {
            grid-template-columns: 1fr;
        }

        .validasi-toolbar input {
            width: 100%;
        }

        .modal-hasil-ujian {
            width: 96vw;
            padding: 20px 18px;
        }
    }
</style>

<div class="validasi-ujian-header">
    <div>
        <h1>Pengesahan Hasil Ujian Tahfizh Semester</h1>

        <div class="periode-panel">
            <span>Periode Aktif</span>
            <span class="periode-dot"></span>

            <strong>
                Semester {{ $semester }}
            </strong>

            <span class="periode-dot"></span>

            <span>
                Tahun Pelajaran
                {{ $tahunPelajaran }}
            </span>
        </div>
    </div>
</div>

@if ($errors->any())
<div
    class="alert-error"
    style="margin-bottom: 16px;">

    <ul style="margin: 0; padding-left: 18px;">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if (!$periodeAktif)
<div
    class="alert-error"
    style="margin-bottom: 16px;">

    Periode akademik aktif belum tersedia.
</div>
@endif

<div class="validasi-stat-grid">
    <a
        href="{{ route(
            'validasi-ujian-tahfizh-semester.index',
            [
                'keyword' => $keyword,
                'status' => 'Menunggu Validasi',
            ]
        ) }}"
        class="
            validasi-stat-card
            stat-menunggu
            {{ $status === 'Menunggu Validasi'
                ? 'active'
                : '' }}
        ">

        <div class="validasi-stat-copy">
            <small>Menunggu Pengesahan</small>
            <strong>{{ $totalMenunggu }}</strong>
        </div>

        <span class="validasi-stat-icon">
            <i class="bi bi-hourglass-split"></i>
        </span>
    </a>

    <a
        href="{{ route(
            'validasi-ujian-tahfizh-semester.index',
            [
                'keyword' => $keyword,
                'status' => 'Disetujui',
            ]
        ) }}"
        class="
            validasi-stat-card
            stat-disetujui
            {{ $status === 'Disetujui'
                ? 'active'
                : '' }}
        ">

        <div class="validasi-stat-copy">
            <small>Sudah Disahkan</small>
            <strong>{{ $totalDisetujui }}</strong>
        </div>

        <span class="validasi-stat-icon">
            <i class="bi bi-check-circle"></i>
        </span>
    </a>
</div>

<form
    action="{{ route(
        'validasi-ujian-tahfizh-semester.index'
    ) }}"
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
        placeholder="Cari nama Muhafizh">

    @if ($keyword !== '')
    <a
        href="{{ route(
            'validasi-ujian-tahfizh-semester.index',
            [
                'status' => $status,
            ]
        ) }}"
        class="btn btn-secondary">

        Reset
    </a>
    @endif
</form>

<div class="validasi-table-card">
    <div class="validasi-table-wrap">
        <table class="table-validasi-ujian">
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>

                    <th style="width: 320px;">
                        Muhafizh
                    </th>

                    <th style="width: 120px;">
                        Total Santri
                    </th>

                    <th style="width: 110px;">
                        Mengikuti
                    </th>

                    <th style="width: 180px;">
                        Tanggal Pengajuan
                    </th>

                    <th style="width: 190px;">
                        Status
                    </th>

                    <th style="width: 155px;">
                        Aksi
                    </th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pengajuan as $item)
                @php
                $kelasStatus =
                $item->status_validasi
                === 'Disetujui'
                ? 'badge-disetujui'
                : 'badge-menunggu';
                @endphp

                <tr>
                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td class="muhafizh-info">
                        <strong>
                            {{ $item->muhafizh
                                    ->nama_muhafizh ?? '-' }}
                        </strong>

                        <small>
                            Pengajuan kolektif satu semester
                        </small>
                    </td>

                    <td class="text-center">
                        {{ $item->jumlah_santri }}
                    </td>

                    <td class="text-center">
                        {{ $item->jumlah_mengikuti }}
                    </td>

                    <td class="text-center">
                        {{ $item->tanggal_pengajuan
                                ? \Carbon\Carbon::parse(
                                    $item->tanggal_pengajuan
                                )->format('d/m/Y H:i')
                                : '-' }}
                    </td>

                    <td class="text-center">
                        <span
                            class="badge-validasi-ujian
                                {{ $kelasStatus }}">

                            {{ $item->status_validasi === 'Menunggu Validasi'
                                ? 'Menunggu Pengesahan'
                                : (
                                    $item->status_validasi === 'Disetujui'
                                        ? 'Disahkan'
                                        : $item->status_validasi
                                ) }}
                        </span>

                        @if (
                        $item->status_validasi
                        === 'Menunggu Validasi'
                        )
                        <small class="status-note">
                            {{ $item->siap_disetujui
                                        ? 'Siap disahkan'
                                        : 'Belum dapat disahkan' }}
                        </small>
                        @endif
                    </td>

                    <td class="text-center">
                        <button
                            type="button"
                            class="btn btn-sm"
                            onclick="openModal(
                                    'modalHasilUjian{{ $item->muhafizh_id }}'
                                )">

                            <i class="bi bi-eye"></i>
                            Lihat Hasil
                        </button>
                    </td>
                </tr>

                @empty
                <tr>
                    <td
                        colspan="7"
                        class="text-center"
                        style="padding: 25px;">

                        Belum ada pengajuan Ujian Tahfizh
                        Semester pada filter ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@foreach ($pengajuan as $item)
<div
    id="modalHasilUjian{{ $item->muhafizh_id }}"
    class="modal-overlay">

    <div class="modal-box modal-hasil-ujian">
        <div class="modal-header">
            <h2>
                Hasil Ujian Tahfizh Semester
            </h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal(
                        'modalHasilUjian{{ $item->muhafizh_id }}'
                    )">

                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="hasil-ujian-summary">
            <div class="hasil-ujian-summary-item">
                <small>Total Santri</small>
                <strong>{{ $item->jumlah_santri }}</strong>
            </div>

            <div class="hasil-ujian-summary-item">
                <small>Mengikuti Ujian</small>
                <strong>{{ $item->jumlah_mengikuti }}</strong>
            </div>

            <div class="hasil-ujian-summary-item">
                <small>Tanpa Susulan</small>
                <strong>{{ $item->jumlah_tanpa_susulan }}</strong>
            </div>

            <div class="hasil-ujian-summary-item">
                <small>Tidak Hadir Susulan</small>
                <strong>
                    {{ $item->jumlah_tidak_hadir_susulan }}
                </strong>
            </div>
        </div>

        @if (
        $item->status_validasi
        === 'Menunggu Validasi'
        )
        <div
            class="pengajuan-warning
                    {{ $item->siap_disetujui
                        ? 'pengajuan-ready'
                        : '' }}">

            <i
                class="bi
                        {{ $item->siap_disetujui
                            ? 'bi-check-circle'
                            : 'bi-exclamation-triangle' }}">
            </i>

            <span>
                @if ($item->siap_disetujui)
                Seluruh data sudah final dan hasil ujian tahfizh
                siap disahkan.
                @elseif (
                $item->jumlah_menunggu_susulan > 0
                )
                Pengesahan belum dapat dilakukan karena masih ada
                {{ $item->jumlah_menunggu_susulan }}
                santri yang menunggu ujian susulan.
                @else
                Pengesahan belum dapat dilakukan karena masih ada
                data yang belum lengkap.
                @endif
            </span>
        </div>
        @endif

        <div class="hasil-ujian-detail-wrap">
            <table class="table-detail-hasil-ujian">
                <thead>
                    <tr>
                        <th style="width: 45px;">No</th>
                        <th>Santri</th>
                        <th>Kelas / Grade</th>
                        <th>Pelaksanaan</th>
                        <th>Hasil / Tindak Lanjut</th>
                        <th>Tanggal</th>
                        <th>Nilai Akhir</th>
                        <th>Predikat</th>
                        <th>Catatan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse (
                    $item->hasil_ujian
                    as $hasil
                    )
                    @php
                    $tidakHadirUjianSusulan =
                    $hasil->tidakHadir()
                    &&
                    $hasil->jenis_pelaksanaan
                    ===
                    \App\Models\UjianTahfizhSemester::JENIS_SUSULAN
                    &&
                    $hasil->tidakMendapatkanSusulan();
                    @endphp

                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>

                        <td class="detail-santri">
                            <strong>
                                {{ $hasil->santri
                                            ->nama_santri ?? '-' }}
                            </strong>

                            <small>
                                NIS:
                                {{ $hasil->santri
                                            ->nis ?? '-' }}
                            </small>
                        </td>

                        <td class="text-center">
                            {{ $hasil->santri
                                        ->kelas
                                        ->nama_kelas ?? '-' }}

                            <span class="detail-subtext">
                                Grade
                                {{ $hasil->santri
                                            ->halaqah
                                            ->grade_halaqah ?? '-' }}
                            </span>
                        </td>

                        <td class="text-center">
                            @if ($hasil->belumLayakUjian())
                            <span
                                class="
                                    badge-pelaksanaan
                                    badge-belum-layak
                                ">

                                Belum Layak Ujian
                            </span>

                            <span class="detail-subtext">
                                Belum memiliki Juz tuntas
                            </span>

                            @elseif ($hasil->mengikutiUjian())
                            <span
                                class="badge-pelaksanaan
                                            {{ $hasil->jenis_pelaksanaan
                                                === \App\Models\UjianTahfizhSemester::JENIS_SUSULAN
                                                    ? 'badge-susulan'
                                                    : 'badge-reguler' }}">

                                {{ $hasil->jenis_pelaksanaan }}
                            </span>
                            @elseif ($tidakHadirUjianSusulan)
                            <span
                                class="badge-pelaksanaan
                                            badge-tidak-hadir-susulan">

                                Tidak Hadir Susulan
                            </span>

                            <span class="detail-subtext">
                                {{ $hasil->alasan_tidak_hadir
                                                ?? '-' }}
                            </span>
                            @else
                            <span
                                class="badge-pelaksanaan
                                            badge-tidak-hadir">

                                Tidak Hadir
                            </span>

                            <span class="detail-subtext">
                                {{ $hasil->alasan_tidak_hadir
                                                ?? '-' }}
                            </span>
                            @endif
                        </td>

                        <td>
                            <div class="detail-text">
                                @if ($hasil->belumLayakUjian())
                                <strong>
                                    Belum memenuhi syarat ujian
                                </strong>

                                <span class="detail-subtext">
                                    Tidak memperoleh nilai karena
                                    belum memiliki Juz hafalan tuntas.
                                </span>

                                @elseif ($hasil->mengikutiUjian())
                                Hafalan:
                                {{ $hasil->jumlah_juz_hafalan
                                                !== null
                                                    ? (float) $hasil
                                                        ->jumlah_juz_hafalan
                                                        . ' Juz'
                                                    : '-' }}

                                <span class="detail-subtext">
                                    Nilai Hafalan:
                                    {{ $hasil->nilai_hafalan ?? '-' }}
                                    •
                                    Tahsin:
                                    {{ $hasil->nilai_tahsin ?? '-' }}
                                </span>

                                <span class="detail-subtext">
                                    Materi:
                                    {{ $hasil->materi_ujian
                                                    ?: '-' }}
                                </span>
                                @else
                                <strong>
                                    {{ $hasil->tindak_lanjut
                                                    ?? '-' }}
                                </strong>

                                @if ($tidakHadirUjianSusulan)
                                <span
                                    class="
                                        detail-subtext
                                        detail-status-merah
                                    ">
                                    Tidak memperoleh nilai
                                </span>
                                @endif

                                @if (
                                $hasil->menungguUjianSusulan()
                                )
                                <span class="detail-subtext">
                                    Rencana susulan:
                                    {{ $hasil->tanggal_ujian_susulan
                                                        ? $hasil
                                                            ->tanggal_ujian_susulan
                                                            ->format('d/m/Y')
                                                        : '-' }}
                                </span>
                                @endif

                                @if ($hasil->keterangan_tidak_hadir)
                                <span class="detail-subtext">
                                    {{ $hasil
                                                        ->keterangan_tidak_hadir }}
                                </span>
                                @endif
                                @endif
                            </div>
                        </td>

                        <td class="text-center">
                            @if ($hasil->belumLayakUjian())
                            -

                            @elseif ($hasil->mengikutiUjian())
                            {{ $hasil->tanggal_ujian
                                            ? $hasil->tanggal_ujian
                                                ->format('d/m/Y')
                                            : '-' }}
                            @elseif (
                            $hasil->tanggal_ujian_susulan
                            )
                            {{ $hasil->tanggal_ujian_susulan
                                            ->format('d/m/Y') }}
                            @else
                            -
                            @endif
                        </td>

                        <td class="text-center">
                            <span class="detail-nilai">
                                {{ $hasil->nilai_akhir !== null
                                            ? number_format(
                                                (float) $hasil->nilai_akhir,
                                                2,
                                                ',',
                                                '.'
                                            )
                                            : '-' }}
                            </span>
                        </td>

                        <td class="text-center">
                            {{ $hasil->predikat ?? '-' }}
                        </td>

                        <td>
                            <div class="detail-text">
                                {{ $hasil->catatan_muhafizh
                                            ?: 'Tidak ada catatan.' }}
                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td
                            colspan="9"
                            class="text-center"
                            style="padding: 22px;">

                            Tidak ada hasil ujian
                            yang ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="modal-actions">
            @if (
            $item->status_validasi
            === 'Menunggu Validasi'
            &&
            $item->siap_disetujui
            )
            <button
                type="button"
                class="btn"
                onclick="
                            closeModal(
                                'modalHasilUjian{{ $item->muhafizh_id }}'
                            );

                            openModal(
                                'modalSetujuiUjian{{ $item->muhafizh_id }}'
                            );
                        ">

                <i class="bi bi-check-circle"></i>
                Sahkan Seluruh Hasil
            </button>
            @endif

            <button
                type="button"
                class="btn btn-secondary"
                onclick="closeModal(
                        'modalHasilUjian{{ $item->muhafizh_id }}'
                    )">

                Tutup
            </button>
        </div>
    </div>
</div>

@if (
$item->status_validasi
=== 'Menunggu Validasi'
&&
$item->siap_disetujui
)
<div
    id="modalSetujuiUjian{{ $item->muhafizh_id }}"
    class="modal-overlay">

    <div class="modal-box modal-setujui-ujian">
        <div class="modal-header">
            <h2>
                Sahkan Seluruh Hasil?
            </h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal(
                            'modalSetujuiUjian{{ $item->muhafizh_id }}'
                        )">

                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="setujui-ujian-content">
            <div class="setujui-ujian-icon">
                <i class="bi bi-check2-circle"></i>
            </div>

            <div class="setujui-ujian-text">
                <p>
                    Seluruh hasil Ujian Tahfizh Semester
                    dari
                    <strong>
                        {{ $item->muhafizh
                                    ->nama_muhafizh ?? '-' }}
                    </strong>
                    akan disahkan sebagai hasil akhir
                    Tahfizh semester ini.
                </p>
            </div>

            <div class="setujui-ujian-warning">
                Setelah disahkan, hasil ujian tahfizh akan menjadi
                nilai akhir santri pada rekap akhir Tahfizh
                semester.
            </div>
        </div>

        <form
            action="{{ route(
                        'validasi-ujian-tahfizh-semester.setujui-semua',
                        $item->muhafizh_id
                    ) }}"
            method="POST"
            class="form-setujui-ujian">

            @csrf
            @method('PUT')

            <input
                type="hidden"
                name="form_source"
                value="setujui_ujian_tahfizh">

            <input
                type="hidden"
                name="muhafizh_id"
                value="{{ $item->muhafizh_id }}">

            <div class="modal-actions">
                <button type="submit" class="btn">
                    Sahkan hasil ujian
                </button>

                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeModal(
                                'modalSetujuiUjian{{ $item->muhafizh_id }}'
                            )">

                    Batal
                </button>
            </div>
        </form>
    </div>
</div>
@endif
@endforeach

<div
    id="oldSetujuiUjianData"
    data-form-source="{{ old('form_source', '') }}"
    data-muhafizh-id="{{ old('muhafizh_id', '') }}"
    hidden>
</div>

<script>
    document.addEventListener(
        'DOMContentLoaded',
        function() {
            const oldData =
                document.getElementById(
                    'oldSetujuiUjianData'
                );

            const oldFormSource =
                oldData?.dataset.formSource ?? '';

            const oldMuhafizhId =
                oldData?.dataset.muhafizhId ?? '';

            if (
                oldFormSource ===
                'setujui_ujian_tahfizh' &&
                oldMuhafizhId
            ) {
                const modalId =
                    'modalSetujuiUjian' +
                    oldMuhafizhId;

                if (
                    document.getElementById(
                        modalId
                    )
                ) {
                    openModal(modalId);
                }
            }
        }
    );
</script>

@endsection