@extends('layouts.medicio')

@section('title', 'Pengingat Minum Obat — Klik Farmasi')
@section('description', 'Informasi status layanan pengingat minum obat WhatsApp otomatis di Klik Farmasi.')

@section('content')
    <section class="kp-page-head">
        <div class="container">
            <nav class="kp-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('beranda') }}">Beranda</a>
                <span>/</span>
                <span>Pengingat Minum Obat</span>
            </nav>

            <span class="kp-eyebrow">Pembaruan Layanan</span>
            <h1>Pengingat Minum Obat</h1>
            <p class="mb-0">Fitur pengingat jadwal minum obat otomatis via WhatsApp sedang dalam tahap pembaruan layanan dan belum aktif sementara waktu.</p>
        </div>
    </section>

    <section class="kp-section" style="padding: 48px 0 80px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="kp-detail-card text-center">
                        <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center"
                             style="width: 56px; height: 56px; border-radius: 12px; background-color: #EEF2F7; color: var(--pub-navy); font-size: 1.5rem;">
                            <i class="bi bi-bell"></i>
                        </div>
                        <h2 class="h4 fw-bold mb-2" style="color: var(--pub-navy);">Layanan Sedang Disempurnakan</h2>
                        <p class="text-muted mx-auto mb-4" style="max-width: 34rem; line-height: 1.7;">
                            Saat ini program utama Klik Farmasi berfokus pada <strong>Kelas Hipertensi 6 Bulan</strong>, <strong>Cek Bulanan</strong> (tensi, obat rutin, herbal, dan keluhan ESO), serta <strong>Rapor Kesehatan 12 Bulan</strong>.
                        </p>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="{{ route('kelas.preview') }}" class="kp-btn kp-btn-primary">
                                Buka Kelas Hipertensi <i class="bi bi-arrow-right"></i>
                            </a>
                            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="kp-btn kp-btn-outline">
                                {{ auth()->check() ? 'Ke Dashboard Saya' : 'Masuk dengan Google' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
