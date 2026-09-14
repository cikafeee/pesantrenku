@extends('layouts.app')

@section('title', 'Absensi Tahfizh')

@section('content')
@php
$role = strtolower(Auth::user()->role ?? '');
@endphp
<style>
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
        min-width: 135px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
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

    .summary-filter-card:hover {
        background: #dbeafe;
        border-color: #60a5fa;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.12);
    }

    .summary-filter-card.active {
        background: #dcfce7;
        border-color: #34d399;
        box-shadow: 0 4px 10px rgba(22, 163, 74, 0.15);
    }

    .badge-setoran {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
    }

    .badge-sudah-setoran {
        background: #dcfce7;
        color: #166534;
    }

    .badge-belum-setoran {
        background: #fee2e2;
        color: #991b1b;
    }

    .table-absensi-tahfizh {
        font-size: 13px;
        width: 100%;
        table-layout: fixed;
    }

    .table-absensi-tahfizh th,
    .table-absensi-tahfizh td {
        padding: 8px 10px;
        vertical-align: middle;
    }

    .table-absensi-tahfizh th {
        white-space: nowrap;
    }

    .table-absensi-tahfizh .text-center {
        text-align: center;
    }

    .table-absensi-tahfizh .text-left {
        text-align: left;
    }

    .absensi-filter {
        display: grid;
        gap: 14px;
        margin-bottom: 0;
    }

    .absensi-filter-row {
        display: flex;
        align-items: flex-end;
        gap: 12px;
        flex-wrap: wrap;
    }

    .absensi-filter-row.data-wajib {
        margin-bottom: 2px;
    }

    .absensi-filter-row.filter-santri {
        align-items: flex-end;
    }

    .absensi-filter-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .absensi-filter-field.field-date {
        width: 210px;
    }

    .absensi-filter-field.field-session {
        width: 190px;
    }

    .absensi-filter-field.field-kelas {
        width: 280px;
    }

    .absensi-filter-field.field-halaqah {
        width: 280px;
    }

    .absensi-filter-field input,
    .absensi-filter-field select {
        width: 100%;
        height: 42px;
    }

    .absensi-filter-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        height: 42px;
        margin-top: 0;
    }

    .absensi-filter-actions .btn-filter-absensi {
        height: 42px;
    }

    .absensi-filter input,
    .absensi-filter select {
        height: 42px;
        padding: 8px 12px;
        font-size: 14px;
        max-width: none;
    }

    .absensi-filter button.btn-filter-absensi,
    .absensi-filter a.btn-filter-absensi {
        height: 41px;
        min-width: auto;
        padding: 8px 14px;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }

    .absensi-kegiatan-panel {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-left: 5px solid #0f766e;
        border-radius: 12px;
        padding: 16px 18px 14px;
        margin-bottom: 18px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }

    .absensi-kegiatan-header {
        margin-bottom: 14px;
    }

    .absensi-kegiatan-header h3 {
        margin: 0 0 5px;
        color: #111827;
        font-size: 18px;
        font-weight: 800;
    }

    .absensi-kegiatan-header p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.45;
    }

    .absensi-filter-section-title {
        width: 100%;
        margin: 4px 0 -2px;
        color: #0f766e;
        font-size: 13px;
        font-weight: 800;
    }

    .absensi-filter-field {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .absensi-filter-field label {
        color: #374151;
        font-size: 13px;
        font-weight: 700;
    }

    .absensi-filter-field label span {
        color: #dc2626;
    }

    .absensi-filter-field small {
        color: #64748b;
        font-size: 12px;
        line-height: 1.35;
    }

    .absensi-filter-actions {
        display: flex;
        align-items: flex-end;
        gap: 8px;
        padding-top: 23px;
    }

    @media (max-width: 800px) {
        .absensi-filter-row {
            flex-direction: column;
            align-items: stretch;
        }

        .absensi-filter-field,
        .absensi-filter-actions,
        .absensi-filter input,
        .absensi-filter select,
        .absensi-filter button.btn-filter-absensi,
        .absensi-filter a.btn-filter-absensi {
            width: 100% !important;
        }

        .absensi-filter-actions {
            height: auto;
            flex-direction: column;
            align-items: stretch;
        }
    }

    .status-locked {
        background: #ecfdf5;
        color: #166534;
        border-color: #bbf7d0;
        font-weight: 600;
        cursor: not-allowed;
    }

    .status-note {
        display: block;
        margin-top: 4px;
        color: #6b7280;
        font-size: 12px;
    }

    .text-center {
        text-align: center;
    }

    .text-left {
        text-align: left;
    }

    .table-compact th,
    .table-compact td {
        vertical-align: middle;
    }

    .table-absensi-tahfizh .text-left {
        text-align: left;
    }

    .table-absensi-tahfizh th,
    .table-absensi-tahfizh td {
        padding: 8px 10px;
        vertical-align: middle;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .table-absensi-tahfizh th:nth-child(1),
    .table-absensi-tahfizh td:nth-child(1) {
        width: 5%;
    }

    .table-absensi-tahfizh th:nth-child(2),
    .table-absensi-tahfizh td:nth-child(2) {
        width: 10%;
    }

    .table-absensi-tahfizh th:nth-child(3),
    .table-absensi-tahfizh td:nth-child(3) {
        width: 24%;
    }

    .table-absensi-tahfizh th:nth-child(4),
    .table-absensi-tahfizh td:nth-child(4) {
        width: 7%;
    }

    .table-absensi-tahfizh th:nth-child(5),
    .table-absensi-tahfizh td:nth-child(5) {
        width: 7%;
    }

    .table-absensi-tahfizh th:nth-child(6),
    .table-absensi-tahfizh td:nth-child(6) {
        width: 22%;
    }

    .table-absensi-tahfizh th:nth-child(7),
    .table-absensi-tahfizh td:nth-child(7) {
        width: 12%;
    }

    .table-absensi-tahfizh th:nth-child(8),
    .table-absensi-tahfizh td:nth-child(8) {
        width: 13%;
    }

    .table-absensi-tahfizh select {
        width: 100%;
        max-width: 100%;
        font-size: 13px;
    }

    .table-absensi-tahfizh td:nth-child(3),
    .table-absensi-tahfizh td:nth-child(6) {
        white-space: normal;
    }

    .table-absensi-tahfizh th:nth-child(8),
    .table-absensi-tahfizh td:nth-child(8) {
        width: 13%;
        overflow: visible;
        text-overflow: unset;
        white-space: nowrap;
    }

    .table-absensi-tahfizh td:nth-child(8) .badge-setoran {
        max-width: none;
        white-space: nowrap;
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

    .alert-success-soft {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
        border-left: 5px solid #10b981;
        padding: 12px 14px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 16px;
        line-height: 1.45;
    }

    .modal-confirm-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 18px;
    }

    .modal-confirm-box {
        width: 100%;
        max-width: 420px;
        background: #ffffff;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.22);
        border: 1px solid #e5e7eb;
    }

    .modal-confirm-box h3 {
        margin: 0 0 10px 0;
        color: #111827;
        font-size: 20px;
        font-weight: 800;
    }

    .modal-confirm-box p {
        margin: 0;
        color: #374151;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.5;
    }

    .modal-confirm-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 22px;
    }

    .badge-belum-diisi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 9px;
        border-radius: 8px;
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #cbd5e1;
        font-size: 12px;
        font-weight: 700;
    }

    .status-auto-wrap {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .status-auto-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 9px;
        border-radius: 8px;
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
        font-size: 12px;
        font-weight: 800;
    }

    .status-auto-note {
        color: #047857;
        font-size: 10.5px;
        line-height: 1.3;
        text-align: center;
    }

    .setoran-breakdown {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        flex-wrap: wrap;
    }

    .badge-setoran-ziyadah {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .badge-setoran-murajaah {
        background: #dbeafe;
        color: #1e40af;
        border: 1px solid #bfdbfe;
    }
</style>

<div class="page-header-action" style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; margin-bottom:18px;">
    <div class="page-title-block">
        <h1>Absensi Tahfizh</h1>

        <div class="periode-panel">
            <span class="periode-label">Periode Aktif</span>
            <span class="periode-dot"></span>
            <strong>Semester {{ $semester ?? '-' }}</strong>
            <span class="periode-dot"></span>
            <small>Tahun Pelajaran {{ $tahunPelajaran ?? '-' }}</small>
        </div>
    </div>

    <a href="{{ route('absensi-tahfizh.riwayat') }}" class="btn btn-secondary">
        Riwayat Absensi
    </a>
</div>

@if (session('success'))
<div class="alert-success-soft">
    {{ session('success') }}
</div>
@endif

<div class="absensi-kegiatan-panel">
    <div class="absensi-kegiatan-header">
        <h3>Data Kegiatan Absensi</h3>
        <p>
            Tentukan tanggal kegiatan dan sesi absensi sebelum melakukan absensi.
            Absensi disimpan berdasarkan tanggal dan sesi halaqah yang dipilih.
        </p>
    </div>

    <form id="filterAbsensiForm" action="{{ route('absensi-tahfizh.index') }}" method="GET" class="absensi-filter">
        <div class="absensi-filter-section-title">
            Data Wajib Absensi
        </div>

        <div class="absensi-filter-row data-wajib">
            <div class="absensi-filter-field field-date">
                <label for="filter_tanggal">Tanggal Kegiatan <span>*</span></label>
                <input
                    type="date"
                    name="tanggal"
                    id="filter_tanggal"
                    value="{{ $tanggal }}"
                    required>
            </div>

            <div class="absensi-filter-field field-session">
                <label for="filter_sesi_halaqah">Sesi Absensi <span>*</span></label>
                <select name="sesi_halaqah" id="filter_sesi_halaqah" required>
                    @foreach ($sesiHalaqahList as $sesi)
                    <option value="{{ $sesi }}" {{ $sesi_halaqah === $sesi ? 'selected' : '' }}>
                        {{ $sesi }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="absensi-filter-section-title">
            Filter Daftar Santri
        </div>

        <div class="absensi-filter-row filter-santri">
            <div class="absensi-filter-field field-kelas">
                @php
                $kelasTerurut = $kelas
                ->sortBy(
                'nama_kelas',
                SORT_NATURAL | SORT_FLAG_CASE
                )
                ->values();
                @endphp

                <select name="kelas_id" id="filter_kelas_id">
                    <option value="">Semua Kelas</option>

                    @foreach ($kelasTerurut as $k)
                    <option
                        value="{{ $k->id_kelas }}"
                        {{ $kelas_id == $k->id_kelas ? 'selected' : '' }}>
                        {{ $k->nama_kelas }}
                    </option>
                    @endforeach
                </select>
            </div>

            @if ($role === 'waka_tahfizh')
            <div class="absensi-filter-field field-halaqah">
                <label for="filter_halaqah_id">Filter Halaqah</label>
                <select name="halaqah_id" id="filter_halaqah_id" {{ !$kelas_id ? 'disabled' : '' }}>
                    <option value="">
                        {{ $kelas_id ? 'Semua Halaqah' : 'Pilih kelas terlebih dahulu' }}
                    </option>

                    @foreach ($halaqah as $h)
                    <option value="{{ $h->id_halaqah }}" {{ $halaqah_id == $h->id_halaqah ? 'selected' : '' }}>
                        {{ $h->nama_halaqah }} - Grade {{ $h->grade_halaqah }}
                    </option>
                    @endforeach
                </select>
            </div>
            @endif

            <div class="absensi-filter-actions">
                <button type="submit" class="btn btn-filter-absensi">
                    Tampilkan
                </button>

                @if ($kelas_id || (in_array($role, ['pengasuhan', 'waka_tahfizh']) && $halaqah_id))
                <a href="{{ route('absensi-tahfizh.index') }}" class="btn btn-secondary btn-filter-absensi">
                    Reset
                </a>
                @endif
            </div>
        </div>
    </form>
</div>

@if ($tanggal)

@if ($role === 'muhafizh')
<div class="summary-grid">
    <div class="summary-card">
        <strong>Total Santri</strong>
        <span>{{ $totalSantri }}</span>
    </div>

    <div
        class="summary-card summary-filter-card"
        data-filter-type="setoran"
        data-filter-value="belum">

        <strong>Belum Setoran</strong>
        <span>{{ $totalBelumSetoran }}</span>
    </div>

    <div
        class="summary-card summary-filter-card"
        data-filter-type="status"
        data-filter-value="Izin">

        <strong>Izin</strong>
        <span>{{ $totalIzin }}</span>
    </div>

    <div
        class="summary-card summary-filter-card"
        data-filter-type="status"
        data-filter-value="Sakit">

        <strong>Sakit</strong>
        <span>{{ $totalSakit }}</span>
    </div>

    <div
        class="summary-card summary-filter-card"
        data-filter-type="status"
        data-filter-value="Alpa">

        <strong>Alpa</strong>
        <span>{{ $totalAlfa }}</span>
    </div>
</div>
@endif

@if ($role === 'waka_tahfizh')
<div
    style="
        background:#eff6ff;
        color:#1d4ed8;
        border:1px solid #bfdbfe;
        padding:10px 12px;
        border-radius:8px;
        margin-bottom:14px;
    ">

    Mode Waka Tahfizh:
    data absensi tahfizh hanya dapat dilihat
    dan tidak dapat diubah.
</div>
@endif

<form action="{{ route('absensi-tahfizh.store') }}" method="POST" id="formSimpanAbsensiTahfizh">
    @csrf

    <input type="hidden" name="tanggal" value="{{ $tanggal }}">
    <input type="hidden" name="sesi_halaqah" value="{{ $sesi_halaqah }}">
    <input type="hidden" name="kelas_id" value="{{ $kelas_id }}">
    <input type="hidden" name="halaqah_id" value="{{ in_array($role, ['pengasuhan', 'waka_tahfizh']) ? $halaqah_id : '' }}">

    <table class="table-absensi-tahfizh">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th class="text-center">NIS</th>
                <th class="text-left">Nama Santri</th>
                <th class="text-center">Kelas</th>
                <th class="text-center">Grade</th>
                <th class="text-left">Muhafizh</th>
                <th class="text-center">Status Absensi</th>
                <th class="text-center">Setoran Hari Ini</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($santri as $item)
            @php
            $absen =
            $absensiHariIni->get(
            $item->id_santri
            );

            $setoranSantri =
            $setoranHariIni->get(
            $item->id_santri,
            collect()
            );

            $jumlahZiyadah =
            $setoranSantri
            ->where(
            'jenis_setoran',
            'Ziyadah'
            )
            ->count();

            $jumlahMurajaah =
            $setoranSantri
            ->where(
            'jenis_setoran',
            "Muraja'ah"
            )
            ->count();

            $jumlahSetoran =
            $setoranSantri->count();

            $sudahSetoran =
            $jumlahSetoran > 0;

            $statusAbsensi =
            $absen->status_absensi
            ?? '';

            $statusTampilan =
            $statusAbsensi
            ?: 'Belum Diisi';

            $hadirOtomatis =
            $absen
            &&
            $absen->sumber_absensi
            === 'Otomatis Setoran';
            @endphp

            <tr
                class="absensi-row"
                data-status="{{ $statusTampilan }}"
                data-setoran="{{ $sudahSetoran
                    ? 'sudah'
                    : 'belum' }}"
                data-ziyadah="{{ $jumlahZiyadah > 0
                    ? 'ada'
                    : 'tidak' }}"
                data-murajaah="{{ $jumlahMurajaah > 0
                    ? 'ada'
                    : 'tidak' }}">

                <td class="text-center">
                    <input type="hidden" name="santri_id[]" value="{{ $item->id_santri }}">
                    {{ $loop->iteration }}
                </td>
                <td class="text-center">{{ str_pad($item->nis, 7, '0', STR_PAD_LEFT) }}</td>
                <td class="text-left">{{ $item->nama_santri }}</td>
                <td class="text-center">{{ $item->kelas->nama_kelas ?? '-' }}</td>
                <td class="text-center">{{ $item->halaqah->grade_halaqah ?? '-' }}</td>
                <td class="text-left">{{ $item->muhafizh->nama_muhafizh ?? '-' }}</td>
                <td class="text-center">
                    @if ($role === 'waka_tahfizh')
                    @if ($statusTampilan === 'Belum Diisi')
                    <span class="badge-belum-diisi">
                        Belum Diisi
                    </span>
                    @else
                    <span
                        class="{{ $hadirOtomatis
                    ? 'status-auto-badge'
                    : 'badge-absensi' }}">

                        {{ $statusTampilan }}
                    </span>
                    @endif

                    @elseif ($hadirOtomatis)
                    <div class="status-auto-wrap">
                        <span class="status-auto-badge">
                            Hadir
                        </span>

                        <small class="status-auto-note">
                            Otomatis dari setoran
                            sesi {{ $sesi_halaqah }}
                        </small>
                    </div>

                    @else
                    <select
                        name="status_absensi[
                {{ $item->id_santri }}
            ]"
                        required>

                        <option
                            value=""
                            {{ $statusAbsensi === ''
                    ? 'selected'
                    : '' }}>
                            Belum Diisi
                        </option>

                        <option
                            value="Hadir"
                            {{ $statusAbsensi === 'Hadir'
                    ? 'selected'
                    : '' }}>
                            Hadir
                        </option>

                        <option
                            value="Izin"
                            {{ $statusAbsensi === 'Izin'
                    ? 'selected'
                    : '' }}>
                            Izin
                        </option>

                        <option
                            value="Sakit"
                            {{ $statusAbsensi === 'Sakit'
                    ? 'selected'
                    : '' }}>
                            Sakit
                        </option>

                        <option
                            value="Alpa"
                            {{ $statusAbsensi === 'Alpa'
                    ? 'selected'
                    : '' }}>
                            Alpa
                        </option>
                    </select>
                    @endif
                </td>
                <td style="text-align: center;">
                    <div class="setoran-breakdown">
                        @if ($jumlahZiyadah > 0)
                        <span
                            class="
                    badge-setoran
                    badge-setoran-ziyadah
                ">

                            Ziyadah {{ $jumlahZiyadah }}x
                        </span>
                        @endif

                        @if ($jumlahMurajaah > 0)
                        <span
                            class="
                    badge-setoran
                    badge-setoran-murajaah
                ">

                            Muraja’ah {{ $jumlahMurajaah }}x
                        </span>
                        @endif

                        @if (!$sudahSetoran)
                        <span
                            class="
                    badge-setoran
                    badge-belum-setoran
                ">

                            Belum Setoran
                        </span>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">
                    Tidak ada data santri pada filter absensi yang dipilih.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if ($santri->count() > 0 && $role === 'muhafizh')
    <br>
    <button type="submit" class="btn" id="btnSimpanAbsensiTahfizh">
        Simpan Absensi
    </button>
    @endif
</form>

<div id="modalKonfirmasiSimpanAbsensi" class="modal-confirm-overlay" style="display:none;">
    <div class="modal-confirm-box">
        <h3>Konfirmasi Simpan Absensi</h3>

        <p>
            Simpan absensi tahfizh sesi
            <strong>{{ $sesi_halaqah ?? '-' }}</strong>
            pada tanggal
            <strong>{{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}</strong>?
        </p>

        <div class="modal-confirm-actions">
            <button type="button" class="btn" id="btnYaSimpanAbsensi">
                Ya
            </button>

            <button type="button" class="btn btn-secondary" id="btnBatalSimpanAbsensi">
                Batal
            </button>
        </div>
    </div>
</div>
@else
<p>Pilih tanggal untuk menampilkan absensi.</p>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterAbsensiForm');
        const tanggalInput = document.getElementById('filter_tanggal');
        const kelasSelect = document.getElementById('filter_kelas_id');
        const halaqahSelect = document.getElementById('filter_halaqah_id');

        // /* Reset pilihan halaqah pas kelas diganti */
        // if (kelasSelect) {
        //     kelasSelect.addEventListener('change', function() {
        //         if (halaqahSelect) {
        //             halaqahSelect.value = '';
        //         }
        //     });
        // }

        /* =========================================================
        FILTER HALAQAH BERDASARKAN KELAS
        ========================================================= */
        if (kelasSelect && halaqahSelect) {
            kelasSelect.addEventListener('change', function() {
                const kelasId = this.value;

                /* Reset halaqah */
                halaqahSelect.innerHTML = '';
                halaqahSelect.disabled = true;

                /* Belum memilih kelas */
                if (!kelasId) {
                    halaqahSelect.innerHTML =
                        '<option value="">Pilih kelas terlebih dahulu</option>';

                    return;
                }

                /* Sedang mengambil data */
                halaqahSelect.innerHTML =
                    '<option value="">Memuat halaqah...</option>';

                fetch('/get-halaqah-by-kelas/' + kelasId)
                    .then(function(response) {
                        if (!response.ok) {
                            throw new Error('Gagal mengambil data halaqah.');
                        }

                        return response.json();
                    })
                    .then(function(data) {
                        halaqahSelect.innerHTML = '';

                        /* Tidak ada halaqah */
                        if (data.length === 0) {
                            halaqahSelect.innerHTML =
                                '<option value="">Belum ada halaqah pada kelas ini</option>';

                            halaqahSelect.disabled = true;

                            return;
                        }

                        /* Pilihan default */
                        const defaultOption =
                            document.createElement('option');

                        defaultOption.value = '';
                        defaultOption.textContent = 'Semua Halaqah';

                        halaqahSelect.appendChild(defaultOption);

                        /* Isi halaqah sesuai kelas */
                        data.forEach(function(item) {
                            const option =
                                document.createElement('option');

                            option.value =
                                item.id_halaqah;

                            option.textContent =
                                item.nama_halaqah +
                                ' - Grade ' +
                                item.grade_halaqah;

                            halaqahSelect.appendChild(option);
                        });

                        /* Aktifkan dropdown */
                        halaqahSelect.disabled = false;
                    })
                    .catch(function() {
                        halaqahSelect.innerHTML =
                            '<option value="">Gagal memuat halaqah</option>';

                        halaqahSelect.disabled = true;
                    });
            });
        }

        /* Filter tabel dari card ringkasan */
        const summaryCards = document.querySelectorAll('.summary-filter-card');
        const absensiRows = document.querySelectorAll('.absensi-row');

        let activeFilterType = null;
        let activeFilterValue = null;

        summaryCards.forEach(function(card) {
            card.addEventListener('click', function() {
                const filterType = card.dataset.filterType;
                const filterValue = card.dataset.filterValue;

                const isSameFilter =
                    activeFilterType === filterType &&
                    activeFilterValue === filterValue;

                summaryCards.forEach(function(item) {
                    item.classList.remove('active');
                });

                /* reset filter */
                if (isSameFilter) {
                    activeFilterType = null;
                    activeFilterValue = null;

                    absensiRows.forEach(function(row) {
                        row.style.display = '';
                    });

                    return;
                }

                activeFilterType = filterType;
                activeFilterValue = filterValue;

                card.classList.add('active');

                absensiRows.forEach(function(row) {
                    const rowValue = row.dataset[filterType];

                    if (rowValue === filterValue) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });

        const formSimpanAbsensi = document.getElementById('formSimpanAbsensiTahfizh');
        const modalKonfirmasiSimpan = document.getElementById('modalKonfirmasiSimpanAbsensi');
        const btnYaSimpanAbsensi = document.getElementById('btnYaSimpanAbsensi');
        const btnBatalSimpanAbsensi = document.getElementById('btnBatalSimpanAbsensi');

        let bolehSubmitAbsensi = false;

        if (formSimpanAbsensi && modalKonfirmasiSimpan) {
            formSimpanAbsensi.addEventListener('submit', function(event) {
                if (!bolehSubmitAbsensi) {
                    event.preventDefault();
                    modalKonfirmasiSimpan.style.display = 'flex';
                }
            });
        }

        if (btnBatalSimpanAbsensi && modalKonfirmasiSimpan) {
            btnBatalSimpanAbsensi.addEventListener('click', function() {
                modalKonfirmasiSimpan.style.display = 'none';
            });
        }

        if (btnYaSimpanAbsensi && formSimpanAbsensi) {
            btnYaSimpanAbsensi.addEventListener('click', function() {
                bolehSubmitAbsensi = true;
                btnYaSimpanAbsensi.disabled = true;
                btnYaSimpanAbsensi.textContent = 'Menyimpan...';
                formSimpanAbsensi.submit();
            });
        }

        if (modalKonfirmasiSimpan) {
            modalKonfirmasiSimpan.addEventListener('click', function(event) {
                if (event.target === modalKonfirmasiSimpan) {
                    modalKonfirmasiSimpan.style.display = 'none';
                }
            });
        }
    });
</script>
@endpush