@extends('layouts.app')

@section('title', 'Riwayat Mutasi Grade')

@section('content')

<style>
    .riwayat-mutasi-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .riwayat-mutasi-header h1 {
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
        border-radius: 999px;
        background: #94a3b8;
    }

    .riwayat-info-box {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 18px;
        padding: 12px 14px;
        background: #ecfdf5;
        color: #166534;
        border: 1px solid #a7f3d0;
        border-left: 4px solid #1F6F5F;
        border-radius: 10px;
        font-size: 13px;
        line-height: 1.5;
    }

    .riwayat-info-box i {
        flex: 0 0 auto;
        margin-top: 1px;
        font-size: 17px;
    }

    .riwayat-toolbar {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }

    .riwayat-toolbar input {
        width: 300px;
        max-width: 100%;
        height: 42px;
        padding: 8px 12px;
    }

    .riwayat-table-card {
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .riwayat-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .table-riwayat-mutasi {
        width: 100%;
        min-width: 980px;
        table-layout: fixed;
        border-collapse: collapse;
        font-size: 13px;
    }

    .table-riwayat-mutasi th,
    .table-riwayat-mutasi td {
        padding: 10px 8px;
        border-right: 1px solid #e5e7eb;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
        line-height: 1.3;
    }

    .table-riwayat-mutasi th:last-child,
    .table-riwayat-mutasi td:last-child {
        border-right: none;
    }

    .table-riwayat-mutasi th {
        background: #f8fafc;
        color: #334155;
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }

    .table-riwayat-mutasi tbody tr:last-child td {
        border-bottom: none;
    }

    .table-riwayat-mutasi tbody tr:hover {
        background: #fafafa;
    }

    .table-riwayat-mutasi .col-no {
        width: 4%;
    }

    .table-riwayat-mutasi .col-santri {
        width: 18%;
    }

    .table-riwayat-mutasi .col-kelas {
        width: 7%;
    }

    .table-riwayat-mutasi .col-grade-mutasi {
        width: 22%;
    }

    .table-riwayat-mutasi .col-muhafizh-mutasi {
        width: 28%;
    }

    .table-riwayat-mutasi .col-evaluasi-mutasi {
        width: 21%;
    }

    .text-center {
        text-align: center;
    }

    .mutasi-santri strong {
        display: block;
        margin-bottom: 3px;
        color: #111827;
    }

    .mutasi-santri small {
        color: #64748b;
        font-size: 11px;
    }

    .mutasi-flow {
        display: grid;
        grid-template-columns:
            minmax(0, 1fr) 18px minmax(0, 1fr);
        align-items: center;
        gap: 5px;
    }

    .mutasi-flow-arrow {
        color: #94a3b8;
        font-size: 12px;
        text-align: center;
    }

    .mutasi-target {
        min-width: 0;
        padding: 7px 8px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }

    .mutasi-target strong {
        display: block;
        margin-bottom: 3px;
        color: #111827;
        font-size: 11.5px;
        line-height: 1.25;
        overflow-wrap: anywhere;
    }

    .mutasi-target small {
        display: block;
        color: #64748b;
        font-size: 10px;
        line-height: 1.25;
        overflow-wrap: anywhere;
    }

    .mutasi-target-baru {
        background: #ecfdf5;
        border-color: #86efac;
    }

    .mutasi-santri strong {
        display: block;
        margin-bottom: 3px;
        color: #111827;
        font-size: 12.5px;
        line-height: 1.3;
    }

    .mutasi-santri>small {
        display: block;
        color: #64748b;
        font-size: 10.5px;
    }

    .mutasi-date {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 7px;
        padding: 3px 7px;
        background: #f1f5f9;
        color: #475569;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 600;
    }

    .mutasi-date i {
        color: #1F6F5F;
    }

    .evaluasi-summary {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
    }

    .evaluasi-summary>small {
        color: #64748b;
        font-size: 10.5px;
        line-height: 1.35;
    }

    .validator-inline {
        width: 100%;
        display: flex;
        align-items: flex-start;
        gap: 7px;
        margin-top: 5px;
        padding-top: 7px;
        border-top: 1px dashed #cbd5e1;
    }

    .validator-inline>i {
        flex: 0 0 auto;
        margin-top: 1px;
        color: #1F6F5F;
        font-size: 14px;
    }

    .validator-inline strong {
        display: block;
        color: #334155;
        font-size: 10.5px;
        line-height: 1.3;
    }

    .validator-inline small {
        display: block;
        margin-top: 2px;
        color: #94a3b8;
        font-size: 9.5px;
    }

    .badge-sumber-evaluasi {
        display: inline-flex;
        align-items: center;
        padding: 4px 8px;
        border-radius: 999px;
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
        font-size: 10px;
        font-weight: 800;
    }

    .badge-sumber-lama {
        display: inline-flex;
        align-items: center;
        padding: 4px 8px;
        border-radius: 999px;
        background: #f3f4f6;
        color: #4b5563;
        border: 1px solid #d1d5db;
        font-size: 10px;
        font-weight: 800;
    }

    .evaluasi-summary small {
        color: #64748b;
        font-size: 11px;
        line-height: 1.4;
    }

    .pagination-wrap {
        margin-top: 16px;
    }

    @media (max-width: 760px) {
        .riwayat-mutasi-header {
            flex-direction: column;
        }

        .riwayat-toolbar input {
            width: 100%;
        }
    }

    @media (min-width: 1200px) {
        .riwayat-table-wrap {
            overflow-x: visible;
        }
    }

    @media (max-width: 1199px) {
        .riwayat-table-wrap {
            overflow-x: auto;
        }
    }

    .table-riwayat-mutasi tbody tr {
        height: auto;
    }

    .table-riwayat-mutasi tbody td {
        height: auto;
    }

    .evaluasi-summary {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .badge-sumber-evaluasi,
    .badge-sumber-lama {
        max-width: 100%;
        white-space: normal;
        text-align: center;
    }
</style>

<div class="riwayat-mutasi-header">
    <div>
        <h1>Riwayat Pindah Grade</h1>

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

<form
    action="{{ route('pindah-grade.index') }}"
    method="GET"
    class="riwayat-toolbar">

    <input
        type="text"
        name="keyword"
        value="{{ $keyword }}"
        placeholder="Cari NIS atau nama santri">

    <button type="submit" class="btn">
        Cari
    </button>

    @if ($keyword !== '')
    <a
        href="{{ route('pindah-grade.index') }}"
        class="btn btn-secondary">
        Reset
    </a>
    @endif
</form>

<div class="riwayat-table-card">
    <div class="riwayat-table-wrap">
        <table class="table-riwayat-mutasi">
            <thead>
                <tr>
                    <th class="col-no">
                        No
                    </th>

                    <th class="col-santri">
                        Santri & Tanggal
                    </th>

                    <th class="col-kelas">
                        Kelas
                    </th>

                    <th class="col-grade-mutasi">
                        Perpindahan Grade
                    </th>

                    <th class="col-muhafizh-mutasi">
                        Perpindahan Muhafizh
                    </th>

                    <th class="col-evaluasi-mutasi">
                        Evaluasi & Validator
                    </th>
                </tr>
            </thead>

            <tbody>
                @forelse ($riwayat as $item)
                @php
                $evaluasi = $item->evaluasiGrade;
                @endphp

                <tr>
                    <td class="text-center">
                        {{ $riwayat->firstItem()
                                + $loop->index }}
                    </td>

                    <td class="mutasi-santri">
                        <strong>
                            {{ $item->santri->nama_santri ?? '-' }}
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

                        <div class="mutasi-date">
                            <i class="bi bi-calendar3"></i>

                            <span>
                                {{ $item->tanggal_pindah
                ? \Carbon\Carbon::parse(
                    $item->tanggal_pindah
                )->format('d/m/Y')
                : '-' }}
                            </span>
                        </div>
                    </td>
                    <td class="text-center">
                        {{ $item->kelas
                                ->nama_kelas ?? '-' }}
                    </td>

                    <td>
                        <div class="mutasi-flow">
                            <div class="mutasi-target">
                                <strong>
                                    Grade
                                    {{ $item->halaqahLama
                                            ->grade_halaqah ?? '-' }}
                                </strong>

                                <small>
                                    {{ $item->halaqahLama
                                            ->nama_halaqah ?? '-' }}
                                </small>
                            </div>

                            <div class="mutasi-flow-arrow">
                                <i class="bi bi-arrow-right"></i>
                            </div>

                            <div
                                class="
                                        mutasi-target
                                        mutasi-target-baru
                                    ">

                                <strong>
                                    Grade
                                    {{ $item->halaqahBaru
                                            ->grade_halaqah ?? '-' }}
                                </strong>

                                <small>
                                    {{ $item->halaqahBaru
                                            ->nama_halaqah ?? '-' }}
                                </small>
                            </div>
                        </div>
                    </td>

                    <td>
                        <div class="mutasi-flow">
                            <div class="mutasi-target">
                                <strong>
                                    {{ $item->muhafizhLama
                                            ->nama_muhafizh ?? '-' }}
                                </strong>

                                <small>Muhafizh lama</small>
                            </div>

                            <div class="mutasi-flow-arrow">
                                <i class="bi bi-arrow-right"></i>
                            </div>

                            <div
                                class="
                                        mutasi-target
                                        mutasi-target-baru
                                    ">

                                <strong>
                                    {{ $item->muhafizhBaru
                                            ->nama_muhafizh ?? '-' }}
                                </strong>

                                <small>Muhafizh baru</small>
                            </div>
                        </div>
                    </td>

                    <td>
                        <div class="evaluasi-summary">
                            @if ($evaluasi)
                            <span class="badge-sumber-evaluasi">
                                Evaluasi Semester
                            </span>

                            <small>
                                Semester {{ $evaluasi->semester }}
                                —
                                {{ $evaluasi->tahun_pelajaran }}
                            </small>

                            <small>
                                Rata-rata:
                                {{ $evaluasi->nilai_rata_rata_ziyadah !== null
                    ? number_format(
                        (float) $evaluasi
                            ->nilai_rata_rata_ziyadah,
                        2,
                        ',',
                        '.'
                    )
                    : '-' }}
                            </small>
                            @else
                            <span class="badge-sumber-lama">
                                Data Lama
                            </span>

                            <small>
                                Semester
                                {{ $item->semester ?? '-' }}
                            </small>

                            <small>
                                Nilai
                                {{ $item->nilai_evaluasi ?? '-' }}
                            </small>
                            @endif

                            <div class="validator-inline">
                                <i class="bi bi-person-check"></i>

                                <div>
                                    <strong>
                                        {{ $item->pembuat->name
                        ?? 'Waka Tahfizh' }}
                                    </strong>

                                    <small>
                                        Validator Waka Tahfizh
                                    </small>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td
                        colspan="6"
                        class="text-center"
                        style="padding: 25px;">
                        Belum ada riwayat Pindah Grade.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($riwayat->hasPages())
<div class="pagination-wrap">
    {{ $riwayat->links() }}
</div>
@endif

@endsection