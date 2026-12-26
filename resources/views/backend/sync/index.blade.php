<x-backend title="Sinkronisasi API & Upload JSON">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Sinkronisasi API Portal Satu Data &amp; Upload JSON</h1>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        {{-- Card 1: Tarik Data dari API --}}
        <div class="col-lg-6 mb-3">
          <div class="card card-primary h-100 mb-0">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-sync-alt mr-1"></i> Tarik Data dari Endpoint API</h3>
            </div>
            <form action="{{ route('backend.sync.run') }}" method="POST" class="d-flex flex-column h-100">
              @csrf
              <div class="card-body">
                <div class="form-group mb-0">
                  <label>URL Endpoint API Portal Satu Data Kab. Ketapang</label>
                  <input type="url" name="endpoint" value="{{ old('endpoint', $defaultEndpoint) }}" class="form-control @error('endpoint') is-invalid @enderror" required>
                  @error('endpoint')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  <small class="form-text text-muted mt-2">
                    Sistem otomatis mempaginasi seluruh halaman CKAN <code>package_search</code> per 200 dataset dan menyimpannya ke <code>datasets</code> &amp; <code>dataset_series</code>.
                  </small>
                </div>
              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-primary btn-sm">
                  <i class="fas fa-cloud-download-alt mr-1"></i> Jalankan Sinkronisasi API
                </button>
              </div>
            </form>
          </div>
        </div>

        {{-- Card 2: Upload File JSON (Alternatif Offline) --}}
        <div class="col-lg-6 mb-3">
          <div class="card card-info h-100 mb-0">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-file-code mr-1"></i> Upload File JSON (Alternatif Offline API)</h3>
            </div>
            <form action="{{ route('backend.sync.upload-json') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column h-100">
              @csrf
              <div class="card-body">
                <div class="form-group mb-0">
                  <label>Pilih File JSON (.json)</label>
                  <input type="file" name="json_file" accept=".json,.txt,application/json" class="form-control-file @error('json_file') is-invalid @enderror" required>
                  @error('json_file')<div class="text-danger text-sm mt-1">{{ $message }}</div>@enderror
                  <small class="form-text text-muted mt-2">
                    Gunakan form ini jika akses API langsung terblokir/offline. Mendukung format JSON CKAN (<code>result.results[]</code>), <code>data[]</code>, maupun array JSON langsung (maks. 20 MB).
                  </small>
                </div>
              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-info btn-sm">
                  <i class="fas fa-upload mr-1"></i> Upload &amp; Proses JSON
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Riwayat Sinkronisasi API &amp; Upload JSON</h3>
        </div>
        <div class="card-body table-responsive p-0">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Waktu</th>
                <th>Admin</th>
                <th>Endpoint / File</th>
                <th>Status</th>
                <th>Dibaca / Tersimpan</th>
                <th>Pesan</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($logs as $log)
                <tr>
                  <td>{{ $log->created_at?->format('d M Y H:i') }}</td>
                  <td>{{ $log->user?->name ?? 'System' }}</td>
                  <td><code>{{ \Illuminate\Support\Str::limit($log->endpoint_atau_file, 45) }}</code></td>
                  <td>
                    <span class="badge badge-{{ $log->status === 'success' ? 'success' : ($log->status === 'partial' ? 'warning' : 'danger') }}">
                      {{ $log->status }}
                    </span>
                  </td>
                  <td>{{ $log->total_data_dibaca }} / {{ $log->total_data_tersimpan }}</td>
                  <td>{{ $log->pesan_log }}</td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Belum ada riwayat sinkronisasi.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="card-footer">{{ $logs->links() }}</div>
      </div>
    </div>
  </section>
</x-backend>
