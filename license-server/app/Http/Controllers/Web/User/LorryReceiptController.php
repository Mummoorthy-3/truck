<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;
use App\Models\LorryReceipt;
use App\Models\Vehicle;
use App\Models\Driver;
use Illuminate\Http\Request;

class LorryReceiptController extends Controller
{
    /**
     * Display a listing of the lorry receipts.
     */
    public function index()
    {
        $receipts = LorryReceipt::with(['vehicle', 'driver'])->latest()->get();
        return view('user.lorry_receipts.index', compact('receipts'));
    }

    /**
     * Show the form for creating a new lorry receipt.
     */
    public function create()
    {
        $vehicles = Vehicle::where('is_active', true)->get();
        $drivers = Driver::where('is_active', true)->get();
        return view('user.lorry_receipts.create', compact('vehicles', 'drivers'));
    }

    /**
     * Store a newly created lorry receipt in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'lr_number' => 'required|unique:lorry_receipts,lr_number',
            'consignor_name' => 'required|string',
            'consignee_name' => 'required|string',
            'origin' => 'required|string',
            'destination' => 'required|string',
            'lr_date' => 'required|date',
        ]);

        LorryReceipt::create($request->all());

        return redirect()->route('lorry-receipts.index')->with('success', 'LR generated successfully.');
    }

    /**
     * Remove the specified lorry receipt from storage.
     */
    public function destroy(LorryReceipt $lorryReceipt)
    {
        $lorryReceipt->delete();
        return redirect()->route('lorry-receipts.index')->with('success', 'LR removed.');
    }
}
