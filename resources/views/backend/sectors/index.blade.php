<x-backend title="Master Sektor">
  <div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1 class="m-0">Master Data Sektor</h1>
      <x-Button.TambahButton :href="route('backend.sectors.create')" label="Tambah Sektor" />
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <form method="GET" class="form-inline">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm mr-2" placeholder="Cari nama sektor...">
            <button type="submit" class="btn btn-sm btn-secondary">Cari</button>
          </form>
        </div>
        <div class="card-body table-responsive p-0">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>#</th>
                <th>ID API</th>
                <th>Nama Sektor</th>
                <th>Slug</th>
                <th>Ikon</th>
                <th>Dataset</th>
                <th width="220">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($sectors as $sector)
                <tr>
                  <td>{{ $loop->iteration + ($sectors->currentPage() - 1) * $sectors->perPage() }}</td>
                  <td><code>{{ $sector->api_kategori_id ?? '-' }}</code></td>
                  <td>{{ $sector->nama_sektor }}</td>
                  <td><code>{{ $sector->slug }}</code></td>
                  <td>@if ($sector->ikon)<i class="{{ $sector->ikon }}"></i> <code>{{ $sector->ikon }}</code>@else - @endif</td>
                  <td><span class="badge badge-info">{{ $sector->datasets_count }}</span></td>
                  <td>
                    <x-Button.Lihat :href="route('backend.sectors.show', $sector)" />
                    <x-Button.Edit :href="route('backend.sectors.edit', $sector)" />
                    <x-Button.Hapus :action="route('backend.sectors.destroy', $sector)" />
                  </td>
                </tr>
              @empty
                <tr><td colspan="7" class="text-center text-muted py-3">Belum ada data sektor.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="card-footer">{{ $sectors->links() }}</div>
      </div>
    </div>
  </section>
</x-backend>
