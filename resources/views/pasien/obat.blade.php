@extends('layouts.pasien')
@section('title', Auth::user()->isSuplemenMode() ? 'Suplemen Saya' : 'Obat Saya')

@section('content')
@php
    $user = Auth::user();
    $isSuplemen = $user->isSuplemenMode();
    $itemLabel = $user->reminderItemLabel();
@endphp

    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0">{{ $isSuplemen ? 'Suplemen Saya' : 'Obat Saya' }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('pasien.dashboard') }}">Beranda</a></li>
                        <li class="breadcrumb-item active">{{ $isSuplemen ? 'Suplemen Saya' : 'Obat Saya' }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            @if ($latestPengingat && $latestPengingat->detailObat->count() > 0)
                @if ($latestPengingat->status === 'tidak_aktif')
                    <div class="alert alert-warning mb-3 small">
                        <strong>Pengingat sedang tidak aktif</strong> karena semua {{ strtolower($itemLabel) }} berstatus Habis. Ubah status menjadi <strong>Aktif</strong> untuk mengaktifkan kembali pengingat.
                    </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 8px;">
                            <div>
                                <h3 class="card-title font-weight-bold mb-0">Jadwal {{ $itemLabel }}</h3>
                                <div class="small text-muted">
                                    Mulai: {{ $latestPengingat->tanggal_mulai ?? '-' }}
                                    @if ($latestPengingat->catatan)
                                        &bull; {{ $latestPengingat->catatan }}
                                    @endif
                                </div>
                            </div>
                            <span class="badge {{ $latestPengingat->status === 'aktif' ? 'badge-success' : 'badge-secondary' }} px-2 py-1">
                                Pengingat {{ $latestPengingat->status === 'aktif' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="thead-dark">
                                    <tr>
                                        <th class="text-center" style="width: 50px;">No</th>
                                        @if ($isSuplemen)
                                            <th>Nama Suplemen</th>
                                            <th>Obat Tambahan</th>
                                        @else
                                            <th>Nama Obat</th>
                                            <th>Suplemen</th>
                                        @endif
                                        <th>Jumlah</th>
                                        <th>Waktu Minum</th>
                                        <th style="width: 150px;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($latestPengingat->detailObat as $index => $obat)
                                        <tr>
                                            <td class="text-center align-middle">{{ $index + 1 }}</td>
                                            @if ($isSuplemen)
                                                <td class="font-weight-bold text-dark align-middle">{{ $obat->suplemen ?? '-' }}</td>
                                                <td class="text-dark align-middle">{{ $obat->nama_obat ?? '-' }}</td>
                                            @else
                                                <td class="font-weight-bold text-dark align-middle">{{ $obat->nama_obat ?? '-' }}</td>
                                                <td class="text-dark align-middle">{{ $obat->suplemen ?? '-' }}</td>
                                            @endif
                                            <td class="text-dark align-middle">{{ $obat->jumlah_obat }}</td>
                                            <td class="font-weight-bold text-dark align-middle">{{ substr((string) $obat->waktu_minum, 0, 5) }} WIB</td>
                                            <td class="align-middle">
                                                <select class="form-control form-control-sm obat-status-select"
                                                        data-obat-id="{{ $obat->id }}" aria-label="Status Obat">
                                                    <option value="aktif" {{ $obat->status_obat === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                    <option value="tidak_aktif" {{ $obat->status_obat === 'tidak_aktif' ? 'selected' : '' }}>Habis</option>
                                                </select>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="card">
                    <div class="card-body text-center py-5">
                        <h5 class="font-weight-bold text-dark mb-1">Belum Ada Jadwal {{ $itemLabel }}</h5>
                        <p class="small text-muted mb-3">Tambahkan jadwal minum {{ strtolower($itemLabel) }} agar Anda menerima pengingat rutin.</p>
                        <a href="{{ route('pengingat') }}" class="btn btn-primary btn-sm font-weight-bold px-4">
                            Atur Pengingat {{ $itemLabel }}
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@section('additional_scripts')
<script>
    document.querySelectorAll('.obat-status-select').forEach(function (select) {
        select.addEventListener('change', function () {
            const obatId = this.dataset.obatId;
            const status = this.value;
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

            fetch('{{ route("pasien.obat.update-status") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({ obat_id: obatId, status: status })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    window.kfToast?.('Status berhasil diperbarui.', 'success');
                    setTimeout(() => location.reload(), 700);
                } else {
                    window.kfToast?.(data.message || 'Gagal memperbarui status.', 'error');
                }
            })
            .catch(() => window.kfToast?.('Terjadi kesalahan jaringan.', 'error'));
        });
    });
</script>
@endsection
