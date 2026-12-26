<x-backend title="Log Aktivitas">
  <div class="content-header">
    <div class="container-fluid">
      <h1 class="m-0">Log Aktivitas Admin (Audit Trail)</h1>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <form method="GET" class="form-inline">
            <select name="aksi" class="form-control form-control-sm mr-2">
              <option value="">-- Semua Aksi --</option>
              @foreach ($actions as $act)
                <option value="{{ $act }}" {{ request('aksi') === $act ? 'selected' : '' }}>{{ $act }}</option>
              @endforeach
            </select>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm mr-2" placeholder="Cari deskripsi / tabel...">
            <button type="submit" class="btn btn-sm btn-secondary">Filter</button>
          </form>
        </div>
        <div class="card-body table-responsive p-0">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Waktu</th>
                <th>Admin</th>
                <th>Aksi</th>
                <th>Target</th>
                <th>Deskripsi</th>
                <th>IP Address</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($logs as $log)
                <tr>
                  <td>{{ $log->created_at?->format('d M Y H:i:s') }}</td>
                  <td>{{ $log->user?->name ?? 'System' }}</td>
                  <td><span class="badge badge-secondary">{{ $log->aksi }}</span></td>
                  <td>{{ $log->target_tabel ? "{$log->target_tabel}#{$log->target_id}" : '-' }}</td>
                  <td>{{ $log->deskripsi }}</td>
                  <td><code>{{ $log->ip_address ?? '-' }}</code></td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Belum ada log aktivitas.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="card-footer">{{ $logs->links() }}</div>
      </div>
    </div>
  </section>
</x-backend>
