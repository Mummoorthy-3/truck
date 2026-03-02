<?php

namespace App\Http\Controllers\Web\User;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    /**
     * Display a listing of the drivers.
     */
    public function index()
    {
        $drivers = Driver::latest()->get();
        return view('user.drivers.index', compact('drivers'));
    }

    /**
     * Show the form for creating a new driver.
     */
    public function create()
    {
        return view('user.drivers.create');
    }

    /**
     * Store a newly created driver in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'license_number' => 'required|unique:drivers,license_number',
            'license_expiry' => 'nullable|date',
            'salary' => 'nullable|numeric',
            'phone' => 'nullable|string',
        ]);

        Driver::create($request->all());

        return redirect()->route('drivers.index')->with('success', 'Driver added successfully.');
    }

    /**
     * Show the form for editing the specified driver.
     */
    public function edit(Driver $driver)
    {
        return view('user.drivers.edit', compact('driver'));
    }

    /**
     * Update the specified driver in storage.
     */
    public function update(Request $request, Driver $driver)
    {
        $request->validate([
            'name' => 'required|string',
            'license_number' => 'required|unique:drivers,license_number,' . $driver->id,
            'license_expiry' => 'nullable|date',
            'salary' => 'nullable|numeric',
            'phone' => 'nullable|string',
        ]);

        $driver->update($request->all());

        return redirect()->route('drivers.index')->with('success', 'Driver updated successfully.');
    }

    /**
     * Remove the specified driver from storage.
     */
    public function destroy(Driver $driver)
    {
        $driver->delete();
        return redirect()->route('drivers.index')->with('success', 'Driver removed successfully.');
    }
}
