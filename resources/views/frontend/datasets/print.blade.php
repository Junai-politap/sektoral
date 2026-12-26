<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Analisis - {{ $dataset->judul }}</title>
    <link href="{{ url('public/frontend') }}/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="p-4 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
            <div>
                <h4 class="mb-0">Laporan Analisis Statistik &amp; Tren Data Sektoral</h4>
                <small class="text-muted">Portal Satu Data Kabupaten Ketapang</small>
            </div>
            <button onclick="window.print()" class="btn btn-primary btn-sm no-print">Cetak / Simpan PDF</button>
        </div>

        <h5>{{ $dataset->judul }}</h5>
        <p class="text-muted small mb-3">
            Sektor: {{ $dataset->sector?->nama_sektor ?? '-' }} | OPD: {{ $dataset->opd?->nama_opd ?? '-' }} | Satuan: {{ $dataset->satuan ?? '-' }}
        </p>

        @if ($dataset->definisi)
            <p><strong>Definisi:</strong> {{ $dataset->definisi }}</p>
        @endif

        @php $stat = $dataset->descriptiveStatistics->first(); @endphp
        @if ($stat)
            <h6 class="mt-4">Statistik Deskriptif</h6>
            <table class="table table-bordered table-sm">
                <tr>
                    <th>Jumlah Data (N)</th><td>{{ $stat->jumlah_data }}</td>
                    <th>Mean</th><td>{{ number_format((float) $stat->nilai_mean, 2, ',', '.') }}</td>
                    <th>Median</th><td>{{ number_format((float) $stat->nilai_median, 2, ',', '.') }}</td>
                    <th>Modus</th><td>{{ $stat->nilai_modus }}</td>
                </tr>
                <tr>
                    <th>Minimum</th><td>{{ number_format((float) $stat->nilai_min, 2, ',', '.') }}</td>
                    <th>Maksimum</th><td>{{ number_format((float) $stat->nilai_max, 2, ',', '.') }}</td>
                    <th>Range</th><td>{{ number_format((float) $stat->nilai_range, 2, ',', '.') }}</td>
                    <th>Standar Deviasi</th><td>{{ number_format((float) $stat->standar_deviasi, 2, ',', '.') }}</td>
                </tr>
            </table>
        @endif

        @php $trend = $dataset->trendAnalyses->first(); @endphp
        @if ($trend)
            <h6 class="mt-4">Analisis Tren ({{ $trend->periode_awal }} &ndash; {{ $trend->periode_akhir }})</h6>
            <p>
                <strong>Arah Tren:</strong> {{ strtoupper($trend->arah_tren) }} |
                <strong>Selisih:</strong> {{ number_format((float) $trend->selisih_absolut, 2, ',', '.') }} |
                <strong>Pertumbuhan:</strong> {{ $trend->persentase_pertumbuhan !== null ? number_format((float) $trend->persentase_pertumbuhan, 2, ',', '.') . '%' : '-' }}
            </p>
            <p>{{ $trend->catatan_admin ?: $trend->interpretasi_otomatis }}</p>
        @endif

        <h6 class="mt-4">Rincian Data Series</h6>
        <table class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tahun</th>
                    <th>Wilayah</th>
                    <th>Label Dimensi</th>
                    <th class="text-end">Nilai</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dataset->series as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $row->tahun }}</td>
                        <td>{{ $row->region?->nama_wilayah ?? 'Kabupaten Ketapang' }}</td>
                        <td>{{ $row->label_dimensi ?? '-' }}</td>
                        <td class="text-end">{{ number_format((float) $row->nilai, 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
