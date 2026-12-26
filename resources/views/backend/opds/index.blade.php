<x-backend title="OPD Produsen">
  <div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1 class="m-0">Master OPD Produsen Data</h1>
      <x-Button.TambahButton :href="route('backend.opds.create')" label="Tambah OPD" />
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <form method="GET" class="form-inline">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm mr-2" placeholder="Cari nama / singkatan OPD...">
            <button type="submit" class="btn btn-sm btn-secondary">Cari</button>
          </form>
        </div>
        <div class="card-body table-responsive p-0">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>#</th>
                <th>ID API</th>
                <th>Nama OPD</th>
                <th>Singkatan</th>
                <th>Dataset</th>
                <th width="220">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($opds as $opd)
                <tr>
                  <td>{{ $loop->iteration + ($opds->currentPage() - 1) * $opds->perPage() }}</td>
                  <td><code>{{ $opd->api_opd_id ?? '-' }}</code></td>
                  <td>{{ $opd->nama_opd }}</td>
                  <td>{{ $opd->singkatan ?? '-' }}</td>
                  <td><span class="badge badge-info">{{ $opd->datasets_count }}</span></td>
                  <td>
                    <x-Button.Lihat :href="route('backend.opds.show', $opd)" />
                    <x-Button.Edit :href="route('backend.opds.edit', $opd)" />
                    <x-Button.Hapus :action="route('backend.opds.destroy', $opd)" />
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Belum ada data OPD.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="card-footer">{{ $opds->links() }}</div>
      </div>
    </div>
  </section>
</x-backend>
