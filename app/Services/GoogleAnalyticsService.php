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
                'region_count' => (string) config('services.google_analytics.fallback_region_count', '18 Kota/Kab'),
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

                // 3. Jangkauan Wilayah (jumlah kota unik selain "(not set)")
                $cityReq = (new \Google\Analytics\Data\V1beta\RunReportRequest())
                    ->setProperty($property)
                    ->setDateRanges([(new \Google\Analytics\Data\V1beta\DateRange())->setStartDate('2023-01-01')->setEndDate('today')])
                    ->setDimensions([(new \Google\Analytics\Data\V1beta\Dimension())->setName('city')])
                    ->setMetrics([(new \Google\Analytics\Data\V1beta\Metric())->setName('activeUsers')]);
                $cityRes = $client->runReport($cityReq);

                $cities = [];
                foreach ($cityRes->getRows() as $row) {
                    $cityName = $row->getDimensionValues()[0]->getValue();
                    if ($cityName && strtolower($cityName) !== '(not set)') {
                        $cities[$cityName] = true;
                    }
                }
                $cityCount = count($cities);

                $client->close();

                return [
                    'total_visits' => $totalVisits > 0 ? $totalVisits : $fallback['total_visits'],
                    'monthly_visitors' => $monthlyVisitors > 0 ? $monthlyVisitors : $fallback['monthly_visitors'],
                    'region_count' => $cityCount > 0 ? ($cityCount . ' Kota/Kab') : $fallback['region_count'],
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
