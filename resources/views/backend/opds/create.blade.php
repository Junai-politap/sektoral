<x-backend title="Tambah OPD">
  <div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1 class="m-0">Tambah OPD Produsen</h1>
      <x-Button.Kembali :href="route('backend.opds.index')" />
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card card-primary">
        <form action="{{ route('backend.opds.store') }}" method="POST">
          @csrf
          <div class="card-body">
            <div class="form-group">
              <label>ID API Satu Data <small class="text-muted">(opsional)</small></label>
              <input type="text" name="api_opd_id" value="{{ old('api_opd_id') }}" class="form-control @error('api_opd_id') is-invalid @enderror">
              @error('api_opd_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label>Nama OPD</label>
              <input type="text" name="nama_opd" value="{{ old('nama_opd') }}" class="form-control @error('nama_opd') is-invalid @enderror" required>
              @error('nama_opd')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label>Singkatan <small class="text-muted">(opsional)</small></label>
              <input type="text" name="singkatan" value="{{ old('singkatan') }}" class="form-control @error('singkatan') is-invalid @enderror">
              @error('singkatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
