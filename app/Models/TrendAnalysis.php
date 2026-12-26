<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrendAnalysis extends Model
{
    protected $fillable = [
        'dataset_id',
        'periode_awal',
        'periode_akhir',
        'nilai_awal',
        'nilai_akhir',
        'selisih_absolut',
        'persentase_pertumbuhan',
        'arah_tren',
        'interpretasi_otomatis',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'nilai_awal' => 'decimal:4',
            'nilai_akhir' => 'decimal:4',
            'selisih_absolut' => 'decimal:4',
            'persentase_pertumbuhan' => 'decimal:2',
        ];
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }
}
