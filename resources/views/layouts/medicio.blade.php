<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Klik Farmasi - Medicio Template')</title>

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
    <meta name="description" content="@yield('description', 'Platform kesehatan digital untuk manajemen hipertensi')">
    <meta name="keywords" content="@yield('keywords', 'hipertensi, pengingat obat, kesehatan, farmasi')">

    <!-- Favicons & PWA -->
    <link href="{{ asset('assets/pwa/icon-192.png') }}" rel="icon" type="image/png" sizes="192x192">
    <link href="{{ asset('assets/pwa/apple-touch-icon.png') }}" rel="apple-touch-icon" sizes="180x180">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#0F766E">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Klik Farmasi">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('medicio/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('medicio/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('medicio/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('medicio/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('medicio/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('medicio/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{ asset('medicio/css/main.css') }}" rel="stylesheet">
    <link href="{{ asset('css/kf-theme.css') }}" rel="stylesheet">

    <!-- Klik Farmasi Custom Colors -->
    <style>
        #kf-pub-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0;
            background-color: var(--kf-primary);
            z-index: 9999;
            opacity: 0;
            pointer-events: none;
            transition: width 0.35s ease, opacity 0.2s ease;
        }

        /* Header styling */
        .header .topbar {
            background-color: var(--kf-accent);
            color: #ffffff;
        }

        /* Mobile responsive untuk topbar phone */
        @media (max-width: 768px) {
            .topbar .d-flex span {
                font-size: 0.75rem;
            }
        }

        /* Topbar dropdown styling */
        .header .topbar .dropdown-toggle::after {
            color: #ffffff;
        }

        .header .topbar .dropdown-menu {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .header .topbar .dropdown-item {
            color: #2c3e50;
            padding: 8px 16px;
        }

        .header .topbar .dropdown-item:hover {
            background-color: #f8f9fa;
            color: var(--kf-primary);
        }

        .header .branding {
            background-color: var(--kf-primary);
            color: #ffffff;
        }

        .header .branding .navmenu a {
            color: #ffffff;
        }

        .header .branding .navmenu a:hover {
            color: #e3f2fd;
        }

        .header .branding .cta-btn {
            background-color: var(--kf-accent);
            color: #ffffff;
            border-color: var(--kf-accent);
        }

        .header .branding .cta-btn:hover {
            background-color: var(--kf-accent-dark);
            border-color: var(--kf-accent-dark);
        }

        /* Footer styling */
        #footer {
            background-color: var(--kf-primary);
            color: #ffffff;
        }

        #footer .footer-top {
            background-color: var(--kf-primary);
        }

        #footer h4,
        #footer .sitename {
            color: #ffffff;
        }

        #footer a {
            color: #ffffff;
        }

        #footer a:hover {
            color: #e3f2fd;
        }

        /* Primary buttons */
        .btn-primary,
        .cta-btn,
        .btn-get-started {
            background-color: var(--kf-primary);
            border-color: var(--kf-primary);
            color: #ffffff;
        }

        .btn-primary:hover,
        .cta-btn:hover,
        .btn-get-started:hover {
            background-color: var(--kf-primary-dark);
            border-color: var(--kf-primary-dark);
        }

        /* Section titles */
        .section-title h2 {
            color: var(--kf-primary);
        }

        /* Service items accent */
        .service-item .icon i {
            color: var(--kf-primary);
        }

        /* Navigation active state */
        .navmenu a.active {
            color: var(--kf-primary);
        }

        /* Desktop submenu styling - override white text */
        .navmenu .dropdown ul a {
            color: #2c3e50 !important;
        }

        .navmenu .dropdown ul a:hover,
        .navmenu .dropdown ul .active:hover,
        .navmenu .dropdown ul li:hover>a {
            color: var(--kf-primary) !important;
        }

        /* Custom styling for logout button in dropdown */
        .navmenu .dropdown ul .dropdown-item {
            width: 100%;
            color: #2c3e50 !important;
            text-align: left;
            transition: color 0.3s ease;
            border: none;
            background: transparent;
            padding: 10px 20px;
            cursor: pointer;
        }

        .navmenu .dropdown ul .dropdown-item:hover {
            color: var(--kf-primary) !important;
            background-color: transparent;
        }

        /* Profile dropdown styling */
        .navmenu .dropdown ul a i {
            width: 20px;
        }

        /* Mobile navigation styling */
        @media (max-width: 1199px) {
            .navmenu {
                background-color: #ffffff;
            }

            .navmenu a {
                color: #2c3e50 !important;
            }

            .navmenu a:hover {
                color: var(--kf-primary) !important;
            }

            .navmenu .dropdown ul {
                background-color: #ffffff;
            }

            .navmenu .dropdown ul a {
                color: #2c3e50 !important;
            }

            /* Hide desktop CTA button on mobile */
            .cta-btn {
                display: none;
            }

            /* Style mobile CTA button */
            .mobile-cta {
                margin-top: 10px;
                padding-top: 10px;
                border-top: 1px solid #e9ecef;
            }

            .cta-btn-mobile {
                background-color: var(--kf-accent);
                color: #ffffff;
                padding: 10px 20px;
                border-radius: 25px;
                text-decoration: none;
                font-weight: 600;
                display: block;
                text-align: center;
                margin: 10px 0;
            }

            .cta-btn-mobile:hover {
                background-color: var(--kf-accent-dark);
                color: #ffffff;
            }
        }
    </style>

    @stack('head')
</head>

<body class="index-page">

    <header id="header" class="header sticky-top">

        <div class="topbar d-flex align-items-center">
            <div class="container d-flex justify-content-center justify-content-md-between">
                <div class="d-none d-md-flex align-items-center">
                    <i class="bi bi-clock me-1"></i> Konsultasi Tenaga Kesehatan 24 Jam
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span><i class="bi bi-phone me-1"></i> Hubungi kami: +62 877-3998-1693</span>

                    @auth
                        <!-- Menu profil untuk user yang sudah login -->
                        <div class="dropdown">
                            <a href="#" class="text-white text-decoration-none dropdown-toggle"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <!-- Menu login untuk user yang belum login -->
                        <a href="{{ route('login') }}" class="text-white text-decoration-none">Login</a>
                    @endauth
                </div>
            </div>
        </div><!-- End Top Bar -->

        <div class="branding d-flex align-items-center">

            <div class="container position-relative d-flex align-items-center justify-content-end">
                <a href="{{ route('beranda') }}" class="logo d-flex align-items-center me-auto">
                    <img src="{{ asset('assets/LOGO KLIKFARMASI VEKTOR MIRING.png') }}" alt="Klik Farmasi"
                        style="height: 50px;">
                </a>

                <nav id="navmenu" class="navmenu">
                    <ul>
                        <li>
                            <a href="{{ route('beranda') }}"
                                class="{{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a>
                        </li>
                        <li class="dropdown">
                            <a href="#" class="{{ request()->routeIs('artikel.*') ? 'active' : '' }}">
                                <span>Artikel</span> <i class="bi bi-chevron-down toggle-dropdown"></i>
                            </a>
                            <ul>
                                <li><a href="{{ route('artikel.non-kehamilan') }}">Hipertensi Non-Kehamilan</a></li>
                                <li><a href="{{ route('artikel.kehamilan') }}">Hipertensi Kehamilan</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="#" class="{{ request()->routeIs('tanya-jawab.*') || request()->routeIs('unduhan') || request()->routeIs('berita') || request()->routeIs('petunjuk') || request()->routeIs('tim-pengelola') ? 'active' : '' }}">
                                <span>Informasi</span> <i class="bi bi-chevron-down toggle-dropdown"></i>
                            </a>
                            <ul>
                                <li><a href="{{ route('tanya-jawab.non-kehamilan') }}">Tanya Jawab Non-Kehamilan</a></li>
                                <li><a href="{{ route('tanya-jawab.kehamilan') }}">Tanya Jawab Kehamilan</a></li>
                                <li><a href="{{ route('unduhan') }}">Unduhan</a></li>
                                <li><a href="{{ route('berita') }}">Berita</a></li>
                                <li><a href="{{ route('petunjuk') }}">Petunjuk</a></li>
                                <li><a href="{{ route('tim-pengelola') }}">Tim</a></li>
                            </ul>
                        </li>
                        <li>
                            <a href="{{ route('kelas.preview') }}"
                                class="{{ request()->routeIs('kelas.*') || request()->routeIs('pasien.kelas.*') ? 'active' : '' }}">
                                Kelas Hipertensi
                            </a>
                        </li>

                        {{-- Menu Buat Pengingat sementara dinonaktifkan --}}
                        <li class="mobile-cta d-xl-none">
                            @auth
                                <a href="{{ route('dashboard') }}" class="cta-btn-mobile">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="cta-btn-mobile">Masuk</a>
                            @endauth
                        </li>
                    </ul>
                    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
                </nav>

                @auth
                    <a class="cta-btn" href="{{ route('dashboard') }}">Dashboard</a>
                @else
                    {{-- CTA Buat Pengingat sementara dinonaktifkan, diarahkan ke Masuk --}}
                    <a class="cta-btn" href="{{ route('login') }}">Masuk</a>
                @endauth

            </div>

        </div>

    </header>

    <main class="main">
        @yield('content')
    </main>

    <footer id="footer" class="footer light-background">

        <div class="container footer-top">
            <div class="row gy-3">
                <div class="col-lg-4 col-md-6 footer-about">
                    <a href="{{ route('beranda') }}" class="logo d-flex align-items-center">
                        <img src="{{ asset('assets/LOGO KLIKFARMASI VEKTOR MIRING.png') }}" alt="Klik Farmasi"
                            loading="lazy" decoding="async" style="height: 45px;">
                    </a>
                    <div class="footer-contact pt-2">
                        <p class="mb-1">Program Studi Farmasi</p>
                        <p class="mb-2">Universitas Alma Ata</p>
                        <p class="mb-1"><strong>WhatsApp Admin:</strong> <span>+62 877-3998-1693</span></p>
                        <p class="mb-2"><strong>Email:</strong> <span>klikfarmasi.official@gmail.com</span></p>
                    </div>
                    <div class="social-links d-flex mt-2">
                        <a href="https://wa.me/6287739981693" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                        <a href="https://www.instagram.com/klikfarmasi.official/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="https://www.tiktok.com/@klikfarmasi.official" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                        <a href="mailto:klikfarmasi.official@gmail.com" aria-label="Email"><i class="bi bi-envelope"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Menu Utama</h4>
                    <ul>
                        <li><a href="{{ route('beranda') }}">Beranda</a></li>
                        <li><a href="{{ route('kelas.preview') }}">Kelas Hipertensi</a></li>
                        <li><a href="{{ route('berita') }}">Berita</a></li>
                        <li><a href="{{ route('petunjuk') }}">Petunjuk</a></li>
                        <li><a href="{{ route('unduhan') }}">Unduhan</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Konten</h4>
                    <ul>
                        <li><a href="{{ route('artikel.non-kehamilan') }}">Hipertensi Non-Kehamilan</a></li>
                        <li><a href="{{ route('artikel.kehamilan') }}">Hipertensi Kehamilan</a></li>
                        <li><a href="{{ route('tanya-jawab.non-kehamilan') }}">FAQ Non-Kehamilan</a></li>
                        <li><a href="{{ route('tanya-jawab.kehamilan') }}">FAQ Kehamilan</a></li>
                        <li><a href="{{ route('tim-pengelola') }}">Tim Pengelola</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-12 footer-newsletter">
                    <h4>Tentang Klik Farmasi</h4>
                    <p>Platform digital manajemen hipertensi yang dikelola oleh tim farmasi
                        Universitas Alma Ata bersama berbagai Puskesmas mitra untuk mendampingi pasien dan keluarga.</p>
                    <div class="mt-3">
                        <h6 class="mb-2" style="color: #fff">Fitur Utama:</h6>
                        <ul class="list-unstyled small">
                            <li><i class="bi bi-check-circle text-white me-2"></i>Kelas Hipertensi (Bulan 1â€“6)</li>
                            <li><i class="bi bi-check-circle text-white me-2"></i>Cek Bulanan &amp; Rapor 12 Bulan</li>
                            <li><i class="bi bi-check-circle text-white me-2"></i>Pemantauan Keluhan Obat (ESO)</li>
                            <li><i class="bi bi-check-circle text-white me-2"></i>Konsultasi Apoteker</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>

        <!-- Strip Statistik Akses Publik (Terintegrasi Google Analytics 4 Data API + Cache Harian) -->
        @php $gaStats = app(\App\Services\GoogleAnalyticsService::class)->getPublicStats(); @endphp
        <div style="background-color: var(--kf-primary-dark); border-top: 1px solid rgba(255,255,255,0.14);">
            <div class="container py-3">
                <div class="row align-items-center gy-3">
                    <div class="col-md-6 text-center text-md-start">
                        <div class="fw-bold small text-white">
                            <i class="bi bi-bar-chart-line-fill me-1" style="color: #34d399;"></i>
                            Statistik Akses Publik Klik-Farmasi
                        </div>
                        <div style="font-size: 0.78rem; color: rgba(255,255,255,0.75);">
                            Terintegrasi Google Analytics 4 (di-cache harian) untuk pelaporan program edukasi &amp; pendampingan hipertensi
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row text-center text-md-end g-2">
                            <div class="col-4">
                                <div class="fw-bold fs-6 text-white">{{ number_format($gaStats['total_visits'], 0, ',', '.') }}</div>
                                <div style="font-size: 0.72rem; color: rgba(255,255,255,0.75);">Total Kunjungan</div>
                            </div>
                            <div class="col-4">
                                <div class="fw-bold fs-6 text-white">{{ number_format($gaStats['monthly_visitors'], 0, ',', '.') }}</div>
                                <div style="font-size: 0.72rem; color: rgba(255,255,255,0.75);">Pengunjung Bulan Ini</div>
                            </div>
                            <div class="col-4">
                                <div class="fw-bold fs-6" style="color: #f5d78e;">{{ $gaStats['region_count'] }}</div>
                                <div style="font-size: 0.72rem; color: rgba(255,255,255,0.75);">Jangkauan Wilayah</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container copyright text-center py-3">
            <p class="mb-1">&copy; <strong class="px-1 sitename">Klik Farmasi</strong> â€” Program Studi S1 Farmasi, Universitas Alma Ata</p>
            <div class="credits small">
                <a href="{{ route('privacy-policy') }}" class="opacity-75">Kebijakan Privasi</a>
                <span class="mx-2 opacity-50">|</span>
                <a href="{{ route('terms') }}" class="opacity-75">Syarat &amp; Ketentuan</a>
                <span class="mx-2 opacity-50">|</span>
                <a href="{{ route('portal.nakes.login') }}" class="opacity-75">Portal Nakes</a>
            </div>
        </div>

    </footer>

    <!-- Top Navigation Progress Bar -->
    <div id="kf-pub-progress" aria-hidden="true"></div>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="{{ asset('medicio/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('medicio/vendor/php-email-form/validate.js') }}"></script>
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
