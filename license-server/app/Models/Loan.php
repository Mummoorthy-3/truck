<?php

namespace App\Models;

use App\Traits\MultitenantTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    use HasFactory, MultitenantTrait;

    protected $fillable = [
        'company_id',
        'vehicle_id',
        'principal_amount',
        'interest_rate',
        'tenure_months',
        'emi_amount',
        'start_date',
        'end_date',
        'bank_name',
        'status',
    ];

    protected $casts = [
        'principal_amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'emi_amount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
