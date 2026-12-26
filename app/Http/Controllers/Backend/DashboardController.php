<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ApiSyncLog;
use App\Models\Dataset;
use App\Models\DatasetSeries;
use App\Models\DescriptiveStatistic;
use App\Models\Opd;
use App\Models\Region;
use App\Models\Sector;
use App\Models\TrendAnalysis;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Throwable;

class DashboardController extends Controller
{
    public function index(): View
    {
        $apiEndpoint = config('services.satudata.endpoint', 'https://satudata.ketapangkab.go.id/api/3/action/package_search');
        $apiStatus = $this->checkApiStatus($apiEndpoint . (str_contains($apiEndpoint, '?') ? '&rows=1' : '?rows=1'));

        $totalDatasets = Dataset::count();
        $publishedDatasets = Dataset::where('is_published', true)->count();

        $stats = [
            'total_datasets' => $totalDatasets,
            'published_datasets' => $publishedDatasets,
            'draft_datasets' => $totalDatasets - $publishedDatasets,
            'publish_rate' => $totalDatasets > 0 ? round(($publishedDatasets / $totalDatasets) * 100, 1) : 0,
            'total_series' => DatasetSeries::count(),
            'analyzed_datasets' => DescriptiveStatistic::distinct('dataset_id')->count('dataset_id'),
            'total_sectors' => Sector::count(),
            'total_opds' => Opd::count(),
            'total_regions' => Region::count(),
            'open_data' => Dataset::where('sifat_data', 'Terbuka')->count(),
            'closed_data' => Dataset::where('sifat_data', 'Tertutup')->count(),
            'api_source' => Dataset::where('sumber_input', 'api')->count(),
            'manual_source' => Dataset::where('sumber_input', 'manual_upload')->count(),
        ];

        $sectorDistribution = Sector::withCount('datasets')
            ->orderByDesc('datasets_count')
            ->limit(10)
            ->get();

        $topOpds = Opd::withCount('datasets')
            ->orderByDesc('datasets_count')
            ->limit(8)
            ->get();

        $trendDistribution = TrendAnalysis::query()
            ->selectRaw('arah_tren, COUNT(*) as total')
            ->groupBy('arah_tren')
            ->pluck('total', 'arah_tren');

        $topDatasets = Dataset::with(['sector', 'opd'])
            ->orderByDesc('viewer_count')
            ->limit(5)
            ->get();

        $latestSyncs = ApiSyncLog::with('user')->latest()->limit(5)->get();
        $recentActivities = ActivityLog::with('user')->latest()->limit(6)->get();

        return view('backend.dashboard', compact(
            'apiEndpoint',
            'apiStatus',
            'stats',
            'sectorDistribution',
            'topOpds',
            'trendDistribution',
            'topDatasets',
            'latestSyncs',
            'recentActivities'
        ));
    }

    private function checkApiStatus(string $endpoint): array
    {
        try {
            $response = Http::withOptions([
                'verify' => config('services.satudata.verify_ssl', true),
            ])->timeout(3)->get($endpoint);

            return [
                'connected' => $response->successful(),
                'code' => $response->status(),
                'message' => $response->successful() ? 'Terhubung' : 'HTTP ' . $response->status(),
            ];
        } catch (Throwable $e) {
            return [
                'connected' => false,
                'code' => null,
                'message' => 'Tidak dapat menjangkau endpoint API',
            ];
        }
    }
}
