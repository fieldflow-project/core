<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Resources\Dashboard\OverdueResource;
use App\Http\Resources\Dashboard\VehicleLoadResource;
use App\Models\TransportRequest;
use App\Models\Vehicle;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboardService) {}

    #[OA\Get(
        path: '/api/dashboard/summary',
        summary: 'Сводка по заявкам и рейсам',
        tags: ['Dashboard'],
        responses: [
            new OA\Response(response: 200, description: 'Успешный ответ'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function summary(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $this->dashboardService->summary(),
        ]);
    }

    #[OA\Get(
        path: '/api/dashboard/overdue',
        summary: 'Просроченные заявки',
        tags: ['Dashboard'],
        responses: [
            new OA\Response(response: 200, description: 'Успешный ответ'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function overdue(Request $request): JsonResponse
    {
        $overdue = TransportRequest::query()
            ->with(['counterparty', 'fromLocation', 'toLocation'])
            ->where('requested_delivery_at', '<', now())
            ->whereNotIn('status', ['delivered', 'closed', 'cancelled'])
            ->orderBy('requested_delivery_at')
            ->paginate(15);

        return OverdueResource::collection($overdue)->response();
    }

    #[OA\Get(
        path: '/api/dashboard/vehicle-load',
        summary: 'Загрузка транспорта',
        tags: ['Dashboard'],
        responses: [
            new OA\Response(response: 200, description: 'Успешный ответ'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ]
    )]
    public function vehicleLoad(Request $request): JsonResponse
    {
        $vehicles = Vehicle::query()
            ->select('id', 'plate_number', 'status', 'capacity_kg')
            ->withCount(['trips as active_trips_count' => function ($q) {
                $q->whereIn('status', ['assigned', 'started']);
            }])
            ->get();

        return response()->json([
            'data' => VehicleLoadResource::collection($vehicles),
        ]);
    }
}