<?php

namespace App\Services;

use App\Models\ApiSyncLog;
use App\Models\Dataset;
use App\Models\DatasetSeries;
use App\Models\Opd;
use App\Models\Region;
use App\Models\Sector;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class SatuDataSyncService
{
    /**
     * Fetch and sync datasets and series from Portal Satu Data Kab. Ketapang API (CKAN 2.9 / JSON).
     */
    public function sync(string $endpoint): ApiSyncLog
    {
        if (function_exists('set_time_limit')) {
            @set_time_limit(300);
        }

        $totalRead = 0;
        $totalSaved = 0;

        try {
            $isCkanSearch = str_contains($endpoint, 'package_search');
            $pageSize = 200;
            $start = 0;
            $totalAvailable = null;

            do {
                $requestUrl = $isCkanSearch
                    ? $this->buildCkanPageUrl($endpoint, $pageSize, $start)
                    : $endpoint;

                $response = Http::withOptions([
                    'verify' => config('services.satudata.verify_ssl', true),
                ])->timeout(30)->acceptJson()->get($requestUrl);

                if (! $response->successful()) {
                    if ($totalRead === 0) {
                        return $this->createLog($endpoint, 'failed', 0, 0, 'HTTP Error ' . $response->status());
                    }
                    break;
                }

                $payload = $response->json();
                if ($isCkanSearch && isset($payload['result']['count'])) {
                    $totalAvailable = (int) $payload['result']['count'];
                }

                $items = $this->extractItems($payload);
                $pageCount = count($items);
                $totalRead += $pageCount;

                if ($pageCount === 0) {
                    break;
                }

                $totalSaved += $this->persistItems($items);

                $start += $pageCount;
            } while ($isCkanSearch && $totalAvailable !== null && $start < $totalAvailable);

            $status = $totalRead > 0 && $totalSaved === 0 ? 'partial' : 'success';
            $log = $this->createLog($endpoint, $status, $totalRead, $totalSaved, "Sinkronisasi selesai: {$totalSaved} item diproses dari {$totalRead} dataset.");
            ActivityLogger::log('sync_api', 'api_sync_logs', $log->id, "Sinkronisasi API Satu Data ({$status}): {$totalSaved} data.");

            return $log;
        } catch (Throwable $e) {
            $log = $this->createLog($endpoint, 'failed', $totalRead, $totalSaved, $e->getMessage());
            ActivityLogger::log('sync_api_failed', 'api_sync_logs', $log->id, 'Sinkronisasi API gagal: ' . $e->getMessage());

            return $log;
        }
    }

    /**
     * Import datasets and series from an uploaded JSON file (offline API fallback).
     */
    public function syncFromJsonFile(UploadedFile $file): ApiSyncLog
    {
        if (function_exists('set_time_limit')) {
            @set_time_limit(300);
        }

        $fileName = $file->getClientOriginalName();
        $totalRead = 0;
        $totalSaved = 0;

        try {
            $raw = file_get_contents($file->getRealPath());
            $payload = json_decode((string) $raw, true, 512, JSON_THROW_ON_ERROR);

            $items = $this->extractItems($payload);
            $totalRead = count($items);
            $totalSaved = $this->persistItems($items);

            $status = $totalRead > 0 && $totalSaved === 0 ? 'partial' : 'success';
            $log = $this->createLog("json:{$fileName}", $status, $totalRead, $totalSaved, "Upload JSON selesai: {$totalSaved} item diproses dari {$totalRead} dataset.");
            ActivityLogger::log('sync_json', 'api_sync_logs', $log->id, "Upload file JSON ({$fileName}): {$totalSaved} data.");

            return $log;
        } catch (Throwable $e) {
            $log = $this->createLog("json:{$fileName}", 'failed', $totalRead, $totalSaved, $e->getMessage());
            ActivityLogger::log('sync_json_failed', 'api_sync_logs', $log->id, "Upload JSON gagal ({$fileName}): " . $e->getMessage());

            return $log;
        }
    }

    /**
     * @return array<int, mixed>
     */
    private function extractItems(mixed $payload): array
    {
        if (! is_array($payload)) {
            return [];
        }

        return $payload['result']['results']
            ?? $payload['data']
            ?? (array_is_list($payload) ? $payload : []);
    }

    /**
     * @param  array<int, mixed>  $items
     */
    private function persistItems(array $items): int
    {
        $savedCount = 0;

        DB::transaction(function () use ($items, &$savedCount) {
            foreach ($items as $item) {
                if (! is_array($item) || empty($item['judul'] ?? $item['title'] ?? null)) {
                    continue;
                }

                $extras = $this->parseExtras($item['extras'] ?? []);
                $opd = $this->resolveOpd($item);
                $sector = $this->resolveSector($item, $extras);
                $region = $this->resolveRegion($item, $extras);

                $apiDataId = $item['data_id'] ?? $item['id'] ?? null;
                $sifat = $extras['Sifat'] ?? $item['data_sifat'] ?? $item['sifat_data'] ?? 'Terbuka';
                $datasetAttributes = [
                    'opd_id' => $opd?->id,
                    'sector_id' => $sector?->id,
                    'region_id' => $region?->id,
                    'judul' => trim((string) ($item['judul'] ?? $item['title'])),
                    'kode_referensi' => ($extras['Kode Referensi'] ?? $item['kode_referensi'] ?? null) ?: null,
                    'sifat_data' => in_array($sifat, ['Terbuka', 'Tertutup'], true) ? $sifat : 'Terbuka',
                    'satuan' => ($extras['Satuan'] ?? $item['satuan'] ?? null) ?: null,
                    'ukuran' => ($extras['Ukuran'] ?? $item['ukuran'] ?? null) ?: null,
                    'level_prioritas' => ($extras['Level'] ?? $item['level_prioritas'] ?? null) ?: null,
                    'definisi' => ($extras['Definisi'] ?? $item['definisi'] ?? $item['notes'] ?? null) ?: null,
                    'konsep' => ($extras['Konsep'] ?? $item['konsep'] ?? null) ?: null,
                    'klasifikasi' => ($extras['Klasifikasi'] ?? $item['klasifikasi'] ?? null) ?: null,
                    'api_periode_id' => isset($item['periode_id']) ? (string) $item['periode_id'] : null,
                    'api_metodologi_id' => isset($item['metodologi_id']) ? (int) $item['metodologi_id'] : null,
                    'sumber_input' => 'api',
                    'api_updated_at' => ! empty($item['metadata_modified']) ? now()->parse($item['metadata_modified']) : now(),
                ];

                $dataset = is_numeric($apiDataId)
                    ? Dataset::updateOrCreate(['api_data_id' => (int) $apiDataId], $datasetAttributes)
                    : Dataset::updateOrCreate(['judul' => $datasetAttributes['judul']], $datasetAttributes);

                $files = $item['files'] ?? $item['series'] ?? $item['resources'] ?? [];
                foreach ($files as $fileRow) {
                    if ($this->storeSeriesRow($dataset, $fileRow, $region?->id)) {
                        $savedCount++;
                    }
                }

                $savedCount++;
            }
        });

        return $savedCount;
    }

    private function buildCkanPageUrl(string $endpoint, int $rows, int $start): string
    {
        $parts = parse_url($endpoint);
        $query = [];
        if (! empty($parts['query'])) {
            parse_str($parts['query'], $query);
        }

        $query['rows'] = $rows;
        $query['start'] = $start;

        $base = ($parts['scheme'] ?? 'https') . '://' . ($parts['host'] ?? '')
            . (isset($parts['port']) ? ':' . $parts['port'] : '')
            . ($parts['path'] ?? '');

        return $base . '?' . http_build_query($query);
    }

    /**
     * @return array<string, string>
     */
    private function parseExtras(array $extras): array
    {
        $map = [];
        foreach ($extras as $entry) {
            if (is_array($entry) && isset($entry['key'])) {
                $map[(string) $entry['key']] = (string) ($entry['value'] ?? '');
            }
        }

        return $map;
    }

    private function resolveOpd(array $item): ?Opd
    {
        $org = $item['organization'] ?? [];
        $apiOpdId = $org['id'] ?? $item['opd_id'] ?? $item['owner_org'] ?? null;
        $namaOpd = $org['title'] ?? $item['nama_opd'] ?? $item['opd_nama'] ?? null;

        if (! $apiOpdId && ! $namaOpd) {
            return null;
        }

        return Opd::updateOrCreate(
            ['api_opd_id' => $apiOpdId ? (string) $apiOpdId : null],
            ['nama_opd' => $namaOpd ?: 'OPD #' . $apiOpdId]
        );
    }

    private function resolveSector(array $item, array $extras): ?Sector
    {
        $group = $item['groups'][0] ?? [];
        $apiKategoriId = $group['id'] ?? $item['kategori_id'] ?? $item['sector_id'] ?? null;
        $namaSektor = $group['title'] ?? $extras['Kategori'] ?? $item['nama_kategori'] ?? $item['nama_sektor'] ?? null;

        if (! $apiKategoriId && ! $namaSektor) {
            return null;
        }

        $name = $namaSektor ?: 'Sektor #' . $apiKategoriId;
        $slug = Str::slug($group['name'] ?? $name);
        $icon = ! empty($group['image_url']) ? 'fas ' . trim((string) $group['image_url']) : null;

        $sector = Sector::query()
            ->when($apiKategoriId, fn ($q) => $q->where('api_kategori_id', (string) $apiKategoriId))
            ->orWhere('slug', $slug)
            ->first();

        if ($sector) {
            $sector->update([
                'api_kategori_id' => $apiKategoriId ? (string) $apiKategoriId : $sector->api_kategori_id,
                'nama_sektor' => $name,
                'ikon' => $icon ?: $sector->ikon,
            ]);

            return $sector;
        }

        return Sector::create([
            'api_kategori_id' => $apiKategoriId ? (string) $apiKategoriId : null,
            'nama_sektor' => $name,
            'slug' => $slug,
            'ikon' => $icon,
        ]);
    }

    private function resolveRegion(array $item, array $extras): ?Region
    {
        $apiWilayahId = $item['wilayah_id'] ?? null;
        $namaWilayah = $extras['Wilayah'] ?? $item['nama_wilayah'] ?? null;

        if (! $apiWilayahId && ! $namaWilayah) {
            return null;
        }

        if ($apiWilayahId) {
            return Region::firstOrCreate(
                ['api_wilayah_id' => (int) $apiWilayahId],
                ['nama_wilayah' => $namaWilayah ?: 'Wilayah #' . $apiWilayahId]
            );
        }

        return Region::firstOrCreate(
            ['nama_wilayah' => $namaWilayah],
            ['tingkat' => 'kabupaten']
        );
    }

    private function storeSeriesRow(Dataset $dataset, mixed $row, ?int $defaultRegionId): bool
    {
        if (! is_array($row)) {
            return false;
        }

        $year = $this->parseYear($row['tahun'] ?? $row['year'] ?? null);
        $value = $this->cleanNumeric($row['nilai'] ?? $row['value'] ?? null);

        if ($year === null || $value === null) {
            return false;
        }

        $apiFileId = $row['data_file_id'] ?? $row['id'] ?? null;
        $attributes = [
            'dataset_id' => $dataset->id,
            'region_id' => $defaultRegionId,
            'tahun' => $year,
            'nilai' => $value,
            'label_dimensi' => $row['label_dimensi'] ?? null,
            'nama_file_lampiran' => $row['nama_file'] ?? $row['name'] ?? null,
            'status_verifikasi' => (int) ($row['status_verifikasi'] ?? 1),
        ];

        if (is_numeric($apiFileId)) {
            DatasetSeries::updateOrCreate(['api_data_file_id' => (int) $apiFileId], $attributes);
        } else {
            DatasetSeries::create($attributes);
        }

        return true;
    }

    private function parseYear(mixed $raw): ?int
    {
        if ($raw === null || $raw === '') {
            return null;
        }

        if (preg_match('/(19|20)\d{2}/', (string) $raw, $matches)) {
            return (int) $matches[0];
        }

        return null;
    }

    private function cleanNumeric(mixed $raw): ?float
    {
        if ($raw === null || $raw === '') {
            return null;
        }

        $str = trim((string) $raw);
        if (preg_match('/^-?\d{1,3}(\.\d{3})+$/', $str)) {
            $str = str_replace('.', '', $str);
        } elseif (str_contains($str, ',') && ! str_contains($str, '.')) {
            $str = str_replace(',', '.', $str);
        } elseif (substr_count($str, '.') > 1) {
            $str = str_replace('.', '', $str);
        }

        $str = preg_replace('/[^0-9.\-]/', '', $str);

        return is_numeric($str) ? (float) $str : null;
    }

    private function createLog(string $endpoint, string $status, int $read, int $saved, string $message): ApiSyncLog
    {
        return ApiSyncLog::create([
            'user_id' => Auth::id(),
            'sumber' => 'api_satudata',
            'endpoint_atau_file' => Str::limit($endpoint, 255),
            'status' => $status,
            'total_data_dibaca' => $read,
            'total_data_tersimpan' => $saved,
            'pesan_log' => $message,
        ]);
    }
}
