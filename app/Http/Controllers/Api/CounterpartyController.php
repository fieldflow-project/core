<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Counterparty\StoreRequest;
use App\Http\Requests\Counterparty\UpdateRequest;
use App\Http\Resources\Counterparty\Resource as CounterpartyResource;
use App\Models\Counterparty;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class CounterpartyController extends Controller
{
    #[OA\Get(
        path: '/api/counterparties',
        summary: 'Список контрагентов',
        tags: ['Counterparties'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
            ),
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Counterparty::class);

        $counterparties = Counterparty::paginate(15);

        return CounterpartyResource::collection($counterparties);
    }

    #[OA\Post(
        path: '/api/counterparties',
        summary: 'Создать контрагента',
        tags: ['Counterparties'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'ООО "Нефть"'),
                    new OA\Property(property: 'inn', type: 'string', example: '1234567890', nullable: true),
                    new OA\Property(property: 'contact_person', type: 'string', nullable: true),
                    new OA\Property(property: 'phone', type: 'string', nullable: true),
                    new OA\Property(property: 'email', type: 'string', nullable: true),
                    new OA\Property(property: 'address', type: 'string', nullable: true),
                    new OA\Property(property: 'is_active', type: 'boolean', example: true),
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
        $this->authorize('create', Counterparty::class);

        $counterparty = Counterparty::query()->create($request->validated());

        return (new CounterpartyResource($counterparty))
            ->response()
            ->setStatusCode(201);
    }

    #[OA\Get(
        path: '/api/counterparties/{counterparty}',
        summary: 'Получить контрагента',
        tags: ['Counterparties'],
        parameters: [
            new OA\Parameter(name: 'counterparty', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Успешный ответ'),
            new OA\Response(response: 404, description: 'Не найдено'),
        ]
    )]
    public function show(Counterparty $counterparty): CounterpartyResource
    {
        $this->authorize('view', $counterparty);

        return new CounterpartyResource($counterparty);
    }

    #[OA\Put(
        path: '/api/counterparties/{counterparty}',
        summary: 'Обновить контрагента',
        tags: ['Counterparties'],
        parameters: [
            new OA\Parameter(name: 'counterparty', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string'),
                    new OA\Property(property: 'inn', type: 'string', nullable: true),
                    new OA\Property(property: 'contact_person', type: 'string', nullable: true),
                    new OA\Property(property: 'phone', type: 'string', nullable: true),
                    new OA\Property(property: 'email', type: 'string', nullable: true),
                    new OA\Property(property: 'address', type: 'string', nullable: true),
                    new OA\Property(property: 'is_active', type: 'boolean', example: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Обновлено'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function update(UpdateRequest $request, Counterparty $counterparty): CounterpartyResource
    {
        $this->authorize('update', $counterparty);

        $counterparty->update($request->validated());

        return new CounterpartyResource($counterparty);
    }

    #[OA\Delete(
        path: '/api/counterparties/{counterparty}',
        summary: 'Удалить контрагента',
        tags: ['Counterparties'],
        parameters: [
            new OA\Parameter(name: 'counterparty', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Удалено'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function destroy(Counterparty $counterparty): JsonResponse
    {
        $this->authorize('delete', $counterparty);

        $counterparty->delete();

        return response()->noContent()
            ->setStatusCode(204);
    }
}
