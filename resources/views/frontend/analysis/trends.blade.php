<x-frontend title="Analisis Tren & Komparasi Multi-Sektoral">
    <div class="container-fluid bg-primary py-4 mb-4">
        <div class="container">
            <h2 class="text-white mb-1">Visualisasi Grafik &amp; Analisis Tren Multi-Sektoral</h2>
            <p class="text-white-50 mb-0">Pantau pergerakan nilai antarwaktu, perbandingan antar-wilayah, dan komparasi dua indikator lintas sektor.</p>
        </div>
    </div>

    <div class="container pb-5">
        {{-- Pemilih Indikator (Single / Komparasi Multi-Sektoral) --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('frontend.trends') }}" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label small fw-bold">Indikator Utama</label>
                        <select name="dataset_a" class="form-select">
                            @foreach ($availableDatasets as $ds)
                                <option value="{{ $ds->id }}" {{ $datasetA?->id === $ds->id ? 'selected' : '' }}>
                                    [{{ $ds->sector?->nama_sektor ?? 'Umum' }}] {{ $ds->judul }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-bold">Pembanding Multi-Sektoral <small class="text-muted">(opsional)</small></label>
                        <select name="dataset_b" class="form-select">
                            <option value="">-- Tidak ada pembanding --</option>
                            @foreach ($availableDatasets as $ds)
                                <option value="{{ $ds->id }}" {{ $datasetB?->id === $ds->id ? 'selected' : '' }}>
                                    [{{ $ds->sector?->nama_sektor ?? 'Umum' }}] {{ $ds->judul }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-chart-line me-1"></i> Tampilkan</button>
                    </div>
                </form>
            </div>
        </div>

        @if ($datasetA && $seriesA->isNotEmpty())
            <div class="row g-4">
                {{-- Line / Area Chart Tren Antarwaktu --}}
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Grafik Tren Antarwaktu {{ $datasetB ? '(Komparasi Multi-Sektoral)' : '' }}</span>
                            @if ($trendA = $datasetA->trendAnalyses->first())
                                <span class="badge bg-primary text-uppercase">Arah Tren: {{ $trendA->arah_tren }}</span>
                            @endif
                        </div>
                        <div class="card-body">
                            <canvas id="trendLineChart" height="120"></canvas>
                            @if ($trendA = $datasetA->trendAnalyses->first())
                                <div class="alert alert-light border mt-3 mb-0">
                                    <strong>Narasi Analisis ({{ $datasetA->judul }}):</strong><br>
                                    {{ $trendA->catatan_admin ?: $trendA->interpretasi_otomatis }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Bar Chart Perbandingan Wilayah / Dimensi --}}
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white fw-bold">Perbandingan Wilayah / Kategori</div>
                        <div class="card-body">
                            <canvas id="breakdownBarChart" height="220"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-info">Belum ada dataset published dengan data series untuk ditampilkan pada grafik tren.</div>
        @endif
    </div>

    @push('scripts')
        @if ($datasetA && $seriesA->isNotEmpty())
            <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
            <script>
                @php
                    $years = $seriesA->pluck('tahun')
                        ->merge($seriesB->pluck('tahun'))
                        ->unique()
                        ->sort()
                        ->values();
                    $mapA = $seriesA->pluck('total_nilai', 'tahun');
                    $mapB = $seriesB->pluck('total_nilai', 'tahun');
                @endphp

                const years = @json($years);
                const dataA = years.map(y => @json($mapA)[y] !== undefined ? Number(@json($mapA)[y]) : null);
                const datasets = [{
                    label: @json(\Illuminate\Support\Str::limit($datasetA->judul, 40)),
                    data: dataA,
                    borderColor: '#003A66',
                    backgroundColor: 'rgba(0, 58, 102, 0.15)',
                    fill: true,
                    tension: 0.3
                }];

                @if ($datasetB && $seriesB->isNotEmpty())
                    const dataB = years.map(y => @json($mapB)[y] !== undefined ? Number(@json($mapB)[y]) : null);
                    datasets.push({
                        label: @json(\Illuminate\Support\Str::limit($datasetB->judul, 40)),
                        data: dataB,
                        borderColor: '#E02454',
                        backgroundColor: 'rgba(224, 36, 84, 0.12)',
                        fill: true,
                        tension: 0.3
                    });
                @endif

                new Chart(document.getElementById('trendLineChart'), {
                    type: 'line',
                    data: { labels: years, datasets: datasets },
                    options: { responsive: true }
                });

                new Chart(document.getElementById('breakdownBarChart'), {
                    type: 'bar',
                    data: {
                        labels: @json($breakdownA->keys()->values()),
                        datasets: [{
                            label: @json($datasetA->satuan ?: 'Total'),
                            data: @json($breakdownA->values()->map(fn ($v) => (float) $v)),
                            backgroundColor: '#003A66'
                        }]
                    },
                    options: { responsive: true }
                });
            </script>
        @endif
    @endpush
</x-frontend>
