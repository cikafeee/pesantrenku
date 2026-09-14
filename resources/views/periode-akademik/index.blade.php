@extends('layouts.app')

@section('title', 'Periode Akademik')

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

    .filter-form {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .filter-form input {
        width: 260px;
        height: 38px;
        padding: 0 12px;
        font-size: 14px;
        border-radius: 7px;
    }

    .table-periode {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
        font-size: 13px;
    }

    .table-periode th,
    .table-periode td {
        padding: 9px 10px;
        font-size: 13px;
        vertical-align: middle;
        text-align: center;
    }

    .table-periode th {
        white-space: nowrap;
    }

    /* Lebar masing-masing kolom */
    .table-periode .col-no {
        width: 55px;
    }

    .table-periode .col-tahun {
        width: 170px;
    }

    .table-periode .col-semester {
        width: 120px;
    }

    .table-periode .col-tanggal {
        width: 150px;
    }

    .table-periode .col-status {
        width: 140px;
    }

    .table-periode .col-aksi {
        width: 90px;
    }

    .btn-edit-periode {
        min-width: 58px;
        min-height: 32px;
        padding: 6px 11px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 500;
    }

    .badge-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        color: #fff;
        white-space: nowrap;
    }

    .badge-aktif {
        background: #16a34a;
    }

    .badge-nonaktif {
        background: #6b7280;
    }

    .alert-success {
        background: #ecfdf5;
        color: #166534;
        border: 1px solid #bbf7d0;
        padding: 12px 14px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 14px;
        font-weight: 200;
        box-shadow: 0 4px 12px rgba(22, 101, 52, 0.06);
    }
</style>

<div class="page-header-action">
    <h1>Periode Semester</h1>

    <button type="button" class="btn" onclick="openModal('modalTambahPeriode')">
        Tambah Periode
    </button>
</div>

@if (session('success'))
<div class="alert-success">
    {{ session('success') }}
</div>
@endif

<form action="{{ route('periode-akademik.index') }}" method="GET" class="filter-form">
    <input
        type="text"
        name="keyword"
        value="{{ $keyword }}"
        placeholder="Cari tahun / semester / status">

    <button type="submit" class="btn">
        Cari
    </button>

    @if ($keyword)
    <a href="{{ route('periode-akademik.index') }}" class="btn btn-secondary">
        Reset
    </a>
    @endif
</form>

<table class="table-periode">
    <thead>
        <tr>
            <th class="col-no">No</th>
            <th class="col-tahun">Tahun Pelajaran</th>
            <th class="col-semester">Semester</th>
            <th class="col-tanggal">Tanggal Mulai</th>
            <th class="col-tanggal">Tanggal Selesai</th>
            <th class="col-status">Status</th>
            <th class="col-aksi">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($periodeAkademik as $item)
        <tr>
            <td class="col-no">
                {{ $loop->iteration }}
            </td>

            <td class="col-tahun">
                {{ $item->tahun_pelajaran }}
            </td>

            <td class="col-semester">
                {{ $item->semester }}
            </td>

            <td class="col-tanggal">
                {{ $item->tanggal_mulai
            ? \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y')
            : '-' }}
            </td>

            <td class="col-tanggal">
                {{ $item->tanggal_selesai
            ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d/m/Y')
            : '-' }}
            </td>

            <td class="col-status">
                <span
                    class="
                badge-status
                {{ $item->status === 'Aktif'
                    ? 'badge-aktif'
                    : 'badge-nonaktif' }}
            ">

                    {{ $item->status }}
                </span>
            </td>

            <td class="col-aksi">
                <button
                    type="button"
                    class="btn btn-warning btn-edit-periode"
                    onclick="openModal(
                'modalEditPeriode{{ $item->id_periode }}'
            )">

                    Edit
                </button>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" style="text-align: center;">
                Data periode semester belum tersedia.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<div id="modalTambahPeriode" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Tambah Periode Semester</h2>
            <button type="button" class="modal-close" onclick="closeModal('modalTambahPeriode')">X</button>
        </div>

        <form action="{{ route('periode-akademik.store') }}" method="POST" class="modal-form">
            @csrf

            @if ($errors->any() && old('form_type') === 'tambah_periode')
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <input type="hidden" name="form_type" value="tambah_periode">

            <div class="form-group">
                <label>Tahun Pelajaran</label>
                <input type="text" name="tahun_pelajaran" value="{{ old('tahun_pelajaran') }}" placeholder="Contoh: 2026/2027" required>
            </div>

            <div class="form-group">
                <label>Semester</label>
                <select name="semester" required>
                    <option value="">Pilih Semester</option>
                    <option value="Ganjil" {{ old('semester') === 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                    <option value="Genap" {{ old('semester') === 'Genap' ? 'selected' : '' }}>Genap</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}">
            </div>

            <div class="form-group">
                <label>Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}">
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="Tidak Aktif" {{ old('status') === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    <option value="Aktif" {{ old('status') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambahPeriode')">Batal</button>
                <button type="submit" class="btn">Simpan</button>
            </div>
        </form>
    </div>
</div>

@foreach ($periodeAkademik as $item)
<div id="modalEditPeriode{{ $item->id_periode }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Edit Periode Semester</h2>
            <button type="button" class="modal-close" onclick="closeModal('modalEditPeriode{{ $item->id_periode }}')">X</button>
        </div>

        <form action="{{ route('periode-akademik.update', $item->id_periode) }}" method="POST" class="modal-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Tahun Pelajaran</label>
                <input type="text" name="tahun_pelajaran" value="{{ old('tahun_pelajaran', $item->tahun_pelajaran) }}" required>
            </div>

            <div class="form-group">
                <label>Semester</label>
                <select name="semester" required>
                    <option value="Ganjil" {{ old('semester', $item->semester) === 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                    <option value="Genap" {{ old('semester', $item->semester) === 'Genap' ? 'selected' : '' }}>Genap</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $item->tanggal_mulai) }}">
            </div>

            <div class="form-group">
                <label>Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $item->tanggal_selesai) }}">
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="Tidak Aktif" {{ old('status', $item->status) === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    <option value="Aktif" {{ old('status', $item->status) === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalEditPeriode{{ $item->id_periode }}')">Batal</button>
                <button type="submit" class="btn">Update</button>
            </div>
        </form>
    </div>
</div>
@endforeach

@if ($errors->any() && old('form_type') === 'tambah_periode')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        openModal('modalTambahPeriode');
    });
</script>
@endif
@endsection