<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Region;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegionController extends Controller
{
    public function index(Request $request): View
    {
        $regions = Region::withCount('datasets')
            ->when($request->filled('tingkat'), fn ($q) => $q->where('tingkat', $request->string('tingkat')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->string('search')->toString();
                $q->where('nama_wilayah', 'like', "%{$search}%")
                    ->orWhere('kode_wilayah', 'like', "%{$search}%");
            })
            ->orderBy('nama_wilayah')
            ->paginate(15)
            ->withQueryString();

        return view('backend.regions.index', compact('regions'));
    }

    public function create(): View
    {
        return view('backend.regions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'api_wilayah_id' => ['nullable', 'integer', 'unique:regions,api_wilayah_id'],
            'kode_wilayah' => ['nullable', 'string', 'max:20'],
            'nama_wilayah' => ['required', 'string', 'max:150'],
            'tingkat' => ['required', Rule::in(['kabupaten', 'kecamatan', 'desa'])],
        ]);

        $region = Region::create($validated);

        ActivityLogger::log('create_region', 'regions', $region->id, "Menambahkan Wilayah: {$region->nama_wilayah}");

        return redirect()->route('backend.regions.index')->with('success', 'Data Wilayah berhasil ditambahkan.');
    }

    public function show(Region $region): View
    {
        $region->loadCount(['datasets', 'datasetSeries']);

        return view('backend.regions.show', compact('region'));
    }

    public function edit(Region $region): View
    {
        return view('backend.regions.edit', compact('region'));
    }

    public function update(Request $request, Region $region): RedirectResponse
    {
        $validated = $request->validate([
            'api_wilayah_id' => ['nullable', 'integer', Rule::unique('regions', 'api_wilayah_id')->ignore($region->id)],
            'kode_wilayah' => ['nullable', 'string', 'max:20'],
            'nama_wilayah' => ['required', 'string', 'max:150'],
            'tingkat' => ['required', Rule::in(['kabupaten', 'kecamatan', 'desa'])],
        ]);

        $region->update($validated);

        ActivityLogger::log('update_region', 'regions', $region->id, "Memperbarui Wilayah: {$region->nama_wilayah}");

        return redirect()->route('backend.regions.index')->with('success', 'Data Wilayah berhasil diperbarui.');
    }

    public function destroy(Region $region): RedirectResponse
    {
        $nama = $region->nama_wilayah;
        $id = $region->id;
        $region->delete();

        ActivityLogger::log('delete_region', 'regions', $id, "Menghapus Wilayah: {$nama}");

        return redirect()->route('backend.regions.index')->with('success', 'Data Wilayah berhasil dihapus.');
    }
}
