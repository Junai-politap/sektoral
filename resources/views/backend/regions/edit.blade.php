<x-backend title="Edit Wilayah">
  <div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1 class="m-0">Edit Wilayah</h1>
      <x-Button.Kembali :href="route('backend.regions.index')" />
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card card-warning">
        <form action="{{ route('backend.regions.update', $region) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="card-body">
            <div class="form-group">
              <label>ID Wilayah API</label>
              <input type="number" name="api_wilayah_id" value="{{ old('api_wilayah_id', $region->api_wilayah_id) }}" class="form-control @error('api_wilayah_id') is-invalid @enderror">
              @error('api_wilayah_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label>Kode Wilayah</label>
              <input type="text" name="kode_wilayah" value="{{ old('kode_wilayah', $region->kode_wilayah) }}" class="form-control @error('kode_wilayah') is-invalid @enderror">
              @error('kode_wilayah')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label>Nama Wilayah</label>
              <input type="text" name="nama_wilayah" value="{{ old('nama_wilayah', $region->nama_wilayah) }}" class="form-control @error('nama_wilayah') is-invalid @enderror" required>
              @error('nama_wilayah')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label>Tingkat</label>
              <select name="tingkat" class="form-control @error('tingkat') is-invalid @enderror" required>
                <option value="kabupaten" {{ old('tingkat', $region->tingkat) === 'kabupaten' ? 'selected' : '' }}>Kabupaten</option>
                <option value="kecamatan" {{ old('tingkat', $region->tingkat) === 'kecamatan' ? 'selected' : '' }}>Kecamatan</option>
                <option value="desa" {{ old('tingkat', $region->tingkat) === 'desa' ? 'selected' : '' }}>Desa</option>
              </select>
              @error('tingkat')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
