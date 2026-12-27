@extends(Auth::user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin')

@section('title', 'Detail Pasien - ' . $user->name)

@section('additional_css')
    <link rel="stylesheet" href="{{ asset('css/pasien-detail.css') }}">
@endsection

@section('content')
@php
    $prefix = Auth::user()->isSuperAdmin() ? 'superadmin.' : 'admin.';
    $allPengingat = $user->pengingatObat()->latest()->get();
    $selectedPengingat = $allPengingat->first();
    $isSuplemenMode = $user->isSuplemenMode();
    $passedMonthsCount = isset($kelasCompletions) ? $kelasCompletions->where('passed', true)->count() : 0;
    $clinicalAlert = $user->clinicalStatusAlert('staff');
@endphp

    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-12 col-sm-6">
                    <h1 class="m-0">Detail Pasien</h1>
                    <p class="text-muted mb-0">
                        <span class="badge badge-light border text-dark mr-1">{{ $user->kode_peserta ?? '-' }}</span>
                        {{ $user->name }} — {{ $user->puskesmasName() }}
                    </p>
                </div>
                <div class="col-12 col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route($prefix . 'dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route($prefix . 'pasien') }}">Pasien</a></li>
                        <li class="breadcrumb-item active">Detail</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            @if ($errors->any())
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        @foreach ($errors->all() as $error)
                            window.kfToast(@json($error), 'error');
                        @endforeach
                    });
                </script>
            @endif

            <!-- Action Bar -->
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap: 8px;">
                <a href="{{ route($prefix . 'pasien') }}" class="btn btn-outline-secondary btn-sm">
                    Kembali
                </a>
                <div class="d-flex flex-wrap" style="gap: 8px;">
                    <a href="{{ route($prefix . 'pasien.rapor', $user->id) }}" class="btn btn-primary btn-sm font-weight-bold">
                        Rapor 12 Bulan
                    </a>
                    <button type="button" class="btn btn-warning btn-aksi" data-toggle="modal"
                        data-target="#editPasienModal" title="Edit Data Pasien" aria-label="Edit Data Pasien">
                        <i class="fas fa-edit"></i>
                    </button>
                </div>
            </div>

            <!-- Status Klinis Terpadu -->
            @if ($clinicalAlert)
                <div class="alert {{ $clinicalAlert['class'] }} mb-3 font-weight-bold" style="font-size: 14px;">
                    {{ $clinicalAlert['message'] }}
                </div>
            @endif

            <!-- Profil Singkat & Pengaturan RCT -->
            <div class="row">
                <div class="col-lg-7 mb-3">
                    <div class="card h-100 mb-0">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold mb-0">Profil Pasien</h3>
                        </div>
                        <div class="card-body">
                            <div class="row small">
                                <div class="col-6 col-md-4 mb-2">
                                    <div class="text-muted">Nama Lengkap</div>
                                    <div class="font-weight-bold text-dark">{{ $user->name }}</div>
                                </div>
                                <div class="col-6 col-md-4 mb-2">
                                    <div class="text-muted">Usia / JK</div>
                                    <div class="font-weight-bold text-dark">{{ $user->usia ? $user->usia . ' tahun' : '-' }} / {{ $user->jenis_kelamin ?: '-' }}</div>
                                </div>
                                <div class="col-6 col-md-4 mb-2">
                                    <div class="text-muted">Puskesmas</div>
                                    <div class="font-weight-bold text-dark">{{ $user->puskesmasName() }}</div>
                                </div>
                                <div class="col-6 col-md-4 mb-2 mb-md-0">
                                    <div class="text-muted">WhatsApp</div>
                                    <div class="font-weight-bold text-dark">{{ $user->nomor_hp ? '+' . $user->nomor_hp : '-' }}</div>
                                </div>
                                <div class="col-6 col-md-4 mb-2 mb-md-0">
                                    <div class="text-muted">Email</div>
                                    <div class="font-weight-bold text-dark text-break">{{ $user->email }}</div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="text-muted">Terdaftar</div>
                                    <div class="font-weight-bold text-dark">{{ $user->created_at->format('d M Y') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 mb-3">
                    <div class="card h-100 mb-0">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold mb-0">Kode Peserta &amp; Kelompok Pasien</h3>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.pasien.update-rct', $user->id) }}" class="form-row align-items-end">
                                @csrf
                                @method('PATCH')
                                <div class="col-5 form-group mb-0">
                                    <label class="small font-weight-bold text-dark">Kode Peserta</label>
                                    <input type="text" name="kode_peserta" class="form-control form-control-sm"
                                           value="{{ old('kode_peserta', $user->kode_peserta) }}" required maxlength="20">
                                </div>
                                <div class="col-5 form-group mb-0">
                                    <label class="small font-weight-bold text-dark">Kelompok Pasien</label>
                                    <select name="kelompok_rct" class="form-control form-control-sm" required>
                                        <option value="umum" {{ ($user->kelompok_rct ?? 'umum') === 'umum' ? 'selected' : '' }}>Umum (Non-Riset)</option>
                                        <option value="intervensi" {{ $user->kelompok_rct === 'intervensi' ? 'selected' : '' }}>Riset — Intervensi (Dengan Kelas)</option>
                                        <option value="kontrol" {{ $user->kelompok_rct === 'kontrol' ? 'selected' : '' }}>Riset — Kontrol (Tanpa Kelas)</option>
                                    </select>
                                </div>
                                <div class="col-2 form-group mb-0 text-right">
                                    <button type="submit" class="btn btn-primary btn-aksi" title="Simpan Pengaturan RCT" aria-label="Simpan Pengaturan RCT">
                                        <i class="fas fa-save"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik Tekanan Darah -->
            <div class="card mb-3">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title font-weight-bold mb-0">Grafik Tekanan Darah</h3>
                        <div class="aksi-group">
                            <button type="button" class="btn btn-success btn-aksi" onclick="showTambahDataModal()"
                                title="Tambah Catatan TD" aria-label="Tambah Catatan TD">
                                <i class="fas fa-plus"></i>
                            </button>
                            <button type="button" class="btn btn-info btn-aksi" onclick="showDataModal()"
                                title="Lihat Riwayat TD" aria-label="Lihat Riwayat TD">
                                <i class="fas fa-eye"></i>
                            </button>
                            <a href="{{ route('admin.pasien.tekanan-darah.pdf', $user->id) }}"
                                class="btn btn-danger btn-aksi" title="Unduh Laporan TD (PDF)" aria-label="Unduh Laporan TD PDF">
                                <i class="fas fa-file-pdf"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 320px;" class="chart-container">
                        <canvas id="tekananDarahChart" style="max-width: 100%; height: auto;"></canvas>
                        <div id="chartPlaceholder" class="text-center py-5" style="display: none;">
                            <p class="text-muted mb-0">Belum ada data tekanan darah untuk ditampilkan.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monitoring Bulanan (Data Awal & Bulan 1–12) & Tindak Lanjut Apoteker -->
            @php
                $monthlyMonCount = isset($monitoringRecords) ? $monitoringRecords->where('periode', '!=', 'baseline')->count() : 0;
                $hasBaselineMon = isset($monitoringRecords) ? $monitoringRecords->contains('periode', 'baseline') : false;
            @endphp
            <div class="card mb-3">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 6px;">
                        <h3 class="card-title font-weight-bold mb-0">Monitoring Bulanan &amp; Tindak Lanjut Apoteker</h3>
                        <div class="d-flex align-items-center" style="gap: 6px;">
                            <span class="badge badge-light border text-dark">Data Awal: {{ $hasBaselineMon ? 'Sudah' : 'Belum' }}</span>
                            <span class="badge badge-light border text-dark">{{ $monthlyMonCount }} / 12 Bulan</span>
                            <button type="button" class="btn btn-primary btn-aksi" onclick="openStaffMonitoringModal()"
                                    title="Tambah / Edit Monitoring Bulanan" aria-label="Tambah Monitoring Bulanan">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if (isset($monitoringRecords) && $monitoringRecords->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-sm mb-0">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Periode &amp; Tanggal</th>
                                        <th>Tekanan Darah</th>
                                        <th>Herbal / Jamu</th>
                                        <th>Dugaan ESO</th>
                                        <th style="min-width: 240px;">Tindak Lanjut Apoteker</th>
                                        <th class="text-center" style="width: 90px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($monitoringRecords as $mon)
                                        @php
                                            $hd = is_array($mon->herbal_detail) ? $mon->herbal_detail : [];
                                            $monPayload = [
                                                'periode' => $mon->periode,
                                                'tanggal_pemeriksaan' => optional($mon->tanggal_pemeriksaan)->format('Y-m-d') ?? now('Asia/Jakarta')->toDateString(),
                                                'sumber_pengukuran' => $mon->sumber_pengukuran ?? 'mandiri',
                                                'sistol' => $mon->sistol ?? '',
                                                'diastol' => $mon->diastol ?? '',
                                                'obat_digunakan' => $mon->obat_digunakan ?? '',
                                                'perubahan_terapi' => $mon->perubahan_terapi ?? '',
                                                'herbal_status' => $mon->herbal_status ?? 'tidak',
                                                'herbal_nama' => $hd['nama'] ?? '',
                                                'eso_status' => $mon->eso_status ?? 'tidak_ada',
                                                'eso_other' => $mon->eso_other ?? '',
                                                'tindak_lanjut_apoteker' => $mon->tindak_lanjut_apoteker ?? '',
                                            ];
                                        @endphp
                                        <tr>
                                            <td class="small align-middle">
                                                <strong class="text-dark">{{ $mon->periodeLabel() }}</strong>
                                                <div class="text-muted">{{ optional($mon->tanggal_pemeriksaan)->format('d M Y') }}</div>
                                            </td>
                                            <td class="small align-middle">
                                                <strong class="text-dark">{{ $mon->sistol }}/{{ $mon->diastol }} mmHg</strong>
                                                <div class="text-muted">{{ $mon->sumberLabel() }}</div>
                                            </td>
                                            <td class="small align-middle">
                                                @if ($mon->herbal_status === 'ya')
                                                    <span class="badge badge-info">Ya</span>
                                                    <div class="text-dark">{{ $hd['nama'] ?? '-' }}</div>
                                                @elseif ($mon->herbal_status === 'tidak_yakin')
                                                    <span class="badge badge-warning">Tidak Yakin</span>
                                                @else
                                                    <span class="text-muted">Tidak</span>
                                                @endif
                                            </td>
                                            <td class="small align-middle">
                                                @if ($mon->eso_status === 'ada')
                                                    <span class="badge badge-danger">Ada Keluhan</span>
                                                    <div class="text-dark mt-1">{{ implode(', ', array_filter(array_merge($mon->eso_symptoms ?? [], [$mon->eso_other]))) ?: '-' }}</div>
                                                @elseif ($mon->eso_status === 'tidak_yakin')
                                                    <span class="badge badge-warning">Tidak Yakin</span>
                                                    @if ($mon->eso_other)
                                                        <div class="text-dark mt-1">{{ $mon->eso_other }}</div>
                                                    @endif
                                                @else
                                                    <span class="badge badge-success">Tidak Ada</span>
                                                @endif
                                            </td>
                                            <td class="align-middle">
                                                <form method="POST" action="{{ route('admin.riset.monitoring.tindak-lanjut', $mon->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div class="input-group input-group-sm">
                                                        <input type="text" name="tindak_lanjut_apoteker" class="form-control"
                                                               value="{{ $mon->tindak_lanjut_apoteker }}"
                                                               placeholder="Catat evaluasi / saran apoteker..." required maxlength="1500">
                                                        <div class="input-group-append">
                                                            <button type="submit" class="btn btn-primary" title="Simpan Tindak Lanjut" aria-label="Simpan Tindak Lanjut">
                                                                <i class="fas fa-save"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    @if ($mon->tindak_lanjut_at)
                                                        <small class="text-muted d-block mt-1">
                                                            Diperbarui {{ $mon->tindak_lanjut_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}
                                                            @if ($mon->apoteker) oleh {{ $mon->apoteker->name }} @endif
                                                        </small>
                                                    @endif
                                                </form>
                                            </td>
                                            <td class="text-center align-middle">
                                                <div class="aksi-group">
                                                    <button type="button" class="btn btn-warning btn-aksi"
                                                            data-mon="{{ json_encode($monPayload) }}"
                                                            onclick="openStaffMonitoringModal(JSON.parse(this.dataset.mon))"
                                                            title="Edit {{ $mon->periodeLabel() }}" aria-label="Edit {{ $mon->periodeLabel() }}">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-danger btn-aksi"
                                                            data-delete-url="{{ route($prefix . 'monitoring.destroy', $mon->id) }}"
                                                            data-delete-label="Monitoring {{ $mon->periodeLabel() }} ({{ $user->name }})"
                                                            data-delete-note="Penghapusan ini tercatat di Audit Log."
                                                            onclick="window.kfConfirmDeleteBtn(this)"
                                                            title="Hapus {{ $mon->periodeLabel() }}" aria-label="Hapus {{ $mon->periodeLabel() }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-center text-muted small">Pasien belum mengisi Cek Bulanan (Data Awal – Bulan 12).</div>
                    @endif
                </div>
            </div>

            <!-- Progres Kelas Hipertensi -->
            <div class="card mb-3">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
                        <h3 class="card-title font-weight-bold mb-0">Progres Kelas Hipertensi</h3>
                        <div>
                            <span class="badge badge-light border text-dark mr-1">{{ $kelasStepsDone ?? 0 }} Materi Selesai</span>
                            <span class="badge badge-success">{{ $passedMonthsCount }}/6 Bulan Lulus</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if (isset($kelasCompletions) && $kelasCompletions->count() > 0)
                        <div class="row">
                            @foreach ($kelasCompletions as $comp)
                                <div class="col-md-6 mb-2">
                                    <div class="p-2 rounded border small d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong class="text-dark">{{ $comp->month?->label ?? 'Bulan' }}</strong>
                                            @if (!$comp->passed)
                                                <span class="badge badge-warning ml-1">Belum Lulus</span>
                                            @endif
                                            <div class="text-muted">TD: {{ $comp->bp_summary ?? '-' }} • {{ $comp->eso_summary ?? '-' }}</div>
                                        </div>
                                        <span class="badge badge-light border text-dark">Skor {{ $comp->score }}/100</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted small mb-0">Pasien belum menyelesaikan evaluasi bulanan Kelas Hipertensi.</p>
                    @endif
                </div>
            </div>

            <!-- Data Obat / Suplemen -->
            <div class="card mb-3">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title font-weight-bold mb-0">Data {{ $isSuplemenMode ? 'Suplemen' : 'Obat' }}</h3>
                        @if ($selectedPengingat)
                            <button type="button" class="btn btn-primary btn-aksi" data-toggle="modal"
                                data-target="#tambahObatModal" title="Tambah {{ $isSuplemenMode ? 'Suplemen' : 'Obat' }}" aria-label="Tambah Obat">
                                <i class="fas fa-plus"></i>
                            </button>
                        @endif
                    </div>
                </div>
                <div class="card-body p-0">
                    @if ($selectedPengingat && $selectedPengingat->detailObat->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="thead-dark">
                                    <tr>
                                        @if ($isSuplemenMode)
                                            <th>Suplemen</th>
                                            <th>Jumlah</th>
                                            <th>Waktu</th>
                                            <th>Obat</th>
                                        @else
                                            <th>Obat</th>
                                            <th>Jumlah</th>
                                            <th>Waktu</th>
                                            <th>Suplemen</th>
                                        @endif
                                        <th style="width: 140px;">Status</th>
                                        <th class="text-center" style="width: 100px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($selectedPengingat->detailObat as $obat)
                                        <tr>
                                            @if ($isSuplemenMode)
                                                <td class="text-dark align-middle">{{ $obat->suplemen ?? '-' }}</td>
                                                <td class="text-dark align-middle">{{ $obat->jumlah_obat }}</td>
                                                <td class="text-dark align-middle">{{ \Carbon\Carbon::parse($obat->waktu_minum)->format('H:i') }}</td>
                                                <td class="text-dark align-middle">{{ $obat->nama_obat ?? '-' }}</td>
                                            @else
                                                <td class="text-dark align-middle">{{ $obat->nama_obat }}</td>
                                                <td class="text-dark align-middle">{{ $obat->jumlah_obat }}</td>
                                                <td class="text-dark align-middle">{{ \Carbon\Carbon::parse($obat->waktu_minum)->format('H:i') }}</td>
                                                <td class="text-dark align-middle">{{ $obat->suplemen ?? '-' }}</td>
                                            @endif
                                            <td class="align-middle">
                                                <form method="POST" action="{{ route('admin.obat.update-status') }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="obat_id" value="{{ $obat->id }}">
                                                    <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                                                        <option value="aktif" {{ $obat->status_obat === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                        <option value="tidak_aktif" {{ $obat->status_obat === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                                    </select>
                                                </form>
                                            </td>
                                            <td class="text-center align-middle">
                                                <div class="aksi-group">
                                                    <button type="button" class="btn btn-warning btn-aksi"
                                                        data-obat="{{ json_encode(['id' => $obat->id, 'nama_obat' => $obat->nama_obat ?? '', 'jumlah_obat' => $obat->jumlah_obat ?? '', 'waktu_minum' => $obat->waktu_minum ?? '', 'suplemen' => $obat->suplemen ?? '']) }}"
                                                        onclick="const o = JSON.parse(this.dataset.obat); editObat(o.id, o.nama_obat, o.jumlah_obat, o.waktu_minum, o.suplemen)"
                                                        title="Edit Obat" aria-label="Edit Obat">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-danger btn-aksi"
                                                        data-delete-url="{{ route('admin.obat.delete', $obat->id) }}"
                                                        data-delete-label="{{ $obat->nama_obat ?: ($obat->suplemen ?: 'Obat') }}"
                                                        onclick="window.kfConfirmDeleteBtn(this)"
                                                        title="Hapus Obat" aria-label="Hapus Obat">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted small">
                            Belum ada jadwal obat yang diatur.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Status Pengiriman Pengingat WhatsApp -->
            @if (!empty($trackingData))
                <div class="card mb-3" id="whatsapp-tracking">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
                            <h3 class="card-title font-weight-bold mb-0">Status Pengiriman Pengingat</h3>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route($prefix . 'pasienDetail', ['id' => $user->id, 'period' => 'week']) }}#whatsapp-tracking"
                                    class="btn {{ ($period ?? 'week') === 'week' ? 'btn-primary' : 'btn-outline-secondary' }}">7 Hari</a>
                                <a href="{{ route($prefix . 'pasienDetail', ['id' => $user->id, 'period' => 'month']) }}#whatsapp-tracking"
                                    class="btn {{ ($period ?? 'week') === 'month' ? 'btn-primary' : 'btn-outline-secondary' }}">30 Hari</a>
                                <a href="{{ route($prefix . 'pasienDetail', ['id' => $user->id, 'period' => 'all']) }}#whatsapp-tracking"
                                    class="btn {{ ($period ?? 'week') === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @foreach ($trackingData as $track)
                            <div class="mb-3 p-3 border rounded">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong class="text-dark">{{ $track['display_name'] }}
                                        ({{ \Carbon\Carbon::parse($track['obat']->waktu_minum)->format('H:i') }})
                                    </strong>
                                    <span class="badge badge-light border text-dark">{{ $track['obat']->status_obat === 'aktif' ? 'Aktif' : 'Habis' }}</span>
                                </div>
                                <div class="d-flex flex-wrap" style="gap: 6px;">
                                    @foreach ($track['days'] as $day)
                                        <div class="tracking-day {{ $day['is_today'] ? 'today' : '' }}"
                                            style="min-width: 45px; max-width: 45px;" data-toggle="tooltip"
                                            title="@if (isset($day['total'])) {{ $day['day'] }} - Total: {{ $day['total'] }}, Berhasil: {{ $day['sent'] }}, Gagal: {{ $day['failed'] }}@else{{ \Carbon\Carbon::parse($day['date'])->format('D, d M') }} - {{ $day['status'] === 'not_added' ? 'Obat belum ditambahkan' : ($day['status'] === 'sent' ? 'Terkirim' : ($day['status'] === 'failed' ? 'Gagal' : 'Belum ada data')) }} @endif">
                                            @if (isset($day['total']))
                                                @if ($day['sent'] > $day['failed'])
                                                    <span class="badge badge-success">✓</span>
                                                @elseif($day['failed'] > 0)
                                                    <span class="badge badge-danger">✗</span>
                                                @else
                                                    <span class="badge badge-warning">-</span>
                                                @endif
                                            @else
                                                @if ($day['status'] === 'sent')
                                                    <span class="badge badge-success">✓</span>
                                                @elseif($day['status'] === 'failed')
                                                    <span class="badge badge-danger">✗</span>
                                                @elseif($day['status'] === 'not_added')
                                                    <span class="badge badge-secondary">N</span>
                                                @else
                                                    <span class="badge badge-warning">-</span>
                                                @endif
                                            @endif
                                            <small class="d-block text-center text-muted mt-1">{{ $day['day'] }}</small>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                        <small class="text-muted">
                            <strong>Keterangan:</strong>
                            <span class="badge badge-success mr-1">✓</span> Terkirim
                            <span class="badge badge-danger ml-2 mr-1">✗</span> Gagal
                            <span class="badge badge-warning ml-2 mr-1">-</span> Belum ada data
                            <span class="badge badge-secondary ml-2 mr-1">N</span> Belum ditambahkan
                        </small>
                    </div>
                </div>
            @endif
        </div>
    </section>

    @include('components.admin.modal-data-tekanan-darah')
    @include('components.admin.modal-edit-pasien', [
        'user' => $user,
        'action' => route('admin.pasienUpdate', $user->id),
    ])
    @include('components.admin.modal-tambah-obat', ['pengingatId' => $selectedPengingat->id ?? ''])
    @include('components.admin.modal-edit-obat')
    @include('components.admin.modal-tambah-tekanan-darah')
    @include('components.admin.modal-edit-tekanan-darah')
    @include('components.admin.modal-scripts')

    {{-- Modal CRUD Monitoring Bulanan (Staff: Admin Unit, Mahasiswa, Super Admin) --}}
    <div class="modal fade" id="staffMonitoringModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form method="POST" action="{{ route($prefix . 'pasien.monitoring.store', $user->id) }}" class="modal-content">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold mb-0" id="staffMonTitle">Tambah / Edit Monitoring Bulanan</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold text-dark">Periode <span class="text-danger">*</span></label>
                            <select name="periode" id="smPeriode" class="form-control form-control-sm" required>
                                @foreach (\App\Models\MonitoringBulanan::PERIODES as $pKey => $pLbl)
                                    <option value="{{ $pKey }}">{{ $pLbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold text-dark">Tanggal Periksa <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_pemeriksaan" id="smTanggal" class="form-control form-control-sm"
                                   max="{{ now('Asia/Jakarta')->toDateString() }}" value="{{ now('Asia/Jakarta')->toDateString() }}" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold text-dark">Sumber Ukur <span class="text-danger">*</span></label>
                            <select name="sumber_pengukuran" id="smSumber" class="form-control form-control-sm" required>
                                @foreach (\App\Models\MonitoringBulanan::SUMBER as $sKey => $sLbl)
                                    <option value="{{ $sKey }}">{{ $sLbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 form-group">
                            <label class="small font-weight-bold text-dark">Sistol (mmHg)</label>
                            <input type="number" name="sistol" id="smSistol" class="form-control form-control-sm" min="60" max="260" placeholder="130">
                        </div>
                        <div class="col-6 form-group">
                            <label class="small font-weight-bold text-dark">Diastol (mmHg)</label>
                            <input type="number" name="diastol" id="smDiastol" class="form-control form-control-sm" min="40" max="160" placeholder="80">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold text-dark">Obat Digunakan</label>
                            <input type="text" name="obat_digunakan" id="smObat" class="form-control form-control-sm" maxlength="1000">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold text-dark">Perubahan Terapi</label>
                            <input type="text" name="perubahan_terapi" id="smTerapi" class="form-control form-control-sm" maxlength="1000">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold text-dark">Herbal / Jamu <span class="text-danger">*</span></label>
                            <select name="herbal_status" id="smHerbal" class="form-control form-control-sm" required onchange="document.getElementById('smHerbalNama').required = this.value === 'ya';">
                                <option value="tidak">Tidak</option>
                                <option value="ya">Ya</option>
                                <option value="tidak_yakin">Tidak Yakin</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold text-dark">Nama Herbal (bila Ya)</label>
                            <input type="text" name="herbal_nama" id="smHerbalNama" class="form-control form-control-sm" maxlength="200">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold text-dark">Dugaan ESO <span class="text-danger">*</span></label>
                            <select name="eso_status" id="smEso" class="form-control form-control-sm" required>
                                <option value="tidak_ada">Tidak Ada</option>
                                <option value="ada">Ada Keluhan</option>
                                <option value="tidak_yakin">Tidak Yakin</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold text-dark">Catatan Keluhan ESO</label>
                            <input type="text" name="eso_other" id="smEsoOther" class="form-control form-control-sm" maxlength="255">
                        </div>
                        <div class="col-12 form-group mb-0">
                            <label class="small font-weight-bold text-dark">Tindak Lanjut Apoteker</label>
                            <textarea name="tindak_lanjut_apoteker" id="smTindakLanjut" rows="2" class="form-control form-control-sm" maxlength="1500"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm font-weight-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        window.currentUserId = {{ $user->id }};
        function openStaffMonitoringModal(data) {
            const d = data || {};
            document.getElementById('staffMonTitle').textContent = data ? 'Edit Monitoring Bulanan' : 'Tambah Monitoring Bulanan';
            document.getElementById('smPeriode').value = d.periode || 'baseline';
            document.getElementById('smTanggal').value = d.tanggal_pemeriksaan || '{{ now("Asia/Jakarta")->toDateString() }}';
            document.getElementById('smSumber').value = d.sumber_pengukuran || 'mandiri';
            document.getElementById('smSistol').value = d.sistol ?? '';
            document.getElementById('smDiastol').value = d.diastol ?? '';
            document.getElementById('smObat').value = d.obat_digunakan || '';
            document.getElementById('smTerapi').value = d.perubahan_terapi || '';
            document.getElementById('smHerbal').value = d.herbal_status || 'tidak';
            document.getElementById('smHerbalNama').value = d.herbal_nama || '';
            document.getElementById('smHerbalNama').required = (d.herbal_status === 'ya');
            document.getElementById('smEso').value = d.eso_status || 'tidak_ada';
            document.getElementById('smEsoOther').value = d.eso_other || '';
            document.getElementById('smTindakLanjut').value = d.tindak_lanjut_apoteker || '';
            $('#staffMonitoringModal').modal('show');
        }
    </script>
    <script src="{{ asset('js/pasien-detail.js') }}"></script>
@endsection
