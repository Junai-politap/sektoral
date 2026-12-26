<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dataset extends Model
{
    protected $fillable = [
        'api_data_id',
        'opd_id',
        'sector_id',
        'region_id',
        'judul',
        'kode_referensi',
        'sifat_data',
        'satuan',
        'ukuran',
        'level_prioritas',
        'definisi',
        'konsep',
        'klasifikasi',
        'api_periode_id',
        'api_metodologi_id',
        'sumber_input',
        'is_published',
        'viewer_count',
        'api_updated_at',
    ];

    protected function casts(): array
    {
        return [
            'api_data_id' => 'integer',
            'api_metodologi_id' => 'integer',
            'is_published' => 'boolean',
            'viewer_count' => 'integer',
            'api_updated_at' => 'datetime',
        ];
    }

    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class);
    }

    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function series(): HasMany
    {
        return $this->hasMany(DatasetSeries::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(DatasetAttachment::class);
    }

    public function descriptiveStatistics(): HasMany
    {
        return $this->hasMany(DescriptiveStatistic::class);
    }

    public function trendAnalyses(): HasMany
    {
        return $this->hasMany(TrendAnalysis::class);
    }
}
