@php
    $isStaff = !empty($isStaffView);
    $layoutName = $isStaff
        ? (Auth::user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin')
        : 'layouts.pasien';
    $raporRouteName = $isStaff
        ? (Auth::user()->isSuperAdmin() ? 'superadmin.pasien.rapor' : 'admin.pasien.rapor')
        : 'pasien.rapor.index';
    $raporRouteParams = $isStaff ? ['id' => $user->id] : [];
@endphp

@extends($layoutName)

@section('title', 'Rapor Pemantauan Kesehatan 12 Bulan')

@section('additional_css')
<style>
    .rapor-paper {
        background: #ffffff;
        color: #111827;
        border: 1px solid #cbd5e1;
        padding: 28px 32px;
        font-family: 'Times New Roman', Georgia, serif;
    }
    .rapor-header {
        text-align: center;
        border-bottom: 2px solid #111827;
        padding-bottom: 12px;
        margin-bottom: 18px;
    }
    .rapor-header h2 {
        font-size: 1.25rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        margin: 0 0 4px 0;
        color: #000000;
    }
    .rapor-header p {
        font-size: 0.88rem;
        margin: 0;
        color: #374151;
    }
    .rapor-meta-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 18px;
        font-size: 0.9rem;
    }
    .rapor-meta-table td {
        padding: 4px 8px 4px 0;
        vertical-align: top;
        color: #111827;
    }
    .rapor-section-title {
        font-size: 0.98rem;
        font-weight: 700;
        color: #000000;
        border-bottom: 1px solid #94a3b8;
        padding-bottom: 4px;
        margin: 18px 0 10px 0;
    }
    .rapor-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.85rem;
        color: #111827;
    }
    .rapor-table th,
    .rapor-table td {
        border: 1px solid #334155 !important;
        padding: 7px 8px;
        vertical-align: top;
        background: #ffffff !important;
        color: #111827 !important;
    }
    .rapor-table th {
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }
    .rapor-footer-note {
        margin-top: 20px;
        padding-top: 10px;
        border-top: 1px solid #94a3b8;
        font-size: 0.8rem;
        color: #374151;
    }
    @media (max-width: 767.98px) {
        .rapor-paper { padding: 18px 16px; }
    }
    @media print {
        .main-sidebar, .main-header, .main-footer, .no-print, .content-header, .kf-mobile-nav {
            display: none !important;
        }
        .content-wrapper {
            margin-left: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
        }
        .rapor-paper {
            border: none !important;
            padding: 0 !important;
            box-shadow: none !important;
        }
        .rapor-table thead { display: table-header-group; }
        .rapor-table tr { page-break-inside: avoid; }
    }
</style>
@endsection

@section('content')
<div class="content-header no-print">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0">Rapor Pemantauan 12 Bulan</h1>
            </div>
            <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
                @if ($isStaff)
                    <a href="{{ route((Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'pasienDetail', $user->id) }}"
                       class="btn btn-secondary btn-sm mr-1">Kembali ke Detail</a>
                @else
                    <a href="{{ route('pasien.monitoring.index') }}" class="btn btn-outline-primary btn-sm mr-1">Isi Monitoring</a>
                @endif
                <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">Cetak / Simpan PDF</button>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        {{-- Filter Periode (Non-Cetak) --}}
        <div class="no-print mb-3 d-flex flex-wrap align-items-center justify-content-between">
            <div class="d-flex flex-wrap">
                <a href="{{ route($raporRouteName, array_merge($raporRouteParams, ['filter' => 'all'])) }}"
                   class="btn btn-sm mr-1 mb-1 {{ $filter === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    Semua (Baseline–Bln 12)
                </a>
                <a href="{{ route($raporRouteName, array_merge($raporRouteParams, ['filter' => 'b1_6'])) }}"
                   class="btn btn-sm mr-1 mb-1 {{ $filter === 'b1_6' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    Bulan 1–6
                </a>
                <a href="{{ route($raporRouteName, array_merge($raporRouteParams, ['filter' => 'b7_12'])) }}"
                   class="btn btn-sm mb-1 {{ $filter === 'b7_12' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    Bulan 7–12
                </a>
            </div>
            <button type="button" class="btn btn-light btn-sm border mb-1"
                    onclick="window.kfCopy('{{ $user->kode_peserta ?? '' }}', this)">
                Salin Kode: {{ $user->kode_peserta ?? '-' }}
            </button>
        </div>

        {{-- Lembar Dokumen Rapor Formal (Gaya Word, Hitam-Putih Profesional) --}}
        <div class="rapor-paper mb-4">
            <div class="rapor-header">
                <h2>RAPOR PEMANTAUAN KESEHATAN HIPERTENSI (12 BULAN)</h2>
                <p>Klik Farmasi — Program Studi S1 Farmasi, Universitas Alma Ata</p>
            </div>

            {{-- Identitas & Ringkasan Klinis --}}
            <div class="row">
                <div class="col-md-6">
                    <table class="rapor-meta-table">
                        <tr><td style="width: 42%;"><strong>Kode Peserta</strong></td><td>: {{ $user->kode_peserta ?? '-' }}</td></tr>
                        <tr><td><strong>Nama Pasien</strong></td><td>: {{ $user->name }}</td></tr>
                        <tr><td><strong>Usia / Jenis Kelamin</strong></td><td>: {{ $user->usia ? $user->usia . ' tahun' : '-' }} / {{ $user->jenis_kelamin ?? '-' }}</td></tr>
                        <tr><td><strong>Unit Puskesmas</strong></td><td>: {{ $user->puskesmasName() }}</td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="rapor-meta-table">
                        <tr><td style="width: 45%;"><strong>Kelompok Pemantauan</strong></td><td>: {{ ucfirst($user->kelompok_rct ?? 'umum') }}</td></tr>
                        <tr><td><strong>Rentang Pemeriksaan</strong></td><td>: {{ $dateRange }}</td></tr>
                        <tr><td><strong>Kelengkapan Monitoring</strong></td><td>: {{ $monthlyCount ?? 0 }} / 12 Bulan (Data Awal: {{ !empty($hasBaseline) ? 'Sudah' : 'Belum' }})</td></tr>
                        <tr><td><strong>Capaian Kelas Hipertensi</strong></td><td>: {{ $kelasPassedCount ?? 0 }} / 6 Bulan</td></tr>
                    </table>
                </div>
            </div>

            {{-- Bagian 1: Grafik Tren Tekanan Darah --}}
            <div class="rapor-section-title">I. Grafik Perkembangan Tekanan Darah (Target &lt; 140/90 mmHg)</div>
            @php $bpFilled = $records->filter(fn($r) => $r->sistol && $r->diastol)->values(); @endphp
            @if ($bpFilled->count() > 0)
                <div style="height: 240px; position: relative;" class="mb-3">
                    <canvas id="raporBpChart"></canvas>
                </div>
            @else
                <p class="small mb-3">Belum ada data tekanan darah pada rentang periode yang dipilih.</p>
            @endif

            {{-- Bagian 2: Tabel Kumulatif Monitoring, Herbal, Dugaan ESO & Tindak Lanjut --}}
            <div class="rapor-section-title">II. Ringkasan Kumulatif Pemantauan Bulanan, Herbal/Jamu, Dugaan ESO &amp; Tindak Lanjut</div>
            <div class="table-responsive">
                <table class="rapor-table">
                    <thead>
                        <tr>
                            <th>Periode</th>
                            <th>Tgl Periksa</th>
                            <th>TD &amp; Sumber</th>
                            <th>Obat &amp; Perubahan Terapi</th>
                            <th>Herbal / Jamu</th>
                            <th>Dugaan ESO</th>
                            <th>Tindak Lanjut Apoteker</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $r)
                            <tr>
                                <td class="text-nowrap"><strong>{{ $r->periodeLabel() }}</strong></td>
                                <td class="text-nowrap">{{ $r->tanggal_pemeriksaan?->format('d/m/Y') ?? 'Belum diisi' }}</td>
                                <td class="text-nowrap">
                                    @if ($r->sistol && $r->diastol)
                                        <strong>{{ $r->sistol }}/{{ $r->diastol }} mmHg</strong><br>
                                        <span>{{ $r->sumberLabel() }}</span>
                                    @else
                                        Belum diisi
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $r->obat_digunakan ?: 'Belum diisi' }}</div>
                                    @if ($r->perubahan_terapi)
                                        <div><em>Perubahan: {{ $r->perubahan_terapi }}</em></div>
                                    @endif
                                </td>
                                <td>
                                    <div><strong>{{ $r->herbalStatusLabel() }}</strong></div>
                                    @if ($r->herbal_status === 'ya' && is_array($r->herbal_detail))
                                        @if (!empty($r->herbal_detail['nama']))<div>Produk: {{ $r->herbal_detail['nama'] }}</div>@endif
                                        @if (!empty($r->herbal_detail['dosis']) || !empty($r->herbal_detail['frekuensi']))
                                            <div>Pakai: {{ $r->herbal_detail['dosis'] ?? '-' }} ({{ $r->herbal_detail['frekuensi'] ?? '-' }})</div>
                                        @endif
                                        @if (!empty($r->herbal_detail['pengolahan']))<div>Olah: {{ $r->herbal_detail['pengolahan'] }}</div>@endif
                                        @if (!empty($r->herbal_detail['tujuan']))<div>Tujuan: {{ $r->herbal_detail['tujuan'] }}</div>@endif
                                    @endif
                                </td>
                                <td>
                                    <div><strong>{{ $r->esoStatusLabel() }}</strong></div>
                                    @if ($r->eso_status === 'ada')
                                        @php $gejala = array_filter(array_merge($r->eso_symptoms ?? [], [$r->eso_other])); @endphp
                                        @if (!empty($gejala))<div>Keluhan: {{ implode(', ', $gejala) }}</div>@endif
                                        @if ($r->eso_onset)<div>Muncul: {{ $r->eso_onset }}</div>@endif
                                        @if ($r->eso_suspected_agent)<div>Diduga: {{ $r->eso_suspected_agent }}</div>@endif
                                    @endif
                                </td>
                                <td>
                                    @if ($r->tindak_lanjut_apoteker)
                                        <div>{{ $r->tindak_lanjut_apoteker }}</div>
                                        @if ($r->tindak_lanjut_at)
                                            <div><em>({{ $r->tindak_lanjut_at->format('d/m/Y') }})</em></div>
                                        @endif
                                    @else
                                        Belum ada catatan
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-3">
                                    Belum ada data pemantauan yang tercatat pada rentang ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="rapor-footer-note d-flex flex-wrap justify-content-between">
                <span>Catatan: Dokumen ini merupakan ringkasan pemantauan mandiri dan bukan pengganti pemeriksaan medis/IGD.</span>
                <span>Dicetak: {{ $printedAt ?? now('Asia/Jakarta')->format('d M Y, H:i') . ' WIB' }}</span>
            </div>
        </div>
    </div>
</section>
@endsection

@section('additional_scripts')
@php
    $raporChartData = $records->filter(fn($r) => $r->sistol && $r->diastol)->values()->map(function ($r) {
        return [
            'label' => $r->periodeLabel() . ' (' . ($r->tanggal_pemeriksaan?->format('d/m') ?? '-') . ')',
            'sys' => (int) $r->sistol,
            'dia' => (int) $r->diastol,
        ];
    });
@endphp
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const points = @json($raporChartData);
        const canvas = document.getElementById('raporBpChart');
        if (!canvas || points.length === 0) return;

        const labels = points.map(p => p.label);
        new Chart(canvas, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    { label: 'Sistolik (mmHg)', data: points.map(p => p.sys), borderColor: '#111827', backgroundColor: '#111827', borderWidth: 2, tension: 0.2, pointRadius: 3.5 },
                    { label: 'Diastolik (mmHg)', data: points.map(p => p.dia), borderColor: '#64748B', backgroundColor: '#64748B', borderWidth: 2, tension: 0.2, pointRadius: 3.5 },
                    { label: 'Target Sistolik (140)', data: labels.map(() => 140), borderColor: '#334155', borderDash: [6, 4], borderWidth: 1.2, pointRadius: 0 },
                    { label: 'Target Diastolik (90)', data: labels.map(() => 90), borderColor: '#94A3B8', borderDash: [3, 3], borderWidth: 1.2, pointRadius: 0 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { ticks: { maxTicksLimit: 6, autoSkip: true, color: '#111827' } },
                    y: { min: 60, max: 200, ticks: { color: '#111827' } }
                },
                plugins: {
                    legend: { labels: { color: '#111827' } }
                }
            }
        });
    });
</script>
@endsection
