@extends('layouts.app')

@section('title', 'Data Musyrif')

@section('content')

@php
$role = strtolower(auth()->user()->role ?? '');

$bisaKelolaMusyrif = in_array($role, [
'pengasuhan',
'ketua_rayon',
]);

$bisaHapusMusyrif = $role === 'pengasuhan';
@endphp

<style>
    .page-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 14px;
    }

    .page-toolbar h1 {
        margin: 0;
    }

    .form-inline {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .form-inline input {
        min-width: 260px;
    }

    .table-master {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .table-master th,
    .table-master td {
        padding: 9px 10px;
        border: 1px solid #e5e7eb;
        vertical-align: middle;
    }

    .table-master th {
        background: #f3f4f6;
        color: #2f2f2f;
        font-weight: 700;
    }

    .table-master td:nth-child(1),
    .table-master td:nth-child(3),
    .table-master td:nth-child(4),
    .table-master td:nth-child(6),
    .table-master th:nth-child(1),
    .table-master th:nth-child(3),
    .table-master th:nth-child(4),
    .table-master th:nth-child(6) {
        text-align: center;
    }

    .badge-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-aktif {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .badge-nonaktif {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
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
        top: 34px;
        min-width: 130px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 9px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        z-index: 50;
        overflow: hidden;
    }

    .action-menu.show {
        display: block;
    }

    .action-menu button {
        width: 100%;
        border: none;
        background: transparent;
        padding: 10px 12px;
        text-align: left;
        font-size: 13px;
        color: #374151;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .action-menu button:hover {
        background: #f9fafb;
    }

    .action-menu form {
        margin: 0;
    }

    .action-menu .text-danger {
        color: #dc2626;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        padding: 10px 12px;
        border-radius: 8px;
        margin-bottom: 14px;
        font-size: 13px;
        border: 1px solid #bbf7d0;
    }

    .alert-error {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
        border-radius: 8px;
        padding: 10px 12px;
        margin-bottom: 14px;
        font-size: 13px;
    }

    .alert-error ul {
        margin: 0 0 0 18px;
        padding: 0;
    }

    .text-center {
        text-align: center;
    }

    .table-musyrif-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #ffffff;
    }

    .table-musyrif {
        width: 100%;
        min-width: 760px;
        table-layout: fixed;
        border-collapse: collapse;
        font-size: 13px;
    }

    .table-musyrif th,
    .table-musyrif td {
        border: 1px solid #e5e7eb;
        padding: 10px 12px;
        vertical-align: middle;
    }

    .table-musyrif th {
        background: #f3f4f6;
        color: #111827;
        font-weight: 700;
        white-space: nowrap;
    }

    .table-musyrif .col-no {
        width: 55px;
        text-align: center;
    }

    .table-musyrif .col-nama {
        width: 220px;
        text-align: left;
    }

    .table-musyrif .col-hp {
        width: 130px;
        text-align: center;
    }

    .table-musyrif .col-status {
        width: 110px;
        text-align: center;
    }

    .table-musyrif .col-asrama {
        width: auto;
        text-align: center;
    }

    .table-musyrif .col-aksi {
        width: 70px;
        text-align: center;
    }

    .table-musyrif .action-dropdown {
        display: inline-flex;
        justify-content: center;
        align-items: center;
    }
</style>

<div class="page-toolbar">
    <h1>Data Musyrif</h1>

    @if ($bisaKelolaMusyrif)
    <button
        type="button"
        class="btn"
        onclick="openModal('modalTambahMusyrif')">

        Tambah Musyrif
    </button>
    @endif
</div>

@if ($errors->any())
<div class="alert-error">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="page-toolbar">
    <form action="{{ route('musyrif.index') }}" method="GET" class="form-inline">
        <input
            type="text"
            name="keyword"
            value="{{ $keyword }}"
            placeholder="Cari nama / asrama">

        <button type="submit" class="btn">Cari</button>

        @if ($keyword)
        <a href="{{ route('musyrif.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>
</div>

<div class="table-musyrif-wrapper">
    <table class="table-musyrif">
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-nama">Nama Musyrif</th>
                <th class="col-hp">No HP</th>
                <th class="col-status">Status</th>
                <th class="col-asrama">Wali Asrama</th>
                @if ($bisaKelolaMusyrif)
                <th class="col-aksi">Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse ($musyrif as $item)
            <tr>
                <td class="col-no">{{ $loop->iteration }}</td>

                <td class="col-nama">
                    <strong>{{ $item->nama_musyrif }}</strong>
                </td>

                <td class="col-hp">{{ $item->no_hp ?? '-' }}</td>

                <td class="col-status">
                    @if ($item->status === 'Aktif')
                    <span class="badge-status badge-aktif">Aktif</span>
                    @else
                    <span class="badge-status badge-nonaktif">Nonaktif</span>
                    @endif
                </td>

                <td class="col-asrama">
                    @if ($item->asrama)
                    {{ $item->asrama->nama_asrama }}
                    @if ($item->asrama->kelas)
                    - {{ $item->asrama->kelas->nama_kelas }}
                    @endif
                    @else
                    -
                    @endif
                </td>

                @if ($bisaKelolaMusyrif)
                <td class="col-aksi">
                    <div class="action-dropdown">
                        <button
                            type="button"
                            class="btn-action-menu"
                            onclick="toggleActionMenu('menuMusyrif{{ $item->id_musyrif }}')">

                            <i class="bi bi-three-dots-vertical"></i>
                        </button>

                        <div
                            id="menuMusyrif{{ $item->id_musyrif }}"
                            class="action-menu">

                            <button
                                type="button"
                                onclick="openModal('modalEditMusyrif{{ $item->id_musyrif }}')">

                                <i class="bi bi-pencil-square"></i>
                                Edit
                            </button>

                            @if ($bisaHapusMusyrif)
                            <form
                                action="{{ route('musyrif.destroy', $item->id_musyrif) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus data musyrif ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="text-danger">
                                    <i class="bi bi-trash"></i>
                                    Hapus
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="{{ $bisaKelolaMusyrif ? 6 : 5 }}" class="text-center">
                    Data musyrif belum tersedia.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($bisaKelolaMusyrif)
<div id="modalTambahMusyrif" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Tambah Musyrif</h2>
            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalTambahMusyrif')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('musyrif.store') }}" method="POST" class="modal-form">
            @csrf

            <div class="form-group">
                <label>Nama Musyrif</label>
                <input
                    type="text"
                    name="nama_musyrif"
                    value="{{ old('nama_musyrif') }}"
                    required>
            </div>

            <div class="form-group">
                <label>No HP</label>
                <input
                    type="text"
                    name="no_hp"
                    value="{{ old('no_hp') }}"
                    placeholder="Opsional">
            </div>

            <div class="form-group">
                <label>Wali Asrama</label>
                <select name="asrama_id">
                    <option value="">Pilih Asrama</option>
                    @foreach ($asrama as $a)
                    <option value="{{ $a->id_asrama }}" {{ old('asrama_id') == $a->id_asrama ? 'selected' : '' }}>
                        {{ $a->nama_asrama }}{{ $a->kelas ? ' - ' . $a->kelas->nama_kelas : '' }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="Aktif" {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ old('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambahMusyrif')">
                    Batal
                </button>
                <button type="submit" class="btn">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endif

@if ($bisaKelolaMusyrif)
@foreach ($musyrif as $item)
<div id="modalEditMusyrif{{ $item->id_musyrif }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Edit Musyrif</h2>
            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalEditMusyrif{{ $item->id_musyrif }}')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('musyrif.update', $item->id_musyrif) }}" method="POST" class="modal-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Musyrif</label>
                <input
                    type="text"
                    name="nama_musyrif"
                    value="{{ $item->nama_musyrif }}"
                    required>
            </div>

            <div class="form-group">
                <label>No HP</label>
                <input
                    type="text"
                    name="no_hp"
                    value="{{ $item->no_hp }}"
                    placeholder="Opsional">
            </div>

            <div class="form-group">
                <label>Asrama Pegangan</label>
                <select name="asrama_id">
                    <option value="">Pilih Asrama</option>
                    @foreach ($asrama as $a)
                    <option value="{{ $a->id_asrama }}" {{ old('asrama_id', $item->asrama_id) == $a->id_asrama ? 'selected' : '' }}>
                        {{ $a->nama_asrama }}{{ $a->kelas ? ' - ' . $a->kelas->nama_kelas : '' }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="Aktif" {{ $item->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ $item->status == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="modal-actions">
                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeModal('modalEditMusyrif{{ $item->id_musyrif }}')">
                    Batal
                </button>

                <button type="submit" class="btn">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endif

<script>
    function toggleActionMenu(id) {
        document.querySelectorAll('.action-menu').forEach(function(menu) {
            if (menu.id !== id) {
                menu.classList.remove('show');
            }
        });

        const targetMenu = document.getElementById(id);

        if (targetMenu) {
            targetMenu.classList.toggle('show');
        }
    }

    document.addEventListener('click', function(event) {
        if (!event.target.closest('.action-dropdown')) {
            document.querySelectorAll('.action-menu').forEach(function(menu) {
                menu.classList.remove('show');
            });
        }
    });
</script>
@endsection