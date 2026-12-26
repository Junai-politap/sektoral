<x-backend title="Tambah Sektor">
  <div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1 class="m-0">Tambah Sektor</h1>
      <x-Button.Kembali :href="route('backend.sectors.index')" />
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card card-primary">
        <form action="{{ route('backend.sectors.store') }}" method="POST">
          @csrf
          <div class="card-body">
            <div class="form-group">
              <label>ID Kategori API <small class="text-muted">(opsional)</small></label>
              <input type="text" name="api_kategori_id" value="{{ old('api_kategori_id') }}" class="form-control @error('api_kategori_id') is-invalid @enderror">
              @error('api_kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label>Nama Sektor</label>
              <input type="text" name="nama_sektor" value="{{ old('nama_sektor') }}" class="form-control @error('nama_sektor') is-invalid @enderror" required>
              @error('nama_sektor')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label>Slug <small class="text-muted">(opsional, otomatis dari nama sektor)</small></label>
              <input type="text" name="slug" value="{{ old('slug') }}" class="form-control @error('slug') is-invalid @enderror">
              @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label>Ikon FontAwesome <small class="text-muted">(contoh: fas fa-heartbeat)</small></label>
              <input type="text" name="ikon" value="{{ old('ikon') }}" class="form-control @error('ikon') is-invalid @enderror">
              @error('ikon')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          </div>
          <div class="card-footer">
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save mr-1"></i> Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </section>
</x-backend>
