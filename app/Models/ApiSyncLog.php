<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApiSyncLog extends Model
{
    protected $fillable = [
        'user_id',
        'sumber',
        'endpoint_atau_file',
        'status',
        'total_data_dibaca',
        'total_data_tersimpan',
        'pesan_log',
    ];

    protected function casts(): array
    {
        return [
            'total_data_dibaca' => 'integer',
            'total_data_tersimpan' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
