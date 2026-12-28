@extends('layouts.medicio')

@section('title', 'Tim Pengelola — Klik Farmasi')
@section('description', 'Kenali tim pengelola Klik Farmasi dari Program Studi S1 Farmasi Universitas Alma Ata: dosen pembimbing, programmer, dan tim mahasiswa farmasi.')

@section('content')
    @php
        $coreTeam = [
            [
                'name' => 'apt. Nurul Kusumawardani, M.Farm',
                'role' => 'Dosen Pembimbing I',
                'sub' => 'Program Studi S1 Farmasi UAA',
                'photo' => 'assets/tim/opt/nurul.webp',
                'linkedin' => 'https://www.linkedin.com/in/nurul-kusumawardani-3623b2135/',
                'email' => 'nurul.kusumawardani@almaata.ac.id',
            ],
            [
                'name' => 'apt. Danang Prasetyaning Amukti, M.Farm',
                'role' => 'Dosen Pembimbing II',
                'sub' => 'Program Studi S1 Farmasi UAA',
                'photo' => 'assets/tim/opt/danang.webp',
                'linkedin' => 'https://www.linkedin.com/in/danang-prasetya-a48076173/',
                'email' => 'danangpa@almaata.ac.id',
            ],
            [
                'name' => 'Aizan Syalim, S.Kom',
                'role' => 'Programmer Website',
                'sub' => 'Pengembang Sistem Klik Farmasi',
                'photo' => 'assets/tim/opt/aizan.webp',
                'instagram' => 'https://www.instagram.com/zansylm/',
                'email' => 'aizansyalim25@gmail.com',
            ],
        ];

        $students = [
            ['name' => 'Abdi Sugeng Pangestu', 'id' => '220500396', 'photo' => 'assets/tim/opt/abdi.webp'],
            ['name' => 'Zona Aulia Nafaza', 'id' => '220500571', 'photo' => 'assets/tim/opt/zona.webp'],
            ['name' => 'Luri Pijria Diningsih', 'id' => '220500534', 'photo' => 'assets/tim/opt/luri.webp'],
            ['name' => 'Desti Nadia', 'id' => '220500420', 'photo' => 'assets/tim/opt/desti.webp'],
            ['name' => 'Yulia Mita Widyaningrum', 'id' => '220500511', 'photo' => 'assets/tim/opt/yulia.webp'],
            ['name' => 'Febby Trianingsih', 'id' => '220500526', 'photo' => 'assets/tim/opt/febby.webp'],
            ['name' => 'Adinda Putri Ibdaniya', 'id' => '220500402', 'photo' => 'assets/tim/opt/adinda.webp'],
            ['name' => 'Enzelika', 'id' => '220500429', 'photo' => 'assets/tim/opt/enzelika.webp'],
            ['name' => 'Nia Uswatun Khasanah', 'id' => '220500470', 'photo' => 'assets/tim/opt/nia.webp'],
            ['name' => 'Camelia Rohayya C. Barus', 'id' => '210500345', 'photo' => 'assets/tim/opt/camelia.webp'],
            ['name' => 'Deswita Vira Adzani', 'id' => '220500421', 'photo' => 'assets/tim/opt/deswita.webp'],
            ['name' => 'Elda Samsudin', 'id' => '220500428', 'photo' => 'assets/tim/opt/elda.webp'],
        ];
    @endphp

    {{-- 1. Header Editorial --}}
    <section class="kp-page-head">
        <div class="container">
            <nav class="kp-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('beranda') }}">Beranda</a>
                <span>/</span>
                <span>Tim Pengelola</span>
            </nav>

            <span class="kp-eyebrow">Program Studi S1 Farmasi &bull; Universitas Alma Ata</span>
            <h1>Tim Pengelola Klik Farmasi</h1>
            <p>Kolaborasi dosen pembimbing, pengembang sistem, dan mahasiswa farmasi dalam menghadirkan pendampingan hipertensi berbasis keluarga bersama puskesmas mitra.</p>

            <div class="kp-stat-strip">
                <div class="item"><strong>2</strong><span>Dosen Pembimbing</span></div>
                <div class="item"><strong>1</strong><span>Programmer Sistem</span></div>
                <div class="item"><strong>12</strong><span>Mahasiswa Farmasi</span></div>
            </div>
        </div>
    </section>

    {{-- 2. Tim Inti & Pembimbing --}}
    <section class="kp-section" style="padding: 56px 0;">
        <div class="container">
            <div class="kp-head">
                <span class="kp-eyebrow">Pembimbing &amp; Pengembang</span>
                <h2 class="kp-h2">Tim Inti Program</h2>
                <p class="kp-sub mb-0">Para pendamping akademik, praktisi farmasi klinis, dan pengembang platform digital Klik Farmasi.</p>
            </div>

            <div class="row gy-4">
                @foreach ($coreTeam as $member)
                    <div class="col-lg-4 col-md-6">
                        <article class="kp-team-card">
                            <div class="kp-team-photo" onclick="openKpLightbox('{{ asset($member['photo']) }}', @js($member['name']))">
                                <img src="{{ asset($member['photo']) }}"
                                     alt="{{ $member['name'] }}"
                                     width="480" height="600"
                                     loading="{{ $loop->first ? 'eager' : 'lazy' }}" decoding="async">
                            </div>
                            <div class="kp-team-body">
                                <div class="kp-team-role">{{ $member['role'] }}</div>
                                <div class="kp-team-name">{{ $member['name'] }}</div>
                                <div class="kp-team-sub">{{ $member['sub'] }}</div>
                                <div class="kp-team-links">
                                    @if (!empty($member['linkedin']))
                                        <a href="{{ $member['linkedin'] }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn {{ $member['name'] }}" title="LinkedIn">
                                            <i class="bi bi-linkedin"></i>
                                        </a>
                                    @endif
                                    @if (!empty($member['instagram']))
                                        <a href="{{ $member['instagram'] }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram {{ $member['name'] }}" title="Instagram">
                                            <i class="bi bi-instagram"></i>
                                        </a>
                                    @endif
                                    @if (!empty($member['email']))
                                        <a href="mailto:{{ $member['email'] }}" aria-label="Email {{ $member['name'] }}" title="Email">
                                            <i class="bi bi-envelope"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. Tim Mahasiswa Farmasi --}}
    <section class="kp-section kp-section-white" style="padding: 56px 0;">
        <div class="container">
            <div class="kp-head">
                <span class="kp-eyebrow">Kontributor &amp; Peneliti</span>
                <h2 class="kp-h2">Tim Mahasiswa Farmasi</h2>
                <p class="kp-sub mb-0">Mahasiswa S1 Farmasi Universitas Alma Ata yang aktif menyusun materi edukasi dan mendampingi pasien di lapangan.</p>
            </div>

            <div class="row gy-4">
                @foreach ($students as $student)
                    <div class="col-xl-3 col-lg-4 col-md-6 col-6">
                        <article class="kp-team-card">
                            <div class="kp-team-photo" onclick="openKpLightbox('{{ asset($student['photo']) }}', @js($student['name']))">
                                <img src="{{ asset($student['photo']) }}"
                                     alt="{{ $student['name'] }}"
                                     width="480" height="600"
                                     loading="lazy" decoding="async">
                            </div>
                            <div class="kp-team-body">
                                <div class="kp-team-name" style="font-size: 0.94rem;">{{ $student['name'] }}</div>
                                <div class="kp-team-sub">NIM {{ $student['id'] }}</div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Dokumentasi Kegiatan (Pita Navy + CSS Horizontal Filmstrip, 0 KB Vendor JS) --}}
    <section class="kp-section kp-program" style="padding: 64px 0;">
        <div class="container">
            <div class="kp-filmstrip-head">
                <div>
                    <span class="kp-eyebrow">Dokumentasi Lapangan</span>
                    <h2 class="kp-h2 mb-1">Kegiatan Edukasi &amp; Pendampingan</h2>
                    <p class="kp-sub mb-0">Geser ke samping atau klik foto untuk memperbesar dokumentasi kegiatan tim bersama masyarakat.</p>
                </div>
                <div class="kp-filmstrip-nav">
                    <button type="button" onclick="scrollKpFilmstrip(-340)" aria-label="Geser kiri">
                        <i class="bi bi-arrow-left"></i>
                    </button>
                    <button type="button" onclick="scrollKpFilmstrip(340)" aria-label="Geser kanan">
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>

            <div id="kpFilmstrip" class="kp-filmstrip">
                @for ($docIdx = 1; $docIdx <= 20; $docIdx++)
                    @php $docUrl = asset('assets/gallery/opt/dokumentasi-' . $docIdx . '.webp'); @endphp
                    <div class="kp-filmstrip-item" onclick="openKpLightbox('{{ $docUrl }}', 'Dokumentasi Kegiatan {{ $docIdx }}')">
                        <img src="{{ $docUrl }}"
                             alt="Dokumentasi Kegiatan {{ $docIdx }}"
                             width="720" height="480"
                             loading="lazy" decoding="async">
                    </div>
                @endfor
            </div>
        </div>
    </section>

    {{-- 5. Pita Kolaborasi --}}
    <section class="kp-cta">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-lg-7">
                    <h2>Ingin berkolaborasi bersama Klik Farmasi?</h2>
                    <p>Hubungi pembimbing atau admin kami untuk kerja sama penelitian, pengabdian masyarakat, atau kemitraan puskesmas.</p>
                </div>
                <div class="col-lg-5">
                    <div class="kp-cta-actions">
                        <a href="mailto:nurul.kusumawardani@almaata.ac.id" class="kp-btn kp-btn-light">Email Pembimbing</a>
                        <a href="https://wa.me/6287739981693" target="_blank" rel="noopener noreferrer" class="kp-btn kp-btn-ghost-light">
                            <i class="bi bi-whatsapp"></i> WhatsApp Tim
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Plain Lightbox --}}
    <div id="kpLightbox" class="kp-lightbox" role="dialog" aria-modal="true" aria-hidden="true">
        <button type="button" class="kp-lightbox-close" onclick="closeKpLightbox()" aria-label="Tutup">&times;</button>
        <img id="kpLightboxImg" src="" alt="">
    </div>
@endsection

@push('scripts')
    <script>
        function scrollKpFilmstrip(offset) {
            const el = document.getElementById('kpFilmstrip');
            if (el) el.scrollBy({ left: offset, behavior: 'smooth' });
        }
        function openKpLightbox(src, alt) {
            const box = document.getElementById('kpLightbox');
            const img = document.getElementById('kpLightboxImg');
            if (!box || !img) return;
            img.src = src;
            img.alt = alt || 'Foto tim Klik Farmasi';
            box.classList.add('is-open');
            box.setAttribute('aria-hidden', 'false');
        }
        function closeKpLightbox() {
            const box = document.getElementById('kpLightbox');
            if (!box) return;
            box.classList.remove('is-open');
            box.setAttribute('aria-hidden', 'true');
        }
        document.getElementById('kpLightbox')?.addEventListener('click', function(e) {
            if (e.target === this) closeKpLightbox();
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeKpLightbox();
        });
    </script>
@endpush
