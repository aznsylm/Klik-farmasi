<?php

namespace Database\Seeders;

use App\Models\KelasWeek;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class KurikulumDummyPosterSeeder extends Seeder
{
    public function run(): void
    {
        if (!function_exists('imagecreatetruecolor')) {
            $this->command?->error('Ekstensi PHP GD tidak aktif.');
            return;
        }

        Storage::disk('public')->makeDirectory('kelas/posters');

        $weeks = KelasWeek::with('month')->orderBy('kelas_month_id')->orderBy('urutan')->get();
        $count = 0;

        foreach ($weeks as $week) {
            $posters = is_array($week->posters) ? $week->posters : [];
            if (empty($posters)) {
                $posters = [[
                    'icon' => 'heart',
                    'title' => $week->title,
                    'msg' => 'Panduan ringkas pendampingan keluarga untuk mengontrol tekanan darah.',
                    'points' => [
                        'Minum obat hipertensi teratur setiap hari',
                        'Ukur tekanan darah rutin (target <140/90 mmHg)',
                        'Konsultasi apoteker bila ada keluhan obat',
                    ],
                ]];
            }

            foreach ($posters as $idx => &$p) {
                $filename = 'kelas/posters/poster_m' . ($week->month?->month_number ?? 1) . '_w' . $week->urutan . '_' . ($idx + 1) . '.png';
                $fullPath = Storage::disk('public')->path($filename);

                $this->generatePortraitPoster(
                    $fullPath,
                    strtoupper(($week->month?->label ?? 'BULAN') . ' • ' . $week->label),
                    (string) ($p['title'] ?? $week->title),
                    (string) ($p['msg'] ?? 'Edukasi Farmasi Klinis Keluarga — Klik Farmasi'),
                    is_array($p['points'] ?? null) ? $p['points'] : []
                );

                $p['image_path'] = $filename;
                $count++;
            }
            unset($p);

            // Lengkapi video fallback jika ada video tanpa embed_url
            $video = $week->video;
            if (is_array($video) && empty($video['embed_url'])) {
                $video['embed_url'] = 'https://www.youtube.com/embed/dQw4w9WgXcQ';
                $video['fallback_url'] = 'https://youtu.be/dQw4w9WgXcQ';
            }

            $week->update([
                'posters' => $posters,
                'video' => $video,
            ]);
        }

        $this->command?->info("✓ {$count} gambar poster potret dummy berhasil dibuat & terhubung ke seluruh minggu kurikulum!");
    }

    private function generatePortraitPoster(string $path, string $badge, string $title, string $subtitle, array $points): void
    {
        $w = 600;
        $h = 900;
        $im = imagecreatetruecolor($w, $h);

        // Palet resmi Klik Farmasi (100% solid, tanpa gradient)
        $bgWhite = imagecolorallocate($im, 248, 250, 252);
        $teal    = imagecolorallocate($im, 15, 118, 110);
        $tealLt  = imagecolorallocate($im, 240, 253, 250);
        $amber   = imagecolorallocate($im, 217, 119, 6);
        $dark    = imagecolorallocate($im, 15, 23, 42);
        $muted   = imagecolorallocate($im, 71, 85, 105);
        $border  = imagecolorallocate($im, 203, 213, 225);
        $white   = imagecolorallocate($im, 255, 255, 255);

        imagefilledrectangle($im, 0, 0, $w, $h, $bgWhite);
        // Header solid Medical Teal
        imagefilledrectangle($im, 0, 0, $w, 170, $teal);
        // Garis aksen Warm Amber tipis
        imagefilledrectangle($im, 0, 170, $w, 178, $amber);

        // Badge teks di header
        imagestring($im, 4, 36, 34, 'KLIK FARMASI • EDUKASI HIPERTENSI', $white);
        imagestring($im, 5, 36, 74, $badge, $tealLt);

        // Kartu konten utama
        imagefilledrectangle($im, 32, 210, $w - 32, 780, $white);
        imagerectangle($im, 32, 210, $w - 32, 780, $border);

        // Judul poster (wrapped)
        $y = 242;
        foreach ($this->wrapText($title, 38) as $line) {
            imagestring($im, 5, 56, $y, $line, $dark);
            $y += 28;
        }

        // Garis pemisah
        $y += 12;
        imagefilledrectangle($im, 56, $y, 180, $y + 4, $teal);
        $y += 24;

        // Subjudul / pesan
        foreach ($this->wrapText($subtitle, 52) as $line) {
            imagestring($im, 4, 56, $y, $line, $muted);
            $y += 24;
        }

        // Kotak poin penting
        $y += 22;
        if (empty($points)) {
            $points = [
                'Minum obat hipertensi teratur sesuai anjuran dokter',
                'Ukur tekanan darah rutin (Target < 140/90 mmHg)',
                'Kurangi konsumsi garam & perbanyak sayur buah',
                'Dampingi keluarga & konsultasikan keluhan ke apoteker',
            ];
        }

        imagefilledrectangle($im, 52, $y, $w - 52, min(755, $y + 38 + count($points) * 56), $tealLt);
        imagerectangle($im, 52, $y, $w - 52, min(755, $y + 38 + count($points) * 56), $teal);
        imagestring($im, 4, 70, $y + 14, 'POIN PENTING KELUARGA:', $teal);
        $py = $y + 46;

        foreach (array_slice($points, 0, 5) as $idx => $pt) {
            $wrapped = $this->wrapText(($idx + 1) . '. ' . $pt, 46);
            foreach ($wrapped as $wl) {
                if ($py > 730) {
                    break 2;
                }
                imagestring($im, 3, 70, $py, $wl, $dark);
                $py += 20;
            }
            $py += 10;
        }

        // Footer solid
        imagefilledrectangle($im, 0, 820, $w, $h, $teal);
        imagestring($im, 3, 36, 845, 'Program Studi S1 Farmasi — Universitas Alma Ata', $white);
        imagestring($im, 2, 36, 868, 'Target Tekanan Darah Terkontrol: < 140/90 mmHg', $tealLt);

        imagepng($im, $path);
        imagedestroy($im);
    }

    private function wrapText(string $text, int $width): array
    {
        $clean = preg_replace('/[^\x20-\x7E]/', ' ', $text);
        $clean = trim(preg_replace('/\s+/', ' ', (string) $clean));
        return explode("\n", wordwrap($clean, $width, "\n", true));
    }
}
