<x-backend title="Dashboard Analisis & Monitoring">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2 align-items-center">
        <div class="col-sm-6">
          <h1 class="m-0">Dashboard Analisis &amp; Monitoring</h1>
        </div>
        <div class="col-sm-6 text-sm-right">
          <span class="badge badge-{{ $apiStatus['connected'] ? 'success' : 'warning' }} p-2">
            <i class="fas fa-{{ $apiStatus['connected'] ? 'plug' : 'exclamation-triangle' }} mr-1"></i>
            API Satu Data: {{ $apiStatus['message'] }}
          </span>
          <a href="{{ route('backend.sync.index') }}" class="btn btn-primary btn-sm ml-1">
            <i class="fas fa-sync-alt mr-1"></i> Sinkronisasi
          </a>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      {{-- KPI Info Boxes --}}
      <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box mb-3">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-database"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Total Dataset</span>
              <span class="info-box-number">{{ number_format($stats['total_datasets']) }}</span>
              <small class="text-muted">{{ $stats['published_datasets'] }} Published ({{ $stats['publish_rate'] }}%)</small>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box mb-3">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-calculator"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Dataset Teranalisis</span>
              <span class="info-box-number">{{ number_format($stats['analyzed_datasets']) }}</span>
              <small class="text-muted">{{ number_format($stats['total_series']) }} baris data series</small>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box mb-3">
            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-building"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">OPD &amp; Sektor</span>
              <span class="info-box-number">{{ $stats['total_opds'] }} OPD</span>
              <small class="text-muted">{{ $stats['total_sectors'] }} Sektor &bull; {{ $stats['total_regions'] }} Wilayah</small>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box mb-3">
            <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-lock-open"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Keterbukaan Data</span>
              <span class="info-box-number">{{ $stats['open_data'] }} Terbuka</span>
              <small class="text-muted">{{ $stats['closed_data'] }} Tertutup</small>
            </div>
          </div>
        </div>
      </div>

      {{-- Charts Row 1: Sektor & Status Publikasi/Sumber --}}
      <div class="row">
        <div class="col-lg-8 mb-3">
          <div class="card card-outline card-primary h-100 mb-0">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i> Distribusi Dataset per Sektor (Top 10)</h3>
            </div>
            <div class="card-body">
              <div style="position: relative; height: 260px; width: 100%;">
                <canvas id="sectorChart"></canvas>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4 mb-3">
          <div class="card card-outline card-info h-100 mb-0">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-chart-pie mr-1"></i> Status Publikasi &amp; Sumber</h3>
            </div>
            <div class="card-body d-flex flex-column justify-content-between">
              <div style="position: relative; height: 190px; width: 100%;">
                <canvas id="statusDonutChart"></canvas>
              </div>
              <div class="row mt-3 pt-2 border-top text-center small">
                <div class="col-4"><strong>{{ $stats['api_source'] }}</strong><br><span class="text-muted">Dari API</span></div>
                <div class="col-4"><strong>{{ $stats['manual_source'] }}</strong><br><span class="text-muted">Manual</span></div>
                <div class="col-4"><strong>{{ $stats['draft_datasets'] }}</strong><br><span class="text-muted">Draft</span></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Charts Row 2: Top OPD & Arah Tren --}}
      <div class="row">
        <div class="col-lg-8 mb-3">
          <div class="card card-outline card-warning h-100 mb-0">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-building mr-1"></i> Top 8 OPD Produsen Dataset</h3>
            </div>
            <div class="card-body">
              <div style="position: relative; height: 250px; width: 100%;">
                <canvas id="opdChart"></canvas>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4 mb-3">
          <div class="card card-outline card-success h-100 mb-0">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-chart-line mr-1"></i> Ringkasan Arah Tren</h3>
            </div>
            <div class="card-body d-flex flex-column justify-content-between">
              <div style="position: relative; height: 200px; width: 100%;">
                <canvas id="trendChart"></canvas>
              </div>
              <div class="mt-3 text-center">
                <a href="{{ route('backend.analysis.index') }}" class="btn btn-sm btn-outline-success">
                  <i class="fas fa-calculator mr-1"></i> Buka Mesin Analisis
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Tables Row 3: Dataset Populer, Sinkronisasi, & Aktivitas --}}
      <div class="row">
        <div class="col-lg-6">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-fire text-danger mr-1"></i> Dataset Paling Banyak Dilihat</h3>
            </div>
            <div class="card-body table-responsive p-0">
              <table class="table table-hover table-sm mb-0">
                <thead>
                  <tr>
                    <th>Judul Dataset</th>
                    <th>Status</th>
                    <th class="text-right">Views</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($topDatasets as $ds)
                    <tr>
                      <td>
                        <a href="{{ route('backend.datasets.show', $ds) }}">{{ \Illuminate\Support\Str::limit($ds->judul, 45) }}</a>
                        <br><small class="text-muted">{{ $ds->sector?->nama_sektor ?? '-' }}</small>
                      </td>
                      <td>
                        <span class="badge badge-{{ $ds->is_published ? 'success' : 'secondary' }}">
                          {{ $ds->is_published ? 'Published' : 'Draft' }}
                        </span>
                      </td>
                      <td class="text-right"><strong>{{ $ds->viewer_count }}</strong></td>
                    </tr>
                  @empty
                    <tr><td colspan="3" class="text-center text-muted py-3">Belum ada dataset.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-sync-alt mr-1"></i> Riwayat Sinkronisasi &amp; Aktivitas</h3>
            </div>
            <div class="card-body table-responsive p-0">
              <table class="table table-hover table-sm mb-0">
                <thead>
                  <tr>
                    <th>Sumber / Aksi</th>
                    <th>Status / Detail</th>
                    <th>Waktu</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($latestSyncs as $sync)
                    <tr>
                      <td><span class="badge badge-info">{{ $sync->sumber }}</span></td>
                      <td>
                        <span class="badge badge-{{ $sync->status === 'success' ? 'success' : 'danger' }}">{{ $sync->status }}</span>
                        <small>{{ $sync->total_data_tersimpan }}/{{ $sync->total_data_dibaca }} data</small>
                      </td>
                      <td><small>{{ $sync->created_at?->diffForHumans() }}</small></td>
                    </tr>
                  @endforeach
                  @foreach ($recentActivities->take(3) as $log)
                    <tr>
                      <td><span class="badge badge-secondary">{{ $log->aksi }}</span></td>
                      <td><small>{{ \Illuminate\Support\Str::limit($log->deskripsi, 42) }}</small></td>
                      <td><small>{{ $log->created_at?->diffForHumans() }}</small></td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  @push('scripts')
    <script src="{{ url('public/backend') }}/plugins/chart.js/Chart.min.js"></script>
    <script>
      // 1. Sector Distribution Bar Chart
      new Chart(document.getElementById('sectorChart').getContext('2d'), {
        type: 'bar',
        data: {
          labels: @json($sectorDistribution->pluck('nama_sektor')),
          datasets: [{
            label: 'Jumlah Dataset',
            data: @json($sectorDistribution->pluck('datasets_count')),
            backgroundColor: '#17a2b8',
            borderColor: '#117a8b',
            borderWidth: 1
          }]
        },
        options: {
          maintainAspectRatio: false,
          legend: { display: false },
          scales: { yAxes: [{ ticks: { beginAtZero: true } }] }
        }
      });

      // 2. Status Publikasi Donut Chart
      new Chart(document.getElementById('statusDonutChart').getContext('2d'), {
        type: 'doughnut',
        data: {
          labels: ['Published', 'Draft'],
          datasets: [{
            data: [{{ $stats['published_datasets'] }}, {{ $stats['draft_datasets'] }}],
            backgroundColor: ['#28a745', '#6c757d']
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          legend: { position: 'bottom' }
        }
      });

      // 3. Top OPD Horizontal Bar Chart
      new Chart(document.getElementById('opdChart').getContext('2d'), {
        type: 'horizontalBar',
        data: {
          labels: @json($topOpds->map(fn ($o) => \Illuminate\Support\Str::limit($o->singkatan ?: $o->nama_opd, 35))),
          datasets: [{
            label: 'Jumlah Dataset',
            data: @json($topOpds->pluck('datasets_count')),
            backgroundColor: '#ffc107'
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          legend: { display: false },
          scales: { xAxes: [{ ticks: { beginAtZero: true } }] }
        }
      });

      // 4. Trend Direction Doughnut Chart
      new Chart(document.getElementById('trendChart').getContext('2d'), {
        type: 'doughnut',
        data: {
          labels: @json($trendDistribution->keys()->map(fn ($k) => strtoupper($k))->values()),
          datasets: [{
            data: @json($trendDistribution->values()),
            backgroundColor: ['#28a745', '#dc3545', '#17a2b8', '#ffc107', '#6c757d']
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          legend: { position: 'bottom' }
        }
      });
    </script>
  @endpush
</x-backend>
