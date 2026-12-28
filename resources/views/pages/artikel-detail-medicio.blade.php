@extends('layouts.medicio')

@section('title', $article->title . ' — Klik Farmasi')
@section('description', Str::limit(strip_tags($article->content), 160))

@push('head')
    @php
        $ogImg = $article->image ? asset('storage/' . $article->image) : asset('assets/hero1-opt.webp');
        $articleJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $article->title,
            'description' => Str::limit(strip_tags($article->content), 160),
            'image' => $ogImg,
            'author' => [
                '@type' => 'Organization',
                'name' => $article->author ?: 'Tim Farmasi Universitas Alma Ata',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Klik Farmasi — Universitas Alma Ata',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('assets/favicon-96.png'),
                ],
            ],
            'datePublished' => ($article->published_at ?? $article->created_at)->toIso8601String(),
            'dateModified' => $article->updated_at->toIso8601String(),
            'mainEntityOfPage' => url()->current(),
        ];
    @endphp
    <meta property="og:image" content="{{ $ogImg }}">
    <meta property="og:type" content="article">
    <script type="application/ld+json">{!! json_encode($articleJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    @php
        $isKehamilan = $article->article_type === 'kehamilan';
        $listRoute = $isKehamilan ? route('artikel.kehamilan') : route('artikel.non-kehamilan');
        $listLabel = $isKehamilan ? 'Artikel Hipertensi Kehamilan' : 'Artikel Hipertensi Umum';
        $detailRouteName = $isKehamilan ? 'artikel.detail.kehamilan' : 'artikel.detail.non-kehamilan';
        $faqRoute = $isKehamilan ? route('tanya-jawab.kehamilan') : route('tanya-jawab.non-kehamilan');
        $pubDate = ($article->published_at ?? $article->created_at)->format('d M Y');
        $readMinutes = max(1, (int) ceil(str_word_count(strip_tags($article->content)) / 200));
    @endphp

    {{-- Header Detail Artikel --}}
    <section class="kp-page-head">
        <div class="container">
            <nav class="kp-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('beranda') }}">Beranda</a>
                <span>/</span>
                <a href="{{ $listRoute }}">{{ $listLabel }}</a>
                <span>/</span>
                <span>{{ Str::limit($article->title, 48) }}</span>
            </nav>

            <span class="kp-eyebrow mb-2">{{ $article->category ?? ($isKehamilan ? 'Hipertensi Kehamilan' : 'Hipertensi Umum') }}</span>
            <h1 style="max-width: 52rem;">{{ $article->title }}</h1>

            <div class="kp-meta-row mt-3">
                <span><i class="bi bi-person me-1"></i>{{ $article->author ?? 'Tim Farmasi UAA' }}</span>
                <span><i class="bi bi-calendar3 me-1"></i>{{ $pubDate }}</span>
                <span><i class="bi bi-clock me-1"></i>Waktu baca {{ $readMinutes }} menit</span>
            </div>
        </div>
    </section>

    {{-- Isi Artikel & Sidebar --}}
    <section class="kp-section" style="padding: 40px 0 72px;">
        <div class="container">
            <div class="row gy-4">
                {{-- Konten Utama --}}
                <div class="col-lg-8">
                    <article class="kp-detail-card">
                        @if ($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}"
                                 alt="{{ $article->title }}"
                                 class="kp-detail-cover"
                                 loading="eager" fetchpriority="high" decoding="async">
                        @endif

                        <div class="kp-prose">
                            {!! \App\Support\HtmlSanitizer::clean($article->content) !!}
                        </div>

                        {{-- Bagikan Artikel --}}
                        <div class="kp-share-bar">
                            <span class="small fw-bold" style="color: var(--pub-navy);">Bagikan artikel ini:</span>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="https://wa.me/?text={{ urlencode($article->title . ' - ' . url()->current()) }}"
                                   target="_blank" rel="noopener noreferrer" class="kp-share-btn is-wa">
                                    <i class="bi bi-whatsapp"></i> WhatsApp
                                </a>
                                <button type="button" id="kpCopyLinkBtn" class="kp-share-btn">
                                    <i class="bi bi-link-45deg"></i> <span>Salin Tautan</span>
                                </button>
                            </div>
                        </div>
                    </article>

                    {{-- Navigasi Artikel Sebelumnya / Selanjutnya --}}
                    @if ($previousArticle || $nextArticle)
                        <div class="kp-prev-next">
                            <div>
                                @if ($previousArticle)
                                    <a href="{{ route($detailRouteName, $previousArticle->slug) }}" class="kp-nav-card">
                                        <div class="lbl"><i class="bi bi-arrow-left me-1"></i>Sebelumnya</div>
                                        <div class="ttl">{{ Str::limit($previousArticle->title, 70) }}</div>
                                    </a>
                                @endif
                            </div>
                            <div>
                                @if ($nextArticle)
                                    <a href="{{ route($detailRouteName, $nextArticle->slug) }}" class="kp-nav-card text-md-end">
                                        <div class="lbl">Selanjutnya<i class="bi bi-arrow-right ms-1"></i></div>
                                        <div class="ttl">{{ Str::limit($nextArticle->title, 70) }}</div>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Sidebar Kanan --}}
                <aside class="col-lg-4">
                    @if ($relatedArticles->count() > 0)
                        <div class="kp-side-card">
                            <h4>Artikel Terkait</h4>
                            @foreach ($relatedArticles->take(5) as $related)
                                <a href="{{ route($detailRouteName, $related->slug) }}" class="kp-related-item">
                                    <div class="ttl">{{ $related->title }}</div>
                                    <div class="dt">{{ ($related->published_at ?? $related->created_at)->format('d M Y') }}</div>
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <div class="kp-side-cta">
                        <h4>Butuh konsultasi apoteker?</h4>
                        <p>Punya pertanyaan mengenai obat tekanan darah atau isi artikel ini? Tim Farmasi Universitas Alma Ata siap membantu.</p>
                        <div class="d-grid gap-2">
                            <a href="https://wa.me/6287739981693?text={{ urlencode('Halo Admin Klik Farmasi, saya ingin berkonsultasi terkait artikel: ' . $article->title) }}"
                               target="_blank" rel="noopener noreferrer" class="kp-btn kp-btn-primary w-100">
                                <i class="bi bi-whatsapp"></i> Chat WhatsApp Admin
                            </a>
                            <a href="{{ $faqRoute }}" class="kp-btn kp-btn-ghost-light w-100">
                                Lihat Tanya Jawab
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function() {
            const btn = document.getElementById('kpCopyLinkBtn');
            if (!btn) return;
            btn.addEventListener('click', function() {
                const label = btn.querySelector('span');
                const url = window.location.href;
                const done = function() {
                    if (label) label.textContent = 'Tautan Disalin';
                    setTimeout(function() { if (label) label.textContent = 'Salin Tautan'; }, 2000);
                };
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(url).then(done);
                } else {
                    const ta = document.createElement('textarea');
                    ta.value = url;
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    ta.remove();
                    done();
                }
            });
        })();
    </script>
@endpush
