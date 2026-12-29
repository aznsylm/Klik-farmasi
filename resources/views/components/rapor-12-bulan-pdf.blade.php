<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rapor Pemantauan Kesehatan 12 Bulan — {{ $user->kode_peserta ?? $user->name }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 14mm 15mm;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            color: #000000;
            background: #ffffff;
            font-size: 10pt;
            line-height: 1.4;
            margin: 0;
        }
        .doc-header {
            text-align: center;
            border-bottom: 2px solid #000000;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .doc-header h1 {
            margin: 0 0 3px 0;
            font-size: 13pt;
            font-weight: bold;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }
        .doc-header p {
            margin: 0;
            font-size: 9.5pt;
        }
        table.meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        table.meta-table td {
            padding: 2.5px 6px 2.5px 0;
            vertical-align: top;
            font-size: 9.5pt;
        }
        .section-title {
            font-size: 10.5pt;
            font-weight: bold;
            border-bottom: 1px solid #000000;
            padding-bottom: 3px;
            margin: 10px 0 8px 0;
            text-transform: uppercase;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.data-table thead {
            display: table-header-group;
        }
        table.data-table tr {
            page-break-inside: avoid;
        }
        table.data-table th,
        table.data-table td {
            border: 1px solid #000000;
            padding: 5px 6px;
            vertical-align: top;
            font-size: 8.8pt;
            background: #ffffff;
            color: #000000;
        }
        table.data-table th {
            font-weight: bold;
            text-align: left;
        }
        .nowrap {
            white-space: nowrap;
        }
        .doc-footer {
            margin-top: 14px;
            padding-top: 6px;
            border-top: 1px solid #000000;
            font-size: 8.5pt;
        }
    </style>
</head>
<body>
    <div class="doc-header">
        <h1>Rapor Pemantauan Kesehatan Hipertensi (12 Bulan)</h1>
        <p>Klik Farmasi &mdash; Program Studi S1 Farmasi, Universitas Alma Ata</p>
    </div>

    <table class="meta-table">
        <tr>
            <td style="width: 16%;"><strong>Kode Peserta</strong></td>
            <td style="width: 34%;">: {{ $user->kode_peserta ?? '-' }}</td>
            <td style="width: 19%;"><strong>Kelompok Pemantauan</strong></td>
            <td style="width: 31%;">: {{ ucfirst($user->kelompok_rct ?? 'umum') }}</td>
        </tr>
        <tr>
            <td><strong>Nama Pasien</strong></td>
            <td>: {{ $user->name }}</td>
            <td><strong>Rentang Pemeriksaan</strong></td>
            <td>: {{ $dateRange }}</td>
        </tr>
        <tr>
            <td><strong>Usia / Jenis Kelamin</strong></td>
            <td>: {{ $user->usia ? $user->usia . ' tahun' : '-' }} / {{ $user->jenis_kelamin ?? '-' }}</td>
            <td><strong>Kelengkapan Cek Bulanan</strong></td>
            <td>: {{ $monthlyCount ?? 0 }} / 12 Bulan (Data Awal: {{ !empty($hasBaseline) ? 'Sudah' : 'Belum' }})</td>
        </tr>
        <tr>
            <td><strong>Unit Puskesmas</strong></td>
            <td>: {{ $user->puskesmasName() }}</td>
            @if ($user->canAccessKelas())
                <td><strong>Capaian Kelas Hipertensi</strong></td>
                <td>: {{ $kelasPassedCount ?? 0 }} / 6 Bulan</td>
            @else
                <td><strong>Target Tekanan Darah</strong></td>
                <td>: &lt; 140/90 mmHg (Kemenkes RI / PERHI)</td>
            @endif
        </tr>
    </table>

    <div class="section-title">Riwayat Cek Bulanan, Tekanan Darah, Obat, Herbal &amp; Keluhan</div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 9%;">Periode</th>
                <th style="width: 9%;">Tgl Periksa</th>
                <th style="width: 14%;">Tekanan Darah</th>
                <th style="width: 19%;">Obat &amp; Perubahan</th>
                <th style="width: 16%;">Herbal / Jamu</th>
                <th style="width: 16%;">Keluhan Obat</th>
                <th style="width: 17%;">Tindak Lanjut Apoteker</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $r)
                @php
                    $kat = ($r->sistol && $r->diastol)
                        ? \App\Models\CatatanTekananDarah::classify((int) $r->sistol, (int) $r->diastol)['label']
                        : null;
                @endphp
                <tr>
                    <td class="nowrap"><strong>{{ $r->periodeLabel() }}</strong></td>
                    <td class="nowrap">{{ $r->tanggal_pemeriksaan?->format('d/m/Y') ?? '-' }}</td>
                    <td>
                        @if ($r->sistol && $r->diastol)
                            <strong>{{ $r->sistol }}/{{ $r->diastol }} mmHg</strong><br>
                            {{ $kat }}<br>
                            ({{ $r->sumberLabel() }})
                        @else
                            Belum diisi
                        @endif
                    </td>
                    <td>
                        {{ $r->obat_digunakan ?: 'Belum diisi' }}
                        @if ($r->perubahan_terapi)
                            <br><em>Perubahan: {{ $r->perubahan_terapi }}</em>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $r->herbalStatusLabel() }}</strong>
                        @if ($r->herbal_status === 'ya' && is_array($r->herbal_detail))
                            @if (!empty($r->herbal_detail['nama']))<br>Produk: {{ $r->herbal_detail['nama'] }}@endif
                            @if (!empty($r->herbal_detail['dosis']) || !empty($r->herbal_detail['frekuensi']))
                                <br>Pakai: {{ $r->herbal_detail['dosis'] ?? '-' }} ({{ $r->herbal_detail['frekuensi'] ?? '-' }})
                            @endif
                        @endif
                    </td>
                    <td>
                        <strong>{{ $r->esoStatusLabel() }}</strong>
                        @if ($r->eso_status === 'ada')
                            @php $gejala = array_filter(array_merge($r->eso_symptoms ?? [], [$r->eso_other])); @endphp
                            @if (!empty($gejala))<br>Gejala: {{ implode(', ', $gejala) }}@endif
                            @if ($r->eso_onset)<br>Muncul: {{ $r->eso_onset }}@endif
                            @if ($r->eso_suspected_agent)<br>Diduga: {{ $r->eso_suspected_agent }}@endif
                        @endif
                    </td>
                    <td>
                        @if ($r->tindak_lanjut_apoteker)
                            {{ $r->tindak_lanjut_apoteker }}
                            @if ($r->tindak_lanjut_at)
                                <br><em>({{ $r->tindak_lanjut_at->format('d/m/Y') }})</em>
                            @endif
                        @else
                            Belum ada catatan
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 12px;">
                        Belum ada data pemantauan pada rentang periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="doc-footer">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 72%;">Catatan: Dokumen ini merupakan ringkasan pemantauan mandiri dan bukan pengganti pemeriksaan medis/IGD.</td>
                <td style="width: 28%; text-align: right;">Dicetak: {{ $printedAt }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
