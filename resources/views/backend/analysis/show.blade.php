<x-backend title="Hasil Analisis & Kurasi Narasi">
  <div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1 class="m-0">Hasil Analisis &amp; Kurasi Narasi</h1>
      <div>
        <form action="{{ route('backend.analysis.calculate', $dataset) }}" method="POST" class="d-inline">
          @csrf
          <button type="submit" class="btn btn-primary btn-sm">
            <i class="fas fa-sync-alt mr-1"></i> Hitung Ulang
          </button>
        </form>
        <x-Button.Kembali :href="route('backend.analysis.index')" />
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <h5 class="mb-1">{{ $dataset->judul }}</h5>
          <small class="text-muted">Sektor: {{ $dataset->sector?->nama_sektor ?? '-' }} | OPD: {{ $dataset->opd?->nama_opd ?? '-' }} | Satuan: {{ $dataset->satuan ?? '-' }}</small>
        </div>
      </div>

      {{-- Statistik Deskriptif --}}
      @php $stat = $dataset->descriptiveStatistics->first(); @endphp
      <div class="card card-info">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i> Statistik Deskriptif</h3>
        </div>
        <div class="card-body">
          @if ($stat)
            <div class="row text-center">
              <div class="col-md-3 col-6 mb-3"><div class="border rounded p-2"><small class="text-muted d-block">Jumlah Data (N)</small><strong>{{ $stat->jumlah_data }}</strong></div></div>
              <div class="col-md-3 col-6 mb-3"><div class="border rounded p-2"><small class="text-muted d-block">Mean (Rata-rata)</small><strong>{{ number_format((float) $stat->nilai_mean, 2, ',', '.') }}</strong></div></div>
              <div class="col-md-3 col-6 mb-3"><div class="border rounded p-2"><small class="text-muted d-block">Median</small><strong>{{ number_format((float) $stat->nilai_median, 2, ',', '.') }}</strong></div></div>
              <div class="col-md-3 col-6 mb-3"><div class="border rounded p-2"><small class="text-muted d-block">Modus</small><strong>{{ $stat->nilai_modus }}</strong></div></div>
              <div class="col-md-3 col-6"><div class="border rounded p-2"><small class="text-muted d-block">Minimum</small><strong>{{ number_format((float) $stat->nilai_min, 2, ',', '.') }}</strong></div></div>
              <div class="col-md-3 col-6"><div class="border rounded p-2"><small class="text-muted d-block">Maksimum</small><strong>{{ number_format((float) $stat->nilai_max, 2, ',', '.') }}</strong></div></div>
              <div class="col-md-3 col-6"><div class="border rounded p-2"><small class="text-muted d-block">Range</small><strong>{{ number_format((float) $stat->nilai_range, 2, ',', '.') }}</strong></div></div>
              <div class="col-md-3 col-6"><div class="border rounded p-2"><small class="text-muted d-block">Standar Deviasi</small><strong>{{ number_format((float) $stat->standar_deviasi, 2, ',', '.') }}</strong></div></div>
            </div>
          @else
            <p class="text-muted mb-0">Statistik deskriptif belum dihitung. Klik tombol <strong>Hitung Ulang</strong> di atas.</p>
          @endif
        </div>
      </div>

      {{-- Analisis Tren & Kurasi Narasi --}}
      @php $trend = $dataset->trendAnalyses->first(); @endphp
      <div class="card card-success">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-chart-line mr-1"></i> Analisis Tren &amp; Kurasi Narasi</h3>
        </div>
        <div class="card-body">
          @if ($trend)
            <table class="table table-bordered table-sm mb-3">
              <tr><th width="220">Periode</th><td>{{ $trend->periode_awal }} s/d {{ $trend->periode_akhir }}</td></tr>
              <tr><th>Nilai Awal &rarr; Akhir</th><td>{{ number_format((float) $trend->nilai_awal, 2, ',', '.') }} &rarr; {{ number_format((float) $trend->nilai_akhir, 2, ',', '.') }}</td></tr>
              <tr><th>Selisih Absolut</th><td>{{ number_format((float) $trend->selisih_absolut, 2, ',', '.') }}</td></tr>
              <tr><th>Pertumbuhan (%)</th><td>{{ $trend->persentase_pertumbuhan !== null ? number_format((float) $trend->persentase_pertumbuhan, 2, ',', '.') . '%' : '-' }}</td></tr>
              <tr><th>Arah Tren</th><td><span class="badge badge-primary text-uppercase">{{ $trend->arah_tren }}</span></td></tr>
              <tr><th>Interpretasi Otomatis</th><td>{{ $trend->interpretasi_otomatis }}</td></tr>
            </table>

            <form action="{{ route('backend.analysis.narrative.update', $trend) }}" method="POST">
              @csrf
              @method('PATCH')
              <div class="form-group">
                <label>Catatan Interpretasi Manual (Kurasi Admin)</label>
                <textarea name="catatan_admin" rows="3" class="form-control" placeholder="Tambahkan catatan/narasi interpretasi untuk publik...">{{ old('catatan_admin', $trend->catatan_admin) }}</textarea>
              </div>
              <button type="submit" class="btn btn-success btn-sm">
                <i class="fas fa-save mr-1"></i> Simpan Catatan Narasi
              </button>
            </form>
          @else
            <p class="text-muted mb-0">Analisis tren belum dihitung.</p>
          @endif
        </div>
      </div>
    </div>
  </section>
</x-backend>
