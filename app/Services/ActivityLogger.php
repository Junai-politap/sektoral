<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    /**
     * Record an admin action into activity_logs.
     */
    public static function log(
        string $aksi,
        ?string $targetTabel = null,
        ?int $targetId = null,
        string $deskripsi = '',
        ?int $userId = null,
    ): void {
        ActivityLog::create([
            'user_id' => $userId ?? Auth::id(),
            'aksi' => $aksi,
            'target_tabel' => $targetTabel,
            'target_id' => $targetId,
            'deskripsi' => $deskripsi,
            'ip_address' => request()?->ip(),
        ]);
    }
}
