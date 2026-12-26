<?php

namespace App\Services;

use App\Models\Dataset;
use App\Models\DescriptiveStatistic;
use App\Models\TrendAnalysis;

class StatisticalAnalysisService
{
    /**
     * Calculate descriptive statistics (N, Mean, Median, Modus, Min, Max, Range, StdDev).
     */
    public function calculateDescriptive(Dataset $dataset, string $kelompok = 'keseluruhan'): ?DescriptiveStatistic
    {
        $values = $dataset->series()
            ->pluck('nilai')
            ->map(fn ($v) => (float) $v)
            ->sort()
            ->values()
            ->all();

        $n = count($values);
        if ($n === 0) {
            return null;
        }

        $min = $values[0];
        $max = $values[$n - 1];
        $range = $max - $min;
        $mean = array_sum($values) / $n;

        $mid = intdiv($n, 2);
        $median = $n % 2 === 0
            ? ($values[$mid - 1] + $values[$mid]) / 2
            : $values[$mid];

        $modus = $this->calculateModus($values);

        $stdDev = 0.0;
        if ($n > 1) {
            $variance = array_reduce($values, fn ($carry, $val) => $carry + (($val - $mean) ** 2), 0.0) / ($n - 1);
            $stdDev = sqrt($variance);
        }

        $stat = DescriptiveStatistic::updateOrCreate(
            ['dataset_id' => $dataset->id, 'kelompok_analisis' => $kelompok],
            [
                'jumlah_data' => $n,
                'nilai_mean' => round($mean, 4),
                'nilai_median' => round($median, 4),
                'nilai_modus' => $modus,
                'nilai_min' => round($min, 4),
                'nilai_max' => round($max, 4),
                'nilai_range' => round($range, 4),
                'standar_deviasi' => round($stdDev, 4),
                'dihitung_pada' => now(),
            ]
        );

        ActivityLogger::log('calculate_descriptive', 'descriptive_statistics', $stat->id, "Menghitung statistik deskriptif dataset #{$dataset->id} (N={$n})");

        return $stat;
    }

    /**
     * Calculate time-series trend analysis and automatic narrative interpretation.
     */
    public function calculateTrend(Dataset $dataset): ?TrendAnalysis
    {
        $yearly = $dataset->series()
            ->selectRaw('tahun, SUM(nilai) as total_nilai')
            ->groupBy('tahun')
            ->orderBy('tahun')
            ->get();

        $count = $yearly->count();
        if ($count === 0) {
            return null;
        }

        $first = $yearly->first();
        $last = $yearly->last();

        $nilaiAwal = (float) $first->total_nilai;
        $nilaiAkhir = (float) $last->total_nilai;
        $selisih = $nilaiAkhir - $nilaiAwal;

        $persentase = $nilaiAwal != 0.0
            ? round(($selisih / abs($nilaiAwal)) * 100, 2)
            : null;

        $arahTren = $this->determineTrendDirection($yearly->pluck('total_nilai')->map(fn ($v) => (float) $v)->all());
        $interpretasi = $this->buildNarrative(
            (string) $first->tahun,
            (string) $last->tahun,
            $nilaiAwal,
            $nilaiAkhir,
            $selisih,
            $persentase,
            $arahTren,
            $dataset->satuan
        );

        $existing = TrendAnalysis::where('dataset_id', $dataset->id)
            ->where('periode_awal', (string) $first->tahun)
            ->where('periode_akhir', (string) $last->tahun)
            ->first();

        $trend = TrendAnalysis::updateOrCreate(
            [
                'dataset_id' => $dataset->id,
                'periode_awal' => (string) $first->tahun,
                'periode_akhir' => (string) $last->tahun,
            ],
            [
                'nilai_awal' => round($nilaiAwal, 4),
                'nilai_akhir' => round($nilaiAkhir, 4),
                'selisih_absolut' => round($selisih, 4),
                'persentase_pertumbuhan' => $persentase,
                'arah_tren' => $arahTren,
                'interpretasi_otomatis' => $interpretasi,
                'catatan_admin' => $existing?->catatan_admin,
            ]
        );

        ActivityLogger::log('calculate_trend', 'trend_analyses', $trend->id, "Menghitung analisis tren dataset #{$dataset->id} ({$first->tahun}-{$last->tahun}: {$arahTren})");

        return $trend;
    }

    private function calculateModus(array $values): string
    {
        $freq = [];
        foreach ($values as $v) {
            $key = (string) round($v, 4);
            $freq[$key] = ($freq[$key] ?? 0) + 1;
        }

        $maxFreq = max($freq);
        if ($maxFreq <= 1) {
            return 'Tidak ada';
        }

        $modes = array_keys(array_filter($freq, fn ($count) => $count === $maxFreq));

        return implode(', ', array_slice($modes, 0, 3));
    }

    /**
     * @param  array<int, float>  $series
     */
    private function determineTrendDirection(array $series): string
    {
        $n = count($series);
        if ($n <= 1) {
            return 'data_tunggal';
        }

        $up = 0;
        $down = 0;
        for ($i = 1; $i < $n; $i++) {
            $diff = $series[$i] - $series[$i - 1];
            if ($diff > 0) {
                $up++;
            } elseif ($diff < 0) {
                $down++;
            }
        }

        if ($up === 0 && $down === 0) {
            return 'stabil';
        }

        if ($up > 0 && $down > 0) {
            return 'fluktuatif';
        }

        return $up > 0 ? 'naik' : 'turun';
    }

    private function buildNarrative(
        string $startYear,
        string $endYear,
        float $startVal,
        float $endVal,
        float $diff,
        ?float $pct,
        string $direction,
        ?string $unit
    ): string {
        $unitText = $unit ? " {$unit}" : '';
        if ($direction === 'data_tunggal') {
            return "Data hanya tersedia pada periode {$startYear} dengan nilai " . number_format($startVal, 2, ',', '.') . "{$unitText}.";
        }

        $pctText = $pct !== null ? ' (' . ($pct >= 0 ? '+' : '') . number_format($pct, 2, ',', '.') . '%)' : '';

        return "Pada periode {$startYear} hingga {$endYear}, nilai indikator bergerak dari "
            . number_format($startVal, 2, ',', '.') . "{$unitText} menjadi "
            . number_format($endVal, 2, ',', '.') . "{$unitText} dengan selisih "
            . ($diff >= 0 ? '+' : '') . number_format($diff, 2, ',', '.') . "{$unitText}{$pctText}. "
            . "Arah tren secara keseluruhan dikategorikan sebagai {$direction}.";
    }
}
