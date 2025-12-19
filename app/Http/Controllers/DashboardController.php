<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Vehicle;
use App\Models\ServiceRecord;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            $vehicleQuery = Vehicle::query();
            $serviceQuery = ServiceRecord::query();
        } else {
            $vehicleQuery = $user->vehicles();
            $serviceQuery = ServiceRecord::whereIn('vehicle_id', $user->vehicles->pluck('id'));
        }

        $totalVehicles = $vehicleQuery->count();
        
        // Upcoming services in the next 30 days
        $upcomingServices = $vehicleQuery->with(['serviceRecords' => function($query) {
            $query->latest('service_date');
        }])->get()->filter(function($vehicle) {
            $lastService = $vehicle->serviceRecords->first();
            if (!$lastService || !$lastService->next_service_date) return false;
            
            $nextDate = $lastService->next_service_date;
            return $nextDate->isFuture() && $nextDate->diffInDays(now()) <= 30;
        })->map(function($vehicle) {
            return [
                'vehicle' => $vehicle->brand . ' ' . $vehicle->type . ' (' . $vehicle->license_plate . ')',
                'date' => $vehicle->serviceRecords->first()->next_service_date,
            ];
        });

        // Total cost this month
        $costThisMonth = $serviceQuery->whereMonth('service_date', now()->month)
                                     ->whereYear('service_date', now()->year)
                                     ->sum('cost');

        // Recent Activity (Last 5 services)
        $recentServices = $serviceQuery->with('vehicle')->latest('service_date')->take(5)->get();

        return view('dashboard', compact('totalVehicles', 'upcomingServices', 'costThisMonth', 'recentServices'));
    }
}
