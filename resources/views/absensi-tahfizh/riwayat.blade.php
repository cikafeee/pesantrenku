@extends('layouts.app')

@section('title', 'Riwayat Absensi Tahfizh')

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

    .filter-row {
        display: flex;
        gap: 10px;
        align-items: flex-end;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .filter-row input,
    .filter-row select {
        height: 38px;
        padding: 7px 10px;
        font-size: 14px;
        max-width: none;
    }

    .filter-row input[name="tanggal_awal"],
    .filter-row input[name="tanggal_akhir"] {
        width: 165px;
    }

    .filter-row select[name="kelas_id"] {
        width: 230px;
    }

    .filter-row select[name="halaqah_id"] {
        width: 230px;
    }

    .table-riwayat-absensi th,
    .table-riwayat-absensi td {
        font-size: 13px;
        vertical-align: middle;
        padding: 8px 10px;
    }

    .text-center {
        text-align: center;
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

    .badge-hadir {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .badge-alpa {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    /* .badge-izin {
        background: #dbeafe;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .badge-sakit {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    } */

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

    .filter-field {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .filter-field label {
        font-size: 12px;
        font-weight: 700;
        color: #475569;
    }

    .filter-field input,
    .filter-field select {
        margin: 0;
    }

    .riwayat-help {
        background: #f0fdfa;
        color: #0f766e;
        border: 1px solid #99f6e4;
        padding: 10px 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 14px;
        line-height: 1.5;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .table-riwayat-absensi {
        min-width: 880px;
    }

    .table-riwayat-absensi th,
    .table-riwayat-absensi td {
        white-space: nowrap;
    }
</style>

<div class="page-header-action">
    <div class="page-title-block">
        <h1>Riwayat Absensi Tahfizh</h1>

        <div class="periode-panel">
            <span class="periode-label">Periode Aktif</span>
            <span class="periode-dot"></span>
            <strong>Semester {{ $semester ?? '-' }}</strong>
            <span class="periode-dot"></span>
            <small>Tahun Pelajaran {{ $tahunPelajaran ?? '-' }}</small>
        </div>
    </div>

    <a href="{{ route('absensi-tahfizh.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

<form action="{{ route('absensi-tahfizh.riwayat') }}" method="GET" class="filter-row" id="filterRiwayatAbsensiForm">
    <div class="filter-field">
        <label for="tanggal_awal">Dari Tanggal</label>
        <input type="date" name="tanggal_awal" id="tanggal_awal" value="{{ $tanggalAwal }}">
    </div>

    <div class="filter-field">
        <label for="tanggal_akhir">Sampai Tanggal</label>
        <input type="date" name="tanggal_akhir" id="tanggal_akhir" value="{{ $tanggalAkhir }}">
    </div>

    @if ($role === 'waka_tahfizh')
    <div class="filter-field">
        <label for="filter_muhafizh_id">Muhafizh</label>
        <select name="muhafizh_id" id="filter_muhafizh_id">
            <option value="">Semua Muhafizh</option>
            @foreach ($muhafizhList as $m)
            <option value="{{ $m->id_muhafizh }}" {{ (string) $muhafizh_id === (string) $m->id_muhafizh ? 'selected' : '' }}>
                {{ $m->nama_muhafizh }}
            </option>
            @endforeach
        </select>
    </div>

    <div class="filter-field">
        <label for="filter_grade_halaqah">Grade</label>
        <select name="grade_halaqah" id="filter_grade_halaqah">
            <option value="">Semua Grade</option>
            @foreach ($gradeList as $grade)
            <option value="{{ $grade->grade_halaqah }}" {{ (string) $grade_halaqah === (string) $grade->grade_halaqah ? 'selected' : '' }}>
                Grade {{ $grade->grade_halaqah }}
            </option>
            @endforeach
        </select>
    </div>
    @endif

    <button type="submit" class="btn">Filter</button>

    @if ($tanggalAwal || $tanggalAkhir || ($role === 'waka_tahfizh' && ($muhafizh_id || $grade_halaqah)))
    <a href="{{ route('absensi-tahfizh.riwayat') }}" class="btn btn-secondary">Reset</a>
    @endif
</form>

<div class="riwayat-help">
    @if ($role === 'waka_tahfizh')
    Riwayat absensi menampilkan rekap monitoring berdasarkan tanggal, muhafizh, dan grade halaqah.
    <br>
    @else
    Riwayat absensi menampilkan rekap kehadiran santri pegangan berdasarkan tanggal.
    <br>
    <strong>Jumlah santri hadir</strong> dihitung dari santri yang memiliki minimal satu sesi berstatus Hadir pada tanggal tersebut.
    @endif
</div>

<div class="table-responsive">
    <table class="table-riwayat-absensi">
        <thead>
            @if ($role === 'waka_tahfizh')
            <tr>
                <th class="text-center" style="width:60px;">No</th>
                <th class="text-center">Tanggal</th>
                <th class="text-left">Muhafizh</th>
                <th class="text-center">Grade</th>
                <th class="text-center">Santri yang Dikelola</th>
                <th class="text-center">Kehadiran</th>
                <th class="text-center">Aksi</th>
            </tr>
            @else
            <tr>
                <th class="text-center" style="width:60px;">No</th>
                <th class="text-center">Tanggal Kegiatan</th>
                <th class="text-center">Jumlah Santri Hadir</th>
                <th class="text-center">Aksi</th>
            </tr>
            @endif
        </thead>

        <tbody>
            @forelse ($riwayat as $item)
            @if ($role === 'waka_tahfizh')
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">
                    {{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y') }}
                </td>
                <td class="text-left">
                    {{ $item['muhafizh'] }}
                </td>
                <td class="text-center">
                    Grade {{ $item['grade_halaqah'] }}
                </td>
                <td class="text-center">
                    {{ $item['total_santri'] }} santri
                </td>
                <td class="text-center">
                    <span class="badge-absensi {{ $item['persentase_kehadiran'] < 80 ? 'badge-alpa' : 'badge-hadir' }}">
                        {{ $item['persentase_kehadiran'] }}%
                    </span>
                </td>
                <td class="text-center">
                    <a
                        href="{{ route('absensi-tahfizh.riwayat-detail', [
                            'tanggal' => $item['tanggal'],
                            'muhafizh_id' => $item['muhafizh_id'],
                            'grade_halaqah' => $item['grade_halaqah'],
                            'tanggal_awal' => $tanggalAwal,
                            'tanggal_akhir' => $tanggalAkhir,
                            'filter_muhafizh_id' => $muhafizh_id,
                            'filter_grade_halaqah' => $grade_halaqah,
                        ]) }}"
                        class="btn btn-sm">
                        Detail
                    </a>
                </td>
            </tr>
            @else
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">
                    {{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y') }}
                </td>
                <td class="text-center">
                    <span class="badge-absensi badge-hadir">
                        {{ $item['jumlah_santri_hadir'] }}/{{ $item['total_santri'] }} santri
                    </span>
                </td>
                <td class="text-center">
                    <a
                        href="{{ route('absensi-tahfizh.riwayat-detail', [
                            'tanggal' => $item['tanggal'],
                            'tanggal_awal' => $tanggalAwal,
                            'tanggal_akhir' => $tanggalAkhir,
                        ]) }}"
                        class="btn btn-sm">
                        Detail
                    </a>
                </td>
            </tr>
            @endif
            @empty
            <tr>
                <td
                    colspan="{{ $role === 'waka_tahfizh'
            ? 7
            : 4 }}"
                    class="text-center">

                    Belum ada riwayat absensi
                    pada rentang tanggal yang dipilih.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const kelasFilter = document.getElementById('filter_kelas_id');
        const halaqahFilter = document.getElementById('filter_halaqah_id');

        if (kelasFilter && halaqahFilter) {
            kelasFilter.addEventListener('change', function() {
                halaqahFilter.value = '';
            });
        }
    });
</script>
@endpush