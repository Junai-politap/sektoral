<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Dataset;
use App\Models\DatasetAttachment;
use App\Services\DatasetImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ImportController extends Controller
{
    public function index(): View
    {
        $datasets = Dataset::orderBy('judul')->get();
        $attachments = DatasetAttachment::with(['dataset', 'uploader'])
            ->latest()
            ->paginate(15);

        return view('backend.import.index', compact('datasets', 'attachments'));
    }

    public function downloadTemplate(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['tahun', 'wilayah', 'label_dimensi', 'nilai', 'akhir_periode_data']);
            fputcsv($handle, ['2024', 'Delta Pawan', 'Laki-laki', '1250', '2024-12-31']);
            fputcsv($handle, ['2024', 'Delta Pawan', 'Perempuan', '1310', '2024-12-31']);
            fclose($handle);
        }, 'template-dataset-series.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function store(Request $request, DatasetImportService $importService): RedirectResponse
    {
        $validated = $request->validate([
            'dataset_id' => ['required', 'exists:datasets,id'],
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx', 'max:10240'],
        ]);

        $dataset = Dataset::findOrFail($validated['dataset_id']);

        try {
            $result = $importService->import($dataset, $request->file('file'));

            return redirect()
                ->route('backend.import.index')
                ->with('success', "Berhasil mengimpor {$result['saved']} dari {$result['read']} baris ke dataset \"{$dataset->judul}\".");
        } catch (Throwable $e) {
            return back()->with('error', 'Gagal mengimpor file: ' . $e->getMessage());
        }
    }
}
