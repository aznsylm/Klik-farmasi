<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Klinis TD &amp; ESO — Klik Farmasi</title>
    <link href="{{ asset('css/kf-theme.css') }}" rel="stylesheet">
    <style>
        body { font-family: "Times New Roman", Times, serif; padding: 32px; color: #000000; max-width: 840px; margin: auto; }
        h1 { color: #000000; margin: 0 0 4px; font-size: 20px; }
        p.sub { color: #333333; font-size: 12px; margin: 0 0 20px; }
        h3 { color: #000000; font-size: 14px; margin: 20px 0 8px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th, td { border: 1px solid #000000; padding: 8px 10px; font-size: 12px; text-align: left; }
        th { background: #ffffff; color: #000000; font-weight: bold; }
        .ok { color: #000000; font-weight: 700; }
        .warn { color: #000000; font-weight: 700; }
        .print-btn { background: var(--kf-primary); color: #fff; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: bold; margin-bottom: 16px; font-family: Arial, sans-serif; }
        @media print { .no-print { display: none; } body { padding: 0; } }
    </style>
</head>

<body>
    <div class="no-print">
        <button class="print-btn" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
    </div>

    <h1>KLÃK-FARMASÃ â€” Laporan Perkembangan TD &amp; Monitoring ESO</h1>
    <p class="sub">
        Nama: <strong>{{ $user->name }}</strong> | Puskesmas: <strong>{{ $user->puskesmasName() }}</strong> |
        Dicetak: {{ $printedAt }} WIB | Target Terkendali: &lt;140/90 mmHg
    </p>

    <h3>1. Riwayat Pemantauan Tekanan Darah (TD)</h3>
    <table>
        <thead>
            <tr>
                <th>Periode</th>
                <th>Tanggal</th>
                <th>Tekanan Darah</th>
                <th>Lokasi Ukur</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bpRecords as $r)
                <tr>
                    <td>{{ $r->periode ?: 'Pemantauan Rutin' }}</td>
                    <td>{{ \Carbon\Carbon::parse($r->created_at)->format('d/m/Y') }}</td>
                    <td><strong>{{ $r->sistol }}/{{ $r->diastol }} mmHg</strong></td>
                    <td>{{ $r->lokasi_ukur ?: '-' }}</td>
                    <td class="{{ ($r->sistol < 140 && $r->diastol < 90) ? 'ok' : 'warn' }}">
                        {{ ($r->sistol < 140 && $r->diastol < 90) ? 'Terkendali' : 'Perlu Pemantauan' }}
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;">Belum ada catatan tekanan darah.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>2. Riwayat Monitoring Efek Samping Obat (ESO)</h3>
    <table>
        <thead>
            <tr>
                <th>Periode</th>
                <th>Tanggal</th>
                <th>Status ESO</th>
                <th>Keluhan</th>
                <th>Konsumsi Herbal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($esoRecords as $e)
                @php $gejala = array_filter(array_merge($e->symptoms ?? [], [$e->other_complaint])); @endphp
                <tr>
                    <td>{{ $e->periode }}</td>
                    <td>{{ \Carbon\Carbon::parse($e->recorded_date)->format('d/m/Y') }}</td>
                    <td>{{ $e->has_complaint ? 'Ada Keluhan' : 'Tidak Ada Keluhan' }}</td>
                    <td>{{ !empty($gejala) ? implode(', ', $gejala) : '-' }}</td>
                    <td>{{ $e->uses_herbal ? 'Ya' : 'Tidak' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;">Belum ada catatan monitoring ESO.</td></tr>
            @endforelse
        </tbody>
    </table>

    <script>
        window.onload = function() { window.print(); };
    </script>
</body>

</html>
