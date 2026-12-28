@extends('layouts.medicio')

@section('title', 'Unduhan Materi — Klik Farmasi')
@section('description', 'Unduh gratis leaflet, buku saku, poster edukasi, dan lembar pemantauan tekanan darah dari Tim Farmasi Universitas Alma Ata.')

@section('content')
    @php $search = trim((string) request('search', '')); @endphp

    <section class="kp-page-head">
        <div class="container">
            <nav class="kp-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('beranda') }}">Beranda</a>
                <span>/</span>
                <span>Unduhan Materi</span>
            </nav>

            <h1>Unduhan Materi Kesehatan</h1>
            <p>Leaflet, buku saku, dan panduan pengendalian hipertensi gratis dari Tim Farmasi Universitas Alma Ata yang dapat disimpan atau dicetak di rumah.</p>

            <div class="kp-filter-bar">
                <div class="small text-muted fw-semibold">
                    Total {{ $downloads->total() }} materi tersedia
                </div>
                <form method="GET" action="{{ route('unduhan') }}" class="kp-search-form">
                    <div class="kp-search-input-wrap">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Ketik untuk mencari materi unduhan..." autocomplete="off">
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section class="kp-section" style="padding: 44px 0 72px;" data-kp-live-results>
        <div class="container">
            <div class="row gy-4">
                @forelse ($downloads as $download)
                    <div class="col-lg-4 col-md-6">
                        <article class="kp-article-card">
                            @if ($download->image)
                                <div class="thumb" style="cursor: zoom-in;" onclick="openKpLightbox('{{ asset('storage/' . $download->image) }}', @js($download->title))">
                                    <img src="{{ asset('storage/' . $download->image) }}"
                                         alt="{{ $download->title }}" loading="lazy" decoding="async">
                                </div>
                            @endif
                            <div class="body">
                                <div class="cat">Materi Edukasi</div>
                                <h3 style="color: var(--pub-navy);">{{ $download->title }}</h3>
                                <p class="excerpt">{{ Str::words(strip_tags($download->description), 24, '...') }}</p>
                                <div class="pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                                    <a href="{{ route('download.track', $download->id) }}"
                                       target="_blank" rel="noopener noreferrer"
                                       class="kp-btn kp-btn-primary w-100" style="min-height: 44px;">
                                        <i class="bi bi-download"></i> Unduh Materi
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5 bg-white border rounded-3">
                            <p class="fw-bold mb-1" style="color: var(--pub-navy);">
                                {{ $search !== '' ? 'Materi tidak ditemukan' : 'Belum ada materi unduhan' }}
                            </p>
                            <p class="text-muted small mb-3">
                                {{ $search !== '' ? 'Coba kata kunci lain atau lihat seluruh materi tersedia.' : 'Materi edukasi terbaru akan segera ditambahkan.' }}
                            </p>
                            @if ($search !== '')
                                <a href="{{ route('unduhan') }}" class="kp-btn kp-btn-outline" style="min-height: 40px;">Tampilkan Semua</a>
                            @endif
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($downloads->hasPages())
                <div class="kp-pagination d-flex justify-content-center mt-5">
                    {{ $downloads->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </section>

    {{-- Lightbox Preview Gambar --}}
    <div id="kpLightbox" class="kp-lightbox" role="dialog" aria-modal="true" aria-hidden="true">
        <button type="button" class="kp-lightbox-close" onclick="closeKpLightbox()" aria-label="Tutup">&times;</button>
        <img id="kpLightboxImg" src="" alt="">
    </div>
@endsection

@push('scripts')
    <script>
        function openKpLightbox(src, alt) {
            const box = document.getElementById('kpLightbox');
            const img = document.getElementById('kpLightboxImg');
            if (!box || !img) return;
            img.src = src;
            img.alt = alt || 'Preview materi';
            box.classList.add('is-open');
            box.setAttribute('aria-hidden', 'false');
        }
        function closeKpLightbox() {
            const box = document.getElementById('kpLightbox');
            if (!box) return;
            box.classList.remove('is-open');
            box.setAttribute('aria-hidden', 'true');
        }
        document.getElementById('kpLightbox')?.addEventListener('click', function(e) {
            if (e.target === this) closeKpLightbox();
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeKpLightbox();
        });
    </script>
@endpush
