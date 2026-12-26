<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Dataset;
use App\Models\TrendAnalysis;
use App\Services\ActivityLogger;
use App\Services\StatisticalAnalysisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalysisController extends Controller
{
    public function index(Request $request): View
    {
        $datasets = Dataset::with(['sector', 'opd'])
            ->withCount('series')
            ->with(['descriptiveStatistics', 'trendAnalyses'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->string('search')->toString();
                $q->where('judul', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('backend.analysis.index', compact('datasets'));
    }

    public function calculate(Dataset $dataset, StatisticalAnalysisService $analysisService): RedirectResponse
    {
        $stat = $analysisService->calculateDescriptive($dataset);
        $trend = $analysisService->calculateTrend($dataset);

        if (! $stat && ! $trend) {
            return back()->with('error', 'Dataset belum memiliki data deret angka (dataset_series) untuk dianalisis.');
        }

        return redirect()
            ->route('backend.analysis.show', $dataset)
            ->with('success', 'Kalkulasi statistik deskriptif dan analisis tren berhasil dijalankan.');
    }

    public function show(Dataset $dataset): View
    {
        $dataset->load([
            'sector',
            'opd',
            'region',
            'descriptiveStatistics',
            'trendAnalyses' => fn ($q) => $q->latest(),
            'series' => fn ($q) => $q->with('region')->orderBy('tahun'),
        ]);

        return view('backend.analysis.show', compact('dataset'));
    }

    public function updateNarrative(Request $request, TrendAnalysis $trend): RedirectResponse
    {
        $validated = $request->validate([
            'catatan_admin' => ['nullable', 'string'],
        ]);

        $trend->update($validated);

        ActivityLogger::log('update_narrative', 'trend_analyses', $trend->id, "Memperbarui catatan interpretasi manual pada analisis tren #{$trend->id}");

        return back()->with('success', 'Catatan interpretasi manual berhasil disimpan.');
    }
}
