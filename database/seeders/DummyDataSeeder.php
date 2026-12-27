<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleRead;
use App\Models\CatatanTekananDarah;
use App\Models\DetailObatPengingat;
use App\Models\Download;
use App\Models\DownloadRead;
use App\Models\Faq;
use App\Models\News;
use App\Models\PengingatObat;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\WhatsappLog;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DummyDataSeeder extends Seeder
{
    private const TOTAL_PER_CONTENT = 150;

    public function run(): void
    {
        $now = Carbon::now('Asia/Jakarta');

        $this->command?->info('Memulai seeding data dummy 1 tahun (Konten Publik 150/modul + 3 Pasien QA)...');

        $articleIds = $this->seedArticles($now);
        $this->seedFaqs($now);
        $downloadIds = $this->seedDownloads($now);
        $this->seedNews($now);
        $this->seedTestimonials($now);
        $this->seedQaPatientsOneYear($now, $articleIds, $downloadIds);

        $this->command?->info('Seeding selesai! Semua data dummy 1 tahun berhasil disiapkan.');
    }

    private function seedArticles(Carbon $now): array
    {
        $kehamilanTopics = [
            'Mengenal Preeklamsia Sejak Dini pada Ibu Hamil',
            'Panduan Pola Makan Rendah Garam Selama Kehamilan',
            'Tanda Bahaya Tekanan Darah Tinggi di Trimester Ketiga',
            'Pentingnya Kalsium dan Asam Folat untuk Ibu Hamil Hipertensi',
            'Aktivitas Fisik Aman bagi Ibu Hamil dengan Tekanan Darah Tinggi',
            'Cara Memantau Tekanan Darah Mandiri di Rumah Saat Hamil',
            'Mengelola Stres dan Kualitas Tidur Selama Masa Kehamilan',
            'Peran Keluarga dalam Mendampingi Ibu Hamil dengan Hipertensi',
            'Jadwal Kontrol ANC Rutin untuk Pencegahan Komplikasi Kehamilan',
            'Memahami Perbedaan Hipertensi Gestasional dan Preeklamsia',
        ];

        $nonKehamilanTopics = [
            'Kepatuhan Minum Obat Antihipertensi untuk Mencegah Stroke',
            'Diet DASH: Panduan Praktis Menurunkan Tekanan Darah Alami',
            'Mengapa Hipertensi Disebut Silent Killer dan Cara Deteksinya',
            'Tips Mengurangi Asupan Natrium pada Masakan Sehari-hari',
            'Olahraga Aerobik Ringan yang Efektif Menstabilkan Tensi',
            'Cara Membaca Hasil Pengukuran Sistol dan Diastol dengan Benar',
            'Efek Samping Umum Obat Hipertensi dan Kapan Harus Konsultasi',
            'Hubungan Kualitas Tidur, Kopi, dan Lonjakan Tekanan Darah',
            'Manajemen Stres untuk Menjaga Kesehatan Jantung dan Pembuluh Darah',
            'Panduan Kontrol Rutin di Puskesmas bagi Penyandang Hipertensi',
        ];

        $kehamilanCategories = ['Preeklamsia', 'Nutrisi Kehamilan', 'Edukasi Ibu Hamil', 'Pemantauan Rutin', 'Gaya Hidup Sehat'];
        $nonKehamilanCategories = ['Terapi Obat', 'Diet DASH', 'Edukasi Hipertensi', 'Olahraga & Aktivitas', 'Manajemen Stres'];
        $authors = ['Tim Farmasi Klik Farmasi', 'apt. Rina Kusuma, S.Farm', 'dr. Hendra Pratama', 'apt. Nadia Putri, M.Clin.Pharm', 'Tim Edukasi Puskesmas'];
        $kehamilanImages = ['articles/dummy-kehamilan-1.jpg', 'articles/dummy-kehamilan-2.jpg'];
        $nonKehamilanImages = ['articles/dummy-non-kehamilan-1.jpg', 'articles/dummy-non-kehamilan-2.jpg'];

        $articleIds = [];

        for ($i = 1; $i <= self::TOTAL_PER_CONTENT; $i++) {
            $isKehamilan = $i <= 75;
            $idx = $isKehamilan ? $i : ($i - 75);
            $topics = $isKehamilan ? $kehamilanTopics : $nonKehamilanTopics;
            $categories = $isKehamilan ? $kehamilanCategories : $nonKehamilanCategories;

            $baseTitle = $topics[($idx - 1) % count($topics)];
            $title = "{$baseTitle} (Edisi #{$i})";
            $slug = Str::slug($title);
            $daysAgo = (int) floor((self::TOTAL_PER_CONTENT - $i) * (365 / self::TOTAL_PER_CONTENT));
            $timestamp = $now->copy()->subDays($daysAgo)->setTime(8 + ($i % 10), ($i * 7) % 60);

            $content = "<p><strong>{$title}</strong> merupakan bagian dari seri edukasi kesehatan Klik Farmasi untuk membantu pasien memahami pengelolaan hipertensi secara aman dan berkelanjutan.</p>"
                . "<p>Pemantauan tekanan darah secara berkala, kepatuhan terhadap jadwal minum obat, serta penerapan gaya hidup sehat terbukti secara klinis membantu menurunkan risiko komplikasi kardiovaskular.</p>"
                . "<h4>Langkah Praktis yang Dianjurkan:</h4>"
                . "<ul>"
                . "<li>Catat tekanan darah secara rutin minimal 2–3 kali per minggu pada jam yang sama.</li>"
                . "<li>Batasi konsumsi garam dapur maksimal 1 sendok teh per hari serta perbanyak sayur dan buah.</li>"
                . "<li>Minum obat atau suplemen sesuai anjuran dokter dan apoteker tanpa menghentikan dosis secara sepihak.</li>"
                . "<li>Segera konsultasikan ke tenaga kesehatan di puskesmas apabila tekanan darah mencapai ≥140/90 mmHg atau muncul keluhan pusing berat.</li>"
                . "</ul>"
                . "<p>Dengan dukungan pengingat minum obat Klik Farmasi, pasien dapat menjaga konsistensi terapi sepanjang tahun.</p>";

            $article = Article::updateOrCreate(
                ['slug' => $slug],
                [
                    'category' => $categories[($idx - 1) % count($categories)],
                    'article_type' => $isKehamilan ? 'kehamilan' : 'non-kehamilan',
                    'title' => $title,
                    'content' => $content,
                    'author' => $authors[($i - 1) % count($authors)],
                    'published_at' => $timestamp,
                    'image' => $isKehamilan
                        ? $kehamilanImages[($idx - 1) % count($kehamilanImages)]
                        : $nonKehamilanImages[($idx - 1) % count($nonKehamilanImages)],
                    'views' => 0,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]
            );

            $articleIds[] = $article->id;
        }

        $this->command?->info('  ✓ 150 Artikel (75 kehamilan, 75 non-kehamilan)');

        return $articleIds;
    }

    private function seedFaqs(Carbon $now): void
    {
        $kehamilanQuestions = [
            'Apakah tekanan darah 135/85 mmHg saat hamil sudah termasuk berbahaya?',
            'Kapan ibu hamil perlu mulai mengonsumsi suplemen kalsium untuk mencegah preeklamsia?',
            'Apakah aman mengonsumsi obat penurun tekanan darah selama masa kehamilan?',
            'Gejala apa saja yang menandakan preeklamsia harus segera diperiksa ke IGD?',
            'Seberapa sering ibu hamil dengan riwayat hipertensi harus cek tensi di rumah?',
            'Apakah kaki bengkak saat hamil selalu disebabkan oleh tekanan darah tinggi?',
            'Makanan apa saja yang sebaiknya dihindari oleh ibu hamil dengan hipertensi?',
            'Apakah olahraga jalan santai aman dilakukan oleh ibu hamil yang tensinya tinggi?',
            'Bagaimana cara membedakan sakit kepala biasa dengan tanda bahaya hipertensi kehamilan?',
            'Apakah hipertensi saat hamil akan hilang dengan sendirinya setelah melahirkan?',
        ];

        $nonKehamilanQuestions = [
            'Bolehkah berhenti minum obat hipertensi jika tekanan darah sudah kembali normal?',
            'Apa yang harus dilakukan jika lupa minum obat hipertensi di jadwal pagi?',
            'Kapan waktu terbaik untuk mengukur tekanan darah agar hasilnya akurat?',
            'Apakah penderita hipertensi masih boleh minum kopi atau teh setiap hari?',
            'Berapa batas aman konsumsi garam harian bagi penderita tekanan darah tinggi?',
            'Apakah obat antihipertensi aman dikonsumsi dalam jangka panjang terhadap ginjal?',
            'Mengapa tekanan darah sering lebih tinggi saat diperiksa di klinik dibanding di rumah?',
            'Berapa lama olahraga yang dianjurkan per minggu untuk membantu menurunkan tensi?',
            'Apakah penderita hipertensi boleh mengonsumsi obat flu atau pereda nyeri bebas?',
            'Kapan pasien hipertensi perlu segera datang ke fasilitas kesehatan terdekat?',
        ];

        for ($i = 1; $i <= self::TOTAL_PER_CONTENT; $i++) {
            $isKehamilan = $i <= 75;
            $idx = $isKehamilan ? $i : ($i - 75);
            $pool = $isKehamilan ? $kehamilanQuestions : $nonKehamilanQuestions;
            $question = $pool[($idx - 1) % count($pool)] . " (Topik #{$i})";
            $daysAgo = (int) floor((self::TOTAL_PER_CONTENT - $i) * (365 / self::TOTAL_PER_CONTENT));
            $timestamp = $now->copy()->subDays($daysAgo)->setTime(9, $i % 60);

            $answer = $isKehamilan
                ? "<p>Pada ibu hamil, pemantauan tekanan darah sangat penting dilakukan secara teratur. Konsultasikan setiap perubahan hasil tensi dengan bidan, dokter kandungan, atau apoteker di puskesmas agar terapi dan suplemen tetap aman bagi ibu maupun janin.</p>"
                : "<p>Pengelolaan hipertensi membutuhkan kedisiplinan jangka panjang. Tetap konsumsi obat sesuai resep dokter, kurangi makanan tinggi natrium, catat tekanan darah secara rutin di dashboard Klik Farmasi, dan kontrol berkala ke puskesmas.</p>";

            Faq::updateOrCreate(
                ['question' => $question],
                [
                    'category' => $isKehamilan ? 'Hipertensi Kehamilan' : 'Hipertensi Non-Kehamilan',
                    'answer' => $answer,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]
            );
        }

        $this->command?->info('  ✓ 150 Tanya Jawab / FAQ (75 kehamilan, 75 non-kehamilan)');
    }

    private function seedDownloads(Carbon $now): array
    {
        $templates = [
            'Leaflet Panduan Diet DASH untuk Penderita Hipertensi',
            'Buku Saku Pemantauan Tekanan Darah Ibu Hamil',
            'Checklist Harian Kepatuhan Minum Obat Antihipertensi',
            'Poster Mengenali Tanda Bahaya Preeklamsia di Rumah',
            'Panduan Menu Rendah Garam Keluarga Sehat',
            'Formulir Catatan Tekanan Darah Mandiri Bulanan',
            'Infografis Cara Mengukur Tensi yang Benar dengan Tensimeter Digital',
            'Modul Edukasi Aktivitas Fisik Aman bagi Lansia Hipertensi',
            'Panduan Interaksi Obat Hipertensi dan Suplemen Kehamilan',
            'E-Booklet Pencegahan Komplikasi Stroke dan Penyakit Jantung',
        ];

        $downloadImages = ['downloads/dummy-unduhan-1.jpg', 'downloads/dummy-unduhan-2.jpg'];
        $downloadIds = [];

        for ($i = 1; $i <= self::TOTAL_PER_CONTENT; $i++) {
            $title = $templates[($i - 1) % count($templates)] . " - Seri #{$i}";
            $daysAgo = (int) floor((self::TOTAL_PER_CONTENT - $i) * (365 / self::TOTAL_PER_CONTENT));
            $timestamp = $now->copy()->subDays($daysAgo)->setTime(10, $i % 60);

            $download = Download::updateOrCreate(
                ['title' => $title],
                [
                    'description' => "Materi edukasi resmi Klik Farmasi seri #{$i} dalam format PDF siap cetak untuk membantu pasien dan keluarga memahami pengendalian hipertensi secara praktis.",
                    'image' => $downloadImages[($i - 1) % count($downloadImages)],
                    'file_link' => "https://klikfarmasi.id/materi-edukasi/dokumen-{$i}.pdf",
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]
            );

            $downloadIds[] = $download->id;
        }

        $this->command?->info('  ✓ 150 Materi Unduhan');

        return $downloadIds;
    }

    private function seedNews(Carbon $now): void
    {
        $headlines = [
            'Puskesmas Perkuat Program Pemantauan Hipertensi Berbasis Digital',
            'Edukasi Diet Rendah Garam Digelar Serentak di Wilayah Sleman dan Yogyakarta',
            'Kepatuhan Minum Obat Pasien Hipertensi Meningkat Melalui Pengingat WhatsApp',
            'Skrining Tekanan Darah Gratis bagi Ibu Hamil dan Lansia di Puskesmas',
            'Pelatihan Apoteker untuk Pendampingan Terapi Hipertensi Terpadu',
            'Kampanye Cerdik: Cek Kesehatan Rutin untuk Cegah Hipertensi Dini',
            'Kolaborasi Tenaga Kesehatan dan Kader Posyandu dalam Deteksi Preeklamsia',
            'Tips Menjaga Tekanan Darah Tetap Stabil Saat Perubahan Cuaca',
            'Workshop Pengukuran Tensi Mandiri di Rumah bagi Keluarga Pasien',
            'Laporan Tahunan Peningkatan Kesadaran Pengendalian Hipertensi Masyarakat',
        ];

        $sources = [
            'Kemenkes RI',
            'Dinas Kesehatan Sleman',
            'Dinas Kesehatan Kota Yogyakarta',
            'Puskesmas Kalasan',
            'Puskesmas Godean 2',
            'Puskesmas Umbulharjo',
            'Klik Farmasi News',
        ];

        for ($i = 1; $i <= self::TOTAL_PER_CONTENT; $i++) {
            $title = $headlines[($i - 1) % count($headlines)] . " (#{$i})";
            $daysAgo = (int) floor((self::TOTAL_PER_CONTENT - $i) * (365 / self::TOTAL_PER_CONTENT));
            $timestamp = $now->copy()->subDays($daysAgo)->setTime(11, $i % 60);

            News::updateOrCreate(
                ['title' => $title],
                [
                    'source' => $sources[($i - 1) % count($sources)],
                    'link' => "https://klikfarmasi.id/berita/edisi-{$i}",
                    'published_at' => $timestamp,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]
            );
        }

        $this->command?->info('  ✓ 150 Berita Kesehatan');
    }

    private function seedTestimonials(Carbon $now): void
    {
        $firstNames = ['Siti', 'Budi', 'Dewi', 'Ahmad', 'Ratna', 'Hendra', 'Lestari', 'Agus', 'Wulan', 'Slamet', 'Rina', 'Joko', 'Endah', 'Wahyu', 'Yuni'];
        $lastNames = ['Aminah', 'Santoso', 'Sartika', 'Wijaya', 'Sari', 'Pratama', 'Ningsih', 'Setiawan', 'Handayani', 'Raharjo'];
        $quotes = [
            'Pengingat WhatsApp dari Klik Farmasi sangat membantu saya tidak pernah lupa minum obat darah tinggi setiap pagi.',
            'Grafik tekanan darahnya mudah dipahami, jadi saat kontrol ke puskesmas dokter langsung bisa melihat riwayat saya.',
            'Artikel tentang hipertensi kehamilan sangat menenangkan dan mudah diterapkan di rumah sehari-hari.',
            'Sejak rutin mencatat tensi di Klik Farmasi, tekanan darah saya jauh lebih terkontrol dalam beberapa bulan terakhir.',
            'Fitur unduhan materi edukasinya praktis untuk dibagikan ke keluarga agar sama-sama menjaga pola makan.',
            'Notifikasi jadwal suplemen kehamilan sangat membantu di tengah kesibukan sehari-hari.',
            'Laporan PDF tekanan darah sangat rapi dan memudahkan saya saat konsultasi rutin dengan apoteker puskesmas.',
            'Tanya jawab di website ini menjawab banyak kekhawatiran saya mengenai aturan minum obat antihipertensi.',
        ];

        for ($i = 1; $i <= self::TOTAL_PER_CONTENT; $i++) {
            $name = $firstNames[($i - 1) % count($firstNames)] . ' ' . $lastNames[(int) floor(($i - 1) / 15) % count($lastNames)];
            $quote = $quotes[($i - 1) % count($quotes)] . " (Ulasan pasien #{$i})";
            $daysAgo = (int) floor((self::TOTAL_PER_CONTENT - $i) * (365 / self::TOTAL_PER_CONTENT));
            $timestamp = $now->copy()->subDays($daysAgo)->setTime(14, $i % 60);

            Testimonial::updateOrCreate(
                ['quote' => $quote],
                [
                    'name' => $name,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]
            );
        }

        $this->command?->info('  ✓ 150 Testimoni');
    }

    private function seedQaPatientsOneYear(Carbon $now, array $articleIds, array $downloadIds): void
    {
        $startYearAgo = $now->copy()->subDays(365);

        $patientsConfig = [
            [
                'email' => 'qa.pasien.kalasan@klikfarmasi.com',
                'name' => 'QA Pasien Kalasan',
                'nomor_hp' => '628333333331',
                'jenis_kelamin' => 'Perempuan',
                'usia' => 35,
                'puskesmas' => 'kalasan',
                // Membaik dari Stage 2 (148/94) ke Normal (116/76) selama 1 tahun
                'bp_start' => [148, 94],
                'bp_end' => [116, 76],
                'obats' => [
                    ['nama_obat' => 'Amlodipine 5mg', 'jumlah_obat' => '1 tablet', 'waktu_minum' => '08:00:00', 'suplemen' => null, 'status_obat' => 'aktif'],
                    ['nama_obat' => 'Captopril 25mg', 'jumlah_obat' => '1 tablet', 'waktu_minum' => '20:00:00', 'suplemen' => null, 'status_obat' => 'aktif'],
                ],
            ],
            [
                'email' => 'qa.pasien.godean@klikfarmasi.com',
                'name' => 'QA Pasien Godean 2',
                'nomor_hp' => '628333333332',
                'jenis_kelamin' => 'Perempuan',
                'usia' => 29,
                'puskesmas' => 'godean_2',
                // Khusus Godean 2: fokus suplemen kehamilan; berakhir di Hipertensi Stage 1 (134/84)
                'bp_start' => [124, 78],
                'bp_end' => [134, 84],
                'obats' => [
                    ['nama_obat' => '-', 'jumlah_obat' => '1 tablet', 'waktu_minum' => '08:00:00', 'suplemen' => 'Tablet Tambah Darah (Fe)', 'status_obat' => 'aktif'],
                    ['nama_obat' => '-', 'jumlah_obat' => '1 kaplet', 'waktu_minum' => '13:00:00', 'suplemen' => 'Kalsium Laktat 500mg', 'status_obat' => 'aktif'],
                    ['nama_obat' => '-', 'jumlah_obat' => '1 tablet', 'waktu_minum' => '20:00:00', 'suplemen' => 'Asam Folat 400mcg', 'status_obat' => 'aktif'],
                ],
            ],
            [
                'email' => 'qa.pasien.umbulharjo@klikfarmasi.com',
                'name' => 'QA Pasien Umbulharjo',
                'nomor_hp' => '628333333333',
                'jenis_kelamin' => 'Laki-laki',
                'usia' => 45,
                'puskesmas' => 'umbulharjo',
                // Fluktuatif tinggi; berakhir di Hipertensi Stage 2 (154/96)
                'bp_start' => [162, 100],
                'bp_end' => [154, 96],
                'obats' => [
                    ['nama_obat' => 'Amlodipine 10mg', 'jumlah_obat' => '1 tablet', 'waktu_minum' => '07:00:00', 'suplemen' => null, 'status_obat' => 'aktif'],
                    ['nama_obat' => 'Candesartan 8mg', 'jumlah_obat' => '1 tablet', 'waktu_minum' => '19:00:00', 'suplemen' => null, 'status_obat' => 'aktif'],
                    ['nama_obat' => 'Bisoprolol 5mg', 'jumlah_obat' => '1 tablet', 'waktu_minum' => '21:00:00', 'suplemen' => null, 'status_obat' => 'tidak_aktif'],
                ],
            ],
        ];

        foreach ($patientsConfig as $pIndex => $cfg) {
            $user = User::updateOrCreate(
                ['email' => $cfg['email']],
                [
                    'name' => $cfg['name'],
                    'nomor_hp' => $cfg['nomor_hp'],
                    'jenis_kelamin' => $cfg['jenis_kelamin'],
                    'usia' => $cfg['usia'],
                    'puskesmas' => $cfg['puskesmas'],
                    'role' => 'pasien',
                    'password' => Hash::make('password123'),
                ]
            );

            // Bersihkan data operasional lama milik pasien QA ini saja agar idempotent saat seed ulang
            WhatsappLog::where('user_id', $user->id)->delete();
            CatatanTekananDarah::where('user_id', $user->id)->delete();
            PengingatObat::where('user_id', $user->id)->delete();
            ArticleRead::where('user_id', $user->id)->delete();
            DownloadRead::where('user_id', $user->id)->delete();

            // 1. Pengingat Obat (mulai 1 tahun lalu)
            $pengingat = new PengingatObat([
                'user_id' => $user->id,
                'tekanan_darah' => $cfg['bp_start'][0] . '/' . $cfg['bp_start'][1],
                'tanggal_mulai' => $startYearAgo->toDateString(),
                'status' => 'aktif',
            ]);
            $pengingat->created_at = $startYearAgo;
            $pengingat->updated_at = $startYearAgo;
            $pengingat->save();

            // 2. Detail Obat / Suplemen
            $createdObats = [];
            foreach ($cfg['obats'] as $urutan => $obatCfg) {
                $obat = new DetailObatPengingat([
                    'pengingat_obat_id' => $pengingat->id,
                    'nama_obat' => $obatCfg['nama_obat'],
                    'jumlah_obat' => $obatCfg['jumlah_obat'],
                    'waktu_minum' => $obatCfg['waktu_minum'],
                    'suplemen' => $obatCfg['suplemen'],
                    'urutan' => $urutan + 1,
                    'status_obat' => $obatCfg['status_obat'],
                ]);
                $obat->created_at = $startYearAgo;
                $obat->updated_at = $now->copy()->subDays(5);
                $obat->save();
                $createdObats[] = $obat;
            }

            // 3. Catatan Tekanan Darah sepanjang 1 tahun (~122 catatan, setiap 3 hari)
            $bpRows = [];
            $stepDays = 3;
            $totalSteps = (int) floor(365 / $stepDays);

            for ($step = 0; $step <= $totalSteps; $step++) {
                $dayOffset = 365 - ($step * $stepDays);
                if ($dayOffset < 0) {
                    $dayOffset = 0;
                }

                $progress = $totalSteps > 0 ? ($step / $totalSteps) : 1;
                $recordedAt = $now->copy()->subDays($dayOffset)->setTime(7 + (($step + $pIndex) % 3), 15);

                // Variasi fluktuasi kecil deterministik (±4 mmHg), kecuali titik pertama & terakhir agar pasti sesuai target
                $wave = ($step === 0 || $step === $totalSteps) ? 0 : ((($step * 7 + $pIndex * 3) % 9) - 4);
                $sistol = (int) round($cfg['bp_start'][0] + ($cfg['bp_end'][0] - $cfg['bp_start'][0]) * $progress + $wave);
                $diastol = (int) round($cfg['bp_start'][1] + ($cfg['bp_end'][1] - $cfg['bp_start'][1]) * $progress + (int) round($wave / 2));

                $sistol = max(90, min(220, $sistol));
                $diastol = max(60, min(130, $diastol));

                $sumber = $step === 0
                    ? 'pengingat_awal'
                    : (($step % 10 === 0) ? 'admin_input' : 'input_harian');

                $bpRows[] = [
                    'user_id' => $user->id,
                    'pengingat_obat_id' => $step === 0 ? $pengingat->id : null,
                    'sistol' => $sistol,
                    'diastol' => $diastol,
                    'sumber' => $sumber,
                    'created_at' => $recordedAt->format('Y-m-d H:i:s'),
                    'updated_at' => $recordedAt->format('Y-m-d H:i:s'),
                ];
            }

            foreach (array_chunk($bpRows, 100) as $chunk) {
                DB::table('catatan_tekanan_darah')->insert($chunk);
            }

            // 4. Riwayat WhatsappLog 1 tahun untuk setiap obat aktif (harian selama 365 hari)
            $waRows = [];
            foreach ($createdObats as $oIndex => $obat) {
                if ($obat->status_obat !== 'aktif') {
                    continue;
                }

                $displayName = $cfg['puskesmas'] === 'godean_2'
                    ? ($obat->suplemen ?: $obat->nama_obat)
                    : $obat->nama_obat;

                [$hour, $minute] = explode(':', $obat->waktu_minum);

                for ($d = 365; $d >= 0; $d--) {
                    $sentAt = $now->copy()->subDays($d)->setTime((int) $hour, (int) $minute, 0);
                    // ~88% sent, ~12% failed (deterministik)
                    $isFailed = (($d + $oIndex * 5 + $pIndex * 3) % 9 === 0);

                    $waRows[] = [
                        'user_id' => $user->id,
                        'detail_obat_id' => $obat->id,
                        'jenis_pesan' => 'pengingat_obat',
                        'pesan' => "Pengingat Klik Farmasi: Waktunya minum {$displayName} ({$obat->jumlah_obat}).",
                        'status' => $isFailed ? 'failed' : 'sent',
                        'response_message' => $isFailed ? 'Timeout gateway simulasi' : 'OK (dummy 1 tahun)',
                        'created_at' => $sentAt->format('Y-m-d H:i:s'),
                        'updated_at' => $sentAt->format('Y-m-d H:i:s'),
                    ];
                }
            }

            foreach (array_chunk($waRows, 250) as $chunk) {
                DB::table('whatsapp_logs')->insert($chunk);
            }

            // 5. Riwayat baca artikel (30 artikel/pasien) & unduhan (20 unduhan/pasien)
            $sampleArticles = array_slice($articleIds, $pIndex * 10, 30);
            $articleReadRows = [];
            foreach ($sampleArticles as $aIdx => $articleId) {
                $readTime = $now->copy()->subDays(($aIdx * 11) % 360);
                $articleReadRows[] = [
                    'article_id' => $articleId,
                    'user_id' => $user->id,
                    'access_count' => 1 + (($aIdx + $pIndex) % 6),
                    'created_at' => $readTime->format('Y-m-d H:i:s'),
                    'updated_at' => $readTime->format('Y-m-d H:i:s'),
                ];
            }
            DB::table('article_reads')->insert($articleReadRows);

            $sampleDownloads = array_slice($downloadIds, $pIndex * 10, 20);
            $downloadReadRows = [];
            foreach ($sampleDownloads as $dIdx => $downloadId) {
                $dlTime = $now->copy()->subDays(($dIdx * 15) % 360);
                $downloadReadRows[] = [
                    'download_id' => $downloadId,
                    'user_id' => $user->id,
                    'access_count' => 1 + (($dIdx + $pIndex) % 5),
                    'created_at' => $dlTime->format('Y-m-d H:i:s'),
                    'updated_at' => $dlTime->format('Y-m-d H:i:s'),
                ];
            }
            DB::table('download_reads')->insert($downloadReadRows);
        }

        $this->command?->info('  ✓ Data 1 tahun untuk 3 Pasien QA (Pengingat, Obat/Suplemen, ~122 TD/pasien, Log WA 365 hari, Views Artikel & Unduhan)');
    }
}
