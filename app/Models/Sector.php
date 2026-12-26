<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sector extends Model
{
    protected $fillable = [
        'api_kategori_id',
        'nama_sektor',
        'slug',
        'ikon',
    ];

    public function datasets(): HasMany
    {
        return $this->hasMany(Dataset::class);
    }
}
