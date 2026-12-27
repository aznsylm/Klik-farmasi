@extends('layouts.pasien')

@section('title', 'Cek Bulanan')

@section('additional_css')
<style>
    .touch-radio {
        min-height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.88rem;
    }
</style>
@endsection

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0">Cek Bulanan</h1>
            </div>
            <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
                <a href="{{ route('pasien.rapor.index') }}" class="btn btn-outline-primary btn-sm font-weight-bold">
                    Rapor Kesehatan
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3">
                <ul class="mb-0 pl-3 small">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $hDetail = is_array($currentRecord?->herbal_detail) ? $currentRecord->herbal_detail : [];
            $herbalVal = old('herbal_status', $currentRecord?->herbal_status ?? '');
            $esoVal = old('eso_status', $currentRecord?->eso_status ?? '');
            $selectedSymptoms = old('eso_symptoms', $currentRecord?->eso_symptoms ?? []);
            $monthlyFilledCount = $recordsByPeriode->filter(fn($r, $k) => $k !== 'baseline')->count();
            $isAllComplete = $monthlyFilledCount >= 12 && $recordsByPeriode->has('baseline');
            $showSummaryOnly = $isAllComplete && !request()->filled('periode') && !$errors->any();
        @endphp

        @if ($showSummaryOnly)
            {{-- Tampilan Khusus Saat Pemantauan 12 Bulan + Data Awal Sudah Lengkap --}}
            <div class="card mb-3" style="border-left: 4px solid var(--kf-primary);">
                <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center" style="gap: 12px;">
                    <div>
                        <div class="small font-weight-bold text-muted text-uppercase">Pemantauan 12 Bulan Lengkap</div>
                        <h5 class="font-weight-bold text-dark mb-1">Seluruh Cek Bulanan (12/12 Bulan) Sudah Terisi</h5>
                        <p class="small text-muted mb-0">Anda tetap dapat membuka Rapor Kesehatan atau memperbaiki data periode tertentu di bawah ini.</p>
                    </div>
                    <a href="{{ route('pasien.rapor.index') }}" class="btn btn-primary font-weight-bold text-nowrap" style="min-height: 44px; display: inline-flex; align-items: center;">
                        Buka Rapor Kesehatan 12 Bulan
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title font-weight-bold mb-0">Riwayat Data Awal &amp; 12 Bulan</h3>
                        <span class="badge badge-light border text-dark">12 / 12 Bulan</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Periode</th>
                                    <th>Tanggal</th>
                                    <th>Tensi</th>
                                    <th>Herbal</th>
                                    <th>Keluhan (ESO)</th>
                                    <th class="text-center" style="width: 70px;">Edit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($periodes as $key => $label)
                                    @php $rec = $recordsByPeriode->get($key); @endphp
                                    <tr>
                                        <td class="font-weight-bold text-dark align-middle">{{ $label }}</td>
                                        <td class="small text-muted align-middle">{{ $rec?->tanggal_pemeriksaan?->format('d M Y') ?? '-' }}</td>
                                        <td class="font-weight-bold text-dark align-middle">
                                            {{ ($rec && $rec->sistol && $rec->diastol) ? ($rec->sistol . '/' . $rec->diastol . ' mmHg') : '-' }}
                                        </td>
                                        <td class="small text-dark align-middle">
                                            {{ $rec ? ($rec->herbal_status === 'ya' ? ($rec->herbal_detail['nama'] ?? 'Ya') : ($rec->herbal_status === 'tidak_yakin' ? 'Tidak Yakin' : 'Tidak')) : '-' }}
                                        </td>
                                        <td class="small align-middle">
                                            @if ($rec && $rec->eso_status === 'ada')
                                                <span class="badge badge-danger">Ada</span>
                                            @elseif ($rec && $rec->eso_status === 'tidak_yakin')
                                                <span class="badge badge-warning">Tidak Yakin</span>
                                            @else
                                                <span class="badge badge-success">Tidak Ada</span>
                                            @endif
                                        </td>
                                        <td class="text-center align-middle">
                                            <a href="{{ route('pasien.monitoring.index', ['periode' => $key]) }}"
                                               class="btn btn-warning btn-aksi" title="Edit {{ $label }}" aria-label="Edit {{ $label }}">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @else
        {{-- Pemilih Periode Kompak (1 Baris di HP & Desktop) --}}
        <div class="card mb-3">
            <div class="card-body py-2 px-3">
                <div class="row align-items-center">
                    <div class="col-12 col-md-7 mb-2 mb-md-0">
                        <label for="periodeSelect" class="small font-weight-bold text-dark mb-1 d-block">
                            Pilih Periode ({{ $monthlyFilledCount }}/12 Bulan sudah diisi)
                        </label>
                        <select id="periodeSelect" class="form-control form-control-sm"
                                onchange="window.location.href='{{ route('pasien.monitoring.index') }}?periode=' + this.value">
                            @foreach ($periodes as $key => $label)
                                @php $isFilled = $recordsByPeriode->has($key); @endphp
                                <option value="{{ $key }}" {{ $selectedPeriode === $key ? 'selected' : '' }}>
                                    {{ $label }} â€” {{ $isFilled ? 'Sudah diisi' : 'Belum diisi' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-5 text-md-right small text-muted">
                        @if ($isAllComplete)
                            <a href="{{ route('pasien.monitoring.index') }}" class="btn btn-outline-secondary btn-xs mr-2">
                                Lihat Ringkasan 12 Bulan
                            </a>
                        @endif
                        Status <strong>{{ $periodes[$selectedPeriode] }}</strong>:
                        <span class="text-dark font-weight-bold">{{ $currentRecord ? 'Sudah diisi' : 'Belum diisi' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Formulir Cek Bulanan --}}
        <div class="card">
            <div class="card-header bg-primary text-white py-2">
                <h3 class="card-title font-weight-bold mb-0" style="font-size: 1rem;">
                    Isian {{ $periodes[$selectedPeriode] }}
                </h3>
            </div>
            <form id="monitoringForm" method="POST" action="{{ route('pasien.monitoring.store') }}">
                @csrf
                <input type="hidden" name="periode" value="{{ $selectedPeriode }}">

                <div class="card-body text-dark">
                    {{-- 1. Tensi & Tanggal --}}
                    <h6 class="font-weight-bold text-dark border-bottom pb-2 mb-3">1. Tensi &amp; Tanggal Periksa</h6>
                    <div class="row">
                        <div class="col-12 col-md-6 form-group">
                            <label class="font-weight-bold small">Tanggal Periksa <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_pemeriksaan" class="form-control"
                                max="{{ now('Asia/Jakarta')->toDateString() }}"
                                value="{{ old('tanggal_pemeriksaan', $currentRecord?->tanggal_pemeriksaan?->format('Y-m-d') ?? $prefillBp?->created_at?->format('Y-m-d') ?? now('Asia/Jakarta')->toDateString()) }}" required>
                        </div>
                        <div class="col-12 col-md-6 form-group">
                            <label class="font-weight-bold small">Diukur di mana? <span class="text-danger">*</span></label>
                            <select name="sumber_pengukuran" class="form-control" required>
                                @php $src = old('sumber_pengukuran', $currentRecord?->sumber_pengukuran ?? 'mandiri'); @endphp
                                <option value="mandiri" {{ $src === 'mandiri' ? 'selected' : '' }}>Sendiri di Rumah</option>
                                <option value="puskesmas" {{ $src === 'puskesmas' ? 'selected' : '' }}>Puskesmas / Klinik</option>
                                <option value="apotek" {{ $src === 'apotek' ? 'selected' : '' }}>Apotek</option>
                            </select>
                        </div>
                        <div class="col-6 form-group">
                            <label class="font-weight-bold small">Angka Atas / Sistol (mmHg)</label>
                            <input type="number" inputmode="numeric" name="sistol" class="form-control" min="60" max="260"
                                value="{{ old('sistol', $currentRecord?->sistol ?? $prefillBp?->sistol) }}" placeholder="Contoh: 130">
                        </div>
                        <div class="col-6 form-group">
                            <label class="font-weight-bold small">Angka Bawah / Diastol (mmHg)</label>
                            <input type="number" inputmode="numeric" name="diastol" class="form-control" min="40" max="160"
                                value="{{ old('diastol', $currentRecord?->diastol ?? $prefillBp?->diastol) }}" placeholder="Contoh: 82">
                        </div>
                    </div>
                    @if (!$currentRecord && $prefillBp)
                        <small class="text-muted d-block mb-4">Diisi otomatis dari Catat Tensi terakhir ({{ $prefillBp->created_at?->format('d M Y') }}). Ubah jika ada hasil baru.</small>
                    @else
                        <small class="text-muted d-block mb-4">Kosongkan bila belum sempat ukur tensi.</small>
                    @endif

                    {{-- 2. Obat yang Diminum --}}
                    <h6 class="font-weight-bold text-dark border-bottom pb-2 mb-3">2. Obat yang Diminum</h6>
                    <div class="row mb-3">
                        <div class="col-12 col-md-6 form-group">
                            <label class="font-weight-bold small">Nama Obat Saat Ini</label>
                            <textarea name="obat_digunakan" rows="2" class="form-control"
                                placeholder="Contoh: Amlodipine 5 mg (1x1 pagi)">{{ old('obat_digunakan', $currentRecord?->obat_digunakan ?? ($prefillObat ?? '')) }}</textarea>
                            @if (!$currentRecord && !empty($prefillObat))
                                <small class="text-muted">Diisi otomatis dari daftar Obat Saya.</small>
                            @endif
                        </div>
                        <div class="col-12 col-md-6 form-group">
                            <label class="font-weight-bold small">Ada Perubahan Obat? (Opsional)</label>
                            <textarea name="perubahan_terapi" rows="2" class="form-control"
                                placeholder="Contoh: Dosis dinaikkan dokter / tetap sama">{{ old('perubahan_terapi', $currentRecord?->perubahan_terapi) }}</textarea>
                        </div>
                    </div>

                    {{-- 3. Jamu / Herbal --}}
                    <h6 class="font-weight-bold text-dark border-bottom pb-2 mb-3">3. Jamu / Herbal</h6>
                    <div class="form-group">
                        <label class="font-weight-bold small d-block">Apakah minum jamu atau herbal? <span class="text-danger">*</span></label>
                        <div class="row">
                            <div class="col-12 col-sm-4 mb-2 mb-sm-0">
                                <label class="btn btn-outline-secondary btn-block touch-radio text-dark mb-0">
                                    <input type="radio" name="herbal_status" value="ya" class="mr-1" {{ $herbalVal === 'ya' ? 'checked' : '' }} onchange="toggleHerbalBox(true)" required> Ya
                                </label>
                            </div>
                            <div class="col-12 col-sm-4 mb-2 mb-sm-0">
                                <label class="btn btn-outline-secondary btn-block touch-radio text-dark mb-0">
                                    <input type="radio" name="herbal_status" value="tidak" class="mr-1" {{ $herbalVal === 'tidak' ? 'checked' : '' }} onchange="toggleHerbalBox(false)"> Tidak
                                </label>
                            </div>
                            <div class="col-12 col-sm-4">
                                <label class="btn btn-outline-secondary btn-block touch-radio text-dark mb-0">
                                    <input type="radio" name="herbal_status" value="tidak_yakin" class="mr-1" {{ $herbalVal === 'tidak_yakin' ? 'checked' : '' }} onchange="toggleHerbalBox(false)"> Tidak Yakin
                                </label>
                            </div>
                        </div>
                    </div>

                    <div id="herbalDetailBox" class="p-3 rounded bg-light border mb-4 {{ $herbalVal === 'ya' ? '' : 'd-none' }}">
                        <div class="row">
                            <div class="col-12 col-md-6 form-group">
                                <label class="small font-weight-bold">Nama Jamu / Herbal <span class="text-danger">*</span></label>
                                <input type="text" id="herbalNamaInput" name="herbal_nama" class="form-control" value="{{ old('herbal_nama', $hDetail['nama'] ?? '') }}" placeholder="Contoh: Rebusan daun salam" {{ $herbalVal === 'ya' ? 'required' : '' }}>
                            </div>
                            <div class="col-6 col-md-3 form-group">
                                <label class="small font-weight-bold">Takaran</label>
                                <input type="text" name="herbal_dosis" class="form-control" value="{{ old('herbal_dosis', $hDetail['dosis'] ?? '') }}" placeholder="1 gelas">
                            </div>
                            <div class="col-6 col-md-3 form-group">
                                <label class="small font-weight-bold">Seberapa Sering</label>
                                <input type="text" name="herbal_frekuensi" class="form-control" value="{{ old('herbal_frekuensi', $hDetail['frekuensi'] ?? '') }}" placeholder="1x sehari">
                            </div>
                            <div class="col-12 col-md-6 form-group mb-md-0">
                                <label class="small font-weight-bold">Cara Buat / Olah</label>
                                <input type="text" name="herbal_pengolahan" class="form-control" value="{{ old('herbal_pengolahan', $hDetail['pengolahan'] ?? '') }}" placeholder="Direbus / diseduh">
                            </div>
                            <div class="col-12 col-md-6 form-group mb-0">
                                <label class="small font-weight-bold">Tujuan Minum</label>
                                <input type="text" name="herbal_tujuan" class="form-control" value="{{ old('herbal_tujuan', $hDetail['tujuan'] ?? '') }}" placeholder="Bantu turunkan tensi">
                            </div>
                        </div>
                    </div>

                    {{-- 4. Keluhan Setelah Minum Obat --}}
                    <h6 class="font-weight-bold text-dark border-bottom pb-2 mb-3">4. Keluhan Setelah Minum Obat</h6>
                    <div class="form-group">
                        <label class="font-weight-bold small d-block">Ada keluhan baru setelah minum obat/jamu? <span class="text-danger">*</span></label>
                        <div class="row">
                            <div class="col-12 col-sm-4 mb-2 mb-sm-0">
                                <label class="btn btn-outline-secondary btn-block touch-radio text-dark mb-0">
                                    <input type="radio" name="eso_status" value="ada" class="mr-1" {{ $esoVal === 'ada' ? 'checked' : '' }} onchange="toggleEsoBox(true)" required> Ada
                                </label>
                            </div>
                            <div class="col-12 col-sm-4 mb-2 mb-sm-0">
                                <label class="btn btn-outline-secondary btn-block touch-radio text-dark mb-0">
                                    <input type="radio" name="eso_status" value="tidak_ada" class="mr-1" {{ $esoVal === 'tidak_ada' ? 'checked' : '' }} onchange="toggleEsoBox(false)"> Tidak Ada
                                </label>
                            </div>
                            <div class="col-12 col-sm-4">
                                <label class="btn btn-outline-secondary btn-block touch-radio text-dark mb-0">
                                    <input type="radio" name="eso_status" value="tidak_yakin" class="mr-1" {{ $esoVal === 'tidak_yakin' ? 'checked' : '' }} onchange="toggleEsoBox(false)"> Tidak Yakin
                                </label>
                            </div>
                        </div>
                    </div>

                    <div id="esoDetailBox" class="p-3 rounded bg-light border mb-3 {{ $esoVal === 'ada' ? '' : 'd-none' }}">
                        <label class="small font-weight-bold d-block mb-2">Pilih keluhan yang dirasakan:</label>
                        <div class="row mb-2">
                            @foreach ($esoSymptoms as $sym)
                                <div class="col-12 col-md-6 mb-2">
                                    <label class="d-flex align-items-center p-2 bg-white rounded border small mb-0" style="min-height: 44px;">
                                        <input type="checkbox" name="eso_symptoms[]" value="{{ $sym }}" class="mr-2"
                                            {{ in_array($sym, $selectedSymptoms ?? [], true) ? 'checked' : '' }}>
                                        <span>{{ $sym }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        <div class="row">
                            <div class="col-12 form-group">
                                <label class="small font-weight-bold">Keluhan Lain (jika ada)</label>
                                <input type="text" name="eso_other" class="form-control" value="{{ old('eso_other', $currentRecord?->eso_other) }}" placeholder="Tulis singkat...">
                            </div>
                            <div class="col-12 col-md-6 form-group mb-md-0">
                                <label class="small font-weight-bold">Mulai Terasa Kapan?</label>
                                <input type="text" name="eso_onset" class="form-control" value="{{ old('eso_onset', $currentRecord?->eso_onset) }}" placeholder="Contoh: 2 hari setelah minum obat">
                            </div>
                            <div class="col-12 col-md-6 form-group mb-0">
                                <label class="small font-weight-bold">Diduga dari Obat / Jamu Apa?</label>
                                <input type="text" name="eso_suspected_agent" class="form-control" value="{{ old('eso_suspected_agent', $currentRecord?->eso_suspected_agent) }}" placeholder="Contoh: Captopril">
                            </div>
                        </div>
                    </div>

                    @if ($currentRecord?->tindak_lanjut_apoteker)
                        <div class="p-3 rounded bg-light border small text-dark mb-3">
                            <strong>Catatan Apoteker:</strong><br>
                            {{ $currentRecord->tindak_lanjut_apoteker }}
                        </div>
                    @endif

                    <div class="small text-muted border-top pt-2 mt-2">
                        Bukan layanan darurat. Bila tensi &ge;180/120 mmHg atau keluhan berat, segera ke IGD.
                    </div>
                </div>

                <div class="card-footer">
                    <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 8px;">
                        <small class="text-muted">
                            @if ($currentRecord)
                                Terakhir disimpan: {{ $currentRecord->tanggal_input?->format('d M Y, H:i') }}
                            @else
                                Belum disimpan
                            @endif
                        </small>
                        <button type="submit" class="btn btn-primary font-weight-bold px-4" style="min-height: 44px;">
                            Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
        @endif
    </div>
</section>
@endsection

@section('additional_scripts')
<script>
    function toggleHerbalBox(show) {
        document.getElementById('herbalDetailBox')?.classList.toggle('d-none', !show);
        const namaInp = document.getElementById('herbalNamaInput');
        if (namaInp) namaInp.required = !!show;
    }
    function toggleEsoBox(show) {
        document.getElementById('esoDetailBox')?.classList.toggle('d-none', !show);
    }

    document.getElementById('monitoringForm')?.addEventListener('submit', function(e) {
        const sVal = this.querySelector('input[name="sistol"]')?.value?.trim();
        const dVal = this.querySelector('input[name="diastol"]')?.value?.trim();
        if ((sVal && !dVal) || (!sVal && dVal)) {
            e.preventDefault();
            this.dataset.submitting = 'false';
            window.kfToast?.('Isi Angka Atas dan Angka Bawah sekaligus.', 'warning');
            return;
        }
        if (sVal && dVal && Number(sVal) <= Number(dVal)) {
            e.preventDefault();
            this.dataset.submitting = 'false';
            window.kfToast?.('Angka Atas harus lebih besar dari Angka Bawah.', 'error');
            return;
        }
    });
</script>
@endsection
