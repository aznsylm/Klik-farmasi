@extends(Auth::user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Status Kelas & Ekspor Riset')

@section('content')
@php
    $prefix = Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.';
    $exportParams = request()->only(['puskesmas', 'kelompok_rct', 'status_kelas', 'tindak_lanjut', 'q']);
@endphp

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Status Kelas &amp; Ekspor Riset</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route($prefix . 'dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Status Kelas &amp; Ekspor</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        {{-- Filter Live Search (tetap di luar container agar input tidak kehilangan fokus) --}}
        <div class="card mb-3">
            <div class="card-body py-3">
                <form id="filterStatusKelasForm" method="GET" action="{{ route($prefix . 'riset.status-kelas') }}" class="form-row align-items-end">
                    <div class="col-12 col-md-3 form-group mb-2 mb-md-0">
                        <label class="small font-weight-bold text-dark mb-1">Cari Nama / Kode / WA</label>
                        <input type="search" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="Ketik kata kunci..." autocomplete="off">
                    </div>
                    @if ($hasCrossAccess)
                        <div class="col-6 col-md-2 form-group mb-2 mb-md-0">
                            <label class="small font-weight-bold text-dark mb-1">Puskesmas</label>
                            <select name="puskesmas" class="form-control form-control-sm">
                                <option value="">Semua</option>
                                @foreach ($puskesmasList as $p)
                                    <option value="{{ $p->slug }}" {{ request('puskesmas') === $p->slug ? 'selected' : '' }}>{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="col-6 col-md-2 form-group mb-2 mb-md-0">
                        <label class="small font-weight-bold text-dark mb-1">Kelompok Pasien</label>
                        <select name="kelompok_rct" class="form-control form-control-sm">
                            <option value="">Semua</option>
                            <option value="riset" {{ request('kelompok_rct') === 'riset' ? 'selected' : '' }}>Khusus Responden Riset</option>
                            <option value="intervensi" {{ request('kelompok_rct') === 'intervensi' ? 'selected' : '' }}>Riset — Intervensi</option>
                            <option value="kontrol" {{ request('kelompok_rct') === 'kontrol' ? 'selected' : '' }}>Riset — Kontrol</option>
                            <option value="umum" {{ request('kelompok_rct') === 'umum' ? 'selected' : '' }}>Umum (Non-Riset)</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2 form-group mb-0">
                        <label class="small font-weight-bold text-dark mb-1">Status Kelas</label>
                        <select name="status_kelas" class="form-control form-control-sm">
                            <option value="">Semua</option>
                            <option value="belum_mulai" {{ request('status_kelas') === 'belum_mulai' ? 'selected' : '' }}>Belum Mulai</option>
                            <option value="dalam_proses" {{ request('status_kelas') === 'dalam_proses' ? 'selected' : '' }}>Dalam Proses</option>
                            <option value="selesai" {{ request('status_kelas') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-{{ $hasCrossAccess ? '3' : '5' }} form-group mb-0">
                        <label class="small font-weight-bold text-dark mb-1">Tindak Lanjut</label>
                        <select name="tindak_lanjut" class="form-control form-control-sm">
                            <option value="">Semua Peserta</option>
                            <option value="eso_pending" {{ request('tindak_lanjut') === 'eso_pending' ? 'selected' : '' }}>Dugaan ESO Pending</option>
                            <option value="pasif_30" {{ request('tindak_lanjut') === 'pasif_30' ? 'selected' : '' }}>Pasif &gt; 30 Hari</option>
                        </select>
                    </div>
                </form>
            </div>
        </div>

        <div id="statusKelasTableContainer">
            {{-- Ringkasan Rekap Kohort (4 Metrik Utama, otomatis mengikuti filter) --}}
            <div class="row mb-3">
                <div class="col-6 col-md-3 mb-2 mb-md-0">
                    <div class="card mb-0 h-100">
                        <div class="card-body py-2 px-3">
                            <div class="small text-muted">Total Peserta</div>
                            <div class="h4 font-weight-bold text-dark mb-0">{{ $cohortSummary->total_peserta }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-2 mb-md-0">
                    <div class="card mb-0 h-100">
                        <div class="card-body py-2 px-3">
                            <div class="small text-muted">Rata-rata TD Terakhir</div>
                            <div class="h4 font-weight-bold text-dark mb-0">
                                {{ $cohortSummary->avg_sistol !== null ? ($cohortSummary->avg_sistol . '/' . $cohortSummary->avg_diastol) : '-' }}
                                @if ($cohortSummary->avg_sistol !== null)
                                    <small class="text-muted" style="font-size: 0.7rem;">mmHg</small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card mb-0 h-100">
                        <div class="card-body py-2 px-3">
                            <div class="small text-muted">TD Terkontrol (&lt;140/90)</div>
                            <div class="h4 font-weight-bold text-dark mb-0">
                                {{ $cohortSummary->controlled_pct !== null ? ($cohortSummary->controlled_pct . '%') : '-' }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card mb-0 h-100">
                        <div class="card-body py-2 px-3">
                            <div class="small text-muted">ESO Perlu Tindak Lanjut</div>
                            <div class="h4 font-weight-bold text-dark mb-0">{{ $cohortSummary->eso_pending }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabel Daftar Status Peserta + Tombol Ekspor CSV SPSS (Icon-Only) --}}
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
                        <div class="d-flex align-items-center" style="gap: 8px;">
                            <h3 class="card-title font-weight-bold mb-0">Daftar Status Peserta</h3>
                            <span class="badge badge-light border text-dark">{{ $patients->total() }} Peserta</span>
                        </div>
                        <div class="aksi-group">
                            <a href="{{ route($prefix . 'riset.export.monitoring', $exportParams) }}"
                               class="btn btn-success btn-aksi"
                               title="Unduh CSV SPSS (Long): Monitoring TD, Herbal &amp; ESO"
                               aria-label="Unduh CSV Monitoring TD dan ESO">
                                <i class="fas fa-file-csv"></i>
                            </a>
                            <a href="{{ route($prefix . 'riset.export.evaluasi', $exportParams) }}"
                               class="btn btn-primary btn-aksi"
                               title="Unduh CSV SPSS (Long): Evaluasi Kelas Hipertensi"
                               aria-label="Unduh CSV Evaluasi Kelas">
                                <i class="fas fa-clipboard-list"></i>
                            </a>
                            <a href="{{ route($prefix . 'riset.export.wide', $exportParams) }}"
                               class="btn btn-info btn-aksi"
                               title="Unduh CSV SPSS (Wide — 1 Baris = 1 Pasien): Siap Uji Paired/ANOVA"
                               aria-label="Unduh CSV Wide SPSS">
                                <i class="fas fa-table"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th class="text-center" style="width: 50px;">No</th>
                                    <th>Kode &amp; Nama</th>
                                    <th>Puskesmas &amp; Kelompok</th>
                                    <th>Tahap / Status</th>
                                    <th class="text-center" style="width: 110px;">Monitoring</th>
                                    <th style="width: 150px;">Aktivitas Terakhir</th>
                                    <th class="text-center" style="width: 100px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rows as $idx => $row)
                                    @php
                                        $u = $row->user;
                                        $waPhone = preg_replace('/[^0-9]/', '', (string) $u->nomor_hp);
                                        $waMsg = rawurlencode($row->wa_message);
                                    @endphp
                                    <tr>
                                        <td class="text-center align-middle">{{ ($patients->firstItem() ?? 1) + $idx }}</td>
                                        <td class="align-middle">
                                            <button type="button" class="badge badge-light border text-dark mr-1" style="cursor: pointer;"
                                                    onclick="window.kfCopy('{{ $u->kode_peserta ?? '' }}', this)" title="Salin Kode Peserta">
                                                {{ $u->kode_peserta ?? '-' }}
                                            </button>
                                            <strong class="text-dark">{{ $u->name }}</strong>
                                            @if ($row->eso_pending > 0)
                                                <div><span class="badge badge-warning mt-1">{{ $row->eso_pending }} Dugaan ESO perlu tindak lanjut</span></div>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            <div class="small font-weight-bold text-dark">{{ $u->puskesmasName() }}</div>
                                            @if ($u->kelompok_rct === 'intervensi')
                                                <span class="badge badge-primary">Intervensi</span>
                                            @elseif ($u->kelompok_rct === 'kontrol')
                                                <span class="badge badge-secondary">Kontrol</span>
                                            @else
                                                <span class="badge badge-light border text-dark">Umum</span>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            @if ($row->status_key === 'selesai')
                                                <span class="badge badge-success">{{ $row->status_label }}</span>
                                            @elseif ($row->status_key === 'dalam_proses')
                                                <span class="badge badge-info">{{ $row->stage_label }}</span>
                                                <small class="d-block text-muted">{{ $row->passed_months }}/{{ $row->total_months }} bulan lulus</small>
                                            @elseif ($row->status_key === 'kontrol')
                                                <span class="badge badge-secondary">{{ $row->stage_label }}</span>
                                            @else
                                                <span class="badge badge-light border text-muted">{{ $row->status_label }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center align-middle">
                                            <span class="badge badge-light border text-dark">{{ $row->monitoring_count }} / 12 Bulan</span>
                                            <small class="d-block text-muted">Data Awal: {{ $row->has_baseline ? 'Sudah' : 'Belum' }}</small>
                                        </td>
                                        <td class="small text-muted align-middle">
                                            {{ $row->last_activity ? $row->last_activity->format('d M Y, H:i') : 'Belum ada' }}
                                        </td>
                                        <td class="text-center align-middle">
                                            <div class="aksi-group">
                                                <a href="{{ route($prefix . 'pasienDetail', $u->id) }}" class="btn btn-info btn-aksi"
                                                   title="Detail Pasien &amp; Tindak Lanjut" aria-label="Detail Pasien">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if (!empty($waPhone))
                                                    <a href="https://wa.me/{{ $waPhone }}?text={{ $waMsg }}" target="_blank" rel="noopener noreferrer"
                                                       class="btn btn-success btn-aksi" title="Kirim Pengingat WhatsApp" aria-label="Kirim Pengingat WhatsApp">
                                                        <i class="fab fa-whatsapp"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Tidak ada peserta yang sesuai dengan filter.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($patients->hasPages())
                    <div class="card-footer">
                        <div class="d-flex justify-content-center">
                            {{ $patients->onEachSide(1)->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection

@section('additional_scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        window.kfBindLiveSearch('#filterStatusKelasForm', '#statusKelasTableContainer');
    });
</script>
@endsection
