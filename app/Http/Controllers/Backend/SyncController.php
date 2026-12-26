<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ApiSyncLog;
use App\Services\SatuDataSyncService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SyncController extends Controller
{
    public function index(): View
    {
        $defaultEndpoint = config('services.satudata.endpoint', 'https://satudata.ketapangkab.go.id/api/3/action/package_search');
        $logs = ApiSyncLog::with('user')
            ->where('sumber', 'api_satudata')
            ->latest()
            ->paginate(15);

        return view('backend.sync.index', compact('defaultEndpoint', 'logs'));
    }

    public function run(Request $request, SatuDataSyncService $syncService): RedirectResponse
    {
        $validated = $request->validate([
            'endpoint' => ['required', 'url', 'max:255'],
        ]);

        $log = $syncService->sync($validated['endpoint']);

        $flashType = $log->status === 'failed' ? 'error' : 'success';

        return redirect()
            ->route('backend.sync.index')
            ->with($flashType, "Sinkronisasi {$log->status}: {$log->pesan_log}");
    }

    public function uploadJson(Request $request, SatuDataSyncService $syncService): RedirectResponse
    {
        $request->validate([
            'json_file' => ['required', 'file', 'mimes:json,txt', 'max:20480'],
        ]);

        $log = $syncService->syncFromJsonFile($request->file('json_file'));

        $flashType = $log->status === 'failed' ? 'error' : 'success';

        return redirect()
            ->route('backend.sync.index')
            ->with($flashType, "Upload JSON {$log->status}: {$log->pesan_log}");
    }
}
