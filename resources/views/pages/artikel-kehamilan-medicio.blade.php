@extends('layouts.medicio')

@section('title', 'Artikel Hipertensi Kehamilan — Klik Farmasi')
@section('description', 'Informasi terpercaya mengenai pencegahan dan pengelolaan hipertensi selama kehamilan serta preeklamsia dari tim farmasi Universitas Alma Ata.')

@section('content')
    @php $search = trim((string) request('search', '')); @endphp

    {{-- Header Halaman & Filter --}}
    <section class="kp-page-head">
        <div class="container">
            <nav class="kp-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('beranda') }}">Beranda</a>
                <span>/</span>
                <span>Artikel Hipertensi Kehamilan</span>
            </nav>

            <h1>Artikel Hipertensi Kehamilan</h1>
            <p>Informasi terpercaya seputar pemantauan tekanan darah ibu hamil, keamanan suplemen &amp; obat, serta pencegahan preeklamsia dari Tim Farmasi Universitas Alma Ata.</p>

            <div class="kp-filter-bar">
                <div class="kp-tab-group" role="tablist" aria-label="Kategori artikel">
                    <a href="{{ route('artikel.non-kehamilan') }}">Hipertensi Umum</a>
                    <a href="{{ route('artikel.kehamilan') }}" class="active">Hipertensi Kehamilan</a>
                </div>

                <form method="GET" action="{{ route('artikel.kehamilan') }}" class="kp-search-form">
                    <div class="kp-search-input-wrap">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Ketik untuk mencari artikel kehamilan..." autocomplete="off">
                    </div>
                </form>
            </div>
        </div>
    </section>

    {{-- Konten Artikel --}}
    <section class="kp-section" style="padding: 44px 0 72px;" data-kp-live-results>
        <div class="container">
            @if ($search !== '')
                <div class="mb-4 small text-muted">
                    Menampilkan hasil pencarian untuk <strong class="text-dark">&ldquo;{{ $search }}&rdquo;</strong>
                    ({{ $otherArticles->total() }} artikel ditemukan)
                </div>
            @endif

            {{-- Artikel Utama (Featured) saat tidak mencari --}}
            @if ($latestArticle)
                <article class="kp-featured mb-5">
                    <div class="row g-0">
                        <div class="col-lg-6">
                            <div class="kp-featured-img">
                                <img src="{{ $latestArticle->image ? asset('storage/' . $latestArticle->image) : asset('assets/pencegahan.webp') }}"
                                     alt="{{ $latestArticle->title }}"
                                     loading="eager" fetchpriority="high" decoding="async">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="kp-featured-body">
                                <span class="kp-eyebrow mb-2">{{ $latestArticle->category ?? 'Hipertensi Kehamilan' }}</span>
                                <h2>
                                    <a href="{{ route('artikel.detail.kehamilan', $latestArticle->slug) }}">
                                        {{ $latestArticle->title }}
                                    </a>
                                </h2>
                                <p class="kp-featured-excerpt">
                                    {{ Str::words(strip_tags($latestArticle->content), 30, '...') }}
                                </p>
                                <div class="kp-meta-row mb-4">
                                    <span><i class="bi bi-person me-1"></i>{{ $latestArticle->author ?? 'Tim Farmasi UAA' }}</span>
                                    <span><i class="bi bi-calendar3 me-1"></i>{{ ($latestArticle->published_at ?? $latestArticle->created_at)->format('d M Y') }}</span>
                                </div>
                                <div>
                                    <a href="{{ route('artikel.detail.kehamilan', $latestArticle->slug) }}" class="kp-link">
                                        Baca selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            @endif

            {{-- Grid Artikel --}}
            <div class="row gy-4">
                @forelse ($otherArticles as $article)
                    <div class="col-lg-4 col-md-6">
                        <article class="kp-article-card">
                            <a href="{{ route('artikel.detail.kehamilan', $article->slug) }}" class="thumb">
                                <img src="{{ $article->image ? asset('storage/' . $article->image) : asset('assets/pencegahan.webp') }}"
                                     alt="{{ $article->title }}" loading="lazy" decoding="async">
                            </a>
                            <div class="body">
                                <div class="cat">{{ $article->category ?? 'Hipertensi Kehamilan' }}</div>
                                <h3>
                                    <a href="{{ route('artikel.detail.kehamilan', $article->slug) }}">
                                        {{ $article->title }}
                                    </a>
                                </h3>
                                <p class="excerpt">{{ Str::words(strip_tags($article->content), 20, '...') }}</p>
                                <div class="kp-meta-row pt-3 border-top justify-content-between">
                                    <span>{{ ($article->published_at ?? $article->created_at)->format('d M Y') }}</span>
                                    <a href="{{ route('artikel.detail.kehamilan', $article->slug) }}" class="kp-link small">
                                        Baca <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5 bg-white border rounded-3">
                            <p class="fw-bold mb-1" style="color: var(--pub-navy);">
                                {{ $search !== '' ? 'Artikel tidak ditemukan' : 'Belum ada artikel lainnya' }}
                            </p>
                            <p class="text-muted small mb-3">
                                {{ $search !== '' ? 'Coba gunakan kata kunci lain atau lihat seluruh artikel kehamilan.' : 'Artikel edukasi kehamilan terbaru akan segera ditambahkan.' }}
                            </p>
                            @if ($search !== '')
                                <a href="{{ route('artikel.kehamilan') }}" class="kp-btn kp-btn-outline" style="min-height: 40px;">Tampilkan Semua Artikel</a>
                            @endif
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($otherArticles->hasPages())
                <div class="kp-pagination d-flex justify-content-center mt-5">
                    {{ $otherArticles->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </section>
@endsection
