<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;
use App\Http\Resources\Driver\Resource as DriverResource;
use App\Http\Requests\Driver\StoreRequest;
use App\Http\Requests\Driver\UpdateRequest;
use Illuminate\Http\JsonResponse;

class DriverController extends Controller
{
    public function index()
    {
		$this->authorize('viewAny', Driver::class);
		
        $drivers = Driver::paginate(15);
		
        return (DriverResource::collection($drivers));
    }

    public function store(StoreRequest $request): JsonResponse
    {
		$this->authorize('create', Driver::class);

        $driver = Driver::query()->create($request->validated());
		
        return (new DriverResource($driver))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Driver $driver): DriverResource
    {
		$this->authorize('view', $driver);

        return (new DriverResource($driver));
    }

    public function update(UpdateRequest $request, Driver $driver): DriverResource
    {
		$this->authorize('update', $driver);

        $driver->update($request->validated());
		
        return (new DriverResource($driver));
    }

    public function destroy(Driver $driver): JsonResponse
    {
		$this->authorize('delete', $driver);

        $driver->delete();
		
        return response()
            ->noContent()
            ->setStatusCode(204);
    }
}
