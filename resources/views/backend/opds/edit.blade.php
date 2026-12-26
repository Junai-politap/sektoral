<x-backend title="Edit OPD">
  <div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1 class="m-0">Edit OPD Produsen</h1>
      <x-Button.Kembali :href="route('backend.opds.index')" />
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card card-warning">
        <form action="{{ route('backend.opds.update', $opd) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="card-body">
            <div class="form-group">
              <label>ID API Satu Data</label>
              <input type="text" name="api_opd_id" value="{{ old('api_opd_id', $opd->api_opd_id) }}" class="form-control @error('api_opd_id') is-invalid @enderror">
              @error('api_opd_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label>Nama OPD</label>
              <input type="text" name="nama_opd" value="{{ old('nama_opd', $opd->nama_opd) }}" class="form-control @error('nama_opd') is-invalid @enderror" required>
              @error('nama_opd')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label>Singkatan</label>
              <input type="text" name="singkatan" value="{{ old('singkatan', $opd->singkatan) }}" class="form-control @error('singkatan') is-invalid @enderror">
              @error('singkatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
