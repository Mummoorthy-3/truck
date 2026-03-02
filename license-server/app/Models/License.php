<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class License extends Model
{
    protected $fillable = [
        'subscription_id',
        'device_id',
        'license_key',
        'license_bundle',
        'fingerprint_hash',
        'issued_at',
        'revoked_at',
        'revoke_reason',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function syncLogs(): HasMany
    {
        return $this->hasMany(LicenseSyncLog::class);
    }

    public function isRevoked(): bool
    {
        return !is_null($this->revoked_at);
    }
}
