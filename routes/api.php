<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CounterpartyContoller;
use App\Http\Controllers\Api\VehicleContoller;
use App\Http\Controllers\Api\CargoTypeContoller;
use App\Http\Controllers\Api\LocationContoller;
use App\Http\Controllers\Api\DriverContoller;
use App\Http\Controllers\Api\ContractContoller;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('counterparties', CounterpartyContoller::class);
Route::apiResource('vehicles', VehicleContoller::class);
Route::apiResource('cargo-types', CargoTypeContoller::class);
Route::apiResource('locations', LocationContoller::class);
Route::apiResource('drivers', DriverContoller::class);
Route::apiResource('contracts', ContractContoller::class);