<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Klik Farmasi</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('assets/favicon-96.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/pwa/apple-touch-icon.png') }}?v=2027">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}?v=2027">
    <meta name="theme-color" content="#0B1F3A">
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/kf-auth.css') }}" rel="stylesheet">
</head>

<body>
    <main class="auth-split">
        {{-- Kolom Kiri: Aksi Login --}}
        <section class="auth-left">
            <div class="auth-topbar">
                <a href="{{ route('beranda') }}" class="auth-logo-wrap" aria-label="Klik Farmasi - Beranda">
                    <img src="{{ asset('assets/logo-navbar.webp') }}" alt="Klik Farmasi" class="auth-logo" width="144" height="32">
                </a>
                <a href="{{ route('beranda') }}" class="auth-back-link">Kembali ke Beranda</a>
            </div>

            <div class="auth-form-wrap">
                <h1 class="auth-title">Masuk ke Klik Farmasi</h1>
                <p class="auth-subtitle">Gunakan akun Google Anda untuk mengakses Kelas Hipertensi, Cek Bulanan, dan Rapor Kesehatan 12 Bulan.</p>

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

            <div class="auth-foot">
                Program Studi S1 Farmasi &bull; Universitas Alma Ata
            </div>
        </section>

        {{-- Kolom Kanan: Visual Editorial & Ringkasan Layanan --}}
        <aside class="auth-right">
            <div class="showcase-wrap">
                <img src="{{ asset('assets/auth-pasien.webp') }}"
                     alt="Pendampingan keluarga memantau tekanan darah di rumah"
                     width="1000" height="563"
                     decoding="async"
                     class="showcase-photo">

                <span class="showcase-eyebrow">Layanan Pasien &amp; Keluarga</span>
                <h2 class="showcase-heading">Pendampingan hipertensi terarah langsung dari rumah.</h2>

                <div class="d-flex flex-column gap-2">
                    <div class="showcase-card">
                        <div>
                            <div class="showcase-card-title">Kelas Hipertensi 6 Bulan</div>
                            <div class="showcase-card-desc">Materi mingguan bertahap bersama pendamping keluarga</div>
                        </div>
                        <span class="showcase-pill showcase-pill-emerald">Bulan 1–6</span>
                    </div>
                    <div class="showcase-card">
                        <div>
                            <div class="showcase-card-title">Cek Bulanan, Herbal &amp; ESO</div>
                            <div class="showcase-card-desc">Pencatatan rutin dari Data Awal hingga Bulan 12</div>
                        </div>
                        <span class="showcase-pill showcase-pill-gold">Terpantau</span>
                    </div>
                    <div class="showcase-card">
                        <div>
                            <div class="showcase-card-title">Rapor Kesehatan 12 Bulan</div>
                            <div class="showcase-card-desc">Ringkasan perkembangan siap cetak untuk kontrol dokter</div>
                        </div>
                        <span class="showcase-pill showcase-pill-emerald">Siap Cetak</span>
                    </div>
                </div>
            </div>
        </aside>
    </main>
</body>

</html>
