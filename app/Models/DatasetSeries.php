<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DatasetSeries extends Model
{
    protected $fillable = [
        'dataset_id',
        'region_id',
        'api_data_file_id',
        'tahun',
        'akhir_periode_data',
        'label_dimensi',
        'nilai',
        'status_verifikasi',
        'nama_file_lampiran',
    ];

    protected function casts(): array
    {
        return [
            'api_data_file_id' => 'integer',
            'tahun' => 'integer',
            'akhir_periode_data' => 'date',
            'nilai' => 'decimal:4',
            'status_verifikasi' => 'integer',
        ];
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }
}
