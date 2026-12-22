<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Location\StoreRequest;
use App\Http\Requests\Location\UpdateRequest;
use App\Http\Resources\Location\Resource as LocationResource;
use App\Models\Location;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class LocationController extends Controller
{
    #[OA\Get(
        path: '/api/locations',
        summary: 'Список локаций',
        tags: ['Locations'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
            ),
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Location::class);

        $locations = Location::paginate(15);

        return LocationResource::collection($locations);
    }

    #[OA\Post(
        path: '/api/locations',
        summary: 'Создать локацию',
        tags: ['Locations'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Нефтебаза №1'),
                    new OA\Property(property: 'type', type: 'string', enum: ['field', 'warehouse', 'terminal'], example: 'terminal'),
                    new OA\Property(property: 'address', type: 'string', example: 'г. Москва, д. 1'),
                    new OA\Property(property: 'latitude', type: 'number', format: 'float', example: 55.7558),
                    new OA\Property(property: 'longitude', type: 'number', format: 'float', example: 37.6173),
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
        $this->authorize('create', Location::class);

        $location = Location::query()->create($request->validated());

        return (new LocationResource($location))
            ->response()
            ->setStatusCode(201);
    }

    #[OA\Get(
        path: '/api/locations/{location}',
        summary: 'Получить локацию',
        tags: ['Locations'],
        parameters: [
            new OA\Parameter(name: 'counterparty', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Успешный ответ'),
            new OA\Response(response: 404, description: 'Не найдено'),
        ]
    )]
    public function show(Location $location): LocationResource
    {
        $this->authorize('view', $location);

        return new LocationResource($location);
    }

    #[OA\Put(
        path: '/api/locations/{location}',
        summary: 'Обновить локацию',
        tags: ['Locations'],
        parameters: [
            new OA\Parameter(name: 'counterparty', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Нефтебаза №1'),
                    new OA\Property(property: 'type', type: 'string', enum: ['field', 'warehouse', 'terminal'], example: 'terminal'),
                    new OA\Property(property: 'address', type: 'string', example: 'г. Москва, д. 1'),
                    new OA\Property(property: 'latitude', type: 'number', format: 'float', example: 55.7558),
                    new OA\Property(property: 'longitude', type: 'number', format: 'float', example: 37.6173),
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
    public function update(UpdateRequest $request, Location $location): LocationResource
    {
        $this->authorize('update', $location);

        $location->update($request->validated());

        return new LocationResource($location);
    }

    #[OA\Delete(
        path: '/api/locations/{location}',
        summary: 'Удалить локацию',
        tags: ['Locations'],
        parameters: [
            new OA\Parameter(name: 'counterparty', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Удалено'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function destroy(Location $location): JsonResponse
    {
        $this->authorize('delete', $location);

        $location->delete();

        return response()->noContent()
            ->setStatusCode(204);
    }
}
