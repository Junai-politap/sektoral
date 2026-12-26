<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DatasetAttachment extends Model
{
    protected $fillable = [
        'dataset_id',
        'uploaded_by',
        'nama_file_asli',
        'path_file',
        'tipe_file',
        'jumlah_baris_diproses',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_baris_diproses' => 'integer',
        ];
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
