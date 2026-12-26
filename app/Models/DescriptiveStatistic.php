<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DescriptiveStatistic extends Model
{
    protected $fillable = [
        'dataset_id',
        'kelompok_analisis',
        'jumlah_data',
        'nilai_mean',
        'nilai_median',
        'nilai_modus',
        'nilai_min',
        'nilai_max',
        'nilai_range',
        'standar_deviasi',
        'dihitung_pada',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_data' => 'integer',
            'nilai_mean' => 'decimal:4',
            'nilai_median' => 'decimal:4',
            'nilai_min' => 'decimal:4',
            'nilai_max' => 'decimal:4',
            'nilai_range' => 'decimal:4',
            'standar_deviasi' => 'decimal:4',
            'dihitung_pada' => 'datetime',
        ];
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }
}
