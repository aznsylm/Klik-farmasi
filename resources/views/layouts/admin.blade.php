<!DOCTYPE html>
<html lang="id" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @auth
        <meta name="user-id" content="{{ auth()->id() }}">
    @endauth

    <title>@yield('title', 'Dashboard Admin') | Klik Farmasi</title>

    <!-- Favicon & PWA -->
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('assets/favicon-96.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/pwa/apple-touch-icon.png') }}?v=2027">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}?v=2027">
    <meta name="theme-color" content="#0F766E">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap Icons (for compatibility) -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="{{ asset('css/kf-theme.css') }}">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* Custom Klik Farmasi Colors */
        .bg-primary {
            background-color: var(--primary-color) !important;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }

        .navbar-primary {
            background-color: var(--primary-color) !important;
        }

        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active {
            background-color: var(--primary-color);
        }

        .content-header h1 {
            color: var(--primary-color);
        }

        /* Logo styling */
        .brand-image {
            max-height: 33px;
            max-width: 150px;
            object-fit: contain;
        }

        /* Override AdminLTE default float */
        .brand-link .brand-image {
            float: none !important;
        }

        .brand-text {
            font-weight: 600;
        }

        /* Custom card styling */
        .card {
            box-shadow: 0 0 1px rgba(0, 0, 0, .125), 0 1px 3px rgba(0, 0, 0, .2);
        }

        .small-box {
            box-shadow: 0 0 1px rgba(0, 0, 0, .125), 0 1px 3px rgba(0, 0, 0, .2);
        }

        /* Lightweight preloader animation */
        .dots-loader {
            display: flex;
            gap: 8px;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--primary-color);
            animation: bounce 1.4s ease-in-out infinite both;
        }

        .dot:nth-child(1) {
            animation-delay: -0.32s;
        }

        .dot:nth-child(2) {
            animation-delay: -0.16s;
        }

        @keyframes bounce {

            0%,
            80%,
            100% {
                transform: scale(0);
                opacity: 0.3;
            }

            40% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Feature cards */
        .feature-card {
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 0 1px rgba(0, 0, 0, .125), 0 1px 3px rgba(0, 0, 0, .2);
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, .2);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .content-wrapper {
                margin-left: 0 !important;
            }
        }

        /* Ensure footer is visible */
        .main-footer {
            background-color: #fff;
            border-top: 1px solid #dee2e6;
            color: #495057;
            padding: 1rem;
            margin-left: 250px;
            /* Match sidebar width */
        }

        /* When sidebar is collapsed */
        .sidebar-collapse .main-footer {
            margin-left: 60px;
        }

        @media (max-width: 768px) {
            .main-footer {
                margin-left: 0 !important;
            }
        }
    </style>
    @yield('additional_css')
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-primary navbar-dark">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i
                            class="fas fa-bars"></i></a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <!-- User Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-user"></i>
                        <span class="d-none d-md-inline ml-1">{{ Auth::user()->name }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <span class="dropdown-item dropdown-header">
                            {{ Auth::user()->isSuperAdmin() ? 'Super Administrator' : (Auth::user()->isMahasiswa() ? 'Mahasiswa Peneliti' : 'Admin Puskesmas') }}
                        </span>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item" data-toggle="modal" data-target="#modalProfilAdmin">
                            <i class="fas fa-id-card mr-2"></i> Lihat Profil
                        </a>
                        <a href="{{ route('beranda') }}" class="dropdown-item">
                            <i class="fas fa-home mr-2"></i> Lihat Website
                        </a>
                        <div class="dropdown-divider"></div>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="fas fa-sign-out-alt mr-2"></i> Logout
                            </button>
                        </form>
                    </div>
                </li>
            </ul>
        </nav>

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="{{ route('admin.dashboard') }}" class="brand-link">
                <img src="{{ asset('assets/LOGO KLIKFARMASI VEKTOR MIRING.png') }}" alt="Klik Farmasi"
                    class="brand-image">
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
                        @if (Auth::user()->isSuperAdmin())
                            <li class="nav-header">SUPER ADMIN</li>
                            <li class="nav-item">
                                <a href="{{ route('superadmin.dashboard') }}"
                                    class="nav-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-crown"></i>
                                    <p>Dashboard Super Admin</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('superadmin.puskesmas.index') }}"
                                    class="nav-link {{ request()->routeIs('superadmin.puskesmas.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-hospital"></i>
                                    <p>Kelola Puskesmas</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('superadmin.admin') }}"
                                    class="nav-link {{ request()->routeIs('superadmin.admin') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-user-shield"></i>
                                    <p>Data Staf</p>
                                </a>
                            </li>
                            <li class="nav-header">MONITORING &amp; KONTEN</li>
                        @else
                            <li class="nav-item">
                                <a href="{{ route('admin.dashboard') }}"
                                    class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-tachometer-alt"></i>
                                    <p>Dashboard</p>
                                </a>
                            </li>
                        @endif

                        <li class="nav-item">
                            <a href="{{ route('admin.pasien') }}"
                                class="nav-link {{ request()->routeIs('admin.pasien*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <p>
                                    Data Pasien
                                    @if (isset($totalCatatanPasien) && $totalCatatanPasien > 0)
                                        <span class="badge badge-danger right">{{ $totalCatatanPasien }}</span>
                                    @endif
                                </p>
                            </a>
                        </li>

                        @php
                            $sidebarEsoPending = \App\Models\MonitoringBulanan::whereIn('eso_status', ['ada', 'tidak_yakin'])
                                ->where(function ($q) {
                                    $q->whereNull('tindak_lanjut_apoteker')->orWhere('tindak_lanjut_apoteker', '');
                                })
                                ->whereHas('user', function ($q) {
                                    $q->where('role', 'pasien');
                                    if (!Auth::user()->hasCrossPuskesmasAccess()) {
                                        $q->where('puskesmas', Auth::user()->puskesmas);
                                    }
                                })
                                ->count();
                        @endphp
                        <li class="nav-item">
                            <a href="{{ route('admin.riset.status-kelas') }}"
                                class="nav-link {{ request()->routeIs('admin.riset.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-clipboard-check"></i>
                                <p>
                                    Status Kelas &amp; Ekspor
                                    @if ($sidebarEsoPending > 0)
                                        <span class="badge badge-warning right">{{ $sidebarEsoPending }}</span>
                                    @endif
                                </p>
                            </a>
                        </li>

                        @if (Auth::user()->canManageKurikulum())
                            <li class="nav-item">
                                <a href="{{ route('admin.kurikulum.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.kurikulum.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-book-medical"></i>
                                    <p>Kurikulum Kelas</p>
                                </a>
                            </li>
                        @endif

                        <li class="nav-item">
                            <a href="{{ route('admin.artikel.index') }}"
                                class="nav-link {{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-file-alt"></i>
                                <p>Artikel</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.berita.index') }}"
                                class="nav-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-newspaper"></i>
                                <p>Berita</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.tanya-jawab.index') }}"
                                class="nav-link {{ request()->routeIs('admin.tanya-jawab.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-question-circle"></i>
                                <p>Tanya Jawab</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.unduhan.index') }}"
                                class="nav-link {{ request()->routeIs('admin.unduhan.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-download"></i>
                                <p>Unduhan</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.testimoni.index') }}"
                                class="nav-link {{ request()->routeIs('admin.testimoni.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-quote-left"></i>
                                <p>Testimoni</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            @yield('content')
        </div>

        <!-- Footer -->
        <footer class="main-footer">
            <strong>&copy; <a href="{{ route('beranda') }}">Klik Farmasi</a></strong> — Program Studi S1 Farmasi, Universitas Alma Ata.
            <div class="float-right d-none d-sm-inline-block">
                <b>Versi</b> 2.1
            </div>
        </footer>
    </div>

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

    @include('components.dashboard-ux-helpers')

    <script>
        // Toggle password visibility function (preserve existing functionality)
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            let icon;

            // Handle different input structures
            if (input.nextElementSibling && input.nextElementSibling.querySelector) {
                icon = input.nextElementSibling.querySelector('i');
            } else if (input.parentElement && input.parentElement.nextElementSibling) {
                icon = input.parentElement.nextElementSibling.querySelector('i');
            }

            if (icon && input.type === "password") {
                input.type = "text";
                // Remove hide icons
                icon.classList.remove('bi-eye-slash', 'fa-eye-slash');
                // Add show icons
                icon.classList.add('bi-eye', 'fa-eye');
            } else if (icon) {
                input.type = "password";
                // Remove show icons
                icon.classList.remove('bi-eye', 'fa-eye');
                // Add hide icons
                icon.classList.add('bi-eye-slash', 'fa-eye-slash');
            }
        }
    </script>
    @yield('additional_scripts')

    <!-- Modal Profil Admin -->
    <div class="modal fade" id="modalProfilAdmin" tabindex="-1">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h4 class="modal-title text-white">Profil Administrator</h4>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 100px; height: 100px; font-size: 2.5rem; color: white;">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <h5>{{ Auth::user()->name }}</h5>
                        <span class="badge">Administrator</span>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Email</label>
                                <p>{{ Auth::user()->email }}</p>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">Puskesmas</label>
                                <p>{{ Auth::user()->puskesmas ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Role</label>
                                <p>Administrator</p>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">Terdaftar</label>
                                <p>{{ Auth::user()->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
