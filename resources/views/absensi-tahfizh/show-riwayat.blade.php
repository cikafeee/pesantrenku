@extends('layouts.app')

@section('title', 'Detail Riwayat Absensi Tahfizh')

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

    .detail-summary-section {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 22px;
        align-items: start;
    }

    .detail-table-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        align-self: start;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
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
        border: none;
        border-bottom: 1px solid #edf2f7;
        padding: 11px 16px;
        font-size: 14px;
        vertical-align: middle;
    }

    .detail-mini-table tr:last-child th,
    .detail-mini-table tr:last-child td {
        border-bottom: none;
    }

    .detail-mini-table th {
        width: 36%;
        background: #ffffff;
        color: #475569;
        text-align: left;
        font-weight: 400;
        white-space: nowrap;
    }

    .detail-mini-table td {
        background: #ffffff;
        color: #111827;
        font-weight: 400;
    }

    .summary-inline-table {
        width: 100%;
        border-collapse: collapse;
    }

    .summary-inline-table th,
    .summary-inline-table td {
        border: none;
        border-bottom: 1px solid #edf2f7;
        padding: 11px 16px;
        font-size: 14px;
        vertical-align: middle;
    }

    .summary-inline-table tr:last-child th,
    .summary-inline-table tr:last-child td {
        border-bottom: none;
    }

    .summary-inline-table th {
        width: 22%;
        background: #ffffff;
        color: #475569;
        text-align: left;
        font-weight: 400;
        white-space: nowrap;
    }

    .summary-inline-table td {
        width: 28%;
        background: #ffffff;
        color: #111827;
        font-weight: 400;
    }

    @media (max-width: 900px) {
        .detail-summary-section {
            grid-template-columns: 1fr;
        }
    }

    .table-detail-absensi th,
    .table-detail-absensi td {
        font-size: 13px;
        vertical-align: middle;
        padding: 8px 10px;
    }

    .text-center {
        text-align: center;
    }

    .text-left {
        text-align: left;
    }

    .badge-absensi {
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

    /* .badge-hadir {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .badge-izin {
        background: #dbeafe;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .badge-sakit {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .badge-alpa {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    } */

    @media (max-width: 900px) {
        .detail-summary-section {
            grid-template-columns: 1fr;
        }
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

    .badge-hadir {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .badge-izin {
        background: #dbeafe;
        color: #1d4ed8;
        border: 1px solid #93c5fd;
    }

    .badge-sakit {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fcd34d;
    }

    .badge-alpa {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    .badge-belum-diisi {
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #cbd5e1;
    }

    .badge-belum-lengkap {
        background: #fff7ed;
        color: #9a3412;
        border: 1px solid #fdba74;
    }

    .session-cell {
        min-width: 125px;
        text-align: center;
    }

    .session-cell-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
    }

    .session-source-note {
        display: block;
        max-width: 125px;
        color: #64748b;
        font-size: 10px;
        line-height: 1.3;
        white-space: normal;
    }

    .table-detail-absensi {
        width: 100%;
        min-width: 1250px;
    }

    .table-detail-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .session-status-text {
        color: #374151;
        font-size: 13px;
        font-weight: 400;
        line-height: 1.4;
    }
</style>

<div class="page-header-action">
    <div class="page-title-block">
        <h1>Detail Riwayat Absensi Tahfizh</h1>

        <div class="periode-panel">
            <span class="periode-label">Periode Aktif</span>
            <span class="periode-dot"></span>
            <strong>Semester {{ $semester ?? '-' }}</strong>
            <span class="periode-dot"></span>
            <small>Tahun Pelajaran {{ $tahunPelajaran ?? '-' }}</small>
        </div>
    </div>

    <a href="{{ route('absensi-tahfizh.riwayat', [
    'tanggal_awal' => request('tanggal_awal'),
    'tanggal_akhir' => request('tanggal_akhir'),
    'muhafizh_id' => request('filter_muhafizh_id'),
    'grade_halaqah' => request('filter_grade_halaqah'),
        ]) }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="detail-summary-section">
    <div class="detail-table-card">
        <h3>Informasi Absensi</h3>

        <table class="detail-mini-table">
            <tr>
                <th>Tanggal</th>

                <td>
                    {{ \Carbon\Carbon::parse(
                $tanggal
            )->format('d/m/Y') }}
                </td>
            </tr>

            <tr>
                <th>Sesi</th>

                <td>
                    3 sesi:
                    Subuh, Ashar, dan Isya
                </td>
            </tr>

            <tr>
                <th>Muhafizh</th>

                <td>
                    @if ($role === 'muhafizh')
                    {{ Auth::user()
                    ->muhafizh
                    ->nama_muhafizh
                    ?? '-' }}

                    @elseif (
                    ($muhafizhDipilih
                    ?? collect())
                    ->count() === 1
                    )
                    {{ $muhafizhDipilih
                    ->first() }}

                    @elseif (
                    ($muhafizhDipilih
                    ?? collect())
                    ->count() > 1
                    )
                    Beberapa Muhafizh

                    @else
                    -
                    @endif
                </td>
            </tr>

            <tr>
                <th>Halaqah/Grade</th>

                <td>
                    @if ($halaqahDipilih)
                    {{ $halaqahDipilih
                    ->nama_halaqah }}

                    -
                    Grade
                    {{ $halaqahDipilih
                    ->grade_halaqah }}

                    @elseif (
                    ($halaqahDipilihDariData
                    ?? collect())
                    ->count() === 1
                    )
                    @php
                    $halaqahInfo =
                    $halaqahDipilihDariData
                    ->first();
                    @endphp

                    {{ $halaqahInfo[
                    'nama_halaqah'
                ] }}

                    -
                    Grade
                    {{ $halaqahInfo[
                    'grade_halaqah'
                ] }}

                    @elseif (
                    ($halaqahDipilihDariData
                    ?? collect())
                    ->count() > 1
                    )
                    Beberapa Halaqah/Grade

                    @else
                    -
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="detail-table-card">
        <h3>Ringkasan Absensi</h3>

        <table class="summary-inline-table">
            <tr>
                <th>
                    Santri Binaan
                </th>

                <td>
                    {{ $totalSantri }}
                </td>

                <th>
                    Total Hadir
                </th>

                <td>
                    {{ $totalHadir }} santri
                </td>
            </tr>

            <tr>
                <th>
                    Izin
                </th>

                <td>
                    {{ $totalIzin }}
                </td>

                <th>
                    Sakit
                </th>

                <td>
                    {{ $totalSakit }}
                </td>
            </tr>

            <tr>
                <th>
                    Alpa
                </th>

                <td>
                    {{ $totalAlpa }}
                </td>

                <th>
                    Tidak Hadir
                </th>

                <td>
                    {{ $totalTidakHadir }}
                </td>
            </tr>
        </table>
    </div>
</div>

<div class="table-detail-wrapper">
    <table class="table-detail-absensi">
        <thead>
            <tr>
                <th
                    class="text-center"
                    style="width:60px;">

                    No
                </th>

                <th class="text-center">
                    NIS
                </th>

                <th>
                    Nama Santri
                </th>

                <th class="text-center">
                    Kelas
                </th>

                <th class="text-center">
                    Grade
                </th>

                @if ($role === 'waka_tahfizh')
                <th>
                    Muhafizh
                </th>
                @endif

                @foreach (
                $sesiHalaqahList
                as $sesi
                )
                <th class="text-center">
                    {{ $sesi }}
                </th>
                @endforeach

                <th class="text-center">
                    Kehadiran
                </th>
            </tr>
        </thead>

        <tbody>
            @forelse (
            $detailAbsensi
            as $item
            )
            @php
            $santri = $item['santri'];
            @endphp

            <tr>
                <td class="text-center">
                    {{ $loop->iteration }}
                </td>

                <td class="text-center">
                    {{ str_pad(
                            $santri->nis,
                            7,
                            '0',
                            STR_PAD_LEFT
                        ) }}
                </td>

                <td>
                    {{ $santri
                            ->nama_santri }}
                </td>

                <td class="text-center">
                    {{ $santri
                            ->kelas
                            ->nama_kelas
                            ?? '-' }}
                </td>

                <td class="text-center">
                    {{ $santri
                            ->halaqah
                            ->grade_halaqah
                            ?? '-' }}
                </td>

                @if (
                $role
                === 'waka_tahfizh'
                )
                <td>
                    {{ $santri
                                ->muhafizh
                                ->nama_muhafizh
                                ?? '-' }}
                </td>
                @endif

                @foreach (
                $sesiHalaqahList
                as $sesi
                )
                @php
                $absenSesi =
                $item['sesi']
                ->get($sesi);

                $statusSesi =
                $absenSesi
                ->status_absensi
                ?? 'Belum Diisi';
                @endphp

                <td class="session-cell">
                    <span class="session-status-text">
                        {{ $statusSesi }}
                    </span>
                </td>
                @endforeach

                <td class="text-center">
                    <strong>
                        {{ $item[
                                'jumlah_hadir'
                            ] }}
                        /
                        {{ $item[
                                'jumlah_sesi'
                            ] }}
                    </strong>

                    <div
                        class="
                                session-source-note
                            ">

                        {{ $item[
                                'jumlah_terisi'
                            ] }}
                        dari
                        {{ $item[
                                'jumlah_sesi'
                            ] }}
                        sesi terisi
                    </div>
                </td>
            </tr>

            @empty
            <tr>
                <td
                    colspan="{{ $role
                            === 'waka_tahfizh'
                                ? 10
                                : 9 }}"
                    class="text-center">

                    Data santri tidak ditemukan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection