<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CargoType\StoreRequest;
use App\Http\Requests\CargoType\UpdateRequest;
use App\Http\Resources\CargoType\Resource as CargoTypeResource;
use App\Models\CargoType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class CargoTypeController extends Controller
{
    #[OA\Get(
        path: '/api/cargo-types',
        summary: 'Список типов груза',
        tags: ['CargoTypes'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
            ),
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', CargoType::class);

        $cargoType = CargoType::paginate(15);

        return CargoTypeResource::collection($cargoType);
    }

    #[OA\Post(
        path: '/api/cargo-types',
        summary: 'Создать тип груза',
        tags: ['CargoTypes'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Нефть'),
                    new OA\Property(property: 'description', type: 'string', example: 'Нефтепродукты готовые к транспортировке', nullable: true),
                    new OA\Property(property: 'is_hazardous', type: 'boolean', example: true),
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
        $this->authorize('create', CargoType::class);

        $cargoType = CargoType::query()->create($request->validated());

        return (new CargoTypeResource($cargoType))
            ->response()
            ->setStatusCode(201);
    }

    #[OA\Get(
        path: '/api/cargo-types/{cargoType}',
        summary: 'Получить тип груза',
        tags: ['CargoTypes'],
        parameters: [
            new OA\Parameter(name: 'cargoType', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Успешный ответ'),
            new OA\Response(response: 404, description: 'Не найдено'),
        ]
    )]
    public function show(CargoType $cargoType): CargoTypeResource
    {
        $this->authorize('view', $cargoType);

        return new CargoTypeResource($cargoType);
    }

    #[OA\Put(
        path: '/api/cargo-types/{cargoType}',
        summary: 'Обновить тип груза',
        tags: ['CargoTypes'],
        parameters: [
            new OA\Parameter(name: 'cargoType', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Нефть'),
                    new OA\Property(property: 'description', type: 'string', example: 'Нефтепродукты готовые к транспортировке', nullable: true),
                    new OA\Property(property: 'is_hazardous', type: 'boolean', example: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Обновлено'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function update(UpdateRequest $request, CargoType $cargoType): CargoTypeResource
    {
        $this->authorize('update', $cargoType);

        $cargoType->update($request->validated());

        return new CargoTypeResource($cargoType);
    }

    #[OA\Delete(
        path: '/api/cargo-types/{cargoType}',
        summary: 'Удалить тип груза',
        tags: ['CargoTypes'],
        parameters: [
            new OA\Parameter(name: 'cargoType', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Удалено'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function destroy(CargoType $cargoType): JsonResponse
    {
        $this->authorize('delete', $cargoType);

        $cargoType->delete();

        return response()
            ->noContent()
            ->setStatusCode(204);
    }
}
