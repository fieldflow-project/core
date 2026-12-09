<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CargoType;
use Illuminate\Http\Request;
use App\Http\Resources\CargoType\Resource as CargoTypeResource;
use App\Http\Requests\CargoType\StoreRequest;
use App\Http\Requests\CargoType\UpdateRequest;
use Illuminate\Http\JsonResponse;

class CargoTypeController extends Controller
{
    public function index()
    {
		$cargoType = CargoType::paganate(15);
		
		return CargoTypeResource::collection($cargoType);
    }

    public function store(StoreRequest $request): CargoTypeResource
    {
        $cargoType = CargoType::query()->create($request->validated);
		
		return (new CargoTypeResource::collection($cargoType))
			->response()
			->setStatusCode(201);
    }

    public function show(CargoType $cargoType): CargoTypeResource
    {
		return (new CargoTypeResource::collection($cargoType));
    }

    public function update(UpdateRequest $request, CargoType $cargoType): CargoTypeResource
    {
		$cargoType->update($request->validated);
		
		return (new CargoTypeResource::collection($cargoType));
    }

    public function destroy(CargoType $cargoType): JsonResponse
    {
        $cargoType->delete();
		
		return response()
			->noContent()
			->setStatusCode(204);
    }
}
