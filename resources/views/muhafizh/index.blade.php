@extends('layouts.app')

@section('title', 'Data Muhafizh')

@section('content')

@php
$role = strtolower(auth()->user()->role ?? '');

$bolehKelolaMuhafizh = in_array(
$role,
[
'pengasuhan',
'waka_tahfizh',
],
true
);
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
    .table-master td:nth-child(7),
    .table-master td:nth-child(8),
    .table-master td:nth-child(9),
    .table-master th:nth-child(1),
    .table-master th:nth-child(3),
    .table-master th:nth-child(4),
    .table-master th:nth-child(6),
    .table-master th:nth-child(7),
    .table-master th:nth-child(8),
    .table-master th:nth-child(9) {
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

    .table-muhafizh-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #ffffff;
    }

    .table-muhafizh {
        width: 100%;
        min-width: 980px;
        table-layout: fixed;
        border-collapse: collapse;
        font-size: 13px;
    }

    .table-muhafizh th,
    .table-muhafizh td {
        border: 1px solid #e5e7eb;
        padding: 10px 12px;
        vertical-align: middle;
    }

    .table-muhafizh th {
        background: #f3f4f6;
        color: #111827;
        font-weight: 700;
        white-space: nowrap;
    }

    .table-muhafizh .col-no {
        width: 55px;
        text-align: center;
    }

    .table-muhafizh .col-nama {
        width: 210px;
        text-align: left;
    }

    .table-muhafizh .col-jenjang {
        width: 110px;
        text-align: center;
    }

    .table-muhafizh .col-grade {
        width: 95px;
        text-align: center;
    }

    .table-muhafizh .col-kelompok {
        width: 160px;
        text-align: center;
    }

    .table-muhafizh .col-kapasitas {
        width: 110px;
        text-align: center;
    }

    .table-muhafizh .col-hp {
        width: 130px;
        text-align: center;
    }

    .table-muhafizh .col-status {
        width: 105px;
        text-align: center;
    }

    .table-muhafizh .col-aksi {
        width: 70px;
        text-align: center;
    }

    .table-muhafizh .action-dropdown {
        display: inline-flex;
        justify-content: center;
        align-items: center;
    }

    .capacity-status {
        margin-top: 4px;
        font-size: 10px;
        font-weight: 700;
    }

    .capacity-overload {
        color: #dc2626;
    }

    .capacity-full {
        color: #b45309;
    }

    .capacity-available {
        color: #15803d;
    }

    .capacity-unset {
        color: #64748b;
    }
</style>

<div class="page-toolbar">
    <h1>Data Muhafizh</h1>

    @if ($bolehKelolaMuhafizh)
    <button
        type="button"
        class="btn"
        onclick="openModal('modalTambahMuhafizh')">

        Tambah Muhafizh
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
    <form action="{{ route('muhafizh.index') }}" method="GET" class="form-inline">
        <input
            type="text"
            name="keyword"
            value="{{ $keyword }}"
            placeholder="Cari nama / jenjang / grade">

        <button type="submit" class="btn">Cari</button>

        @if ($keyword)
        <a href="{{ route('muhafizh.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>
</div>
<div class="table-muhafizh-wrapper">
    <table class="table-muhafizh">
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-nama">Nama Muhafizh</th>
                <th class="col-jenjang">Jenjang</th>
                <th class="col-grade">Grade</th>
                <th class="col-kelompok">Kelompok</th>
                <th class="col-kapasitas">Kapasitas</th>
                <th class="col-hp">No HP</th>
                <th class="col-status">Status</th>
                @if ($bolehKelolaMuhafizh)
                <th class="col-aksi">Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse ($muhafizh as $item)
            <tr>
                <td class="col-no">{{ $loop->iteration }}</td>

                <td class="col-nama">
                    <strong>{{ $item->nama_muhafizh }}</strong>
                </td>

                <td class="col-jenjang">
                    {{ $item->tingkat_kelas ? 'Kelas ' . $item->tingkat_kelas : '-' }}
                </td>

                <td class="col-grade">
                    {{ $item->grade_halaqah ? 'Grade ' . $item->grade_halaqah : '-' }}
                </td>

                <td class="col-kelompok">
                    {{ $item->kelompok_halaqah ?? '-' }}
                </td>

                <td class="col-kapasitas">
                    @php
                    $jumlahAktif = (int) (
                    $item->jumlah_santri_aktif ?? 0
                    );

                    $kapasitas = (int) (
                    $item->kapasitas_santri ?? 0
                    );

                    $overload =
                    $kapasitas > 0
                    &&
                    $jumlahAktif > $kapasitas;

                    $penuh =
                    $kapasitas > 0
                    &&
                    $jumlahAktif === $kapasitas;
                    @endphp

                    <strong>
                        {{ $jumlahAktif }}
                        /
                        {{ $kapasitas ?: '-' }}
                    </strong>

                    @if ($overload)
                    <div class="capacity-status capacity-overload">
                        Overload
                    </div>
                    @elseif ($penuh)
                    <div class="capacity-status capacity-full">
                        Penuh
                    </div>
                    @elseif ($kapasitas > 0)
                    <div class="capacity-status capacity-available">
                        Sisa {{ $kapasitas - $jumlahAktif }}
                    </div>
                    @else
                    <div class="capacity-status capacity-unset">
                        Belum diatur
                    </div>
                    @endif
                </td>

                <td class="col-hp">{{ $item->no_hp ?? '-' }}</td>

                <td class="col-status">
                    @if ($item->status === 'Aktif')
                    <span class="badge-status badge-aktif">Aktif</span>
                    @else
                    <span class="badge-status badge-nonaktif">Nonaktif</span>
                    @endif
                </td>

                @if ($bolehKelolaMuhafizh)
                <td class="col-aksi">
                    <div class="action-dropdown">
                        <button
                            type="button"
                            class="btn-action-menu"
                            onclick="toggleActionMenu('menuMuhafizh{{ $item->id_muhafizh }}')">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>

                        <div id="menuMuhafizh{{ $item->id_muhafizh }}" class="action-menu">
                            <button type="button" onclick="openModal('modalEditMuhafizh{{ $item->id_muhafizh }}')">
                                <i class="bi bi-pencil-square"></i>
                                Edit
                            </button>

                            <form
                                action="{{ route('muhafizh.destroy', $item->id_muhafizh) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus data muhafizh ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="text-danger">
                                    <i class="bi bi-trash"></i>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="{{ $bolehKelolaMuhafizh ? 9 : 8 }}" class="text-center">
                    Data muhafizh belum tersedia.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($bolehKelolaMuhafizh)
<div id="modalTambahMuhafizh" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Tambah Muhafizh</h2>
            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalTambahMuhafizh')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('muhafizh.store') }}" method="POST" class="modal-form">
            @csrf

            <div class="form-group">
                <label>Nama Muhafizh</label>
                <input
                    type="text"
                    name="nama_muhafizh"
                    value="{{ old('nama_muhafizh') }}"
                    required>
            </div>
            <div class="form-group">
                <label>Jenjang Kelas</label>
                <select name="tingkat_kelas" required>
                    <option value="">Pilih Jenjang</option>
                    @foreach ($tingkatKelas as $tingkat)
                    <option value="{{ $tingkat->tingkat_kelas }}" {{ old('tingkat_kelas') == $tingkat->tingkat_kelas ? 'selected' : '' }}>
                        Kelas {{ $tingkat->tingkat_kelas }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Grade Halaqah</label>
                <select name="grade_halaqah" required>
                    <option value="">Pilih Grade</option>
                    <option value="A" {{ old('grade_halaqah') == 'A' ? 'selected' : '' }}>Grade A</option>
                    <option value="B" {{ old('grade_halaqah') == 'B' ? 'selected' : '' }}>Grade B</option>
                    <option value="C" {{ old('grade_halaqah') == 'C' ? 'selected' : '' }}>Grade C</option>
                </select>
            </div>

            <div class="form-group">
                <label>Kelompok Halaqah</label>
                <input
                    type="text"
                    name="kelompok_halaqah"
                    value="{{ old('kelompok_halaqah') }}"
                    placeholder="Contoh: Kelompok 1 / An-Nuur 1"
                    required>
            </div>

            <div class="form-group">
                <label>Kapasitas Santri</label>
                <input
                    type="number"
                    name="kapasitas_santri"
                    value="{{ old('kapasitas_santri') }}"
                    min="1"
                    max="100"
                    placeholder="Opsional">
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
                <label>Status</label>
                <select name="status" required>
                    <option value="Aktif" {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ old('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambahMuhafizh')">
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

@if ($bolehKelolaMuhafizh)
@foreach ($muhafizh as $item)
<div id="modalEditMuhafizh{{ $item->id_muhafizh }}" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header modal-header-full">
            <h2>Edit Muhafizh</h2>
            <button
                type="button"
                class="modal-close"
                onclick="closeModal('modalEditMuhafizh{{ $item->id_muhafizh }}')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('muhafizh.update', $item->id_muhafizh) }}" method="POST" class="modal-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Muhafizh</label>
                <input
                    type="text"
                    name="nama_muhafizh"
                    value="{{ $item->nama_muhafizh }}"
                    required>
            </div>
            <div class="form-group">
                <label>Jenjang Kelas</label>
                <select name="tingkat_kelas" required>
                    <option value="">Pilih Jenjang</option>
                    @foreach ($tingkatKelas as $tingkat)
                    <option value="{{ $tingkat->tingkat_kelas }}" {{ old('tingkat_kelas', $item->tingkat_kelas) == $tingkat->tingkat_kelas ? 'selected' : '' }}>
                        Kelas {{ $tingkat->tingkat_kelas }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Grade Halaqah</label>
                <select name="grade_halaqah" required>
                    <option value="">Pilih Grade</option>
                    <option value="A" {{ old('grade_halaqah', $item->grade_halaqah) == 'A' ? 'selected' : '' }}>Grade A</option>
                    <option value="B" {{ old('grade_halaqah', $item->grade_halaqah) == 'B' ? 'selected' : '' }}>Grade B</option>
                    <option value="C" {{ old('grade_halaqah', $item->grade_halaqah) == 'C' ? 'selected' : '' }}>Grade C</option>
                </select>
            </div>

            <div class="form-group">
                <label>Kelompok Halaqah</label>
                <input
                    type="text"
                    name="kelompok_halaqah"
                    value="{{ old('kelompok_halaqah', $item->kelompok_halaqah) }}"
                    placeholder="Contoh: Kelompok 1 / An-Nuur 1"
                    required>
            </div>

            <div class="form-group">
                <label>Kapasitas Santri</label>
                <input
                    type="number"
                    name="kapasitas_santri"
                    value="{{ old('kapasitas_santri', $item->kapasitas_santri) }}"
                    min="1"
                    max="100"
                    placeholder="Opsional">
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
                    onclick="closeModal('modalEditMuhafizh{{ $item->id_muhafizh }}')">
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