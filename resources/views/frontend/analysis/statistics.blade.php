<x-frontend title="Analisis Statistik Deskriptif">
    <div class="container-fluid bg-primary py-4 mb-4">
        <div class="container">
            <h2 class="text-white mb-1">Analisis Statistik Deskriptif</h2>
            <p class="text-white-50 mb-0">Ringkasan ukuran pemusatan dan penyebaran data lintas sektor Kabupaten Ketapang.</p>
        </div>
    </div>

    <div class="container pb-5">
        {{-- Filter --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari judul dataset...">
                    </div>
                    <div class="col-md-3">
                        <select name="sector_id" class="form-select">
                            <option value="">Semua Sektor</option>
                            @foreach ($sectors as $s)
                                <option value="{{ $s->id }}" {{ request('sector_id') == $s->id ? 'selected' : '' }}>{{ $s->nama_sektor }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="opd_id" class="form-select">
                            <option value="">Semua OPD</option>
                            @foreach ($opds as $o)
                                <option value="{{ $o->id }}" {{ request('opd_id') == $o->id ? 'selected' : '' }}>{{ $o->singkatan ?: $o->nama_opd }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Tabel Statistik --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Dataset</th>
                            <th class="text-center">N</th>
                            <th class="text-end">Mean</th>
                            <th class="text-end">Median</th>
                            <th class="text-end">Min</th>
                            <th class="text-end">Max</th>
                            <th class="text-end">Std. Dev</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($datasets as $dataset)
                            @php $stat = $dataset->descriptiveStatistics->first(); @endphp
                            <tr>
                                <td>
                                    <strong>{{ \Illuminate\Support\Str::limit($dataset->judul, 55) }}</strong>
                                    <br><small class="text-muted">{{ $dataset->sector?->nama_sektor ?? '-' }} | {{ $dataset->satuan ?? '-' }}</small>
                                </td>
                                <td class="text-center">{{ $stat->jumlah_data }}</td>
                                <td class="text-end">{{ number_format((float) $stat->nilai_mean, 2, ',', '.') }}</td>
                                <td class="text-end">{{ number_format((float) $stat->nilai_median, 2, ',', '.') }}</td>
                                <td class="text-end">{{ number_format((float) $stat->nilai_min, 2, ',', '.') }}</td>
                                <td class="text-end">{{ number_format((float) $stat->nilai_max, 2, ',', '.') }}</td>
                                <td class="text-end">{{ number_format((float) $stat->standar_deviasi, 2, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('frontend.datasets.show', $dataset) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted py-3">Belum ada hasil analisis statistik deskriptif yang dipublikasikan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">{{ $datasets->links() }}</div>
        </div>

        {{-- Metodologi & Sumber Data --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold"><i class="fas fa-book me-2 text-primary"></i>Informasi Metodologi &amp; Sumber Data</div>
            <div class="card-body row g-3 small text-muted">
                <div class="col-md-6">
                    <ul class="mb-0">
                        <li><strong>Mean (Rata-rata):</strong> Jumlah seluruh nilai dibagi banyaknya data ($N$).</li>
                        <li><strong>Median:</strong> Nilai tengah dari deret data yang telah diurutkan.</li>
                        <li><strong>Modus:</strong> Nilai yang paling sering muncul dalam deret data.</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <ul class="mb-0">
                        <li><strong>Range:</strong> Selisih antara nilai maksimum dan nilai minimum.</li>
                        <li><strong>Standar Deviasi:</strong> Ukuran sebaran data terhadap nilai rata-rata (sampel $N-1$).</li>
                        <li><strong>Sumber Data:</strong> Portal Satu Data Kabupaten Ketapang.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-frontend>
