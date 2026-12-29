<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Tenaga Kesehatan — Klik Farmasi</title>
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
        {{-- Kolom Kiri: Form Login Staff --}}
        <section class="auth-left">
            <div class="auth-topbar">
                <a href="{{ route('beranda') }}" class="auth-logo-wrap" aria-label="Klik Farmasi - Beranda">
                    <img src="{{ asset('assets/logo-navbar.webp') }}" alt="Klik Farmasi" class="auth-logo" width="144" height="32">
                </a>
                <a href="{{ route('beranda') }}" class="auth-back-link">Kembali ke Beranda</a>
            </div>

            <div class="auth-form-wrap">
                <h1 class="auth-title">Portal Tenaga Kesehatan</h1>
                <p class="auth-subtitle">Masuk untuk Admin Puskesmas, Mahasiswa Peneliti, dan Super Admin.</p>

                @if (session('success'))
                    <div class="alert alert-success small py-2 mb-3 rounded-2">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger small py-2 mb-3 rounded-2">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger small py-2 mb-3 rounded-2">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('portal.nakes.login.process') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="loginInput" class="form-label">Email atau Nomor WhatsApp</label>
                        <input type="text" id="loginInput" name="login" class="form-control" value="{{ old('login') }}"
                               placeholder="admin@klikfarmasi.com" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="staffPassword" class="form-label">Kata Sandi</label>
                        <div class="input-group">
                            <input type="password" name="password" id="staffPassword" class="form-control"
                                   placeholder="Masukkan kata sandi" required minlength="8">
                            <button type="button" class="btn btn-outline-secondary" onclick="toggleStaffPw()" aria-label="Tampilkan kata sandi">
                                <i class="bi bi-eye" id="pwIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Ingat sesi saya</label>
                    </div>

                    <button type="submit" class="btn btn-kf-primary w-100 mb-4">Masuk ke Dashboard</button>
                </form>

                <div class="text-center small text-muted">
                    Pasien / Masyarakat?
                    <a href="{{ route('login') }}" class="text-decoration-none fw-bold ms-1" style="color: var(--auth-emerald);">Masuk dengan Google</a>
                </div>
            </div>

            <div class="auth-foot">
                Program Studi S1 Farmasi &bull; Universitas Alma Ata
            </div>
        </section>

        {{-- Kolom Kanan: Visual Editorial & Ringkasan Akses --}}
        <aside class="auth-right">
            <div class="showcase-wrap">
                <img src="{{ asset('assets/auth-nakes.webp') }}"
                     alt="Apoteker klinis memantau data kesehatan pasien"
                     width="1000" height="563"
                     decoding="async"
                     class="showcase-photo">

                <span class="showcase-eyebrow">Akses Pengelola &amp; Riset</span>
                <h2 class="showcase-heading">Pemantauan klinis terpadu lintas puskesmas mitra.</h2>

                <div class="d-flex flex-column gap-2">
                    <div class="showcase-card">
                        <div>
                            <div class="showcase-card-title">Admin Puskesmas</div>
                            <div class="showcase-card-desc">Monitoring pasien unit, tindak lanjut ESO &amp; pengingat WA</div>
                        </div>
                        <span class="showcase-pill showcase-pill-emerald">Per Unit</span>
                    </div>
                    <div class="showcase-card">
                        <div>
                            <div class="showcase-card-title">Mahasiswa Peneliti</div>
                            <div class="showcase-card-desc">Kurikulum kelas, kelompok responden &amp; ekspor CSV SPSS</div>
                        </div>
                        <span class="showcase-pill showcase-pill-gold">Lintas Unit</span>
                    </div>
                    <div class="showcase-card">
                        <div>
                            <div class="showcase-card-title">Super Admin</div>
                            <div class="showcase-card-desc">Kelola puskesmas, akun staf &amp; seluruh modul sistem</div>
                        </div>
                        <span class="showcase-pill showcase-pill-emerald">Penuh</span>
                    </div>
                </div>
            </div>
        </aside>
    </main>

    <script>
        function toggleStaffPw() {
            const input = document.getElementById('staffPassword');
            const icon = document.getElementById('pwIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }
    </script>
</body>

</html>
