<x-frontend title="Dashboard Publik">
    {{-- Hero / Banner --}}
    <div class="container-fluid bg-primary py-5 mb-5">
        <div class="container py-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-8 text-white">
                    <span class="badge bg-secondary text-white mb-2 px-3 py-2">Portal Satu Data Kabupaten Ketapang</span>
                    <h1 class="display-5 text-white fw-bold mb-3">Analisis Statistik Deskriptif &amp; Tren Data Multi-Sektoral</h1>
                    <p class="fs-5 text-white-50 mb-4">
                        Eksplorasi indikator pembangunan lintas sektor, statistik deskriptif otomatis, serta visualisasi tren antarwaktu secara terbuka dan terverifikasi.
                    </p>
                    <form action="{{ route('frontend.datasets.index') }}" method="GET" class="d-flex gap-2">
                        <input type="search" name="search" class="form-control form-control-lg" placeholder="Cari indikator atau dataset sektoral...">
                        <button type="submit" class="btn btn-secondary px-4 fw-bold">Cari</button>
                    </form>
                </div>
                <div class="col-lg-4 text-center d-none d-lg-block">
                    <div class="bg-white bg-opacity-10 rounded p-4 text-white">
                        <i class="fas fa-chart-line fa-5x text-secondary mb-3"></i>
                        <h5 class="text-white mb-1">Data Terbuka &amp; Terukur</h5>
                        <small class="text-white-50">Statistik Deskriptif &amp; Year-over-Year</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="container-fluid counter-facts py-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-xl-3">
                    <div class="counter">
                        <div class="counter-icon"><i class="fas fa-database"></i></div>
                        <div class="counter-content">
                            <h3>Dataset Published</h3>
                            <span class="counter-value">{{ $kpi['datasets'] }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="counter">
                        <div class="counter-icon"><i class="fas fa-layer-group"></i></div>
                        <div class="counter-content">
                            <h3>Sektor Data</h3>
                            <span class="counter-value">{{ $kpi['sectors'] }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="counter">
                        <div class="counter-icon"><i class="fas fa-building"></i></div>
                        <div class="counter-content">
                            <h3>OPD Produsen</h3>
                            <span class="counter-value">{{ $kpi['opds'] }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="counter">
                        <div class="counter-icon"><i class="fas fa-table"></i></div>
                        <div class="counter-content">
                            <h3>Baris Data Series</h3>
                            <span class="counter-value">{{ $kpi['series'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sektor Multi-Sektoral --}}
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="sub-title text-primary">KATEGORI</h5>
                <h2 class="mb-0">Sektor Data Kabupaten Ketapang</h2>
            </div>
            <a href="{{ route('frontend.datasets.index') }}" class="btn btn-outline-primary rounded-pill px-4">Lihat Semua Dataset</a>
        </div>
        <div class="row g-3">
            @forelse ($sectors as $sector)
                <div class="col-md-4 col-lg-3">
                    <a href="{{ route('frontend.datasets.index', ['sector_id' => $sector->id]) }}" class="card h-100 border-0 shadow-sm text-decoration-none">
                        <div class="card-body d-flex align-items-center">
                            <div class="bg-light rounded-circle p-3 me-3 text-primary">
                                <i class="{{ $sector->ikon ?: 'fas fa-folder-open' }} fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="text-dark mb-1">{{ $sector->nama_sektor }}</h6>
                                <small class="text-muted">{{ $sector->datasets_count }} dataset</small>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12"><p class="text-muted">Belum ada data sektor tersedia.</p></div>
            @endforelse
        </div>
    </div>

    {{-- Indikator Prioritas & Tren Terbaru --}}
    <div class="container-fluid bg-light py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <h4 class="mb-3"><i class="fas fa-star text-secondary me-2"></i>Sorotan Indikator Prioritas</h4>
                    @forelse ($priorityDatasets as $ds)
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <span class="badge bg-primary mb-1">{{ $ds->sector?->nama_sektor ?? 'Umum' }}</span>
                                        @if ($ds->level_prioritas)
                                            <span class="badge bg-secondary mb-1">{{ $ds->level_prioritas }}</span>
                                        @endif
                                        <h6 class="mb-1">
                                            <a href="{{ route('frontend.datasets.show', $ds) }}" class="text-dark text-decoration-none">{{ $ds->judul }}</a>
                                        </h6>
                                        <small class="text-muted">{{ $ds->opd?->nama_opd ?? '-' }} | Satuan: {{ $ds->satuan ?? '-' }}</small>
                                    </div>
                                    <a href="{{ route('frontend.datasets.show', $ds) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="card border-0 shadow-sm"><div class="card-body text-muted">Belum ada dataset yang dipublikasikan.</div></div>
                    @endforelse
                </div>

                <div class="col-lg-6">
                    <h4 class="mb-3"><i class="fas fa-chart-line text-primary me-2"></i>Analisis Tren Terbaru</h4>
                    @forelse ($latestTrends as $trend)
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge bg-info text-dark text-uppercase">{{ $trend->arah_tren }}</span>
                                    <small class="text-muted">{{ $trend->periode_awal }} &ndash; {{ $trend->periode_akhir }}</small>
                                </div>
                                <h6 class="mb-1">
                                    <a href="{{ route('frontend.trends', ['dataset_a' => $trend->dataset_id]) }}" class="text-dark text-decoration-none">
                                        {{ $trend->dataset?->judul ?? '-' }}
                                    </a>
                                </h6>
                                <p class="text-muted small mb-0">{{ \Illuminate\Support\Str::limit($trend->catatan_admin ?: $trend->interpretasi_otomatis, 110) }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="card border-0 shadow-sm"><div class="card-body text-muted">Belum ada hasil analisis tren terbaru.</div></div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Dataset Paling Sering Dilihat --}}
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0"><i class="fas fa-fire text-danger me-2"></i>Dataset Paling Sering Dilihat</h4>
            <a href="{{ route('frontend.trends') }}" class="btn btn-sm btn-primary rounded-pill px-3">Buka Visualisasi Tren</a>
        </div>
        <div class="row g-3">
            @forelse ($popularDatasets as $pop)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="badge bg-light text-primary">{{ $pop->sector?->nama_sektor ?? 'Sektoral' }}</span>
                                    <small class="text-muted"><i class="fas fa-eye me-1"></i>{{ $pop->viewer_count }}</small>
                                </div>
                                <h6><a href="{{ route('frontend.datasets.show', $pop) }}" class="text-dark text-decoration-none">{{ $pop->judul }}</a></h6>
                            </div>
                            <small class="text-muted mt-2">{{ $pop->opd?->singkatan ?? $pop->opd?->nama_opd ?? '-' }}</small>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><p class="text-muted">Belum ada dataset populer.</p></div>
            @endforelse
        </div>
    </div>
</x-frontend>
