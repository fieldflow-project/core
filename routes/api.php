<?php

use App\Http\Controllers\Api\AuditLogController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CargoTypeController;
use App\Http\Controllers\Api\ContractController;
use App\Http\Controllers\Api\CounterpartyController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DriverController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\TransportRequestController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\VehicleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/me', [AuthController::class, 'me']);

    Route::get('audit-logs', [AuditLogController::class, 'index']);

    Route::apiResource('users', UserController::class);

    Route::middleware('can:view-dashboard')->group(function () {
        Route::get('dashboard/summary', [DashboardController::class, 'summary']);
        Route::get('dashboard/overdue', [DashboardController::class, 'overdue']);
        Route::get('dashboard/vehicle-load', [DashboardController::class, 'vehicleLoad']);
    });

    Route::apiResource('counterparties', CounterpartyController::class);
    Route::apiResource('vehicles', VehicleController::class);
    Route::apiResource('cargo-types', CargoTypeController::class);
    Route::apiResource('locations', LocationController::class);
    Route::apiResource('drivers', DriverController::class);
    Route::apiResource('contracts', ContractController::class);

    Route::apiResource('transport-requests', TransportRequestController::class);
    Route::post('transport-requests/{transportRequest}/plan', [TransportRequestController::class, 'plan']);
    Route::post('transport-requests/{transportRequest}/assign', [TransportRequestController::class, 'assign']);
    Route::post('transport-requests/{transportRequest}/start', [TransportRequestController::class, 'start']);
    Route::post('transport-requests/{transportRequest}/complete', [TransportRequestController::class, 'complete']);
    Route::post('transport-requests/{transportRequest}/close', [TransportRequestController::class, 'close']);
    Route::post('transport-requests/{transportRequest}/cancel', [TransportRequestController::class, 'cancel']);
});
