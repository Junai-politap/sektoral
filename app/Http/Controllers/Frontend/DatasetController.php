<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Dataset;
use App\Models\DatasetSeries;
use App\Models\Opd;
use App\Models\Region;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DatasetController extends Controller
{
    public function index(Request $request): View
    {
        $datasets = Dataset::with(['sector', 'opd', 'region'])
            ->withCount('series')
            ->where('is_published', true)
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->string('search')->toString();
                $q->where(function ($sub) use ($search) {
                    $sub->where('judul', 'like', "%{$search}%")
                        ->orWhere('definisi', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('sector_id'), fn ($q) => $q->where('sector_id', $request->integer('sector_id')))
            ->when($request->filled('opd_id'), fn ($q) => $q->where('opd_id', $request->integer('opd_id')))
            ->when($request->filled('region_id'), fn ($q) => $q->where('region_id', $request->integer('region_id')))
            ->when($request->filled('tahun'), function ($q) use ($request) {
                $year = $request->integer('tahun');
                $q->whereHas('series', fn ($s) => $s->where('tahun', $year));
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $sectors = Sector::orderBy('nama_sektor')->get();
        $opds = Opd::orderBy('nama_opd')->get();
        $regions = Region::orderBy('nama_wilayah')->get();
        $years = DatasetSeries::query()->select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');

        return view('frontend.datasets.index', compact('datasets', 'sectors', 'opds', 'regions', 'years'));
    }

    public function show(Request $request, Dataset $dataset): View
    {
        if (! $dataset->is_published) {
            abort(404);
        }

        $dataset->increment('viewer_count');
        $dataset->load(['sector', 'opd', 'region', 'descriptiveStatistics', 'trendAnalyses' => fn ($q) => $q->latest()]);

        $sortBy = in_array($request->string('sort')->toString(), ['tahun', 'nilai'], true)
            ? $request->string('sort')->toString()
            : 'tahun';
        $direction = $request->string('dir')->toString() === 'desc' ? 'desc' : 'asc';

        $series = $dataset->series()
            ->with('region')
            ->orderBy($sortBy, $direction)
            ->paginate(15)
            ->withQueryString();

        $yearlyChart = $dataset->series()
            ->selectRaw('tahun, SUM(nilai) as total_nilai')
            ->groupBy('tahun')
            ->orderBy('tahun')
            ->get();

        return view('frontend.datasets.show', compact('dataset', 'series', 'yearlyChart', 'sortBy', 'direction'));
    }

    public function exportCsv(Dataset $dataset): StreamedResponse
    {
        if (! $dataset->is_published) {
            abort(404);
        }

        $dataset->load(['series' => fn ($q) => $q->with('region')->orderBy('tahun')]);
        $filename = Str::slug(Str::limit($dataset->judul, 50, '')) . '.csv';

        return response()->streamDownload(function () use ($dataset) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tahun', 'Wilayah', 'Label Dimensi', 'Nilai', 'Satuan']);

            foreach ($dataset->series as $row) {
                fputcsv($handle, [
                    $row->tahun,
                    $row->region?->nama_wilayah ?? '-',
                    $row->label_dimensi ?? '-',
                    $row->nilai,
                    $dataset->satuan ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function printReport(Dataset $dataset): View
    {
        if (! $dataset->is_published) {
            abort(404);
        }

        $dataset->load([
            'sector',
            'opd',
            'region',
            'descriptiveStatistics',
            'trendAnalyses' => fn ($q) => $q->latest(),
            'series' => fn ($q) => $q->with('region')->orderBy('tahun'),
        ]);

        return view('frontend.datasets.print', compact('dataset'));
    }
}
