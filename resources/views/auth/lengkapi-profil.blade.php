<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Profil — Klik Farmasi</title>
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
        h1, h2, h3, .heading-font { font-family: 'Poppins', system-ui, sans-serif; }
        .auth-split {
            min-height: 100vh;
            display: flex;
            flex-wrap: wrap;
        }
        .auth-left {
            flex: 1 1 54%;
            min-width: 320px;
            background-color: #FFFFFF;
            display: flex;
            flex-direction: column;
            padding: 28px 36px;
        }
        .auth-right {
            flex: 1 1 46%;
            background-color: var(--kf-surface);
            border-left: 1px solid var(--kf-border);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px 44px;
        }
        .auth-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }
        .auth-logo { height: 32px; width: auto; object-fit: contain; display: block; }
        .auth-logo-wrap { display: inline-flex; align-items: center; background-color: #0F766E; padding: 7px 14px; border-radius: 8px; }
        .auth-form-wrap {
            width: 100%;
            max-width: 460px;
            margin: auto;
            padding: 28px 0;
        }
        .form-control, .form-select {
            border-radius: 8px;
            min-height: 44px;
            border-color: #CBD5E1;
            font-size: 0.94rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--kf-primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
        }
        .btn-kf-primary {
            background-color: var(--kf-primary);
            border: 1px solid var(--kf-primary);
            color: #FFFFFF;
            border-radius: 8px;
            min-height: 46px;
            font-weight: 600;
        }
        .btn-kf-primary:hover {
            background-color: var(--kf-primary-dark);
            border-color: var(--kf-primary-dark);
            color: #FFFFFF;
        }
        .showcase-wrap { max-width: 460px; width: 100%; margin: 0 auto; }
        .showcase-img {
            width: 100%;
            aspect-ratio: 16 / 10;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid var(--kf-border);
            display: block;
        }
        .step-card {
            background-color: #FFFFFF;
            border: 1px solid var(--kf-border);
            border-radius: 8px;
            padding: 13px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .step-num {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            background-color: var(--kf-primary-soft);
            color: var(--kf-primary);
            font-weight: 700;
            font-size: 0.82rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        @media (max-width: 991.98px) {
            .auth-left { padding: 20px 20px; }
            .auth-right { display: none; }
        }
    </style>
</head>

<body>
    <main class="auth-split">
        {{-- Kolom Kiri: Form Profil Singkat --}}
        <section class="auth-left">
            <div class="auth-topbar">
                <a href="{{ route('beranda') }}" class="auth-logo-wrap">
                    <img src="{{ asset('assets/LOGO KLIKFARMASI VEKTOR MIRING.png') }}" alt="Klik Farmasi" class="auth-logo">
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-link btn-sm text-decoration-none p-0" style="color: var(--kf-muted);">
                        Ganti Akun
                    </button>
                </form>
            </div>

            <div class="auth-form-wrap">
                <h1 class="h4 fw-bold mb-1">Lengkapi Data Diri</h1>
                <p class="text-muted small mb-4">{{ $user->email }} — diisi sekali sebelum masuk ke dashboard.</p>

                @if (session('info'))
                    <div class="alert alert-info small py-2 mb-3 rounded-2">{{ session('info') }}</div>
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

                <form method="POST" action="{{ route('onboarding.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="nameInput" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" id="nameInput" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="waInput" class="form-label small fw-semibold">Nomor WhatsApp Aktif <span class="text-danger">*</span></label>
                        <input type="tel" id="waInput" name="nomor_hp" class="form-control" value="{{ old('nomor_hp', $user->nomor_hp) }}"
                               placeholder="081234567890" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label for="genderSelect" class="form-label small fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select id="genderSelect" name="jenis_kelamin" class="form-select" required>
                                <option value="">Pilih...</option>
                                <option value="Laki-laki" {{ old('jenis_kelamin', $user->jenis_kelamin) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin', $user->jenis_kelamin) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label for="usiaInput" class="form-label small fw-semibold">Usia (Tahun) <span class="text-danger">*</span></label>
                            <input type="number" id="usiaInput" name="usia" class="form-control" min="1" max="120"
                                   value="{{ old('usia', $user->usia) }}" placeholder="Contoh: 45" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="pkmSelect" class="form-label small fw-semibold">Puskesmas / Layanan <span class="text-danger">*</span></label>
                        <select id="pkmSelect" name="puskesmas_id" class="form-select" required>
                            <option value="">-- Pilih Puskesmas atau Umum / Mandiri --</option>
                            @foreach ($puskesmasList as $pkm)
                                <option value="{{ $pkm->id }}"
                                    {{ (string) old('puskesmas_id', $preselectedPuskesmas?->id ?? $user->puskesmas_id) === (string) $pkm->id ? 'selected' : '' }}>
                                    {{ $pkm->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-kf-primary w-100">Simpan &amp; Masuk Dashboard</button>
                </form>
            </div>
        </section>

        {{-- Kolom Kanan: Alur Singkat --}}
        <aside class="auth-right">
            <div class="showcase-wrap">
                <img src="{{ asset('storage/articles/dummy-non-kehamilan-2.jpg') }}"
                     onerror="this.onerror=null;this.src='{{ asset('assets/pencegahan.jpg') }}';"
                     alt="Pendampingan Pasien Klik Farmasi"
                     class="showcase-img mb-4">

                <div class="mb-3">
                    <span class="heading-font fw-semibold small" style="color: var(--kf-primary-dark);">Alur Mulai Menggunakan</span>
                </div>

                <div class="d-flex flex-column gap-2">
                    <div class="step-card">
                        <span class="step-num">1</span>
                        <div>
                            <div class="fw-semibold small text-dark">Lengkapi Profil &amp; Puskesmas</div>
                            <div class="text-muted" style="font-size: 0.8rem;">Menghubungkan akun dengan layanan apoteker Anda</div>
                        </div>
                    </div>
                    <div class="step-card">
                        <span class="step-num">2</span>
                        <div>
                            <div class="fw-semibold small text-dark">Catat Data Awal (Baseline)</div>
                            <div class="text-muted" style="font-size: 0.8rem;">Tekanan darah &amp; obat awal sebelum memulai kelas</div>
                        </div>
                    </div>
                    <div class="step-card">
                        <span class="step-num">3</span>
                        <div>
                            <div class="fw-semibold small text-dark">Ikuti Kelas &amp; Pantau Rapor</div>
                            <div class="text-muted" style="font-size: 0.8rem;">Belajar bertahap 6 bulan &amp; pantau grafik 12 bulan</div>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
    </main>
</body>

</html>
