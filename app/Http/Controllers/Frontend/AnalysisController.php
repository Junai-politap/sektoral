<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Dataset;
use App\Models\Opd;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalysisController extends Controller
{
    public function statistics(Request $request): View
    {
        $datasets = Dataset::with(['sector', 'opd', 'descriptiveStatistics'])
            ->where('is_published', true)
            ->whereHas('descriptiveStatistics')
            ->when($request->filled('sector_id'), fn ($q) => $q->where('sector_id', $request->integer('sector_id')))
            ->when($request->filled('opd_id'), fn ($q) => $q->where('opd_id', $request->integer('opd_id')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->string('search')->toString();
                $q->where('judul', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $sectors = Sector::orderBy('nama_sektor')->get();
        $opds = Opd::orderBy('nama_opd')->get();

        return view('frontend.analysis.statistics', compact('datasets', 'sectors', 'opds'));
    }

    public function trends(Request $request): View
    {
        $availableDatasets = Dataset::with('sector')
            ->where('is_published', true)
            ->whereHas('series')
            ->orderBy('judul')
            ->get();

        $datasetAId = $request->integer('dataset_a') ?: $availableDatasets->first()?->id;
        $datasetBId = $request->integer('dataset_b');

        $datasetA = $datasetAId
            ? Dataset::with(['sector', 'opd', 'trendAnalyses' => fn ($q) => $q->latest()])->find($datasetAId)
            : null;

        $datasetB = ($datasetBId && $datasetBId !== $datasetAId)
            ? Dataset::with(['sector', 'opd', 'trendAnalyses' => fn ($q) => $q->latest()])->find($datasetBId)
            : null;

        $seriesA = $datasetA
            ? $datasetA->series()->selectRaw('tahun, SUM(nilai) as total_nilai')->groupBy('tahun')->orderBy('tahun')->get()
            : collect();

        $seriesB = $datasetB
            ? $datasetB->series()->selectRaw('tahun, SUM(nilai) as total_nilai')->groupBy('tahun')->orderBy('tahun')->get()
            : collect();

        $breakdownA = $datasetA
            ? $datasetA->series()
                ->with('region')
                ->get()
                ->groupBy(fn ($item) => $item->region?->nama_wilayah ?? $item->label_dimensi ?? (string) $item->tahun)
                ->map(fn ($group) => $group->sum('nilai'))
            : collect();

        return view('frontend.analysis.trends', compact(
            'availableDatasets',
            'datasetA',
            'datasetB',
            'seriesA',
            'seriesB',
            'breakdownA'
        ));
    }
}
