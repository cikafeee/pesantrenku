@extends('layouts.app')

@section('title', 'Master Data User')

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

    .filter-row {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .filter-row input,
    .filter-row select {
        width: 210px;
        max-width: 210px;
        height: 38px;
        padding: 7px 10px;
        font-size: 14px;
    }

    .table-users th,
    .table-users td {
        font-size: 13px;
        vertical-align: middle;
    }

    .text-center {
        text-align: center;
    }

    .badge-user {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .badge-aktif {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .badge-nonaktif {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .badge-role {
        background: #eef2ff;
        color: #4338ca;
        border: 1px solid #c7d2fe;
    }

    .user-linked-info {
        display: block;
        color: #6b7280;
        font-size: 12px;
        margin-top: 3px;
    }

    /* NOTIF */
    .toast-notification {
        position: fixed;
        top: 24px;
        right: 24px;
        z-index: 9999;
        min-width: 280px;
        max-width: 380px;
        padding: 14px 16px;
        border-radius: 12px;
        background: #ecfdf5;
        color: #166534;
        border: 1px solid #bbf7d0;
        box-shadow: 0 14px 35px rgba(15, 23, 42, 0.14);
        display: flex;
        align-items: flex-start;
        gap: 10px;
        animation: slideToast 0.25s ease;
    }

    .toast-notification.toast-error {
        background: #fef2f2;
        color: #991b1b;
        border-color: #fecaca;
    }

    .toast-notification i {
        font-size: 18px;
        margin-top: 1px;
    }

    .toast-notification strong {
        display: block;
        font-size: 14px;
        margin-bottom: 2px;
    }

    .toast-notification span {
        display: block;
        font-size: 13px;
        line-height: 1.4;
    }

    @keyframes slideToast {
        from {
            opacity: 0;
            transform: translateX(16px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* TABLE USER MODERN */
    .table-users {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
        font-size: 13px;
    }

    .table-users th,
    .table-users td {
        border: 1px solid #e5e7eb;
        padding: 10px 12px;
        vertical-align: middle;
    }

    .table-users th {
        background: #f3f4f6;
        color: #111827;
        font-weight: 700;
        white-space: nowrap;
    }

    .table-users .col-no {
        width: 48px;
        text-align: center;
    }

    .table-users .col-nama {
        width: 220px;
        text-align: left;
    }

    .table-users .col-email {
        width: 230px;
        text-align: left;
    }

    .table-users .col-role {
        width: 170px;
        text-align: center;
    }

    .table-users .col-linked {
        width: 240px;
        text-align: left;
    }

    .table-users .col-status {
        width: 95px;
        text-align: center;
    }


    .user-name {
        display: block;
        font-weight: 700;
        color: #111827;
        line-height: 1.3;
    }

    .user-email {
        color: #334155;
        word-break: break-word;
    }

    .table-users .col-aksi {
        width: 70px;
        text-align: center;
    }

    .user-action-group {
        display: inline-flex;
        justify-content: center;
        align-items: center;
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
        min-width: 170px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        box-shadow: 0 14px 35px rgba(15, 23, 42, 0.14);
        z-index: 50;
        overflow: hidden;
    }

    .action-menu.show {
        display: block;
    }

    .action-menu button {
        width: 100%;
        background: #ffffff;
        border: none;
        padding: 10px 12px;
        text-align: left;
        cursor: pointer;
        font-size: 13px;
        color: #374151;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .action-menu button:hover {
        background: #f3f4f6;
    }

    .action-menu .text-danger {
        color: #b91c1c;
    }

    .table-users-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    @media (max-width: 1100px) {
        .table-users {
            min-width: 1120px;
        }
    }
</style>

<div class="page-header-action">
    <h1>Master Data User</h1>
</div>

@if (session('success'))
<div id="toastNotification" class="toast-notification">
    <i class="bi bi-check-circle"></i>
    <div>
        <strong>Berhasil</strong>
        <span>{{ session('success') }}</span>
    </div>
</div>
@endif

@if ($errors->any())
<div id="toastNotification" class="toast-notification toast-error">
    <i class="bi bi-exclamation-circle"></i>
    <div>
        <strong>Terjadi kesalahan</strong>
        <span>{{ $errors->first() }}</span>
    </div>
</div>
@endif

@if ($errors->any())
<div style="background:#fef2f2; color:#991b1b; border:1px solid #fecaca; padding:10px 12px; border-radius:8px; margin-bottom:14px;">
    <strong>Terjadi kesalahan:</strong>
    <ul style="margin:8px 0 0 18px;">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('users.index') }}" method="GET" class="filter-row">
    <input
        type="text"
        name="keyword"
        value="{{ $keyword }}"
        placeholder="Cari nama / email">

    <select name="role">
        <option value="">Semua Role</option>
        @php
        $roleOptions = [
        'pengasuhan' => 'Bag. Pengasuhan',
        'kepala' => 'Kepala Kepesantrenan',
        'musyrif' => 'Musyrif',
        'muhafizh' => 'Muhafizh',
        'waka_tahfizh' => 'Waka Tahfizh',
        'ketua_rayon' => 'Ketua Rayon',
        ];
        @endphp

        @foreach ($roleOptions as $itemRole => $labelRole)
        <option value="{{ $itemRole }}" {{ $role === $itemRole ? 'selected' : '' }}>
            {{ $labelRole }}
        </option>
        @endforeach
    </select>

    <select name="status">
        <option value="">Semua Status</option>
        <option value="Aktif" {{ $status === 'Aktif' ? 'selected' : '' }}>Aktif</option>
        <option value="Tidak Aktif" {{ $status === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
    </select>

    <button type="submit" class="btn">Filter</button>

    @if ($keyword || $role || $status)
    <a href="{{ route('users.index') }}" class="btn btn-secondary">Reset</a>
    @endif
</form>

<div class="table-users-wrapper">
    <table class="table-users">
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-nama">Nama User</th>
                <th class="col-email">Email</th>
                <th class="col-role">Role</th>
                <th class="col-linked">Terhubung Dengan</th>
                <th class="col-status">Status</th>
                <th class="col-aksi">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($users as $item)
            <tr>
                <td class="col-no">{{ $loop->iteration }}</td>

                <td class="col-nama">
                    <span class="user-name">{{ $item->name }}</span>
                </td>

                <td class="col-email">
                    <span class="user-email">{{ $item->email }}</span>
                </td>

                <td class="col-role">
                    <span class="badge-user badge-role">
                        {{ $roleOptions[$item->role] ?? ucfirst(str_replace('_', ' ', $item->role)) }}
                    </span>
                </td>

                <td class="col-linked">
                    @if ($item->role === 'musyrif')
                    {{ $item->musyrif->nama_musyrif ?? 'Belum terhubung ke data musyrif' }}

                    @if ($item->musyrif && $item->musyrif->asrama)
                    <span class="user-linked-info">
                        Asrama: {{ $item->musyrif->asrama->nama_asrama }}
                    </span>
                    @endif

                    @elseif ($item->role === 'muhafizh')
                    {{ $item->muhafizh->nama_muhafizh ?? 'Belum terhubung ke data muhafizh' }}

                    @if ($item->muhafizh && $item->muhafizh->kelas)
                    <span class="user-linked-info">
                        Kelas: {{ $item->muhafizh->kelas->nama_kelas }}
                    </span>
                    @endif

                    @elseif ($item->role === 'pengasuhan')
                    Bagian Pengasuhan

                    @elseif ($item->role === 'kepala')
                    Kepala Kepesantrenan

                    @elseif ($item->role === 'waka_tahfizh')
                    Waka Tahfizh

                    @elseif ($item->role === 'ketua_rayon')
                    Ketua Rayon

                    @else
                    -
                    @endif
                </td>

                <td class="col-status">
                    <span class="badge-user {{ $item->status === 'Aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">
                        {{ $item->status }}
                    </span>
                </td>

                <td class="col-aksi">
                    @php
                    $menuId = 'menuUser' . $item->id;
                    @endphp

                    <div class="action-dropdown">
                        <button
                            type="button"
                            class="btn-action-menu btn-toggle-action"
                            data-menu-id="{{ $menuId }}">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>

                        <div id="{{ $menuId }}" class="action-menu">
                            @if ($item->status === 'Aktif')
                            <form action="{{ route('users.update-status', $item->id) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="status" value="Tidak Aktif">

                                <button
                                    type="submit"
                                    class="text-danger"
                                    onclick="return confirm('Nonaktifkan user ini?')">
                                    <i class="bi bi-person-x"></i>
                                    Nonaktifkan
                                </button>
                            </form>
                            @else
                            <form action="{{ route('users.update-status', $item->id) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="status" value="Aktif">

                                <button type="submit">
                                    <i class="bi bi-person-check"></i>
                                    Aktifkan
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Data pengguna tidak ditemukan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.btn-toggle-action').forEach(function(button) {
            button.addEventListener('click', function(event) {
                event.stopPropagation();

                const menuId = this.dataset.menuId;
                toggleUserActionMenu(menuId);
            });
        });

        document.addEventListener('click', function(event) {
            if (!event.target.closest('.action-dropdown')) {
                document.querySelectorAll('.action-menu.show').forEach(function(menu) {
                    menu.classList.remove('show');
                });
            }
        });

        const toast = document.getElementById('toastNotification');

        if (toast) {
            setTimeout(function() {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(16px)';
                toast.style.transition = 'all 0.25s ease';

                setTimeout(function() {
                    toast.remove();
                }, 300);
            }, 3000);
        }
    });

    function toggleUserActionMenu(menuId) {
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
@endsection