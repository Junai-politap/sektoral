<x-backend title="Edit Sektor">
  <div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1 class="m-0">Edit Sektor</h1>
      <x-Button.Kembali :href="route('backend.sectors.index')" />
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card card-warning">
        <form action="{{ route('backend.sectors.update', $sector) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="card-body">
            <div class="form-group">
              <label>ID Kategori API</label>
              <input type="text" name="api_kategori_id" value="{{ old('api_kategori_id', $sector->api_kategori_id) }}" class="form-control @error('api_kategori_id') is-invalid @enderror">
              @error('api_kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label>Nama Sektor</label>
              <input type="text" name="nama_sektor" value="{{ old('nama_sektor', $sector->nama_sektor) }}" class="form-control @error('nama_sektor') is-invalid @enderror" required>
              @error('nama_sektor')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label>Slug</label>
              <input type="text" name="slug" value="{{ old('slug', $sector->slug) }}" class="form-control @error('slug') is-invalid @enderror">
              @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label>Ikon FontAwesome</label>
              <input type="text" name="ikon" value="{{ old('ikon', $sector->ikon) }}" class="form-control @error('ikon') is-invalid @enderror">
              @error('ikon')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          </div>
          <div class="card-footer">
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save mr-1"></i> Perbarui</button>
          </div>
        </form>
      </div>
    </div>
  </section>
</x-backend>
