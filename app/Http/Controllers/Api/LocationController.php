<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;
use App\Http\Resources\Location\Resource as LocationResource;
use App\Http\Requests\Location\StoreRequest;
use App\Http\Requests\Location\UpdateRequest;
use Illuminate\Http\JsonResponse;

class LocationController extends Controller
{
    public function index()
    {
		$locations = Location::paginate(15);
		
		return LocationResource::collection($locations);
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $location = Location::query()->create($request->validated());
		
		return (new LocationResource($location))
			->response()
			->setStatusCode(201);
    }

    public function show(Location $location): LocationResource
    {
		return (new LocationResource($location));
    }

    public function update(UpdateRequest $request, Location $location): LocationResource
    {
        $location->update($request->validated());
		
		return (new LocationResource($location));
    }

    public function destroy(Location $location): JsonResponse
    {
		$location->delete();
		
		return response()->noContent()
			->setStatusCode(204);
    }
}
