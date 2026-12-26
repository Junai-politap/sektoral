<x-backend title="Master Wilayah">
  <div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1 class="m-0">Master Data Wilayah</h1>
      <x-Button.TambahButton :href="route('backend.regions.create')" label="Tambah Wilayah" />
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <form method="GET" class="form-inline">
            <select name="tingkat" class="form-control form-control-sm mr-2">
              <option value="">-- Semua Tingkat --</option>
              <option value="kabupaten" {{ request('tingkat') === 'kabupaten' ? 'selected' : '' }}>Kabupaten</option>
              <option value="kecamatan" {{ request('tingkat') === 'kecamatan' ? 'selected' : '' }}>Kecamatan</option>
              <option value="desa" {{ request('tingkat') === 'desa' ? 'selected' : '' }}>Desa</option>
            </select>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm mr-2" placeholder="Cari nama / kode wilayah...">
            <button type="submit" class="btn btn-sm btn-secondary">Filter</button>
          </form>
        </div>
        <div class="card-body table-responsive p-0">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>#</th>
                <th>Kode</th>
                <th>Nama Wilayah</th>
                <th>Tingkat</th>
                <th>Dataset</th>
                <th width="220">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($regions as $region)
                <tr>
                  <td>{{ $loop->iteration + ($regions->currentPage() - 1) * $regions->perPage() }}</td>
                  <td><code>{{ $region->kode_wilayah ?? '-' }}</code></td>
                  <td>{{ $region->nama_wilayah }}</td>
                  <td><span class="badge badge-secondary text-uppercase">{{ $region->tingkat }}</span></td>
                  <td><span class="badge badge-info">{{ $region->datasets_count }}</span></td>
                  <td>
                    <x-Button.Lihat :href="route('backend.regions.show', $region)" />
                    <x-Button.Edit :href="route('backend.regions.edit', $region)" />
                    <x-Button.Hapus :action="route('backend.regions.destroy', $region)" />
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Belum ada data wilayah.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="card-footer">{{ $regions->links() }}</div>
      </div>
    </div>
  </section>
</x-backend>
