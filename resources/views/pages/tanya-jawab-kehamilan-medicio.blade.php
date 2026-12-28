@extends('layouts.medicio')

@section('title', 'Tanya Jawab Hipertensi Kehamilan — Klik Farmasi')
@section('description', 'Jawaban terpercaya dari apoteker Universitas Alma Ata mengenai tekanan darah tinggi selama kehamilan, preeklamsia, dan keamanan obat ibu hamil.')

@if ($faqs->count() > 0)
    @php
        $faqEntities = [];
        foreach ($faqs as $faqItem) {
            $faqEntities[] = [
                '@type' => 'Question',
                'name' => trim(strip_tags((string) $faqItem->question)),
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => trim(preg_replace('/\s+/', ' ', strip_tags((string) $faqItem->answer))),
                ],
            ];
        }
        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqEntities,
        ];
    @endphp
    @push('head')
        <script type="application/ld+json">@json($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
    @endpush
@endif

@section('content')
    @php $search = trim((string) request('search', '')); @endphp

    <section class="kp-page-head">
        <div class="container">
            <nav class="kp-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('beranda') }}">Beranda</a>
                <span>/</span>
                <span>Tanya Jawab Hipertensi Kehamilan</span>
            </nav>

            <h1>Tanya Jawab Hipertensi Kehamilan</h1>
            <p>Jawaban apoteker atas pertanyaan yang sering diajukan ibu hamil dan keluarga terkait hipertensi kehamilan, suplemen, serta pencegahan preeklamsia.</p>

            <div class="kp-filter-bar">
                <div class="kp-tab-group" role="tablist" aria-label="Kategori tanya jawab">
                    <a href="{{ route('tanya-jawab.non-kehamilan') }}">Hipertensi Umum</a>
                    <a href="{{ route('tanya-jawab.kehamilan') }}" class="active">Hipertensi Kehamilan</a>
                </div>

                <form method="GET" action="{{ route('tanya-jawab.kehamilan') }}" class="kp-search-form">
                    <div class="kp-search-input-wrap">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Ketik untuk mencari pertanyaan kehamilan..." autocomplete="off">
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section class="kp-section" style="padding: 44px 0 72px;">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-8" data-kp-live-results>
                    @if ($search !== '')
                        <div class="mb-3 small text-muted">
                            Menampilkan hasil untuk <strong class="text-dark">&ldquo;{{ $search }}&rdquo;</strong> ({{ $faqs->total() }} pertanyaan)
                        </div>
                    @endif

                    @if ($faqs->count() > 0)
                        <div class="bg-white border rounded-3 px-4 py-2" style="border-color: var(--pub-line) !important;">
                            <div class="kp-faq">
                                @foreach ($faqs as $faq)
                                    <details {{ $loop->first && $faqs->currentPage() === 1 ? 'open' : '' }}>
                                        <summary>
                                            <span>{{ $faq->question }}</span>
                                            <i class="bi bi-plus-lg"></i>
                                        </summary>
                                        <div class="kp-prose pb-3" style="font-size: 0.96rem; line-height: 1.75;">
                                            {!! \App\Support\HtmlSanitizer::clean($faq->answer) !!}
                                        </div>
                                    </details>
                                @endforeach
                            </div>
                        </div>

                        @if ($faqs->hasPages())
                            <div class="kp-pagination d-flex justify-content-center mt-4">
                                {{ $faqs->onEachSide(1)->links('pagination::bootstrap-5') }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5 bg-white border rounded-3">
                            <p class="fw-bold mb-1" style="color: var(--pub-navy);">
                                {{ $search !== '' ? 'Pertanyaan tidak ditemukan' : 'Belum ada data tanya jawab kehamilan' }}
                            </p>
                            <p class="text-muted small mb-3">
                                {{ $search !== '' ? 'Coba kata kunci lain atau tanyakan langsung kepada apoteker kami.' : 'Daftar tanya jawab akan segera diperbarui.' }}
                            </p>
                            @if ($search !== '')
                                <a href="{{ route('tanya-jawab.kehamilan') }}" class="kp-btn kp-btn-outline" style="min-height: 40px;">Tampilkan Semua</a>
                            @endif
                        </div>
                    @endif
                </div>

                <aside class="col-lg-4">
                    <div class="kp-side-cta">
                        <h4>Butuh konsultasi ibu hamil?</h4>
                        <p>Hubungi tim farmasi Universitas Alma Ata melalui WhatsApp resmi untuk informasi suplemen dan pemantauan tekanan darah kehamilan.</p>
                        <div class="d-grid gap-2">
                            <a href="https://wa.me/6287739981693?text={{ urlencode('Halo Admin Klik Farmasi, saya ingin berkonsultasi mengenai hipertensi pada kehamilan.') }}"
                               target="_blank" rel="noopener noreferrer" class="kp-btn kp-btn-primary w-100">
                                <i class="bi bi-whatsapp"></i> Chat WhatsApp Admin
                            </a>
                            <a href="{{ route('artikel.kehamilan') }}" class="kp-btn kp-btn-ghost-light w-100">
                                Baca Artikel Kehamilan
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
