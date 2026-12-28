@extends('layouts.medicio')

@section('title', 'Berita Kesehatan — Klik Farmasi')
@section('description', 'Kumpulan berita kesehatan terpercaya seputar hipertensi, farmasi klinis, dan program kesehatan masyarakat dari sumber resmi.')

@section('content')
    @php $search = trim((string) request('search', '')); @endphp

    <section class="kp-page-head">
        <div class="container">
            <nav class="kp-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('beranda') }}">Beranda</a>
                <span>/</span>
                <span>Berita Kesehatan</span>
            </nav>

            <h1>Berita Kesehatan</h1>
            <p>Kurasi berita terbaru seputar hipertensi, kebijakan kesehatan, dan edukasi farmasi dari berbagai media dan institusi tepercaya.</p>

            <div class="kp-filter-bar">
                <div class="small text-muted fw-semibold">
                    Menampilkan {{ $news->total() }} berita terkurasi
                </div>
                <form method="GET" action="{{ route('berita') }}" class="kp-search-form">
                    <div class="kp-search-input-wrap">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Ketik untuk mencari berita atau sumber..." autocomplete="off">
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section class="kp-section" style="padding: 44px 0 72px;" data-kp-live-results>
        <div class="container">
            <div class="row gy-4">
                @forelse ($news as $item)
                    @php
                        $thumbSrc = $item->thumbnailSrc();
                        $dateStr = ($item->published_at ?? $item->created_at)->format('d M Y');
                    @endphp
                    <div class="col-lg-4 col-md-6">
                        <article class="kp-article-card">
                            <a href="{{ $item->link }}" target="_blank" rel="noopener noreferrer" class="thumb">
                                <img src="{{ $thumbSrc }}"
                                     alt="{{ $item->title }}"
                                     loading="lazy" decoding="async" referrerpolicy="no-referrer"
                                     onerror="this.onerror=null;this.src='{{ asset('assets/pencegahan.webp') }}';">
                            </a>
                            <div class="body">
                                <div class="cat">{{ $item->source ?: 'Berita Kesehatan' }}</div>
                                <h3>
                                    <a href="{{ $item->link }}" target="_blank" rel="noopener noreferrer">
                                        {{ $item->title }}
                                    </a>
                                </h3>
                                @if (!empty($item->excerpt))
                                    <p class="excerpt">{{ Str::words(strip_tags($item->excerpt), 20, '...') }}</p>
                                @else
                                    <div class="flex-grow-1"></div>
                                @endif
                                <div class="kp-meta-row pt-3 border-top justify-content-between">
                                    <span><i class="bi bi-calendar3 me-1"></i>{{ $dateStr }}</span>
                                    <a href="{{ $item->link }}" target="_blank" rel="noopener noreferrer" class="kp-link small">
                                        Baca sumber <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5 bg-white border rounded-3">
                            <p class="fw-bold mb-1" style="color: var(--pub-navy);">
                                {{ $search !== '' ? 'Berita tidak ditemukan' : 'Belum ada berita tersedia' }}
                            </p>
                            <p class="text-muted small mb-3">
                                {{ $search !== '' ? 'Coba kata kunci lain atau tampilkan seluruh berita.' : 'Berita kesehatan terbaru akan segera ditambahkan.' }}
                            </p>
                            @if ($search !== '')
                                <a href="{{ route('berita') }}" class="kp-btn kp-btn-outline" style="min-height: 40px;">Tampilkan Semua</a>
                            @endif
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($news->hasPages())
                <div class="kp-pagination d-flex justify-content-center mt-5">
                    {{ $news->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </section>

    <section class="kp-cta">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-lg-8">
                    <h2>Ingin pendampingan hipertensi lebih terarah?</h2>
                    <p>Ikuti Kelas Hipertensi 6 bulan dan Cek Bulanan 12 bulan secara gratis bersama keluarga.</p>
                </div>
                <div class="col-lg-4">
                    <div class="kp-cta-actions">
                        <a href="{{ route('kelas.preview') }}" class="kp-btn kp-btn-light">Lihat Kelas Hipertensi</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
