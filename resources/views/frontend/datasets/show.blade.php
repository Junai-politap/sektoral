<x-frontend :title="$dataset->judul">
    <div class="container-fluid bg-primary py-4 mb-4">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="text-white">
                <span class="badge bg-secondary mb-2">{{ $dataset->sector?->nama_sektor ?? 'Umum' }}</span>
                <h2 class="text-white mb-1">{{ $dataset->judul }}</h2>
                <small class="text-white-50">
                    OPD: {{ $dataset->opd?->nama_opd ?? '-' }} | Satuan: {{ $dataset->satuan ?? '-' }} | Dilihat: {{ $dataset->viewer_count }} kali
                </small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('frontend.datasets.export-csv', $dataset) }}" class="btn btn-light btn-sm">
                    <i class="fas fa-file-csv me-1"></i> Ekspor CSV
                </a>
                <a href="{{ route('frontend.datasets.print', $dataset) }}" target="_blank" class="btn btn-secondary btn-sm">
                    <i class="fas fa-file-pdf me-1"></i> Laporan PDF / Cetak
                </a>
            </div>
        </div>
    </div>

    <div class="container pb-5">
        {{-- Metadata Indikator --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Metadata Indikator</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Definisi:</strong><br>{{ $dataset->definisi ?: '-' }}</p>
                        <p class="mb-0"><strong>Konsep:</strong><br>{{ $dataset->konsep ?: '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm table-bordered mb-0">
                            <tr><th width="160">Kode Referensi</th><td>{{ $dataset->kode_referensi ?? '-' }}</td></tr>
                            <tr><th>Sifat Data</th><td>{{ $dataset->sifat_data }}</td></tr>
                            <tr><th>Ukuran / Satuan</th><td>{{ $dataset->ukuran ?? '-' }} / {{ $dataset->satuan ?? '-' }}</td></tr>
                            <tr><th>Klasifikasi</th><td>{{ $dataset->klasifikasi ?? '-' }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Panel Statistik Deskriptif --}}
        @php $stat = $dataset->descriptiveStatistics->first(); @endphp
        @if ($stat)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">Ringkasan Statistik Deskriptif</div>
                <div class="card-body">
                    <div class="row text-center g-3">
                        <div class="col-6 col-md-3"><div class="p-3 bg-light rounded"><small class="text-muted d-block">Jumlah Data (N)</small><h5 class="mb-0">{{ $stat->jumlah_data }}</h5></div></div>
                        <div class="col-6 col-md-3"><div class="p-3 bg-light rounded"><small class="text-muted d-block">Mean (Rata-rata)</small><h5 class="mb-0">{{ number_format((float) $stat->nilai_mean, 2, ',', '.') }}</h5></div></div>
                        <div class="col-6 col-md-3"><div class="p-3 bg-light rounded"><small class="text-muted d-block">Median</small><h5 class="mb-0">{{ number_format((float) $stat->nilai_median, 2, ',', '.') }}</h5></div></div>
                        <div class="col-6 col-md-3"><div class="p-3 bg-light rounded"><small class="text-muted d-block">Modus</small><h5 class="mb-0">{{ $stat->nilai_modus }}</h5></div></div>
                        <div class="col-6 col-md-3"><div class="p-3 bg-light rounded"><small class="text-muted d-block">Minimum</small><h5 class="mb-0">{{ number_format((float) $stat->nilai_min, 2, ',', '.') }}</h5></div></div>
                        <div class="col-6 col-md-3"><div class="p-3 bg-light rounded"><small class="text-muted d-block">Maksimum</small><h5 class="mb-0">{{ number_format((float) $stat->nilai_max, 2, ',', '.') }}</h5></div></div>
                        <div class="col-6 col-md-3"><div class="p-3 bg-light rounded"><small class="text-muted d-block">Range</small><h5 class="mb-0">{{ number_format((float) $stat->nilai_range, 2, ',', '.') }}</h5></div></div>
                        <div class="col-6 col-md-3"><div class="p-3 bg-light rounded"><small class="text-muted d-block">Standar Deviasi</small><h5 class="mb-0">{{ number_format((float) $stat->standar_deviasi, 2, ',', '.') }}</h5></div></div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Grafik Tren Mini + Narasi --}}
        @php $trend = $dataset->trendAnalyses->first(); @endphp
        @if ($yearlyChart->isNotEmpty())
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Grafik Pergerakan Nilai Antarwaktu</span>
                    @if ($trend)
                        <span class="badge bg-primary text-uppercase">Tren: {{ $trend->arah_tren }}</span>
                    @endif
                </div>
                <div class="card-body">
                    <canvas id="datasetTrendChart" height="90"></canvas>
                    @if ($trend)
                        <div class="alert alert-light border mt-3 mb-0">
                            <strong>Interpretasi:</strong> {{ $trend->catatan_admin ?: $trend->interpretasi_otomatis }}
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Tabel Rincian Data Series --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">Tabel Rincian Data</span>
                <div class="btn-group btn-group-sm">
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'tahun', 'dir' => $direction === 'asc' ? 'desc' : 'asc']) }}" class="btn btn-outline-secondary">
                        Urut Tahun ({{ $sortBy === 'tahun' ? strtoupper($direction) : 'ASC' }})
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'nilai', 'dir' => $direction === 'asc' ? 'desc' : 'asc']) }}" class="btn btn-outline-secondary">
                        Urut Nilai ({{ $sortBy === 'nilai' ? strtoupper($direction) : 'ASC' }})
                    </a>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Tahun</th>
                            <th>Wilayah</th>
                            <th>Label Dimensi</th>
                            <th class="text-end">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($series as $row)
                            <tr>
                                <td>{{ $loop->iteration + ($series->currentPage() - 1) * $series->perPage() }}</td>
                                <td><strong>{{ $row->tahun }}</strong></td>
                                <td>{{ $row->region?->nama_wilayah ?? 'Kabupaten Ketapang' }}</td>
                                <td>{{ $row->label_dimensi ?? '-' }}</td>
                                <td class="text-end fw-bold">{{ number_format((float) $row->nilai, 2, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">Belum ada data rincian.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">{{ $series->links() }}</div>
        </div>
    </div>

    @push('scripts')
        @if ($yearlyChart->isNotEmpty())
            <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
            <script>
                new Chart(document.getElementById('datasetTrendChart'), {
                    type: 'line',
                    data: {
                        labels: @json($yearlyChart->pluck('tahun')),
                        datasets: [{
                            label: @json($dataset->satuan ?: 'Nilai'),
                            data: @json($yearlyChart->pluck('total_nilai')->map(fn ($v) => (float) $v)),
                            borderColor: '#003A66',
                            backgroundColor: 'rgba(0, 58, 102, 0.12)',
                            fill: true,
                            tension: 0.3
                        }]
                    },
                    options: { responsive: true }
                });
            </script>
        @endif
    @endpush
</x-frontend>
