<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Driver\StoreRequest;
use App\Http\Requests\Driver\UpdateRequest;
use App\Http\Resources\Driver\Resource as DriverResource;
use App\Models\Driver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class DriverController extends Controller
{
    #[OA\Get(
        path: '/api/drivers',
        summary: 'Список водителей',
        tags: ['Drivers'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
            ),
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Driver::class);

        $drivers = Driver::paginate(15);

        return DriverResource::collection($drivers);
    }

    #[OA\Post(
        path: '/api/drivers',
        summary: 'Создать водителя',
        tags: ['Drivers'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'user_id', type: 'integer', example: 1),
                    new OA\Property(property: 'full_name', type: 'string', example: 'Иванов Иван Иванович'),
                    new OA\Property(property: 'phone', type: 'string', example: '+78985462341'),
                    new OA\Property(property: 'license_number', type: 'string', example: '1234567890'),
                    new OA\Property(property: 'license_category', type: 'string', enum: ['B', 'C', 'CE', 'D', 'DE', 'E'], example: 'CE'),
                    new OA\Property(property: 'status', type: 'string', enum: ['available', 'on_trip', 'vacation'], example: 'available'),
                ]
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
        $this->authorize('create', Driver::class);

        $driver = Driver::query()->create($request->validated());

        return (new DriverResource($driver))
            ->response()
            ->setStatusCode(201);
    }

    #[OA\Get(
        path: '/api/drivers/{driver}',
        summary: 'Получить водителя',
        tags: ['Drivers'],
        parameters: [
            new OA\Parameter(name: 'driver', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Успешный ответ'),
            new OA\Response(response: 404, description: 'Не найдено'),
        ]
    )]
    public function show(Driver $driver): DriverResource
    {
        $this->authorize('view', $driver);

        return new DriverResource($driver);
    }

    #[OA\Put(
        path: '/api/drivers/{driver}',
        summary: 'Обновить водителя',
        tags: ['Drivers'],
        parameters: [
            new OA\Parameter(name: 'counterparty', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['user_id'],
                properties: [
                    new OA\Property(property: 'user_id', type: 'integer', example: 1),
                    new OA\Property(property: 'full_name', type: 'string', example: 'Иванов Иван Иванович'),
                    new OA\Property(property: 'phone', type: 'string', example: '+78985462341'),
                    new OA\Property(property: 'license_number', type: 'string', example: '1234567890'),
                    new OA\Property(property: 'license_category', type: 'string', enum: ['B', 'C', 'CE', 'D', 'DE', 'E'], example: 'CE'),
                    new OA\Property(property: 'status', type: 'string', enum: ['available', 'on_trip', 'vacation'], example: 'available'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Обновлено'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function update(UpdateRequest $request, Driver $driver): DriverResource
    {
        $this->authorize('update', $driver);

        $driver->update($request->validated());

        return new DriverResource($driver);
    }

    #[OA\Delete(
        path: '/api/drivers/{driver}',
        summary: 'Удалить водителя',
        tags: ['Drivers'],
        parameters: [
            new OA\Parameter(name: 'driver', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Удалено'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function destroy(Driver $driver): JsonResponse
    {
        $this->authorize('delete', $driver);

        $driver->delete();

        return response()
            ->noContent()
            ->setStatusCode(204);
    }
}
