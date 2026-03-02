<?php

namespace App\Models;

use App\Traits\MultitenantTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Driver extends Model
{
    use HasFactory, MultitenantTrait;

    protected $fillable = [
        'company_id',
        'created_by',
        'name',
        'license_number',
        'license_expiry',
        'salary',
        'phone',
        'is_active',
    ];

    protected $casts = [
        'license_expiry' => 'date',
        'salary' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
