<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Dataset;
use App\Models\DatasetSeries;
use App\Models\Opd;
use App\Models\Sector;
use App\Models\TrendAnalysis;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $kpi = [
            'datasets' => Dataset::where('is_published', true)->count(),
            'sectors' => Sector::count(),
            'opds' => Opd::count(),
            'series' => DatasetSeries::whereHas('dataset', fn ($q) => $q->where('is_published', true))->count(),
        ];

        $sectors = Sector::withCount([
            'datasets' => fn ($q) => $q->where('is_published', true),
        ])->orderBy('nama_sektor')->get();

        $priorityDatasets = Dataset::with(['sector', 'opd'])
            ->where('is_published', true)
            ->orderByRaw('CASE WHEN level_prioritas IS NOT NULL THEN 0 ELSE 1 END')
            ->latest()
            ->limit(6)
            ->get();

        $popularDatasets = Dataset::with(['sector', 'opd'])
            ->where('is_published', true)
            ->orderByDesc('viewer_count')
            ->limit(6)
            ->get();

        $latestTrends = TrendAnalysis::with(['dataset.sector'])
            ->whereHas('dataset', fn ($q) => $q->where('is_published', true))
            ->latest()
            ->limit(6)
            ->get();

        return view('frontend.dashboard', compact(
            'kpi',
            'sectors',
            'priorityDatasets',
            'popularDatasets',
            'latestTrends'
        ));
    }
}
