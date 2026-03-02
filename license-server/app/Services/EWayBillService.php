<?php

namespace App\Services;

use App\Models\Invoice;
use Illuminate\Support\Str;

class EWayBillService
{
    /**
     * Simulate E-Way Bill generation.
     */
    public function generate(Invoice $invoice)
    {
        // Mocking API call latency
        // usleep(500000); 

        // Generate a pseudo-random E-Way Bill Number (12 digits)
        $ewbNumber = mt_rand(1000, 9999) . mt_rand(1000, 9999) . mt_rand(1000, 9999);

        return [
            'success' => true,
            'ewb_number' => $ewbNumber,
            'valid_until' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'qr_code_data' => "EWB:{$ewbNumber}|INV:{$invoice->invoice_number}|AMT:{$invoice->total_amount}",
        ];
    }
}
