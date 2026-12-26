<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Opd extends Model
{
    protected $fillable = [
        'api_opd_id',
        'nama_opd',
        'singkatan',
    ];

    public function datasets(): HasMany
    {
        return $this->hasMany(Dataset::class);
    }
}
