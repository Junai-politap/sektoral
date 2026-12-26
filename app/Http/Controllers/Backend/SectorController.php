<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Sector;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SectorController extends Controller
{
    public function index(Request $request): View
    {
        $sectors = Sector::withCount('datasets')
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->string('search')->toString();
                $q->where('nama_sektor', 'like', "%{$search}%");
            })
            ->orderBy('nama_sektor')
            ->paginate(15)
            ->withQueryString();

        return view('backend.sectors.index', compact('sectors'));
    }

    public function create(): View
    {
        return view('backend.sectors.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'api_kategori_id' => ['nullable', 'string', 'max:20', 'unique:sectors,api_kategori_id'],
            'nama_sektor' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:160', 'unique:sectors,slug'],
            'ikon' => ['nullable', 'string', 'max:100'],
        ]);

        $validated['slug'] = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['nama_sektor']);

        $sector = Sector::create($validated);

        ActivityLogger::log('create_sector', 'sectors', $sector->id, "Menambahkan Sektor: {$sector->nama_sektor}");

        return redirect()->route('backend.sectors.index')->with('success', 'Data Sektor berhasil ditambahkan.');
    }

    public function show(Sector $sector): View
    {
        $sector->loadCount('datasets');

        return view('backend.sectors.show', compact('sector'));
    }

    public function edit(Sector $sector): View
    {
        return view('backend.sectors.edit', compact('sector'));
    }

    public function update(Request $request, Sector $sector): RedirectResponse
    {
        $validated = $request->validate([
            'api_kategori_id' => ['nullable', 'string', 'max:20', Rule::unique('sectors', 'api_kategori_id')->ignore($sector->id)],
            'nama_sektor' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:160', Rule::unique('sectors', 'slug')->ignore($sector->id)],
            'ikon' => ['nullable', 'string', 'max:100'],
        ]);

        $validated['slug'] = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['nama_sektor']);

        $sector->update($validated);

        ActivityLogger::log('update_sector', 'sectors', $sector->id, "Memperbarui Sektor: {$sector->nama_sektor}");

        return redirect()->route('backend.sectors.index')->with('success', 'Data Sektor berhasil diperbarui.');
    }

    public function destroy(Sector $sector): RedirectResponse
    {
        $nama = $sector->nama_sektor;
        $id = $sector->id;
        $sector->delete();

        ActivityLogger::log('delete_sector', 'sectors', $id, "Menghapus Sektor: {$nama}");

        return redirect()->route('backend.sectors.index')->with('success', 'Data Sektor berhasil dihapus.');
    }
}
