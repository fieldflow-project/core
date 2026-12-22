<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransportRequest\AssignRequest;
use App\Http\Requests\TransportRequest\CancelRequest;
use App\Http\Requests\TransportRequest\CompleteRequest;
use App\Http\Requests\TransportRequest\StoreRequest;
use App\Http\Requests\TransportRequest\UpdateRequest;
use App\Http\Resources\TransportRequest\Resource as TransportRequestResource;
use App\Models\Driver;
use App\Models\TransportRequest;
use App\Models\Vehicle;
use App\Services\TransportRequestStateMachine;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class TransportRequestController extends Controller
{
    public function __construct(private TransportRequestStateMachine $stateMachine) {}

    #[OA\Get(
        path: '/api/transport-requests',
        summary: 'Список заявок',
        tags: ['TransportRequests'],
        responses: [
            new OA\Response(response: 200, description: 'Успешный ответ'),
        ]
    )]
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', TransportRequest::class);

        $transportRequests = TransportRequest::with([
            'counterparty', 'cargoType', 'fromLocation', 'toLocation',
        ])->visibleTo($request->user())->paginate(15);

        return TransportRequestResource::collection($transportRequests);
    }

    #[OA\Post(
        path: '/api/transport-requests',
        summary: 'Создать заявку',
        tags: ['TransportRequests'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['transport_request_id'],
                properties: [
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
        $this->authorize('create', TransportRequest::class);

        $transportRequest = $this->stateMachine->create($request->validated(), $request->user());

        $transportRequest->load([
            'counterparty', 'cargoType', 'fromLocation', 'toLocation', 'trip', 'requestStatusHistories',
        ]);

        return (new TransportRequestResource($transportRequest))
            ->response()
            ->setStatusCode(201);
    }

    #[OA\Get(
        path: '/api/transport-requests/{transportRequest}',
        summary: 'Получить заявку',
        tags: ['TransportRequests'],
        parameters: [
            new OA\Parameter(name: 'transportRequest', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Успешный ответ'),
            new OA\Response(response: 404, description: 'Не найдено'),
        ]
    )]
    public function show(TransportRequest $transportRequest): TransportRequestResource
    {
        $this->authorize('view', $transportRequest);

        $transportRequest->load([
            'counterparty', 'cargoType', 'fromLocation', 'toLocation', 'trip', 'requestStatusHistories',
        ]);

        return new TransportRequestResource($transportRequest);
    }

    #[OA\Put(
        path: '/api/transport-requests/{transportRequest}',
        summary: 'Обновить заявку',
        tags: ['TransportRequests'],
        parameters: [
            new OA\Parameter(name: 'transportRequest', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Обновлено'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function update(UpdateRequest $request, TransportRequest $transportRequest): TransportRequestResource
    {
        $this->authorize('update', $transportRequest);

        $transportRequest->update($request->validated());

        $transportRequest->load([
            'counterparty', 'cargoType', 'fromLocation', 'toLocation', 'trip', 'requestStatusHistories',
        ]);

        return new TransportRequestResource($transportRequest);
    }

    #[OA\Delete(
        path: '/api/transport-requests/{transportRequest}',
        summary: 'Удалить заявку',
        tags: ['TransportRequests'],
        parameters: [
            new OA\Parameter(name: 'transportRequest', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Удалено'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function destroy(TransportRequest $transportRequest): Response
    {
        $this->authorize('delete', $transportRequest);

        $transportRequest->delete();

        return response()->noContent();
    }

    #[OA\Post(
        path: '/api/transport-requests/{transportRequest}/plan',
        summary: 'Установить статус заявки в запланировнные',
        tags: ['TransportRequests'],
        parameters: [
            new OA\Parameter(name: 'transportRequest', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Обновлено'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function plan(Request $request, TransportRequest $transportRequest): TransportRequestResource
    {
        $this->authorize('plan', $transportRequest);

        $transportRequest = $this->stateMachine->plan($transportRequest, $request->user());

        return new TransportRequestResource($transportRequest);
    }

    #[OA\Post(
        path: '/api/transport-requests/{transportRequest}/assign',
        summary: 'Назначить транспорт и водителя',
        tags: ['TransportRequests'],
        parameters: [
            new OA\Parameter(name: 'transportRequest', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['vehicle_id', 'driver_id'],
                properties: [
                    new OA\Property(property: 'vehicle_id', type: 'integer', example: 1),
                    new OA\Property(property: 'driver_id', type: 'integer', example: 1),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Назначено'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
        ]
    )]
    public function assign(AssignRequest $request, TransportRequest $transportRequest): TransportRequestResource|JsonResponse
    {
        $this->authorize('assign', $transportRequest);

        $validated = $request->validated();

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);
        $driver = Driver::findOrFail($validated['driver_id']);

        try {
            $transportRequest = $this->stateMachine->assign(
                $transportRequest, $vehicle, $driver, $request->user()
            );
        } catch (\DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return new TransportRequestResource($transportRequest);
    }

    #[OA\Post(
        path: '/api/transport-requests/{transportRequest}/start',
        summary: 'Установить статус заявки в начальный',
        tags: ['TransportRequests'],
        parameters: [
            new OA\Parameter(name: 'transportRequest', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Обновлено'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function start(Request $request, TransportRequest $transportRequest): TransportRequestResource
    {
        $this->authorize('start', $transportRequest);

        $transportRequest = $this->stateMachine->start($transportRequest, $request->user());

        return new TransportRequestResource($transportRequest);
    }

    #[OA\Post(
        path: '/api/transport-requests/{transportRequest}/complete',
        summary: 'Завершить заявку',
        tags: ['TransportRequests'],
        parameters: [
            new OA\Parameter(name: 'transportRequest', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['actual_distance_km', 'actual_fuel_l'],
                properties: [
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Обновлено'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function complete(CompleteRequest $request, TransportRequest $transportRequest): TransportRequestResource
    {
        $this->authorize('complete', $transportRequest);

        $validated = $request->validated();

        $transportRequest = $this->stateMachine->complete($transportRequest, $validated, $request->user());

        return new TransportRequestResource($transportRequest);
    }

    #[OA\Post(
        path: '/api/transport-requests/{transportRequest}/close',
        summary: 'Закрыть заявку',
        tags: ['TransportRequests'],
        parameters: [
            new OA\Parameter(name: 'transportRequest', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Обновлено'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function close(Request $request, TransportRequest $transportRequest): TransportRequestResource
    {
        $this->authorize('close', $transportRequest);

        $transportRequest = $this->stateMachine->close($transportRequest, $request->user());

        return new TransportRequestResource($transportRequest);
    }

    #[OA\Post(
        path: '/api/transport-requests/{transportRequest}/cancel',
        summary: 'Отменить заявку',
        tags: ['TransportRequests'],
        parameters: [
            new OA\Parameter(name: 'transportRequest', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Обновлено'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function cancel(CancelRequest $request, TransportRequest $transportRequest): TransportRequestResource|JsonResponse
    {
        $this->authorize('cancel', $transportRequest);

        $validated = $request->validated();

        try {
            $transportRequest = $this->stateMachine->cancel($transportRequest, $request->user(), $validated['comment'] ?? null);
        } catch (\DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return new TransportRequestResource($transportRequest);
    }
}
