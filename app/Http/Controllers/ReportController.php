<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ServiceRecord;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = ServiceRecord::with('vehicle');

        // Apply Vehicle Filter
        if ($user->role !== 'admin') {
            $query->whereHas('vehicle', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
            $vehicles = $user->vehicles;
        } else {
            if ($request->filled('vehicle_id')) {
                $query->where('vehicle_id', $request->vehicle_id);
            }
            $vehicles = Vehicle::all();
        }

        // Apply Date Range Filter
        if ($request->filled('start_date')) {
            $query->whereDate('service_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('service_date', '<=', $request->end_date);
        }

        // Apply Service Type Filter
        if ($request->filled('service_type')) {
            $query->where('service_type', $request->service_type);
        }

        
        // Use pagination instead of get()
        $serviceRecords = $query->latest('service_date')->paginate(10);

        // Calculate Totals (Need separate query or sum from full result if needed, 
        // but for valid total cost of *filtered* selection across all pages, 
        // we might want to do a separate aggregate query.
        // For simplicity/performance on large data, let's just sum the *current page* or 
        // better, clone the query for the total sum.)
        
        $totalCost = $query->clone()->sum('cost');
        // $totalServices = $query->clone()->count(); // Optional, or just use $serviceRecords->total()

        return view('reports.index', compact('serviceRecords', 'vehicles', 'totalCost'));
    }
}
