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

    <!-- Favicons & PWA -->
    <link href="{{ asset('assets/pwa/icon-192.png') }}" rel="icon" type="image/png" sizes="192x192">
    <link href="{{ asset('assets/pwa/apple-touch-icon.png') }}" rel="apple-touch-icon" sizes="180x180">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#0B1F3A">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Klik Farmasi">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('medicio/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('medicio/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('medicio/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('medicio/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('medicio/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('medicio/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Main CSS File + Token & Sistem Desain Klik Farmasi -->
    <link href="{{ asset('medicio/css/main.css') }}" rel="stylesheet">
    <link href="{{ asset('css/kf-theme.css') }}" rel="stylesheet">
    <link href="{{ asset('css/kf-public.css') }}" rel="stylesheet">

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
        <div class="branding d-flex align-items-center">
            <div class="container position-relative d-flex align-items-center justify-content-end">
                <a href="{{ route('beranda') }}" class="logo d-flex align-items-center me-auto" aria-label="Klik Farmasi - Beranda">
                    <img src="{{ asset('assets/LOGO KLIKFARMASI VEKTOR MIRING.png') }}" alt="Klik Farmasi">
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
                    <i class="mobile-nav-toggle d-xl-none bi bi-list" role="button" aria-label="Buka menu"></i>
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
                        <img src="{{ asset('assets/LOGO KLIKFARMASI VEKTOR MIRING.png') }}" alt="Klik Farmasi"
                            loading="lazy" decoding="async">
                    </a>
                    <p class="mb-0">Pendampingan hipertensi berbasis keluarga dari Program Studi S1 Farmasi, Universitas Alma Ata, bersama puskesmas mitra.</p>
                    <div class="kp-footer-social">
                        <a href="https://wa.me/6287739981693" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                        <a href="https://www.instagram.com/klikfarmasi.official/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="https://www.tiktok.com/@klikfarmasi.official" target="_blank" rel="noopener noreferrer" aria-label="TikTok" title="TikTok"><i class="bi bi-tiktok"></i></a>
                        <a href="mailto:klikfarmasi.official@gmail.com" aria-label="Email" title="Email"><i class="bi bi-envelope"></i></a>
                    </div>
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
                            <span class="lbl">Statistik akses publik (Google Analytics, diperbarui harian)</span>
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
                <div>&copy; {{ date('Y') }} Klik Farmasi &mdash; Program Studi S1 Farmasi, Universitas Alma Ata</div>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('privacy-policy') }}">Kebijakan Privasi</a>
                    <a href="{{ route('terms') }}">Syarat &amp; Ketentuan</a>
                    <a href="{{ route('portal.nakes.login') }}">Portal Nakes</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Top Navigation Progress Bar -->
    <div id="kf-pub-progress" aria-hidden="true"></div>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center" aria-label="Kembali ke atas"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="{{ asset('medicio/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('medicio/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('medicio/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('medicio/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('medicio/vendor/swiper/swiper-bundle.min.js') }}"></script>

    <!-- Main JS File -->
    <script src="{{ asset('medicio/js/main.js') }}"></script>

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
    </script>

    @stack('scripts')

</body>

</html>
