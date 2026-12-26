<?php

namespace App\Services;

use App\Models\ApiSyncLog;
use App\Models\Dataset;
use App\Models\DatasetAttachment;
use App\Models\DatasetSeries;
use App\Models\Region;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

class DatasetImportService
{
    /**
     * Import dataset series rows from an uploaded CSV or XLSX file.
     *
     * @return array{attachment: DatasetAttachment, read: int, saved: int}
     */
    public function import(Dataset $dataset, UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $storedPath = $file->store('dataset-attachments', 'public');

        $rows = match ($extension) {
            'csv', 'txt' => $this->parseCsv($file->getRealPath()),
            'xlsx' => $this->parseXlsx($file->getRealPath()),
            default => throw new RuntimeException("Format .{$extension} belum didukung. Gunakan .csv atau .xlsx."),
        };

        $totalRead = count($rows);
        $totalSaved = 0;

        $attachment = DB::transaction(function () use ($dataset, $file, $storedPath, $extension, $rows, &$totalSaved) {
            $regionMap = Region::pluck('id', 'nama_wilayah')
                ->mapWithKeys(fn ($id, $name) => [mb_strtolower(trim($name)) => $id]);

            foreach ($rows as $row) {
                $year = $this->parseYear($row['tahun'] ?? null);
                $value = $this->cleanNumeric($row['nilai'] ?? null);

                if ($year === null || $value === null) {
                    continue;
                }

                $regionId = null;
                $wilayahName = trim((string) ($row['wilayah'] ?? $row['nama_wilayah'] ?? ''));
                if ($wilayahName !== '') {
                    $regionId = $regionMap[mb_strtolower($wilayahName)] ?? null;
                }

                $labelDimensi = isset($row['label_dimensi']) && trim((string) $row['label_dimensi']) !== ''
                    ? trim((string) $row['label_dimensi'])
                    : null;

                $exists = DatasetSeries::where('dataset_id', $dataset->id)
                    ->where('tahun', $year)
                    ->where('region_id', $regionId)
                    ->where('label_dimensi', $labelDimensi)
                    ->exists();

                if ($exists) {
                    continue;
                }

                DatasetSeries::create([
                    'dataset_id' => $dataset->id,
                    'region_id' => $regionId,
                    'tahun' => $year,
                    'label_dimensi' => $labelDimensi,
                    'nilai' => $value,
                    'akhir_periode_data' => ! empty($row['akhir_periode_data']) ? $row['akhir_periode_data'] : null,
                    'nama_file_lampiran' => $file->getClientOriginalName(),
                    'status_verifikasi' => 1,
                ]);

                $totalSaved++;
            }

            $attachment = DatasetAttachment::create([
                'dataset_id' => $dataset->id,
                'uploaded_by' => Auth::id(),
                'nama_file_asli' => $file->getClientOriginalName(),
                'path_file' => $storedPath,
                'tipe_file' => $extension,
                'jumlah_baris_diproses' => $totalSaved,
            ]);

            ApiSyncLog::create([
                'user_id' => Auth::id(),
                'sumber' => 'upload_csv_excel',
                'endpoint_atau_file' => $file->getClientOriginalName(),
                'status' => $totalSaved > 0 ? 'success' : 'partial',
                'total_data_dibaca' => $totalRead,
                'total_data_tersimpan' => $totalSaved,
                'pesan_log' => "Import file {$file->getClientOriginalName()} ke dataset #{$dataset->id}: {$totalSaved} baris disimpan.",
            ]);

            return $attachment;
        });

        ActivityLogger::log(
            'import_dataset',
            'dataset_attachments',
            $attachment->id,
            "Mengimpor {$totalSaved} baris dari {$file->getClientOriginalName()} ke dataset #{$dataset->id}"
        );

        return [
            'attachment' => $attachment,
            'read' => $totalRead,
            'saved' => $totalSaved,
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function parseCsv(string $path): array
    {
        $handle = fopen($path, 'r');
        if (! $handle) {
            return [];
        }

        $firstLine = fgets($handle) ?: '';
        rewind($handle);
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $headers = fgetcsv($handle, 0, $delimiter);
        if (! $headers) {
            fclose($handle);

            return [];
        }

        $headers = array_map(fn ($h) => mb_strtolower(trim((string) preg_replace('/^\xEF\xBB\xBF/', '', (string) $h))), $headers);
        $rows = [];

        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (count(array_filter($data, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }
            $row = [];
            foreach ($headers as $i => $header) {
                $row[$header] = $data[$i] ?? null;
            }
            $rows[] = $row;
        }

        fclose($handle);

        return $rows;
    }

    /**
     * Lightweight XLSX reader using ZipArchive + SimpleXML.
     *
     * @return array<int, array<string, mixed>>
     */
    private function parseXlsx(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('Gagal membuka file XLSX.');
        }

        $sharedStrings = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false) {
            $xml = new SimpleXMLElement($sharedXml);
            foreach ($xml->si as $si) {
                $sharedStrings[] = (string) ($si->t ?? '');
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            return [];
        }

        $sheet = new SimpleXMLElement($sheetXml);
        $rawRows = [];

        foreach ($sheet->sheetData->row as $row) {
            $cells = [];
            foreach ($row->c as $cell) {
                $type = (string) $cell['t'];
                $val = (string) $cell->v;
                if ($type === 's' && isset($sharedStrings[(int) $val])) {
                    $val = $sharedStrings[(int) $val];
                }
                $cells[] = $val;
            }
            $rawRows[] = $cells;
        }

        if (count($rawRows) < 2) {
            return [];
        }

        $headers = array_map(fn ($h) => mb_strtolower(trim((string) $h)), array_shift($rawRows));
        $rows = [];

        foreach ($rawRows as $cells) {
            if (count(array_filter($cells, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }
            $row = [];
            foreach ($headers as $i => $header) {
                $row[$header] = $cells[$i] ?? null;
            }
            $rows[] = $row;
        }

        return $rows;
    }

    private function parseYear(mixed $raw): ?int
    {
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
        }

        $str = preg_replace('/[^0-9.\-]/', '', $str);

        return is_numeric($str) ? (float) $str : null;
    }
}
