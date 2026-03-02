<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LicenseSyncLog extends Model
{
    protected $fillable = [
        'license_id',
        'synced_at',
        'ip_address',
        'result',
        'user_agent',
        'meta',
    ];

    protected $casts = [
        'synced_at' => 'datetime',
        'meta' => 'array',
    ];

    public function license(): BelongsTo
    {
        return $this->belongsTo(License::class);
    }
}
