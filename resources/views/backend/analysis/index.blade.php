<x-backend title="Analisis Statistik & Tren">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Mesin Analisis Statistik Deskriptif &amp; Tren</h1>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <form method="GET" class="form-inline">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm mr-2" placeholder="Cari judul dataset...">
            <button type="submit" class="btn btn-sm btn-secondary">Cari</button>
          </form>
        </div>
        <div class="card-body table-responsive p-0">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>#</th>
                <th>Judul Dataset</th>
                <th>Baris Series</th>
                <th>Statistik Deskriptif</th>
                <th>Arah Tren</th>
                <th width="250">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($datasets as $dataset)
                @php
                  $stat = $dataset->descriptiveStatistics->first();
                  $trend = $dataset->trendAnalyses->first();
                @endphp
                <tr>
                  <td>{{ $loop->iteration + ($datasets->currentPage() - 1) * $datasets->perPage() }}</td>
                  <td>
                    <strong>{{ \Illuminate\Support\Str::limit($dataset->judul, 55) }}</strong>
                    <br><small class="text-muted">{{ $dataset->sector?->nama_sektor ?? '-' }}</small>
                  </td>
                  <td><span class="badge badge-info">{{ $dataset->series_count }}</span></td>
                  <td>
                    @if ($stat)
                      <span class="badge badge-success">N={{ $stat->jumlah_data }}, Mean={{ number_format((float) $stat->nilai_mean, 2, ',', '.') }}</span>
                    @else
                      <span class="badge badge-secondary">Belum dihitung</span>
                    @endif
                  </td>
                  <td>
                    @if ($trend)
                      <span class="badge badge-primary text-uppercase">{{ $trend->arah_tren }}</span>
                    @else
                      <span class="badge badge-secondary">-</span>
                    @endif
                  </td>
                  <td>
                    <form action="{{ route('backend.analysis.calculate', $dataset) }}" method="POST" class="d-inline">
                      @csrf
                      <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-calculator mr-1"></i> Hitung
                      </button>
                    </form>
                    <x-Button.Lihat :href="route('backend.analysis.show', $dataset)" label="Hasil & Narasi" />
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Belum ada dataset.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="card-footer">{{ $datasets->links() }}</div>
      </div>
    </div>
  </section>
</x-backend>
