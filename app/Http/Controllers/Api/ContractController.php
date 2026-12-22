<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Contract\StoreRequest;
use App\Http\Requests\Contract\UpdateRequest;
use App\Http\Resources\Contract\Resource as ContractResource;
use App\Models\Contract;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class ContractController extends Controller
{
    #[OA\Get(
        path: '/api/contracts',
        summary: 'Список контрактов',
        tags: ['Contracts'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
            ),
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Contract::class);

        $contracts = Contract::paginate(15);

        return ContractResource::collection($contracts);
    }

    #[OA\Post(
        path: '/api/contracts',
        summary: 'Создать контракт',
        tags: ['Contracts'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['counterparty_id'],
                properties: [
                    new OA\Property(property: 'counterparty_id', type: 'integer', example: 1),
                    new OA\Property(property: 'number', type: 'string', example: 'ДОГ-1234/5678'),
                    new OA\Property(property: 'signed_at', type: 'string', format: 'date-time', example: '2026-12-17T21:12:33Z'),
                    new OA\Property(property: 'valid_until', type: 'string', format: 'date-time', example: '2026-12-31T21:12:33Z'),
                    new OA\Property(property: 'amount_limit', type: 'number', format: 'float', example: 1500000.50),
                    new OA\Property(property: 'status', type: 'string', enum: ['active', 'expired', 'closed'], example: 'active'),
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
        $this->authorize('create', Contract::class);

        $contract = Contract::query()->create($request->validated());

        return (new ContractResource($contract))
            ->response()
            ->setStatusCode(201);
    }

    #[OA\Get(
        path: '/api/contracts/{contract}',
        summary: 'Получить контракт',
        tags: ['Contracts'],
        parameters: [
            new OA\Parameter(name: 'contract', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Успешный ответ'),
            new OA\Response(response: 404, description: 'Не найдено'),
        ]
    )]
    public function show(Contract $contract): ContractResource
    {
        $this->authorize('view', $contract);

        return new ContractResource($contract);
    }

    #[OA\Put(
        path: '/api/contracts/{contract}',
        summary: 'Обновить контракт',
        tags: ['Contracts'],
        parameters: [
            new OA\Parameter(name: 'contract', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['counterparty_id'],
                properties: [
                    new OA\Property(property: 'counterparty_id', type: 'integer', example: 1),
                    new OA\Property(property: 'number', type: 'string', example: 'ДОГ-1234/5678'),
                    new OA\Property(property: 'signed_at', type: 'string', format: 'date-time', example: '2026-12-17T21:12:33Z'),
                    new OA\Property(property: 'valid_until', type: 'string', format: 'date-time', example: '2026-12-31T21:12:33Z'),
                    new OA\Property(property: 'amount_limit', type: 'number', format: 'float', example: 1500000.50),
                    new OA\Property(property: 'status', type: 'string', enum: ['active', 'expired', 'closed'], example: 'active'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Обновлено'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function update(UpdateRequest $request, Contract $contract): ContractResource
    {
        $this->authorize('update', $contract);

        $contract->update($request->validated());

        return new ContractResource($contract);
    }

    #[OA\Delete(
        path: '/api/contracts/{contract}',
        summary: 'Удалить контракт',
        tags: ['Contracts'],
        parameters: [
            new OA\Parameter(name: 'contract', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Удалено'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function destroy(Contract $contract): JsonResponse
    {
        $this->authorize('delete', $contract);

        $contract->delete();

        return response()
            ->noContent()
            ->setStatusCode(204);
    }
}
