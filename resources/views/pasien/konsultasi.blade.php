@extends('layouts.pasien')
@section('title', 'Tanya Apoteker')

@section('content')
@php
    $user = Auth::user();
    $userPkm = $user->puskesmasUnit;
    $pkmWa = $userPkm?->nomor_wa_konsultasi ? preg_replace('/[^0-9]/', '', $userPkm->nomor_wa_konsultasi) : null;
    $waGreeting = rawurlencode("Halo Apoteker Klik Farmasi, saya {$user->name} ({$user->kode_peserta}) dari {$user->puskesmasName()}. Saya ingin berkonsultasi mengenai obat/tekanan darah.");

    $timFarmasi = [
        ['nama' => 'apt. Nurul Kusumawardani, M. Farm', 'peran' => 'Apoteker / Pakar Kesehatan', 'hp_label' => '0819-0280-8231', 'wa' => '6281902808231'],
        ['nama' => 'Abdi Sugeng Pangestu', 'peran' => 'Tim Farmasi Klik Farmasi', 'hp_label' => '0812-9293-6247', 'wa' => '6281292936247'],
        ['nama' => 'Adinda Putri Ibdaniya', 'peran' => 'Tim Farmasi Klik Farmasi', 'hp_label' => '0812-4398-3318', 'wa' => '6281243983318'],
        ['nama' => 'Enzelika', 'peran' => 'Tim Farmasi Klik Farmasi', 'hp_label' => '0812-7195-4082', 'wa' => '6281271954082'],
        ['nama' => 'Febby Trianingsih', 'peran' => 'Tim Farmasi Klik Farmasi', 'hp_label' => '0822-8643-8701', 'wa' => '6282286438701'],
    ];
@endphp

    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0">Tanya Apoteker</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('pasien.dashboard') }}">Beranda</a></li>
                        <li class="breadcrumb-item active">Tanya Apoteker</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            {{-- Prioritas Utama: Apoteker Unit Puskesmas Pasien (atau Admin Resmi Klik Farmasi) --}}
            @if ($userPkm && $pkmWa)
                <div class="card mb-3" style="border-left: 4px solid var(--kf-primary, #0F766E);">
                    <div class="card-body d-flex flex-column flex-sm-row justify-content-between align-items-sm-center" style="gap: 12px;">
                        <div>
                            <div class="small font-weight-bold text-muted text-uppercase">Apoteker Unit Anda</div>
                            <h5 class="font-weight-bold text-dark mb-1">{{ $userPkm->name }}</h5>
                            <div class="small text-muted">WhatsApp Konsultasi: {{ $userPkm->nomor_wa_konsultasi }}</div>
                        </div>
                        <a href="https://wa.me/{{ $pkmWa }}?text={{ $waGreeting }}" target="_blank" rel="noopener noreferrer"
                           class="btn btn-primary font-weight-bold px-4" style="min-height: 44px; display: inline-flex; align-items: center;">
                            <i class="fab fa-whatsapp mr-2"></i> Chat Apoteker Puskesmas
                        </a>
                    </div>
                </div>
            @else
                <div class="card mb-3" style="border-left: 4px solid var(--kf-primary, #0F766E);">
                    <div class="card-body d-flex flex-column flex-sm-row justify-content-between align-items-sm-center" style="gap: 12px;">
                        <div>
                            <div class="small font-weight-bold text-muted text-uppercase">Layanan Admin Resmi</div>
                            <h5 class="font-weight-bold text-dark mb-1">Admin Klik Farmasi UAA</h5>
                            <div class="small text-muted">WhatsApp Admin: +62 877-3998-1693</div>
                        </div>
                        <a href="https://wa.me/6287739981693?text={{ $waGreeting }}" target="_blank" rel="noopener noreferrer"
                           class="btn btn-primary font-weight-bold px-4" style="min-height: 44px; display: inline-flex; align-items: center;">
                            <i class="fab fa-whatsapp mr-2"></i> Chat Admin Klik Farmasi
                        </a>
                    </div>
                </div>
            @endif

            {{-- Tim Farmasi Klik Farmasi --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold mb-0">Tim Konsultasi Klik Farmasi</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach ($timFarmasi as $tim)
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="border rounded p-3 h-100 d-flex flex-column justify-content-between bg-white">
                                    <div class="mb-3">
                                        <div class="font-weight-bold text-dark">{{ $tim['nama'] }}</div>
                                        <div class="small text-muted">{{ $tim['peran'] }}</div>
                                        <div class="small text-dark mt-1">{{ $tim['hp_label'] }}</div>
                                    </div>
                                    <a href="https://wa.me/{{ $tim['wa'] }}?text={{ $waGreeting }}" target="_blank" rel="noopener noreferrer"
                                       class="btn btn-outline-primary btn-sm btn-block font-weight-bold" style="min-height: 40px; display: inline-flex; align-items: center; justify-content: center;">
                                        <i class="fab fa-whatsapp mr-1"></i> Chat WhatsApp
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="small text-muted border-top pt-2 mt-1">
                        Bukan layanan darurat. Bila tekanan darah &ge;180/120 mmHg atau muncul nyeri dada/sesak berat, segera ke IGD terdekat.
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
