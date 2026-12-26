<x-backend title="Detail OPD">
  <div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1 class="m-0">Detail OPD Produsen</h1>
      <div>
        <x-Button.Edit :href="route('backend.opds.edit', $opd)" />
        <x-Button.Kembali :href="route('backend.opds.index')" />
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <table class="table table-bordered">
            <tr><th width="200">ID API</th><td><code>{{ $opd->api_opd_id ?? '-' }}</code></td></tr>
            <tr><th>Nama OPD</th><td>{{ $opd->nama_opd }}</td></tr>
            <tr><th>Singkatan</th><td>{{ $opd->singkatan ?? '-' }}</td></tr>
            <tr><th>Jumlah Dataset</th><td>{{ $opd->datasets_count }}</td></tr>
          </table>
        </div>
      </div>
    </div>
  </section>
</x-backend>
