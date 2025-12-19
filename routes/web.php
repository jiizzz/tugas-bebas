<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('vehicles', \App\Http\Controllers\VehicleController::class);
    
    Route::get('vehicles/{vehicle}/service-records/create', [\App\Http\Controllers\ServiceRecordController::class, 'create'])->name('service-records.create');
    Route::post('vehicles/{vehicle}/service-records', [\App\Http\Controllers\ServiceRecordController::class, 'store'])->name('service-records.store');
    Route::get('service-records/{serviceRecord}/edit', [\App\Http\Controllers\ServiceRecordController::class, 'edit'])->name('service-records.edit');
    Route::put('service-records/{serviceRecord}', [\App\Http\Controllers\ServiceRecordController::class, 'update'])->name('service-records.update');
    Route::delete('service-records/{serviceRecord}', [\App\Http\Controllers\ServiceRecordController::class, 'destroy'])->name('service-records.destroy');

    Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
});

require __DIR__.'/auth.php';
