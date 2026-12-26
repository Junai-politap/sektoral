<x-frontend title="Katalog Data Sektoral">
    <div class="container-fluid bg-primary py-4 mb-4">
        <div class="container">
            <h2 class="text-white mb-1">Katalog &amp; Pencarian Data Multi-Sektoral</h2>
            <p class="text-white-50 mb-0">Temukan dataset resmi Kabupaten Ketapang berdasarkan sektor, OPD produsen, wilayah, dan periode tahun.</p>
        </div>
    </div>

    <div class="container pb-5">
        {{-- Filter Form --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('frontend.datasets.index') }}" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Kata Kunci</label>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Judul atau definisi indikator...">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Sektor</label>
                        <select name="sector_id" class="form-select">
                            <option value="">Semua Sektor</option>
                            @foreach ($sectors as $s)
                                <option value="{{ $s->id }}" {{ request('sector_id') == $s->id ? 'selected' : '' }}>{{ $s->nama_sektor }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">OPD Produsen</label>
                        <select name="opd_id" class="form-select">
                            <option value="">Semua OPD</option>
                            @foreach ($opds as $o)
                                <option value="{{ $o->id }}" {{ request('opd_id') == $o->id ? 'selected' : '' }}>{{ $o->singkatan ?: $o->nama_opd }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Wilayah</label>
                        <select name="region_id" class="form-select">
                            <option value="">Semua Wilayah</option>
                            @foreach ($regions as $r)
                                <option value="{{ $r->id }}" {{ request('region_id') == $r->id ? 'selected' : '' }}>{{ $r->nama_wilayah }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Tahun</label>
                        <select name="tahun" class="form-select">
                            <option value="">Semua Tahun</option>
                            @foreach ($years as $y)
                                <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 d-flex justify-content-end gap-2">
                        <a href="{{ route('frontend.datasets.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                        <button type="submit" class="btn btn-primary btn-sm px-4"><i class="fas fa-filter me-1"></i> Terapkan Filter</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- List Dataset --}}
        <div class="row g-4">
            @forelse ($datasets as $dataset)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary">{{ $dataset->sector?->nama_sektor ?? 'Sektoral' }}</span>
                                    <small class="text-muted"><i class="fas fa-eye me-1"></i>{{ $dataset->viewer_count }}</small>
                                </div>
                                <h5 class="card-title">
                                    <a href="{{ route('frontend.datasets.show', $dataset) }}" class="text-dark text-decoration-none">
                                        {{ $dataset->judul }}
                                    </a>
                                </h5>
                                <p class="text-muted small">{{ \Illuminate\Support\Str::limit($dataset->definisi, 100) }}</p>
                            </div>
                            <div class="border-top pt-3 mt-2 d-flex justify-content-between align-items-center">
                                <small class="text-muted">{{ $dataset->opd?->singkatan ?? $dataset->opd?->nama_opd ?? '-' }} &bull; {{ $dataset->series_count }} baris</small>
                                <a href="{{ route('frontend.datasets.show', $dataset) }}" class="btn btn-sm btn-outline-primary rounded-pill">Lihat</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">Tidak ditemukan dataset yang sesuai dengan kriteria pencarian.</div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $datasets->links() }}</div>
    </div>
</x-frontend>
