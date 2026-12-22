<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Vehicle\StoreRequest;
use App\Http\Requests\Vehicle\UpdateRequest;
use App\Http\Resources\Vehicle\Resource as VehicleResource;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class VehicleController extends Controller
{
    #[OA\Get(
        path: '/api/vehicles',
        summary: 'Список транспортных средств',
        tags: ['Vehicles'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
            ),
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Vehicle::class);

        $vehicles = Vehicle::paginate(15);

        return VehicleResource::collection($vehicles);
    }

    #[OA\Post(
        path: '/api/vehicles',
        summary: 'Создать транспортное средство',
        tags: ['Vehicles'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['plate_number'],
                properties: [
                    new OA\Property(property: 'plate_number', type: 'string', example: 'РОМ 1234'),
                    new OA\Property(property: 'type', type: 'string', enum: ['truck', 'tanker', 'trailer'], example: 'truck'),
                    new OA\Property(property: 'capacity_kg', type: 'number', format: 'float', example: 20000.5),
                    new OA\Property(property: 'fuel_consumption_per_100km', type: 'number', format: 'float', example: 25.5),
                    new OA\Property(property: 'status', type: 'string', enum: ['available', 'in_use', 'maintenance'], example: 'available'),
                    new OA\Property(property: 'is_active', type: 'boolean', example: true),
                ],
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Создано'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function store(StoreRequest $request): JsonResponse
    {
        $this->authorize('create', Vehicle::class);

        $vehicle = Vehicle::query()->create($request->validated());

        return (new VehicleResource($vehicle))
            ->response()
            ->setStatusCode(201);
    }

    #[OA\Get(
        path: '/api/vehicles/{vehicle}',
        summary: 'Получить транспортное средство',
        tags: ['Vehicles'],
        parameters: [
            new OA\Parameter(name: 'vehilce', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Успешный ответ'),
            new OA\Response(response: 404, description: 'Не найдено'),
        ]
    )]
    public function show(Vehicle $vehicle): VehicleResource
    {
        $this->authorize('view', $vehicle);

        return new VehicleResource($vehicle);
    }

    #[OA\Put(
        path: '/api/vehicles/{vehicle}',
        summary: 'Обновить транспортное средство',
        tags: ['Vehicles'],
        parameters: [
            new OA\Parameter(name: 'vehicle', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['plate_number'],
                properties: [
                    new OA\Property(property: 'plate_number', type: 'string', example: 'РОМ 1234'),
                    new OA\Property(property: 'type', type: 'string', enum: ['truck', 'tanker', 'trailer'], example: 'truck'),
                    new OA\Property(property: 'capacity_kg', type: 'number', format: 'float', example: 20000.5),
                    new OA\Property(property: 'fuel_consumption_per_100km', type: 'number', format: 'float', example: 25.5),
                    new OA\Property(property: 'status', type: 'string', enum: ['available', 'in_use', 'maintenance'], example: 'available'),
                    new OA\Property(property: 'is_active', type: 'boolean', example: true),
                ],
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Обновлено'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function update(UpdateRequest $request, Vehicle $vehicle): VehicleResource
    {
        $this->authorize('update', $vehicle);

        $vehicle->update($request->validated());

        return new VehicleResource($vehicle);
    }

    #[OA\Delete(
        path: '/api/vehicles/{vehicle}',
        summary: 'Удалить транспортное средство',
        tags: ['Vehicles'],
        parameters: [
            new OA\Parameter(name: 'vehicle', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Удалено'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function destroy(Vehicle $vehicle): JsonResponse
    {
        $this->authorize('delete', $vehicle);

        $vehicle->delete();

        return response()
            ->noContent()
            ->setStatusCode(204);
    }
}
