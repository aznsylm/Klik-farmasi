<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class GoogleAnalyticsService
{
    /**
     * Ambil statistik akses publik dari Google Analytics 4 Data API (di-cache harian).
     * Otomatis fallback ke nilai .env jika kredensial/package belum dipasang.
     */
    public function getPublicStats(): array
    {
        $cacheHours = max(1, (int) config('services.google_analytics.cache_hours', 24));

        return Cache::remember('klikfarmasi_ga4_public_stats', now()->addHours($cacheHours), function () {
            $fallback = [
                'total_visits' => (int) config('services.google_analytics.fallback_total_visits', 14820),
                'monthly_visitors' => (int) config('services.google_analytics.fallback_monthly_visitors', 1945),
                'weekly_visitors' => 0,
                'region_count' => (string) config('services.google_analytics.fallback_region_count', '18 Kota/Kab'),
                'top_pages' => [],
                'top_cities' => [],
                'source' => 'fallback',
            ];

            $propertyId = config('services.google_analytics.property_id');
            $credentialsPath = $this->resolveCredentialsPath();

            if (!$propertyId || !$credentialsPath || !file_exists($credentialsPath)) {
                return $fallback;
            }

            // Cek apakah package resmi google/analytics-data sudah terinstal
            if (!class_exists(\Google\Analytics\Data\V1beta\Client\BetaAnalyticsDataClient::class)) {
                return $fallback;
            }

            try {
                $client = new \Google\Analytics\Data\V1beta\Client\BetaAnalyticsDataClient([
                    'credentials' => $credentialsPath,
                ]);

                $property = 'properties/' . $propertyId;
                $startOfMonth = Carbon::now('Asia/Jakarta')->startOfMonth()->toDateString();

                // 1. Total Kunjungan (screenPageViews sepanjang waktu)
                $totalReq = (new \Google\Analytics\Data\V1beta\RunReportRequest())
                    ->setProperty($property)
                    ->setDateRanges([(new \Google\Analytics\Data\V1beta\DateRange())->setStartDate('2023-01-01')->setEndDate('today')])
                    ->setMetrics([(new \Google\Analytics\Data\V1beta\Metric())->setName('screenPageViews')]);
                $totalRes = $client->runReport($totalReq);
                $totalVisits = $this->extractFirstMetric($totalRes);

                // 2. Pengunjung Bulan Ini (activeUsers sejak awal bulan)
                $monthReq = (new \Google\Analytics\Data\V1beta\RunReportRequest())
                    ->setProperty($property)
                    ->setDateRanges([(new \Google\Analytics\Data\V1beta\DateRange())->setStartDate($startOfMonth)->setEndDate('today')])
                    ->setMetrics([(new \Google\Analytics\Data\V1beta\Metric())->setName('activeUsers')]);
                $monthRes = $client->runReport($monthReq);
                $monthlyVisitors = $this->extractFirstMetric($monthRes);

                // 3. Pengunjung 7 Hari Terakhir
                $weekReq = (new \Google\Analytics\Data\V1beta\RunReportRequest())
                    ->setProperty($property)
                    ->setDateRanges([(new \Google\Analytics\Data\V1beta\DateRange())->setStartDate('7daysAgo')->setEndDate('today')])
                    ->setMetrics([(new \Google\Analytics\Data\V1beta\Metric())->setName('activeUsers')]);
                $weekRes = $client->runReport($weekReq);
                $weeklyVisitors = $this->extractFirstMetric($weekRes);

                // 4. Jangkauan Wilayah & 5 Kota Terbanyak
                $cityReq = (new \Google\Analytics\Data\V1beta\RunReportRequest())
                    ->setProperty($property)
                    ->setDateRanges([(new \Google\Analytics\Data\V1beta\DateRange())->setStartDate('2023-01-01')->setEndDate('today')])
                    ->setDimensions([(new \Google\Analytics\Data\V1beta\Dimension())->setName('city')])
                    ->setMetrics([(new \Google\Analytics\Data\V1beta\Metric())->setName('activeUsers')]);
                $cityRes = $client->runReport($cityReq);

                $cities = [];
                foreach ($cityRes->getRows() as $row) {
                    $cityName = trim((string) $row->getDimensionValues()[0]->getValue());
                    $users = (int) $row->getMetricValues()[0]->getValue();
                    if ($cityName !== '' && strtolower($cityName) !== '(not set)') {
                        $cities[$cityName] = ($cities[$cityName] ?? 0) + $users;
                    }
                }
                arsort($cities);
                $cityCount = count($cities);
                $topCities = [];
                foreach (array_slice($cities, 0, 5, true) as $name => $users) {
                    $topCities[] = ['city' => $name, 'users' => $users];
                }

                // 5. 5 Halaman Paling Sering Dibuka
                $pageReq = (new \Google\Analytics\Data\V1beta\RunReportRequest())
                    ->setProperty($property)
                    ->setDateRanges([(new \Google\Analytics\Data\V1beta\DateRange())->setStartDate('2023-01-01')->setEndDate('today')])
                    ->setDimensions([(new \Google\Analytics\Data\V1beta\Dimension())->setName('pagePath')])
                    ->setMetrics([(new \Google\Analytics\Data\V1beta\Metric())->setName('screenPageViews')])
                    ->setLimit(10);
                $pageRes = $client->runReport($pageReq);

                $topPages = [];
                foreach ($pageRes->getRows() as $row) {
                    $path = trim((string) $row->getDimensionValues()[0]->getValue());
                    $views = (int) $row->getMetricValues()[0]->getValue();
                    if ($path === '' || str_starts_with($path, '/admin') || str_starts_with($path, '/superadmin') || str_starts_with($path, '/pasien')) {
                        continue;
                    }
                    $topPages[] = ['path' => $path, 'views' => $views];
                    if (count($topPages) >= 5) {
                        break;
                    }
                }

                $client->close();

                return [
                    'total_visits' => $totalVisits > 0 ? $totalVisits : $fallback['total_visits'],
                    'monthly_visitors' => $monthlyVisitors > 0 ? $monthlyVisitors : $fallback['monthly_visitors'],
                    'weekly_visitors' => $weeklyVisitors,
                    'region_count' => $cityCount > 0 ? ($cityCount . ' Kota/Kab') : $fallback['region_count'],
                    'top_pages' => $topPages,
                    'top_cities' => $topCities,
                    'source' => 'ga4',
                ];
            } catch (\Throwable $e) {
                Log::warning('GA4 Data API gagal diambil, menggunakan fallback: ' . $e->getMessage());
                return $fallback;
            }
        });
    }

    private function extractFirstMetric($response): int
    {
        $rows = $response->getRows();
        if (count($rows) === 0) {
            return 0;
        }
        $metrics = $rows[0]->getMetricValues();
        return count($metrics) > 0 ? (int) $metrics[0]->getValue() : 0;
    }

    private function resolveCredentialsPath(): ?string
    {
        $configured = config('services.google_analytics.credentials_path');
        if (!$configured) {
            return null;
        }

        if (str_starts_with($configured, '/') || preg_match('/^[A-Za-z]:[\\\\\/]/', $configured)) {
            return $configured;
        }

        return base_path($configured);
    }
}
