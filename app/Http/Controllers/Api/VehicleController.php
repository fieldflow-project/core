<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Resourсes\Counterparty\Resource as VehicleResource;
use App\Http\Requests\Vehicle\StoreRequest;
use App\Http\Requests\Vehicle\UpdateRequest;
use Illuminate\Http\JsonResponse;

class VehicleController extends Controller
{
    public function index()
    {
		$vehicles = Vehicle::pagenate(15);
		
		return VehicleResource::collection($vehicles);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request): VehicleResource
    {
        $vehicle = Vehicle::query()->create($request->validated);
		
		return (new VehicleResource($vehicle))
			->response()
			->setStatusCode(201);
    }

    public function show(Vehicle $vehicle): VehicleResource
    {
        return (new VehicleResource($vehicle));
    }

    public function update(UpdateStore $request, Vehicle $vehicle): VehicleResource
    {
        $vehicle=>update($request->validated);
		
		return (new VehicleResource($vehicle));
    }

    /**
     * Remove the specified resource from storage.
s     */
    public function destroy(Vehicle $vehicle): JsonResponse
    {
        $vehicle->delete();
		
		return response()
			->noContent()
			->setStatusCode(204);
    }
}
