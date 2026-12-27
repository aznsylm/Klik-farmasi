<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Klik Farmasi</title>
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/pwa/icon-192.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/pwa/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#0F766E">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --kf-primary: #0F766E;
            --kf-primary-dark: #115E59;
            --kf-primary-soft: #F0FDFA;
            --kf-accent: #D97706;
            --kf-accent-soft: #FFFBEB;
            --kf-text: #0F172A;
            --kf-muted: #64748B;
            --kf-border: #E2E8F0;
            --kf-surface: #F8FAFC;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Roboto', system-ui, -apple-system, sans-serif;
            color: var(--kf-text);
            background-color: #FFFFFF;
            margin: 0;
        }
        h1, h2, h3, .heading-font {
            font-family: 'Poppins', system-ui, sans-serif;
        }
        .auth-split {
            min-height: 100vh;
            display: flex;
            flex-wrap: wrap;
        }
        .auth-left {
            flex: 1 1 50%;
            min-width: 320px;
            background-color: #FFFFFF;
            display: flex;
            flex-direction: column;
            padding: 28px 36px;
        }
        .auth-right {
            flex: 1 1 50%;
            background-color: var(--kf-surface);
            border-left: 1px solid var(--kf-border);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px 48px;
        }
        .auth-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }
        .auth-logo {
            height: 32px;
            width: auto;
            object-fit: contain;
            display: block;
        }
        .auth-logo-wrap {
            display: inline-flex;
            align-items: center;
            background-color: #0F766E;
            padding: 7px 14px;
            border-radius: 8px;
        }
        .auth-back-link {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--kf-muted);
            text-decoration: none;
        }
        .auth-back-link:hover {
            color: var(--kf-primary);
        }
        .auth-form-wrap {
            width: 100%;
            max-width: 400px;
            margin: auto;
            padding: 36px 0;
        }
        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            min-height: 48px;
            padding: 12px 18px;
            border-radius: 8px;
            border: 1.5px solid #CBD5E1;
            background-color: #FFFFFF;
            color: var(--kf-text);
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .btn-google:hover {
            border-color: var(--kf-primary);
            background-color: var(--kf-primary-soft);
            color: var(--kf-primary-dark);
        }
        .pkm-chip {
            background-color: var(--kf-primary-soft);
            border: 1px solid #99F6E4;
            color: var(--kf-primary-dark);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.875rem;
        }
        .auth-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #94A3B8;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin: 24px 0;
        }
        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background-color: var(--kf-border);
        }
        .btn-nakes-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            min-height: 44px;
            padding: 10px 16px;
            border-radius: 8px;
            border: 1px solid var(--kf-border);
            background-color: var(--kf-surface);
            color: #334155;
            font-weight: 500;
            font-size: 0.875rem;
            text-decoration: none;
            transition: border-color 0.15s ease, color 0.15s ease;
        }
        .btn-nakes-link:hover {
            border-color: var(--kf-primary);
            color: var(--kf-primary);
        }
        .showcase-wrap {
            max-width: 520px;
            width: 100%;
            margin: 0 auto;
        }
        .showcase-img {
            width: 100%;
            aspect-ratio: 16 / 10;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid var(--kf-border);
            display: block;
        }
        .feature-row-card {
            background-color: #FFFFFF;
            border: 1px solid var(--kf-border);
            border-radius: 8px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .feature-tag {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
            white-space: nowrap;
        }
        .feature-tag-teal {
            background-color: var(--kf-primary-soft);
            color: var(--kf-primary);
        }
        .feature-tag-amber {
            background-color: var(--kf-accent-soft);
            color: #B45309;
        }
        @media (max-width: 991.98px) {
            .auth-left { padding: 20px 20px; }
            .auth-right { display: none; }
        }
    </style>
</head>

<body>
    <main class="auth-split">
        {{-- Kolom Kiri: Aksi Login --}}
        <section class="auth-left">
            <div class="auth-topbar">
                <a href="{{ route('beranda') }}" class="auth-logo-wrap">
                    <img src="{{ asset('assets/LOGO KLIKFARMASI VEKTOR MIRING.png') }}" alt="Klik Farmasi" class="auth-logo">
                </a>
                <a href="{{ route('beranda') }}" class="auth-back-link">Kembali ke Beranda</a>
            </div>

            <div class="auth-form-wrap">
                <h1 class="h4 fw-bold mb-2">Masuk ke Klik Farmasi</h1>
                <p class="text-muted small mb-4">Gunakan akun Google untuk mengakses Kelas Hipertensi, Cek Bulanan, dan Rapor Kesehatan 12 Bulan.</p>

                @if (!empty($selectedPuskesmas))
                    <div class="pkm-chip mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-hospital"></i>
                        <span>Unit layanan: <strong>{{ $selectedPuskesmas->name }}</strong></span>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success small py-2 mb-3 rounded-2">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger small py-2 mb-3 rounded-2">{{ session('error') }}</div>
                @endif
                @if (session('info'))
                    <div class="alert alert-info small py-2 mb-3 rounded-2">{{ session('info') }}</div>
                @endif

                <a href="{{ route('auth.google') }}" class="btn-google">
                    <svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true">
                        <path fill="#FFC107" d="M43.611 20.083H42V20H24v8h11.303c-1.649 4.657-6.08 8-11.303 8-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 12.955 4 4 12.955 4 24s8.955 20 20 20 20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/>
                        <path fill="#FF3D00" d="m6.306 14.691 6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 16.318 4 9.656 8.337 6.306 14.691z"/>
                        <path fill="#4CAF50" d="M24 44c5.166 0 9.86-1.977 13.409-5.192l-6.19-5.238A11.91 11.91 0 0 1 24 36c-5.202 0-9.619-3.317-11.283-7.946l-6.522 5.025C9.505 39.556 16.227 44 24 44z"/>
                        <path fill="#1976D2" d="M43.611 20.083H42V20H24v8h11.303a12.04 12.04 0 0 1-4.087 5.571l.003-.002 6.19 5.238C36.971 39.205 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/>
                    </svg>
                    <span>Lanjutkan dengan Google</span>
                </a>

                <div class="auth-divider">Atau akses pengelola</div>

                <a href="{{ route('portal.nakes.login') }}" class="btn-nakes-link">
                    <i class="bi bi-shield-lock"></i>
                    <span>Masuk Portal Tenaga Kesehatan</span>
                </a>
            </div>
        </section>

        {{-- Kolom Kanan: Visual & Ringkasan Layanan --}}
        <aside class="auth-right">
            <div class="showcase-wrap">
                <img src="{{ asset('storage/articles/dummy-non-kehamilan-1.jpg') }}"
                     onerror="this.onerror=null;this.src='{{ asset('assets/pencegahan.jpg') }}';"
                     alt="Edukasi Kesehatan Klik Farmasi"
                     class="showcase-img mb-4">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="heading-font fw-semibold small" style="color: var(--kf-primary-dark);">Layanan Pasien &amp; Keluarga</span>
                    <a href="{{ route('petunjuk') }}" class="small text-decoration-none" style="color: var(--kf-muted);">Lihat Panduan</a>
                </div>

                <div class="d-flex flex-column gap-2">
                    <div class="feature-row-card">
                        <div>
                            <div class="fw-semibold small text-dark">Kelas Hipertensi 6 Bulan</div>
                            <div class="text-muted" style="font-size: 0.8rem;">Materi mingguan bertahap bersama pendamping keluarga</div>
                        </div>
                        <span class="feature-tag feature-tag-teal">Bulan 1–6</span>
                    </div>
                    <div class="feature-row-card">
                        <div>
                            <div class="fw-semibold small text-dark">Monitoring TD, Herbal &amp; ESO</div>
                            <div class="text-muted" style="font-size: 0.8rem;">Pencatatan bulanan terpadu dari Baseline s/d Bulan 12</div>
                        </div>
                        <span class="feature-tag feature-tag-amber">Terpantau</span>
                    </div>
                    <div class="feature-row-card">
                        <div>
                            <div class="fw-semibold small text-dark">Rapor Kesehatan 12 Bulan</div>
                            <div class="text-muted" style="font-size: 0.8rem;">Grafik tren &amp; ringkasan siap cetak untuk kontrol dokter</div>
                        </div>
                        <span class="feature-tag feature-tag-teal">Siap Cetak</span>
                    </div>
                </div>
            </div>
        </aside>
    </main>
</body>

</html>
