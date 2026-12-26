<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Region extends Model
{
    protected $fillable = [
        'api_wilayah_id',
        'kode_wilayah',
        'nama_wilayah',
        'tingkat',
    ];

    protected function casts(): array
    {
        return [
            'api_wilayah_id' => 'integer',
        ];
    }

    public function datasets(): HasMany
    {
        return $this->hasMany(Dataset::class);
    }

    public function datasetSeries(): HasMany
    {
        return $this->hasMany(DatasetSeries::class);
    }
}
