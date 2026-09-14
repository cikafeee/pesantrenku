@extends('layouts.app')

@section('title', 'Pelanggaran Santri')

@section('content')

<style>
    .page-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 14px;
    }

    .page-toolbar .btn {
        height: 32px;
        padding: 6px 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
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
        width: 210px !important;
    }

    .filter-year {
        width: 190px !important;
    }

    .filter-kelas {
        width: 140px !important;
    }

    .filter-status {
        width: 150px !important;
    }

    .toolbar-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .page-toolbar.pelanggaran-toolbar {
        align-items: flex-start;
    }

    .filter-group {
        max-width: calc(100% - 220px);
    }

    .toolbar-actions .btn {
        min-width: auto;
        width: auto;
        white-space: nowrap;
        padding-left: 12px;
        padding-right: 12px;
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

    .filter-row select[name="status_penyelesaian"] {
        width: 180px;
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

    .table-pelanggaran-santri {
        width: 100%;
        table-layout: fixed;
        font-size: 13px;
    }

    .table-pelanggaran-santri th,
    .table-pelanggaran-santri td {
        padding: 8px 10px;
        vertical-align: middle;
    }

    .table-pelanggaran-santri th {
        white-space: nowrap;
    }

    /* No */
    .table-pelanggaran-santri th:nth-child(1),
    .table-pelanggaran-santri td:nth-child(1) {
        width: 5%;
        text-align: center;
    }

    /* Tanggal */
    .table-pelanggaran-santri th:nth-child(2),
    .table-pelanggaran-santri td:nth-child(2) {
        width: 9%;
        text-align: center;
        white-space: nowrap;
    }

    /* Santri */
    .table-pelanggaran-santri th:nth-child(3),
    .table-pelanggaran-santri td:nth-child(3) {
        width: 18%;
        text-align: left;
    }

    /* Kelas */
    .table-pelanggaran-santri th:nth-child(4),
    .table-pelanggaran-santri td:nth-child(4) {
        width: 6%;
        text-align: center;
    }

    /* Jenis Pelanggaran */
    .table-pelanggaran-santri th:nth-child(5),
    .table-pelanggaran-santri td:nth-child(5) {
        width: 20%;
        text-align: left;
    }

    /* Poin */
    .table-pelanggaran-santri th:nth-child(6),
    .table-pelanggaran-santri td:nth-child(6) {
        width: 6%;
        text-align: center;
    }

    /* Status */
    .table-pelanggaran-santri th:nth-child(7),
    .table-pelanggaran-santri td:nth-child(7) {
        width: 10%;
        text-align: center;
    }

    /* Bukti */
    .table-pelanggaran-santri th:nth-child(8),
    .table-pelanggaran-santri td:nth-child(8) {
        width: 8%;
        text-align: center;
    }

    /* Ditangani Oleh */
    .table-pelanggaran-santri th:nth-child(9),
    .table-pelanggaran-santri td:nth-child(9) {
        width: 12%;
        text-align: center;
    }

    /* Aksi */
    .table-pelanggaran-santri th:nth-child(10),
    .table-pelanggaran-santri td:nth-child(10) {
        width: 6%;
        text-align: center;
    }

    .table-pelanggaran-santri .action-dropdown {
        display: inline-flex;
        justify-content: center;
        align-items: center;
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
    <h1>Pelanggaran Santri</h1>

    <div class="periode-panel">
        <span class="periode-label">Periode Aktif</span>
        <span class="periode-dot"></span>
        <strong>Semester {{ $periodeDipilih->semester ?? '-' }}</strong>
        <span class="periode-dot"></span>
        <small>Tahun Pelajaran {{ $periodeDipilih->tahun_pelajaran ?? '-' }}</small>
    </div>
</div>

<div class="page-toolbar">
    <form id="filterPelanggaranForm" action="{{ route('pelanggaran-santri.index') }}" method="GET" class="filter-row">
        <input
            type="text"
            name="keyword"
            id="filter_keyword"
            value="{{ $keyword }}"
            placeholder="Cari santri / pelanggaran">

        <select name="kelas_id" id="filter_kelas_id">
            <option value="">Semua Kelas</option>
            @foreach ($kelas as $k)
            <option value="{{ $k->id_kelas }}" {{ $kelasId == $k->id_kelas ? 'selected' : '' }}>
                {{ $k->nama_kelas }}
            </option>
            @endforeach
        </select>
        <select name="status_penyelesaian" id="filter_status_penyelesaian">
            <option value="">Semua Status</option>
            <option value="Belum Selesai" {{ $statusPenyelesaian == 'Belum Selesai' ? 'selected' : '' }}>Belum Selesai</option>
            <option value="Selesai" {{ $statusPenyelesaian == 'Selesai' ? 'selected' : '' }}>Selesai</option>
        </select>

        @if (
        request()->filled('keyword') ||
        request()->filled('kelas_id') ||
        request()->filled('status_penyelesaian')
        )
        <a href="{{ route('pelanggaran-santri.index') }}" class="btn btn-secondary">
            Reset
        </a>
        @endif
    </form>

    <div class="toolbar-actions">
        <button type="button" class="btn" onclick="openModal('modalTambahPelanggaran')">
            Tambah Pelanggaran
        </button>
    </div>
</div>

<table class="table-pelanggaran-santri">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Santri</th>
            <th>Kelas</th>
            <th>Jenis Pelanggaran</th>
            <th>Poin</th>
            <th>Status</th>
            <th>Bukti</th>
            <th>Ditangani Oleh</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($pelanggaran as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->tanggal }}</td>
            <td>
                {{ $item->santri->nama_santri ?? '-' }}<br>
                <small>NIS: {{ $item->santri->nis ?? '-' }}</small>
            </td>
            <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>
            <td>
                {{ $item->jenisPelanggaran->nama_pelanggaran ?? '-' }}<br>
                <small>
                    {{ $item->jenisPelanggaran->kode_kategori ?? '-' }}
                    -
                    {{ $item->jenisPelanggaran->nama_kategori ?? '-' }}
                </small>
            </td>
            <td>{{ $item->poin_negatif }}</td>
            <td>{{ $item->status_penyelesaian }}</td>

            <td>
                @if ($item->bukti)
                <button
                    type="button"
                    class="btn btn-sm"
                    onclick="openModal('modalBuktiPelanggaran{{ $item->id_pelanggaran }}')">
                    Lihat
                </button>
                @else
                -
                @endif
            </td>

            <td>{{ $item->ditangani_oleh ?? '-' }}</td>
            <td>
                @php
                $menuId = 'menuPelanggaran' . $item->id_pelanggaran;
                @endphp

                <div class="action-dropdown">
                    <button
                        type="button"
                        class="btn-action-menu btn-toggle-action"
                        data-menu-id="{{ $menuId }}">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>

                    <div id="{{ $menuId }}" class="action-menu">
                        <button type="button" onclick="openModal('modalEditPelanggaran{{ $item->id_pelanggaran }}')">
                            <i class="bi bi-pencil-square"></i>
                            Edit
                        </button>

                        <form action="{{ route('pelanggaran-santri.destroy', $item->id_pelanggaran) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="text-danger" onclick="return confirm('Hapus data pelanggaran ini?')">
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
            <td colspan="10">Data pelanggaran santri belum tersedia.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div id="modalTambahPelanggaran" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Tambah Pelanggaran Santri</h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalTambahPelanggaran')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form
            action="{{ route('pelanggaran-santri.store') }}"
            method="POST"
            class="modal-form"
            enctype="multipart/form-data"
            data-validation-title="Data pelanggaran belum lengkap">
            @csrf

            <input type="hidden" name="form_type" value="tambah_pelanggaran">

            @if ($errors->any() && old('form_type') == 'tambah_pelanggaran')
            <div class="alert-modern">
                <strong>Data pelanggaran belum lengkap</strong>
                <span>
                    Silahkan isi nama santri, jenis pelanggaran, tanggal, status penyelesaian, dan data lain yang diperlukan sebelum menyimpan.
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
                        id="santri_label_pelanggaran"
                        value="{{ old('santri_label') }}"
                        placeholder="Ketik nama / NIS santri"
                        autocomplete="off">

                    <input
                        type="hidden"
                        name="santri_id"
                        id="santri_id_pelanggaran"
                        value="{{ old('santri_id') }}">

                    <div id="santri_results_pelanggaran" class="santri-search-results">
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
            @php
            $oldJenisPelanggaran = $jenisPelanggaran->firstWhere('id_jenis_pelanggaran', old('jenis_pelanggaran_id'));
            $oldKodeKategori = old('kode_kategori_pelanggaran', $oldJenisPelanggaran->kode_kategori ?? '');
            @endphp

            <div class="form-group">
                <label>Kategori Pelanggaran</label>
                <select name="kode_kategori_pelanggaran" id="kode_kategori_pelanggaran">
                    <option value="">Pilih Kategori Pelanggaran</option>
                    @foreach ($kategoriPelanggaran as $kategori)
                    <option
                        value="{{ $kategori->kode_kategori }}"
                        {{ $oldKodeKategori == $kategori->kode_kategori ? 'selected' : '' }}>
                        {{ $kategori->kode_kategori }} - {{ $kategori->nama_kategori }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jenis Pelanggaran</label>
                <select name="jenis_pelanggaran_id" id="jenis_pelanggaran_id" {{ $oldKodeKategori ? '' : 'disabled' }}>
                    <option value="">
                        {{ $oldKodeKategori ? 'Pilih Jenis Pelanggaran' : 'Pilih kategori terlebih dahulu' }}
                    </option>
                </select>
                <small>Jenis pelanggaran akan tampil sesuai kategori yang dipilih.</small>
            </div>
            <div class="form-group">
                <label>Poin Negatif</label>
                <input type="number" id="poin_negatif_preview" value="" readonly>
                <small>Poin otomatis mengikuti jenis pelanggaran yang dipilih.</small>
            </div>
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}">
            </div>
            <div class="form-group">
                <label>Periode Akademik</label>

                <input
                    type="hidden"
                    name="periode_id"
                    value="{{ old('periode_id', $periodeId ?? '') }}">

                <input
                    type="hidden"
                    name="tahun_pelajaran"
                    value="{{ old('tahun_pelajaran', $periodeDipilih->tahun_pelajaran ?? $tahunPelajaran ?? '') }}">

                <input
                    type="text"
                    value="{{ $periodeDipilih ? 'Semester ' . $periodeDipilih->semester . ' - ' . $periodeDipilih->tahun_pelajaran : '-' }}"
                    readonly>
            </div>
            <div class="form-group">
                <label>Status Penyelesaian</label>
                <select name="status_penyelesaian">
                    <option value="Belum Selesai" {{ old('status_penyelesaian') == 'Belum Selesai' ? 'selected' : '' }}>Belum Selesai</option>
                    <option value="Selesai" {{ old('status_penyelesaian') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div class="form-group">
                <label>Bukti Pelanggaran</label>
                <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf">
                <small>
                    Format: JPG, PNG, atau PDF. Maksimal 2MB.
                </small>
            </div>
            <div class="form-group">
                <label>Catatan Tindak Lanjut</label>
                <textarea name="tindak_lanjut" rows="3" placeholder="Contoh: Diberi teguran">{{ old('tindak_lanjut') }}</textarea>
            </div>
            <div class="modal-actions">
                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeModal('modalTambahPelanggaran')">
                    Batal
                </button>

                <button type="submit" class="btn">
                    Simpan
                </button>
            </div>
    </div>
    </form>
</div>
</div>

@php
$jenisPelanggaranJson = $jenisPelanggaran->map(function ($item) {
return [
'id' => $item->id_jenis_pelanggaran,
'kode_kategori' => $item->kode_kategori,
'nama_kategori' => $item->nama_kategori,
'nama_pelanggaran' => $item->nama_pelanggaran,
'poin' => $item->poin,
];
})->values();
@endphp

<div
    id="jenisPelanggaranData"
    data-jenis='@json($jenisPelanggaranJson)'
    data-old-jenis="{{ old('jenis_pelanggaran_id') }}">
</div>

@foreach ($pelanggaran as $item)
<div id="modalEditPelanggaran{{ $item->id_pelanggaran }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Edit Pelanggaran Santri</h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalEditPelanggaran{{ $item->id_pelanggaran }}')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form
            action="{{ route('pelanggaran-santri.update', $item->id_pelanggaran) }}"
            method="POST"
            class="modal-form"
            enctype="multipart/form-data"
            data-validation-title="Perubahan pelanggaran belum lengkap">
            @csrf
            @method('PUT')

            <input type="hidden" name="form_type" value="edit_pelanggaran">
            <input type="hidden" name="id_pelanggaran" value="{{ $item->id_pelanggaran }}">
            <input type="hidden" name="keyword" value="{{ $keyword }}">
            <input type="hidden" name="tahun_pelajaran" value="{{ $tahunPelajaran }}">
            <input type="hidden" name="periode_id" value="{{ $periodeId }}">
            <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
            <input type="hidden" name="status_penyelesaian_filter" value="{{ $statusPenyelesaian }}">

            @if ($errors->any() && old('form_type') == 'edit_pelanggaran' && old('id_pelanggaran') == $item->id_pelanggaran)
            <div class="alert-modern">
                <strong>Perubahan belum bisa disimpan</strong>
                <span>
                    Silahkan periksa kembali data pelanggaran yang wajib diisi sebelum menyimpan perubahan.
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
                <label>Tanggal</label>
                <input
                    type="date"
                    name="tanggal"
                    value="{{ old('tanggal', $item->tanggal) }}">
            </div>

            <div class="form-group">
                <label>Jenis Pelanggaran</label>
                <select name="jenis_pelanggaran_id" class="jenis-pelanggaran-edit">
                    <option value="">Pilih Jenis Pelanggaran</option>

                    @foreach ($jenisPelanggaran as $jenis)
                    <option
                        value="{{ $jenis->id_jenis_pelanggaran }}"
                        data-poin="{{ $jenis->poin }}"
                        {{ old('jenis_pelanggaran_id', $item->jenis_pelanggaran_id) == $jenis->id_jenis_pelanggaran ? 'selected' : '' }}>
                        {{ $jenis->kode_kategori }} - {{ $jenis->nama_pelanggaran }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Poin Negatif</label>
                <input
                    type="number"
                    name="poin_negatif"
                    value="{{ old('poin_negatif', $item->poin_negatif) }}"
                    readonly>
            </div>

            <div class="form-group">
                <label>Status Penyelesaian</label>
                <select name="status_penyelesaian">
                    <option value="Belum Selesai" {{ old('status_penyelesaian', $item->status_penyelesaian) == 'Belum Selesai' ? 'selected' : '' }}>
                        Belum Selesai
                    </option>
                    <option value="Selesai" {{ old('status_penyelesaian', $item->status_penyelesaian) == 'Selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>
                </select>
            </div>
            <div class="form-group">
                <label>Bukti Pelanggaran</label>

                @if ($item->bukti)
                <div style="margin-bottom: 8px;">
                    <button
                        type="button"
                        class="btn btn-sm"
                        onclick="openModal('modalBuktiPelanggaran{{ $item->id_pelanggaran }}')">
                        Lihat Bukti Saat Ini
                    </button>
                </div>
                @endif

                <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf">

                <small>
                    Kosongkan jika tidak ingin mengganti bukti.
                </small>
            </div>
            <div class="form-group">
                <label>Tindak Lanjut</label>
                <textarea
                    name="tindak_lanjut"
                    rows="3"
                    placeholder="Catatan tindak lanjut">{{ old('tindak_lanjut', $item->tindak_lanjut) }}</textarea>
            </div>

            <div class="modal-actions">
                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeModal('modalEditPelanggaran{{ $item->id_pelanggaran }}')">
                    Batal
                </button>

                <button type="submit" class="btn">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@if ($item->bukti)
<div id="modalBuktiPelanggaran{{ $item->id_pelanggaran }}" class="modal-overlay">
    <div class="modal-box modal-bukti-box">
        <div class="modal-header modal-header-full">
            <h2>Bukti Pelanggaran</h2>
        </div>

        <div class="bukti-preview">
            @php
            $buktiUrl = asset('storage/' . $item->bukti);
            $isPdf = strtolower(pathinfo($item->bukti, PATHINFO_EXTENSION)) === 'pdf';
            @endphp

            @if ($isPdf)
            <iframe src="{{ $buktiUrl }}" class="bukti-pdf"></iframe>
            @else
            <img src="{{ $buktiUrl }}" alt="Bukti Pelanggaran">
            @endif
        </div>

        <div class="modal-actions">
            <button
                type="button"
                class="btn btn-secondary"
                onclick="closeModal('modalBuktiPelanggaran{{ $item->id_pelanggaran }}')">
                Tutup
            </button>
        </div>
    </div>
</div>
@endif
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const kategoriSelect = document.getElementById('kode_kategori_pelanggaran');
        const jenisSelect = document.getElementById('jenis_pelanggaran_id');
        const poinInput = document.getElementById('poin_negatif_preview');
        const dataElement = document.getElementById('jenisPelanggaranData');

        if (!kategoriSelect || !jenisSelect || !poinInput || !dataElement) {
            return;
        }

        const jenisData = JSON.parse(dataElement.dataset.jenis || '[]');
        const oldJenisId = dataElement.dataset.oldJenis || '';

        function resetJenisSelect(message) {
            jenisSelect.innerHTML = '';
            const option = document.createElement('option');
            option.value = '';
            option.textContent = message;
            jenisSelect.appendChild(option);
            jenisSelect.disabled = true;
            poinInput.value = '';
        }

        function renderJenisByKategori(kodeKategori, selectedJenisId = '') {
            jenisSelect.innerHTML = '';

            if (!kodeKategori) {
                resetJenisSelect('Pilih kategori terlebih dahulu');
                return;
            }

            const filteredJenis = jenisData.filter(function(item) {
                return String(item.kode_kategori) === String(kodeKategori);
            });

            if (filteredJenis.length === 0) {
                resetJenisSelect('Jenis pelanggaran belum tersedia');
                return;
            }

            const defaultOption = document.createElement('option');
            defaultOption.value = '';
            defaultOption.textContent = 'Pilih Jenis Pelanggaran';
            jenisSelect.appendChild(defaultOption);

            filteredJenis.forEach(function(item) {
                const option = document.createElement('option');
                option.value = item.id;
                option.dataset.poin = item.poin;
                option.textContent = item.nama_pelanggaran + ' (' + item.poin + ' poin)';

                if (String(selectedJenisId) === String(item.id)) {
                    option.selected = true;
                }

                jenisSelect.appendChild(option);
            });

            jenisSelect.disabled = false;
            updatePoinPreview();
        }

        function updatePoinPreview() {
            const selectedOption = jenisSelect.options[jenisSelect.selectedIndex];
            const poin = selectedOption ? selectedOption.dataset.poin : '';
            poinInput.value = poin || '';
        }

        kategoriSelect.addEventListener('change', function() {
            renderJenisByKategori(this.value);
        });

        jenisSelect.addEventListener('change', updatePoinPreview);

        renderJenisByKategori(kategoriSelect.value, oldJenisId);
    });
</script>

@if ($openModal == 'tambah')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        openModal('modalTambahPelanggaran');
    });
</script>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterPelanggaranForm');
        const keywordInput = document.getElementById('filter_keyword');
        const kelasSelect = document.getElementById('filter_kelas_id');
        const statusSelect = document.getElementById('filter_status_penyelesaian');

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

        const santriLabelInput = document.getElementById('santri_label_pelanggaran');
        const santriIdInput = document.getElementById('santri_id_pelanggaran');
        const santriResults = document.getElementById('santri_results_pelanggaran');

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

        document.addEventListener('click', function(event) {
            if (!event.target.closest('.action-dropdown')) {
                document.querySelectorAll('.action-menu.show').forEach(function(menu) {
                    menu.classList.remove('show');
                });
            }
        });

        const hasErrors = "{{ $errors->any() ? '1' : '0' }}";
        const formType = "{{ old('form_type') }}";

        if (hasErrors === '1' && formType === 'tambah_pelanggaran') {
            openModal('modalTambahPelanggaran');

            setTimeout(function() {
                const modal = document.getElementById('modalTambahPelanggaran');
                const error = modal ? modal.querySelector('.alert-modern') : null;

                if (error) {
                    error.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            }, 100);
        }

        document.querySelectorAll('.jenis-pelanggaran-edit').forEach(function(select) {
            select.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const poin = selectedOption ? selectedOption.dataset.poin : '';
                const form = this.closest('form');
                const poinInput = form ? form.querySelector('input[name="poin_negatif"]') : null;

                if (poinInput) {
                    poinInput.value = poin || '';
                }
            });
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