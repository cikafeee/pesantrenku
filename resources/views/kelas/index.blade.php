@extends('layouts.app')

@section('title', 'Data Kelas')

@section('content')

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
    .table-master th:nth-child(1),
    .table-master th:nth-child(3) {
        text-align: center;
    }

    .action-buttons {
        display: inline-flex;
        gap: 6px;
        align-items: center;
        justify-content: center;
    }

    .action-form {
        display: inline;
        margin: 0;
    }

    .btn-sm {
        padding: 6px 10px;
        font-size: 12px;
        border-radius: 6px;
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

    .action-dropdown {
        position: relative;
        display: inline-block;
    }

    .btn-action-menu {
        width: 28px;
        height: 28px;
        border: none;
        border-radius: 7px;
        background: #f3f4f6;
        color: #374151;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
    }

    .btn-action-menu:hover {
        background: #e5e7eb;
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
</style>

<div class="page-toolbar">
    <h1>Data Kelas</h1>

    <button type="button" class="btn" onclick="openModal('modalTambahKelas')">
        Tambah Kelas
    </button>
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

<table class="table-master">
    <thead>
        <tr>
            <th style="width: 60px;">No</th>
            <th>Nama Kelas</th>
            <th style="width: 160px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($kelas as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
                <strong>{{ $item->nama_kelas }}</strong>
            </td>
            <td>
                <div class="action-dropdown">
                    <button
                        type="button"
                        class="btn-action-menu"
                        onclick="toggleActionMenu('menuKelas{{ $item->id_kelas }}')">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>

                    <div id="menuKelas{{ $item->id_kelas }}" class="action-menu">
                        <button type="button" onclick="openModal('modalEditKelas{{ $item->id_kelas }}')">
                            <i class="bi bi-pencil-square"></i>
                            Edit
                        </button>

                        <form action="{{ route('kelas.destroy', $item->id_kelas) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="text-danger" onclick="return confirm('Yakin ingin menghapus kelas ini?')">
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
            <td colspan="3">Belum ada data kelas.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div id="modalTambahKelas" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Tambah Kelas</h2>
            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalTambahKelas')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('kelas.store') }}" method="POST" class="modal-form">
            @csrf

            <div class="form-group">
                <label>Nama Kelas</label><br>
                <input type="text" name="nama_kelas" value="{{ old('nama_kelas') }}">
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn">Simpan</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambahKelas')">Batal</button>
            </div>
        </form>
    </div>
</div>

@foreach ($kelas as $item)
<div id="modalEditKelas{{ $item->id_kelas }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Edit Kelas</h2>
            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalEditKelas{{ $item->id_kelas }}')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('kelas.update', $item->id_kelas) }}" method="POST" class="modal-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Kelas</label><br>
                <input type="text" name="nama_kelas" value="{{ $item->nama_kelas }}">
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn">Update</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalEditKelas{{ $item->id_kelas }}')">Batal</button>
            </div>
        </form>
    </div>
</div>
@endforeach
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