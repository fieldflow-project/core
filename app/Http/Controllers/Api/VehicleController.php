<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Http\Resources\Vehicle\Resource as VehicleResource;
use App\Http\Requests\Vehicle\StoreRequest;
use App\Http\Requests\Vehicle\UpdateRequest;
use Illuminate\Http\JsonResponse;

class VehicleController extends Controller
{
    public function index()
    {
		$vehicles = Vehicle::paginate(15);
		
		return VehicleResource::collection($vehicles);
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $vehicle = Vehicle::query()->create($request->validated());
		
		return (new VehicleResource($vehicle))
			->response()
			->setStatusCode(201);
    }

    public function show(Vehicle $vehicle): VehicleResource
    {
        return (new VehicleResource($vehicle));
    }

    public function update(UpdateRequest $request, Vehicle $vehicle): VehicleResource
    {
        $vehicle->update($request->validated());
		
		return (new VehicleResource($vehicle));
    }

    public function destroy(Vehicle $vehicle): JsonResponse
    {
        $vehicle->delete();
		
		return response()
			->noContent()
			->setStatusCode(204);
    }
}
