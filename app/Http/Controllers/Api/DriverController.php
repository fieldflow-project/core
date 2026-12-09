<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;
use App\Http\Resources\Driver\Resource as DriverResource;
use App\Http\Requests\Driver\UpdateRequest;
use App\Http\Requests\Driver\UpdateRequest;
use Illuminate\Http\JsonResponse;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::pagenate(15);
		
		return (DriverResource::collection($drivers))
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $driver = Driver::query()->create($request->validated);
		
		return (new DriverResource($driver))
			->response()
			->setStatusCode(201);
    }

    public function show(Driver $driver): JsonResponse
    {
        return (new DriverResource($driver));
    }

    public function update(Request $request, Driver $driver): JsonResponse
    {
        $driver->update($request->validated);
		
		return (new DriverResource($driver));
    }

    public function destroy(Driver $driver): JsonResponse
    {
        $driver->delete();
		
		return response()
			->noContent()
			->setStatusCode(204);
    }
}
