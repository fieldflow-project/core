<?php

declare(strict_types=1);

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
		$this->authorize('viewAny', CargoType::class);
		
		$cargoType = CargoType::paginate(15);
		
		return CargoTypeResource::collection($cargoType);
    }

    public function store(StoreRequest $request): JsonResponse
    {
		$this->authorize('create', CargoType::class);

        $cargoType = CargoType::query()->create($request->validated());
		
		return (new CargoTypeResource($cargoType))
			->response()
			->setStatusCode(201);
    }

    public function show(CargoType $cargoType): CargoTypeResource
    {
		$this->authorize('view', $cargoType);

		return (new CargoTypeResource($cargoType));
    }

    public function update(UpdateRequest $request, CargoType $cargoType): CargoTypeResource
    {
		$this->authorize('update', $cargoType);

		$cargoType->update($request->validated());
		
		return (new CargoTypeResource($cargoType));
    }

    public function destroy(CargoType $cargoType): JsonResponse
    {
		$this->authorize('delete', $cargoType);

        $cargoType->delete();
		
		return response()
			->noContent()
			->setStatusCode(204);
    }
}
