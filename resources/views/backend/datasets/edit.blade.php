<x-backend title="Edit Dataset">
  <div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1 class="m-0">Edit Metadata Dataset</h1>
      <x-Button.Kembali :href="route('backend.datasets.show', $dataset)" />
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card card-warning">
        <form action="{{ route('backend.datasets.update', $dataset) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="card-body">
            <div class="form-group">
              <label>Judul Indikator / Dataset</label>
              <textarea name="judul" rows="2" class="form-control @error('judul') is-invalid @enderror" required>{{ old('judul', $dataset->judul) }}</textarea>
              @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row">
              <div class="col-md-4 form-group">
                <label>Sektor</label>
                <select name="sector_id" class="form-control">
                  <option value="">-- Pilih Sektor --</option>
                  @foreach ($sectors as $s)
                    <option value="{{ $s->id }}" {{ old('sector_id', $dataset->sector_id) == $s->id ? 'selected' : '' }}>{{ $s->nama_sektor }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4 form-group">
                <label>OPD Produsen</label>
                <select name="opd_id" class="form-control">
                  <option value="">-- Pilih OPD --</option>
                  @foreach ($opds as $o)
                    <option value="{{ $o->id }}" {{ old('opd_id', $dataset->opd_id) == $o->id ? 'selected' : '' }}>{{ $o->nama_opd }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4 form-group">
                <label>Wilayah Utama</label>
                <select name="region_id" class="form-control">
                  <option value="">-- Pilih Wilayah --</option>
                  @foreach ($regions as $r)
                    <option value="{{ $r->id }}" {{ old('region_id', $dataset->region_id) == $r->id ? 'selected' : '' }}>{{ $r->nama_wilayah }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="row">
              <div class="col-md-3 form-group">
                <label>Kode Referensi</label>
                <input type="text" name="kode_referensi" value="{{ old('kode_referensi', $dataset->kode_referensi) }}" class="form-control">
              </div>
              <div class="col-md-3 form-group">
                <label>Sifat Data</label>
                <select name="sifat_data" class="form-control" required>
                  <option value="Terbuka" {{ old('sifat_data', $dataset->sifat_data) === 'Terbuka' ? 'selected' : '' }}>Terbuka</option>
                  <option value="Tertutup" {{ old('sifat_data', $dataset->sifat_data) === 'Tertutup' ? 'selected' : '' }}>Tertutup</option>
                </select>
              </div>
              <div class="col-md-3 form-group">
                <label>Satuan</label>
                <input type="text" name="satuan" value="{{ old('satuan', $dataset->satuan) }}" class="form-control">
              </div>
              <div class="col-md-3 form-group">
                <label>Ukuran</label>
                <input type="text" name="ukuran" value="{{ old('ukuran', $dataset->ukuran) }}" class="form-control">
              </div>
            </div>
            <div class="row">
              <div class="col-md-4 form-group">
                <label>Level Prioritas</label>
                <input type="text" name="level_prioritas" value="{{ old('level_prioritas', $dataset->level_prioritas) }}" class="form-control">
              </div>
              <div class="col-md-4 form-group">
                <label>ID API Satu Data</label>
                <input type="number" name="api_data_id" value="{{ old('api_data_id', $dataset->api_data_id) }}" class="form-control">
              </div>
              <div class="col-md-4 form-group d-flex align-items-end">
                <div class="form-check mb-2">
                  <input type="checkbox" name="is_published" value="1" class="form-check-input" id="is_published" {{ old('is_published', $dataset->is_published) ? 'checked' : '' }}>
                  <label class="form-check-label" for="is_published">Publikasikan (Published)</label>
                </div>
              </div>
            </div>
            <div class="form-group">
              <label>Definisi</label>
              <textarea name="definisi" rows="2" class="form-control">{{ old('definisi', $dataset->definisi) }}</textarea>
            </div>
            <div class="form-group">
              <label>Konsep</label>
              <textarea name="konsep" rows="2" class="form-control">{{ old('konsep', $dataset->konsep) }}</textarea>
            </div>
            <div class="form-group">
              <label>Klasifikasi</label>
              <textarea name="klasifikasi" rows="2" class="form-control">{{ old('klasifikasi', $dataset->klasifikasi) }}</textarea>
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
