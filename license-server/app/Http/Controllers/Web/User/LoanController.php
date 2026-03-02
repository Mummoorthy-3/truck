<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    /**
     * Display a listing of the loans.
     */
    public function index()
    {
        $loans = Loan::with('vehicle')->latest()->get();
        return view('user.loans.index', compact('loans'));
    }

    /**
     * Show the form for creating a new loan.
     */
    public function create()
    {
        $vehicles = Vehicle::where('is_active', true)->get();
        return view('user.loans.create', compact('vehicles'));
    }

    /**
     * Store a newly created loan in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'principal_amount' => 'required|numeric',
            'interest_rate' => 'required|numeric',
            'tenure_months' => 'required|integer',
            'emi_amount' => 'required|numeric',
            'start_date' => 'required|date',
        ]);

        Loan::create($request->all());

        return redirect()->route('loans.index')->with('success', 'Loan record created.');
    }

    /**
     * Remove the specified loan from storage.
     */
    public function destroy(Loan $loan)
    {
        $loan->delete();
        return redirect()->route('loans.index')->with('success', 'Loan record removed.');
    }
}
