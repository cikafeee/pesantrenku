@extends('layouts.app')

@section('title', 'Prestasi Santri')

@section('content')

<style>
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

    .filter-kelas {
        width: 160px !important;
    }

    .toolbar-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .page-toolbar .btn {
        height: 32px;
        padding: 6px 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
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

    .filter-row select[name="periode_id"] {
        width: 230px;
    }

    .filter-row select[name="kelas_id"] {
        width: 150px;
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

    .table-prestasi-santri {
        width: 100%;
        table-layout: fixed;
        font-size: 13px;
    }

    .table-prestasi-santri th,
    .table-prestasi-santri td {
        padding: 8px 10px;
        vertical-align: middle;
    }

    .table-prestasi-santri th {
        white-space: nowrap;
    }

    /* No */
    .table-prestasi-santri th:nth-child(1),
    .table-prestasi-santri td:nth-child(1) {
        width: 5%;
        text-align: center;
    }

    /* Tanggal */
    .table-prestasi-santri th:nth-child(2),
    .table-prestasi-santri td:nth-child(2) {
        width: 10%;
        text-align: center;
        white-space: nowrap;
    }

    /* Santri */
    .table-prestasi-santri th:nth-child(3),
    .table-prestasi-santri td:nth-child(3) {
        width: 17%;
        text-align: left;
    }

    /* Kelas */
    .table-prestasi-santri th:nth-child(4),
    .table-prestasi-santri td:nth-child(4) {
        width: 6%;
        text-align: center;
    }

    /* Prestasi */
    .table-prestasi-santri th:nth-child(5),
    .table-prestasi-santri td:nth-child(5) {
        width: 19%;
        text-align: left;
    }

    /* Tingkat */
    .table-prestasi-santri th:nth-child(6),
    .table-prestasi-santri td:nth-child(6) {
        width: 10%;
        text-align: center;
    }

    /* Poin */
    .table-prestasi-santri th:nth-child(7),
    .table-prestasi-santri td:nth-child(7) {
        width: 6%;
        text-align: center;
    }

    /* Bukti */
    .table-prestasi-santri th:nth-child(8),
    .table-prestasi-santri td:nth-child(8) {
        width: 8%;
        text-align: center;
    }

    /* Diverifikasi Oleh */
    .table-prestasi-santri th:nth-child(9),
    .table-prestasi-santri td:nth-child(9) {
        width: 13%;
        text-align: center;
    }

    /* Aksi */
    .table-prestasi-santri th:nth-child(10),
    .table-prestasi-santri td:nth-child(10) {
        width: 6%;
        text-align: center;
    }

    .table-prestasi-santri .action-dropdown {
        display: inline-flex;
        justify-content: center;
        align-items: center;
    }

    .modal-bukti-box {
        max-width: 560px;
        max-height: none;
        overflow: visible;
    }

    .modal-bukti-box .modal-header-full {
        margin-bottom: 12px;
        border-bottom: none;
        box-shadow: none;
    }

    .bukti-preview {
        width: 100%;
        height: auto;
        overflow: hidden;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: #f9fafb;
        padding: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .bukti-preview img {
        max-width: 100%;
        max-height: 360px;
        width: auto;
        height: auto;
        object-fit: contain;
        border-radius: 6px;
        display: block;
    }

    .bukti-pdf {
        width: 100%;
        height: 420px;
        border: none;
        border-radius: 6px;
    }

    .modal-bukti-box .modal-actions {
        margin-top: 14px;
        border-top: none;
        box-shadow: none;
    }

    .alert-modern {
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-left: 5px solid #dc2626;
        color: #991b1b;
        border-radius: 10px;
        padding: 13px 15px;
        margin-bottom: 16px;
        font-size: 14px;
    }

    .alert-modern strong {
        display: block;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .alert-modern span {
        display: block;
        color: #7f1d1d;
        line-height: 1.45;
    }

    .modal-box::-webkit-scrollbar {
        width: 0;
        height: 0;
    }

    .modal-box {
        scrollbar-width: none;
    }

    .santri-search-wrapper {
        position: relative;
    }

    .santri-search-results {
        display: none;
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        max-height: 220px;
        overflow-y: auto;
        background: #ffffff;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
        z-index: 3000;
    }

    .santri-search-results.show {
        display: block;
    }

    .santri-search-item {
        width: 100%;
        border: none;
        background: #ffffff;
        padding: 10px 12px;
        text-align: left;
        cursor: pointer;
        font-size: 14px;
        color: #111827;
        display: block;
    }

    .santri-search-item:hover {
        background: #f3f4f6;
    }

    .santri-search-empty {
        padding: 10px 12px;
        font-size: 13px;
        color: #6b7280;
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
</style>

<div class="page-title-block">
    <h1>Prestasi Santri</h1>

    <div class="periode-panel">
        <span class="periode-label">Periode Aktif</span>
        <span class="periode-dot"></span>
        <strong>Semester {{ $periodeDipilih->semester ?? '-' }}</strong>
        <span class="periode-dot"></span>
        <small>Tahun Pelajaran {{ $periodeDipilih->tahun_pelajaran ?? '-' }}</small>
    </div>
</div>

<div class="page-toolbar">
    <form id="filterPrestasiForm" action="{{ route('prestasi-santri.index') }}" method="GET" class="filter-row">
        <input
            type="text"
            name="keyword"
            id="filter_keyword"
            value="{{ $keyword }}"
            placeholder="Cari santri / prestasi"
            class="filter-keyword">

        <select name="kelas_id" id="filter_kelas_id">
            <option value="">Semua Kelas</option>
            @foreach ($kelas as $k)
            <option value="{{ $k->id_kelas }}" {{ $kelasId == $k->id_kelas ? 'selected' : '' }}>
                {{ $k->nama_kelas }}
            </option>
            @endforeach
        </select>

        @if (request()->filled('keyword') || request()->filled('kelas_id'))
        <a href="{{ route('prestasi-santri.index') }}" class="btn btn-secondary">
            Reset
        </a>
        @endif
    </form>

    <div class="toolbar-actions">
        <button type="button" class="btn" onclick="openModal('modalTambahPrestasi')">
            Tambah Prestasi
        </button>
    </div>
</div>

<table class="table-prestasi-santri">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Santri</th>
            <th>Kelas</th>
            <th>Prestasi / Reward</th>
            <th>Tingkat</th>
            <th>Poin</th>
            <th>Bukti</th>
            <th>Diverifikasi Oleh</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($prestasi as $item)
        <tr>
            <td style="text-align: center;">{{ $loop->iteration }}</td>
            <td class="col-tanggal">{{ $item->tanggal }}</td>
            <td>
                {{ $item->santri->nama_santri ?? '-' }}<br>
                <small>NIS: {{ $item->santri->nis ?? '-' }}</small>
            </td>
            <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>
            <td>{{ $item->jenisPrestasi->nama_prestasi ?? '-' }}</td>
            <td>{{ $item->jenisPrestasi->tingkat ?? '-' }}</td>
            <td style="text-align: center;">{{ $item->poin_positif }}</td>
            <td>
                @if ($item->bukti)
                <button
                    type="button"
                    class="btn btn-sm"
                    onclick="openModal('modalBuktiPrestasi{{ $item->id_prestasi }}')">
                    Lihat
                </button>
                @else
                -
                @endif
            </td>
            <td>{{ $item->diverifikasi_oleh ?? '-' }}</td>
            <td class="col-aksi">
                @php
                $menuId = 'menuPrestasi' . $item->id_prestasi;
                @endphp

                <div class="action-dropdown">
                    <button
                        type="button"
                        class="btn-action-menu btn-toggle-action"
                        data-menu-id="{{ $menuId }}">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>

                    <div id="{{ $menuId }}" class="action-menu">
                        <button type="button" onclick="openModal('modalEditPrestasi{{ $item->id_prestasi }}')">
                            <i class="bi bi-pencil-square"></i>
                            Edit
                        </button>

                        <form action="{{ route('prestasi-santri.destroy', $item->id_prestasi) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="text-danger" onclick="return confirm('Hapus data prestasi ini?')">
                                <i class="bi bi-trash"></i>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="10">Data prestasi santri belum tersedia.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div id="modalTambahPrestasi" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Tambah Prestasi Santri</h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalTambahPrestasi')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form
            action="{{ route('prestasi-santri.store') }}"
            method="POST"
            class="modal-form"
            enctype="multipart/form-data"
            data-validation-title="Data prestasi belum lengkap">
            @csrf

            <input type="hidden" name="form_type" value="tambah_prestasi">

            @if ($errors->any() && old('form_type') == 'tambah_prestasi')
            <div class="alert-modern">
                <strong>Data prestasi belum lengkap</strong>
                <span>
                    Tolong isi nama santri, jenis prestasi, tanggal, dan data lain yang diperlukan sebelum menyimpan.
                </span>
            </div>
            @endif

            @if ($selectedSantriId)
            <input type="hidden" name="redirect_to" value="rekap_detail">
            @endif

            <div class="form-group">
                <label>Santri</label>

                <div class="santri-search-wrapper">
                    <input
                        type="text"
                        name="santri_label"
                        id="santri_label_prestasi"
                        value="{{ old('santri_label') }}"
                        placeholder="Ketik nama / NIS santri"
                        autocomplete="off">

                    <input
                        type="hidden"
                        name="santri_id"
                        id="santri_id_prestasi"
                        value="{{ old('santri_id') }}">

                    <div id="santri_results_prestasi" class="santri-search-results">
                        @foreach ($santri as $s)
                        <button
                            type="button"
                            class="santri-search-item"
                            data-id="{{ $s->id_santri }}"
                            data-label="{{ $s->nama_santri }} - {{ str_pad($s->nis, 7, '0', STR_PAD_LEFT) }} - {{ $s->kelas->nama_kelas ?? '-' }}">
                            {{ $s->nama_santri }} - {{ str_pad($s->nis, 7, '0', STR_PAD_LEFT) }} - {{ $s->kelas->nama_kelas ?? '-' }}
                        </button>
                        @endforeach

                        <div class="santri-search-empty" style="display: none;">
                            Santri tidak ditemukan.
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Jenis Prestasi</label>
                <select name="jenis_prestasi_id" id="jenis_prestasi_id">
                    <option value="">Pilih Jenis Prestasi</option>
                    @foreach ($jenisPrestasi as $jp)
                    <option
                        value="{{ $jp->id_jenis_prestasi }}"
                        data-poin="{{ $jp->poin }}"
                        {{ old('jenis_prestasi_id') == $jp->id_jenis_prestasi ? 'selected' : '' }}>
                        {{ $jp->nama_prestasi }}
                        @if ($jp->tingkat)
                        - {{ $jp->tingkat }}
                        @endif
                        ({{ $jp->poin }} poin)
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Poin Positif</label>
                <input type="number" id="poin_positif_preview" value="" readonly>
                <small>Poin otomatis mengikuti jenis prestasi yang dipilih.</small>
            </div>

            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}">
            </div>

            <input type="hidden" name="periode_id" value="{{ old('periode_id', $periodeId ?? '') }}">
            <input type="hidden" name="tahun_pelajaran" value="{{ old('tahun_pelajaran', $periodeDipilih->tahun_pelajaran ?? $tahunPelajaran ?? '') }}">

            <div class="form-group">
                <label>Periode Akademik</label>
                <input
                    type="text"
                    value="{{ $periodeDipilih ? 'Semester ' . $periodeDipilih->semester . ' - ' . $periodeDipilih->tahun_pelajaran : '-' }}"
                    readonly>
            </div>

            <div class="form-group">
                <label>Bukti Prestasi</label>
                <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf">
                <small style="color: #6b7280;">
                    Format: JPG, PNG, atau PDF. Maksimal 2MB.
                </small>
            </div>

            <div class="form-group">
                <label>Catatan</label>
                <textarea name="catatan" rows="3">{{ old('catatan') }}</textarea>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn">Simpan</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambahPrestasi')">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const jenisSelect = document.getElementById('jenis_prestasi_id');
        const poinInput = document.getElementById('poin_positif_preview');

        function updatePoinPreview() {
            const selectedOption = jenisSelect.options[jenisSelect.selectedIndex];
            const poin = selectedOption ? selectedOption.dataset.poin : '';

            poinInput.value = poin || '';
        }

        if (jenisSelect && poinInput) {
            jenisSelect.addEventListener('change', updatePoinPreview);
            updatePoinPreview();
        }

        const santriLabelInput = document.getElementById('santri_label_prestasi');
        const santriIdInput = document.getElementById('santri_id_prestasi');
        const santriResults = document.getElementById('santri_results_prestasi');

        if (santriLabelInput && santriIdInput && santriResults) {
            const santriItems = santriResults.querySelectorAll('.santri-search-item');
            const emptyMessage = santriResults.querySelector('.santri-search-empty');

            santriLabelInput.addEventListener('input', function() {
                const keyword = this.value.toLowerCase().trim();

                santriIdInput.value = '';

                if (keyword.length < 1) {
                    santriResults.classList.remove('show');
                    return;
                }

                let found = false;

                santriItems.forEach(function(item) {
                    const label = item.dataset.label.toLowerCase();

                    if (label.includes(keyword)) {
                        item.style.display = 'block';
                        found = true;
                    } else {
                        item.style.display = 'none';
                    }
                });

                if (emptyMessage) {
                    emptyMessage.style.display = found ? 'none' : 'block';
                }

                santriResults.classList.add('show');
            });

            santriItems.forEach(function(item) {
                item.addEventListener('click', function() {
                    santriLabelInput.value = this.dataset.label;
                    santriIdInput.value = this.dataset.id;
                    santriResults.classList.remove('show');
                });
            });

            document.addEventListener('click', function(event) {
                if (!event.target.closest('.santri-search-wrapper')) {
                    santriResults.classList.remove('show');
                }
            });
        }
    });
</script>

@if ($openModal == 'tambah')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        openModal('modalTambahPrestasi');
    });
</script>
@endif

@foreach ($prestasi as $item)
<div id="modalEditPrestasi{{ $item->id_prestasi }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Edit Prestasi Santri</h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalEditPrestasi{{ $item->id_prestasi }}')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form
            action="{{ route('prestasi-santri.update', $item->id_prestasi) }}"
            method="POST"
            class="modal-form"
            enctype="multipart/form-data"
            data-validation-title="Perubahan prestasi belum lengkap">
            @csrf
            @method('PUT')

            <input type="hidden" name="form_type" value="edit_prestasi">
            <input type="hidden" name="id_prestasi" value="{{ $item->id_prestasi }}">

            <input type="hidden" name="keyword" value="{{ $keyword }}">
            <input type="hidden" name="tahun_pelajaran" value="{{ $tahunPelajaran }}">
            <input type="hidden" name="kelas_id" value="{{ $kelasId }}">

            @if ($errors->any() && old('form_type') == 'edit_prestasi' && old('id_prestasi') == $item->id_prestasi)
            <div class="alert-modern">
                <strong>Perubahan belum bisa disimpan</strong>
                <span>
                    Silakan periksa kembali data prestasi yang wajib diisi sebelum menyimpan perubahan.
                </span>
            </div>
            @endif

            <div class="form-group">
                <label>Santri</label>
                <input
                    type="text"
                    value="{{ $item->santri->nama_santri ?? '-' }} - {{ str_pad($item->santri->nis ?? 0, 7, '0', STR_PAD_LEFT) }}"
                    disabled>
            </div>

            <div class="form-group">
                <label>Jenis Prestasi</label>
                <select name="jenis_prestasi_id" class="jenis-prestasi-edit">
                    <option value="">Pilih Jenis Prestasi</option>

                    @foreach ($jenisPrestasi as $jenis)
                    <option
                        value="{{ $jenis->id_jenis_prestasi }}"
                        data-poin="{{ $jenis->poin }}"
                        {{ old('jenis_prestasi_id', $item->jenis_prestasi_id) == $jenis->id_jenis_prestasi ? 'selected' : '' }}>
                        {{ $jenis->nama_prestasi }} - {{ $jenis->tingkat ?? '-' }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Poin Positif</label>
                <input
                    type="number"
                    name="poin_positif"
                    value="{{ old('poin_positif', $item->poin_positif) }}"
                    readonly>
            </div>

            <div class="form-group">
                <label>Tanggal</label>
                <input
                    type="date"
                    name="tanggal"
                    value="{{ old('tanggal', $item->tanggal) }}">
            </div>

            <div class="form-group">
                <label>Tahun Pelajaran</label>
                <input
                    type="text"
                    name="tahun_pelajaran"
                    value="{{ old('tahun_pelajaran', $item->tahun_pelajaran) }}">
            </div>

            <div class="form-group">
                <label>Bukti Prestasi</label>

                @if ($item->bukti)
                <div style="margin-bottom: 8px;">
                    <button
                        type="button"
                        class="btn btn-sm"
                        onclick="openModal('modalBuktiPrestasi{{ $item->id_prestasi }}')">
                        Lihat Bukti Saat Ini
                    </button>
                </div>
                @endif

                <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf">

                <small style="color: #6b7280;">
                    Kosongkan jika tidak ingin mengganti bukti.
                </small>
            </div>

            <div class="form-group">
                <label>Catatan</label>
                <textarea name="catatan" rows="3">{{ old('catatan', $item->catatan) }}</textarea>
            </div>

            <div class="modal-actions">
                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeModal('modalEditPrestasi{{ $item->id_prestasi }}')">
                    Batal
                </button>

                <button type="submit" class="btn">
                    Update
                </button>
            </div>
    </div>
    </form>
</div>
</div>
@if ($item->bukti)
<div id="modalBuktiPrestasi{{ $item->id_prestasi }}" class="modal-overlay">
    <div class="modal-box modal-bukti-box">
        <div class="modal-header modal-header-full">
            <h2>Bukti Prestasi</h2>
        </div>

        <div class="bukti-preview">
            @php
            $buktiUrl = asset('storage/' . $item->bukti);
            $isPdf = strtolower(pathinfo($item->bukti, PATHINFO_EXTENSION)) === 'pdf';
            @endphp

            @if ($isPdf)
            <iframe src="{{ $buktiUrl }}" class="bukti-pdf"></iframe>
            @else
            <img src="{{ $buktiUrl }}" alt="Bukti Prestasi">
            @endif
        </div>

        <div class="modal-actions">
            <button
                type="button"
                class="btn btn-secondary"
                onclick="closeModal('modalBuktiPrestasi{{ $item->id_prestasi }}')">
                Tutup
            </button>
        </div>
    </div>
</div>
@endif
@endforeach
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterPrestasiForm');
        const keywordInput = document.getElementById('filter_keyword');
        const kelasSelect = document.getElementById('filter_kelas_id');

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

            [kelasSelect].forEach(function(select) {
                if (select) {
                    select.addEventListener('change', function() {
                        filterForm.submit();
                    });
                }
            });
        }

        document.querySelectorAll('.jenis-prestasi-edit').forEach(function(select) {
            select.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const poin = selectedOption ? selectedOption.dataset.poin : '';
                const form = this.closest('form');
                const poinInput = form ? form.querySelector('input[name="poin_positif"]') : null;

                if (poinInput) {
                    poinInput.value = poin || '';
                }
            });
        });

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

        const hasErrors = "{{ $errors->any() ? '1' : '0' }}";
        const formType = "{{ old('form_type') }}";
        const editId = "{{ old('id_prestasi') }}";

        if (hasErrors === '1') {
            let modalId = 'modalTambahPrestasi';

            if (formType === 'edit_prestasi' && editId !== '') {
                modalId = 'modalEditPrestasi' + editId;
            }

            openModal(modalId);

            setTimeout(function() {
                const modal = document.getElementById(modalId);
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