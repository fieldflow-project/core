<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CounterpartyController;
use App\Http\Controllers\Api\VehicleController;
use App\Http\Controllers\Api\CargoTypeController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\DriverController;
use App\Http\Controllers\Api\ContractController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function() {
	Route::post('/logout', [AuthController::class, 'logout']);
	
	Route::get('/me', [AuthController::class, 'me']);
	
	Route::apiResource('users', UserController::class);

	Route::apiResource('counterparties', CounterpartyController::class);
	Route::apiResource('vehicles', VehicleController::class);
	Route::apiResource('cargo-types', CargoTypeController::class);
	Route::apiResource('locations', LocationController::class);
	Route::apiResource('drivers', DriverController::class);
	Route::apiResource('contracts', ContractController::class);
});