@extends('layouts.app')

@section('title', 'Rekap Kedisiplinan')

@section('content')

<style>
    .badge-status,
    .badge-pelaksanaan {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        max-width: 100%;
        padding: 5px 9px;
        border-radius: 9px;
        font-size: 11.5px;
        font-weight: 750;
        line-height: 1.25;
        text-align: center;
        white-space: normal;
        overflow-wrap: anywhere;
        word-break: normal;
        box-sizing: border-box;
    }

    .badge-aman {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .badge-panggilan1 {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .badge-sp1 {
        background: #ffedd5;
        color: #9a3412;
        border: 1px solid #fed7aa;
    }

    .badge-sp2 {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fdba74;
    }

    .badge-sp3 {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .badge-pleno {
        background: #f3e8ff;
        color: #6b21a8;
        border: 1px solid #d8b4fe;
    }

    .table-rekap th,
    .table-rekap td {
        text-align: center;
        vertical-align: middle;
    }

    .table-rekap .text-left {
        text-align: left;
    }

    .page-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 14px;
    }

    .filter-group {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .filter-group input,
    .filter-group select {
        width: auto;
        max-width: none;
        height: 34px;
        padding: 6px 12px;
        font-size: 14px;
    }

    .filter-keyword {
        width: 240px !important;
    }

    .filter-year {
        width: 210px !important;
    }

    .filter-status {
        width: 230px !important;
    }

    .page-toolbar .btn {
        height: 34px;
        padding: 6px 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .filter-row select[name="kelas_id"] {
        width: 150px;
    }

    .filter-row select[name="periode_id"] {
        width: 240px;
    }

    .badge-belum {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .badge-proses {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .badge-selesai {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .badge-belum-catatan {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }

    .filter-row {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 0;
    }

    .filter-row input,
    .filter-row select {
        height: 42px;
        padding: 8px 12px;
        font-size: 14px;
        max-width: none;
    }

    .filter-row input[name="keyword"] {
        width: 230px;
    }

    .filter-row select[name="tahun_pelajaran"] {
        width: 170px;
    }

    .filter-row select[name="status_tindak_lanjut"] {
        width: 190px;
    }

    .filter-row .btn,
    .filter-row .btn-secondary {
        width: auto;
        min-width: 84px;
        height: 42px;
        padding: 0 16px;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }

    .table-rekap-kedisiplinan {
        font-size: 13px;
    }

    .table-rekap-kedisiplinan th,
    .table-rekap-kedisiplinan td {
        padding: 9px 10px;
        font-size: 13px;
        vertical-align: middle;
    }

    .table-rekap-kedisiplinan th {
        white-space: nowrap;
    }

    .table-rekap-kedisiplinan td:nth-child(1),
    .table-rekap-kedisiplinan td:nth-child(2),
    .table-rekap-kedisiplinan td:nth-child(4),
    .table-rekap-kedisiplinan td:nth-child(5),
    .table-rekap-kedisiplinan td:nth-child(6),
    .table-rekap-kedisiplinan td:nth-child(7) {
        text-align: center;
    }

    .action-dropdown {
        position: relative;
        display: inline-block;
    }

    .btn-action-menu {
        width: 32px;
        height: 32px;
        border: 1px solid #e5e7eb;
        border-radius: 9px;
        background: #ffffff;
        color: #475569;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        transition: all 0.18s ease;
    }

    .btn-action-menu:hover {
        background: #f8fafc;
        color: #0f766e;
        border-color: #99f6e4;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
    }

    .action-menu {
        display: none;
        position: absolute;
        right: 0;
        top: 38px;
        min-width: 130px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
        z-index: 50;
        overflow: hidden;
    }

    .action-menu.show {
        display: block;
    }

    .action-menu a {
        width: 100%;
        background: #ffffff;
        padding: 9px 12px;
        text-align: left;
        cursor: pointer;
        font-size: 14px;
        color: #374151;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .action-menu a:hover {
        background: #f3f4f6;
    }

    .table-rekap-kedisiplinan {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
    }

    .table-rekap-kedisiplinan .col-no {
        width: 48px;
        text-align: center;
    }

    .table-rekap-kedisiplinan .col-nis {
        width: 100px;
        text-align: center;
    }

    .table-rekap-kedisiplinan .col-nama {
        width: auto;
        text-align: left;
    }

    .table-rekap-kedisiplinan .col-kelas {
        width: 80px;
        text-align: center;
    }

    .table-rekap-kedisiplinan .col-pelanggaran {
        width: 105px;
        text-align: center;
    }

    .table-rekap-kedisiplinan .col-prestasi {
        width: 95px;
        text-align: center;
    }

    .table-rekap-kedisiplinan .col-sisa {
        width: 105px;
        text-align: center;
    }

    .table-rekap-kedisiplinan .col-status {
        width: 150px;
        text-align: center;
    }

    .table-rekap-kedisiplinan .col-aksi {
        width: 70px;
        text-align: center;
    }

    .table-rekap-kedisiplinan .col-aksi .action-dropdown {
        display: inline-flex;
        justify-content: center;
        align-items: center;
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

    .table-rekap-kedisiplinan .col-status {
        width: 155px;
        text-align: center;
    }

    .table-rekap-kedisiplinan td.col-status {
        padding-left: 8px;
        padding-right: 8px;
    }

    .table-rekap-kedisiplinan .col-tindak-lanjut {
        width: 155px;
        text-align: center;
    }

    .table-rekap-kedisiplinan td.col-tindak-lanjut {
        padding-left: 8px;
        padding-right: 8px;
    }

    .badge-tidak-diperlukan {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .badge-belum-diajukan {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
</style>

<div class="page-title-block">
    <h1>Rekap Kedisiplinan</h1>

    <div class="periode-panel">
        <span class="periode-label">Periode Aktif</span>
        <span class="periode-dot"></span>
        <strong>Semester {{ $periodeDipilih->semester ?? '-' }}</strong>
        <span class="periode-dot"></span>
        <small>Tahun Pelajaran {{ $periodeDipilih->tahun_pelajaran ?? '-' }}</small>
    </div>
</div>

<div style="margin-bottom:16px; color:#64748b; font-size:13px; line-height:1.5;">
    Keterangan: Sisa poin dihitung dari <strong>100 poin awal</strong>, dikurangi poin pelanggaran,
    dan dapat dipulihkan melalui poin prestasi.
</div>

<div class="page-toolbar">
    <form id="filterRekapKedisiplinanForm" action="{{ route('rekap-kedisiplinan.index') }}" method="GET" class="filter-row">
        <input
            type="text"
            name="keyword"
            id="filter_keyword"
            value="{{ $keyword }}"
            placeholder="Cari NIS / Nama / Kelas"
            class="filter-keyword">

        <select name="kelas_id" id="filter_kelas_id">
            <option value="">Semua Kelas</option>
            @foreach ($kelas as $k)
            <option value="{{ $k->id_kelas }}" {{ (string) $kelasId === (string) $k->id_kelas ? 'selected' : '' }}>
                {{ $k->nama_kelas }}
            </option>
            @endforeach
        </select>

        <select name="status_tindak_lanjut" id="filter_status_tindak_lanjut">
            <option value="">Semua Status</option>

            <option value="Aman" {{ $statusTindakLanjut == 'Aman' ? 'selected' : '' }}>
                Aman
            </option>

            <option value="Perlu Tindak Lanjut" {{ $statusTindakLanjut == 'Perlu Tindak Lanjut' ? 'selected' : '' }}>
                Perlu Tindak Lanjut
            </option>
        </select>

        @if (request()->filled('keyword') || request()->filled('kelas_id') || request()->filled('status_tindak_lanjut'))

        <a href="{{ route('rekap-kedisiplinan.index') }}" class="btn btn-secondary">
            Reset
        </a>
        @endif
    </form>
</div>

<table class="table-rekap-kedisiplinan">
    <thead>
        <tr>
            <th class="col-no">No</th>
            <th class="col-nis">NIS</th>
            <th class="col-nama">Nama Santri</th>
            <th class="col-kelas">Kelas</th>
            <th class="col-pelanggaran">Pelanggaran</th>
            <th class="col-prestasi">Prestasi</th>
            <th class="col-sisa">Sisa Poin</th>
            <th class="col-status">Status Poin</th>
            <th class="col-tindak-lanjut">Tindak Lanjut</th>
            <th class="col-aksi">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($rekap as $item)
        <tr>
            <td class="col-no">{{ $loop->iteration }}</td>

            <td class="col-nis">
                {{ str_pad($item['santri']->nis, 7, '0', STR_PAD_LEFT) }}
            </td>

            <td class="col-nama">
                {{ $item['santri']->nama_santri }}
            </td>

            <td class="col-kelas">
                {{ $item['santri']->kelas->nama_kelas ?? '-' }}
            </td>

            <td class="col-pelanggaran">
                <strong style="color:#b91c1c;">-{{ $item['total_negatif'] }}</strong>
            </td>

            <td class="col-prestasi">
                <strong style="color:#166534;">+{{ $item['total_positif'] }}</strong>
            </td>

            <td class="col-sisa">
                <strong>{{ $item['sisa_poin'] }}</strong>
            </td>

            <td class="col-status">
                @php
                $badgeClass = 'badge-aman';

                $sisaPoin = $item['sisa_poin'];

                if ($sisaPoin <= 0) {
                    $badgeClass='badge-pleno' ;
                    } elseif ($sisaPoin <=19) {
                    $badgeClass='badge-sp3' ;
                    } elseif ($sisaPoin <=39) {
                    $badgeClass='badge-sp2' ;
                    } elseif ($sisaPoin <=59) {
                    $badgeClass='badge-sp1' ;
                    } elseif ($sisaPoin <=79) {
                    $badgeClass='badge-panggilan1' ;
                    }
                    @endphp

                    <span class="badge-status {{ $badgeClass }}">
                    {{ $item['status'] }}
                    </span>
            </td>

            <td class="col-tindak-lanjut">
                @php
                $statusPelaksanaan = $item['status_pelaksanaan'] ?? 'Belum Ada Catatan';

                $statusPelaksanaanLabel = $statusPelaksanaan;

                if (($role ?? '') === 'pengasuhan' && $statusPelaksanaan === 'Dalam Proses') {
                $statusPelaksanaanLabel = 'Perlu Tindak Lanjut';
                }

                $badgePelaksanaanClass = match ($statusPelaksanaan) {
                'Tidak Diperlukan' => 'badge-tidak-diperlukan',
                'Perlu Tindak Lanjut' => 'badge-belum-diajukan',
                'Dalam Proses' => 'badge-proses',
                'Selesai' => 'badge-selesai',
                default => 'badge-belum-catatan',
                };
                @endphp

                <span class="badge-pelaksanaan {{ $badgePelaksanaanClass }}">
                    {{ $statusPelaksanaanLabel }}
                </span>
            </td>

            <td class="col-aksi">
                @php
                $menuId = 'menuRekapKedisiplinan' . $item['santri']->id_santri;
                @endphp

                <div class="action-dropdown">
                    <button
                        type="button"
                        class="btn-action-menu btn-toggle-action"
                        data-menu-id="{{ $menuId }}">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>

                    <div id="{{ $menuId }}" class="action-menu">
                        <a href="{{ route('rekap-kedisiplinan.show', [
                        'santri' => $item['santri']->id_santri,
                        'kelas_id' => $kelasId,
                        ]) }}">
                            <i class="bi bi-eye"></i>
                            Detail
                        </a>
                    </div>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="10" style="text-align: center;">Data rekap kedisiplinan belum tersedia.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterRekapKedisiplinanForm');
        const keywordInput = document.getElementById('filter_keyword');
        const kelasSelect = document.getElementById('filter_kelas_id');
        const statusSelect = document.getElementById('filter_status_tindak_lanjut');

        let typingTimer = null;

        if (filterForm) {
            if (keywordInput) {
                keywordInput.addEventListener('input', function() {
                    clearTimeout(typingTimer);

                    typingTimer = setTimeout(function() {
                        filterForm.submit();
                    }, 500);
                });
            }

            [kelasSelect, statusSelect].forEach(function(select) {
                if (select) {
                    select.addEventListener('change', function() {
                        filterForm.submit();
                    });
                }
            });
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