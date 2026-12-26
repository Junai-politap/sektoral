<?php

namespace Database\Seeders;

use App\Models\Dataset;
use App\Models\DatasetSeries;
use App\Models\Opd;
use App\Models\Region;
use App\Models\Sector;
use App\Services\StatisticalAnalysisService;
use Illuminate\Database\Seeder;

class SektoralSampleSeeder extends Seeder
{
    public function run(): void
    {
        $sectors = [
            'kesehatan' => Sector::updateOrCreate(['slug' => 'kesehatan'], ['nama_sektor' => 'Kesehatan', 'ikon' => 'fas fa-heartbeat']),
            'pendidikan' => Sector::updateOrCreate(['slug' => 'pendidikan'], ['nama_sektor' => 'Pendidikan', 'ikon' => 'fas fa-graduation-cap']),
            'pertanian' => Sector::updateOrCreate(['slug' => 'pertanian-pangan'], ['nama_sektor' => 'Pertanian & Pangan', 'ikon' => 'fas fa-seedling']),
            'ekonomi' => Sector::updateOrCreate(['slug' => 'ekonomi-kependudukan'], ['nama_sektor' => 'Ekonomi & Kependudukan', 'ikon' => 'fas fa-chart-line']),
        ];

        $opds = [
            'dinkes' => Opd::updateOrCreate(['nama_opd' => 'Dinas Kesehatan Kabupaten Ketapang'], ['singkatan' => 'DINKES']),
            'disdik' => Opd::updateOrCreate(['nama_opd' => 'Dinas Pendidikan Kabupaten Ketapang'], ['singkatan' => 'DISDIK']),
            'distanak' => Opd::updateOrCreate(['nama_opd' => 'Dinas Pertanian, Peternakan dan Perkebunan'], ['singkatan' => 'DISTANAKBUN']),
            'diskominfo' => Opd::updateOrCreate(['nama_opd' => 'Dinas Komunikasi dan Informatika'], ['singkatan' => 'DISKOMINFO']),
        ];

        $regions = [
            'kab' => Region::updateOrCreate(['nama_wilayah' => 'Kabupaten Ketapang'], ['kode_wilayah' => '61.04', 'tingkat' => 'kabupaten']),
            'delta_pawan' => Region::updateOrCreate(['nama_wilayah' => 'Delta Pawan'], ['kode_wilayah' => '61.04.16', 'tingkat' => 'kecamatan']),
            'benua_kayong' => Region::updateOrCreate(['nama_wilayah' => 'Benua Kayong'], ['kode_wilayah' => '61.04.18', 'tingkat' => 'kecamatan']),
            'matan_hilir' => Region::updateOrCreate(['nama_wilayah' => 'Matan Hilir Utara'], ['kode_wilayah' => '61.04.12', 'tingkat' => 'kecamatan']),
            'sandai' => Region::updateOrCreate(['nama_wilayah' => 'Sandai'], ['kode_wilayah' => '61.04.05', 'tingkat' => 'kecamatan']),
        ];

        $samples = [
            [
                'judul' => 'Jumlah Tenaga Medis dan Kesehatan di Kabupaten Ketapang',
                'sector_id' => $sectors['kesehatan']->id,
                'opd_id' => $opds['dinkes']->id,
                'region_id' => $regions['kab']->id,
                'satuan' => 'Orang',
                'level_prioritas' => 'PRIORITAS',
                'definisi' => 'Total tenaga medis (dokter, perawat, bidan) yang aktif bertugas di fasilitas kesehatan Kabupaten Ketapang.',
                'konsep' => 'Tenaga Kesehatan Aktif',
                'viewer_count' => 142,
                'series' => [
                    ['tahun' => 2020, 'region' => 'delta_pawan', 'nilai' => 420],
                    ['tahun' => 2021, 'region' => 'delta_pawan', 'nilai' => 455],
                    ['tahun' => 2022, 'region' => 'delta_pawan', 'nilai' => 490],
                    ['tahun' => 2023, 'region' => 'delta_pawan', 'nilai' => 530],
                    ['tahun' => 2024, 'region' => 'delta_pawan', 'nilai' => 575],
                    ['tahun' => 2024, 'region' => 'benua_kayong', 'nilai' => 210],
                    ['tahun' => 2024, 'region' => 'sandai', 'nilai' => 165],
                ],
            ],
            [
                'judul' => 'Angka Partisipasi Murni (APM) Jenjang SMP Kabupaten Ketapang',
                'sector_id' => $sectors['pendidikan']->id,
                'opd_id' => $opds['disdik']->id,
                'region_id' => $regions['kab']->id,
                'satuan' => 'Persen',
                'level_prioritas' => 'PRIORITAS',
                'definisi' => 'Persentase penduduk usia 13-15 tahun yang sedang menempuh pendidikan jenjang SMP/sederajat.',
                'konsep' => 'Angka Partisipasi Murni',
                'viewer_count' => 98,
                'series' => [
                    ['tahun' => 2020, 'region' => 'kab', 'nilai' => 74.20],
                    ['tahun' => 2021, 'region' => 'kab', 'nilai' => 75.80],
                    ['tahun' => 2022, 'region' => 'kab', 'nilai' => 77.45],
                    ['tahun' => 2023, 'region' => 'kab', 'nilai' => 79.10],
                    ['tahun' => 2024, 'region' => 'kab', 'nilai' => 81.35],
                ],
            ],
            [
                'judul' => 'Produksi Padi Kabupaten Ketapang Menurut Tahun',
                'sector_id' => $sectors['pertanian']->id,
                'opd_id' => $opds['distanak']->id,
                'region_id' => $regions['kab']->id,
                'satuan' => 'Ton',
                'level_prioritas' => 'PENTING',
                'definisi' => 'Total produksi padi gabah kering giling per tahun di Kabupaten Ketapang.',
                'konsep' => 'Produksi Pangan Daerah',
                'viewer_count' => 115,
                'series' => [
                    ['tahun' => 2020, 'region' => 'matan_hilir', 'nilai' => 48200],
                    ['tahun' => 2021, 'region' => 'matan_hilir', 'nilai' => 51400],
                    ['tahun' => 2022, 'region' => 'matan_hilir', 'nilai' => 49800],
                    ['tahun' => 2023, 'region' => 'matan_hilir', 'nilai' => 53600],
                    ['tahun' => 2024, 'region' => 'matan_hilir', 'nilai' => 56900],
                ],
            ],
            [
                'judul' => 'Indeks Pembangunan Manusia (IPM) Kabupaten Ketapang',
                'sector_id' => $sectors['ekonomi']->id,
                'opd_id' => $opds['diskominfo']->id,
                'region_id' => $regions['kab']->id,
                'satuan' => 'Poin',
                'level_prioritas' => 'PRIORITAS',
                'definisi' => 'Indikator komposit untuk mengukur capaian pembangunan kualitas hidup manusia di Kabupaten Ketapang.',
                'konsep' => 'Indeks Pembangunan Manusia',
                'viewer_count' => 204,
                'series' => [
                    ['tahun' => 2020, 'region' => 'kab', 'nilai' => 67.17],
                    ['tahun' => 2021, 'region' => 'kab', 'nilai' => 67.43],
                    ['tahun' => 2022, 'region' => 'kab', 'nilai' => 68.19],
                    ['tahun' => 2023, 'region' => 'kab', 'nilai' => 69.05],
                    ['tahun' => 2024, 'region' => 'kab', 'nilai' => 69.88],
                ],
            ],
        ];

        $analysisService = app(StatisticalAnalysisService::class);

        foreach ($samples as $item) {
            $seriesData = $item['series'];
            unset($item['series']);

            $dataset = Dataset::updateOrCreate(
                ['judul' => $item['judul']],
                array_merge($item, [
                    'sifat_data' => 'Terbuka',
                    'sumber_input' => 'manual_upload',
                    'is_published' => true,
                ])
            );

            foreach ($seriesData as $row) {
                $regionId = $regions[$row['region']]->id;
                DatasetSeries::updateOrCreate(
                    [
                        'dataset_id' => $dataset->id,
                        'tahun' => $row['tahun'],
                        'region_id' => $regionId,
                    ],
                    [
                        'nilai' => $row['nilai'],
                        'status_verifikasi' => 1,
                    ]
                );
            }

            $analysisService->calculateDescriptive($dataset);
            $analysisService->calculateTrend($dataset);
        }
    }
}
