@extends('layouts.app')
@section('title', 'Jenis Pelanggaran')
@section('content')

<style>
    .table-jenis-pelanggaran {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
        font-size: 13px;
    }

    .table-jenis-pelanggaran th,
    .table-jenis-pelanggaran td {
        border: 1px solid #e5e7eb;
        padding: 10px 12px;
        vertical-align: middle;
    }

    .table-jenis-pelanggaran th {
        background: #f3f4f6;
        color: #111827;
        font-weight: 700;
        white-space: nowrap;
    }

    .table-jenis-pelanggaran .col-no {
        width: 50px;
        text-align: center;
    }

    .table-jenis-pelanggaran .col-kategori {
        width: 330px;
        text-align: left;
    }

    .table-jenis-pelanggaran .col-jenis {
        width: auto;
        text-align: left;
    }

    .table-jenis-pelanggaran .col-poin {
        width: 75px;
        text-align: center;
    }

    .table-jenis-pelanggaran .col-aksi {
        width: 70px;
        text-align: center;
    }

    .kategori-cell {
        display: grid;
        grid-template-columns: 34px 1fr;
        align-items: center;
        column-gap: 12px;
        width: 100%;
    }

    .kategori-code {
        width: 28px;
        height: 28px;
        border-radius: 9px;
        background: #ecfdf5;
        color: #0f766e;
        border: 1px solid #99f6e4;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        justify-self: center;
        font-size: 13px;
        font-weight: 800;
        line-height: 1;
    }

    .kategori-name {
        display: block;
        min-width: 0;
        font-size: 13px;
        font-weight: 700;
        color: #111827;
        line-height: 1.35;
        text-align: left;
        word-break: normal;
    }

    .table-jenis-pelanggaran .action-dropdown {
        display: inline-flex;
        justify-content: center;
        align-items: center;
    }

    .table-jenis-pelanggaran .btn-action-menu {
        margin: 0 auto;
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

    .modal-box {
        border: none !important;
        box-shadow: 0 18px 50px rgba(15, 23, 42, 0.18);
    }

    .modal-header-full {
        border-bottom: none !important;
        box-shadow: none !important;
    }

    .modal-actions {
        border-top: none !important;
        box-shadow: none !important;
    }

    .modal-box::-webkit-scrollbar {
        width: 0;
        height: 0;
    }

    .modal-box {
        scrollbar-width: none;
    }

    .col-kategori {
        font-size: 13px;
        color: #111827;
        vertical-align: middle;
    }

    .kategori-code {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 22px;
        height: 22px;
        margin-right: 6px;
        border-radius: 7px;
        background: #ecfdf5;
        color: #0f766e;
        border: 1px solid #99f6e4;
        font-size: 12px;
        font-weight: 800;
    }

    .kategori-name {
        font-size: 13px;
        font-weight: 600;
        color: #111827;
    }

    /* TABLE JENIS PELANGGARAN */
    .table-jenis-pelanggaran {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
        font-size: 13px;
    }

    .table-jenis-pelanggaran th,
    .table-jenis-pelanggaran td {
        border: 1px solid #e5e7eb;
        padding: 10px 12px;
        vertical-align: middle;
    }

    .table-jenis-pelanggaran th {
        background: #f3f4f6;
        color: #111827;
        font-weight: 700;
    }

    .table-jenis-pelanggaran .col-no {
        width: 55px;
        text-align: center;
    }

    .table-jenis-pelanggaran .col-kategori {
        width: 320px;
        text-align: left;
    }

    .table-jenis-pelanggaran .col-jenis {
        width: auto;
        text-align: left;
    }

    .table-jenis-pelanggaran .col-poin {
        width: 80px;
        text-align: center;
    }

    .table-jenis-pelanggaran .col-aksi {
        width: 70px;
        text-align: center;
    }

    .kategori-cell {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .kategori-badge {
        width: 30px;
        height: 30px;
        min-width: 30px;
        border-radius: 9px;
        background: #ccfbf1;
        color: #0f766e;
        border: 1px solid #5eead4;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 800;
        line-height: 1;
    }

    .kategori-text {
        flex: 1;
        min-width: 0;
        color: #111827;
        font-weight: 700;
        line-height: 1.35;
        text-align: left;
    }

    .table-jenis-pelanggaran .btn-action-menu {
        margin: 0 auto;
    }
</style>
<h1>Jenis Pelanggaran</h1>

<div class="form-inline" style="justify-content: space-between; margin-bottom: 20px;">
    <form action="{{ route('jenis-pelanggaran.index') }}" method="GET" class="form-inline">
        <input type="text" name="keyword" value="{{ $keyword }}" placeholder="Cari kategori / pelanggaran">
        <button type="submit" class="btn">Cari</button>

        @if ($keyword)
        <a href="{{ route('jenis-pelanggaran.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    @if (auth()->user()->role === 'pengasuhan')
    <button type="button" class="btn" onclick="openModal('modalTambahJenisPelanggaran')">
        Tambah Jenis Pelanggaran
    </button>
    @endif
</div>

<table class="table-jenis-pelanggaran">
    <thead>
        <tr>
            <th class="col-no">No</th>
            <th class="col-kategori">Kategori</th>
            <th class="col-jenis">Jenis Pelanggaran</th>
            <th class="col-poin">Poin</th>
            <th class="col-aksi">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($jenisPelanggaran as $item)
        <tr>
            <td class="col-no">{{ $loop->iteration }}</td>

            <td class="col-kategori">
                <div class="kategori-cell">
                    <span class="kategori-code">{{ $item->kode_kategori }}</span>
                    <span class="kategori-name">{{ $item->nama_kategori ?? $item->kategori_pelanggaran }}</span>
                </div>
            </td>

            <td class="col-jenis">{{ $item->nama_pelanggaran }}</td>

            <td class="col-poin">{{ $item->poin }}</td>

            <td class="col-aksi">
                @php
                $menuId = 'menuJenisPelanggaran' . $item->id_jenis_pelanggaran;
                @endphp

                <div class="action-dropdown">
                    <button
                        type="button"
                        class="btn-action-menu btn-toggle-action"
                        data-menu-id="{{ $menuId }}">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>

                    @if (auth()->user()->role === 'pengasuhan')
                    <div id="{{ $menuId }}" class="action-menu">
                        <button type="button" onclick="openModal('modalEditJenisPelanggaran{{ $item->id_jenis_pelanggaran }}')">
                            <i class="bi bi-pencil-square"></i>
                            Edit
                        </button>

                        <form action="{{ route('jenis-pelanggaran.destroy', $item->id_jenis_pelanggaran) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="text-danger" onclick="return confirm('Hapus jenis pelanggaran ini?')">
                                <i class="bi bi-trash"></i>
                                Hapus
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5">Data jenis pelanggaran belum tersedia.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div id="modalTambahJenisPelanggaran" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Tambah Jenis Pelanggaran</h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalTambahJenisPelanggaran')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('jenis-pelanggaran.store') }}" method="POST" class="modal-form">
            @csrf

            <input type="hidden" name="form_type" value="tambah_jenis_pelanggaran">

            @if ($errors->any() && old('form_type') == 'tambah_jenis_pelanggaran')
            <div class="alert-modern">
                <strong>Data jenis pelanggaran belum lengkap</strong>
                <span>
                    Silahkan isi kode kategori, nama kategori, jenis pelanggaran, poin, status, dan data lain yang diperlukan sebelum menyimpan.
                </span>
            </div>
            @endif

            <div class="form-group">
                <label>Kode Kategori</label>
                <input type="text" name="kode_kategori" value="{{ old('kode_kategori') }}" placeholder="Contoh: A">
            </div>

            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}" placeholder="Contoh: Kehadiran dan Kegiatan Belajar Mengajar">
            </div>

            <div class="form-group">
                <label>Jenis Pelanggaran</label>
                <textarea name="nama_pelanggaran" rows="3">{{ old('nama_pelanggaran') }}</textarea>
            </div>

            <div class="form-group">
                <label>Poin</label>
                <input type="number" name="poin" value="{{ old('poin') }}" min="0" max="100">
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ old('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn">Simpan</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambahJenisPelanggaran')">Batal</button>
            </div>
        </form>
    </div>
</div>

@foreach ($jenisPelanggaran as $item)
<div id="modalEditJenisPelanggaran{{ $item->id_jenis_pelanggaran }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Edit Jenis Pelanggaran</h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalEditJenisPelanggaran{{ $item->id_jenis_pelanggaran }}')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('jenis-pelanggaran.update', $item->id_jenis_pelanggaran) }}" method="POST" class="modal-form">
            @csrf
            @method('PUT')

            <input type="hidden" name="form_type" value="edit_jenis_pelanggaran">
            <input type="hidden" name="id_jenis_pelanggaran" value="{{ $item->id_jenis_pelanggaran }}">

            @if ($errors->any() && old('form_type') == 'edit_jenis_pelanggaran' && old('id_jenis_pelanggaran') == $item->id_jenis_pelanggaran)
            <div class="alert-modern">
                <strong>Perubahan belum bisa disimpan</strong>
                <span>
                    Silahkan periksa kembali data jenis pelanggaran yang wajib diisi sebelum menyimpan perubahan.
                </span>
            </div>
            @endif

            <div class="form-group">
                <label>Kode Kategori</label>
                <input type="text" name="kode_kategori" value="{{ $item->kode_kategori }}">
            </div>

            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" value="{{ $item->nama_kategori }}">
            </div>

            <div class="form-group">
                <label>Jenis Pelanggaran</label>
                <textarea name="nama_pelanggaran" rows="3">{{ $item->nama_pelanggaran }}</textarea>
            </div>

            <div class="form-group">
                <label>Poin</label>
                <input type="number" name="poin" value="{{ $item->poin }}" min="0" max="100">
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="Aktif" {{ $item->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ $item->status == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" rows="3">{{ $item->keterangan }}</textarea>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn">Update</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalEditJenisPelanggaran{{ $item->id_jenis_pelanggaran }}')">Batal</button>
            </div>
        </form>
    </div>
</div>
@endforeach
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

        const hasErrors = "{{ $errors->any() ? '1' : '0' }}";
        const formType = "{{ old('form_type') }}";
        const editId = "{{ old('id_jenis_pelanggaran') }}";

        if (hasErrors === '1') {
            let modalId = 'modalTambahJenisPelanggaran';

            if (formType === 'edit_jenis_pelanggaran' && editId !== '') {
                modalId = 'modalEditJenisPelanggaran' + editId;
            }

            openModal(modalId);

            setTimeout(function() {
                const modal = document.getElementById(modalId);
                const error = modal ? modal.querySelector('.alert-modern') : null;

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