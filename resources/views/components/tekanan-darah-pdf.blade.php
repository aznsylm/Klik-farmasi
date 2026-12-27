<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Laporan Rekam Medis Tekanan Darah</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            margin: 18px 24px;
            color: #000000;
            font-size: 11pt;
            line-height: 1.45;
        }

        .doc-header {
            text-align: center;
            border-bottom: 2px solid #000000;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }

        .doc-header h1 {
            margin: 0;
            font-size: 14pt;
            font-weight: bold;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }

        .doc-header p {
            margin: 3px 0 0;
            font-size: 10pt;
        }

        .section {
            margin-bottom: 18px;
        }

        .section-title {
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 1px solid #000000;
            padding-bottom: 3px;
            margin: 0 0 8px 0;
        }

        table.meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        table.meta-table td {
            padding: 2px 4px;
            vertical-align: top;
            font-size: 10.5pt;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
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
            padding: 5px 7px;
            font-size: 10pt;
        }

        table.data-table th {
            background: #ffffff;
            color: #000000;
            font-weight: bold;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .doc-footer {
            margin-top: 24px;
            border-top: 1px solid #000000;
            padding-top: 8px;
            text-align: center;
            font-size: 9pt;
        }
    </style>
</head>

<body>
    <div class="doc-header">
        <h1>Laporan Pemantauan Tekanan Darah</h1>
        <p>Klik Farmasi — Program Studi S1 Farmasi, Universitas Alma Ata</p>
        <p>Dicetak pada: {{ $generatedAt }}</p>
    </div>

    <div class="section">
        <div class="section-title">I. Identitas Pasien</div>
        <table class="meta-table">
            <tr>
                <td style="width: 18%;"><strong>Kode Peserta</strong></td>
                <td style="width: 32%;">: {{ $user->kode_peserta ?? '-' }}</td>
                <td style="width: 18%;"><strong>Unit Puskesmas</strong></td>
                <td style="width: 32%;">: {{ $user->puskesmasName() }}</td>
            </tr>
            <tr>
                <td><strong>Nama Pasien</strong></td>
                <td>: {{ $user->name }}</td>
                <td><strong>No. WhatsApp</strong></td>
                <td>: {{ $user->nomor_hp ? '+' . ltrim($user->nomor_hp, '+') : '-' }}</td>
            </tr>
            <tr>
                <td><strong>Usia / JK</strong></td>
                <td>: {{ $user->usia ?? '-' }} tahun / {{ $user->jenis_kelamin ?? '-' }}</td>
                <td><strong>Email</strong></td>
                <td>: {{ $user->email }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">II. Ringkasan Tekanan Darah</div>
        @php
            $periodeAwal = !empty($chartData) ? $chartData[0]['tanggal'] : '-';
            $periodeAkhir = !empty($chartData) ? $chartData[array_key_last($chartData)]['tanggal'] : '-';
        @endphp
        <table class="meta-table">
            <tr>
                <td style="width: 24%;"><strong>Total Catatan</strong></td>
                <td style="width: 26%;">: {{ $stats['total'] }} catatan</td>
                <td style="width: 24%;"><strong>Rentang Tanggal</strong></td>
                <td style="width: 26%;">: {{ $periodeAwal }} – {{ $periodeAkhir }}</td>
            </tr>
            <tr>
                <td><strong>Rata-rata Sistol / Diastol</strong></td>
                <td>: {{ $stats['avg_sistol'] }} / {{ $stats['avg_diastol'] }} mmHg</td>
                <td><strong>Tertinggi (Sistol / Diastol)</strong></td>
                <td>: {{ $stats['max_sistol'] }} / {{ $stats['max_diastol'] }} mmHg</td>
            </tr>
        </table>
    </div>

    @if ($pengingat && $pengingat->detailObat->count() > 0)
        <div class="section">
            <div class="section-title">III. Daftar Obat / Suplemen</div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 6%;">No</th>
                        <th>Nama Obat</th>
                        <th>Jumlah</th>
                        <th>Waktu Minum</th>
                        <th>Suplemen</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengingat->detailObat as $i => $obat)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>{{ $obat->nama_obat ?? '-' }}</td>
                            <td class="text-center">{{ $obat->jumlah_obat }}</td>
                            <td class="text-center">{{ substr((string) $obat->waktu_minum, 0, 5) }} WIB</td>
                            <td>{{ $obat->suplemen ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="section">
        <div class="section-title">{{ ($pengingat && $pengingat->detailObat->count() > 0) ? 'IV' : 'III' }}. Riwayat Tekanan Darah ({{ count($chartData) }} Data)</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 7%;">No</th>
                    <th style="width: 23%;">Tanggal</th>
                    <th style="width: 18%;">Sistol (mmHg)</th>
                    <th style="width: 18%;">Diastol (mmHg)</th>
                    <th style="width: 34%;">Kategori</th>
                </tr>
            </thead>
            <tbody>
                @forelse($chartData as $index => $data)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-center">{{ $data['tanggal'] }}</td>
                        <td class="text-center">{{ $data['sistol'] }}</td>
                        <td class="text-center">{{ $data['diastol'] }}</td>
                        <td>{{ $data['kategori'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data tekanan darah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="doc-footer">
        Dokumen ini dicetak dari sistem Klik Farmasi — Program Studi S1 Farmasi, Universitas Alma Ata.<br>
        Target tekanan darah terkontrol: &lt; 140/90 mmHg. Bukan pengganti diagnosis darurat dokter.
    </div>
</body>

</html>
