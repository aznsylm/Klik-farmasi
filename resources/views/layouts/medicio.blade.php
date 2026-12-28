<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Klik Farmasi')</title>

    @if (config('services.google_analytics.measurement_id'))
        <!-- Google Analytics 4 (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('services.google_analytics.measurement_id') }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ config('services.google_analytics.measurement_id') }}');
        </script>
    @endif
    <meta name="description" content="@yield('description', 'Kelas edukasi hipertensi 6 bulan, cek bulanan, dan rapor kesehatan 12 bulan bersama apoteker Universitas Alma Ata.')">
    <meta name="keywords" content="@yield('keywords', 'hipertensi, kelas hipertensi, tekanan darah, apoteker, farmasi, puskesmas')">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph & Twitter Card (SEO & Preview WhatsApp/Sosmed) -->
    <meta property="og:site_name" content="Klik Farmasi — Universitas Alma Ata">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="@yield('title', 'Klik Farmasi — Pendampingan Hipertensi Berbasis Keluarga')">
    <meta property="og:description" content="@yield('description', 'Kelas edukasi hipertensi 6 bulan, cek bulanan, dan rapor kesehatan 12 bulan bersama apoteker Universitas Alma Ata.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('assets/hero1-opt.webp') }}">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Structured Data (Organization & WebSite) -->
    @php
        $orgJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'Klik Farmasi — Program Studi S1 Farmasi Universitas Alma Ata',
            'url' => url('/'),
            'logo' => asset('assets/favicon-96.png'),
            'sameAs' => [
                'https://www.instagram.com/klikfarmasi.official/',
                'https://www.tiktok.com/@klikfarmasi.official',
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => '+62-877-3998-1693',
                'contactType' => 'customer support',
                'areaServed' => 'ID',
                'availableLanguage' => 'Indonesian',
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($orgJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <!-- Favicons (Transparan Tanpa Kotak) & PWA -->
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('assets/favicon-96.png') }}" type="image/png" sizes="96x96">
    <link rel="icon" href="{{ asset('assets/favicon-48.png') }}" type="image/png" sizes="48x48">
    <link href="{{ asset('assets/pwa/apple-touch-icon.png') }}" rel="apple-touch-icon" sizes="180x180">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#0B1F3A">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Klik Farmasi">

    <!-- Fonts (Non-Render-Blocking untuk PageSpeed Mobile) -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"></noscript>

    <!-- Vendor CSS Files (Minimal & Non-Render-Blocking) -->
    <link href="{{ asset('medicio/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('medicio/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="{{ asset('medicio/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet"></noscript>

    <!-- Token & Sistem Desain Klik Farmasi (Bebas medicio/css/main.css 42 KB) -->
    <link href="{{ asset('css/kf-theme.css') }}?v={{ filemtime(public_path('css/kf-theme.css')) }}" rel="stylesheet">
    <link href="{{ asset('css/kf-public.css') }}?v={{ filemtime(public_path('css/kf-public.css')) }}" rel="stylesheet">

    <style>
        #kf-pub-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0;
            background-color: var(--pub-emerald);
            z-index: 9999;
            opacity: 0;
            pointer-events: none;
            transition: width 0.35s ease, opacity 0.2s ease;
        }
    </style>

    @stack('head')
</head>

<body class="index-page kf-public">

    <header id="header" class="header sticky-top">
        <div class="kp-topbar d-none d-lg-block">
            <div class="container kp-topbar-inner">
                <div>Program Studi S1 Farmasi &bull; Universitas Alma Ata Yogyakarta</div>
                <div class="d-flex align-items-center">
                    <a href="https://wa.me/6287739981693" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-whatsapp me-1"></i>+62 877-3998-1693
                    </a>
                    <span class="kp-topbar-sep">|</span>
                    <a href="{{ route('portal.nakes.login') }}">Portal Nakes</a>
                </div>
            </div>
        </div>
        <div class="branding d-flex align-items-center">
            <div class="container position-relative d-flex align-items-center justify-content-end">
                <a href="{{ route('beranda') }}" class="logo d-flex align-items-center me-auto" aria-label="Klik Farmasi - Beranda">
                    <img src="{{ asset('assets/logo-navbar.webp') }}" alt="Klik Farmasi" width="197" height="44" decoding="async">
                </a>

                <nav id="navmenu" class="navmenu" aria-label="Menu utama">
                    <ul>
                        <li>
                            <a href="{{ route('beranda') }}"
                                class="{{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a>
                        </li>
                        <li>
                            <a href="{{ route('kelas.preview') }}"
                                class="{{ request()->routeIs('kelas.*') ? 'active' : '' }}">Kelas Hipertensi</a>
                        </li>
                        <li class="dropdown">
                            <a href="#" class="{{ request()->routeIs('artikel.*') ? 'active' : '' }}">
                                <span>Artikel</span> <i class="bi bi-chevron-down toggle-dropdown"></i>
                            </a>
                            <ul>
                                <li><a href="{{ route('artikel.non-kehamilan') }}">Hipertensi Umum</a></li>
                                <li><a href="{{ route('artikel.kehamilan') }}">Hipertensi Kehamilan</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="#" class="{{ request()->routeIs('tanya-jawab.*') || request()->routeIs('unduhan') || request()->routeIs('berita') || request()->routeIs('petunjuk') || request()->routeIs('tim-pengelola') ? 'active' : '' }}">
                                <span>Informasi</span> <i class="bi bi-chevron-down toggle-dropdown"></i>
                            </a>
                            <ul>
                                <li><a href="{{ route('tanya-jawab.non-kehamilan') }}">Tanya Jawab Umum</a></li>
                                <li><a href="{{ route('tanya-jawab.kehamilan') }}">Tanya Jawab Kehamilan</a></li>
                                <li><a href="{{ route('unduhan') }}">Unduhan</a></li>
                                <li><a href="{{ route('berita') }}">Berita</a></li>
                                <li><a href="{{ route('petunjuk') }}">Petunjuk</a></li>
                                <li><a href="{{ route('tim-pengelola') }}">Tim</a></li>
                            </ul>
                        </li>
                        @auth
                            <li class="dropdown">
                                <a href="#">
                                    <span>{{ \Illuminate\Support\Str::words(Auth::user()->name, 1, '') }}</span>
                                    <i class="bi bi-chevron-down toggle-dropdown"></i>
                                </a>
                                <ul>
                                    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                                            @csrf
                                            <button type="submit" class="nav-logout">Keluar</button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @endauth
                    </ul>
                </nav>

                @auth
                    <a class="cta-btn" href="{{ route('dashboard') }}">Dashboard</a>
                @else
                    <a class="cta-btn" href="{{ route('login') }}">Masuk</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="main">
        @yield('content')
    </main>

    <footer id="footer" class="kp-footer">
        <div class="container kp-footer-top">
            <div class="row gy-5">
                <div class="col-lg-4 col-md-12 kp-footer-brand">
                    <a href="{{ route('beranda') }}" aria-label="Klik Farmasi - Beranda">
                        <img src="{{ asset('assets/logo-navbar.webp') }}" alt="Klik Farmasi"
                            width="197" height="44" loading="lazy" decoding="async">
                    </a>
                    <p class="mb-0">Pendampingan hipertensi berbasis keluarga dari Program Studi S1 Farmasi, Universitas Alma Ata, bersama puskesmas mitra.</p>
                    <div class="kp-footer-social">
                        <a href="https://wa.me/6287739981693" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                        <a href="https://www.instagram.com/klikfarmasi.official/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="https://www.tiktok.com/@klikfarmasi.official" target="_blank" rel="noopener noreferrer" aria-label="TikTok" title="TikTok"><i class="bi bi-tiktok"></i></a>
                        <a href="mailto:klikfarmasi.official@gmail.com" aria-label="Email" title="Email"><i class="bi bi-envelope"></i></a>
                    </div>
                    <button type="button" class="kp-footer-pwa-btn" data-kp-pwa-install hidden>
                        <i class="bi bi-phone"></i>
                        <span>Pasang Aplikasi di HP</span>
                    </button>
                </div>

                <div class="col-lg-2 col-6">
                    <h4>Program</h4>
                    <ul>
                        <li><a href="{{ route('kelas.preview') }}">Kelas Hipertensi</a></li>
                        <li><a href="{{ route('login') }}">Cek Bulanan</a></li>
                        <li><a href="{{ route('login') }}">Rapor 12 Bulan</a></li>
                        <li><a href="{{ route('petunjuk') }}">Petunjuk</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-6">
                    <h4>Informasi</h4>
                    <ul>
                        <li><a href="{{ route('artikel.non-kehamilan') }}">Artikel Kesehatan</a></li>
                        <li><a href="{{ route('tanya-jawab.non-kehamilan') }}">Tanya Jawab</a></li>
                        <li><a href="{{ route('unduhan') }}">Unduhan</a></li>
                        <li><a href="{{ route('berita') }}">Berita</a></li>
                        <li><a href="{{ route('tim-pengelola') }}">Tim Pengelola</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-12">
                    <h4>Kontak</h4>
                    <ul>
                        <li>Program Studi S1 Farmasi<br>Universitas Alma Ata</li>
                        <li><a href="https://wa.me/6287739981693" target="_blank" rel="noopener noreferrer">+62 877-3998-1693</a></li>
                        <li><a href="mailto:klikfarmasi.official@gmail.com">klikfarmasi.official@gmail.com</a></li>
                    </ul>
                </div>
            </div>
        </div>

        @php $gaStats = app(\App\Services\GoogleAnalyticsService::class)->getPublicStats(); @endphp
        @if (($gaStats['source'] ?? 'fallback') === 'ga4')
            <div class="kp-footer-stats">
                <div class="container">
                    <div class="row align-items-center gy-3">
                        <div class="col-md-6 text-center text-md-start">
                            <span class="lbl">Statistik Pengunjung (diperbarui harian)</span>
                        </div>
                        <div class="col-md-6">
                            <div class="row text-center text-md-end g-2">
                                <div class="col-4">
                                    <div class="num">{{ number_format($gaStats['total_visits'], 0, ',', '.') }}</div>
                                    <div class="lbl">Total kunjungan</div>
                                </div>
                                <div class="col-4">
                                    <div class="num">{{ number_format($gaStats['monthly_visitors'], 0, ',', '.') }}</div>
                                    <div class="lbl">Pengunjung bulan ini</div>
                                </div>
                                <div class="col-4">
                                    <div class="num">{{ $gaStats['region_count'] }}</div>
                                    <div class="lbl">Wilayah</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="kp-footer-bottom">
            <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-center">
                <div>&copy; {{ max(2027, (int) date('Y')) }} Klik Farmasi &mdash; Program Studi S1 Farmasi, Universitas Alma Ata</div>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('privacy-policy') }}">Kebijakan Privasi</a>
                    <a href="{{ route('terms') }}">Syarat &amp; Ketentuan</a>
                    <a href="{{ route('portal.nakes.login') }}">Portal Nakes</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile Bottom Navigation (Gaya Aplikasi Mobile, Seragam dengan Dashboard) -->
    @php
        $isInfoActive = request()->routeIs('tanya-jawab.*') || request()->routeIs('unduhan') || request()->routeIs('berita') || request()->routeIs('petunjuk') || request()->routeIs('tim-pengelola');
    @endphp
    <nav class="kp-mobile-nav d-xl-none" aria-label="Navigasi Cepat Publik">
        <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
            <i class="bi bi-house-door"></i>
            <span>Beranda</span>
        </a>
        <a href="{{ route('kelas.preview') }}" class="{{ request()->routeIs('kelas.*') ? 'active' : '' }}">
            <i class="bi bi-mortarboard"></i>
            <span>Kelas</span>
        </a>
        <a href="{{ route('artikel.non-kehamilan') }}" class="{{ request()->routeIs('artikel.*') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i>
            <span>Artikel</span>
        </a>
        <button type="button" id="kpInfoSheetBtn" class="{{ $isInfoActive ? 'active' : '' }}" aria-expanded="false" aria-controls="kpInfoSheet">
            <i class="bi bi-grid"></i>
            <span>Informasi</span>
        </button>
    </nav>

    <!-- Bottom Sheet Menu Informasi (Mobile) -->
    <div id="kpInfoBackdrop" class="kp-sheet-backdrop d-xl-none" aria-hidden="true"></div>
    <div id="kpInfoSheet" class="kp-sheet d-xl-none" role="dialog" aria-modal="true" aria-label="Menu Informasi" aria-hidden="true">
        <div class="kp-sheet-header">
            <span>Menu Informasi</span>
            <button type="button" id="kpInfoSheetClose" aria-label="Tutup menu"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="kp-sheet-grid">
            <a href="{{ route('artikel.non-kehamilan') }}" class="{{ request()->routeIs('artikel.non-kehamilan') ? 'active' : '' }}">
                <i class="bi bi-journal-medical"></i><span>Artikel Umum</span>
            </a>
            <a href="{{ route('artikel.kehamilan') }}" class="{{ request()->routeIs('artikel.kehamilan') ? 'active' : '' }}">
                <i class="bi bi-heart-pulse"></i><span>Artikel Kehamilan</span>
            </a>
            <a href="{{ route('tanya-jawab.non-kehamilan') }}" class="{{ request()->routeIs('tanya-jawab.non-kehamilan') ? 'active' : '' }}">
                <i class="bi bi-chat-left-text"></i><span>Tanya Jawab Umum</span>
            </a>
            <a href="{{ route('tanya-jawab.kehamilan') }}" class="{{ request()->routeIs('tanya-jawab.kehamilan') ? 'active' : '' }}">
                <i class="bi bi-chat-dots"></i><span>FAQ Kehamilan</span>
            </a>
            <a href="{{ route('unduhan') }}" class="{{ request()->routeIs('unduhan') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-arrow-down"></i><span>Unduhan</span>
            </a>
            <a href="{{ route('berita') }}" class="{{ request()->routeIs('berita') ? 'active' : '' }}">
                <i class="bi bi-newspaper"></i><span>Berita</span>
            </a>
            <a href="{{ route('petunjuk') }}" class="{{ request()->routeIs('petunjuk') ? 'active' : '' }}">
                <i class="bi bi-book"></i><span>Petunjuk</span>
            </a>
            <a href="{{ route('tim-pengelola') }}" class="{{ request()->routeIs('tim-pengelola') ? 'active' : '' }}">
                <i class="bi bi-people"></i><span>Tim Pengelola</span>
            </a>
        </div>
        <button type="button" class="kp-pwa-sheet-btn" data-kp-pwa-install hidden>
            <i class="bi bi-phone"></i>
            <span>Pasang Aplikasi di Layar Utama</span>
        </button>
        @auth
            <div class="kp-sheet-auth">
                <a href="{{ route('dashboard') }}" class="kp-btn kp-btn-primary w-100 mb-2">Buka Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="kp-btn kp-btn-outline w-100">Keluar</button>
                </form>
            </div>
        @endauth
    </div>

    <!-- Floating Install PWA Bar (Khusus Mobile, otomatis sembunyi jika sudah terpasang) -->
    <div id="kpPwaBar" class="kp-pwa-bar d-xl-none" role="region" aria-label="Pasang aplikasi Klik Farmasi">
        <div class="kp-pwa-bar-icon">
            <img src="{{ asset('assets/favicon-48.png') }}" alt="" width="32" height="32">
        </div>
        <div class="kp-pwa-bar-text">
            <div class="kp-pwa-bar-title">Pasang Aplikasi Klik Farmasi</div>
            <div class="kp-pwa-bar-sub">Akses cepat dari layar utama HP</div>
        </div>
        <button type="button" class="kp-pwa-bar-action" data-kp-pwa-install>Pasang</button>
        <button type="button" id="kpPwaBarClose" class="kp-pwa-bar-close" aria-label="Tutup banner pasang aplikasi">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- Modal Panduan Install PWA (untuk iOS Safari & browser tanpa prompt otomatis) -->
    <div id="kpPwaGuide" class="kp-pwa-guide-backdrop" role="dialog" aria-modal="true" aria-labelledby="kpPwaGuideTitle" aria-hidden="true">
        <div class="kp-pwa-guide-box">
            <h3 id="kpPwaGuideTitle">Pasang Klik Farmasi di HP</h3>
            <p id="kpPwaGuideDesc">Ikuti 2 langkah singkat berikut agar Klik Farmasi muncul di layar utama HP Anda:</p>
            <ol id="kpPwaGuideSteps" class="kp-pwa-guide-steps"></ol>
            <button type="button" id="kpPwaGuideClose" class="kp-btn kp-btn-primary w-100" style="min-height: 44px;">Mengerti</button>
        </div>
    </div>

    <!-- Top Navigation Progress Bar -->
    <div id="kf-pub-progress" aria-hidden="true"></div>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center" aria-label="Kembali ke atas"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files (defer agar tidak menghambat render awal) -->
    <script src="{{ asset('medicio/vendor/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>

    <!-- Main JS File -->
    <script src="{{ asset('medicio/js/main.js') }}?v={{ filemtime(public_path('medicio/js/main.js')) }}" defer></script>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/sw.js', {
                    scope: '/'
                }).catch(function(error) {
                    console.error('Service Worker registration failed:', error);
                });
            });
        }

        (function() {
            const bar = document.getElementById('kf-pub-progress');
            if (!bar) return;
            document.addEventListener('click', function(e) {
                const a = e.target.closest('a[href]');
                if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey) return;
                const href = a.getAttribute('href') || '';
                if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:') || a.target === '_blank' || a.hasAttribute('download') || a.classList.contains('glightbox')) return;
                bar.style.opacity = '1';
                bar.style.width = '72%';
            });
            window.addEventListener('pageshow', function() {
                bar.style.width = '0';
                bar.style.opacity = '0';
            });
        })();

        // Mobile Bottom Sheet Menu Informasi
        (function() {
            const btn = document.getElementById('kpInfoSheetBtn');
            const sheet = document.getElementById('kpInfoSheet');
            const backdrop = document.getElementById('kpInfoBackdrop');
            const closeBtn = document.getElementById('kpInfoSheetClose');
            if (!btn || !sheet || !backdrop) return;

            function setSheet(open) {
                sheet.classList.toggle('is-open', open);
                backdrop.classList.toggle('is-open', open);
                sheet.setAttribute('aria-hidden', open ? 'false' : 'true');
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            btn.addEventListener('click', function() {
                setSheet(!sheet.classList.contains('is-open'));
            });
            backdrop.addEventListener('click', function() { setSheet(false); });
            if (closeBtn) closeBtn.addEventListener('click', function() { setSheet(false); });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') setSheet(false);
            });
        })();

        // Global Live Search (AJAX tanpa perlu tekan Enter) untuk seluruh halaman publik
        (function() {
            const form = document.querySelector('form.kp-search-form');
            const resultsBox = document.querySelector('[data-kp-live-results]');
            if (!form || !resultsBox) return;

            const input = form.querySelector('input[name="search"]');
            if (!input) return;

            // Tambah tombol hapus (x) di dalam kotak input
            const wrap = input.closest('.kp-search-input-wrap');
            let clearBtn = null;
            if (wrap) {
                input.style.paddingRight = '36px';
                clearBtn = document.createElement('button');
                clearBtn.type = 'button';
                clearBtn.className = 'kp-search-clear';
                clearBtn.setAttribute('aria-label', 'Bersihkan pencarian');
                clearBtn.innerHTML = '<i class="bi bi-x-lg"></i>';
                clearBtn.style.display = input.value.trim() ? 'inline-flex' : 'none';
                wrap.appendChild(clearBtn);
            }

            let timer = null;
            let controller = null;

            function runLiveSearch(query) {
                if (controller) controller.abort();
                controller = new AbortController();

                const url = new URL(form.action, window.location.origin);
                if (query) {
                    url.searchParams.set('search', query);
                } else {
                    url.searchParams.delete('search');
                }

                resultsBox.classList.add('kp-live-loading');
                fetch(url.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    signal: controller.signal
                })
                .then(function(res) { return res.text(); })
                .then(function(html) {
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const fresh = doc.querySelector('[data-kp-live-results]');
                    if (fresh) {
                        resultsBox.innerHTML = fresh.innerHTML;
                    }
                    window.history.replaceState({}, '', url.toString());
                })
                .catch(function(err) {
                    if (err.name !== 'AbortError') console.error('Live search error:', err);
                })
                .finally(function() {
                    resultsBox.classList.remove('kp-live-loading');
                });
            }

            input.addEventListener('input', function() {
                const val = input.value.trim();
                if (clearBtn) clearBtn.style.display = val ? 'inline-flex' : 'none';
                clearTimeout(timer);
                timer = setTimeout(function() { runLiveSearch(val); }, 320);
            });

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                clearTimeout(timer);
                runLiveSearch(input.value.trim());
            });

            if (clearBtn) {
                clearBtn.addEventListener('click', function() {
                    input.value = '';
                    clearBtn.style.display = 'none';
                    input.focus();
                    runLiveSearch('');
                });
            }
        })();

        // PWA Install Prompt (Android Chrome/Edge + panduan iOS Safari)
        (function() {
            const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
            if (isStandalone) return;

            const bar = document.getElementById('kpPwaBar');
            const barClose = document.getElementById('kpPwaBarClose');
            const guide = document.getElementById('kpPwaGuide');
            const guideSteps = document.getElementById('kpPwaGuideSteps');
            const guideClose = document.getElementById('kpPwaGuideClose');
            const installBtns = Array.from(document.querySelectorAll('[data-kp-pwa-install]'));
            if (!installBtns.length) return;

            const ua = window.navigator.userAgent || '';
            const isIOS = /iPhone|iPad|iPod/i.test(ua) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
            const isMobile = window.matchMedia('(max-width: 1199px)').matches || /Android|iPhone|iPad|iPod/i.test(ua);
            const DISMISS_KEY = 'kf_pwa_bar_dismissed_at';
            const DISMISS_DAYS = 7;

            let deferredPrompt = null;

            function isBarDismissed() {
                try {
                    const ts = Number(localStorage.getItem(DISMISS_KEY) || 0);
                    return ts > 0 && (Date.now() - ts) < (DISMISS_DAYS * 86400000);
                } catch (e) {
                    return false;
                }
            }

            function revealButtons(showFloatingBar) {
                installBtns.forEach(function(btn) { btn.hidden = false; });
                if (showFloatingBar && bar && !isBarDismissed()) {
                    bar.classList.add('is-visible');
                    document.body.classList.add('has-pwa-bar');
                }
            }

            function hideAllInstallUI() {
                installBtns.forEach(function(btn) { btn.hidden = true; });
                if (bar) bar.classList.remove('is-visible');
                document.body.classList.remove('has-pwa-bar');
            }

            function openGuide() {
                if (!guide || !guideSteps) return;
                if (isIOS) {
                    guideSteps.innerHTML =
                        '<li><span class="step-num">1</span><span>Ketuk ikon <strong>Bagikan (Share)</strong> <i class="bi bi-box-arrow-up"></i> di bagian bawah browser Safari.</span></li>' +
                        '<li><span class="step-num">2</span><span>Gulir ke bawah lalu pilih <strong>Tambahkan ke Layar Utama (Add to Home Screen)</strong>, kemudian ketuk <strong>Tambah</strong>.</span></li>';
                } else {
                    guideSteps.innerHTML =
                        '<li><span class="step-num">1</span><span>Ketuk menu <strong>titik tiga (&vellip;)</strong> di pojok kanan atas browser Anda.</span></li>' +
                        '<li><span class="step-num">2</span><span>Pilih <strong>Tambahkan ke layar utama</strong> atau <strong>Instal aplikasi</strong>.</span></li>';
                }
                guide.classList.add('is-open');
                guide.setAttribute('aria-hidden', 'false');
            }

            function closeGuide() {
                if (!guide) return;
                guide.classList.remove('is-open');
                guide.setAttribute('aria-hidden', 'true');
            }

            // Tampilkan tombol permanen di footer & sheet untuk pengguna mobile (termasuk iOS Safari)
            if (isMobile) {
                revealButtons(isIOS);
            }

            window.addEventListener('beforeinstallprompt', function(e) {
                e.preventDefault();
                deferredPrompt = e;
                revealButtons(true);
            });

            window.addEventListener('appinstalled', function() {
                deferredPrompt = null;
                hideAllInstallUI();
                if (typeof window.gtag === 'function') {
                    window.gtag('event', 'pwa_install_accepted', { event_category: 'engagement' });
                }
            });

            installBtns.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    // Tutup sheet Informasi jika tombol ditekan dari dalam sheet
                    const sheet = document.getElementById('kpInfoSheet');
                    const backdrop = document.getElementById('kpInfoBackdrop');
                    if (sheet && sheet.classList.contains('is-open')) {
                        sheet.classList.remove('is-open');
                        if (backdrop) backdrop.classList.remove('is-open');
                        sheet.setAttribute('aria-hidden', 'true');
                    }

                    if (deferredPrompt) {
                        deferredPrompt.prompt();
                        deferredPrompt.userChoice.then(function(choice) {
                            if (choice && choice.outcome === 'accepted') {
                                hideAllInstallUI();
                            }
                            deferredPrompt = null;
                        }).catch(function() {
                            deferredPrompt = null;
                        });
                    } else {
                        openGuide();
                    }
                });
            });

            if (barClose && bar) {
                barClose.addEventListener('click', function() {
                    bar.classList.remove('is-visible');
                    document.body.classList.remove('has-pwa-bar');
                    try { localStorage.setItem(DISMISS_KEY, String(Date.now())); } catch (e) {}
                });
            }
            if (guideClose) guideClose.addEventListener('click', closeGuide);
            if (guide) {
                guide.addEventListener('click', function(e) {
                    if (e.target === guide) closeGuide();
                });
            }
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeGuide();
            });
        })();

        // Pelacakan Custom Event GA4 untuk CTA penting (hanya halaman publik)
        (function() {
            if (typeof window.gtag !== 'function') return;
            document.addEventListener('click', function(e) {
                const a = e.target.closest('a[href]');
                if (!a) return;
                const href = a.getAttribute('href') || '';
                const label = (a.textContent || '').trim().slice(0, 80);

                if (href.includes('wa.me/6287739981693')) {
                    window.gtag('event', 'click_whatsapp_admin', {
                        event_category: 'engagement',
                        event_label: label || 'WhatsApp Admin',
                        page_path: window.location.pathname
                    });
                } else if (href.includes('/download/') && href.includes('/track')) {
                    window.gtag('event', 'click_download_materi', {
                        event_category: 'engagement',
                        event_label: label || 'Unduh Materi',
                        page_path: window.location.pathname
                    });
                } else if (href.includes('/kelas-hipertensi') || (href.includes('/login') && (a.classList.contains('kp-btn') || a.classList.contains('cta-btn')))) {
                    window.gtag('event', 'click_mulai_kelas', {
                        event_category: 'engagement',
                        event_label: label || 'Mulai Kelas Hipertensi',
                        page_path: window.location.pathname
                    });
                }
            });
        })();
    </script>

    @stack('scripts')

</body>

</html>
