<x-backend title="Detail Dataset">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-md-5">
          <h1 class="m-0">Detail Dataset &amp; Deret Data</h1>
        </div>
        <div class="col-md-7 mt-2 mt-md-0">
          <div class="d-flex flex-wrap justify-content-md-end" style="gap: 6px;">
            <a href="{{ route('backend.datasets.export-csv', $dataset) }}" class="btn btn-success btn-sm">
              <i class="fas fa-file-csv mr-1"></i> Ekspor CSV
            </a>
            <form action="{{ route('backend.analysis.calculate', $dataset) }}" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="btn btn-primary btn-sm">
                <i class="fas fa-calculator mr-1"></i> Hitung Analisis
              </button>
            </form>
            <x-Button.Edit :href="route('backend.datasets.edit', $dataset)" />
            <x-Button.Kembali :href="route('backend.datasets.index')" />
          </div>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      {{-- Metadata --}}
      <div class="card">
        <div class="card-header">
          <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center" style="gap: 8px;">
            <h3 class="card-title mb-0">{{ $dataset->judul }}</h3>
            <form action="{{ route('backend.datasets.toggle-publish', $dataset) }}" method="POST">
              @csrf
              @method('PATCH')
              <button type="submit" class="btn btn-sm btn-{{ $dataset->is_published ? 'success' : 'secondary' }}">
                <i class="fas fa-{{ $dataset->is_published ? 'check-circle' : 'eye-slash' }} mr-1"></i>
                {{ $dataset->is_published ? 'Published (Klik untuk Draft)' : 'Draft (Klik untuk Publish)' }}
              </button>
            </form>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6 table-responsive">
              <table class="table table-sm table-bordered">
                <tr><th width="140">Sektor</th><td>{{ $dataset->sector?->nama_sektor ?? '-' }}</td></tr>
                <tr><th>OPD Produsen</th><td>{{ $dataset->opd?->nama_opd ?? '-' }}</td></tr>
                <tr><th>Wilayah</th><td>{{ $dataset->region?->nama_wilayah ?? '-' }}</td></tr>
                <tr><th>Satuan / Ukuran</th><td>{{ $dataset->satuan ?? '-' }} / {{ $dataset->ukuran ?? '-' }}</td></tr>
              </table>
            </div>
            <div class="col-md-6 table-responsive">
              <table class="table table-sm table-bordered">
                <tr><th width="140">Kode Referensi</th><td>{{ $dataset->kode_referensi ?? '-' }}</td></tr>
                <tr><th>Sifat Data</th><td>{{ $dataset->sifat_data }}</td></tr>
                <tr><th>Sumber Input</th><td><span class="badge badge-info">{{ $dataset->sumber_input }}</span></td></tr>
                <tr><th>Dilihat</th><td>{{ $dataset->viewer_count }} kali</td></tr>
              </table>
            </div>
          </div>
          @if ($dataset->definisi)
            <p class="mb-1"><strong>Definisi:</strong> {{ $dataset->definisi }}</p>
          @endif
          @if ($dataset->konsep)
            <p class="mb-0"><strong>Konsep:</strong> {{ $dataset->konsep }}</p>
          @endif
        </div>
      </div>

      {{-- Tambah Baris Series Manual --}}
      <div class="card card-outline card-primary">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-plus mr-1"></i> Tambah Baris Data Deret (Series)</h3>
        </div>
        <form action="{{ route('backend.datasets.series.store', $dataset) }}" method="POST">
          @csrf
          <div class="card-body">
            <div class="row">
              <div class="col-md-2 form-group">
                <label>Tahun</label>
                <input type="number" name="tahun" value="{{ old('tahun', date('Y')) }}" class="form-control form-control-sm" required>
              </div>
              <div class="col-md-3 form-group">
                <label>Wilayah <small class="text-muted">(opsional)</small></label>
                <select name="region_id" class="form-control form-control-sm">
                  <option value="">-- Umum / Kabupaten --</option>
                  @foreach ($regions as $r)
                    <option value="{{ $r->id }}">{{ $r->nama_wilayah }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 form-group">
                <label>Label Dimensi <small class="text-muted">(opsional)</small></label>
                <input type="text" name="label_dimensi" class="form-control form-control-sm" placeholder="Contoh: Laki-laki">
              </div>
              <div class="col-md-2 form-group">
                <label>Nilai</label>
                <input type="number" step="0.0001" name="nilai" class="form-control form-control-sm" required>
              </div>
              <div class="col-md-2 form-group d-flex align-items-end">
                <button type="submit" class="btn btn-primary btn-sm btn-block">Tambah Baris</button>
              </div>
            </div>
          </div>
        </form>
      </div>

      {{-- Tabel Series --}}
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Data Deret Waktu &amp; Rincian ({{ $dataset->series->count() }} baris)</h3>
        </div>
        <div class="card-body table-responsive p-0">
          <table class="table table-hover table-sm">
            <thead>
              <tr>
                <th>#</th>
                <th>Tahun</th>
                <th>Wilayah</th>
                <th>Label Dimensi</th>
                <th>Nilai</th>
                <th width="100">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($dataset->series as $row)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td><strong>{{ $row->tahun }}</strong></td>
                  <td>{{ $row->region?->nama_wilayah ?? '-' }}</td>
                  <td>{{ $row->label_dimensi ?? '-' }}</td>
                  <td>{{ number_format((float) $row->nilai, 2, ',', '.') }}</td>
                  <td>
                    <x-Button.Hapus :action="route('backend.datasets.series.destroy', [$dataset, $row])" />
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Belum ada data deret. Tambahkan manual atau import CSV/XLSX.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</x-backend>
