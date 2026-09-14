@extends('layouts.app')
@section('title', 'Jenis Prestasi')
@section('content')

<style>
    .modal-header-full h2 {
        font-size: 26px;
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -0.01em;
        color: #262626;
        margin: 0;
    }

    .modal-form label,
    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }

    .modal-form input,
    .modal-form select,
    .modal-form textarea {
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        font-weight: 500;
        color: #1f2937;
        line-height: 1.5;
    }

    .modal-form input::placeholder,
    .modal-form textarea::placeholder {
        color: #9ca3af;
        font-weight: 400;
    }

    .modal-form textarea {
        resize: vertical;
    }

    /* TABLE JENIS PRESTASI */
    .table-jenis-prestasi {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
        font-size: 13px;
    }

    .table-jenis-prestasi th,
    .table-jenis-prestasi td {
        border: 1px solid #e5e7eb;
        padding: 10px 12px;
        vertical-align: middle;
        line-height: 1.35;
    }

    .table-jenis-prestasi th {
        background: #f3f4f6;
        color: #111827;
        font-weight: 700;
        white-space: nowrap;
    }

    .table-jenis-prestasi .col-no {
        width: 50px;
        text-align: center;
    }

    .table-jenis-prestasi .col-nama {
        width: auto;
        text-align: left;
    }

    .table-jenis-prestasi .col-tingkat {
        width: 180px;
        text-align: center;
    }

    .table-jenis-prestasi .col-poin {
        width: 75px;
        text-align: center;
    }

    .table-jenis-prestasi .col-aksi {
        width: 70px;
        text-align: center;
    }

    .prestasi-name {
        display: block;
        color: #111827;
        font-weight: 500;
        line-height: 1.4;
        text-align: left;
    }

    .tingkat-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 92px;
        padding: 5px 10px;
        border-radius: 999px;
        background: #f8fafc;
        color: #334155;
        border: 1px solid #cbd5e1;
        font-size: 12px;
        font-weight: 700;
        line-height: 1;
        white-space: nowrap;
    }

    .table-jenis-prestasi .action-dropdown {
        display: inline-flex;
        justify-content: center;
        align-items: center;
    }

    .table-jenis-prestasi .btn-action-menu {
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
</style>
<h1>Jenis Prestasi</h1>

@if ($errors->any())
<div class="alert-modern">
    <strong>Data jenis prestasi belum lengkap</strong>
    <span>
        Silahkan isi nama prestasi, tingkat, poin, status, dan data lain yang diperlukan sebelum menyimpan.
    </span>
</div>
@endif

<div class="form-inline" style="justify-content: space-between; margin-bottom: 20px;">
    <form action="{{ route('jenis-prestasi.index') }}" method="GET" class="form-inline">
        <input type="text" name="keyword" value="{{ $keyword }}" placeholder="Cari prestasi / tingkat">
        <button type="submit" class="btn">Cari</button>

        @if ($keyword)
        <a href="{{ route('jenis-prestasi.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    @if (auth()->user()->role === 'pengasuhan')
    <button type="button" class="btn" onclick="openModal('modalTambahJenisPrestasi')">
        Tambah Jenis Prestasi
    </button>
    @endif
</div>

<table class="table-jenis-prestasi">
    <thead>
        <tr>
            <th class="col-no">No</th>
            <th class="col-nama">Nama Prestasi / Reward</th>
            <th class="col-tingkat">Tingkat</th>
            <th class="col-poin">Poin</th>
            <th class="col-aksi">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($jenisPrestasi as $item)
        <tr>
            <td class="col-no">{{ $loop->iteration }}</td>

            <td class="col-nama">
                <span class="prestasi-name">
                    {{ $item->nama_prestasi }}
                </span>
            </td>

            <td class="col-tingkat">
                <span class="tingkat-badge">
                    {{ $item->tingkat ?? '-' }}
                </span>
            </td>

            <td class="col-poin">{{ $item->poin }}</td>

            <td class="col-aksi">
                @php
                $menuId = 'menuJenisPrestasi' . $item->id_jenis_prestasi;
                @endphp

                <div class="action-dropdown">
                    <button type="button" class="btn-action-menu btn-toggle-action" data-menu-id="{{ $menuId }}">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>

                    @if (auth()->user()->role === 'pengasuhan')
                    <div id="{{ $menuId }}" class="action-menu">
                        <button type="button" onclick="openModal('modalEditJenisPrestasi{{ $item->id_jenis_prestasi }}')">
                            <i class="bi bi-pencil-square"></i>
                            Edit
                        </button>

                        <form action="{{ route('jenis-prestasi.destroy', $item->id_jenis_prestasi) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="text-danger" onclick="return confirm('Hapus jenis prestasi ini?')">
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
            <td colspan="5">Data jenis prestasi belum tersedia.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div id="modalTambahJenisPrestasi" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Tambah Jenis Prestasi</h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalTambahJenisPrestasi')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('jenis-prestasi.store') }}" method="POST" class="modal-form">
            @csrf

            <div class="form-group">
                <label>Nama Prestasi / Reward</label>
                <textarea name="nama_prestasi" rows="3" placeholder="Contoh: Menambah hafalan Alquran 1 Juz selama 3 pekan">{{ old('nama_prestasi') }}</textarea>
            </div>

            <div class="form-group">
                <label>Tingkat</label>
                <input type="text" name="tingkat" value="{{ old('tingkat') }}" placeholder="Contoh: Kota / Antar Sekolah / Pesantren">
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
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambahJenisPrestasi')">Batal</button>
            </div>
        </form>
    </div>
</div>

@foreach ($jenisPrestasi as $item)
<div id="modalEditJenisPrestasi{{ $item->id_jenis_prestasi }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Edit Jenis Prestasi</h2>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalEditJenisPrestasi{{ $item->id_jenis_prestasi }}')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('jenis-prestasi.update', $item->id_jenis_prestasi) }}" method="POST" class="modal-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Prestasi / Reward</label>
                <textarea name="nama_prestasi" rows="3">{{ $item->nama_prestasi }}</textarea>
            </div>

            <div class="form-group">
                <label>Tingkat</label>
                <input type="text" name="tingkat" value="{{ $item->tingkat }}">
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
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalEditJenisPrestasi{{ $item->id_jenis_prestasi }}')">Batal</button>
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