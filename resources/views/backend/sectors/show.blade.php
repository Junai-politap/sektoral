<x-backend title="Detail Sektor">
  <div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1 class="m-0">Detail Sektor</h1>
      <div>
        <x-Button.Edit :href="route('backend.sectors.edit', $sector)" />
        <x-Button.Kembali :href="route('backend.sectors.index')" />
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <table class="table table-bordered">
            <tr><th width="200">ID Kategori API</th><td><code>{{ $sector->api_kategori_id ?? '-' }}</code></td></tr>
            <tr><th>Nama Sektor</th><td>{{ $sector->nama_sektor }}</td></tr>
            <tr><th>Slug</th><td><code>{{ $sector->slug }}</code></td></tr>
            <tr><th>Ikon</th><td>{{ $sector->ikon ?? '-' }}</td></tr>
            <tr><th>Jumlah Dataset</th><td>{{ $sector->datasets_count }}</td></tr>
          </table>
        </div>
      </div>
    </div>
  </section>
</x-backend>
