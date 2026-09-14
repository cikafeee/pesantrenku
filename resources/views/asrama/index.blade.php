@extends('layouts.app')

@section('title', 'Data Asrama')

@section('content')

<style>
    .page-header-action {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 22px;
    }

    .page-header-action h1 {
        margin: 0;
    }

    .filter-form {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .filter-form input {
        width: 260px;
        height: 38px;
        padding: 0 12px;
        font-size: 14px;
        border-radius: 7px;
    }

    .table-compact th,
    .table-compact td {
        padding: 10px 12px;
        font-size: 14px;
        vertical-align: middle;
    }

    .table-compact .col-status {
        width: 120px;
    }

    .table-compact .col-aksi {
        width: 80px;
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

    .text-center {
        text-align: center;
    }
</style>
<div class="page-header-action">
    <h1>Data Asrama</h1>

    <button type="button" class="btn" onclick="openModal('modalTambahAsrama')">
        Tambah Asrama
    </button>
</div>

<form action="{{ route('asrama.index') }}" method="GET" class="filter-form">
    <input
        type="text"
        name="keyword"
        value="{{ $keyword }}"
        placeholder="Cari asrama / kelas...">

    <button type="submit" class="btn">Cari</button>

    @if ($keyword)
    <a href="{{ route('asrama.index') }}" class="btn btn-secondary">Reset</a>
    @endif
</form>

<table class="table-compact">
    <thead>
        <tr>
            <th style="width: 140px;">Nama Asrama</th>
            <th style="width: 120px;">Kelas</th>
            <th>Wali Asrama</th>
            <th class="col-status">Status</th>
            <th class="col-aksi">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($asrama as $item)
        @php
        $menuId = 'menuAsrama' . $item->id_asrama;
        @endphp

        <tr>
            <td>{{ $item->nama_asrama }}</td>

            <td>
                {{ $item->kelas->nama_kelas ?? '-' }}
            </td>

            <td>
                @if ($item->musyrif->count() > 0)
                {{ $item->musyrif->pluck('nama_musyrif')->unique()->join(', ') }}
                @else
                -
                @endif
            </td>
            <td class="text-center">
                <span class="badge-status {{ $item->status == 'Aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">
                    {{ $item->status }}
                </span>
            </td>
            <td class="col-aksi">
                <div class="action-dropdown">
                    <button
                        type="button"
                        class="btn-action-menu btn-toggle-action"
                        data-menu-id="{{ $menuId }}">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>

                    <div id="{{ $menuId }}" class="action-menu">
                        <button
                            type="button"
                            onclick="openModal(
            'modalEditAsrama{{ $item->id_asrama }}'
        )">

                            <i class="bi bi-pencil-square"></i>
                            Edit
                        </button>

                        <button
                            type="button"
                            class="danger"
                            onclick="openModal(
            'modalHapusAsrama{{ $item->id_asrama }}'
        )">

                            <i class="bi bi-trash"></i>
                            Hapus
                        </button>
                    </div>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align: center;">
                Data asrama belum tersedia.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<div id="modalTambahAsrama" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Tambah Asrama</h2>
            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalTambahAsrama')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('asrama.store') }}" method="POST" class="modal-form">
            @csrf

            <input type="hidden" name="form_type" value="tambah_asrama">

            @if ($errors->any() && old('form_type') == 'tambah_asrama')
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="form-group">
                <label>Kelas</label>
                <select name="kelas_id" required>
                    <option value="">Pilih Kelas</option>
                    @foreach ($kelas as $k)
                    <option value="{{ $k->id_kelas }}" {{ old('kelas_id') == $k->id_kelas ? 'selected' : '' }}>
                        {{ $k->nama_kelas }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Nama Asrama</label>
                <input type="text" name="nama_asrama" value="{{ old('nama_asrama') }}" required>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambahAsrama')">Batal</button>
                <button type="submit" class="btn">Simpan</button>
            </div>
        </form>
    </div>
</div>

@foreach ($asrama as $item)
<div id="modalEditAsrama{{ $item->id_asrama }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Edit Asrama</h2>
            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalEditAsrama{{ $item->id_asrama }}')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('asrama.update', $item->id_asrama) }}" method="POST" class="modal-form">
            @csrf
            @method('PUT')

            <input type="hidden" name="form_type" value="edit_asrama">
            <input type="hidden" name="id_asrama" value="{{ $item->id_asrama }}">

            @if ($errors->any() && old('form_type') == 'edit_asrama' && old('id_asrama') == $item->id_asrama)
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="form-group">
                <label>Kelas</label>
                <select name="kelas_id" required>
                    <option value="">Pilih Kelas</option>
                    @foreach ($kelas as $k)
                    <option value="{{ $k->id_kelas }}" {{ old('kelas_id', $item->kelas_id) == $k->id_kelas ? 'selected' : '' }}>
                        {{ $k->nama_kelas }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Nama Asrama</label>
                <input type="text" name="nama_asrama" value="{{ old('nama_asrama', $item->nama_asrama) }}" required>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="Aktif" {{ old('status', $item->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Tidak Aktif" {{ old('status', $item->status) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalEditAsrama{{ $item->id_asrama }}')">Batal</button>
                <button type="submit" class="btn">Update</button>
            </div>
        </form>
    </div>
</div>

<div
    id="modalHapusAsrama{{ $item->id_asrama }}"
    class="modal-overlay">

    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>
                Hapus Data Asrama
            </h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal(
                    'modalHapusAsrama{{ $item->id_asrama }}'
                )">

                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div
            style="
                padding: 14px 16px;
                margin-bottom: 18px;
                background: #fef2f2;
                color: #991b1b;
                border: 1px solid #fecaca;
                border-left: 5px solid #dc2626;
                border-radius: 10px;
                line-height: 1.55;
            ">

            <strong
                style="
                    display: block;
                    margin-bottom: 5px;
                ">

                Konfirmasi penghapusan
            </strong>

            Data Asrama
            <strong>
                {{ $item->nama_asrama }}
            </strong>
            akan dihapus dari sistem.

            <br>

            Pastikan data tersebut sudah tidak digunakan
            oleh santri atau Musyrif.
        </div>

        <form
            action="{{ route(
                'asrama.destroy',
                $item->id_asrama
            ) }}"
            method="POST">

            @csrf
            @method('DELETE')

            <div class="modal-actions">
                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeModal(
                        'modalHapusAsrama{{ $item->id_asrama }}'
                    )">

                    Batal
                </button>

                <button
                    type="submit"
                    class="btn btn-danger">

                    <i class="bi bi-trash"></i>
                    Hapus
                </button>
            </div>
        </form>
    </div>
</div>
@endforeach

@if ($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const formType = "{{ old('form_type') }}";
        const asramaId = "{{ old('id_asrama') }}";

        let modalId = 'modalTambahAsrama';

        if (formType === 'edit_asrama' && asramaId !== '') {
            modalId = 'modalEditAsrama' + asramaId;
        }

        openModal(modalId);
    });
</script>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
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