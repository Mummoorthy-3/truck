<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    /**
     * Bulk sync invoices from desktop client.
     */
    public function sync(Request $request)
    {
        $request->validate([
            'invoices' => 'required|array',
            'invoices.*.invoice_number' => 'required|string',
            'invoices.*.customer_name' => 'required|string',
            'invoices.*.freight_amount' => 'required|numeric',
            'invoices.*.gst_amount' => 'required|numeric',
            'invoices.*.invoice_date' => 'required|date',
        ]);

        $results = [
            'synced' => [],
            'errors' => []
        ];

        foreach ($request->invoices as $data) {
            try {
                // Check if already exists to avoid duplicates
                $exists = Invoice::where('invoice_number', $data['invoice_number'])->exists();

                if ($exists) {
                    $results['synced'][] = $data['invoice_number'];
                    continue;
                }

                $invoice = Invoice::create([
                    'company_id' => Auth::user()->company_id,
                    'created_by' => Auth::id(),
                    'invoice_number' => $data['invoice_number'],
                    'customer_name' => $data['customer_name'],
                    'freight_amount' => $data['freight_amount'],
                    'gst_amount' => $data['gst_amount'],
                    'total_amount' => $data['freight_amount'] + $data['gst_amount'],
                    'invoice_date' => $data['invoice_date'],
                    'status' => 'issued'
                ]);

                $results['synced'][] = $invoice->invoice_number;
            } catch (\Exception $e) {
                $results['errors'][] = [
                    'invoice_number' => $data['invoice_number'],
                    'message' => $e->getMessage()
                ];
            }
        }

        return response()->json([
            'status' => 'success',
            'results' => $results
        ]);
    }
}
