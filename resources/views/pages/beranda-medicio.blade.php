@extends('layouts.medicio')

@section('title', 'Klik Farmasi — Pendampingan Hipertensi Berbasis Keluarga')

@push('head')
    <link rel="preload" as="image" href="{{ asset('assets/hero1-opt.webp') }}" fetchpriority="high">
@endpush

@section('content')
    @php
        $kelasUrl = auth()->check() && auth()->user()->isPasien()
            ? route('pasien.kelas.index')
            : route('kelas.preview');
        $monitoringUrl = auth()->check() && auth()->user()->isPasien()
            ? route('pasien.monitoring.index')
            : route('login');
        $raporUrl = auth()->check() && auth()->user()->isPasien()
            ? route('pasien.rapor.index')
            : route('login');
    @endphp

    {{-- 1. Hero Dua Kolom --}}
    <section class="kp-hero">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6">
                    <span class="kp-eyebrow">Program Farmasi Klinis &bull; Universitas Alma Ata</span>
                    <h1>Kelola hipertensi lebih terarah <span>bersama keluarga</span></h1>
                    <p class="kp-lead">
                        Ikuti Kelas Hipertensi bertahap selama 6 bulan, catat Cek Bulanan hingga bulan ke-12, dan bawa Rapor Kesehatan terpadu saat kontrol ke puskesmas.
                    </p>
                    <div class="kp-hero-actions">
                        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="kp-btn kp-btn-primary">
                            Mulai Kelas Hipertensi <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="#program" class="kp-btn kp-btn-outline">Lihat Alur Program</a>
                    </div>
                    <ul class="kp-hero-points">
                        <li><i class="bi bi-check-circle-fill"></i> Gratis untuk pasien &amp; keluarga</li>
                        <li><i class="bi bi-check-circle-fill"></i> Didampingi apoteker puskesmas</li>
                        <li><i class="bi bi-check-circle-fill"></i> Rapor 12 bulan siap cetak</li>
                    </ul>
                </div>

                <div class="col-lg-6">
                    <div class="kp-hero-visual">
                        <img src="{{ asset('assets/hero1-opt.webp') }}"
                             alt="Pemantauan tekanan darah Klik Farmasi"
                             width="1200" height="800"
                             fetchpriority="high" decoding="async">
                        <div class="kp-hero-card">
                            <div class="t">Program Terstruktur</div>
                            <div class="h">Kelas Hipertensi &bull; Bulan 1–6</div>
                            <div class="kp-progress"><span style="width: 50%;"></span></div>
                            <div class="m">
                                <span>Materi mingguan + kuis</span>
                                <span>Lanjut 12 Bln</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Baris Kepercayaan & Puskesmas Mitra --}}
    <section class="kp-trust">
        <div class="container">
            <div class="kp-trust-inner">
                <span class="kp-trust-logo-wrap">
                    <img src="{{ asset('assets/logo-uaa-blue.webp') }}"
                         alt="Program Studi Farmasi Universitas Alma Ata"
                         width="146" height="34"
                         class="kp-trust-logo" loading="lazy" decoding="async">
                </span>
                <span class="kp-trust-label">Bersama Mitra Puskesmas</span>
                <ul class="kp-trust-list">
                    @foreach ($mitraPuskesmas as $pkmName)
                        <li>{{ $pkmName }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- 3. Cara Kerja dalam 3 Langkah --}}
    <section class="kp-section kp-section-white">
        <div class="container">
            <div class="kp-head">
                <span class="kp-eyebrow">Cara Kerja</span>
                <h2 class="kp-h2">Tiga langkah sederhana dari rumah.</h2>
                <p class="kp-sub mb-0">Dirancang agar mudah diikuti pasien hipertensi maupun anggota keluarga yang mendampingi.</p>
            </div>
            <div class="row gy-4">
                <div class="col-md-4">
                    <div class="kp-step">
                        <div class="n">01 / MASUK</div>
                        <h3>Masuk dengan akun Google</h3>
                        <p>Cukup pilih akun Google Anda, lengkapi profil singkat, pilih puskesmas, lalu isi Data Awal tekanan darah.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="kp-step">
                        <div class="n">02 / BELAJAR</div>
                        <h3>Ikuti Kelas Hipertensi 6 Bulan</h3>
                        <p>Pelajari poster visual, artikel singkat, tebak mitos/fakta, video edukasi, dan evaluasi bulanan secara bertahap.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="kp-step">
                        <div class="n">03 / PANTAU</div>
                        <h3>Cek Bulanan &amp; Rapor 12 Bulan</h3>
                        <p>Catat tensi, obat rutin, konsumsi herbal, dan keluhan obat tiap bulan. Rapor 12 bulan siap dicetak saat kontrol.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Program Utama: Kurikulum 1–6 & Sahabat Hipertensi 7–12 --}}
    <section id="program" class="kp-section kp-program">
        <div class="container">
            <div class="row gy-5 align-items-start">
                <div class="col-lg-5">
                    <span class="kp-eyebrow">Layanan Utama</span>
                    <h2 class="kp-h2">Satu program pendampingan penuh selama 12 bulan.</h2>
                    <p class="kp-sub">
                        Enam bulan pertama fokus membangun kebiasaan bersama keluarga lewat kurikulum terstruktur. Enam bulan berikutnya menjaga konsistensi lewat Cek Bulanan dan tindak lanjut apoteker.
                    </p>
                    <div class="kp-facts">
                        <div>
                            <div class="num">6 Bln</div>
                            <div class="lbl">Kelas Hipertensi</div>
                        </div>
                        <div>
                            <div class="num">12 Bln</div>
                            <div class="lbl">Rapor Pemantauan</div>
                        </div>
                    </div>
                    <a href="{{ $kelasUrl }}" class="kp-btn kp-btn-light">
                        Lihat Detail Kurikulum <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="col-lg-7">
                    <ul class="kp-timeline">
                        @foreach ($months as $month)
                            <li>
                                <span class="bln">Bulan {{ $month->month_number }}</span>
                                <span class="judul">{{ $month->title }}</span>
                            </li>
                        @endforeach
                        <li class="lanjutan">
                            <span class="bln">Bulan 7–12</span>
                            <span class="judul">
                                Sahabat Hipertensi &amp; Rapor 12 Bulan
                                <small>Cek bulanan tekanan darah, obat rutin, herbal, keluhan ESO, dan rapor formal siap cetak.</small>
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Layanan Pendukung --}}
    <section class="kp-section">
        <div class="container">
            <div class="kp-head">
                <span class="kp-eyebrow">Layanan Pendukung</span>
                <h2 class="kp-h2">Sumber belajar yang selalu bisa diakses.</h2>
                <p class="kp-sub mb-0">Seluruh materi disusun oleh tim dosen dan apoteker Program Studi S1 Farmasi Universitas Alma Ata.</p>
            </div>

            <div class="row gy-4">
                <div class="col-lg-3 col-md-6">
                    <div class="kp-service">
                        <div class="ic"><i class="bi bi-journal-medical"></i></div>
                        <h3>Artikel Kesehatan</h3>
                        <p>Panduan praktis hipertensi umum dan hipertensi kehamilan dengan bahasa yang mudah dipahami.</p>
                        <a href="{{ route('artikel.non-kehamilan') }}" class="go stretched-link">Baca artikel <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="kp-service">
                        <div class="ic"><i class="bi bi-chat-left-text"></i></div>
                        <h3>Tanya Jawab</h3>
                        <p>Jawaban apoteker atas pertanyaan paling sering seputar obat tekanan darah, diet, dan gaya hidup.</p>
                        <a href="{{ route('tanya-jawab.non-kehamilan') }}" class="go stretched-link">Buka tanya jawab <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="kp-service">
                        <div class="ic"><i class="bi bi-file-earmark-arrow-down"></i></div>
                        <h3>Unduhan Materi</h3>
                        <p>Leaflet, buku saku, dan lembar pantau tekanan darah yang bisa disimpan atau dicetak di rumah.</p>
                        <a href="{{ route('unduhan') }}" class="go stretched-link">Lihat unduhan <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="kp-service is-soon">
                        <span class="kp-badge-soon">Segera Hadir</span>
                        <div class="ic"><i class="bi bi-bell"></i></div>
                        <h3>Pengingat Minum Obat</h3>
                        <p>Pengingat jadwal minum obat otomatis melalui WhatsApp sedang dalam tahap pembaruan layanan.</p>
                        <span class="go">Belum aktif sementara</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Testimoni Swipeable (Semua Testimoni, 0 KB Vendor JS) --}}
    @if ($testimonials->count() > 0)
        <section class="kp-section kp-section-white">
            <div class="container">
                <div class="kp-testi-head">
                    <div>
                        <span class="kp-eyebrow">Cerita Pengguna</span>
                        <h2 class="kp-h2 mb-1">Pengalaman pasien dan keluarga.</h2>
                        <p class="kp-sub mb-0">{{ $testimonials->count() }} cerita nyata peserta Klik Farmasi — geser untuk membaca selengkapnya.</p>
                    </div>
                    @if ($testimonials->count() > 3)
                        <div class="kp-testi-nav d-none d-md-inline-flex">
                            <button type="button" onclick="document.getElementById('kpTestiTrack')?.scrollBy({left: -380, behavior: 'smooth'})" aria-label="Testimoni sebelumnya">
                                <i class="bi bi-arrow-left"></i>
                            </button>
                            <button type="button" onclick="document.getElementById('kpTestiTrack')?.scrollBy({left: 380, behavior: 'smooth'})" aria-label="Testimoni berikutnya">
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    @endif
                </div>

                <div id="kpTestiTrack" class="kp-testi-track">
                    @foreach ($testimonials as $testimonial)
                        <div class="kp-testi-slide">
                            <div class="kp-quote">
                                <blockquote>&ldquo;{{ Str::words(strip_tags($testimonial->quote), 36, '...') }}&rdquo;</blockquote>
                                <div>
                                    <div class="who">{{ $testimonial->name }}</div>
                                    <div class="role">{{ $testimonial->profession ?: 'Peserta Klik Farmasi' }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 7. Artikel Terbaru --}}
    <section class="kp-section">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 kp-head">
                <div>
                    <span class="kp-eyebrow">Edukasi Terbaru</span>
                    <h2 class="kp-h2 mb-0">Artikel dari Tim Farmasi UAA.</h2>
                </div>
                <a href="{{ route('artikel.non-kehamilan') }}" class="kp-link">
                    Semua artikel <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row gy-4">
                @forelse ($articles as $article)
                    @php
                        $detailRoute = $article->article_type === 'kehamilan'
                            ? route('artikel.detail.kehamilan', $article->slug)
                            : route('artikel.detail.non-kehamilan', $article->slug);
                    @endphp
                    <div class="col-lg-4 col-md-6">
                        <a href="{{ $detailRoute }}" class="kp-article">
                            <div class="img">
                                <img src="{{ $article->image ? asset('storage/' . $article->image) : asset('assets/pencegahan.webp') }}"
                                     alt="{{ $article->title }}" width="640" height="400" loading="lazy" decoding="async">
                            </div>
                            <div class="cat">{{ $article->category ?? 'Hipertensi' }}</div>
                            <h3>{{ $article->title }}</h3>
                            <div class="date">{{ $article->created_at->format('d M Y') }}</div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted">Belum ada artikel tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 8. FAQ Ringkas --}}
    <section id="faq" class="kp-section kp-section-white">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4">
                    <span class="kp-eyebrow">Pertanyaan Umum</span>
                    <h2 class="kp-h2">Hal yang sering ditanyakan.</h2>
                    <p class="kp-sub">Masih ada pertanyaan lain seputar program atau akun Anda? Hubungi admin kami melalui WhatsApp.</p>
                    <a href="{{ route('tanya-jawab.non-kehamilan') }}" class="kp-link">
                        Buka semua tanya jawab <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="col-lg-8">
                    <div class="kp-faq">
                        <details open>
                            <summary>
                                <span>Apa itu Kelas Hipertensi di Klik Farmasi?</span>
                                <i class="bi bi-plus-lg"></i>
                            </summary>
                            <p>Program edukasi bertahap selama 6 bulan bersama pendamping keluarga yang berisi poster visual, artikel singkat, tebak mitos/fakta, video edukasi, dan evaluasi bulanan.</p>
                        </details>
                        <details>
                            <summary>
                                <span>Bagaimana cara mendaftar dan mulai mengikuti program?</span>
                                <i class="bi bi-plus-lg"></i>
                            </summary>
                            <p>Klik tombol Masuk di pojok kanan atas, pilih akun Google Anda, lengkapi profil serta Data Awal tekanan darah, lalu Anda langsung bisa mengikuti Kelas Hipertensi dan Cek Bulanan.</p>
                        </details>
                        <details>
                            <summary>
                                <span>Apa manfaat Cek Bulanan dan Rapor 12 Bulan?</span>
                                <i class="bi bi-plus-lg"></i>
                            </summary>
                            <p>Cek Bulanan mencatat perkembangan tekanan darah, obat rutin, konsumsi herbal, serta dugaan efek samping obat (ESO) setiap bulan hingga bulan ke-12. Semua catatan dirangkum otomatis dalam Rapor 12 Bulan siap cetak.</p>
                        </details>
                        <details>
                            <summary>
                                <span>Apakah layanan Klik Farmasi berbayar?</span>
                                <i class="bi bi-plus-lg"></i>
                            </summary>
                            <p>Tidak. Seluruh layanan edukasi, Kelas Hipertensi, Cek Bulanan, Rapor 12 Bulan, dan konsultasi apoteker di Klik Farmasi gratis untuk pasien dan keluarga.</p>
                        </details>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 9. Pita Ajakan Penutup --}}
    <section class="kp-cta">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-lg-7">
                    <h2>Mulai pendampingan hipertensi hari ini.</h2>
                    <p>Masuk dengan akun Google untuk mulai belajar, atau hubungi admin bila butuh bantuan pendaftaran.</p>
                </div>
                <div class="col-lg-5">
                    <div class="kp-cta-actions">
                        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="kp-btn kp-btn-light">
                            Masuk Sekarang
                        </a>
                        <a href="https://wa.me/6287739981693" target="_blank" rel="noopener noreferrer" class="kp-btn kp-btn-ghost-light">
                            <i class="bi bi-whatsapp"></i> WhatsApp Admin
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
