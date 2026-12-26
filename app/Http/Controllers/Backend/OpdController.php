<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Opd;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OpdController extends Controller
{
    public function index(Request $request): View
    {
        $opds = Opd::withCount('datasets')
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->string('search')->toString();
                $q->where('nama_opd', 'like', "%{$search}%")
                    ->orWhere('singkatan', 'like', "%{$search}%");
            })
            ->orderBy('nama_opd')
            ->paginate(15)
            ->withQueryString();

        return view('backend.opds.index', compact('opds'));
    }

    public function create(): View
    {
        return view('backend.opds.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'api_opd_id' => ['nullable', 'string', 'max:20', 'unique:opds,api_opd_id'],
            'nama_opd' => ['required', 'string', 'max:200'],
            'singkatan' => ['nullable', 'string', 'max:50'],
        ]);

        $opd = Opd::create($validated);

        ActivityLogger::log('create_opd', 'opds', $opd->id, "Menambahkan OPD: {$opd->nama_opd}");

        return redirect()->route('backend.opds.index')->with('success', 'Data OPD berhasil ditambahkan.');
    }

    public function show(Opd $opd): View
    {
        $opd->loadCount('datasets');

        return view('backend.opds.show', compact('opd'));
    }

    public function edit(Opd $opd): View
    {
        return view('backend.opds.edit', compact('opd'));
    }

    public function update(Request $request, Opd $opd): RedirectResponse
    {
        $validated = $request->validate([
            'api_opd_id' => ['nullable', 'string', 'max:20', Rule::unique('opds', 'api_opd_id')->ignore($opd->id)],
            'nama_opd' => ['required', 'string', 'max:200'],
            'singkatan' => ['nullable', 'string', 'max:50'],
        ]);

        $opd->update($validated);

        ActivityLogger::log('update_opd', 'opds', $opd->id, "Memperbarui OPD: {$opd->nama_opd}");

        return redirect()->route('backend.opds.index')->with('success', 'Data OPD berhasil diperbarui.');
    }

    public function destroy(Opd $opd): RedirectResponse
    {
        $nama = $opd->nama_opd;
        $id = $opd->id;
        $opd->delete();

        ActivityLogger::log('delete_opd', 'opds', $id, "Menghapus OPD: {$nama}");

        return redirect()->route('backend.opds.index')->with('success', 'Data OPD berhasil dihapus.');
    }
}
