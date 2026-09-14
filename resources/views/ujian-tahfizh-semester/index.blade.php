@extends('layouts.app')

@section('title', 'Ujian Tahfizh Semester')

@section('content')

<style>
    .ujian-semester-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .ujian-semester-header h1 {
        margin: 0 0 7px;
    }

    .periode-panel {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
    }

    .periode-panel strong {
        color: #1F6F5F;
    }

    .periode-dot {
        width: 5px;
        height: 5px;
        display: inline-block;
        background: #94a3b8;
        border-radius: 999px;
    }

    .ujian-stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 18px;
    }

    .ujian-stat-card {
        padding: 14px 16px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
    }

    .ujian-stat-card small {
        display: block;
        margin-bottom: 5px;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
    }

    .ujian-stat-card strong {
        color: #111827;
        font-size: 23px;
    }

    .ujian-toolbar {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 15px;
    }

    .ujian-toolbar input {
        width: 300px;
        max-width: 100%;
        height: 42px;
        padding: 8px 12px;
    }

    .ujian-table-card {
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .ujian-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .table-ujian-semester {
        width: 100%;
        min-width: 1150px;
        border-collapse: collapse;
        font-size: 13px;
    }

    .table-ujian-semester th,
    .table-ujian-semester td {
        padding: 11px 10px;
        border-right: 1px solid #e5e7eb;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
    }

    .table-ujian-semester th:last-child,
    .table-ujian-semester td:last-child {
        border-right: none;
    }

    .table-ujian-semester th {
        background: #f8fafc;
        color: #334155;
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }

    /* Lebar kolom Santri */
    .table-ujian-semester th:nth-child(3),
    .table-ujian-semester td:nth-child(3) {
        min-width: 180px;
    }

    /* Lebar kolom Grade */
    .table-ujian-semester th:nth-child(5),
    .table-ujian-semester td:nth-child(5) {
        min-width: 100px;
    }

    .table-ujian-semester tbody tr:last-child td {
        border-bottom: none;
    }

    .text-center {
        text-align: center;
    }

    .santri-info strong {
        display: block;
        margin-bottom: 3px;
        color: #111827;
    }

    .santri-info small {
        color: #64748b;
        font-size: 11px;
    }

    .badge-status-ujian {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-belum-dibuat {
        background: #f3f4f6;
        color: #4b5563;
        border: 1px solid #d1d5db;
    }

    .status-draft {
        background: #e0f2fe;
        color: #075985;
        border: 1px solid #bae6fd;
    }

    .status-draft-terkunci {
        background: #ede9fe;
        color: #5b21b6;
        border: 1px solid #c4b5fd;
    }

    .status-menunggu {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .status-disetujui {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .nilai-akhir {
        color: #111827;
        font-size: 15px;
        font-weight: 800;
    }

    @media (max-width: 850px) {
        .ujian-stat-grid {
            grid-template-columns: 1fr 1fr;
        }

        .ujian-semester-header {
            flex-direction: column;
        }

        .ujian-toolbar {
            flex-wrap: wrap;
        }

        .ujian-toolbar input {
            width: 100%;
        }
    }

    .modal-box-ujian-semester {
        width: min(760px, calc(100% - 30px));
        max-height: 90vh;
        overflow-y: auto;
    }

    .ujian-semester-info {
        width: calc(100% - 60px);
        margin: 0 auto 15px;
        padding: 12px 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }

    .ujian-semester-info strong {
        display: block;
        margin-bottom: 4px;
        color: #111827;
        font-size: 14px;
    }

    .ujian-semester-info small {
        color: #64748b;
        font-size: 12px;
    }

    .form-ujian-semester-grid {
        width: calc(100% - 60px);
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px 18px;
    }

    .form-ujian-semester-grid .form-group {
        margin-bottom: 0;
    }

    .form-ujian-semester-grid .form-group-full {
        grid-column: 1 / -1;
    }

    .form-ujian-semester-grid input,
    .form-ujian-semester-grid textarea {
        width: 100%;
    }

    .nilai-preview-card {
        grid-column: 1 / -1;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        padding: 12px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        border-radius: 10px;
    }

    .nilai-preview-item {
        text-align: center;
    }

    .nilai-preview-item small {
        display: block;
        margin-bottom: 4px;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
    }

    .nilai-preview-item strong {
        color: #166534;
        font-size: 18px;
    }

    .form-ujian-semester .modal-actions {
        width: calc(100% - 60px);
        margin: 18px auto 0;
        padding: 0 0 20px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        position: static;
        background: transparent;
        border-top: none;
        box-shadow: none;
    }

    .form-ujian-semester .modal-actions .btn {
        width: auto;
        min-width: 120px;
    }

    .ujian-form-note {
        grid-column: 1 / -1;
        display: flex;
        align-items: flex-start;
        gap: 8px;
        padding: 9px 11px;
        background: #f8fafc;
        color: #475569;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 12px;
        line-height: 1.45;
    }

    .ujian-form-note i {
        flex: 0 0 auto;
        margin-top: 1px;
        color: #1F6F5F;
    }

    @media (max-width: 700px) {
        .form-ujian-semester-grid {
            grid-template-columns: 1fr;
        }

        .form-ujian-semester-grid .form-group-full,
        .nilai-preview-card,
        .ujian-form-note {
            grid-column: auto;
        }
    }

    .ujian-action-group {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .ujian-action-form {
        display: inline-flex;
        margin: 0;
    }

    .btn-ajukan-ujian {
        background: #1F6F5F;
        color: #ffffff;
        border-color: #1F6F5F;
    }

    .btn-ajukan-ujian:hover {
        background: #18584c;
        border-color: #18584c;
    }

    .btn-status-menunggu {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
        cursor: not-allowed;
    }

    .btn-status-disetujui {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
        cursor: not-allowed;
    }

    .form-ujian-semester {
        width: 100%;
        padding: 0 !important;
        margin: 0;
        box-sizing: border-box;
    }

    .ujian-semester-info,
    .form-ujian-semester-grid,
    .form-ujian-semester .modal-actions {
        width: calc(100% - 60px);
        margin-left: auto;
        margin-right: auto;
        box-sizing: border-box;
    }

    .form-ujian-semester-grid input,
    .form-ujian-semester-grid textarea,
    .form-ujian-semester-grid select {
        width: 100%;
        max-width: none;
        box-sizing: border-box;
    }

    .ujian-controls {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }

    .ujian-controls .ujian-toolbar {
        margin-bottom: 0;
    }

    .ujian-batch-action {
        margin-left: auto;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
    }

    .btn-batch-disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }

    .batch-help-text {
        flex-basis: 100%;
        color: #64748b;
        font-size: 11px;
        line-height: 1.4;
        text-align: right;
    }

    .modal-confirm-pengajuan {
        width: min(500px, calc(100% - 30px));
    }

    .confirm-pengajuan-content {
        width: calc(100% - 60px);
        margin: 0 auto;
        text-align: center;
    }

    .confirm-pengajuan-icon {
        width: 55px;
        height: 55px;
        margin: 5px auto 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dcfce7;
        color: #166534;
        border-radius: 999px;
        font-size: 25px;
    }

    .confirm-pengajuan-content p {
        margin: 0 0 14px;
        color: #334155;
        line-height: 1.55;
    }

    .confirm-pengajuan-warning {
        padding: 10px 12px;
        background: #fff7ed;
        color: #9a3412;
        border: 1px solid #fed7aa;
        border-radius: 9px;
        font-size: 12px;
        line-height: 1.45;
    }

    .modal-confirm-pengajuan .modal-actions {
        width: calc(100% - 60px);
        margin: 18px auto 0;
        padding-bottom: 20px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        position: static;
        background: transparent;
    }

    /*
|--------------------------------------------------------------------------
| Penyamaan Batas Kiri dan Kanan Isi Modal
|--------------------------------------------------------------------------
*/
    .modal-box-ujian-semester .ujian-semester-info,
    .modal-box-ujian-semester .form-ujian-semester-grid,
    .modal-box-ujian-semester .form-ujian-semester .modal-actions {
        width: auto !important;
        max-width: none !important;
        margin-left: 30px !important;
        margin-right: 30px !important;
        box-sizing: border-box;
    }

    .form-ujian-semester {
        width: 100% !important;
        max-width: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .batch-status-info {
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 13px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
    }

    .batch-status-draft {
        background: #f8fafc;
        color: #475569;
        border: 1px solid #cbd5e1;
    }

    .batch-status-menunggu {
        background: #fffbeb;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .batch-status-disetujui {
        background: #ecfdf5;
        color: #166534;
        border: 1px solid #86efac;
    }

    .detail-ujian-grid {
        width: auto;
        margin: 0 30px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .detail-ujian-item {
        padding: 11px 12px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
    }

    .detail-ujian-item strong {
        display: block;
        margin-bottom: 5px;
        color: #64748b;
        font-size: 11px;
        text-transform: uppercase;
    }

    .detail-ujian-item span {
        color: #111827;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.45;
    }

    .detail-ujian-full {
        grid-column: 1 / -1;
    }

    .modal-box-ujian-semester>.modal-actions {
        width: auto;
        margin: 18px 30px 20px;
        display: flex;
        justify-content: flex-end;
        position: static;
        background: transparent;
    }

    @media (max-width: 700px) {
        .detail-ujian-grid {
            grid-template-columns: 1fr;
        }

        .detail-ujian-full {
            grid-column: auto;
        }
    }

    .form-ujian-semester-grid .form-group {
        min-width: 0;
    }

    .form-ujian-semester-grid label {
        display: block;
        margin-bottom: 6px;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
    }

    .form-ujian-semester-grid .form-help-text {
        display: block;
        margin-top: 6px;
        color: #64748b;
        font-size: 11px;
        line-height: 1.4;
    }

    .form-ujian-semester-grid input,
    .form-ujian-semester-grid textarea {
        display: block;
    }

    /*
|--------------------------------------------------------------------------
| Status Keikutsertaan Ujian
|--------------------------------------------------------------------------
*/
    .field-hidden {
        display: none !important;
    }

    .status-mengikuti {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .status-tidak-hadir {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    .status-tidak-hadir-susulan {
        background: #b91c1c;
        color: #ffffff;
        border: 1px solid #991b1b;
    }

    .tidak-hadir-susulan-note {
        display: block;
        margin-top: 5px;
        color: #b91c1c;
        font-size: 10.5px;
        font-weight: 800;
        line-height: 1.35;
    }

    .status-susulan {
        background: #dbeafe;
        color: #1d4ed8;
        border: 1px solid #93c5fd;
    }

    .status-tanpa-susulan {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }

    .status-belum-didata {
        background: #f3f4f6;
        color: #4b5563;
        border: 1px solid #d1d5db;
    }

    .status-belum-layak {
        background: #fff7ed;
        color: #9a3412;
        border: 1px solid #fdba74;
    }

    .kelayakan-warning-card {
        margin: 0 30px 22px;
        padding: 18px 20px;
        background: #fff7ed;
        color: #9a3412;
        border: 1px solid #fdba74;
        border-radius: 12px;
        line-height: 1.6;
    }

    .kelayakan-warning-card strong {
        display: block;
        margin-bottom: 7px;
        color: #9a3412;
        font-size: 16px;
    }

    .kelayakan-warning-card p {
        margin: 0;
        font-size: 13px;
    }

    .hasil-ujian-cell {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
    }

    .hasil-ujian-cell strong {
        color: #111827;
        font-size: 14px;
    }

    .hasil-ujian-cell small {
        max-width: 210px;
        color: #64748b;
        font-size: 10.5px;
        line-height: 1.35;
        text-align: center;
    }

    .keikutsertaan-note {
        display: block;
        margin-top: 5px;
        color: #64748b;
        font-size: 10.5px;
        line-height: 1.35;
    }

    .form-section-title {
        grid-column: 1 / -1;
        margin-top: 2px;
        padding-bottom: 7px;
        color: #1F6F5F;
        border-bottom: 1px solid #dbe5ef;
        font-size: 13px;
        font-weight: 800;
    }

    .form-section-warning {
        grid-column: 1 / -1;
        display: flex;
        align-items: flex-start;
        gap: 8px;
        padding: 10px 12px;
        background: #fff7ed;
        color: #9a3412;
        border: 1px solid #fed7aa;
        border-radius: 9px;
        font-size: 12px;
        line-height: 1.5;
    }

    .form-section-warning i {
        flex: 0 0 auto;
        margin-top: 1px;
    }

    .detail-status-value {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }

    .detail-status-value small {
        color: #64748b;
        font-size: 11px;
        line-height: 1.4;
    }

    .pelaksanaan-readonly-card {
        width: 100%;
        min-height: 44px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 3px;
        padding: 10px 12px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        box-sizing: border-box;
    }

    .pelaksanaan-readonly-card strong {
        color: #1f2937;
        font-size: 13px;
        font-weight: 800;
    }

    .pelaksanaan-readonly-card small {
        color: #64748b;
        font-size: 10.5px;
        line-height: 1.4;
    }

    @media (max-width: 700px) {

        .form-section-title,
        .form-section-warning {
            grid-column: auto;
        }
    }

    /*
|--------------------------------------------------------------------------
| Notifikasi Validasi di Dalam Modal Ujian
|--------------------------------------------------------------------------
*/
    .form-ujian-semester>.alert-error {
        width: auto;
        margin: 0 30px 16px;
        padding: 12px 14px;
        box-sizing: border-box;
    }

    .form-ujian-semester>.alert-error ul {
        margin: 0;
        padding-left: 18px;
    }

    .form-ujian-semester>.alert-error li {
        margin-bottom: 4px;
        line-height: 1.45;
    }

    .form-ujian-semester>.alert-error li:last-child {
        margin-bottom: 0;
    }

    /*
|--------------------------------------------------------------------------
| Notifikasi Validasi Modal Ujian Tahfizh
|--------------------------------------------------------------------------
*/
    .ujian-validation-card {
        width: auto;
        margin: 0 30px 18px;
        padding: 14px 16px 14px 18px;
        background: #fff7f7;
        color: #991b1b;
        border: 1px solid #fecaca;
        border-left: 5px solid #ef4444;
        border-radius: 12px;
        box-sizing: border-box;
    }

    .ujian-validation-card strong {
        display: block;
        margin-bottom: 5px;
        color: #991b1b;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.4;
    }

    .ujian-validation-card span {
        display: block;
        color: #991b1b;
        font-size: 13px;
        line-height: 1.5;
    }

    .ujian-validation-card ul {
        margin: 5px 0 0;
        padding-left: 18px;
    }

    .ujian-validation-card li {
        margin-bottom: 3px;
        color: #991b1b;
        font-size: 13px;
        line-height: 1.45;
    }

    .ujian-validation-card li:last-child {
        margin-bottom: 0;
    }
</style>

<div class="ujian-semester-header">
    <div>
        <h1>Ujian Tahfizh</h1>

        <div class="periode-panel">
            <span>Periode Aktif</span>
            <span class="periode-dot"></span>

            <strong>
                Semester {{ $semester }}
            </strong>

            <span class="periode-dot"></span>

            <span>
                Tahun Pelajaran
                {{ $tahunPelajaran }}
            </span>
        </div>
    </div>
</div>

@if (
$errors->any()
&&
in_array(
old('form_source'),
[
'selesaikan_draft_ujian_tahfizh',
'kirim_hasil_ujian_tahfizh',
],
true
)
)
<div
    class="alert-error"
    style="margin-bottom: 16px;">

    <ul style="margin: 0; padding-left: 18px;">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if (!$periodeAktif)
<div
    class="alert-error"
    style="margin-bottom: 16px;">

    Periode akademik aktif belum tersedia.
    Ujian Tahfizh belum dapat dibuat.
</div>
@endif

<div class="ujian-stat-grid">
    <div class="ujian-stat-card">
        <small>Total Santri Binaan</small>
        <strong>{{ $totalSantri }}</strong>
    </div>

    <div class="ujian-stat-card">
        <small>Belum Dibuat</small>
        <strong>{{ $totalBelumDibuat }}</strong>
    </div>

    <div class="ujian-stat-card">
        <small>Draft</small>
        <strong>{{ $totalDraft }}</strong>
    </div>

    <div class="ujian-stat-card">
        <small>
            Menunggu / Disahkan
        </small>

        <strong>
            {{ $totalMenunggu }}
            /
            {{ $totalDisetujui }}
        </strong>
    </div>
</div>

<div class="ujian-controls">
    <form
        action="{{ route(
            'ujian-tahfizh-semester.index'
        ) }}"
        method="GET"
        class="ujian-toolbar">

        <input
            type="text"
            name="keyword"
            value="{{ $keyword }}"
            placeholder="Cari NIS atau nama santri">

        <button type="submit" class="btn">
            Cari
        </button>

        @if ($keyword !== '')
        <a
            href="{{ route(
            'ujian-tahfizh-semester.index'
        ) }}"
            class="btn btn-secondary">

            Reset
        </a>
        @endif

    </form>

    <div class="ujian-batch-action">
        @if ($semuaDisetujui)
        <div
            class="
                batch-status-info
                batch-status-disetujui
            ">

            <i class="bi bi-check-circle"></i>

            <span>
                Seluruh hasil telah disahkan.
            </span>
        </div>

        @elseif ($semuaMenunggu)
        <div
            class="
                batch-status-info
                batch-status-menunggu
            ">

            <i class="bi bi-hourglass-split"></i>

            <span>
                Hasil sudah dikirim.
                Menunggu Disahkan Waka.
            </span>
        </div>

        @else
        <button
            type="button"
            class="btn btn-secondary
                {{ $siapSelesaikanDraft
                    ? ''
                    : 'btn-batch-disabled' }}"
            {{ $siapSelesaikanDraft
                ? ''
                : 'disabled' }}
            @if ($siapSelesaikanDraft)
            onclick="openModal(
                'modalSelesaikanDraftUjian'
            )"
            @endif>

            <i class="bi bi-lock"></i>
            Selesaikan Draft
        </button>

        <button
            type="button"
            class="btn
                {{ $siapKirimWaka
                    ? ''
                    : 'btn-batch-disabled' }}"
            {{ $siapKirimWaka
                ? ''
                : 'disabled' }}
            @if ($siapKirimWaka)
            onclick="openModal(
                'modalKirimHasilUjian'
            )"
            @endif>

            <i class="bi bi-send-check"></i>
            Kirim ke Waka
        </button>

        <div class="batch-help-text">
            @if (!$draftSudahDiselesaikan)
            Lengkapi seluruh santri yang layak ujian,
            lalu tekan <strong>Selesaikan Draft</strong>.
            @elseif ($totalMenungguSusulan > 0)
            Masih ada
            <strong>{{ $totalMenungguSusulan }}</strong>
            santri yang harus menyelesaikan ujian susulan.
            @elseif ($siapKirimWaka)
            Seluruh hasil sudah final dan siap dikirim.
            @else
            Periksa kembali kelengkapan hasil ujian.
            @endif
        </div>
        @endif
    </div>
</div>

<div class="ujian-table-card">
    <div class="ujian-table-wrap">
        <table class="table-ujian-semester">
            <thead>
                <tr>
                    <th style="width: 55px;">
                        No
                    </th>

                    <th style="width: 100px;">
                        NIS
                    </th>

                    <th>Santri</th>
                    <th>Kelas</th>
                    <th>Grade</th>
                    <th>Status Pelaksanaan</th>
                    <th>Hasil / Tindak Lanjut</th>
                    <th>Status Pengesahan</th>

                    <th style="width: 115px;">
                        Aksi
                    </th>
                </tr>
            </thead>

            <tbody>
                @forelse ($santri as $item)
                @php
                $ujian =
                $ujianBySantri->get(
                $item->id_santri
                );

                $hafalanBaris =
                $hafalanOtomatisBySantri->get(
                $item->id_santri,
                [
                'total_juz' => 0,
                ]
                );

                $belumLayakUjian =
                (int) (
                $hafalanBaris['total_juz']
                ?? 0
                ) <= 0;

                    $statusValidasi=$ujian?->status_validasi
                    ?? (
                    $belumLayakUjian
                    ? 'Tidak Memerlukan Input'
                    : 'Belum Dibuat'
                    );

                    $kelasStatusValidasi =
                    match ($statusValidasi) {
                    'Draft' =>
                    'status-draft',

                    'Draft Terkunci' =>
                    'status-draft-terkunci',

                    'Menunggu Validasi' =>
                    'status-menunggu',

                    'Disetujui' =>
                    'status-disetujui',

                    'Tidak Memerlukan Input' =>
                    'status-belum-layak',

                    default =>
                    'status-belum-dibuat',
                    };

                    $tidakHadirUjianSusulan =
                    $ujian
                    &&
                    $ujian->tidakHadir()
                    &&
                    $ujian->jenis_pelaksanaan
                    ===
                    \App\Models\UjianTahfizhSemester::JENIS_SUSULAN
                    &&
                    $ujian->tidakMendapatkanSusulan();

                    if ($belumLayakUjian) {
                    $labelPelaksanaan =
                    'Belum Layak Ujian';

                    $kelasPelaksanaan =
                    'status-belum-layak';

                    } elseif (!$ujian) {
                    $labelPelaksanaan =
                    'Belum Didata';

                    $kelasPelaksanaan =
                    'status-belum-didata';

                    } elseif ($ujian->mengikutiUjian()) {
                    $labelPelaksanaan =
                    $ujian->jenis_pelaksanaan
                    ===
                    \App\Models\UjianTahfizhSemester::JENIS_SUSULAN
                    ? 'Mengikuti — Susulan'
                    : 'Mengikuti — Reguler';

                    $kelasPelaksanaan =
                    $ujian->jenis_pelaksanaan
                    ===
                    \App\Models\UjianTahfizhSemester::JENIS_SUSULAN
                    ? 'status-susulan'
                    : 'status-mengikuti';

                    } elseif ($tidakHadirUjianSusulan) {
                    $labelPelaksanaan =
                    'Tidak Hadir Ujian Susulan';

                    $kelasPelaksanaan =
                    'status-tidak-hadir-susulan';

                    } else {
                    $labelPelaksanaan =
                    'Tidak Hadir';

                    $kelasPelaksanaan =
                    'status-tidak-hadir';
                    }
                    @endphp

                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>

                        <td class="text-center">
                            {{ $item->nis }}
                        </td>

                        <td class="santri-info">
                            {{ $item->nama_santri }}
                        </td>

                        <td class="text-center">
                            {{ $item->kelas
                        ->nama_kelas ?? '-' }}
                        </td>

                        <td class="text-center">
                            Grade
                            {{ $item->halaqah
                        ->grade_halaqah ?? '-' }}
                        </td>

                        <td class="text-center">
                            <span
                                class="
                            badge-status-ujian
                            {{ $kelasPelaksanaan }}
                        ">

                                {{ $labelPelaksanaan }}
                            </span>

                            @if (
                            $ujian
                            &&
                            $ujian->tidakHadir()
                            )
                            <small class="keikutsertaan-note">
                                {{ $ujian->alasan_tidak_hadir
                                ?? '-' }}
                            </small>
                            @endif
                        </td>

                        <td class="text-center">
                            <div class="hasil-ujian-cell">
                                @if ($belumLayakUjian)
                                <strong>
                                    Belum memiliki Juz tuntas
                                </strong>

                                <small>
                                    Belum memenuhi syarat
                                    Ujian Tahfizh
                                </small>

                                @elseif (!$ujian)
                                <strong>-</strong>

                                @elseif ($ujian->mengikutiUjian())
                                <strong>
                                    {{ $ujian->nilai_akhir
                                    !== null
                                        ? number_format(
                                            (float) $ujian
                                                ->nilai_akhir,
                                            2,
                                            ',',
                                            '.'
                                        )
                                        : '-' }}
                                </strong>

                                <small>
                                    {{ $ujian->predikat
                                    ?? '-' }}
                                </small>

                                @else
                                <strong>
                                    {{ $ujian->tindak_lanjut
                                    ?? '-' }}
                                </strong>

                                @if ($tidakHadirUjianSusulan)
                                <small class="tidak-hadir-susulan-note">
                                    Tidak memperoleh nilai
                                </small>
                                @endif

                                @if (
                                $ujian->menungguUjianSusulan()
                                &&
                                $ujian->tanggal_ujian_susulan
                                )
                                <small>
                                    Rencana:
                                    {{ $ujian
                                        ->tanggal_ujian_susulan
                                        ->format('d/m/Y') }}
                                </small>
                                @endif
                                @endif
                            </div>
                        </td>

                        <td class="text-center">
                            <span
                                class="
                            badge-status-ujian
                            {{ $kelasStatusValidasi }}
                        ">

                                {{ $statusValidasi === 'Menunggu Validasi'
                                    ? 'Menunggu Disahkan'
                                    : (
                                        $statusValidasi === 'Disetujui'
                                            ? 'Disahkan'
                                            : $statusValidasi
                                    ) }}
                            </span>
                        </td>

                        <td class="text-center">
                            <div class="ujian-action-group">
                                @if (!$periodeAktif)
                                <span class="text-muted">
                                    Tidak tersedia
                                </span>

                                @elseif ($belumLayakUjian)
                                <button
                                    type="button"
                                    class="btn btn-sm btn-secondary"
                                    onclick="openModal(
                                    'modalBelumLayakUjian{{ $item->id_santri }}'
                                )">

                                    Lihat Status
                                </button>

                                @elseif (!$ujian)
                                <button
                                    type="button"
                                    class="btn btn-sm"
                                    onclick="openModal(
                                    'modalUjianSemester{{ $item->id_santri }}'
                                )">

                                    Input Data
                                </button>

                                @elseif (
                                $ujian->status_validasi
                                === 'Draft'
                                )
                                <button
                                    type="button"
                                    class="btn btn-sm btn-secondary"
                                    onclick="openModal(
                                    'modalUjianSemester{{ $item->id_santri }}'
                                )">

                                    Edit Draft
                                </button>
                                @elseif (
                                $ujian->status_validasi
                                === 'Draft Terkunci'
                                &&
                                $ujian->menungguUjianSusulan()
                                )
                                <button
                                    type="button"
                                    class="btn btn-sm"
                                    onclick="openModal(
                                    'modalUjianSemester{{ $item->id_santri }}'
                                )">

                                    Input Hasil Susulan
                                </button>

                                @else
                                <button
                                    type="button"
                                    class="btn btn-sm btn-secondary"
                                    onclick="openModal(
                                    'modalDetailUjianSemester{{ $item->id_santri }}'
                                )">

                                    Lihat Detail
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td
                            colspan="9"
                            class="text-center"
                            style="padding: 24px;">

                            Tidak ada santri binaan yang
                            ditemukan.
                        </td>
                    </tr>
                    @endforelse
            </tbody>
        </table>
    </div>
</div>

@php
$statusMengikuti =
\App\Models\UjianTahfizhSemester::STATUS_MENGIKUTI;

$statusTidakHadir =
\App\Models\UjianTahfizhSemester::STATUS_TIDAK_HADIR;

$tindakLanjutSusulan =
\App\Models\UjianTahfizhSemester::TINDAK_LANJUT_SUSULAN;

$tindakLanjutTanpaSusulan =
\App\Models\UjianTahfizhSemester::TINDAK_LANJUT_TANPA_SUSULAN;
@endphp

@foreach ($santri as $item)
@php
$ujianModal =
$ujianBySantri->get(
$item->id_santri
);

$hafalanOtomatis =
$hafalanOtomatisBySantri->get(
$item->id_santri,
[
'total_juz' => 0,
'materi_ujian' =>
'Belum ada Juz yang telah dituntaskan melalui Ujian Kenaikan Juz.',
'materi_tersedia' => true,
'pesan' => null,
]
);

$bolehSelesaikanSusulan =
$ujianModal
&&
$ujianModal->status_validasi
=== 'Draft Terkunci'
&&
$ujianModal->menungguUjianSusulan();

$berasalDariJadwalSusulan =
$ujianModal
&&
$ujianModal->menungguUjianSusulan();

$jenisPelaksanaanOtomatis =
$berasalDariJadwalSusulan
? 'Ujian Susulan'
: 'Ujian Reguler';

$bolehEditDraft =
!$ujianModal
||
$ujianModal->status_validasi
=== 'Draft'
||
$bolehSelesaikanSusulan;

$isOldUjianSemester =
old('form_source')
=== 'ujian_tahfizh_semester'
&&
(string) old('santri_id')
=== (string) $item->id_santri;

/*
|--------------------------------------------------------------------------
| Nilai Awal Status Keikutsertaan
|--------------------------------------------------------------------------
*/
$defaultStatusKeikutsertaan =
$isOldUjianSemester
? old(
'status_keikutsertaan',
$bolehSelesaikanSusulan
? ''
: $statusMengikuti
)
: (
$bolehSelesaikanSusulan
? ''
: (
$ujianModal
->status_keikutsertaan
?? $statusMengikuti
)
);

/*
|--------------------------------------------------------------------------
| Nilai Awal Data Ujian
|--------------------------------------------------------------------------
*/
$defaultTanggalUjian =
$isOldUjianSemester
? old('tanggal_ujian')
: (
$ujianModal
?->tanggal_ujian
?->format('Y-m-d')
?? date('Y-m-d')
);

$gunakanHafalanTerkunci =
$ujianModal
&&
in_array(
$ujianModal->status_validasi,
[
'Draft Terkunci',
'Menunggu Validasi',
'Disetujui',
],
true
)
&&
$ujianModal->jumlah_juz_hafalan !== null
&&
trim((string) $ujianModal->materi_ujian) !== '';

$defaultJumlahJuz =
$gunakanHafalanTerkunci
? (int) $ujianModal->jumlah_juz_hafalan
: (int) $hafalanOtomatis['total_juz'];

$defaultMateri =
$gunakanHafalanTerkunci
? $ujianModal->materi_ujian
: $hafalanOtomatis['materi_ujian'];

$materiOtomatisTersedia =
(bool) ($hafalanOtomatis['materi_tersedia'] ?? false);

$belumLayakUjian =
(int) (
$hafalanOtomatis['total_juz']
?? 0
) <= 0;

    $defaultNilaiHafalan=$isOldUjianSemester
    ? old('nilai_hafalan')
    : (
    $ujianModal
    ->nilai_hafalan
    ?? ''
    );

    $defaultNilaiTahsin =
    $isOldUjianSemester
    ? old('nilai_tahsin')
    : (
    $ujianModal
    ->nilai_tahsin
    ?? ''
    );

    /*
    |--------------------------------------------------------------------------
    | Nilai Awal Ketidakhadiran
    |--------------------------------------------------------------------------
    */
    $defaultAlasanTidakHadir =
    $isOldUjianSemester
    ? old('alasan_tidak_hadir')
    : (
    $bolehSelesaikanSusulan
    ? ''
    : (
    $ujianModal
    ->alasan_tidak_hadir
    ?? ''
    )
    );

    $defaultTindakLanjut =
    $isOldUjianSemester
    ? old(
    'tindak_lanjut',
    $bolehSelesaikanSusulan
    ? $tindakLanjutTanpaSusulan
    : ''
    )
    : (
    $bolehSelesaikanSusulan
    ? $tindakLanjutTanpaSusulan
    : (
    $ujianModal
    ->tindak_lanjut
    ?? ''
    )
    );

    $defaultTanggalSusulan =
    $isOldUjianSemester
    ? old(
    'tanggal_ujian_susulan'
    )
    : (
    $ujianModal
    ?->tanggal_ujian_susulan
    ?->format('Y-m-d')
    ?? ''
    );

    $defaultKeteranganTidakHadir =
    $isOldUjianSemester
    ? old(
    'keterangan_tidak_hadir'
    )
    : (
    $bolehSelesaikanSusulan
    ? ''
    : (
    $ujianModal
    ->keterangan_tidak_hadir
    ?? ''
    )
    );

    $defaultCatatan =
    $isOldUjianSemester
    ? old('catatan_muhafizh')
    : (
    $ujianModal
    ->catatan_muhafizh
    ?? ''
    );
    @endphp

    @if (
    $periodeAktif
    &&
    $belumLayakUjian
    )
    <div
        id="modalBelumLayakUjian{{ $item->id_santri }}"
        class="modal-overlay">

        <div
            class="
            modal-box
            modal-box-ujian-semester
        ">

            <div class="modal-header">
                <h2>Status Kelayakan Ujian Tahfizh</h2>

                <button
                    type="button"
                    class="modal-close"
                    onclick="closeModal(
                    'modalBelumLayakUjian{{ $item->id_santri }}'
                )">

                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="ujian-semester-info">
                <strong>
                    {{ $item->nama_santri }}
                </strong>

                <small>
                    NIS {{ $item->nis }}
                    •
                    {{ $item->kelas->nama_kelas ?? '-' }}
                    •
                    Grade
                    {{ $item->halaqah->grade_halaqah ?? '-' }}
                </small>
            </div>

            <div class="kelayakan-warning-card">
                <strong>
                    Belum Layak Mengikuti Ujian Tahfizh
                </strong>

                <p>
                    Santri belum memiliki Juz hafalan yang
                    telah dituntaskan melalui Ujian Kenaikan
                    Juz. Oleh karena itu, form nilai tidak
                    ditampilkan dan santri belum dapat
                    mengikuti ujian semester ini.
                </p>
            </div>

            <div class="detail-ujian-grid">
                <div class="detail-ujian-item">
                    <strong>Total Hafalan Tuntas</strong>
                    <span>0 Juz</span>
                </div>

                <div class="detail-ujian-item">
                    <strong>Status Hasil</strong>
                    <span>Belum Memenuhi Syarat Ujian</span>
                </div>

                <div
                    class="
                    detail-ujian-item
                    detail-ujian-full
                ">

                    <strong>Tindak Lanjut Sistem</strong>

                    <span>
                        Status akan dicatat otomatis tanpa
                        nilai ketika Muhafizh menekan
                        Selesaikan Draft.
                    </span>
                </div>
            </div>

            <div class="modal-actions">
                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeModal(
                    'modalBelumLayakUjian{{ $item->id_santri }}'
                )">

                    Tutup
                </button>
            </div>
        </div>
    </div>
    @endif

    @if (
    $periodeAktif
    &&
    $bolehEditDraft
    &&
    !$belumLayakUjian
    )
    <div
        id="modalUjianSemester{{ $item->id_santri }}"
        class="modal-overlay">

        <div
            class="
                    modal-box
                    modal-box-ujian-semester
                ">

            <div class="modal-header">
                <h2>
                    {{ $bolehSelesaikanSusulan
                ? 'Input Hasil Ujian Susulan'
                : (
                $ujianModal
                ? 'Edit Draft Ujian Tahfizh'
                : 'Input Data Ujian Tahfizh'
                ) }}
                </h2>

                <button
                    type="button"
                    class="modal-close"
                    onclick="closeModal(
                            'modalUjianSemester{{ $item->id_santri }}'
                        )">

                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="ujian-semester-info">
                <strong>
                    {{ $item->nama_santri }}
                </strong>

                <small>
                    NIS {{ $item->nis }}
                    •
                    {{ $item->kelas
                            ->nama_kelas ?? '-' }}
                    •
                    Grade
                    {{ $item->halaqah
                            ->grade_halaqah ?? '-' }}
                    •
                    Semester {{ $semester }}
                    {{ $tahunPelajaran }}
                </small>
            </div>

            <form
                action="{{ route(
                    'ujian-tahfizh-semester.simpan-draft'
                ) }}"
                method="POST"
                class="form-ujian-semester"
                novalidate>

                @csrf

                <input
                    type="hidden"
                    name="form_source"
                    value="ujian_tahfizh_semester">

                <input
                    type="hidden"
                    name="santri_id"
                    value="{{ $item->id_santri }}">

                @if (
                $errors->any()
                &&
                $isOldUjianSemester
                )
                @php
                $adaErrorNilai =
                $errors->has('nilai_hafalan')
                ||
                $errors->has('nilai_tahsin');

                $errorSelainNilai = collect(
                $errors->messages()
                )
                ->except([
                'nilai_hafalan',
                'nilai_tahsin',
                ])
                ->flatten();
                @endphp

                @if ($adaErrorNilai)
                <div
                    class="ujian-validation-card"
                    role="alert">

                    <strong>
                        Data belum lengkap
                    </strong>

                    <span>
                        Nilai hafalan dan nilai tahsin wajib diisi.
                    </span>
                </div>
                @endif

                @if ($errorSelainNilai->isNotEmpty())
                <div
                    class="ujian-validation-card"
                    role="alert">

                    <strong>
                        Data belum lengkap
                    </strong>

                    <ul>
                        @foreach ($errorSelainNilai as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                @endif

                <div class="form-ujian-semester-grid">
                    <div
                        class="
                                form-group
                                form-group-full
                            ">

                        <label>
                            Status Keikutsertaan
                        </label>

                        <select
                            name="status_keikutsertaan"
                            class="js-status-keikutsertaan"
                            required>

                            @if ($bolehSelesaikanSusulan)
                            <option value="">
                                Pilih status pada ujian susulan
                            </option>
                            @endif

                            <option
                                value="{{ $statusMengikuti }}"
                                {{ $defaultStatusKeikutsertaan
                                        === $statusMengikuti
                                            ? 'selected'
                                            : '' }}>

                                Mengikuti Ujian
                            </option>

                            <option
                                value="{{ $statusTidakHadir }}"
                                {{ $defaultStatusKeikutsertaan
                                        === $statusTidakHadir
                                            ? 'selected'
                                            : '' }}>

                                Tidak Hadir
                            </option>
                        </select>

                        <small class="form-help-text">
                            @if ($bolehSelesaikanSusulan)
                            Pilih kondisi kehadiran santri pada
                            pelaksanaan ujian susulan ini.
                            @else
                            Pilih Tidak Hadir apabila santri
                            tidak mengikuti ujian pada jadwal
                            yang ditentukan.
                            @endif
                        </small>
                    </div>

                    {{-- ================================================= --}}
                    {{-- DATA SANTRI YANG MENGIKUTI UJIAN --}}
                    {{-- ================================================= --}}

                    <div
                        class="
                                form-section-title
                                js-section-mengikuti
                            ">

                        Data Pelaksanaan dan Nilai Ujian
                    </div>

                    <div
                        class="
                                form-group
                                js-section-mengikuti
                            ">

                        <label>
                            Jenis Pelaksanaan
                        </label>

                        <div
                            class="pelaksanaan-readonly-card"
                            data-jenis-pelaksanaan="{{ $jenisPelaksanaanOtomatis }}">

                            <strong>
                                {{ $jenisPelaksanaanOtomatis }}
                            </strong>


                        </div>
                    </div>

                    <div
                        class="
                                form-group
                                js-section-mengikuti
                            ">

                        <label>Tanggal Ujian</label>

                        <input
                            type="date"
                            name="tanggal_ujian"
                            value="{{ $defaultTanggalUjian }}"
                            max="{{ date('Y-m-d') }}">
                    </div>

                    <div
                        class="
                            form-group
                            form-group-full
                            js-section-mengikuti
                        ">

                        <label>Total Hafalan Juz</label>

                        <div class="pelaksanaan-readonly-card">
                            <strong>
                                {{ $defaultJumlahJuz }}
                                Juz Tuntas
                            </strong>

                            <small>
                                Dihitung otomatis dari Juz yang telah
                                dituntaskan melalui Ujian Kenaikan Juz.
                                Juz yang masih Dalam Proses belum dihitung.
                            </small>
                        </div>
                    </div>

                    <div
                        class="
                                form-group
                                form-group-full
                                js-section-mengikuti
                            ">

                        <label>Materi Ujian</label>

                        <div class="pelaksanaan-readonly-card">
                            <strong>
                                {{ $defaultMateri }}
                            </strong>

                            <small>
                                Materi dibentuk otomatis dari batas awal
                                Juz 1 sampai batas akhir Juz terakhir yang
                                telah dituntaskan santri.
                            </small>
                        </div>

                        @if (!$materiOtomatisTersedia)
                        <div class="capacity-warning">
                            {{ $hafalanOtomatis['pesan']
                            ?? 'Master Juz belum lengkap.' }}
                        </div>
                        @endif
                    </div>

                    <div
                        class="
                                form-group
                                js-section-mengikuti
                            ">

                        <label>
                            Nilai Hafalan
                        </label>

                        <input
                            type="number"
                            name="nilai_hafalan"
                            class="js-nilai-hafalan"
                            value="{{ $defaultNilaiHafalan }}"
                            min="0"
                            max="100"
                            step="1">
                    </div>

                    <div
                        class="
                                form-group
                                js-section-mengikuti
                            ">

                        <label>
                            Nilai Tahsin
                        </label>

                        <input
                            type="number"
                            name="nilai_tahsin"
                            class="js-nilai-tahsin"
                            value="{{ $defaultNilaiTahsin }}"
                            min="0"
                            max="100"
                            step="1">
                    </div>

                    <div
                        class="
                                nilai-preview-card
                                js-section-mengikuti
                            ">

                        <div class="nilai-preview-item">
                            <small>
                                Nilai Akhir
                            </small>

                            <strong
                                class="js-preview-nilai-akhir">

                                -
                            </strong>
                        </div>

                        <div class="nilai-preview-item">
                            <small>
                                Predikat
                            </small>

                            <strong
                                class="js-preview-predikat">

                                -
                            </strong>
                        </div>
                    </div>

                    <div
                        class="
                                ujian-form-note
                                js-section-mengikuti
                            ">

                        <i class="bi bi-calculator"></i>

                        <span>
                            Nilai akhir dihitung otomatis:
                            50% nilai hafalan dan
                            50% nilai tahsin.
                        </span>
                    </div>

                    {{-- ================================================= --}}
                    {{-- DATA SANTRI YANG TIDAK HADIR --}}
                    {{-- ================================================= --}}

                    <div
                        class="
                                form-section-title
                                js-section-tidak-hadir
                            ">

                        Data Ketidakhadiran dan Tindak Lanjut
                    </div>

                    <div
                        class="
                                form-section-warning
                                js-section-tidak-hadir
                            ">

                        <i class="bi bi-exclamation-circle"></i>

                        <span>
                            @if ($bolehSelesaikanSusulan)
                            Santri kembali tidak hadir pada jadwal
                            ujian susulan. Sistem akan menetapkan
                            <strong>Tidak Mendapatkan Ujian Susulan</strong>
                            dan santri tidak memperoleh nilai.
                            @else
                            Nilai ujian akan dikosongkan selama
                            santri berstatus Tidak Hadir.
                            Pilih tindak lanjut yang sesuai.
                            @endif
                        </span>
                    </div>

                    <div
                        class="
                                form-group
                                js-section-tidak-hadir
                            ">

                        <label>
                            Alasan Tidak Hadir
                        </label>

                        <select
                            name="alasan_tidak_hadir"
                            class="js-alasan-tidak-hadir">

                            <option value="">
                                Pilih alasan
                            </option>

                            @foreach (
                            \App\Models\UjianTahfizhSemester::ALASAN_TIDAK_HADIR
                            as $alasan
                            )
                            <option
                                value="{{ $alasan }}"
                                {{ $defaultAlasanTidakHadir
                                            === $alasan
                                                ? 'selected'
                                                : '' }}>

                                {{ $alasan }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div
                        class="
                                form-group
                                js-section-tidak-hadir
                            ">

                        <label>
                            Tindak Lanjut
                        </label>

                        @if ($bolehSelesaikanSusulan)
                        <input
                            type="hidden"
                            name="tindak_lanjut"
                            value="{{ $tindakLanjutTanpaSusulan }}"
                            class="js-tindak-lanjut">

                        <div class="pelaksanaan-readonly-card">
                            <strong>
                                Tidak Mendapatkan Ujian Susulan
                            </strong>

                            <small>
                                Ditetapkan otomatis karena santri
                                kembali tidak hadir pada jadwal susulan.
                            </small>
                        </div>
                        @else
                        <select
                            name="tindak_lanjut"
                            class="js-tindak-lanjut">

                            <option value="">
                                Pilih tindak lanjut
                            </option>

                            <option
                                value="{{ $tindakLanjutSusulan }}"
                                {{ $defaultTindakLanjut
                                        === $tindakLanjutSusulan
                                            ? 'selected'
                                            : '' }}>

                                Dijadwalkan Ujian Susulan
                            </option>

                            <option
                                value="{{ $tindakLanjutTanpaSusulan }}"
                                {{ $defaultTindakLanjut
                                        === $tindakLanjutTanpaSusulan
                                            ? 'selected'
                                            : '' }}>

                                Tidak Mendapatkan Ujian Susulan
                            </option>
                        </select>
                        @endif
                    </div>

                    <div
                        class="
                                form-group
                                form-group-full
                                js-section-tidak-hadir
                                js-section-tanggal-susulan
                            ">

                        <label>
                            Rencana Tanggal Ujian Susulan
                        </label>

                        <input
                            type="date"
                            name="tanggal_ujian_susulan"
                            value="{{ $defaultTanggalSusulan }}"
                            min="{{ date('Y-m-d') }}">

                        <small class="form-help-text">
                            Wajib diisi apabila santri
                            dijadwalkan mengikuti ujian susulan.
                        </small>
                    </div>

                    <div
                        class="
                                form-group
                                form-group-full
                                js-section-tidak-hadir
                            ">

                        <label>
                            Keterangan Ketidakhadiran
                        </label>

                        <textarea
                            name="keterangan_tidak_hadir"
                            class="js-keterangan-tidak-hadir"
                            rows="3"
                            placeholder="Contoh: Surat keterangan sakit telah diterima.">{{ $defaultKeteranganTidakHadir }}</textarea>

                        <small class="form-help-text">
                            Wajib diisi apabila alasan yang
                            dipilih adalah Lainnya.
                        </small>
                    </div>

                    {{-- ================================================= --}}
                    {{-- CATATAN UMUM --}}
                    {{-- ================================================= --}}

                    <div
                        class="
                                form-group
                                form-group-full
                            ">

                        <label>
                            Catatan Muhafizh
                        </label>

                        <textarea
                            name="catatan_muhafizh"
                            rows="4"
                            placeholder="Catatan tambahan mengenai ujian atau kondisi santri.">{{ $defaultCatatan }}</textarea>
                    </div>
                </div>

                <div class="modal-actions">
                    <button
                        type="submit"
                        class="btn">

                        {{ $bolehSelesaikanSusulan
                        ? 'Simpan Hasil Susulan'
                        : 'Simpan Draft' }}
                    </button>

                    <button
                        type="button"
                        class="btn btn-secondary"
                        onclick="closeModal(
                                'modalUjianSemester{{ $item->id_santri }}'
                            )">

                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    @if (
    $ujianModal
    &&
    $ujianModal->status_validasi
    !== 'Draft'
    )
    <div
        id="modalDetailUjianSemester{{ $item->id_santri }}"
        class="modal-overlay">

        <div
            class="
                    modal-box
                    modal-box-ujian-semester
                ">

            <div class="modal-header">
                <h2>
                    Detail Ujian Tahfizh
                </h2>

                <button
                    type="button"
                    class="modal-close"
                    onclick="closeModal(
                            'modalDetailUjianSemester{{ $item->id_santri }}'
                        )">

                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="ujian-semester-info">
                <strong>
                    {{ $item->nama_santri }}
                </strong>

                <small>
                    NIS {{ $item->nis }}
                    •
                    {{ $item->kelas
                            ->nama_kelas ?? '-' }}
                    •
                    Grade
                    {{ $item->halaqah
                            ->grade_halaqah ?? '-' }}
                </small>
            </div>

            <div class="detail-ujian-grid">
                <div class="detail-ujian-item">
                    <strong>
                        Status Keikutsertaan
                    </strong>

                    <span class="detail-status-value">
                        @if (
                        $ujianModal->tidakHadir()
                        &&
                        $ujianModal->jenis_pelaksanaan
                        ===
                        \App\Models\UjianTahfizhSemester::JENIS_SUSULAN
                        &&
                        $ujianModal->tidakMendapatkanSusulan()
                        )
                        Tidak Hadir Ujian Susulan
                        @else
                        {{ $ujianModal
                                ->status_keikutsertaan }}
                        @endif

                        @if (
                        $ujianModal
                        ->mengikutiUjian()
                        )
                        <small>
                            Pelaksanaan:
                            {{ $ujianModal
                                        ->jenis_pelaksanaan }}
                        </small>
                        @endif
                    </span>
                </div>

                <div class="detail-ujian-item">
                    <strong>Status Pengesahan</strong>

                    <span>
                        {{ $ujianModal->status_validasi === 'Menunggu Validasi'
                                ? 'Menunggu Disahkan'
                                : (
                                    $ujianModal->status_validasi === 'Disetujui'
                                        ? 'Disahkan'
                                        : $ujianModal->status_validasi
                                ) }}
                    </span>
                </div>

                @if (
                $ujianModal
                ->mengikutiUjian()
                )
                <div class="detail-ujian-item">
                    <strong>Tanggal Ujian</strong>

                    <span>
                        {{ $ujianModal
                                    ->tanggal_ujian
                                    ? $ujianModal
                                        ->tanggal_ujian
                                        ->format('d/m/Y')
                                    : '-' }}
                    </span>
                </div>

                <div class="detail-ujian-item">
                    <strong>Total Hafalan</strong>

                    <span>
                        {{ $ujianModal
                                    ->jumlah_juz_hafalan
                                    !== null
                                        ? (int) $ujianModal
                                            ->jumlah_juz_hafalan
                                            . ' Juz'
                                        : '-' }}
                    </span>
                </div>

                <div
                    class="
                                detail-ujian-item
                                detail-ujian-full
                            ">

                    <strong>Materi Ujian</strong>

                    <span>
                        {{ $ujianModal
                                    ->materi_ujian
                                    ?: '-' }}
                    </span>
                </div>

                <div class="detail-ujian-item">
                    <strong>Nilai Hafalan</strong>

                    <span>
                        {{ $ujianModal
                                    ->nilai_hafalan
                                    ?? '-' }}
                    </span>
                </div>

                <div class="detail-ujian-item">
                    <strong>Nilai Tahsin</strong>

                    <span>
                        {{ $ujianModal
                                    ->nilai_tahsin
                                    ?? '-' }}
                    </span>
                </div>

                <div class="detail-ujian-item">
                    <strong>Nilai Akhir</strong>

                    <span>
                        {{ $ujianModal
                                    ->nilai_akhir
                                    !== null
                                        ? number_format(
                                            (float) $ujianModal
                                                ->nilai_akhir,
                                            2,
                                            ',',
                                            '.'
                                        )
                                        : '-' }}
                    </span>
                </div>

                <div class="detail-ujian-item">
                    <strong>Predikat</strong>

                    <span>
                        {{ $ujianModal
                                    ->predikat
                                    ?? '-' }}
                    </span>
                </div>

                @else
                <div class="detail-ujian-item">
                    <strong>
                        Alasan Tidak Hadir
                    </strong>

                    <span>
                        {{ $ujianModal
                                    ->alasan_tidak_hadir
                                    ?? '-' }}
                    </span>
                </div>

                <div class="detail-ujian-item">
                    <strong>Tindak Lanjut</strong>

                    <span>
                        {{ $ujianModal
                                    ->tindak_lanjut
                                    ?? '-' }}
                    </span>
                </div>

                <div class="detail-ujian-item">
                    <strong>
                        Tanggal Rencana Susulan
                    </strong>

                    <span>
                        {{ $ujianModal
                                    ->tanggal_ujian_susulan
                                    ? $ujianModal
                                        ->tanggal_ujian_susulan
                                        ->format('d/m/Y')
                                    : '-' }}
                    </span>
                </div>

                <div
                    class="
                                detail-ujian-item
                                detail-ujian-full
                            ">

                    <strong>
                        Keterangan Ketidakhadiran
                    </strong>

                    <span>
                        {{ $ujianModal
                                    ->keterangan_tidak_hadir
                                    ?: 'Tidak ada keterangan.' }}
                    </span>
                </div>
                @endif

                <div
                    class="
                            detail-ujian-item
                            detail-ujian-full
                        ">

                    <strong>Catatan Muhafizh</strong>

                    <span>
                        {{ $ujianModal
                                ->catatan_muhafizh
                                ?: 'Tidak ada catatan.' }}
                    </span>
                </div>
            </div>

            <div class="modal-actions">
                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeModal(
                            'modalDetailUjianSemester{{ $item->id_santri }}'
                        )">

                    Tutup
                </button>
            </div>
        </div>
    </div>
    @endif
    @endforeach

    <div
        id="oldUjianSemesterData"
        data-form-source="{{ old('form_source', '') }}"
        data-santri-id="{{ old('santri_id', '') }}"
        hidden>
    </div>

    @if ($siapSelesaikanDraft)
    <div
        id="modalSelesaikanDraftUjian"
        class="modal-overlay">

        <div
            class="
            modal-box
            modal-confirm-pengajuan
        ">

            <div class="modal-header">
                <h2>Selesaikan Draft Hasil Ujian?</h2>

                <button
                    type="button"
                    class="modal-close"
                    onclick="closeModal(
                    'modalSelesaikanDraftUjian'
                )">

                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="confirm-pengajuan-content">
                <div class="confirm-pengajuan-icon">
                    <i class="bi bi-lock"></i>
                </div>

                <p>
                    Seluruh data awal
                    <strong>{{ $totalSantri }}</strong>
                    santri akan dikunci sebagai Draft kolektif.
                </p>

                <div class="confirm-pengajuan-warning">
                    Data ujian reguler dan keputusan tanpa
                    susulan tidak dapat diedit setelah tahap
                    ini.
                </div>
            </div>

            <form
                action="{{ route(
                'ujian-tahfizh-semester.ajukan-semua'
            ) }}"
                method="POST">

                @csrf
                @method('PUT')

                <input
                    type="hidden"
                    name="form_source"
                    value="selesaikan_draft_ujian_tahfizh">

                <input
                    type="hidden"
                    name="aksi_batch"
                    value="selesaikan_draft">

                <div class="modal-actions">
                    <button type="submit" class="btn">
                        Ya, Selesaikan Draft
                    </button>

                    <button
                        type="button"
                        class="btn btn-secondary"
                        onclick="closeModal(
                        'modalSelesaikanDraftUjian'
                    )">

                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    @if ($siapKirimWaka)
    <div
        id="modalKirimHasilUjian"
        class="modal-overlay">

        <div
            class="
            modal-box
            modal-confirm-pengajuan
        ">

            <div class="modal-header">
                <h2>Kirim Hasil Ujian ke Waka?</h2>

                <button
                    type="button"
                    class="modal-close"
                    onclick="closeModal(
                    'modalKirimHasilUjian'
                )">

                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="confirm-pengajuan-content">
                <div class="confirm-pengajuan-icon">
                    <i class="bi bi-send-check"></i>
                </div>

                <p>
                    Seluruh hasil ujian sudah final dan akan
                    dikirim kepada Waka Tahfizh untuk
                    disahkan.
                </p>

                <div class="confirm-pengajuan-warning">
                    Setelah dikirim, Muhafizh tidak dapat
                    mengubah hasil ujian.
                </div>
            </div>

            <form
                action="{{ route(
                'ujian-tahfizh-semester.ajukan-semua'
            ) }}"
                method="POST">

                @csrf
                @method('PUT')

                <input
                    type="hidden"
                    name="form_source"
                    value="kirim_hasil_ujian_tahfizh">

                <input
                    type="hidden"
                    name="aksi_batch"
                    value="kirim_waka">

                <div class="modal-actions">
                    <button type="submit" class="btn">
                        Ya, Kirim ke Waka
                    </button>

                    <button
                        type="button"
                        class="btn btn-secondary"
                        onclick="closeModal(
                        'modalKirimHasilUjian'
                    )">

                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function() {
                const STATUS_MENGIKUTI =
                    'Mengikuti Ujian';

                const STATUS_TIDAK_HADIR =
                    'Tidak Hadir';

                const TINDAK_LANJUT_SUSULAN =
                    'Dijadwalkan Ujian Susulan';

                const forms =
                    document.querySelectorAll(
                        '.form-ujian-semester'
                    );

                function tentukanPredikat(nilai) {
                    if (nilai >= 90) {
                        return 'Mumtaz';
                    }

                    if (nilai >= 85) {
                        return 'Jayyid Jiddan';
                    }

                    if (nilai >= 80) {
                        return 'Jayyid';
                    }

                    if (nilai >= 75) {
                        return 'Maqbul';
                    }

                    return 'Belum Memenuhi';
                }

                function tampilkanSection(
                    form,
                    className,
                    tampil
                ) {
                    form
                        .querySelectorAll(
                            '.' + className
                        )
                        .forEach(function(element) {
                            element.classList.toggle(
                                'field-hidden',
                                !tampil
                            );
                        });
                }

                function aturInput(
                    form,
                    name,
                    aktif,
                    wajib = false
                ) {
                    const input =
                        form.querySelector(
                            '[name="' + name + '"]'
                        );

                    if (!input) {
                        return;
                    }

                    input.disabled = !aktif;

                    input.required =
                        aktif && wajib;
                }

                function perbaruiPreview(form) {
                    const status =
                        form.querySelector(
                            '.js-status-keikutsertaan'
                        );

                    const inputHafalan =
                        form.querySelector(
                            '.js-nilai-hafalan'
                        );

                    const inputTahsin =
                        form.querySelector(
                            '.js-nilai-tahsin'
                        );

                    const previewNilai =
                        form.querySelector(
                            '.js-preview-nilai-akhir'
                        );

                    const previewPredikat =
                        form.querySelector(
                            '.js-preview-predikat'
                        );

                    if (
                        !status ||
                        !inputHafalan ||
                        !inputTahsin ||
                        !previewNilai ||
                        !previewPredikat
                    ) {
                        return;
                    }

                    if (
                        status.value !==
                        STATUS_MENGIKUTI
                    ) {
                        previewNilai.textContent = '-';
                        previewPredikat.textContent = '-';
                        return;
                    }

                    const nilaiHafalan =
                        Number(inputHafalan.value);

                    const nilaiTahsin =
                        Number(inputTahsin.value);

                    const nilaiValid =
                        inputHafalan.value !== '' &&
                        inputTahsin.value !== '' &&
                        nilaiHafalan >= 0 &&
                        nilaiHafalan <= 100 &&
                        nilaiTahsin >= 0 &&
                        nilaiTahsin <= 100;

                    if (!nilaiValid) {
                        previewNilai.textContent = '-';
                        previewPredikat.textContent = '-';
                        return;
                    }

                    const nilaiAkhir =
                        (
                            (nilaiHafalan * 0.50) +
                            (nilaiTahsin * 0.50)
                        );

                    previewNilai.textContent =
                        nilaiAkhir
                        .toFixed(2)
                        .replace('.', ',');

                    previewPredikat.textContent =
                        tentukanPredikat(
                            nilaiAkhir
                        );
                }

                function sinkronkanForm(form) {
                    const statusSelect =
                        form.querySelector(
                            '.js-status-keikutsertaan'
                        );

                    const tindakLanjutSelect =
                        form.querySelector(
                            '.js-tindak-lanjut'
                        );

                    const alasanSelect =
                        form.querySelector(
                            '.js-alasan-tidak-hadir'
                        );

                    if (!statusSelect) {
                        return;
                    }

                    const mengikuti =
                        statusSelect.value ===
                        STATUS_MENGIKUTI;

                    const tidakHadir =
                        statusSelect.value ===
                        STATUS_TIDAK_HADIR;

                    /*
                    |--------------------------------------------------------------------------
                    | Tampilkan Section yang Sesuai
                    |--------------------------------------------------------------------------
                    */
                    tampilkanSection(
                        form,
                        'js-section-mengikuti',
                        mengikuti
                    );

                    tampilkanSection(
                        form,
                        'js-section-tidak-hadir',
                        tidakHadir
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | Data Mengikuti Ujian
                    |--------------------------------------------------------------------------
                    */
                    [
                        'tanggal_ujian',
                        'nilai_hafalan',
                        'nilai_tahsin',
                    ].forEach(function(name) {
                        aturInput(
                            form,
                            name,
                            mengikuti,
                            true
                        );
                    });

                    /*
                    |--------------------------------------------------------------------------
                    | Data Tidak Hadir
                    |--------------------------------------------------------------------------
                    */
                    aturInput(
                        form,
                        'alasan_tidak_hadir',
                        tidakHadir,
                        tidakHadir
                    );

                    aturInput(
                        form,
                        'tindak_lanjut',
                        tidakHadir,
                        tidakHadir
                    );

                    const dijadwalkanSusulan = tidakHadir &&
                        tindakLanjutSelect &&
                        tindakLanjutSelect.value ===
                        TINDAK_LANJUT_SUSULAN;

                    tampilkanSection(
                        form,
                        'js-section-tanggal-susulan',
                        dijadwalkanSusulan
                    );

                    aturInput(
                        form,
                        'tanggal_ujian_susulan',
                        dijadwalkanSusulan,
                        dijadwalkanSusulan
                    );

                    const alasanLainnya = tidakHadir &&
                        alasanSelect &&
                        alasanSelect.value ===
                        'Lainnya';

                    aturInput(
                        form,
                        'keterangan_tidak_hadir',
                        tidakHadir,
                        alasanLainnya
                    );

                    perbaruiPreview(form);
                }

                forms.forEach(function(form) {
                    const statusSelect =
                        form.querySelector(
                            '.js-status-keikutsertaan'
                        );

                    const tindakLanjutSelect =
                        form.querySelector(
                            '.js-tindak-lanjut'
                        );

                    const alasanSelect =
                        form.querySelector(
                            '.js-alasan-tidak-hadir'
                        );

                    const inputHafalan =
                        form.querySelector(
                            '.js-nilai-hafalan'
                        );

                    const inputTahsin =
                        form.querySelector(
                            '.js-nilai-tahsin'
                        );

                    sinkronkanForm(form);

                    statusSelect?.addEventListener(
                        'change',
                        function() {
                            sinkronkanForm(form);
                        }
                    );

                    tindakLanjutSelect?.addEventListener(
                        'change',
                        function() {
                            sinkronkanForm(form);
                        }
                    );

                    alasanSelect?.addEventListener(
                        'change',
                        function() {
                            sinkronkanForm(form);
                        }
                    );

                    inputHafalan?.addEventListener(
                        'input',
                        function() {
                            perbaruiPreview(form);
                        }
                    );

                    inputTahsin?.addEventListener(
                        'input',
                        function() {
                            perbaruiPreview(form);
                        }
                    );
                });

                /*
                |--------------------------------------------------------------------------
                | Buka Kembali Modal Apabila Validasi Gagal
                |--------------------------------------------------------------------------
                */
                const oldUjianData =
                    document.getElementById(
                        'oldUjianSemesterData'
                    );

                const oldFormSource =
                    oldUjianData
                    ?.dataset
                    .formSource ??
                    '';

                const oldSantriId =
                    oldUjianData
                    ?.dataset
                    .santriId ??
                    '';

                if (
                    oldFormSource ===
                    'ujian_tahfizh_semester' &&
                    oldSantriId
                ) {
                    openModal(
                        'modalUjianSemester' +
                        oldSantriId
                    );
                }
            }
        );
    </script>

    @endsection