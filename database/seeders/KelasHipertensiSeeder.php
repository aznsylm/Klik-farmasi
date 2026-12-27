<?php

namespace Database\Seeders;

use App\Models\KelasMonth;
use App\Models\KelasWeek;
use Illuminate\Database\Seeder;

class KelasHipertensiSeeder extends Seeder
{
    public function run(): void
    {
        $defaultQuiz = [
            [
                'key' => 'a1',
                'question' => 'Bila pasien merasa sehat dan tidak pusing, apakah obat hipertensi boleh langsung dihentikan?',
                'options' => [
                    'a' => 'Boleh dihentikan sementara sampai pusing lagi',
                    'b' => 'Tidak boleh, obat tetap diminum rutin sesuai aturan dokter',
                ],
                'correct' => 'b',
                'points' => 40,
            ],
            [
                'key' => 'a2',
                'question' => 'Jika mengonsumsi TOGA/herbal terverifikasi bersama obat tensi, berapa jeda waktu amannya?',
                'options' => [
                    'a' => 'Diminum bersamaan agar lebih praktis',
                    'b' => 'Diberi jeda minimal 2 jam dan dikonsultasikan ke apoteker',
                ],
                'correct' => 'b',
                'points' => 40,
            ],
            [
                'key' => 'a3',
                'question' => 'Bagaimana keteraturan keluarga mendampingi pasien minum obat selama bulan ini?',
                'options' => [
                    'a' => 'Rutin Setiap Hari',
                    'b' => 'Masih Kadang Lupa',
                ],
                'correct' => 'a',
                'points' => 20,
            ],
        ];

        $months = [
            [
                'month_number' => 1,
                'label' => 'Bulan 1',
                'title' => 'Membangun Kesadaran',
                'cadence' => '4 Minggu',
                'weeks' => [
                    [
                        'week_code' => 'm1w1',
                        'urutan' => 1,
                        'label' => 'Minggu ke-1',
                        'is_warmup' => true,
                        'title' => 'Kenali Hipertensi & Angka Tekanan Darah Keluarga',
                        'schedule' => ['poster' => 'Hari ke-1 • 2 mnt', 'qna' => 'Hari ke-4 • 2 mnt', 'video' => 'Hari ke-7 • 3 mnt'],
                        'posters' => [
                            [
                                'icon' => 'heart',
                                'title' => 'Kenali Hipertensi Si Pembunuh Senyap',
                                'msg' => 'Hipertensi sering tidak menimbulkan gejala pusing atau tengkuk kaku, namun diam-diam membebani pembuluh darah.',
                                'points' => ['Tidak terasa sakit bukan berarti tensi normal', 'Cek tensi rutin meski badan terasa bugar', 'Deteksi dini melindungi keluarga'],
                            ],
                            [
                                'icon' => 'tensi',
                                'title' => 'Kenali Tekanan Darah Keluarga Anda',
                                'msg' => 'Target terkendali pasien hipertensi adalah di bawah 140/90 mmHg.',
                                'points' => ['Normal: < 120/80 mmHg', 'Target Terkendali: < 140/90 mmHg', 'Catat hasil ukur tensi secara rutin'],
                            ],
                        ],
                        'article' => null, // Pola Pemanasan: 3 langkah ringan tanpa artikel panjang
                        'qna' => [
                            'statement' => 'Kalau tidak pusing dan tidak pegal di tengkuk, berarti tekanan darah sedang normal.',
                            'correct' => 'MITOS',
                            'fact' => 'Hipertensi dijuluki pembunuh senyap karena mayoritas penderitanya tidak mengalami gejala. Satu-satunya cara memastikan tekanan darah normal adalah mengukur dengan tensimeter.',
                        ],
                        'video' => [
                            'title' => 'Video 1: Mengenal Hipertensi dan Arti Angka Tensi',
                            'duration' => '03:45',
                            'summary' => 'Penjelasan visual mengenai angka sistolik/diastolik dan pentingnya pemeriksaan rutin.',
                        ],
                    ],
                    [
                        'week_code' => 'm1w2',
                        'urutan' => 2,
                        'label' => 'Minggu ke-2',
                        'is_warmup' => false,
                        'title' => 'Akibat Hipertensi yang Dibiarkan pada Organ Vital',
                        'schedule' => ['poster' => 'Hari ke-1 • 2 mnt', 'article' => 'Hari ke-3 • 3 mnt', 'qna' => 'Hari ke-5 • 2 mnt', 'video' => 'Hari ke-7 • 4 mnt'],
                        'posters' => [
                            [
                                'icon' => 'organ',
                                'title' => 'Stroke, Jantung, Ginjal: Akibat Hipertensi yang Dibiarkan',
                                'msg' => 'Tekanan darah tinggi menahun memberi beban berat pada tiga organ vital: otak, jantung, dan ginjal.',
                                'points' => ['Otak: risiko stroke', 'Jantung: pembesaran otot jantung', 'Ginjal: penurunan fungsi penyaringan'],
                            ],
                        ],
                        'article' => [
                            'title' => 'Menjaga Otak, Jantung, dan Ginjal Dimulai dari Kepatuhan di Rumah',
                            'text' => 'Menurunkan tekanan darah sistolik 5–10 mmHg secara konsisten terbukti menekan risiko gangguan jantung dan stroke secara bermakna. Dukungan keluarga menjadi kunci utama keberhasilan terapi.',
                        ],
                        'qna' => [
                            'statement' => 'Minum obat hipertensi setiap hari justru merusak ginjal.',
                            'correct' => 'MITOS',
                            'fact' => 'Justru tekanan darah tinggi yang tidak terkendali adalah penyebab utama kerusakan ginjal. Obat hipertensi melindungi pembuluh darah halus di ginjal.',
                        ],
                        'video' => [
                            'title' => 'Video 2: Bagaimana Tensi Tinggi Memengaruhi Organ Vital?',
                            'duration' => '04:10',
                            'summary' => 'Animasi sederhana perbedaan pembuluh darah pada tensi terkendali dibandingkan tensi tinggi.',
                        ],
                    ],
                    [
                        'week_code' => 'm1w3',
                        'urutan' => 3,
                        'label' => 'Minggu ke-3',
                        'is_warmup' => false,
                        'title' => 'Mitos & Fakta Jamu pada Hipertensi',
                        'schedule' => ['poster' => 'Hari ke-1 • 2 mnt', 'article' => 'Hari ke-3 • 3 mnt', 'qna' => 'Hari ke-6 • 2 mnt'],
                        'posters' => [
                            [
                                'icon' => 'herbal',
                                'title' => 'Cukup Minum Jamu? Mitos & Fakta Hipertensi',
                                'msg' => 'Jamu dan tanaman obat bersifat pendamping, bukan pengganti obat antihipertensi yang diresepkan dokter.',
                                'points' => ['Bahan alami tetap punya zat aktif', 'Jangan hentikan obat Puskesmas demi jamu', 'Sampaikan herbal yang dipakai ke apoteker'],
                            ],
                        ],
                        'article' => [
                            'title' => 'Mengenal Praktik Etnomedisin yang Rasional di Tengah Masyarakat',
                            'text' => 'Klik-Farmasi menghargai tradisi jamu dan tanaman obat keluarga (TOGA) dengan membimbing keluarga memilih bahan yang jelas sumbernya, memberi jeda minimal 2 jam dari obat kimia, dan berkonsultasi ke apoteker.',
                        ],
                        'qna' => [
                            'statement' => 'Karena berasal dari tumbuhan alami, semua jamu pasti 100% aman diminum bersamaan dengan obat hipertensi.',
                            'correct' => 'MITOS',
                            'fact' => 'Tidak selalu. Beberapa herbal dapat memperkuat efek obat secara berlebihan hingga menyebabkan pusing/lemas. Beri jeda minimal 2 jam dan konsultasikan ke apoteker.',
                        ],
                        'video' => null,
                    ],
                    [
                        'week_code' => 'm1w4',
                        'urutan' => 4,
                        'label' => 'Minggu ke-4',
                        'is_warmup' => false,
                        'title' => 'Keluarga Garda Terdepan',
                        'schedule' => ['poster' => 'Hari ke-1 • 2 mnt', 'article' => 'Hari ke-3 • 3 mnt', 'qna' => 'Hari ke-5 • 2 mnt', 'video' => 'Hari ke-7 • 4 mnt'],
                        'posters' => [
                            [
                                'icon' => 'family',
                                'title' => 'Keluarga Garda Terdepan',
                                'msg' => 'Keterlibatan aktif keluarga terbukti membantu menurunkan tekanan darah lebih baik dibanding pasien berjuang sendirian.',
                                'points' => ['Ingatkan minum obat dengan hangat', 'Masak rendah garam untuk seluruh keluarga', 'Dampingi saat kontrol rutin di Puskesmas'],
                            ],
                        ],
                        'article' => [
                            'title' => '4 Dukungan Sederhana Keluarga yang Membuat Pasien Lebih Patuh',
                            'text' => 'Dukungan emosional, pengingat harian, penyiapan makanan rendah garam, dan pencatatan tensi bersama membuat pasien tidak merasa sendirian.',
                        ],
                        'qna' => [
                            'statement' => 'Dukungan aktif keluarga terbukti membantu menurunkan tekanan darah pasien lebih baik dibanding pasien berjuang sendirian.',
                            'correct' => 'FAKTA',
                            'fact' => 'Benar sekali! Bukti ilmiah menunjukkan intervensi berbasis dukungan keluarga memberikan penurunan tekanan darah sistolik yang lebih baik dibanding edukasi individu biasa.',
                        ],
                        'video' => [
                            'title' => 'Video 3: Kekuatan Dukungan Keluarga dalam Merawat Hipertensi',
                            'duration' => '04:05',
                            'summary' => 'Langkah komunikasi positif keluarga agar pasien merasa didampingi dengan penuh kasih.',
                        ],
                    ],
                ],
            ],
            [
                'month_number' => 2,
                'label' => 'Bulan 2',
                'title' => 'Menimbang Perubahan',
                'cadence' => '2 Periode',
                'weeks' => [
                    [
                        'week_code' => 'm2w1',
                        'urutan' => 1,
                        'label' => 'Minggu ke-5–6',
                        'is_warmup' => false,
                        'title' => 'Kendali Tensi & Menjawab Kekhawatiran Obat Jangka Panjang',
                        'schedule' => ['poster' => 'Hari ke-1 • 2 mnt', 'article' => 'Hari ke-3 • 3 mnt', 'qna' => 'Hari ke-5 • 2 mnt', 'video' => 'Hari ke-7 • 4 mnt'],
                        'posters' => [
                            [
                                'icon' => 'heart',
                                'title' => 'Pentingnya Mengendalikan Tekanan Darah',
                                'msg' => 'Bandingkan manfaat menjaga tensi terkendali hari ini dengan beban perawatan jika terjadi gangguan organ.',
                                'points' => ['Aktivitas tetap lancar & mandiri', 'Mencegah rawat inap berulang', 'Kualitas hidup keluarga terjaga'],
                            ],
                            [
                                'icon' => 'pill',
                                'title' => 'Minum Obat Seumur Hidup?',
                                'msg' => 'Obat hipertensi bukan menyebabkan ketergantungan, melainkan kebutuhan rutin menjaga tekanan darah stabil.',
                                'points' => ['Tensi stabil berkat kerja obat', 'Bukan kecanduan obat', 'Laporkan efek samping ringan ke apoteker'],
                            ],
                        ],
                        'article' => [
                            'title' => 'Mengenal Obat Hipertensi di Puskesmas & Cara Mengatasi Efek Samping Ringan',
                            'text' => 'Kenali Amlodipine, Captopril, dan Candesartan. Jika muncul batuk kering atau bengkak kaki ringan, jangan langsung stop obat—laporkan melalui fitur Pantau ESO agar apoteker dan dokter dapat menyesuaikannya.',
                        ],
                        'qna' => [
                            'statement' => 'Jika tekanan darah sudah turun menjadi 120/80 mmHg, obat sebaiknya langsung dihentikan agar tidak ketergantungan.',
                            'correct' => 'MITOS',
                            'fact' => 'Angka 120/80 mmHg tercapai justru karena obat sedang bekerja baik. Penyesuaian dosis hanya boleh dilakukan atas keputusan dokter.',
                        ],
                        'video' => [
                            'title' => 'Video 4: Apoteker Menjawab Kekhawatiran Minum Obat Jangka Panjang',
                            'duration' => '04:30',
                            'summary' => 'Penjelasan lugas mengenai keamanan obat hipertensi jangka panjang.',
                        ],
                    ],
                    [
                        'week_code' => 'm2w2',
                        'urutan' => 2,
                        'label' => 'Minggu ke-7–8',
                        'is_warmup' => false,
                        'title' => 'Herbal Berdampingan, Garam, & Peran Pendamping Minum Obat',
                        'schedule' => ['poster' => 'Hari ke-1 • 3 mnt', 'article' => 'Hari ke-3 • 3 mnt', 'qna' => 'Hari ke-5 • 2 mnt', 'video' => 'Hari ke-7 • 4 mnt'],
                        'posters' => [
                            [
                                'icon' => 'herbal',
                                'title' => 'Herbal atau Obat Kimia? Bisa Berdampingan Asal Tahu Aturannya',
                                'msg' => 'Terapi dokter tetap utama; herbal aman dapat mendampingi dengan aturan jeda minimal 2 jam.',
                                'points' => ['Obat dokter dosis terukur & utama', 'Jeda herbal ≥ 2 jam', 'Informasikan ke apoteker saat kontrol'],
                            ],
                            [
                                'icon' => 'salt',
                                'title' => 'Kenapa Garam Jadi Musuh?',
                                'msg' => 'Natrium berlebih menarik air ke pembuluh darah. Batas anjuran maksimal 1 sendok teh garam per hari.',
                                'points' => ['Kurangi ikan asin, kecap, mi instan', 'Perbanyak masakan segar & rempah', 'Cek label natrium kemasan'],
                            ],
                        ],
                        'article' => [
                            'title' => 'Aturan Emas Menggabungkan Obat Hipertensi dengan Herbal di Rumah',
                            'text' => 'Terapkan empat prinsip etnomedisin rasional: tidak mengganti obat resep, beri jeda minimal 2 jam, pantau keluhan pusing/lemas, dan catat seluruh herbal yang dipakai.',
                        ],
                        'qna' => [
                            'statement' => 'Asal tidak menambahkan garam dapur saat memasak, makanan sudah pasti rendah natrium.',
                            'correct' => 'MITOS',
                            'fact' => 'Belum tentu. Natrium tersembunyi banyak terdapat pada kecap, saus, penyedap rasa, kerupuk, dan lauk asin.',
                        ],
                        'video' => [
                            'title' => 'Video 5: Aturan Jeda 2 Jam Obat-Herbal & Strategi Pendamping Minum Obat',
                            'duration' => '04:40',
                            'summary' => 'Simulasi mengatur jam minum obat dan konsumsi TOGA secara aman di rumah.',
                        ],
                    ],
                ],
            ],
            [
                'month_number' => 3,
                'label' => 'Bulan 3',
                'title' => 'Siap Bertindak Bersama',
                'cadence' => '2 Periode',
                'weeks' => [
                    [
                        'week_code' => 'm3w1',
                        'urutan' => 1,
                        'label' => 'Minggu ke-9–10',
                        'is_warmup' => false,
                        'title' => 'Rencana 7 Hari, Cara Ukur Tensi Benar, & Dapur Rendah Garam',
                        'schedule' => ['poster' => 'Hari ke-1 • 3 mnt', 'article' => 'Hari ke-3 • 3 mnt', 'qna' => 'Hari ke-5 • 2 mnt', 'video' => 'Hari ke-7 • 4 mnt'],
                        'posters' => [
                            [
                                'icon' => 'calendar',
                                'title' => 'Rencana 7 Hari Pertama',
                                'msg' => 'Langkah awal terstruktur selama 7 hari untuk menata obat, jadwal makan, dan catatan tensi keluarga.',
                                'points' => ['Tempel jadwal minum obat', 'Siapkan kotak obat harian', 'Catat daftar obat & herbal di rumah'],
                            ],
                            [
                                'icon' => 'tensi',
                                'title' => 'Cara Mengukur Tensi yang Benar',
                                'msg' => 'Istirahat duduk tenang 5 menit, punggung bersandar, kaki menapak rata, manset sejajar jantung.',
                                'points' => ['Jangan bicara saat mengukur', 'Hindari kopi 30 menit sebelumnya', 'Ukur 2 kali jeda 2 menit'],
                            ],
                        ],
                        'article' => [
                            'title' => 'Panduan Lengkap Menyusun Rencana 7 Hari dan Mengukur Tensi Akurat',
                            'text' => 'Kesalahan posisi lengan atau mengobrol saat mengukur tensi bisa membuat angka meleset 10–15 mmHg. Gunakan tensimeter lengan atas yang terkalibrasi.',
                        ],
                        'qna' => [
                            'statement' => 'Mengukur tekanan darah sebaiknya dilakukan setelah duduk tenang 5 menit tanpa mengobrol.',
                            'correct' => 'FAKTA',
                            'fact' => 'Tepat sekali! Mengobrol atau kaki menyilang dapat menaikkan hasil secara semu. Duduk tegak tenang, lalu ukur dua kali dengan jeda 2 menit.',
                        ],
                        'video' => [
                            'title' => 'Video 6: Tutorial Praktik Mengukur Tekanan Darah yang Benar di Rumah',
                            'duration' => '04:15',
                            'summary' => 'Peragaan langsung pemasangan manset dan posisi duduk ideal.',
                        ],
                    ],
                    [
                        'week_code' => 'm3w2',
                        'urutan' => 2,
                        'label' => 'Minggu ke-11–12',
                        'is_warmup' => false,
                        'title' => 'Mengenal TOGA & Memilih Herbal Aman Berizin BPOM',
                        'schedule' => ['poster' => 'Hari ke-1 • 3 mnt', 'article' => 'Hari ke-3 • 3 mnt', 'qna' => 'Hari ke-5 • 2 mnt', 'video' => 'Hari ke-7 • 4 mnt'],
                        'posters' => [
                            [
                                'icon' => 'herbal',
                                'title' => 'Mengenal TOGA (Seledri, Mentimun, Daun Salam, Rosella)',
                                'msg' => 'Tanaman obat keluarga dapat dimanfaatkan secara wajar sebagai bagian pola hidup sehat, bukan pengganti obat dokter.',
                                'points' => ['Cuci bersih bahan TOGA segar', 'Gunakan takaran wajar', 'Beri jeda ≥ 2 jam dari obat tensi'],
                            ],
                            [
                                'icon' => 'bpom',
                                'title' => 'Memilih Herbal Aman (Cek BPOM, Jamu, OHT, Fitofarmaka)',
                                'msg' => 'Terapkan Cek KLIK (Kemasan, Label, Izin Edar BPOM, Kedaluwarsa) dan waspadai jamu BKO.',
                                'points' => ['Kenali logo Jamu, OHT, Fitofarmaka', 'Verifikasi di cekbpom.pom.go.id', 'Hindari klaim sembuh instan'],
                            ],
                        ],
                        'article' => [
                            'title' => 'Bedanya Jamu, OHT, dan Fitofarmaka serta Cara Cek Izin BPOM dari HP',
                            'text' => 'Pastikan produk herbal kemasan memiliki nomor izin edar BPOM (TR/HT/FF) dan hindari jamu serbuk tanpa label yang menjanjikan efek instan.',
                        ],
                        'qna' => [
                            'statement' => 'Jamu serbuk tanpa label izin edar yang efeknya langsung cespleng pasti lebih manjur dan aman.',
                            'correct' => 'MITOS',
                            'fact' => 'Patut diwaspadai! Produk tanpa izin edar dengan efek instan sering dicampur Bahan Kimia Obat (BKO) berbahaya.',
                        ],
                        'video' => [
                            'title' => 'Video 7: Demo Cek Izin BPOM, Logo Herbal, & Panduan Konsultasi Apoteker',
                            'duration' => '04:50',
                            'summary' => 'Tutorial mengecek nomor BPOM lewat HP dan cara berdiskusi efektif dengan apoteker.',
                        ],
                    ],
                ],
            ],
            [
                'month_number' => 4,
                'label' => 'Bulan 4',
                'title' => 'Membiasakan Penerapannya',
                'cadence' => '2 Periode',
                'weeks' => [
                    [
                        'week_code' => 'm4w1',
                        'urutan' => 1,
                        'label' => 'Minggu ke-13–14',
                        'is_warmup' => false,
                        'title' => 'Menjaga Ritme Harian Obat, Diet, & Catatan Tensi',
                        'schedule' => ['poster' => 'Hari ke-1 • 2 mnt', 'article' => 'Hari ke-3 • 3 mnt', 'qna' => 'Hari ke-5 • 2 mnt', 'video' => 'Hari ke-7 • 4 mnt'],
                        'posters' => [
                            [
                                'icon' => 'pill',
                                'title' => 'Kaitkan Obat dengan Kebiasaan Harian Keluarga',
                                'msg' => 'Pasangkan jam minum obat dengan rutinitas tetap seperti setelah sarapan agar tidak mudah terlewat.',
                                'points' => ['Gunakan kotak obat harian', 'Cek sisa obat tiap akhir pekan', 'Catat tensi & keluhan ESO'],
                            ],
                        ],
                        'article' => [
                            'title' => 'Mengatasi Rasa Bosan Minum Obat di Bulan Keempat',
                            'text' => 'Bulan keempat adalah masa penting mengubah rencana menjadi kebiasaan otomatis. Rayakan capaian kecil ketika tekanan darah stabil.',
                        ],
                        'qna' => [
                            'statement' => 'Jika lupa minum obat pagi hari, langsung minum dosis ganda pada malam hari.',
                            'correct' => 'MITOS',
                            'fact' => 'Jangan menggandakan dosis! Lanjutkan jadwal normal pada waktu minum berikutnya agar tensi tidak turun drastis.',
                        ],
                        'video' => [
                            'title' => 'Video 8: Tips Praktis Membiasakan Pendampingan Obat Tanpa Stres',
                            'duration' => '03:55',
                            'summary' => 'Panduan menjaga rutinitas minum obat dan berbagi peran antar anggota keluarga.',
                        ],
                    ],
                    [
                        'week_code' => 'm4w2',
                        'urutan' => 2,
                        'label' => 'Minggu ke-15–16',
                        'is_warmup' => false,
                        'title' => 'Tetap Patuh Saat Acara Keluarga & Bepergian',
                        'schedule' => ['poster' => 'Hari ke-1 • 2 mnt', 'article' => 'Hari ke-3 • 3 mnt', 'qna' => 'Hari ke-6 • 2 mnt'],
                        'posters' => [
                            [
                                'icon' => 'calendar',
                                'title' => 'Tips Patuh Saat Hajatan & Bepergian',
                                'msg' => 'Siapkan obat cadangan 2–3 hari ekstra dan pilih lauk rendah garam saat acara keluarga.',
                                'points' => ['Simpan obat di tas khusus', 'Batasi lauk terlalu asin', 'Cek tensi sepulang bepergian'],
                            ],
                        ],
                        'article' => [
                            'title' => 'Menjaga Tensi Stabil di Tengah Acara Sosial & Kesibukan',
                            'text' => 'Pasien tetap dapat bersosialisasi dengan nyaman selama porsi natrium dijaga dan obat rutin tidak tertinggal.',
                        ],
                        'qna' => [
                            'statement' => 'Saat liburan atau hajatan, libur minum obat sehari-dua hari tidak apa-apa.',
                            'correct' => 'MITOS',
                            'fact' => 'Tekanan darah tidak ikut libur. Obat tetap wajib diminum teratur setiap hari meski sedang bepergian.',
                        ],
                        'video' => null,
                    ],
                ],
            ],
            [
                'month_number' => 5,
                'label' => 'Bulan 5',
                'title' => 'Refleksi & Penguatan Kebiasaan',
                'cadence' => '2 Periode',
                'weeks' => [
                    [
                        'week_code' => 'm5w1',
                        'urutan' => 1,
                        'label' => 'Minggu ke-17–18',
                        'is_warmup' => false,
                        'title' => 'Evaluasi Hambatan & Audit Rasionalitas Obat-Herbal',
                        'schedule' => ['poster' => 'Hari ke-1 • 2 mnt', 'article' => 'Hari ke-3 • 3 mnt', 'qna' => 'Hari ke-6 • 2 mnt'],
                        'posters' => [
                            [
                                'icon' => 'bpom',
                                'title' => 'Audit Kotak Obat & Herbal di Rumah',
                                'msg' => 'Periksa tanggal kedaluwarsa obat, izin edar herbal, dan kecukupan stok obat sebelum habis.',
                                'points' => ['Singkirkan herbal tanpa izin BPOM', 'Cek stok obat H-5 sebelum habis', 'Catat keluhan ESO ringan'],
                            ],
                        ],
                        'article' => [
                            'title' => 'Mengenali Pemicu Putus Obat dan Cara Mengatasinya',
                            'text' => 'Perubahan kebiasaan bersifat naik-turun. Jika sempat terhenti beberapa hari, segera kembali ke jadwal normal dan diskusikan kendalanya.',
                        ],
                        'qna' => [
                            'statement' => 'Kalau sudah pernah bolos obat beberapa hari, percuma melanjutkan program lagi.',
                            'correct' => 'MITOS',
                            'fact' => 'Tidak ada kata terlambat. Segera lanjutkan jadwal normal dan pantau tekanan darah kembali.',
                        ],
                        'video' => null,
                    ],
                    [
                        'week_code' => 'm5w2',
                        'urutan' => 2,
                        'label' => 'Minggu ke-19–20',
                        'is_warmup' => false,
                        'title' => 'Mengelola Stres & Kualitas Tidur Keluarga',
                        'schedule' => ['poster' => 'Hari ke-1 • 2 mnt', 'article' => 'Hari ke-3 • 3 mnt', 'qna' => 'Hari ke-6 • 2 mnt'],
                        'posters' => [
                            [
                                'icon' => 'family',
                                'title' => 'Tidur Cukup & Kelola Stres Bersama',
                                'msg' => 'Tidur 7–8 jam dan relaksasi napas dalam membantu menjaga tekanan darah pagi tetap stabil.',
                                'points' => ['Kurangi gawai sebelum tidur', 'Latihan napas dalam 5 menit', 'Ciptakan suasana rumah tenang'],
                            ],
                        ],
                        'article' => [
                            'title' => 'Hubungan Kualitas Tidur dan Stres dengan Lonjakan Tensi',
                            'text' => 'Kurang tidur kronis memicu hormon stres yang menyempitkan pembuluh darah. Bantu pasien memiliki jadwal istirahat teratur.',
                        ],
                        'qna' => [
                            'statement' => 'Kurang tidur dapat memicu lonjakan tekanan darah di pagi hari.',
                            'correct' => 'FAKTA',
                            'fact' => 'Benar! Kurang tidur kronis meningkatkan hormon stres yang dapat menaikkan tekanan darah pagi.',
                        ],
                        'video' => null,
                    ],
                ],
            ],
            [
                'month_number' => 6,
                'label' => 'Bulan 6',
                'title' => 'Pemeliharaan & Keluarga Mandiri',
                'cadence' => '2 Periode',
                'weeks' => [
                    [
                        'week_code' => 'm6w1',
                        'urutan' => 1,
                        'label' => 'Minggu ke-21–22',
                        'is_warmup' => false,
                        'title' => 'Persiapan Kontrol Rutin dengan Laporan Klinis',
                        'schedule' => ['poster' => 'Hari ke-1 • 2 mnt', 'article' => 'Hari ke-3 • 3 mnt', 'qna' => 'Hari ke-5 • 2 mnt', 'video' => 'Hari ke-7 • 4 mnt'],
                        'posters' => [
                            [
                                'icon' => 'report',
                                'title' => 'Bawa Laporan Grafik TD & ESO Saat Kontrol',
                                'msg' => 'Cetakan riwayat TD dan ESO membantu dokter mengevaluasi terapi secara tepat.',
                                'points' => ['Unduh laporan cetak Klik-Farmasi', 'Catat pertanyaan sebelum ke dokter', 'Lanjutkan diet rendah garam'],
                            ],
                        ],
                        'article' => [
                            'title' => 'Menjadi Mitra Aktif Dokter dan Apoteker di Puskesmas',
                            'text' => 'Data pengukuran tensi rumah dan catatan ESO selama 6 bulan sangat bernilai bagi tenaga kesehatan.',
                        ],
                        'qna' => [
                            'statement' => 'Setelah 6 bulan tensi stabil, tidak perlu kontrol dokter lagi.',
                            'correct' => 'MITOS',
                            'fact' => 'Kontrol rutin tetap diperlukan untuk memantau kesehatan organ dan memastikan dosis obat tetap sesuai.',
                        ],
                        'video' => [
                            'title' => 'Video 9: Menuju Keluarga Mandiri & Sahabat Hipertensi',
                            'duration' => '04:20',
                            'summary' => 'Apresiasi perjalanan 6 bulan dan panduan pemantauan lanjutan Bulan 6–12.',
                        ],
                    ],
                    [
                        'week_code' => 'm6w2',
                        'urutan' => 2,
                        'label' => 'Minggu ke-23–24',
                        'is_warmup' => false,
                        'title' => 'Transisi ke Program Sahabat Hipertensi (Bulan 6–12)',
                        'schedule' => ['poster' => 'Hari ke-1 • 2 mnt', 'article' => 'Hari ke-3 • 3 mnt', 'qna' => 'Hari ke-6 • 2 mnt'],
                        'posters' => [
                            [
                                'icon' => 'family',
                                'title' => 'Keluarga Mandiri: Sahabat Hipertensi Jangka Panjang',
                                'msg' => 'Pertahankan tensi < 140/90 mmHg, terapi obat rasional, dan praktik etnomedisin aman.',
                                'points' => ['Kepatuhan obat terjaga', 'Pantau TD & ESO berkala', 'Terhindar dari risiko stroke & ginjal'],
                            ],
                        ],
                        'article' => [
                            'title' => 'Menjaga Konsistensi di Ruang Sahabat Hipertensi (Bulan 6–12)',
                            'text' => 'Terus manfaatkan grafik perkembangan TD, pencatatan ESO, dan unduh laporan cetak secara berkala.',
                        ],
                        'qna' => [
                            'statement' => 'Pemantauan tensi dan ESO berkala tetap penting meski sudah lulus 6 bulan.',
                            'correct' => 'FAKTA',
                            'fact' => 'Tepat sekali! Pemantauan berkala di ruang Sahabat Hipertensi membantu mendeteksi perubahan kecil lebih dini.',
                        ],
                        'video' => null,
                    ],
                ],
            ],
        ];

        foreach ($months as $mData) {
            $weeks = $mData['weeks'];
            unset($mData['weeks']);
            $mData['quiz_questions'] = $defaultQuiz;

            $month = KelasMonth::updateOrCreate(
                ['month_number' => $mData['month_number']],
                $mData
            );

            foreach ($weeks as $wData) {
                $wData['kelas_month_id'] = $month->id;
                KelasWeek::updateOrCreate(
                    ['week_code' => $wData['week_code']],
                    $wData
                );
            }
        }

        $this->command?->info('✓ Kurikulum Kelas Hipertensi (6 Bulan / 14 Periode) berhasil di-seed!');
    }
}
