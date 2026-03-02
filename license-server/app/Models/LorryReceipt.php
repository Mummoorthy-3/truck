<?php

namespace App\Models;

use App\Traits\MultitenantTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LorryReceipt extends Model
{
    use HasFactory, MultitenantTrait;

    protected $fillable = [
        'company_id',
        'vehicle_id',
        'driver_id',
        'lr_number',
        'consignor_name',
        'consignee_name',
        'origin',
        'destination',
        'goods_description',
        'weight',
        'freight_amount',
        'status',
        'lr_date',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'lr_date' => 'date',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
}
