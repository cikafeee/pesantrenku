@extends('layouts.app')

@section(
'title',
'Rekapitulasi Penilaian Kegiatan Kepesantrenan Santri'
)

@section('content')
<style>
    .section-title {
        margin: 24px 0 10px;
        font-size: 20px;
    }

    .table-report th,
    .table-report td {
        font-size: 13px;
        vertical-align: middle;
    }

    .text-center {
        text-align: center;
    }

    .text-left {
        text-align: left;
    }

    .badge-status-akhir {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        max-width: 100%;
        padding: 6px 8px;
        border-radius: 8px;
        font-size: 11.5px;
        font-weight: 700;
        line-height: 1.25;
        white-space: normal;
        text-align: center;
        word-break: normal;
    }

    .badge-baik {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .badge-perhatian {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .badge-pembinaan {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .badge-izin {
        background: #dbeafe;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .report-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .print-letterhead {
        display: flex;
        align-items: center;
        gap: 16px;
        border-bottom: 2px solid #111827;
        padding-bottom: 12px;
        margin-bottom: 18px;
    }

    .print-letterhead>img {
        width: 58px;
        height: 58px;
        object-fit: contain;
        flex: 0 0 58px;
    }

    .letterhead-text h2 {
        margin: 0 0 4px 0;
        font-size: 20px;
        color: #111827;
    }

    .letterhead-text p {
        margin: 2px 0;
        font-size: 12px;
        color: #374151;
    }

    .final-note {
        border: 1px solid #d1d5db;
        border-radius: 4px;
        padding: 12px 14px;
        margin-bottom: 24px;
        background: #f9fafb;
    }

    .final-note p {
        margin: 0 0 8px 0;
        font-size: 14px;
        line-height: 1.5;
    }

    .final-note p:last-child {
        margin-bottom: 0;
    }

    .signature-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-top: 26px;
    }

    .signature-box {
        text-align: center;
        font-size: 13px;
    }

    .signature-box p {
        margin: 0 0 4px 0;
    }

    .signature-space {
        height: 70px;
    }

    .status-description {
        border: 1px solid #bbf7d0;
        background: #f0fdfa;
        color: #134e4a;
        border-radius: 8px;
        padding: 10px 12px;
        margin: 0 0 20px;
        font-size: 13px;
        line-height: 1.45;
        width: 100%;
    }

    .print-only {
        display: none;
    }

    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 18px;
        margin-bottom: 18px;
    }

    .laporan-title-block h1,
    .report-header h1 {
        margin: 0 0 8px 0;
        font-size: 32px;
        line-height: 1.2;
        font-weight: 800;
        color: #111827;
    }

    .periode-panel {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: transparent;
        border: none;
        padding: 0;
        min-width: 0;
        color: #374151;
        margin-top: 0;
    }

    .periode-panel .periode-label {
        font-size: 13px;
        font-weight: 600;
        color: #6b7280;
    }

    .periode-panel strong {
        font-size: 14px;
        font-weight: 700;
        color: #1F6F5F;
    }

    .periode-panel small {
        font-size: 14px;
        font-weight: 600;
        color: #374151;
    }

    .periode-dot {
        width: 5px;
        height: 5px;
        border-radius: 999px;
        background: #9ca3af;
        display: inline-block;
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

    @media print {
        @page {
            size: A4;
            margin: 8mm;
        }

        html,
        body {
            width: 100%;
            margin: 0;
            padding: 0;
            background: #ffffff;
            overflow: visible;
        }

        .navbar,
        .sidebar,
        .report-actions,
        .no-print {
            display: none;
        }

        .wrapper {
            display: block;
            width: 100%;
            max-width: 100%;
            min-height: auto;
            margin: 0;
            padding: 0;
        }

        .content {
            width: 100%;
            max-width: 100%;
            margin: 0;
            margin-left: 0;
            padding: 0;
        }

        .card,
        .content .card {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 0;
            box-shadow: none;
            border-radius: 0;
            overflow: visible;
        }

        .print-letterhead {
            width: 100%;
            max-width: 100%;
            gap: 8px;
            margin: 0 0 8px 0;
            padding-bottom: 6px;
            border-bottom: 2px solid #111827;
        }

        .print-letterhead>img {
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
        }

        .letterhead-text h2 {
            font-size: 14px;
            margin: 0 0 2px 0;
        }

        .letterhead-text p {
            font-size: 8.5px;
            margin: 1px 0;
        }

        .report-header {
            display: block;
            width: 100%;
            margin: 0 0 8px 0;
        }

        .laporan-title-block h1,
        .report-header h1 {
            text-align: center;
            font-size: 16px;
            line-height: 1.2;
            margin: 0 0 4px 0;
        }

        .periode-panel {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 5px;
            width: 100%;
            margin: 0 0 8px 0;
            padding: 0;
            border: none;
            background: transparent;
        }

        .periode-panel .periode-label,
        .periode-panel strong,
        .periode-panel small {
            display: inline;
            font-size: 8.5px;
        }

        .periode-dot {
            width: 4px;
            height: 4px;
            display: inline-block;
        }

        .detail-summary-section {
            display: grid;
            grid-template-columns: 1fr;
            gap: 6px;
            width: 100%;
            margin-bottom: 8px;
        }

        .detail-table-card {
            width: 100%;
            max-width: 100%;
            border-radius: 6px;
            overflow: hidden;
            page-break-inside: avoid;
        }

        .detail-table-card h3 {
            padding: 6px 8px;
            font-size: 10px;
            background: #f8fafc;
        }

        .detail-mini-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }

        .detail-mini-table th,
        .detail-mini-table td {
            padding: 4px 6px;
            font-size: 8.5px;
            border-bottom: 1px solid #e5e7eb;
            word-break: break-word;
            overflow-wrap: anywhere;
        }

        .detail-mini-table th {
            width: 32%;
            white-space: normal;
        }

        .status-description {
            width: 100%;
            padding: 5px 7px;
            margin: 0 0 7px 0;
            font-size: 8.5px;
            line-height: 1.3;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #111827;
        }

        .section-title {
            font-size: 11px;
            margin: 8px 0 4px;
            page-break-after: avoid;
        }

        .table-report {
            width: 100%;
            max-width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            margin: 0 0 7px 0;
            page-break-inside: auto;
        }

        .table-report th,
        .table-report td {
            font-size: 7.6px;
            padding: 2.5px 3px;
            border: 1px solid #d1d5db;
            white-space: normal;
            word-break: break-word;
            overflow-wrap: anywhere;
            vertical-align: middle;
        }

        .table-report th {
            background: #f3f4f6;
            font-weight: 700;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }

        .badge-status-akhir {
            font-size: 7px;
            padding: 2px 4px;
            white-space: normal;
        }

        .final-note {
            padding: 5px 7px;
            margin-bottom: 8px;
            border-radius: 4px;
            background: #ffffff;
        }

        .final-note p {
            font-size: 8px;
            line-height: 1.3;
            margin-bottom: 4px;
        }

        .signature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-top: 36px;
            page-break-inside: avoid;
        }

        .signature-box {
            font-size: 8px;
        }

        .signature-space {
            height: 26px;
        }

        .print-only {
            display: inline;
        }
    }

    /*
|--------------------------------------------------------------------------
| Rekap Akhir Nilai Tahfizh
|--------------------------------------------------------------------------
*/
    .tahfizh-final-card {
        width: 100%;
        margin-bottom: 20px;
        page-break-inside: avoid;
    }

    .tahfizh-final-table th {
        width: 28%;
    }

    .tahfizh-final-table td {
        word-break: break-word;
        overflow-wrap: anywhere;
    }

    .tahfizh-final-table th,
    .tahfizh-final-table td {
        vertical-align: top;
    }

    .tahfizh-score {
        color: #111827;
        font-size: 17px;
        font-weight: 800;
    }

    .badge-tahfizh-final {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        max-width: 100%;
        padding: 5px 9px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.35;
        text-align: center;
        white-space: normal;
    }

    .badge-tahfizh-approved {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .badge-tahfizh-pending {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .badge-tahfizh-no-exam {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }

    .tahfizh-note {
        margin: 0;
        color: #374151;
        font-weight: 400;
        line-height: 1.55;
        white-space: normal;
    }

    .tahfizh-empty {
        padding: 20px;
        text-align: center;
        background: #fffbeb;
        color: #92400e;
    }

    .tahfizh-empty strong {
        display: block;
        margin-bottom: 6px;
        font-size: 14px;
    }

    .tahfizh-empty span {
        font-size: 12px;
        line-height: 1.5;
    }

    @media print {
        .tahfizh-final-card {
            margin-bottom: 7px;
        }

        .tahfizh-score {
            font-size: 9px;
        }

        .badge-tahfizh-final {
            padding: 2px 4px;
            font-size: 7px;
        }

        .tahfizh-empty {
            padding: 7px;
        }

        .tahfizh-empty strong,
        .tahfizh-empty span {
            font-size: 8px;
        }
    }
</style>

<div class="print-letterhead">
    <img src="{{ asset('images/logo-pesantren.png') }}" alt="Logo Pesantren">

    <div class="letterhead-text">
        <h2>PESANTREN TAHFIZH MADINATUL QUR'AN</h2>
        <p>Jl. Al Hidayah No.20, RT.05/RW.02, Jatimulya, Kec. Cilodong, Kota Depok, Jawa Barat</p>
        <p>Telp. (021) 87915318 | madinatulqurandepok.com</p>
    </div>
</div>

@php
$statusClass = match ($statusAkhir) {
'Perlu Pembinaan Khusus' =>
'badge-pembinaan',

'Perlu Perhatian' =>
'badge-perhatian',

'Sering Izin' =>
'badge-izin',

default =>
'badge-baik',
};

$statusDescription = match ($statusAkhir) {
'Perlu Pembinaan Khusus' =>
'Santri memerlukan pembinaan khusus karena sisa poin kedisiplinan berada pada kategori rendah.',

'Perlu Perhatian' =>
'Santri perlu mendapatkan perhatian dan pemantauan lanjutan karena sisa poin kedisiplinan mulai berkurang.',

'Sering Izin' =>
'Santri memiliki jumlah hari izin yang cukup tinggi selama periode laporan.',

default =>
'Santri berada dalam kondisi baik berdasarkan sisa poin kedisiplinan dan jumlah hari izin selama periode laporan.',
};

$tahfizhMengikuti =
$statusNilaiTahfizh === 'Disetujui'
&&
$ujianTahfizh !== null;

$tahfizhTidakMengikuti =
$statusNilaiTahfizh === 'Tidak Mengikuti Ujian'
&&
$ujianTahfizh !== null;

$tahfizhResmi =
$tahfizhMengikuti
||
$tahfizhTidakMengikuti;

$kelasStatusTahfizh =
$tahfizhMengikuti
? 'badge-tahfizh-approved'
: (
$tahfizhTidakMengikuti
? 'badge-tahfizh-no-exam'
: 'badge-tahfizh-pending'
);

$labelStatusTahfizh =
$tahfizhMengikuti
? (
$ujianTahfizh
->predikat
?? '-'
)
: (
$tahfizhTidakMengikuti
? 'Tidak Mengikuti Ujian'
: 'Belum Disetujui'
);
@endphp

<div class="report-header">
    <div class="laporan-title-block">
        <h1>
            Rekapitulasi Nilai Semester
            Kepesantrenan Santri
        </h1>

        <div class="periode-panel">
            <span class="periode-label">Periode Laporan</span>
            <span class="periode-dot"></span>
            <strong>Semester {{ $semester }}</strong>
            <span class="periode-dot"></span>
            <small>Tahun Pelajaran {{ $tahunPelajaran }}</small>
        </div>
    </div>

    <div class="report-actions">
        <button type="button" class="btn" onclick="window.print()">
            Cetak PDF
        </button>

        <a
            href="{{ route('laporan-akhir-semester.index', [
                'keyword' => $keyword,
                'kelas_id' => $kelasId,
                'asrama_id' => $asramaId,
                'periode_id' => $periodeId,
                'status_akhir' => $statusAkhirFilter,
            ]) }}"
            class="btn btn-secondary">
            Kembali
        </a>
    </div>
</div>

<div class="detail-summary-section">
    <div class="detail-table-card">
        <h3>
            Informasi Santri
        </h3>

        <table class="detail-mini-table">
            <tr>
                <th>
                    Nama Santri
                </th>

                <td>
                    {{ $identitas->nama_santri }}
                </td>
            </tr>

            <tr>
                <th>
                    NIS
                </th>

                <td>
                    {{ str_pad(
                    $identitas->nis,
                    7,
                    '0',
                    STR_PAD_LEFT
                ) }}
                </td>
            </tr>

            <tr>
                <th>
                    Kelas
                </th>

                <td>
                    {{ $identitas->nama_kelas
                    ?: '-' }}
                </td>
            </tr>

            <tr>
                <th>
                    Grade
                </th>

                <td>
                    {{ $identitas->grade_halaqah
                    ?: '-' }}
                </td>
            </tr>

            <tr>
                <th>
                    Halaqah
                </th>

                <td>
                    {{ $identitas->nama_halaqah
                    ?: '-' }}
                </td>
            </tr>

            <tr>
                <th>
                    Asrama
                </th>

                <td>
                    {{ $identitas->nama_asrama
                    ?: '-' }}
                </td>
            </tr>

            <tr>
                <th>
                    Muhafizh
                </th>

                <td>
                    {{ $identitas->nama_muhafizh
                    ?: '-' }}
                </td>
            </tr>

            <tr>
                <th>
                    Musyrif
                </th>

                <td>
                    {{ $identitas->nama_musyrif
                    ?: '-' }}
                </td>
            </tr>

            <tr>
                <th>
                    Status Santri
                </th>

                <td>
                    {{ $identitas->status_santri
                    ?: '-' }}
                </td>
            </tr>
        </table>
    </div>

    <div class="detail-table-card">
        <h3>Ringkasan Penilaian</h3>

        <table class="detail-mini-table">

            <tr>
                <th>Nilai Tahfizh</th>

                <td>
                    @if ($tahfizhMengikuti)
                    <span class="tahfizh-score">
                        {{ number_format(
                            (float) $ujianTahfizh
                                ->nilai_akhir,
                            2,
                            ',',
                            '.'
                        ) }}
                    </span>
                    @else
                    -
                    @endif
                </td>
            </tr>

            <tr>
                <th>Sisa Poin</th>

                <td style="font-weight: 800;">
                    {{ $sisaPoin ?? $poinAkhir }}
                </td>
            </tr>

            <tr>
                <th>Total Perizinan</th>

                <td>
                    @if (($totalIzin ?? 0) == 0)
                    Tidak ada perizinan
                    @else
                    {{ $totalIzin }} kali izin /
                    {{ $totalHariIzin }} hari
                    @endif
                </td>
            </tr>

            <tr>
                <th>Total Sakit</th>

                <td>
                    {{ $totalSakit ?? 0 }} kali
                </td>
            </tr>

            <tr>
                <th>Total Alpa</th>

                <td>
                    {{ $totalAlpa ?? 0 }} kali
                </td>
            </tr>

            <tr>
                <th>Status Kedisiplinan</th>

                <td>
                    <span
                        class="
                        badge-status-akhir
                        {{ $statusClass }}
                    ">

                        {{ $statusAkhir }}
                    </span>
                </td>
            </tr>
        </table>
    </div>
</div>

<div class="status-description">
    <strong>
        Keterangan Kedisiplinan:
    </strong>

    {{ $statusDescription }}
</div>

<div
    class="
        detail-table-card
        tahfizh-final-card
    ">

    <h3>
        Hasil Ujian Tahfizh Semester
    </h3>

    @if ($tahfizhMengikuti)
    <table
        class="
                detail-mini-table
                tahfizh-final-table
            ">

        <tr>
            <th>Tanggal Ujian</th>

            <td>
                {{ $ujianTahfizh
                            ->tanggal_ujian
                        ? \Carbon\Carbon::parse(
                            $ujianTahfizh
                                ->tanggal_ujian
                        )->format('d/m/Y')
                        : '-' }}
            </td>
        </tr>

        <tr>
            <th>Total Hafalan</th>

            <td>
                {{ (int) $ujianTahfizh
                        ->jumlah_juz_hafalan }}
                Juz
            </td>
        </tr>

        <tr>
            <th>Nilai Hafalan</th>

            <td>
                {{ number_format(
                        (float) $ujianTahfizh
                            ->nilai_hafalan,
                        2,
                        ',',
                        '.'
                    ) }}
            </td>
        </tr>

        <tr>
            <th>Nilai Tahsin</th>

            <td>
                {{ number_format(
                        (float) $ujianTahfizh
                            ->nilai_tahsin,
                        2,
                        ',',
                        '.'
                    ) }}
            </td>
        </tr>

        <tr>
            <th>Nilai Akhir</th>

            <td>
                <span class="tahfizh-score">
                    {{ number_format(
                            (float) $ujianTahfizh
                                ->nilai_akhir,
                            2,
                            ',',
                            '.'
                        ) }}
                </span>
            </td>
        </tr>

        <tr>
            <th>Predikat</th>

            <td>
                <strong>
                    {{ $ujianTahfizh->predikat ?? '-' }}
                </strong>
            </td>
        </tr>

        <tr>
            <th>Catatan Muhafizh</th>

            <td>
                <div class="tahfizh-note">{{ $ujianTahfizh->catatan_muhafizh ?: 'Tidak ada catatan.' }}</div>
            </td>
        </tr>
    </table>

    @elseif ($tahfizhTidakMengikuti)
    <table
        class="
                detail-mini-table
                tahfizh-final-table
            ">

        <tr>
            <th>Status Pengesahan</th>

            <td>
                <span
                    class="
                            badge-tahfizh-final
                            badge-tahfizh-approved
                        ">

                    Disetujui
                </span>
            </td>
        </tr>

        <tr>
            <th>Status Keikutsertaan</th>

            <td>
                <span
                    class="
                            badge-tahfizh-final
                            badge-tahfizh-no-exam
                        ">

                    Tidak Mengikuti Ujian
                </span>
            </td>
        </tr>

        <tr>
            <th>Alasan Tidak Hadir</th>

            <td>
                {{ $ujianTahfizh
                        ->alasan_tidak_hadir
                        ?? '-' }}
            </td>
        </tr>

        <tr>
            <th>Tindak Lanjut</th>

            <td>
                {{ $ujianTahfizh
                        ->tindak_lanjut
                        ?? '-' }}
            </td>
        </tr>

        <tr>
            <th>Keterangan Ketidakhadiran</th>

            <td>
                <div class="tahfizh-note">
                    {{ $ujianTahfizh
                            ->keterangan_tidak_hadir
                            ?: 'Tidak ada keterangan.' }}
                </div>
            </td>
        </tr>

        <tr>
            <th>Nilai Tahfizh</th>

            <td>
                Tidak diberikan
            </td>
        </tr>

        <tr>
            <th>Predikat</th>

            <td>
                -
            </td>
        </tr>

        <tr>
            <th>Catatan Muhafizh</th>

            <td>
                <div class="tahfizh-note">
                    {{ $ujianTahfizh
                            ->catatan_muhafizh
                            ?: 'Tidak ada catatan.' }}
                </div>
            </td>
        </tr>

        <tr>
            <th>Catatan Waka Tahfizh</th>

            <td>
                <div class="tahfizh-note">
                    {{ $ujianTahfizh
                            ->catatan_waka
                            ?: 'Tidak ada catatan.' }}
                </div>
            </td>
        </tr>

        <tr>
            <th>Tanggal Disetujui</th>

            <td>
                {{ $ujianTahfizh
                            ->tanggal_validasi
                        ? \Carbon\Carbon::parse(
                            $ujianTahfizh
                                ->tanggal_validasi
                        )->format(
                            'd/m/Y H:i'
                        )
                        : '-' }}
            </td>
        </tr>
    </table>

    @else
    <div class="tahfizh-empty">
        <strong>
            Hasil Ujian Tahfizh Semester
            belum disetujui.
        </strong>

        <span>
            Hasil resmi akan muncul setelah
            seluruh data ujian disahkan oleh
            Waka Tahfizh.
        </span>
    </div>
    @endif
</div>

<h2 class="section-title">Rekap Pelanggaran</h2>

<table class="table-report">
    <thead>
        <tr>
            <th style="width: 55px;" class="text-center">No</th>
            <th>Tanggal</th>
            <th>Jenis Pelanggaran</th>
            <th>Poin Pelanggaran</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($pelanggaran as $item)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td>{{ $item->tanggal }}</td>
            <td>{{ $item->jenisPelanggaran->nama_pelanggaran ?? '-' }}</td>
            <td style="color:#b91c1c; font-weight:700;">-{{ $item->poin_negatif }}</td>
            <td>{{ $item->status_penyelesaian }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Belum ada data pelanggaran.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<h2 class="section-title">Rekap Prestasi</h2>

<table class="table-report">
    <thead>
        <tr>
            <th style="width: 55px;" class="text-center">No</th>
            <th>Tanggal</th>
            <th>Prestasi</th>
            <th>Tingkat</th>
            <th>Poin Prestasi</th>
            <th>Bukti</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($prestasi as $item)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td>{{ $item->tanggal }}</td>
            <td>{{ $item->jenisPrestasi->nama_prestasi ?? '-' }}</td>
            <td>{{ $item->jenisPrestasi->tingkat ?? '-' }}</td>
            <td style="color:#166534; font-weight:700;">+{{ $item->poin_positif }}</td>
            <td>
                @if ($item->bukti)
                <a href="{{ asset('storage/' . $item->bukti) }}" target="_blank" class="btn btn-sm no-print">
                    Lihat
                </a>
                <span class="print-only">Ada</span>
                @else
                -
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Belum ada data prestasi/reward.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<h2 class="section-title">Ringkasan Absensi & Perizinan</h2>

<table class="table-report">
    <thead>
        <tr>
            <th>Total Perizinan</th>
            <th>Total Hari Izin</th>
            <th>Total Sakit</th>
            <th>Total Alpa</th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td class="text-center">{{ $totalIzin ?? 0 }} kali</td>
            <td class="text-center">{{ $totalHariIzin ?? 0 }} hari</td>
            <td class="text-center">{{ $totalSakit ?? 0 }} kali</td>
            <td class="text-center">{{ $totalAlpa ?? 0 }} kali</td>
        </tr>
    </tbody>
</table>

<h2 class="section-title">
    Kesimpulan Akhir
</h2>

<div class="final-note">
    @if ($tahfizhMengikuti)
    <p>
        Pada aspek Tahfizh, santri atas nama
        <strong>
            {{ $identitas->nama_santri }}
        </strong>
        mengikuti Ujian Tahfizh Semester secara
        <strong>
            {{ $ujianTahfizh
                    ->jenis_pelaksanaan
                    ?? '-' }}
        </strong>
        dan memperoleh nilai akhir
        <strong>
            {{ number_format(
                    (float) $ujianTahfizh
                        ->nilai_akhir,
                    2,
                    ',',
                    '.'
                ) }}
        </strong>
        dengan predikat
        <strong>
            {{ $ujianTahfizh
                    ->predikat }}
        </strong>
        pada Semester
        {{ $semester }}
        Tahun Pelajaran
        {{ $tahunPelajaran }}.
    </p>

    @elseif ($tahfizhTidakMengikuti)
    <p>
        Pada aspek Tahfizh, santri atas nama
        <strong>
            {{ $identitas->nama_santri }}
        </strong>
        tidak mengikuti Ujian Tahfizh Semester
        dengan alasan
        <strong>
            {{ $ujianTahfizh
                    ->alasan_tidak_hadir
                    ?? '-' }}
        </strong>.
        Tindak lanjut yang ditetapkan adalah
        <strong>
            {{ $ujianTahfizh
                    ->tindak_lanjut
                    ?? '-' }}
        </strong>,
        sehingga santri tidak memperoleh nilai
        dan predikat Tahfizh pada semester ini.
    </p>

    @else
    <p>
        Hasil Ujian Tahfizh Semester untuk
        santri atas nama
        <strong>
            {{ $identitas->nama_santri }}
        </strong>
        belum disetujui oleh Waka Tahfizh.
    </p>
    @endif

    <p>
        Pada aspek kedisiplinan, santri memperoleh
        sisa poin
        <strong>
            {{ $sisaPoin ?? $poinAkhir }}
        </strong>
        dengan status
        <strong>
            {{ $statusAkhir }}
        </strong>.
    </p>

    <p>
        Rekapitulasi ini dapat digunakan sebagai
        bahan evaluasi perkembangan santri oleh
        pihak pesantren, Muhafizh, Musyrif, serta
        orang tua atau wali santri.
    </p>
</div>

<div class="signature-grid">
    <div class="signature-box">
        <p>Mengetahui,</p>
        <p>Muhafizh</p>

        <div class="signature-space"></div>

        <strong>
            {{ $identitas->nama_muhafizh
        ?: '____________________' }}
        </strong>
    </div>

    <div class="signature-box">
        <p>Mengetahui,</p>
        <p>Musyrif</p>

        <div class="signature-space"></div>

        <strong>
            {{ $identitas->nama_musyrif
        ?: '____________________' }}
        </strong>
    </div>

    <div class="signature-box">
        <p>Mengetahui,</p>
        <p>Orang Tua/Wali</p>

        <div class="signature-space"></div>

        <strong>____________________</strong>
    </div>
</div>
@endsection