<?php

namespace App\Http\Controllers;

use App\Models\ServiceRecord;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceRecordController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create(Vehicle $vehicle)
    {
        $this->authorize('view', $vehicle);
        return view('service_records.create', compact('vehicle'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Vehicle $vehicle)
    {
        $this->authorize('update', $vehicle); // User must own the vehicle (or be admin) to add service

        $validated = $request->validate([
            'service_date' => 'required|date',
            'next_service_date' => 'nullable|date|after:service_date',
            'service_type' => 'required|in:routine,emergency',
            'description' => 'required|string',
            'cost' => 'required|numeric|min:0',
        ]);

        $vehicle->serviceRecords()->create($validated);

        return redirect()->route('vehicles.show', $vehicle)->with('success', 'Service record added successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ServiceRecord $serviceRecord)
    {
        $this->authorize('update', $serviceRecord->vehicle);
        return view('service_records.edit', compact('serviceRecord'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ServiceRecord $serviceRecord)
    {
        $this->authorize('update', $serviceRecord->vehicle);

        $validated = $request->validate([
            'service_date' => 'required|date',
            'next_service_date' => 'nullable|date|after:service_date',
            'service_type' => 'required|in:routine,emergency',
            'description' => 'required|string',
            'cost' => 'required|numeric|min:0',
        ]);

        $serviceRecord->update($validated);

        return redirect()->route('vehicles.show', $serviceRecord->vehicle)->with('success', 'Service record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServiceRecord $serviceRecord)
    {
        $this->authorize('update', $serviceRecord->vehicle);
        
        $vehicle = $serviceRecord->vehicle;
        $serviceRecord->delete();

        return redirect()->route('vehicles.show', $vehicle)->with('success', 'Service record deleted successfully.');
    }
}
