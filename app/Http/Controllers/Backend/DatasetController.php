<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Dataset;
use App\Models\DatasetSeries;
use App\Models\Opd;
use App\Models\Region;
use App\Models\Sector;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DatasetController extends Controller
{
    public function index(Request $request): View
    {
        $datasets = Dataset::with(['sector', 'opd', 'region'])
            ->withCount('series')
            ->when($request->filled('sector_id'), fn ($q) => $q->where('sector_id', $request->integer('sector_id')))
            ->when($request->filled('opd_id'), fn ($q) => $q->where('opd_id', $request->integer('opd_id')))
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('is_published', $request->string('status')->toString() === 'published');
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->string('search')->toString();
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('kode_referensi', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $sectors = Sector::orderBy('nama_sektor')->get();
        $opds = Opd::orderBy('nama_opd')->get();

        return view('backend.datasets.index', compact('datasets', 'sectors', 'opds'));
    }

    public function create(): View
    {
        return view('backend.datasets.create', [
            'sectors' => Sector::orderBy('nama_sektor')->get(),
            'opds' => Opd::orderBy('nama_opd')->get(),
            'regions' => Region::orderBy('nama_wilayah')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateDataset($request);
        $validated['sumber_input'] = $validated['sumber_input'] ?? 'manual_upload';
        $validated['is_published'] = $request->boolean('is_published');

        $dataset = Dataset::create($validated);

        ActivityLogger::log('create_dataset', 'datasets', $dataset->id, 'Menambahkan dataset: ' . Str::limit($dataset->judul, 80));

        return redirect()->route('backend.datasets.show', $dataset)->with('success', 'Dataset berhasil ditambahkan.');
    }

    public function show(Dataset $dataset): View
    {
        $dataset->load([
            'sector',
            'opd',
            'region',
            'series' => fn ($q) => $q->with('region')->orderBy('tahun')->orderBy('label_dimensi'),
            'attachments',
            'descriptiveStatistics',
            'trendAnalyses' => fn ($q) => $q->latest(),
        ]);

        $regions = Region::orderBy('nama_wilayah')->get();

        return view('backend.datasets.show', compact('dataset', 'regions'));
    }

    public function edit(Dataset $dataset): View
    {
        return view('backend.datasets.edit', [
            'dataset' => $dataset,
            'sectors' => Sector::orderBy('nama_sektor')->get(),
            'opds' => Opd::orderBy('nama_opd')->get(),
            'regions' => Region::orderBy('nama_wilayah')->get(),
        ]);
    }

    public function update(Request $request, Dataset $dataset): RedirectResponse
    {
        $validated = $this->validateDataset($request, $dataset->id);
        $validated['is_published'] = $request->boolean('is_published');

        $dataset->update($validated);

        ActivityLogger::log('update_dataset', 'datasets', $dataset->id, 'Memperbarui metadata dataset: ' . Str::limit($dataset->judul, 80));

        return redirect()->route('backend.datasets.show', $dataset)->with('success', 'Metadata dataset berhasil diperbarui.');
    }

    public function destroy(Dataset $dataset): RedirectResponse
    {
        $judul = Str::limit($dataset->judul, 80);
        $id = $dataset->id;
        $dataset->delete();

        ActivityLogger::log('delete_dataset', 'datasets', $id, "Menghapus dataset: {$judul}");

        return redirect()->route('backend.datasets.index')->with('success', 'Dataset berhasil dihapus.');
    }

    public function togglePublish(Dataset $dataset): RedirectResponse
    {
        $dataset->update([
            'is_published' => ! $dataset->is_published,
        ]);

        $statusLabel = $dataset->is_published ? 'Published' : 'Draft';
        ActivityLogger::log('toggle_publish', 'datasets', $dataset->id, "Mengubah status publikasi dataset #{$dataset->id} menjadi {$statusLabel}");

        return back()->with('success', "Status publikasi dataset diubah menjadi {$statusLabel}.");
    }

    public function storeSeries(Request $request, Dataset $dataset): RedirectResponse
    {
        $validated = $request->validate([
            'tahun' => ['required', 'integer', 'min:1900', 'max:2100'],
            'region_id' => ['nullable', 'exists:regions,id'],
            'label_dimensi' => ['nullable', 'string', 'max:150'],
            'nilai' => ['required', 'numeric'],
            'akhir_periode_data' => ['nullable', 'date'],
        ]);

        $series = $dataset->series()->create($validated);

        ActivityLogger::log('create_series', 'dataset_series', $series->id, "Menambahkan baris data tahun {$series->tahun} pada dataset #{$dataset->id}");

        return back()->with('success', 'Baris data deret berhasil ditambahkan.');
    }

    public function destroySeries(Dataset $dataset, DatasetSeries $series): RedirectResponse
    {
        if ($series->dataset_id !== $dataset->id) {
            abort(404);
        }

        $seriesId = $series->id;
        $series->delete();

        ActivityLogger::log('delete_series', 'dataset_series', $seriesId, "Menghapus baris data #{$seriesId} dari dataset #{$dataset->id}");

        return back()->with('success', 'Baris data deret berhasil dihapus.');
    }

    public function exportCsv(Dataset $dataset): StreamedResponse
    {
        $dataset->load(['series' => fn ($q) => $q->with('region')->orderBy('tahun')]);
        $filename = Str::slug(Str::limit($dataset->judul, 50, '')) . '-series.csv';

        ActivityLogger::log('export_csv', 'datasets', $dataset->id, "Mengekspor CSV dataset #{$dataset->id}");

        return response()->streamDownload(function () use ($dataset) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tahun', 'Wilayah', 'Label Dimensi', 'Nilai', 'Akhir Periode', 'Status Verifikasi']);

            foreach ($dataset->series as $row) {
                fputcsv($handle, [
                    $row->tahun,
                    $row->region?->nama_wilayah ?? '-',
                    $row->label_dimensi ?? '-',
                    $row->nilai,
                    $row->akhir_periode_data?->format('Y-m-d') ?? '-',
                    $row->status_verifikasi,
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validateDataset(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'api_data_id' => ['nullable', 'integer', Rule::unique('datasets', 'api_data_id')->ignore($ignoreId)],
            'opd_id' => ['nullable', 'exists:opds,id'],
            'sector_id' => ['nullable', 'exists:sectors,id'],
            'region_id' => ['nullable', 'exists:regions,id'],
            'judul' => ['required', 'string'],
            'kode_referensi' => ['nullable', 'string', 'max:50'],
            'sifat_data' => ['required', Rule::in(['Terbuka', 'Tertutup'])],
            'satuan' => ['nullable', 'string', 'max:100'],
            'ukuran' => ['nullable', 'string', 'max:100'],
            'level_prioritas' => ['nullable', 'string', 'max:50'],
            'definisi' => ['nullable', 'string'],
            'konsep' => ['nullable', 'string'],
            'klasifikasi' => ['nullable', 'string'],
        ]);
    }
}
