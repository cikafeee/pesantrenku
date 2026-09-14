@extends('layouts.app')

@section('title', 'Detail Rekap Kedisiplinan')

@section('content')

@php
$tindakLanjut = $tindakLanjut ?? collect();
$statusTindakLanjut = $statusTindakLanjut ?? $status ?? '';

$bolehTindakLanjut = $bolehTindakLanjut ?? (($sisaPoin ?? $poinAkhir ?? 100) < 80);
    $tindakLanjutTerakhir=$tindakLanjutTerakhir ?? $tindakLanjut->first();
    $tindakLanjutSelesai = $tindakLanjutSelesai ?? $tindakLanjut->where('status', 'Selesai')->first();
    @endphp

    <style>
        .detail-page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 18px;
        }

        .detail-page-header h1 {
            margin: 0;
            font-size: 26px;
            line-height: 1.25;
            font-weight: 700;
        }

        .detail-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .detail-summary-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 22px;
            align-items: start;
        }

        .detail-table-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
            align-self: start;
        }

        .detail-table-card h3 {
            margin: 0;
            padding: 14px 16px;
            font-size: 16px;
            font-weight: 700;
            color: #1f6f5f;
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
        }

        .detail-mini-table {
            width: 100%;
            border-collapse: collapse;
        }

        .detail-mini-table th,
        .detail-mini-table td {
            padding: 10px 14px;
            font-size: 14px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }

        .detail-mini-table tr:last-child th,
        .detail-mini-table tr:last-child td {
            border-bottom: none;
        }

        .detail-mini-table th {
            width: 38%;
            background: #fcfcfc;
            color: #374151;
            text-align: left;
            font-weight: 600;
            white-space: nowrap;
        }

        .detail-mini-table td {
            color: #111827;
            font-weight: 500;
        }

        @media (max-width: 900px) {
            .detail-summary-section {
                grid-template-columns: 1fr;
            }
        }

        .summary-card {
            background: #f0fdfa;
            border: 1px solid #99f6e4;
            border-radius: 8px;
            padding: 10px 12px;
        }

        .badge-status,
        .badge-pelaksanaan {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            max-width: 100%;
            padding: 5px 9px;
            border-radius: 9px;
            font-size: 11.5px;
            font-weight: 750;
            line-height: 1.25;
            text-align: center;
            white-space: normal;
            overflow-wrap: anywhere;
            word-break: normal;
            box-sizing: border-box;
        }

        .badge-aman {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .badge-panggilan1 {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .badge-sp1 {
            background: #ffedd5;
            color: #9a3412;
            border: 1px solid #fed7aa;
        }

        .badge-sp2 {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .badge-sp3 {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .badge-pleno {
            background: #f3e8ff;
            color: #6b21a8;
            border: 1px solid #d8b4fe;
        }

        .section-title {
            margin: 22px 0 10px;
            font-size: 20px;
        }

        .table-detail th,
        .table-detail td {
            text-align: center;
            vertical-align: middle;
        }

        .table-detail .text-left {
            text-align: left;
        }

        .detail-actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .badge-belum {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .badge-proses {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .badge-selesai {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .status-action-row {
            display: block;
            margin: 10px 0 22px;
        }

        .btn-disabled {
            background: #9ca3af !important;
            color: #ffffff !important;
            cursor: not-allowed !important;
            opacity: 0.75;
            pointer-events: none;
        }

        .action-note {
            display: inline-flex;
            align-items: center;
            margin-left: 10px;
            color: rgb(74, 78, 85);
            font-size: 13px;
            font-weight: 500;
        }

        .status-card {
            width: fit-content;
            min-width: 260px;
            background: #f0fdfa;
            border: 1px solid #99f6e4;
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 10px;
        }

        .status-action-row .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .table-detail,
        .table-tindak-lanjut {
            font-size: 13px;
        }

        .table-detail th,
        .table-detail td,
        .table-tindak-lanjut th,
        .table-tindak-lanjut td {
            padding: 8px 10px;
            vertical-align: middle;
        }

        .table-detail th,
        .table-tindak-lanjut th {
            white-space: nowrap;
        }

        .table-detail td,
        .table-tindak-lanjut td {
            line-height: 1.35;
        }

        .table-detail .text-left,
        .table-tindak-lanjut .text-left {
            text-align: left;
        }

        /* ===== Detail Rekap Table Compact ===== */
        .detail-section {
            margin-top: 22px;
        }

        .detail-section h2 {
            font-size: 20px;
            line-height: 1.3;
            margin: 0 0 12px 0;
            font-weight: 700;
            color: #2f2f2f;
        }

        .detail-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: #ffffff;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .detail-table th,
        .detail-table td {
            padding: 9px 11px;
            font-size: 13px;
            line-height: 1.35;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        .detail-table th {
            background: #f3f4f6;
            color: #2f2f2f;
            font-weight: 700;
            text-align: left;
        }

        .detail-table tr:last-child td {
            border-bottom: none;
        }

        .detail-table .text-center {
            text-align: center;
        }

        .detail-table .text-left {
            text-align: left;
        }

        .detail-empty {
            padding: 14px;
            font-size: 13px;
            color: #6b7280;
        }

        .detail-table td.text-center {
            text-align: center;
        }

        .detail-table .badge-pelaksanaan {
            min-width: 72px;
        }

        .detail-table small {
            color: #64748b;
            font-size: 11.5px;
            line-height: 1.35;
        }

        .riwayat-tindak-lanjut-table {
            min-width: 980px;
        }

        .riwayat-tindak-lanjut-table th,
        .riwayat-tindak-lanjut-table td {
            padding: 12px 14px;
            vertical-align: middle;
        }

        .riwayat-tindak-lanjut-table .col-rtl-no {
            width: 60px;
            text-align: center;
        }

        .riwayat-tindak-lanjut-table .col-rtl-tanggal {
            width: 140px;
            text-align: center;
        }

        .riwayat-tindak-lanjut-table .col-rtl-tindak {
            width: 260px;
        }

        .riwayat-tindak-lanjut-table .col-rtl-poin {
            width: 90px;
            text-align: center;
        }

        .riwayat-tindak-lanjut-table .col-rtl-status {
            width: 190px;
            text-align: center;
        }

        .riwayat-tindak-lanjut-table .col-rtl-hasil {
            width: auto;
        }

        .tindak-lanjut-title {
            display: block;
            font-size: 14px;
            font-weight: 800;
            color: #111827;
            line-height: 1.35;
        }

        .tindak-lanjut-meta {
            display: block;
            margin-top: 4px;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.35;
        }

        .status-tindak-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .status-tindak-note {
            color: #64748b;
            font-size: 11.5px;
            font-weight: 600;
            line-height: 1.35;
            max-width: 150px;
        }

        .hasil-tindak-title {
            display: block;
            color: #111827;
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .hasil-tindak-text {
            color: #111827;
            font-size: 13px;
            line-height: 1.45;
        }

        .hasil-pengasuhan-block {
            margin-top: 10px;
        }

        .hasil-pengasuhan-block.no-margin {
            margin-top: 0;
        }

        .form-help-text {
            display: block;
            margin-top: 6px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.4;
        }
    </style>

    @php
    $badgeClass = 'badge-aman';

    $sisaPoinTampil = $sisaPoin ?? $poinAkhir ?? 100;

    if ($sisaPoinTampil <= 0) {
        $badgeClass='badge-pleno' ;
        } elseif ($sisaPoinTampil <=19) {
        $badgeClass='badge-sp3' ;
        } elseif ($sisaPoinTampil <=39) {
        $badgeClass='badge-sp2' ;
        } elseif ($sisaPoinTampil <=59) {
        $badgeClass='badge-sp1' ;
        } elseif ($sisaPoinTampil <=79) {
        $badgeClass='badge-panggilan1' ;
        }
        @endphp

        <div class="detail-page-header">
        <div>
            <h1 style="margin-bottom:8px;">Detail Rekap Kedisiplinan</h1>

            <div style="display:inline-flex; align-items:center; gap:8px; color:#374151; font-size:14px; font-weight:600;">
                <strong style="color:#1F6F5F;">Semester {{ $semester ?? '-' }}</strong>
                <span style="width:5px; height:5px; border-radius:999px; background:#9ca3af; display:inline-block;"></span>
                <span>Tahun Pelajaran {{ $tahunPelajaran ?? '-' }}</span>
            </div>
        </div>

        <div class="detail-actions">
            <a href="{{ route('rekap-kedisiplinan.index', ['periode_id' => $periodeId ?? null]) }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
        </div>

        <div class="detail-summary-section">
            <div class="detail-table-card">

                <h3>Informasi Santri</h3>

                <table class="detail-mini-table">
                    <tr>
                        <th>Nama Santri</th>
                        <td>{{ $santri->nama_santri ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>NIS</th>
                        <td>{{ str_pad($santri->nis, 7, '0', STR_PAD_LEFT) }}</td>
                    </tr>
                    <tr>
                        <th>Kelas</th>
                        <td>{{ $santri->kelas->nama_kelas ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Halaqah</th>
                        <td>
                            {{ $santri->halaqah->nama_halaqah ?? '-' }}
                            @if (!empty($santri->halaqah->grade_halaqah))
                            - Grade {{ $santri->halaqah->grade_halaqah }}
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Musyrif</th>
                        <td>{{ $santri->musyrif->nama_musyrif ?? '-' }}</td>
                    </tr>
                </table>
            </div>

            <div class="detail-table-card">
                <h3>Ringkasan Poin</h3>
                <table class="detail-mini-table">
                    <tr>
                        <th>Poin Awal</th>
                        <td>{{ $poinAwal ?? 100 }}</td>
                    </tr>
                    <tr>
                        <th>Poin Berkurang</th>
                        <td style="color:#b91c1c; font-weight:700;">-{{ $totalNegatif ?? 0 }}</td>
                    </tr>
                    <tr>
                        <th>Poin Pemulihan</th>
                        <td style="color:#166534; font-weight:700;">+{{ $totalPositif ?? 0 }}</td>
                    </tr>
                    <tr>
                        <th>Sisa Poin</th>
                        <td style="font-weight:800;">{{ $sisaPoin ?? $poinAkhir ?? 100 }}</td>
                    </tr>
                    @php
                    $statusTampil = $statusTindakLanjut ?? 'Aman';

                    $statusClass = 'badge-aman';

                    if ($statusTampil === 'Peringatan ke-1') {
                    $statusClass = 'badge-panggilan1';
                    } elseif ($statusTampil === 'SP 1') {
                    $statusClass = 'badge-sp1';
                    } elseif ($statusTampil === 'SP 2') {
                    $statusClass = 'badge-sp2';
                    } elseif ($statusTampil === 'SP 3') {
                    $statusClass = 'badge-sp3';
                    } elseif ($statusTampil === 'Drop Out') {
                    $statusClass = 'badge-pleno';
                    }
                    @endphp

                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge-status {{ $statusClass }}">
                                {{ $statusTampil }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="status-action-row">
            @if (!$bolehTindakLanjut)
            <button type="button" class="btn btn-disabled" disabled>
                Tidak Diperlukan
            </button>

            <small class="action-note">
                Sisa poin santri masih aman, sehingga tindak lanjut belum diperlukan.
            </small>

            @elseif ($role === 'musyrif' && !$tindakLanjutDalamProses)
            <button
                type="button"
                class="btn"
                onclick="openModal('modalTindakLanjut')">
                Ajukan Tindak Lanjut
            </button>

            @elseif ($role === 'musyrif' && $tindakLanjutDalamProses)
            <button type="button" class="btn btn-disabled" disabled>
                Tindak Lanjut Dalam Proses
            </button>

            <small class="action-note">
                Menunggu hasil tindak lanjut dari Bagian Pengasuhan.
            </small>

            @elseif ($role === 'pengasuhan' && $tindakLanjutDalamProses)
            <button
                type="button"
                class="btn"
                onclick="openModal('modalCatatTindakLanjut{{ $tindakLanjutDalamProses->id_tindak_lanjut }}')">
                Catat Tindak Lanjut
            </button>

            @elseif ($role === 'pengasuhan' && !$tindakLanjutDalamProses)
            <button type="button" class="btn btn-disabled" disabled>
                Belum Ada Pengajuan
            </button>

            <small class="action-note">
                Tindak lanjut menunggu pengajuan dari Musyrif.
            </small>
            @endif
        </div>

        <div class="detail-section">
            <h2>Riwayat Pelanggaran</h2>

            <div class="detail-table-wrapper">
                <table class="detail-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 60px;">No</th>
                            <th class="text-center" style="width: 130px;">Tanggal</th>
                            <th>Pelanggaran</th>
                            <th class="text-center" style="width: 90px;">Poin</th>
                            <th class="text-center" style="width: 130px;">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pelanggaran as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>

                            <td class="text-center">
                                {{ $item->tanggal ?? '-' }}
                            </td>

                            <td>
                                <strong>{{ $item->jenisPelanggaran->nama_pelanggaran ?? '-' }}</strong>
                                <br>
                                <small>
                                    {{ $item->jenisPelanggaran->kategori_pelanggaran ?? '-' }}
                                </small>
                            </td>

                            <td class="text-center">
                                {{ $item->poin_negatif ?? 0 }}
                            </td>

                            <td class="text-center">
                                {{ $item->status_pelanggaran ?? '-' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align: center;">
                                Belum ada riwayat pelanggaran.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="detail-section">
            <h2>Riwayat Prestasi</h2>

            <div class="detail-table-wrapper">
                <table class="detail-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 60px;">No</th>
                            <th class="text-center" style="width: 130px;">Tanggal</th>
                            <th>Prestasi / Reward</th>
                            <th class="text-center" style="width: 90px;">Poin</th>
                            <th class="text-center" style="width: 100px;">Bukti</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($prestasi as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>

                            <td class="text-center">
                                {{ $item->tanggal ?? '-' }}
                            </td>

                            <td>
                                <strong>{{ $item->jenisPrestasi->nama_prestasi ?? '-' }}</strong>
                                <br>
                                <small>
                                    Tingkat: {{ $item->jenisPrestasi->tingkat ?? '-' }}
                                </small>
                            </td>

                            <td class="text-center">
                                {{ $item->poin_positif ?? 0 }}
                            </td>

                            <td class="text-center">
                                @if (!empty($item->bukti))
                                <a href="{{ asset('storage/' . $item->bukti) }}" target="_blank" class="btn btn-sm">
                                    Lihat
                                </a>
                                @else
                                -
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align: center;">
                                Belum ada riwayat prestasi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="detail-section">
            <h2>Riwayat Tindak Lanjut</h2>

            <div class="detail-table-wrapper">
                <table class="detail-table riwayat-tindak-lanjut-table">
                    <thead>
                        <tr>
                        <tr>
                            <th class="col-rtl-no">No</th>
                            <th class="col-rtl-tanggal">Tanggal</th>
                            <th class="col-rtl-tindak">Tindak Lanjut</th>
                            <th class="col-rtl-poin">Poin Kedisiplinan Saat Diajukan</th>
                            <th class="col-rtl-status">Status</th>
                            <th class="col-rtl-hasil">Hasil</th>
                        </tr>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($tindakLanjut as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>

                            <td class="text-center">
                                {{ $item->tanggal_tindak_lanjut ? \Carbon\Carbon::parse($item->tanggal_tindak_lanjut)->format('d/m/Y') : '-' }}
                            </td>

                            <td>
                                <span class="tindak-lanjut-title">
                                    {{ $item->jenis_tindak_lanjut ?? '-' }}
                                </span>

                                @if (!empty($item->nomor_surat))
                                <span class="tindak-lanjut-meta">
                                    No. Surat: {{ $item->nomor_surat }}
                                </span>
                                @endif
                            </td>

                            <td class="text-center">
                                {{ $item->poin_saat_tindakan ?? 0 }}
                            </td>

                            <td class="text-center">
                                @php
                                $badgePelaksanaanClass = match ($item->status) {
                                'Dalam Proses' => 'badge-proses',
                                'Selesai' => 'badge-selesai',
                                default => 'badge-belum',
                                };
                                @endphp

                                <div class="status-tindak-box">
                                    <span class="badge-pelaksanaan {{ $badgePelaksanaanClass }}">
                                        {{ $item->status ?? '-' }}
                                    </span>

                                    @if (!empty($item->penindakLanjut))
                                    <span class="status-tindak-note">
                                        Ditindaklanjuti oleh {{ $item->penindakLanjut->name }}
                                    </span>
                                    @elseif (!empty($item->pengaju))
                                    <span class="status-tindak-note">
                                        Diajukan oleh {{ $item->pengaju->name }}
                                    </span>
                                    @endif
                                </div>
                            </td>

                            <td>
                                @if (!empty($item->catatan))
                                <span class="hasil-tindak-title">Catatan Musyrif</span>
                                <div class="hasil-tindak-text">
                                    {{ $item->catatan }}
                                </div>
                                @endif

                                @if (!empty($item->hasil_penanganan))
                                <div class="hasil-pengasuhan-block {{ empty($item->catatan) ? 'no-margin' : '' }}">
                                    <span class="hasil-tindak-title">Hasil Pengasuhan</span>
                                    <div class="hasil-tindak-text">
                                        {{ $item->hasil_penanganan }}
                                    </div>
                                </div>
                                @elseif ($item->status === 'Dalam Proses')
                                <div class="hasil-tindak-text" style="color:#64748b;">
                                    Menunggu catatan tindak lanjut dari Bagian Pengasuhan.
                                </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align: center;">
                                Belum ada tindak lanjut yang dicatat.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div id="modalTindakLanjut" class="modal-overlay">
            <div class="modal-box">
                <div class="modal-header modal-header-full">
                    <h2>Ajukan Tindak Lanjut</h2>

                    <button
                        type="button"
                        class="modal-close"
                        onclick="closeModal('modalTindakLanjut')">
                        X
                    </button>
                </div>

                <form
                    action="{{ route('tindak-lanjut-kedisiplinan.store') }}"
                    method="POST"
                    class="modal-form">
                    @csrf

                    @if ($errors->any())
                    <div class="alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <input type="hidden" name="santri_id" value="{{ $santri->id_santri }}">
                    <input type="hidden" name="tahun_pelajaran" value="{{ $tahunPelajaran }}">

                    <div class="detail-item" style="margin-bottom: 16px;">
                        <strong>Santri</strong>
                        <span>
                            {{ $santri->nama_santri }} |
                            {{ $santri->nis }} |
                            {{ $santri->kelas->nama_kelas ?? '-' }}
                        </span>
                    </div>

                    <div class="form-group">
                        <label>Jenis Tindak Lanjut</label>

                        <input
                            type="text"
                            value="{{ $statusTindakLanjut }}"
                            readonly>

                        <small class="form-help-text">
                            Jenis tindak lanjut ditentukan
                            berdasarkan sisa poin kedisiplinan santri.
                        </small>
                    </div>

                    <div class="form-group">
                        <label>Catatan Musyrif</label>

                        <textarea
                            name="catatan"
                            rows="4"
                            required>{{ old('catatan') }}</textarea>
                    </div>

                    <div class="modal-actions">
                        <button type="button"
                            class="btn btn-secondary"
                            onclick="closeModal('modalTindakLanjut')">
                            Batal
                        </button>

                        <button type="submit" class="btn">
                            Kirim ke Pengasuhan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if ($role === 'pengasuhan' && $tindakLanjutDalamProses)
        <div
            id="modalCatatTindakLanjut{{ $tindakLanjutDalamProses->id_tindak_lanjut }}"
            class="modal-overlay">
            <div class="modal-box">
                <div class="modal-header modal-header-full">
                    <h2>Catat Tindak Lanjut</h2>

                    <button
                        type="button"
                        class="modal-close"
                        onclick="closeModal('modalCatatTindakLanjut{{ $tindakLanjutDalamProses->id_tindak_lanjut }}')">
                        X
                    </button>
                </div>

                <form
                    action="{{ route('tindak-lanjut-kedisiplinan.update', $tindakLanjutDalamProses->id_tindak_lanjut) }}"
                    method="POST"
                    class="modal-form">
                    @csrf
                    @method('PUT')

                    <div class="detail-item" style="margin-bottom: 16px;">
                        <strong>Catatan Musyrif</strong>
                        <span>{{ $tindakLanjutDalamProses->catatan ?? '-' }}</span>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Tindak Lanjut</label>

                        <input
                            type="date"
                            name="tanggal_tindak_lanjut"
                            value="{{ old('tanggal_tindak_lanjut', date('Y-m-d')) }}"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Ditangani Oleh</label>

                        <input
                            type="text"
                            name="ditangani_oleh"
                            value="{{ old('ditangani_oleh', 'Bagian Pengasuhan') }}"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Nomor Surat</label>

                        <input
                            type="text"
                            name="nomor_surat"
                            value="{{ old('nomor_surat') }}"
                            placeholder="Opsional">
                    </div>

                    <div class="form-group">
                        <label>Hasil Penanganan</label>

                        <textarea
                            name="hasil_penanganan"
                            rows="4"
                            required
                            placeholder="Tuliskan hasil tindak lanjut yang dilakukan Bagian Pengasuhan">{{ old('hasil_penanganan') }}</textarea>
                    </div>

                    <div class="modal-actions">
                        <button type="button"
                            class="btn btn-secondary"
                            onclick="closeModal('modalCatatTindakLanjut{{ $tindakLanjutDalamProses->id_tindak_lanjut }}')">
                            Batal
                        </button>

                        <button type="submit" class="btn">
                            Simpan Hasil Tindak Lanjut
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif

        @foreach ($tindakLanjut as $item)
        <div
            id="modalEditTindakLanjut{{ $item->id_tindak_lanjut }}"
            class="modal-overlay">
            <div class="modal-box">
                <div class="modal-header modal-header-full">
                    <h2>Edit Tindak Lanjut</h2>

                    <button
                        type="button"
                        class="modal-close"
                        onclick="closeModal('modalEditTindakLanjut{{ $item->id_tindak_lanjut }}')">
                        X
                    </button>
                </div>

                <form
                    action="{{ route('tindak-lanjut-kedisiplinan.update', $item->id_tindak_lanjut) }}"
                    method="POST"
                    class="modal-form">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="form_type" value="edit_tindak_lanjut">
                    <input type="hidden" name="id_tindak_lanjut" value="{{ $item->id_tindak_lanjut }}">

                    @if ($errors->any() && old('form_type') == 'edit_tindak_lanjut' && old('id_tindak_lanjut') == $item->id_tindak_lanjut)
                    <div class="alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="form-group">
                        <label>Jenis Tindak Lanjut</label>
                        <select name="jenis_tindak_lanjut" required>
                            @foreach ([
                            'Peringatan ke-1',
                            'SP 1',
                            'SP 2',
                            'SP 3',
                            'Drop Out'
                            ] as $jenis)
                            <option
                                value="{{ $jenis }}"
                                {{ $item->jenis_tindak_lanjut === $jenis ? 'selected' : '' }}>
                                {{ $jenis }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Tindak Lanjut</label>
                        <input
                            type="date"
                            name="tanggal_tindak_lanjut"
                            value="{{ $item->tanggal_tindak_lanjut->format('Y-m-d') }}"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Status Pelaksanaan</label>
                        <select name="status" required>
                            @foreach ([
                            'Belum Dilaksanakan',
                            'Dalam Proses',
                            'Selesai'
                            ] as $statusPelaksanaan)
                            <option
                                value="{{ $statusPelaksanaan }}"
                                {{ $item->status === $statusPelaksanaan ? 'selected' : '' }}>
                                {{ $statusPelaksanaan }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Ditangani Oleh</label>
                        <input
                            type="text"
                            name="ditangani_oleh"
                            value="{{ $item->ditangani_oleh }}">
                    </div>

                    <div class="form-group">
                        <label>Nomor Surat</label>
                        <input
                            type="text"
                            name="nomor_surat"
                            value="{{ $item->nomor_surat }}">
                    </div>

                    <div class="form-group">
                        <label>Hasil Tindak Lanjut</label>
                        <textarea name="hasil_penanganan" rows="3">{{ $item->hasil_penanganan }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Catatan</label>
                        <textarea name="catatan" rows="3">{{ $item->catatan }}</textarea>
                    </div>

                    <div class="modal-actions">
                        <button
                            type="button"
                            class="btn btn-secondary"
                            onclick="closeModal('modalEditTindakLanjut{{ $item->id_tindak_lanjut }}')">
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

        @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const oldFormType = "{{ old('form_type') }}";
                const oldTindakLanjutId = "{{ old('id_tindak_lanjut') }}";

                let modalId = 'modalTindakLanjut';

                if (oldFormType === 'edit_tindak_lanjut' && oldTindakLanjutId !== '') {
                    modalId = 'modalEditTindakLanjut' + oldTindakLanjutId;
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
            });
        </script>
        @endif
        @endsection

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