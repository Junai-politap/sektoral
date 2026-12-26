<x-backend title="Detail Wilayah">
  <div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1 class="m-0">Detail Wilayah</h1>
      <div>
        <x-Button.Edit :href="route('backend.regions.edit', $region)" />
        <x-Button.Kembali :href="route('backend.regions.index')" />
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <table class="table table-bordered">
            <tr><th width="200">ID Wilayah API</th><td><code>{{ $region->api_wilayah_id ?? '-' }}</code></td></tr>
            <tr><th>Kode Wilayah</th><td><code>{{ $region->kode_wilayah ?? '-' }}</code></td></tr>
            <tr><th>Nama Wilayah</th><td>{{ $region->nama_wilayah }}</td></tr>
            <tr><th>Tingkat</th><td class="text-uppercase">{{ $region->tingkat }}</td></tr>
            <tr><th>Dataset</th><td>{{ $region->datasets_count }}</td></tr>
            <tr><th>Baris Series</th><td>{{ $region->dataset_series_count }}</td></tr>
          </table>
        </div>
      </div>
    </div>
  </section>
</x-backend>
