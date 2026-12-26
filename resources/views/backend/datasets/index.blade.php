<x-backend title="Dataset & Series">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-8">
          <h1 class="m-0">Manajemen Dataset &amp; Publikasi</h1>
        </div>
        <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
          <x-Button.TambahButton :href="route('backend.datasets.create')" label="Tambah Dataset" />
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <form method="GET">
            <div class="row">
              <div class="col-12 col-sm-6 col-lg-3 mb-2">
                <select name="sector_id" class="form-control form-control-sm w-100">
                  <option value="">-- Semua Sektor --</option>
                  @foreach ($sectors as $s)
                    <option value="{{ $s->id }}" {{ request('sector_id') == $s->id ? 'selected' : '' }}>{{ $s->nama_sektor }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-12 col-sm-6 col-lg-3 mb-2">
                <select name="opd_id" class="form-control form-control-sm w-100">
                  <option value="">-- Semua OPD --</option>
                  @foreach ($opds as $o)
                    <option value="{{ $o->id }}" {{ request('opd_id') == $o->id ? 'selected' : '' }}>{{ \Illuminate\Support\Str::limit($o->nama_opd, 40) }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-6 col-sm-4 col-lg-2 mb-2">
                <select name="status" class="form-control form-control-sm w-100">
                  <option value="">-- Semua Status --</option>
                  <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                  <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
              </div>
              <div class="col-6 col-sm-5 col-lg-3 mb-2">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm w-100" placeholder="Cari judul / kode...">
              </div>
              <div class="col-12 col-sm-3 col-lg-1 mb-2">
                <button type="submit" class="btn btn-sm btn-secondary btn-block">Filter</button>
              </div>
            </div>
          </form>
        </div>

        <div class="card-body table-responsive p-0">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th style="width: 50px;">#</th>
                <th>Judul Dataset</th>
                <th>Sektor</th>
                <th>OPD</th>
                <th>Series</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($datasets as $dataset)
                <tr>
                  <td>{{ $loop->iteration + ($datasets->currentPage() - 1) * $datasets->perPage() }}</td>
                  <td style="min-width: 220px;">
                    <strong>{{ \Illuminate\Support\Str::limit($dataset->judul, 55) }}</strong>
                    @if ($dataset->satuan)
                      <br><small class="text-muted">Satuan: {{ $dataset->satuan }}</small>
                    @endif
                  </td>
                  <td>{{ $dataset->sector?->nama_sektor ?? '-' }}</td>
                  <td>{{ \Illuminate\Support\Str::limit($dataset->opd?->singkatan ?? $dataset->opd?->nama_opd ?? '-', 25) }}</td>
                  <td class="text-nowrap"><span class="badge badge-info">{{ $dataset->series_count }} baris</span></td>
                  <td class="text-nowrap">
                    <form action="{{ route('backend.datasets.toggle-publish', $dataset) }}" method="POST" class="d-inline">
                      @csrf
                      @method('PATCH')
                      <button type="submit" class="btn btn-xs btn-{{ $dataset->is_published ? 'success' : 'secondary' }}">
                        {{ $dataset->is_published ? 'Published' : 'Draft' }}
                      </button>
                    </form>
                  </td>
                  <td class="text-nowrap">
                    <div class="d-inline-flex flex-wrap" style="gap: 4px;">
                      <x-Button.Lihat :href="route('backend.datasets.show', $dataset)" />
                      <x-Button.Edit :href="route('backend.datasets.edit', $dataset)" />
                      <x-Button.Hapus :action="route('backend.datasets.destroy', $dataset)" />
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="7" class="text-center text-muted py-3">Belum ada dataset.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if ($datasets->hasPages())
          <div class="card-footer clearfix">
            <div class="d-flex justify-content-center justify-content-md-end">
              {{ $datasets->links() }}
            </div>
          </div>
        @endif
      </div>
    </div>
  </section>
</x-backend>
