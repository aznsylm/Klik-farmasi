<!DOCTYPE html>
<html lang="id" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @auth
        <meta name="user-id" content="{{ auth()->id() }}">
    @endauth

    <title>@yield('title', 'Dashboard Pasien') | Klik Farmasi</title>

    <!-- Favicon & PWA -->
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('assets/favicon-96.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/pwa/apple-touch-icon.png') }}?v=2027">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}?v=2027">
    <meta name="theme-color" content="#0F766E">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Klik Farmasi">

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

        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:focus,
        .btn-outline-primary.active {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: #ffffff;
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
        @media (max-width: 767.98px) {
            .content-wrapper {
                margin-left: 0 !important;
                padding-bottom: 72px;
            }
            .main-footer {
                margin-bottom: 60px;
            }
        }
        .kf-mobile-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: #ffffff;
            border-top: 1px solid #E2E8F0;
            display: flex;
            z-index: 1035;
        }
        .kf-mobile-nav a {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #64748B;
            font-size: 0.72rem;
            font-weight: 600;
            text-decoration: none;
        }
        .kf-mobile-nav a i {
            font-size: 1.05rem;
            margin-bottom: 2px;
        }
        .kf-mobile-nav a.active {
            color: var(--kf-primary);
        }
        @media print {
            .kf-mobile-nav { display: none !important; }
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
                        <span class="dropdown-item dropdown-header">Pasien</span>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item" data-toggle="modal" data-target="#profileModal">
                            <i class="fas fa-user mr-2"></i> Profil Saya
                        </a>
                        <div class="dropdown-divider"></div>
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
            <a href="{{ route('pasien.dashboard') }}" class="brand-link">
                <img src="{{ asset('assets/LOGO KLIKFARMASI VEKTOR MIRING.png') }}" alt="Klik Farmasi"
                    class="brand-image">
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
                        <li class="nav-item">
                            <a href="{{ route('pasien.dashboard') }}"
                                class="nav-link {{ request()->routeIs('pasien.dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-home"></i>
                                <p>Beranda</p>
                            </a>
                        </li>

                        <li class="nav-header">PROGRAM &amp; RAPOR</li>
                        @if (Auth::user()->canAccessKelas())
                            <li class="nav-item">
                                <a href="{{ route('pasien.kelas.index') }}"
                                    class="nav-link {{ request()->routeIs('pasien.kelas.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-graduation-cap"></i>
                                    <p>Kelas Hipertensi</p>
                                </a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a href="{{ route('pasien.monitoring.index') }}"
                                class="nav-link {{ request()->routeIs('pasien.monitoring.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-clipboard-check"></i>
                                <p>Cek Bulanan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pasien.rapor.index') }}"
                                class="nav-link {{ request()->routeIs('pasien.rapor.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-file-medical-alt"></i>
                                <p>Rapor Kesehatan</p>
                            </a>
                        </li>

                        <li class="nav-header">LAYANAN HARIAN</li>
                        <li class="nav-item">
                            <a href="{{ route('pasien.tekanan-darah') }}"
                                class="nav-link {{ request()->routeIs('pasien.tekanan-darah') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chart-line"></i>
                                <p>Catat Tensi</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pasien.obat') }}"
                                class="nav-link {{ request()->routeIs('pasien.obat') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-pills"></i>
                                <p>{{ Auth::user()->isSuplemenMode() ? 'Suplemen Saya' : 'Obat Saya' }}</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pasien.konsultasi') }}"
                                class="nav-link {{ request()->routeIs('pasien.konsultasi') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-comments"></i>
                                <p>Tanya Apoteker</p>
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
        <footer class="main-footer d-none d-md-block">
            <strong>&copy; <a href="{{ route('beranda') }}">Klik Farmasi</a></strong> — Program Studi S1 Farmasi, Universitas Alma Ata.
            <div class="float-right d-none d-sm-inline-block">
                <b>Versi</b> 2.1
            </div>
        </footer>
    </div>

    <!-- Profile Modal -->
    <div class="modal fade" id="profileModal" tabindex="-1" role="dialog" aria-labelledby="profileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-white font-weight-bold" id="profileModalLabel">Profil Saya</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="max-height: 65vh; overflow-y: auto;">
                    @php
                        $profUser = Auth::user();
                        $profProgramLabel = match ($profUser->kelompok_rct ?? 'umum') {
                            'intervensi' => 'Program Kelas & Pemantauan 12 Bulan',
                            'kontrol' => 'Program Pemantauan 12 Bulan',
                            default => 'Layanan Umum & Kelas Hipertensi',
                        };
                    @endphp
                    <div class="text-center mb-3">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center"
                            style="width: 64px; height: 64px; font-size: 1.55rem; color: white;">
                            {{ strtoupper(substr($profUser->name, 0, 1)) }}
                        </div>
                        <div class="mt-2 font-weight-bold text-dark">{{ $profUser->name }}</div>
                        <div class="small text-muted">
                            Kode Peserta:
                            <button type="button" class="badge badge-light border text-dark" style="cursor: pointer;"
                                    onclick="window.kfCopy('{{ $profUser->kode_peserta ?? '' }}', this)" title="Salin Kode Peserta">
                                {{ $profUser->kode_peserta ?? '-' }}
                            </button>
                        </div>
                    </div>
                    <table class="table table-sm table-borderless mb-3 small">
                        <tr>
                            <td class="font-weight-bold text-muted pl-0" style="width: 38%;">Email</td>
                            <td class="text-dark text-break">{{ $profUser->email }}</td>
                        </tr>
                        <tr>
                            <td class="font-weight-bold text-muted pl-0">Usia / JK</td>
                            <td class="text-dark">{{ $profUser->usia ?? '-' }} tahun / {{ $profUser->jenis_kelamin ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="font-weight-bold text-muted pl-0">No. WhatsApp</td>
                            <td class="text-dark" id="profWaDisplay">{{ $profUser->nomor_hp ? '+' . ltrim($profUser->nomor_hp, '+') : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="font-weight-bold text-muted pl-0">Unit Puskesmas</td>
                            <td class="text-dark">{{ $profUser->puskesmasName() }}</td>
                        </tr>
                        <tr>
                            <td class="font-weight-bold text-muted pl-0">Program</td>
                            <td class="text-dark">{{ $profProgramLabel }}</td>
                        </tr>
                        <tr>
                            <td class="font-weight-bold text-muted pl-0">Bergabung</td>
                            <td class="text-dark">{{ optional($profUser->created_at)->format('d M Y') ?? '-' }}</td>
                        </tr>
                    </table>

                    <div class="border-top pt-3">
                        <form id="profWaForm" method="POST" action="{{ route('pasien.profil.whatsapp') }}" data-no-lock="true">
                            @csrf
                            <label for="profWaInput" class="small font-weight-bold text-dark mb-1">Perbarui Nomor WhatsApp</label>
                            <div class="input-group input-group-sm">
                                <input type="tel" id="profWaInput" name="nomor_hp" class="form-control"
                                       value="{{ $profUser->nomor_hp }}" placeholder="Contoh: 081234567890" required>
                                <div class="input-group-append">
                                    <button type="submit" id="profWaBtn" class="btn btn-primary font-weight-bold">Simpan</button>
                                </div>
                            </div>
                            <small class="text-muted d-block mt-1">
                                Perubahan Nama, Usia, atau Puskesmas dilakukan oleh apoteker puskesmas demi keakuratan rekam pemantauan.
                            </small>
                        </form>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Bottom Navigation (Ramah Lansia) -->
    <nav class="kf-mobile-nav d-md-none" aria-label="Navigasi Cepat Pasien">
        <a href="{{ route('pasien.dashboard') }}" class="{{ request()->routeIs('pasien.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i><span>Beranda</span>
        </a>
        @if (Auth::user()->canAccessKelas())
            <a href="{{ route('pasien.kelas.index') }}" class="{{ request()->routeIs('pasien.kelas.*') ? 'active' : '' }}">
                <i class="fas fa-graduation-cap"></i><span>Kelas</span>
            </a>
        @endif
        <a href="{{ route('pasien.monitoring.index') }}" class="{{ request()->routeIs('pasien.monitoring.*') ? 'active' : '' }}">
            <i class="fas fa-notes-medical"></i><span>Cek Bulanan</span>
        </a>
        <a href="{{ route('pasien.rapor.index') }}" class="{{ request()->routeIs('pasien.rapor.*') ? 'active' : '' }}">
            <i class="fas fa-file-medical-alt"></i><span>Rapor</span>
        </a>
    </nav>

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
    <script>
        (function() {
            const form = document.getElementById('profWaForm');
            if (!form) return;
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = document.getElementById('profWaBtn');
                const input = document.getElementById('profWaInput');
                const display = document.getElementById('profWaDisplay');
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                if (btn) { btn.disabled = true; btn.textContent = '...'; }

                fetch(form.action, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                    body: JSON.stringify({ nomor_hp: input?.value || '' })
                })
                .then(function(r) { return r.json().then(function(d) { return { ok: r.ok, data: d }; }); })
                .then(function(res) {
                    if (res.ok && res.data.success) {
                        if (display && res.data.nomor_hp) display.textContent = res.data.nomor_hp;
                        window.kfToast?.(res.data.message || 'Nomor WhatsApp berhasil diperbarui.', 'success');
                    } else {
                        const firstErr = res.data?.errors ? Object.values(res.data.errors).flat()[0] : null;
                        window.kfToast?.(firstErr || res.data?.message || 'Gagal memperbarui nomor WhatsApp.', 'error');
                    }
                })
                .catch(function() { window.kfToast?.('Terjadi kesalahan jaringan.', 'error'); })
                .finally(function() { if (btn) { btn.disabled = false; btn.textContent = 'Simpan'; } });
            });
        })();

        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('{{ asset('sw.js') }}').catch(function() {});
            });
        }
    </script>
</body>

</html>
