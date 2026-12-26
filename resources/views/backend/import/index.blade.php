<x-backend title="Import File Dataset">
  <div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1 class="m-0">Import File Dataset (CSV / Excel)</h1>
      <a href="{{ route('backend.import.template') }}" class="btn btn-success btn-sm">
        <i class="fas fa-download mr-1"></i> Unduh Template CSV
      </a>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card card-primary">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-file-upload mr-1"></i> Unggah File Rincian Data</h3>
        </div>
        <form action="{{ route('backend.import.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="card-body">
            <div class="form-group">
              <label>Pilih Dataset Tujuan</label>
              <select name="dataset_id" class="form-control @error('dataset_id') is-invalid @enderror" required>
                <option value="">-- Pilih Dataset --</option>
                @foreach ($datasets as $ds)
                  <option value="{{ $ds->id }}" {{ old('dataset_id') == $ds->id ? 'selected' : '' }}>{{ $ds->judul }}</option>
                @endforeach
              </select>
              @error('dataset_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label>File Dataset (.csv atau .xlsx)</label>
              <input type="file" name="file" accept=".csv,.txt,.xlsx" class="form-control-file @error('file') is-invalid @enderror" required>
              @error('file')<div class="text-danger text-sm mt-1">{{ $message }}</div>@enderror
              <small class="form-text text-muted">
                Kolom wajib: <code>tahun</code>, <code>nilai</code>. Kolom opsional: <code>wilayah</code>, <code>label_dimensi</code>, <code>akhir_periode_data</code>.
              </small>
            </div>
          </div>
          <div class="card-footer">
            <button type="submit" class="btn btn-primary btn-sm">
              <i class="fas fa-upload mr-1"></i> Import &amp; Simpan
            </button>
          </div>
        </form>
      </div>

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Arsip Lampiran Import</h3>
        </div>
        <div class="card-body table-responsive p-0">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Waktu</th>
                <th>Dataset</th>
                <th>Nama File</th>
                <th>Tipe</th>
                <th>Baris Diproses</th>
                <th>Diunggah Oleh</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($attachments as $att)
                <tr>
                  <td>{{ $att->created_at?->format('d M Y H:i') }}</td>
                  <td>
                    @if ($att->dataset)
                      <a href="{{ route('backend.datasets.show', $att->dataset) }}">{{ \Illuminate\Support\Str::limit($att->dataset->judul, 45) }}</a>
                    @else
                      -
                    @endif
                  </td>
                  <td>{{ $att->nama_file_asli }}</td>
                  <td><span class="badge badge-info text-uppercase">{{ $att->tipe_file }}</span></td>
                  <td>{{ $att->jumlah_baris_diproses }}</td>
                  <td>{{ $att->uploader?->name ?? '-' }}</td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Belum ada arsip file import.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="card-footer">{{ $attachments->links() }}</div>
      </div>
    </div>
  </section>
</x-backend>
