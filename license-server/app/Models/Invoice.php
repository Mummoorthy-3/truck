<?php

namespace App\Models;

use App\Traits\MultitenantTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    use HasFactory, MultitenantTrait;

    protected $fillable = [
        'company_id',
        'created_by',
        'invoice_number',
        'customer_name',
        'freight_amount',
        'gst_amount',
        'total_amount',
        'paid_amount',
        'status',
        'payment_status',
        'invoice_date',
        'eway_bill_number',
    ];

    protected $casts = [
        'freight_amount' => 'decimal:2',
        'gst_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'invoice_date' => 'date',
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
