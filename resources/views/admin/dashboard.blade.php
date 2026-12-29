@extends(Auth::user()->isSuperAdmin() ? 'layouts.superadmin' : 'layouts.admin')

@section('content')
<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">
                    {{ Auth::user()->isMahasiswa() ? 'Dashboard Mahasiswa Peneliti' : (Auth::user()->isSuperAdmin() ? 'Monitoring Operasional' : 'Dashboard Admin Puskesmas') }}
                </h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item active">Ringkasan</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        {{-- Ringkasan KPI (Seragam dengan Super Admin, Bersih Tanpa Kartu Menu Redundan) --}}
        <div class="row">
            <div class="col-6 col-lg-3 mb-3">
                <div class="card h-100 mb-0">
                    <div class="card-body">
                        <div class="text-muted small font-weight-bold text-uppercase mb-1">Total Pasien</div>
                        <div class="h2 font-weight-bold mb-1" style="color: var(--kf-primary);">{{ $totalPasien }}</div>
                        <div class="small text-muted mb-2">{{ Auth::user()->hasCrossPuskesmasAccess() ? 'Lintas semua unit' : 'Unit puskesmas Anda' }}</div>
                        <a href="{{ route('admin.pasien') }}" class="small font-weight-bold">Kelola Pasien &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3 mb-3">
                <div class="card h-100 mb-0">
                    <div class="card-body">
                        <div class="text-muted small font-weight-bold text-uppercase mb-1">Dugaan ESO Pending</div>
                        <div class="h2 font-weight-bold mb-1" style="color: {{ ($esoPendingCount ?? 0) > 0 ? '#D97706' : '#0F766E' }};">
                            {{ $esoPendingCount ?? 0 }}
                        </div>
                        <div class="small text-muted mb-2">Menunggu tindak lanjut</div>
                        <a href="{{ route('admin.riset.status-kelas', ['tindak_lanjut' => 'eso_pending']) }}" class="small font-weight-bold">Tindak Lanjut &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3 mb-3">
                <div class="card h-100 mb-0">
                    <div class="card-body">
                        <div class="text-muted small font-weight-bold text-uppercase mb-1">Artikel &amp; Berita</div>
                        <div class="h2 font-weight-bold mb-1" style="color: var(--kf-primary);">{{ ($totalArtikel ?? 0) + ($totalBerita ?? 0) }}</div>
                        <div class="small text-muted mb-2">{{ $totalArtikel }} artikel &bull; {{ $totalBerita }} berita</div>
                        <a href="{{ route('admin.artikel.index') }}" class="small font-weight-bold">Kelola Artikel &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3 mb-3">
                <div class="card h-100 mb-0">
                    <div class="card-body">
                        <div class="text-muted small font-weight-bold text-uppercase mb-1">FAQ, Unduhan &amp; Testimoni</div>
                        <div class="h2 font-weight-bold mb-1" style="color: var(--kf-primary);">{{ ($totalFaq ?? 0) + ($totalUnduhan ?? 0) + ($totalTestimoni ?? 0) }}</div>
                        <div class="small text-muted mb-2">{{ $totalFaq }} FAQ &bull; {{ $totalUnduhan }} file &bull; {{ $totalTestimoni }} ulasan</div>
                        <a href="{{ route('admin.tanya-jawab.index') }}" class="small font-weight-bold">Kelola Tanya Jawab &rarr;</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Statistik & Distribusi Tekanan Darah --}}
        <div class="row">
            <div class="col-lg-8 mb-3">
                <div class="card h-100 mb-0">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap: 6px;">
                        <h3 class="card-title font-weight-bold mb-0">Statistik Tekanan Darah Pasien</h3>
                        <small class="text-muted">Klik kategori untuk melihat daftar pasien</small>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-center">
                        <div class="row">
                            <div class="col-6 col-md-3 mb-2 mb-md-0">
                                <div class="p-3 rounded text-white h-100" style="cursor: pointer; background-color: #059669;" data-toggle="modal" data-target="#modalNormal">
                                    <div class="h3 font-weight-bold mb-0">{{ $tdStats['normal']['count'] ?? 0 }}</div>
                                    <div class="font-weight-bold small">Normal</div>
                                    <small>&lt; 120/80 mmHg</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 mb-2 mb-md-0">
                                <div class="p-3 rounded text-dark h-100" style="cursor: pointer; background-color: #FACC15;" data-toggle="modal" data-target="#modalTinggi">
                                    <div class="h3 font-weight-bold mb-0">{{ $tdStats['tinggi']['count'] ?? 0 }}</div>
                                    <div class="font-weight-bold small">Pra-Hipertensi</div>
                                    <small>120-139 / 80-89</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 rounded text-white h-100" style="cursor: pointer; background-color: var(--kf-accent);" data-toggle="modal" data-target="#modalSangatTinggi">
                                    <div class="h3 font-weight-bold mb-0">{{ $tdStats['sangat_tinggi']['count'] ?? 0 }}</div>
                                    <div class="font-weight-bold small">Derajat 1</div>
                                    <small>140-159 / 90-99</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 rounded text-white h-100" style="cursor: pointer; background-color: #DC2626;" data-toggle="modal" data-target="#modalStage2">
                                    <div class="h3 font-weight-bold mb-0">{{ $tdStats['stage_2']['count'] ?? 0 }}</div>
                                    <div class="font-weight-bold small">Derajat 2</div>
                                    <small>&ge; 160/100 mmHg</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-3">
                <div class="card h-100 mb-0">
                    <div class="card-header">
                        <h3 class="card-title font-weight-bold mb-0">Distribusi Tekanan Darah</h3>
                    </div>
                    <div class="card-body">
                        <div style="height: 240px; position: relative;">
                            <canvas id="tdChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

<!-- Modals -->
<!-- Modal Normal -->
<div class="modal fade" id="modalNormal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h4 class="modal-title text-white">Pasien dengan Tekanan Darah Normal</h4>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
                @if(isset($tdStats['normal']['patients']) && count($tdStats['normal']['patients']) > 0)
                    @foreach($tdStats['normal']['patients'] as $patient)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div class="d-flex align-items-center">
                            <a href="https://wa.me/{{ $patient['nomor_hp'] }}" target="_blank" class="text-success mr-2" title="Chat WhatsApp">
                                <i class="fab fa-whatsapp fa-lg"></i>
                            </a>
                            <span>{{ $patient['name'] }}</span>
                        </div>
                        <span>{{ $patient['sistol'] }}/{{ $patient['diastol'] }} mmHg</span>
                    </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">Tidak ada data</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Pra-Hipertensi -->
<div class="modal fade" id="modalTinggi" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h4 class="modal-title text-white">Pasien dengan Pra-Hipertensi</h4>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
                @if(isset($tdStats['tinggi']['patients']) && count($tdStats['tinggi']['patients']) > 0)
                    @foreach($tdStats['tinggi']['patients'] as $patient)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div class="d-flex align-items-center">
                            <a href="https://wa.me/{{ $patient['nomor_hp'] }}" target="_blank" class="text-success mr-2" title="Chat WhatsApp">
                                <i class="fab fa-whatsapp fa-lg"></i>
                            </a>
                            <span>{{ $patient['name'] }}</span>
                        </div>
                        <span>{{ $patient['sistol'] }}/{{ $patient['diastol'] }} mmHg</span>
                    </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">Tidak ada data</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Hipertensi Derajat 1 -->
<div class="modal fade" id="modalSangatTinggi" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #fd7e14;">
                <h4 class="modal-title text-white">Pasien dengan Hipertensi Derajat 1</h4>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
                @if(isset($tdStats['sangat_tinggi']['patients']) && count($tdStats['sangat_tinggi']['patients']) > 0)
                    @foreach($tdStats['sangat_tinggi']['patients'] as $patient)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div class="d-flex align-items-center">
                            <a href="https://wa.me/{{ $patient['nomor_hp'] }}" target="_blank" class="text-success mr-2" title="Chat WhatsApp">
                                <i class="fab fa-whatsapp fa-lg"></i>
                            </a>
                            <span>{{ $patient['name'] }}</span>
                        </div>
                        <span>{{ $patient['sistol'] }}/{{ $patient['diastol'] }} mmHg</span>
                    </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">Tidak ada data</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Hipertensi Derajat 2 -->
<div class="modal fade" id="modalStage2" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h4 class="modal-title text-white">Pasien dengan Hipertensi Derajat 2 / Krisis</h4>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
                @if(isset($tdStats['stage_2']['patients']) && count($tdStats['stage_2']['patients']) > 0)
                    @foreach($tdStats['stage_2']['patients'] as $patient)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div class="d-flex align-items-center">
                            <a href="https://wa.me/{{ $patient['nomor_hp'] }}" target="_blank" class="text-success mr-2" title="Chat WhatsApp">
                                <i class="fab fa-whatsapp fa-lg"></i>
                            </a>
                            <span>{{ $patient['name'] }}</span>
                        </div>
                        <span>{{ $patient['sistol'] }}/{{ $patient['diastol'] }} mmHg</span>
                    </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">Tidak ada data</p>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('tdChart');
    if (ctx) {
        const data = {
            labels: ['Normal', 'Pra-Hipertensi', 'Derajat 1', 'Derajat 2'],
            datasets: [{
                data: [
                    {{ $tdStats['normal']['count'] ?? 0 }},
                    {{ $tdStats['tinggi']['count'] ?? 0 }},
                    {{ $tdStats['sangat_tinggi']['count'] ?? 0 }},
                    {{ $tdStats['stage_2']['count'] ?? 0 }}
                ],
                backgroundColor: [
                    '#28a745',
                    '#ffc107',
                    '#fd7e14', 
                    '#dc3545'
                ],
                borderWidth: 0
            }]
        };
        
        new Chart(ctx, {
            type: 'doughnut',
            data: data,
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 10,
                            usePointStyle: true
                        }
                    }
                }
            }
        });
    }
});
</script>
    </div>
</section>
@endsection