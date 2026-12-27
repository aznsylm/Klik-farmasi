<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Tenaga Kesehatan — Klik Farmasi</title>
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
        .auth-back-link:hover { color: var(--kf-primary); }
        .auth-form-wrap {
            width: 100%;
            max-width: 400px;
            margin: auto;
            padding: 32px 0;
        }
        .form-control {
            border-radius: 8px;
            min-height: 46px;
            border-color: #CBD5E1;
            font-size: 0.94rem;
        }
        .form-control:focus {
            border-color: var(--kf-primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
        }
        .input-group .btn {
            border-radius: 0 8px 8px 0;
            border-color: #CBD5E1;
        }
        .btn-kf-primary {
            background-color: var(--kf-primary);
            border: 1px solid var(--kf-primary);
            color: #FFFFFF;
            border-radius: 8px;
            min-height: 46px;
            font-weight: 600;
            font-size: 0.95rem;
        }
        .btn-kf-primary:hover {
            background-color: var(--kf-primary-dark);
            border-color: var(--kf-primary-dark);
            color: #FFFFFF;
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
        .role-row-card {
            background-color: #FFFFFF;
            border: 1px solid var(--kf-border);
            border-radius: 8px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .role-tag {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
            white-space: nowrap;
        }
        .role-tag-teal { background-color: var(--kf-primary-soft); color: var(--kf-primary); }
        .role-tag-amber { background-color: var(--kf-accent-soft); color: #B45309; }
        @media (max-width: 991.98px) {
            .auth-left { padding: 20px 20px; }
            .auth-right { display: none; }
        }
    </style>
</head>

<body>
    <main class="auth-split">
        {{-- Kolom Kiri: Form Login Staff --}}
        <section class="auth-left">
            <div class="auth-topbar">
                <a href="{{ route('beranda') }}" class="auth-logo-wrap">
                    <img src="{{ asset('assets/LOGO KLIKFARMASI VEKTOR MIRING.png') }}" alt="Klik Farmasi" class="auth-logo">
                </a>
                <a href="{{ route('beranda') }}" class="auth-back-link">Kembali ke Beranda</a>
            </div>

            <div class="auth-form-wrap">
                <h1 class="h4 fw-bold mb-2">Portal Tenaga Kesehatan</h1>
                <p class="text-muted small mb-4">Masuk untuk Admin Puskesmas, Mahasiswa Peneliti, dan Super Admin.</p>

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
                        <label for="loginInput" class="form-label small fw-semibold">Email atau Nomor WhatsApp</label>
                        <input type="text" id="loginInput" name="login" class="form-control" value="{{ old('login') }}"
                               placeholder="admin@klikfarmasi.com" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="staffPassword" class="form-label small fw-semibold">Kata Sandi</label>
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
                    <a href="{{ route('login') }}" class="text-decoration-none fw-semibold ms-1" style="color: var(--kf-primary);">Masuk dengan Google</a>
                </div>
            </div>
        </section>

        {{-- Kolom Kanan: Visual & Ringkasan Akses --}}
        <aside class="auth-right">
            <div class="showcase-wrap">
                <img src="{{ asset('storage/articles/dummy-kehamilan-1.jpg') }}"
                     onerror="this.onerror=null;this.src='{{ asset('assets/prevalensi.jpg') }}';"
                     alt="Layanan Farmasi Klinis"
                     class="showcase-img mb-4">

                <div class="mb-3">
                    <span class="heading-font fw-semibold small" style="color: var(--kf-primary-dark);">Tingkat Akses Pengelola</span>
                </div>

                <div class="d-flex flex-column gap-2">
                    <div class="role-row-card">
                        <div>
                            <div class="fw-semibold small text-dark">Admin Puskesmas</div>
                            <div class="text-muted" style="font-size: 0.8rem;">Monitoring pasien unit, tindak lanjut ESO &amp; pengingat WA</div>
                        </div>
                        <span class="role-tag role-tag-teal">Per Unit</span>
                    </div>
                    <div class="role-row-card">
                        <div>
                            <div class="fw-semibold small text-dark">Mahasiswa Peneliti</div>
                            <div class="text-muted" style="font-size: 0.8rem;">Kurikulum kelas, kelompok RCT &amp; ekspor CSV SPSS</div>
                        </div>
                        <span class="role-tag role-tag-amber">Lintas Unit</span>
                    </div>
                    <div class="role-row-card">
                        <div>
                            <div class="fw-semibold small text-dark">Super Admin</div>
                            <div class="text-muted" style="font-size: 0.8rem;">Kelola puskesmas, akun staff &amp; seluruh fitur sistem</div>
                        </div>
                        <span class="role-tag role-tag-teal">Penuh</span>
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
