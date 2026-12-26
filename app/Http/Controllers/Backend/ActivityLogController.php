<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $logs = ActivityLog::with('user')
            ->when($request->filled('aksi'), fn ($q) => $q->where('aksi', $request->string('aksi')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->string('search')->toString();
                $q->where('deskripsi', 'like', "%{$search}%")
                    ->orWhere('target_tabel', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $actions = ActivityLog::query()->select('aksi')->distinct()->pluck('aksi');

        return view('backend.activity-logs.index', compact('logs', 'actions'));
    }
}
