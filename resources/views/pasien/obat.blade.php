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
                        {{-- Tampilan Kartu Ringkas Khusus Mobile --}}
                        <div class="d-md-none p-3">
                            @foreach ($latestPengingat->detailObat as $obat)
                                <div class="border rounded p-3 mb-2 bg-white">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <div class="font-weight-bold text-dark">
                                                {{ $isSuplemen ? ($obat->suplemen ?? '-') : ($obat->nama_obat ?? '-') }}
                                            </div>
                                            @if ($isSuplemen && $obat->nama_obat)
                                                <div class="small text-muted">Obat tambahan: {{ $obat->nama_obat }}</div>
                                            @elseif (!$isSuplemen && $obat->suplemen)
                                                <div class="small text-muted">Suplemen: {{ $obat->suplemen }}</div>
                                            @endif
                                        </div>
                                        <span class="badge badge-light border text-dark">
                                            {{ substr((string) $obat->waktu_minum, 0, 5) }} WIB
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center" style="gap: 10px;">
                                        <span class="small text-muted">Jumlah: <strong class="text-dark">{{ $obat->jumlah_obat }}</strong></span>
                                        <select class="form-control form-control-sm obat-status-select" style="max-width: 130px; min-height: 40px;"
                                                data-obat-id="{{ $obat->id }}" aria-label="Status Obat">
                                            <option value="aktif" {{ $obat->status_obat === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="tidak_aktif" {{ $obat->status_obat === 'tidak_aktif' ? 'selected' : '' }}>Habis</option>
                                        </select>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Tabel Desktop --}}
                        <div class="table-responsive d-none d-md-block">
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
                        <p class="small text-muted mb-3">
                            Daftar jadwal {{ strtolower($itemLabel) }} akan diisi oleh apoteker puskesmas, atau Anda dapat mencatat {{ strtolower($itemLabel) }} yang diminum pada Cek Bulanan.
                        </p>
                        <div class="d-flex flex-column flex-sm-row justify-content-center" style="gap: 8px;">
                            <a href="{{ route('pasien.monitoring.index') }}" class="btn btn-primary font-weight-bold px-4" style="min-height: 44px; display: inline-flex; align-items: center; justify-content: center;">
                                Catat di Cek Bulanan
                            </a>
                            <a href="{{ route('pasien.konsultasi') }}" class="btn btn-outline-primary font-weight-bold px-4" style="min-height: 44px; display: inline-flex; align-items: center; justify-content: center;">
                                Tanya Apoteker
                            </a>
                        </div>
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
            const self = this;
            const obatId = self.dataset.obatId;
            const status = self.value;
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            self.disabled = true;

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
                    window.kfToast?.(data.message || 'Status berhasil diperbarui.', 'success');
                    setTimeout(() => location.reload(), 650);
                } else {
                    self.disabled = false;
                    window.kfToast?.(data.message || 'Gagal memperbarui status.', 'error');
                }
            })
            .catch(() => {
                self.disabled = false;
                window.kfToast?.('Terjadi kesalahan jaringan.', 'error');
            });
        });
    });
</script>
@endsection
