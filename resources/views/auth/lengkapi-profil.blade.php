<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Profil — Klik Farmasi</title>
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
        {{-- Kolom Kiri: Form Profil Singkat --}}
        <section class="auth-left">
            <div class="auth-topbar">
                <a href="{{ route('beranda') }}" class="auth-logo-wrap" aria-label="Klik Farmasi - Beranda">
                    <img src="{{ asset('assets/logo-navbar.webp') }}" alt="Klik Farmasi" class="auth-logo" width="144" height="32">
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-link btn-sm text-decoration-none p-0 auth-back-link">
                        Ganti Akun
                    </button>
                </form>
            </div>

            <div class="auth-form-wrap">
                <h1 class="auth-title">Lengkapi Data Diri</h1>
                <p class="auth-subtitle">{{ $user->email }} — diisi sekali sebelum masuk ke dashboard.</p>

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
                        <label for="nameInput" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" id="nameInput" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="waInput" class="form-label">Nomor WhatsApp Aktif <span class="text-danger">*</span></label>
                        <input type="tel" id="waInput" name="nomor_hp" class="form-control" value="{{ old('nomor_hp', $user->nomor_hp) }}"
                               placeholder="081234567890" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label for="genderSelect" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select id="genderSelect" name="jenis_kelamin" class="form-select" required>
                                <option value="">Pilih...</option>
                                <option value="Laki-laki" {{ old('jenis_kelamin', $user->jenis_kelamin) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin', $user->jenis_kelamin) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label for="usiaInput" class="form-label">Usia (Tahun) <span class="text-danger">*</span></label>
                            <input type="number" id="usiaInput" name="usia" class="form-control" min="1" max="120"
                                   value="{{ old('usia', $user->usia) }}" placeholder="Contoh: 45" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="pkmSelect" class="form-label">Puskesmas / Layanan <span class="text-danger">*</span></label>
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

            <div class="auth-foot">
                Program Studi S1 Farmasi &bull; Universitas Alma Ata
            </div>
        </section>

        {{-- Kolom Kanan: Alur Singkat --}}
        <aside class="auth-right">
            <div class="showcase-wrap">
                <img src="{{ asset('assets/auth-pasien.webp') }}"
                     alt="Pendampingan keluarga memantau tekanan darah di rumah"
                     width="1000" height="563"
                     decoding="async"
                     class="showcase-photo">

                <span class="showcase-eyebrow">Alur Mulai Menggunakan</span>
                <h2 class="showcase-heading">Tiga langkah cepat menuju Kelas Hipertensi Anda.</h2>

                <div class="d-flex flex-column gap-2">
                    <div class="showcase-card justify-content-start">
                        <span class="step-badge">1</span>
                        <div>
                            <div class="showcase-card-title">Lengkapi Profil &amp; Puskesmas</div>
                            <div class="showcase-card-desc">Menghubungkan akun dengan layanan apoteker Anda</div>
                        </div>
                    </div>
                    <div class="showcase-card justify-content-start">
                        <span class="step-badge">2</span>
                        <div>
                            <div class="showcase-card-title">Catat Data Awal (Baseline)</div>
                            <div class="showcase-card-desc">Tekanan darah &amp; obat awal sebelum memulai kelas</div>
                        </div>
                    </div>
                    <div class="showcase-card justify-content-start">
                        <span class="step-badge">3</span>
                        <div>
                            <div class="showcase-card-title">Ikuti Kelas &amp; Pantau Rapor</div>
                            <div class="showcase-card-desc">Belajar bertahap 6 bulan &amp; pantau grafik 12 bulan</div>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
    </main>
</body>

</html>
